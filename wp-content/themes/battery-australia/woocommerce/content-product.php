<?php
/**
 * Product card — ported from resources/views/components/product-card.blade.php.
 * Keeps the same markup so app.css selectors apply unchanged.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

global $product;
if ( empty( $product ) || ! $product->is_visible() ) { return; }

$brand_terms     = get_the_terms( $product->get_id(), 'product_brand' );
$brand_name      = ( $brand_terms && ! is_wp_error( $brand_terms ) ) ? $brand_terms[0]->name : '';
$on_sale         = $product->is_on_sale();
$made_in_aus     = (bool) $product->get_meta( '_ba_made_in_australia' );
$voltage         = $product->get_meta( '_ba_voltage' );
$cca             = $product->get_meta( '_ba_cca' );
$ah              = $product->get_meta( '_ba_ah' );
$warranty        = $product->get_meta( '_ba_warranty' );
$reg_price       = (float) $product->get_regular_price();
$cur_price       = (float) $product->get_price();
$discount_pct    = ( $on_sale && $reg_price > 0 ) ? (int) round( ( ( $reg_price - $cur_price ) / $reg_price ) * 100 ) : 0;
$afterpay_split  = $cur_price > 0 ? '$' . number_format( $cur_price / 4, 2 ) : '';
?>
<div class="product-card">
  <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="product-card-image" style="display:block">
    <?php if ( $on_sale && $discount_pct > 0 ) : ?>
      <span class="badge-sale">SALE -<?php echo esc_html( $discount_pct ); ?>%</span>
    <?php endif; ?>
    <?php if ( $made_in_aus ) : ?>
      <span class="badge-au">🇦🇺 AUS</span>
    <?php endif; ?>
    <?php echo ba_product_image_html( $product, 'woocommerce_thumbnail', [ 'width' => 300, 'height' => 300 ] ); // phpcs:ignore ?>
  </a>

  <div class="product-card-body">
    <?php if ( $brand_name ) : ?>
      <div class="product-brand"><?php echo esc_html( $brand_name ); ?></div>
    <?php endif; ?>

    <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="product-name">
      <?php echo esc_html( $product->get_name() ); ?>
    </a>

    <?php if ( $voltage || $cca || $ah || $warranty ) : ?>
    <div class="product-specs">
      <?php if ( $voltage )  : ?><span><?php echo esc_html( $voltage ); ?></span><?php endif; ?>
      <?php if ( $cca )      : ?><span><?php echo esc_html( $cca ); ?></span><?php endif; ?>
      <?php if ( $ah )       : ?><span><?php echo esc_html( $ah ); ?></span><?php endif; ?>
      <?php if ( $warranty ) : ?><span><?php echo esc_html( $warranty ); ?></span><?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="product-price">
      <span class="price-current"><?php echo wp_kses_post( wc_price( $cur_price ) ); ?></span>
      <?php if ( $on_sale && $cur_price < $reg_price ) : ?>
        <span class="price-original"><?php echo wp_kses_post( wc_price( $reg_price ) ); ?></span>
      <?php endif; ?>
      <?php if ( $afterpay_split ) : ?>
      <div class="price-afterpay">
        or 4 x <strong><?php echo esc_html( $afterpay_split ); ?></strong> with AfterPay
      </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="product-card-footer">
    <?php if ( $product->is_in_stock() && $product->is_purchasable() ) : ?>
      <a class="btn-add-cart"
         href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
         data-product_id="<?php echo esc_attr( $product->get_id() ); ?>"
         data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
         aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>"
         rel="nofollow">
        <?php echo esc_html( $product->add_to_cart_text() ); ?>
      </a>
    <?php else : ?>
      <button class="btn-add-cart" disabled style="background:var(--text-muted);cursor:not-allowed">
        Out of Stock
      </button>
    <?php endif; ?>
  </div>
</div>
