<?php
/**
 * Shortcode block.
 *
 * @package scores
 * @since 1.0.0
 */

$shortcode = function_exists( 'get_field' ) ? get_field( 'shortcode' ) : '';

if ( ! $shortcode ) {
	return;
}

$block_id = 'shortcode-block';
if ( ! empty( $block['anchor'] ) ) {
	$block_id = $block['anchor'];
}

$class_name = 'shortcode-block';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
?>

<section id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?> dt:px-4 dt:md:px-8 dt:py-16">
	<div class="shortcode-block-content dt:w-full dt:max-w-site dt:mx-auto">
		<?php echo do_shortcode( $shortcode ); ?>
	</div>
</section>
