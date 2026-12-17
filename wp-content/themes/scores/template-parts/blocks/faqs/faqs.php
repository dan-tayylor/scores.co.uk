<?php
/**
 * FAQs block.
 *
 * @package scores
 * @since 1.0.0
 */

$heading = function_exists( 'get_field' ) ? get_field( 'heading' ) : '';
$faqs    = function_exists( 'get_field' ) ? get_field( 'faqs' ) : array();

if ( ! is_array( $faqs ) ) {
	$faqs = array();
}

$faqs = array_filter(
	$faqs,
	static function ( $faq ) {
		return $faq instanceof WP_Post && 'faqs' === $faq->post_type;
	}
);

if ( ! $heading && empty( $faqs ) ) {
	return;
}

$block_id = 'faqs-block';
if ( ! empty( $block['anchor'] ) ) {
	$block_id = $block['anchor'];
}

$class_name = 'faqs-block';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
?>

<section id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?> dt:px-4 dt:py-12 dt:md:px-8 dt:md:py-16">
	<div class="dt:mx-auto dt:w-full dt:max-w-site-sm">
		<?php if ( $heading ) : ?>
			<h2 class="dt:mb-8 dt:text-2xl dt:md:text-3xl dt:font-semibold"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>
		<?php if ( ! empty( $faqs ) ) : ?>
			<div>
				<?php foreach ( $faqs as $faq ) : ?>
					<?php
					get_template_part(
						'template-parts/cards/card',
						'faq',
						array(
							'question' => get_the_title( $faq ),
							'answer'   => $faq->post_content,
						)
					);
					?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
