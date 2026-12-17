<?php
/**
 * Enqueues scripts and styles.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package scores
 * @since 1.0.0
 */

/** Enqueue function frontend. */
function scores_scripts() {

	// Styles.
	wp_enqueue_style( 'scores-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme()->get( 'Version' ) );
	
	// Scripts.
    wp_enqueue_script( 'scores-js', get_template_directory_uri() . '/assets/js/scripts.js', array( 'jquery' ), wp_get_theme()->get( 'Version' ), true );

}
add_action( 'wp_enqueue_scripts', 'scores_scripts' );

/** Enqueue backend scripts and styles. */
function scores_backend_scripts() {
	wp_enqueue_style( 'scores-admin-style', get_template_directory_uri() . '/assets/admin.css', array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'admin_enqueue_scripts', 'scores_backend_scripts' );