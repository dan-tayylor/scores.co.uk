<?php
/**
 * Hero block.
 *
 * @package scores
 * @since 1.0.0
 */

$title = function_exists( 'get_field' ) ? get_field( 'title' ) : '';
$text  = function_exists( 'get_field' ) ? get_field( 'text' ) : '';
$remove_bottom_padding = function_exists( 'get_field' ) ? get_field( 'remove_bottom_padding' ) : false;
$bottom_padding_class = $remove_bottom_padding ? 'dt:pb-0' : 'dt:pb-16';

if ( ! $title && ! $text ) {
	return;
}

$block_id = 'hero-block';
if ( ! empty( $block['anchor'] ) ) {
	$block_id = $block['anchor'];
}

$class_name = 'hero-block';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
?>

<section id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?> dt:px-4 dt:pt-16 <?php echo esc_attr( $bottom_padding_class ); ?> dt:md:px-8 dt:md:pt-16">
	<div class="dt:mx-auto dt:w-full dt:max-w-site">
		<div class="">
			<?php if ( $title ) : ?>
				<h1 class="dt:m-0 dt:text-3xl dt:font-semibold dt:leading-tight dt:md:text-4xl dt:mb-6"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<div class="prose prose-sm dt:text-neutral-600 dt:md:pr-16"><?php echo wp_kses_post( $text ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>