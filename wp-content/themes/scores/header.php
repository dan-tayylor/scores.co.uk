<?php
/**
 * The header.
 *
 * This is the template that displays all of the <head> section and everything up until main.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @since Scores 1.0.0
 * @package WordPress
 */

// Tailwind body classes.
$css_body_classes = array( 'dt:bg-background', 'dt:font-geist', 'dt:text-charcoal', 'dt:overflow-x-hidden', 'dt:selection:bg-green', 'dt:selection:text-white' );

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Geist:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>

<body <?php body_class( $css_body_classes ); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a href="#content" class="screen-reader-text">
		<?php
		/* translators: Hidden accessibility text. */
		esc_html_e( 'Skip to content', 'scores' );
		?>
	</a>

	<?php get_template_part( 'template-parts/header/site-header' ); ?>

	<div id="content" class="site-content">
		<div id="primary" class="content-area">
			<main id="main" class="site-main">
