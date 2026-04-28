<?php
/**
 * Sidebar filter UI + main-query modification for product archives.
 * Active on category, brand, search, and any other product taxonomy archive — NOT on the main /shop page.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Pages where the filter sidebar should appear.
 */
function ba_filters_active(): bool {
	return is_product_category() || is_product_taxonomy() || ( is_search() && get_query_var( 'post_type' ) === 'product' );
}

/**
 * Apply URL-based filters to the main product query.
 */
add_action( 'pre_get_posts', 'ba_apply_shop_filters' );
function ba_apply_shop_filters( WP_Query $q ): void {
	if ( is_admin() || ! $q->is_main_query() ) { return; }
	if ( ! ba_filters_active() ) { return; }

	$tax_query  = (array) $q->get( 'tax_query' );
	$meta_query = (array) $q->get( 'meta_query' );

	// Brand filter (?brand[]=century&brand[]=optima)
	$brands = isset( $_GET['brand'] ) ? array_filter( array_map( 'sanitize_title', (array) $_GET['brand'] ) ) : [];
	if ( $brands ) {
		$tax_query[] = [
			'taxonomy' => 'product_brand',
			'field'    => 'slug',
			'terms'    => $brands,
			'operator' => 'IN',
		];
	}

	// Chemistry filter (?chemistry[]=AGM&chemistry[]=Calcium)
	$chemistries = isset( $_GET['chemistry'] ) ? array_filter( array_map( 'sanitize_text_field', (array) $_GET['chemistry'] ) ) : [];
	if ( $chemistries ) {
		$meta_query[] = [
			'key'     => '_ba_chemistry',
			'value'   => $chemistries,
			'compare' => 'IN',
		];
	}

	// Price range
	$min_price = isset( $_GET['min_price'] ) && $_GET['min_price'] !== '' ? (float) $_GET['min_price'] : null;
	$max_price = isset( $_GET['max_price'] ) && $_GET['max_price'] !== '' ? (float) $_GET['max_price'] : null;
	if ( $min_price !== null ) {
		$meta_query[] = [ 'key' => '_price', 'value' => $min_price, 'compare' => '>=', 'type' => 'NUMERIC' ];
	}
	if ( $max_price !== null ) {
		$meta_query[] = [ 'key' => '_price', 'value' => $max_price, 'compare' => '<=', 'type' => 'NUMERIC' ];
	}

	// In-stock toggle
	if ( ! empty( $_GET['in_stock'] ) ) {
		$meta_query[] = [ 'key' => '_stock_status', 'value' => 'instock' ];
	}

	// On-sale toggle
	if ( ! empty( $_GET['on_sale'] ) ) {
		$on_sale_ids = wc_get_product_ids_on_sale();
		$q->set( 'post__in', $on_sale_ids ?: [ 0 ] ); // Force empty result if no sale products.
	}

	if ( count( $tax_query ) > 1 ) { $tax_query['relation']  = 'AND'; }
	if ( count( $meta_query ) > 1 ) { $meta_query['relation'] = 'AND'; }
	$q->set( 'tax_query',  $tax_query );
	$q->set( 'meta_query', $meta_query );
}

/**
 * All product_brand terms — for sidebar checkboxes.
 */
function ba_get_filter_brands(): array {
	$terms = get_terms( [ 'taxonomy' => 'product_brand', 'hide_empty' => true ] );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms : [];
}

/**
 * Distinct chemistry values across all published products (cached for the request).
 */
function ba_get_filter_chemistries(): array {
	static $cache = null;
	if ( $cache !== null ) { return $cache; }
	global $wpdb;
	$rows = $wpdb->get_col(
		"SELECT DISTINCT meta_value FROM {$wpdb->postmeta} pm
		 JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		 WHERE pm.meta_key = '_ba_chemistry' AND pm.meta_value != '' AND p.post_status = 'publish'
		 ORDER BY meta_value ASC"
	);
	$cache = array_filter( $rows );
	return $cache;
}

/**
 * Render the filter sidebar for the current product archive.
 */
