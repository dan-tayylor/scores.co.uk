<?php
/**
 * Displays header site branding
 *
 * @since Scores 1.0.0
 * @package WordPress
 */

$description = get_bloginfo( 'description', 'display' );

?>

<div class="site-branding">

	<?php if ( has_custom_logo() ) : ?>
		<div class="site-logo dt:max-w-[180px]"><?php the_custom_logo(); ?></div>
	<?php endif; ?>
</div>
