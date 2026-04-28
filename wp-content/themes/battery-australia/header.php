<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php /* Schema: LocalBusiness — values driven by Settings → Battery Australia */ ?>
<script type="application/ld+json">
<?php
$ba_schema = [
	'@context'        => 'https://schema.org',
	'@type'           => 'LocalBusiness',
	'name'            => get_bloginfo( 'name' ),
	'url'             => home_url( '/' ),
	'telephone'       => ba_setting( 'phone_intl' ),
	'email'           => ba_setting( 'email' ),
	'openingHours'    => 'Mo-Su 00:00-23:59',
	'priceRange'      => '$$',
	'address'         => array_values( array_filter( [
		ba_setting( 'store1_address' ) ? [ '@type' => 'PostalAddress', 'streetAddress' => ba_setting( 'store1_address' ), 'addressCountry' => 'AU' ] : null,
		ba_setting( 'store2_address' ) ? [ '@type' => 'PostalAddress', 'streetAddress' => ba_setting( 'store2_address' ), 'addressCountry' => 'AU' ] : null,
	] ) ),
	'sameAs'          => array_values( array_filter( [ ba_setting( 'facebook_url' ), ba_setting( 'instagram_url' ), ba_setting( 'linkedin_url' ) ] ) ),
	'aggregateRating' => [ '@type' => 'AggregateRating', 'ratingValue' => ba_setting( 'rating_value' ), 'reviewCount' => ba_setting( 'rating_count' ) ],
];
echo wp_json_encode( $ba_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
?>
</script>

<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if ( function_exists( 'wp_body_open' ) ) { wp_body_open(); } ?>

<?php /* ── TOP BAR ──────────────────────────────────────────── */ ?>
<div class="topbar">
  <div class="topbar-inner">
    <span><?php echo esc_html( ba_setting( 'topbar_left' ) ); ?></span>
    <span class="topbar-center"><?php echo esc_html( ba_setting( 'topbar_center' ) ); ?></span>
    <span><a href="tel:<?php echo esc_attr( ba_setting( 'phone_intl' ) ); ?>">📞 <?php echo esc_html( ba_setting( 'phone' ) ); ?></a></span>
  </div>
</div>

<?php /* ── HEADER ───────────────────────────────────────────── */ ?>
<header class="site-header">
  <div class="header-inner">
    <a href="<?php echo esc_url( ba_url( 'home' ) ); ?>" class="site-logo">
      <img src="<?php echo esc_url( ba_setting( 'logo_url' ) ); ?>"
           alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="140" height="60" loading="eager">
    </a>

    <form class="header-search" action="<?php echo esc_url( ba_url( 'search' ) ); ?>" method="GET">
      <input type="text" name="s" placeholder="Search for Products..."
             value="<?php echo esc_attr( get_search_query() ); ?>" autocomplete="off" aria-label="Search products">
      <input type="hidden" name="post_type" value="product">
      <button type="submit" aria-label="Search">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
      </button>
    </form>

    <div class="header-actions">
      <a href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_page_permalink( 'myaccount' ) : ba_url( 'home' ) ); ?>" class="header-icon" aria-label="My Account">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </a>
      <a href="<?php echo esc_url( ba_url( 'cart.index' ) ); ?>" class="header-icon cart-icon" aria-label="Cart">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        <span class="cart-badge" id="cart-count"><?php echo function_exists( 'WC' ) ? esc_html( WC()->cart->get_cart_contents_count() ) : '0'; ?></span>
      </a>
    </div>
  </div>
</header>

<?php /* ── NAVIGATION ───────────────────────────────────────── */ ?>
<nav class="site-nav" role="navigation" aria-label="Main navigation">
  <div class="nav-inner">

    <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <?php
    /*
     * Renders the Primary Menu (managed at Appearance → Menus).
     * If no menu is assigned to the `primary` location yet, falls back to
     * the static structure in inc/nav-menu.php so the site never breaks.
     */
    wp_nav_menu( [
      'theme_location'  => 'primary',
      'menu_id'         => 'nav-menu',
      'menu_class'      => 'nav-menu',
      'container'       => false,
      'depth'           => 2,
      'walker'          => new BA_Nav_Walker(),
      'fallback_cb'     => 'ba_render_fallback_menu',
    ] );
    ?>
  </div>
</nav>

<div class="nav-overlay" id="nav-overlay"></div>

<?php /* WooCommerce notices replace Laravel session flash messages */ ?>
<?php if ( function_exists( 'wc_print_notices' ) && ! is_checkout() && ! is_cart() ) { wc_print_notices(); } ?>

<main id="main">