function ba_render_filter_sidebar(): void {
	$brands       = ba_get_filter_brands();
	$chemistries  = ba_get_filter_chemistries();
	$sel_brands   = (array) ( $_GET['brand']      ?? [] );
	$sel_chems    = (array) ( $_GET['chemistry']  ?? [] );
	$min_price    = (string) ( $_GET['min_price'] ?? '' );
	$max_price    = (string) ( $_GET['max_price'] ?? '' );
	$on_sale      = ! empty( $_GET['on_sale'] );
	$in_stock     = ! empty( $_GET['in_stock'] );
	$has_filters  = $sel_brands || $sel_chems || $min_price !== '' || $max_price !== '' || $on_sale || $in_stock;
	$current_url  = remove_query_arg( [ 'brand', 'chemistry', 'min_price', 'max_price', 'on_sale', 'in_stock', 'paged' ] );

	?>
	<aside class="ba-filter-sidebar">
		<form method="GET" action="">
			<?php
			// Preserve non-filter query params (like sort).
			foreach ( $_GET as $k => $v ) {
				if ( in_array( $k, [ 'brand', 'chemistry', 'min_price', 'max_price', 'on_sale', 'in_stock', 'paged' ], true ) ) { continue; }
				if ( is_array( $v ) ) {
					foreach ( $v as $vv ) {
						printf( '<input type="hidden" name="%s[]" value="%s">', esc_attr( $k ), esc_attr( $vv ) );
					}
				} else {
					printf( '<input type="hidden" name="%s" value="%s">', esc_attr( $k ), esc_attr( $v ) );
				}
			}
			?>

			<div class="filter-panel">
				<div class="filter-title">🔍 Filter Products</div>

				<?php if ( $brands ) : ?>
				<div class="filter-section">
					<div class="filter-section-title">Brand</div>
					<?php foreach ( $brands as $brand ) : ?>
					<label class="filter-option">
						<input type="checkbox" name="brand[]" value="<?php echo esc_attr( $brand->slug ); ?>"
							<?php checked( in_array( $brand->slug, $sel_brands, true ) ); ?>
							onchange="this.form.submit()">
						<?php echo esc_html( $brand->name ); ?>
						<span style="margin-left:auto;color:var(--text-muted);font-size:11px">(<?php echo (int) $brand->count; ?>)</span>
					</label>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>

				<div class="filter-section">
					<div class="filter-section-title">Price Range</div>
					<div class="price-range">
						<span style="font-size:13px">$</span>
						<input type="number" name="min_price" class="price-input" placeholder="Min" value="<?php echo esc_attr( $min_price ); ?>" min="0">
						<span style="font-size:13px;color:var(--text-muted)">—</span>
						<input type="number" name="max_price" class="price-input" placeholder="Max" value="<?php echo esc_attr( $max_price ); ?>" min="0">
					</div>
					<button type="submit" class="btn btn-primary btn-sm" style="margin-top:10px;width:100%">Apply</button>
				</div>

				<?php if ( $chemistries ) : ?>
				<div class="filter-section">
					<div class="filter-section-title">Battery Type</div>
					<?php foreach ( $chemistries as $chem ) : ?>
					<label class="filter-option">
						<input type="checkbox" name="chemistry[]" value="<?php echo esc_attr( $chem ); ?>"
							<?php checked( in_array( $chem, $sel_chems, true ) ); ?>
							onchange="this.form.submit()">
						<?php echo esc_html( $chem ); ?>
					</label>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>

				<div class="filter-section">
					<div class="filter-section-title">Availability</div>
					<label class="filter-option">
						<input type="checkbox" name="in_stock" value="1"
							<?php checked( $in_stock ); ?> onchange="this.form.submit()">
						In Stock Only
					</label>
					<label class="filter-option">
						<input type="checkbox" name="on_sale" value="1"
							<?php checked( $on_sale ); ?> onchange="this.form.submit()">
						On Sale
					</label>
				</div>

				<a href="<?php echo esc_url( $current_url ); ?>" class="btn btn-outline btn-sm" style="width:100%;display:block;text-align:center">Clear Filters</a>
			</div>
		</form>
	</aside>
	<?php

	if ( $has_filters ) :
	?>
	<div class="active-filters" style="grid-column:1 / -1">
		<?php foreach ( $sel_brands as $b ) :
			$brand = get_term_by( 'slug', $b, 'product_brand' );
			if ( ! $brand ) { continue; } ?>
			<span class="filter-tag">
				<?php echo esc_html( $brand->name ); ?>
				<a href="<?php echo esc_url( remove_query_arg_value( 'brand', $b ) ); ?>" style="color:var(--red);text-decoration:none">✕</a>
			</span>
		<?php endforeach; ?>
		<?php foreach ( $sel_chems as $c ) : ?>
			<span class="filter-tag">
				<?php echo esc_html( $c ); ?>
				<a href="<?php echo esc_url( remove_query_arg_value( 'chemistry', $c ) ); ?>" style="color:var(--red);text-decoration:none">✕</a>
			</span>
		<?php endforeach; ?>
		<?php if ( $on_sale ) : ?>
			<span class="filter-tag">On Sale <a href="<?php echo esc_url( remove_query_arg( 'on_sale' ) ); ?>" style="color:var(--red);text-decoration:none">✕</a></span>
		<?php endif; ?>
		<?php if ( $in_stock ) : ?>
			<span class="filter-tag">In Stock <a href="<?php echo esc_url( remove_query_arg( 'in_stock' ) ); ?>" style="color:var(--red);text-decoration:none">✕</a></span>
		<?php endif; ?>
		<?php if ( $min_price !== '' || $max_price !== '' ) : ?>
			<span class="filter-tag">$<?php echo esc_html( $min_price ?: '0' ); ?> &ndash; $<?php echo esc_html( $max_price ?: '∞' ); ?>
				<a href="<?php echo esc_url( remove_query_arg( [ 'min_price', 'max_price' ] ) ); ?>" style="color:var(--red);text-decoration:none">✕</a>
			</span>
		<?php endif; ?>
	</div>
	<?php
	endif;
}

/**
 * Helper: remove a single value from an array-style query arg (?brand[]=X&brand[]=Y → drop X).
 */
function remove_query_arg_value( string $key, string $value ): string {
	$current = wp_unslash( $_GET[ $key ] ?? [] );
	if ( ! is_array( $current ) ) { return remove_query_arg( $key ); }
	$new = array_values( array_filter( $current, fn ( $v ) => $v !== $value ) );
	return $new ? add_query_arg( [ $key => $new ] ) : remove_query_arg( $key );
}
