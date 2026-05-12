<?php
/**
 * Admin UX tweaks for editing pages that are driven by ACF / page meta
 * instead of WP page content.
 *
 * - Home page + 6 service-replacement pages + Service Area page use the
 *   Classic Editor instead of the block editor. ACF panels then appear
 *   immediately after the title field with no "expand Meta Boxes" step.
 * - The (empty, unused) content editor area is hidden for those pages so
 *   admins don't see a misleading "Type / to choose a block" prompt.
 *
 * Frontend rendering is unchanged.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Page slugs that use a custom theme template (page-{slug}.php or template-service.php).
 * Editing any of these in admin should use the Classic Editor so ACF panels are
 * front-and-centre instead of buried under a "Meta Boxes" toggle.
 */
function ba_classic_editor_slugs(): array {
	return [
		'about-us',
		'contact-us',
		'service-area',
		'specials',
		'privacy-policy',
		'returns-policy',
		'warranty-claims',
		'battery-replacement',
	];
}

/**
 * Pages where the body content area is not used (template does not call the_content()).
 * The content editor is hidden entirely on these so admins aren't confused by an empty box.
 */
function ba_pages_without_content_editor(): array {
	return [
		'contact-us',
		'service-area',
		'specials',
		'battery-replacement',
	];
}

/** Pages where the block editor is replaced with the classic editor. */
function ba_uses_classic_editor( WP_Post $post ): bool {
	if ( $post->post_type !== 'page' ) {
		return false;
	}

	// Home page (static front page).
	$front_id = (int) get_option( 'page_on_front' );
	if ( $front_id && (int) $post->ID === $front_id ) {
		return true;
	}

	// Pages with a matching custom template.
	if ( in_array( $post->post_name, ba_classic_editor_slugs(), true ) ) {
		return true;
	}

	// Children of "battery-replacement" → the 6 service pages (template-service.php).
	if ( $post->post_parent ) {
		$parent = get_post( $post->post_parent );
		if ( $parent && $parent->post_name === 'battery-replacement' ) {
			return true;
		}
	}

	// Pages with an explicitly-assigned page template (Page Attributes → Template).
	$template = (string) get_page_template_slug( $post->ID );
	if ( $template !== '' && $template !== 'default' ) {
		return true;
	}

	return false;
}

/** Whether to hide the content editor area (template doesn't render the_content()). */
function ba_hide_content_editor_for( WP_Post $post ): bool {
	if ( $post->post_type !== 'page' ) {
		return false;
	}

	// Home page.
	$front_id = (int) get_option( 'page_on_front' );
	if ( $front_id && (int) $post->ID === $front_id ) {
		return true;
	}

	// Pages whose templates don't use the_content().
	if ( in_array( $post->post_name, ba_pages_without_content_editor(), true ) ) {
		return true;
	}

	// Service replacement children — template-service.php doesn't use the_content().
	if ( $post->post_parent ) {
		$parent = get_post( $post->post_parent );
		if ( $parent && $parent->post_name === 'battery-replacement' ) {
			return true;
		}
	}

	return false;
}

/** Disable the block editor (use Classic Editor) for the targeted pages. */
add_filter( 'use_block_editor_for_post', function ( $use, $post ) {
	if ( $post instanceof WP_Post && ba_uses_classic_editor( $post ) ) {
		return false;
	}
	return $use;
}, 10, 2 );

/** Hide the (unused) content editor area for the pages that don't render the_content(). */
add_action( 'admin_init', function () {
	global $pagenow;
	if ( $pagenow !== 'post.php' ) { return; }
	if ( empty( $_GET['post'] ) ) { return; }

	$post = get_post( (int) $_GET['post'] );
	if ( ! $post instanceof WP_Post ) { return; }

	if ( ba_hide_content_editor_for( $post ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
} );

/**
 * For the targeted pages, also pin a helpful note at the top of the edit screen
 * so the admin knows where the content fields are.
 */
add_action( 'edit_form_top', function ( $post ) {
	if ( ! $post instanceof WP_Post ) { return; }
	if ( ! ba_uses_classic_editor( $post ) ) { return; }
	?>
	<div class="notice notice-info inline" style="margin:14px 0 0;padding:12px 16px">
		<p style="margin:0">
			<strong>📝 Editable content fields are below.</strong>
			Scroll down to see each section — all text, images and lists for this page are organised into clearly-labelled panels.
		</p>
	</div>
	<?php
} );
