<?php
/**
 * Custom post type functions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package scores
 * @since 1.0.0
 */

/**
 * Register custom post types.
 */
function scores_custom_post_type() {

	// Bets.
	$bets_labels = array(
		'name'           => _x( 'Bets', 'Post Type General Name', 'scores' ),
		'singular_name'  => _x( 'Bets', 'Post Type Singular Name', 'scores' ),
		'menu_name'      => __( 'Bets', 'scores' ),
		'name_admin_bar' => __( 'Bets', 'scores' ),
		'add_new'        => __( 'Add Bets', 'scores' ),
		'view_item'      => __( 'View Bets', 'scores' ),
		'view_items'     => __( 'View Bets', 'scores' ),
		'all_items'      => __( 'All Bets', 'scores' ),
	);
	$bets_args   = array(
		'label'               => __( 'Bets', 'scores' ),
		'description'         => __( 'Bets', 'scores' ),
		'labels'              => $bets_labels,
		'supports'            => array( 'title', 'thumbnail', 'editor' ),
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 20,
		'menu_icon'           => 'dashicons-admin-links',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => true,
		'can_export'          => true,
		'has_archive'         => false,
		'exclude_from_search' => true,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'show_in_rest'        => false,
	);
	register_post_type( 'bets', $bets_args );

	// FAQs.
	$faqs_labels = array(
		'name'           => _x( 'FAQs', 'Post Type General Name', 'scores' ),
		'singular_name'  => _x( 'FAQ', 'Post Type Singular Name', 'scores' ),
		'menu_name'      => __( 'FAQs', 'scores' ),
		'name_admin_bar' => __( 'FAQ', 'scores' ),
		'add_new'        => __( 'Add New', 'scores' ),
		'add_new_item'   => __( 'Add New FAQ', 'scores' ),
		'edit_item'      => __( 'Edit FAQ', 'scores' ),
		'new_item'       => __( 'New FAQ', 'scores' ),
		'view_item'      => __( 'View FAQ', 'scores' ),
		'view_items'     => __( 'View FAQs', 'scores' ),
		'all_items'      => __( 'All FAQs', 'scores' ),
	);
	$faqs_args   = array(
		'label'               => __( 'FAQs', 'scores' ),
		'description'         => __( 'Frequently asked questions.', 'scores' ),
		'labels'              => $faqs_labels,
		'supports'            => array( 'title', 'editor' ),
		'hierarchical'        => false,
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 21,
		'menu_icon'           => 'dashicons-editor-help',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => false,
		'can_export'          => true,
		'has_archive'         => false,
		'exclude_from_search' => true,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'show_in_rest'        => false,
	);
	register_post_type( 'faqs', $faqs_args );
}
add_action( 'init', 'scores_custom_post_type', 0 );