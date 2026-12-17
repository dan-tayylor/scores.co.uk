<?php
/**
 * Body paragraph.
 *
 * @package scores
 * @since 1.0.0
 */

$heading      = function_exists( 'get_field' ) ? get_field( 'heading' ) : '';
$body_content = function_exists( 'get_field' ) ? get_field( 'body_content' ) : '';
$remove_top_padding = function_exists( 'get_field' ) ? get_field( 'remove_top_padding' ) : false;
$green_links        = function_exists( 'get_field' ) ? get_field( 'green_links' ) : false;

if ( ! $heading && ! $body_content ) {
	return;
}

$block_id = 'body-paragraph-block';
if ( ! empty( $block['anchor'] ) ) {
	$block_id = $block['anchor'];
}

$class_name = 'body-paragraph-block';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
if ( $green_links ) {
	$class_name .= ' body-paragraph-block--green-links';
}

$top_padding_class = $remove_top_padding ? 'dt:pt-0' : 'dt:pt-16';

$template = get_page_template_slug(get_the_ID());

if ($template === 'page-with-betting-sidebar.php') {
    $padding_x = 'dt:md:px-4';
} else {
	$padding_x = 'dt:px-4 dt:md:px-8';
}

?>

<section id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?> <?php echo esc_attr( $padding_x ); ?> <?php echo esc_attr( $top_padding_class ); ?> dt:pb-12 dt:md:pb-16">
	<div class="dt:w-full dt:max-w-site dt:mx-auto">
		<div class="dt:max-w-5xl">
			<?php if ( $heading ) : ?>
				<h2 class="dt:mb-6 dt:text-2xl dt:md:text-3xl dt:font-semibold"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $body_content ) : ?>
				<div class="prose"><?php echo wp_kses_post( $body_content ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
