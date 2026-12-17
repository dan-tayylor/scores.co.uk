<?php
/**
 * Key information cards block.
 *
 * @package scores
 * @since 1.0.0
 */

$heading = function_exists( 'get_field' ) ? get_field( 'heading' ) : '';
$cards   = function_exists( 'get_field' ) ? get_field( 'cards' ) : array();

if ( ! is_array( $cards ) ) {
	$cards = array();
}

if ( ! $heading && empty( $cards ) ) {
	return;
}

$block_id = 'key-information-cards-block';
if ( ! empty( $block['anchor'] ) ) {
	$block_id = $block['anchor'];
}

$class_name = 'key-information-cards-block';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
?>

<section id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?> dt:px-4 dt:py-12 dt:md:px-8 dt:md:py-16">
	<div class="dt:mx-auto dt:w-full dt:max-w-site">
		<?php if ( $heading ) : ?>
			<h2 class="dt:mb-8 dt:text-2xl dt:md:text-3xl dt:font-semibold"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>
		<?php if ( ! empty( $cards ) ) : ?>
			<div class="dt:grid dt:grid-cols-1 dt:gap-6 dt:md:grid-cols-2 dt:lg:grid-cols-3">
				<?php foreach ( $cards as $card ) : ?>
					<?php
					$card_title = ! empty( $card['title'] ) ? $card['title'] : '';
					$card_text  = ! empty( $card['text'] ) ? $card['text'] : '';

					if ( ! $card_title && ! $card_text ) {
						continue;
					}
					?>
					<article class="dt:rounded-lg dt:bg-white dt:p-6 dt:border dt:border-mist">
						<?php if ( $card_title ) : ?>
							<h3 class="dt:mb-3 dt:text-lg dt:font-semibold"><?php echo esc_html( $card_title ); ?></h3>
						<?php endif; ?>
						<?php if ( $card_text ) : ?>
							<p class="dt:text-neutral-600"><?php echo esc_html( $card_text ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
