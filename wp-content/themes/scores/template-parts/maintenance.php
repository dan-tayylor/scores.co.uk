<?php
/**
 * Logged-out maintenance page.
 *
 * @package scores
 * @since 1.0.0
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow, noarchive">
	<title><?php esc_html_e( 'Coming Soon', 'scores' ); ?> | <?php echo esc_html( get_bloginfo( 'name' ) ); ?></title>
	<style>
		* { box-sizing: border-box; }
		body {
			display: flex;
			min-height: 100vh;
			align-items: center;
			justify-content: center;
			margin: 0;
			padding: 18px;
			background: #f5f5f5;
			color: #171717;
			font-family: Arial, sans-serif;
			text-align: center;
		}
		main { width: 100%; max-width: 640px; }
		.custom-logo-link { display: inline-block; margin-bottom: 20px; }
		.custom-logo { display: block; width: auto; max-width: min(420px, 70vw); max-height: 100px; }
		h1 { margin: 0; font-size: 24px; line-height: 1.1; }
	</style>
</head>
<body>
	<main>
		<?php if ( has_custom_logo() ) : ?>
			<?php echo get_custom_logo(); ?>
		<?php else : ?>
			<p><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
		<?php endif; ?>
		<h1><?php esc_html_e( 'Coming Soon', 'scores' ); ?></h1>
	</main>
</body>
</html>
