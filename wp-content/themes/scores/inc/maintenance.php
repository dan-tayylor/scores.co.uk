<?php
/**
 * Maintenance page for logged-out visitors.
 *
 * @package scores
 * @since 1.0.0
 */

/**
 * Displays the maintenance page to logged-out front-end visitors.
 *
 * @return void
 */
function scores_maybe_show_maintenance_page() {
	if (
		is_user_logged_in()
		|| is_admin()
		|| wp_doing_ajax()
		|| wp_doing_cron()
		|| ( defined( 'REST_REQUEST' ) && REST_REQUEST )
	) {
		return;
	}

	$maintenance_mode = function_exists( 'get_field' )
		? get_field( 'maintenance_mode', 'option' )
		: null;

	if ( null === $maintenance_mode || '' === $maintenance_mode ) {
		$maintenance_mode = true;
	}

	if ( ! $maintenance_mode ) {
		return;
	}

	status_header( 503 );
	nocache_headers();
	header( 'Retry-After: 3600' );
	header( 'X-Robots-Tag: noindex, nofollow, noarchive', true );

	include get_template_directory() . '/template-parts/maintenance.php';
	exit;
}
add_action( 'template_redirect', 'scores_maybe_show_maintenance_page', 0 );
