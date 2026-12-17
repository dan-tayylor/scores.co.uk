<?php
/**
 * Functions and filters related to the menus.
 *
 * Makes the default WordPress navigation use an HTML structure similar
 * to the Navigation block.
 *
 * @link https://make.wordpress.org/themes/2020/07/06/printing-navigation-block-html-from-a-legacy-menu-in-themes/
 *
 * @since Scores 1.0.0
 * @package WordPress
 */

/**
 * Detects the social network from a URL and returns the SVG code for its icon.
 *
 * @since Scores 1.0.0
 * @package WordPress
 *
 * @param string $uri  Social link.
 * @param int    $size The icon size in pixels.
 * @return string
 */
function scores_get_social_link_svg( $uri, $size = 24 ) {
	return scores_SVG_Icons::get_social_link_svg( $uri, $size );
}

/**
 * Displays SVG icons in the footer navigation.
 *
 * @since Scores 1.0.0
 * @package WordPress
 *
 * @param string   $item_output The menu item's starting HTML output.
 * @param WP_Post  $item        Menu item data object.
 * @param int      $depth       Depth of the menu. Used for padding.
 * @param stdClass $args        An object of wp_nav_menu() arguments.
 * @return string The menu item output with social icon.
 */
function scores_nav_menu_social_icons( $item_output, $item, $depth, $args ) {
	// Change SVG icon inside social links menu if there is supported URL.
	if ( 'footer' === $args->theme_location ) {
		$svg = scores_get_social_link_svg( $item->url, 24 );
		if ( ! empty( $svg ) ) {
			$item_output = str_replace( $args->link_before, $svg, $item_output );
		}
	}

	return $item_output;
}

add_filter( 'walker_nav_menu_start_el', 'scores_nav_menu_social_icons', 10, 4 );

/**
 * Set the marked primary menu item active on Bets single pages.
 *
 * WordPress adds current_page_parent to the posts page on all single entries.
 *
 * @param array   $classes Menu item CSS classes.
 * @param WP_Post $item    Menu item data object.
 * @param stdClass $args    An object of wp_nav_menu() arguments.
 * @return array Menu item CSS classes.
 */
function scores_set_bets_menu_item_active( $classes, $item, $args ) {
	if ( is_singular( 'bets' ) ) {
		$classes = array_values( array_diff( $classes, array( 'current_page_parent' ) ) );

		if (
			isset( $args->theme_location ) &&
			'primary' === $args->theme_location &&
			in_array( 'bets-menu-item', $classes, true )
		) {
			$classes[] = 'current-menu-item';
		}
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'scores_set_bets_menu_item_active', 10, 3 );
