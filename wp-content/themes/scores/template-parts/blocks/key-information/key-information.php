<?php
/**
 * Key information block.
 *
 * @package scores
 * @since 1.0.0
 */

$heading  = function_exists( 'get_field' ) ? get_field( 'heading' ) : '';
$sections = function_exists( 'get_field' ) ? get_field( 'sections' ) : array();

if ( ! is_array( $sections ) ) {
	$sections = array();
}

if ( ! $heading && empty( $sections ) ) {
	return;
}

$block_id = 'key-information-block';
if ( ! empty( $block['anchor'] ) ) {
	$block_id = $block['anchor'];
}

$class_name = 'key-information-block';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
?>

<section id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?> dt:px-4 dt:py-12 dt:md:px-8 dt:md:py-16">
	<div class="dt:mx-auto dt:w-full dt:max-w-site">
		<div>
			<?php if ( $heading ) : ?>
				<h2 class="dt:text-2xl dt:md:text-3xl dt:font-semibold dt:mb-8 dt:md:mb-12"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php foreach ( $sections as $section ) : ?>
				<?php
				$section_icon  = ! empty( $section['section_icon'] ) && is_array( $section['section_icon'] ) ? $section['section_icon'] : array();
				$section_title = ! empty( $section['section_title'] ) ? $section['section_title'] : '';
				$items         = ! empty( $section['items'] ) && is_array( $section['items'] ) ? $section['items'] : array();

				if ( ! $section_title && empty( $items ) && empty( $section_icon ) ) {
					continue;
				}
				?>
				<div class="dt:mb-8 dt:md:mb-12 dt:last:mb-0 dt:bg-white dt:px-6 dt:py-8 dt:rounded-lg dt:border dt:border-mist">
					<div class="dt:flex dt:items-center dt:gap-3 dt:mb-6 dt:md:mb-8">
						<?php if ( ! empty( $section_icon['ID'] ) ) : ?>
							<?php
							echo wp_get_attachment_image(
								$section_icon['ID'],
								'thumbnail',
								false,
								array(
									'class' => 'dt:h-9 dt:w-9 dt:object-contain',
								)
							);
							?>
						<?php endif; ?>
						<?php if ( $section_title ) : ?>
							<h2 class="dt:text-xl dt:md:text-2xl dt:font-semibold"><?php echo esc_html( $section_title ); ?></h2>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $items ) ) : ?>
						<div class="dt:grid dt:md:grid-cols-2 dt:gap-6 dt:md:gap-6">
							<?php foreach ( $items as $item ) : ?>
								<?php
								$item_title       = ! empty( $item['item_title'] ) ? $item['item_title'] : '';
								$item_description = ! empty( $item['item_description'] ) ? $item['item_description'] : '';

								if ( ! $item_title && ! $item_description ) {
									continue;
								}
								?>
								<div class="dt:border dt:border-mist dt:rounded-lg dt:p-4 dt:md:p-6 dt:bg-misty ">
									<?php if ( $item_title ) : ?>
										<p class="dt:mb-1 dt:font-semibold"><?php echo esc_html( $item_title ); ?></p>
									<?php endif; ?>
									<p class="dt:text-neutral-600">
										<?php if ( $item_description ) : ?>
											<?php echo esc_html( $item_description ); ?>
										<?php endif; ?>
									</p>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
