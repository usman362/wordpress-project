/**
 * Battery Australia — cart drawer wiring.
 *
 * - Opens drawer when the header cart icon is clicked.
 * - Closes on close button + overlay click + Escape.
 * - Auto-opens on WooCommerce `added_to_cart` event (after AJAX add-to-cart).
 *
 * The drawer DOM (#cart-drawer, #cart-drawer-overlay, #drawer-items, #drawer-total, #drawer-count)
 * is rendered by footer.php and kept in sync via WooCommerce fragments
 * (see inc/cart-drawer.php). This script only handles UI open/close + visibility.
 */
(function ($) {
	'use strict';

	if (typeof $ !== 'function') {
		// Fail quietly if jQuery isn't loaded — wc-add-to-cart depends on it, so this should never happen on a WC page.
		return;
	}

	var $drawer  = $('#cart-drawer');
	var $overlay = $('#cart-drawer-overlay');
	if (!$drawer.length) { return; }

	function openDrawer() {
		$drawer.attr('aria-hidden', 'false').addClass('is-open');
		$overlay.addClass('is-open');
		document.body.style.overflow = 'hidden';
	}

	function closeDrawer() {
		$drawer.attr('aria-hidden', 'true').removeClass('is-open');
		$overlay.removeClass('is-open');
		document.body.style.overflow = '';
	}

	// Header cart icon → open drawer (don't navigate to /cart/).
	$(document).on('click', '.header-actions .cart-icon', function (e) {
		e.preventDefault();
		openDrawer();
	});

	// Close button + overlay + Escape.
	$(document).on('click', '#cart-drawer-close, #cart-drawer-overlay', function () {
		closeDrawer();
	});
	$(document).on('keydown', function (e) {
		if (e.key === 'Escape') { closeDrawer(); }
	});

	// Auto-open after WC AJAX add-to-cart succeeds.
	// `added_to_cart` is fired by wc-add-to-cart.js *after* fragments have been replaced.
	$(document.body).on('added_to_cart', function () {
		openDrawer();
	});

	// Optional: brief refresh trigger if you want the drawer to re-fetch on open.
	// WC fragments cache covers the common case so this isn't needed.
})(window.jQuery);
