<?php
/**
 * Bets list.
 *
 * @package scores
 * @since 1.0.0
 */

$heading = function_exists( 'get_field' ) ? get_field( 'heading', false ) : '';
$intro = function_exists( 'get_field' ) ? get_field( 'text', false ) : '';
$bets       = get_posts(
	array(
		'post_type'      => 'bets',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$block_id = 'bets-list-block';
if ( ! empty( $block['anchor'] ) ) {
	$block_id = $block['anchor'];
}

$class_name = 'bets-list-block';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
?>

<section id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?> dt:px-4 dt:md:px-8 dt:py-16">
	<div class="dt:w-full dt:max-w-site dt:mx-auto">
		<div class="dt:mb-10">
			<div class="dt:max-w-5xl">
				<h2 class="dt:text-3xl dt:font-semibold dt:mb-1"><?php echo esc_html( $heading ); ?></h2>
				<?php if ( $intro ) : ?>
					<div class="dt:text-neutral-600"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div>
				<?php else : ?>
					<p class="dt:text-neutral-600"><?php esc_html_e( 'Breaking stories, transfer updates and match analysis from across the football world.', 'scores' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $bets ) : ?>
			<div class="dt:space-y-4">
				<?php foreach ( $bets as $bet ) : ?>
					<?php
					$bet_id   = $bet->ID;
					$bet_link = get_permalink( $bet_id );
					$offer    = function_exists( 'get_field' ) ? get_field( 'offer', $bet_id ) : '';
					$text    = function_exists( 'get_field' ) ? get_field( 'text', $bet_id ) : '';
					$link	= function_exists( 'get_field' ) ? get_field( 'link', $bet_id ) : '';
					?>
					<article class="dt:md:flex dt:gap-4 dt:sm:gap-8 dt:p-6 dt:border dt:border-mist dt:rounded-xl">
						<?php if ( has_post_thumbnail( $bet_id ) ) : ?>
							<a class="dt:block dt:w-20 dt:h-20 dt:sm:w-28 dt:sm:h-28 dt:shrink-0 dt:overflow-hidden dt:rounded-lg dt:mb-4 dt:md:mb-0" href="<?php echo esc_url( $bet_link ); ?>" aria-label="<?php echo esc_attr( get_the_title( $bet_id ) ); ?>">
								<?php
								echo get_the_post_thumbnail(
									$bet_id,
									'medium',
									array(
										'class' => 'dt:w-full dt:h-full dt:object-cover',
									)
								);
								?>
							</a>
						<?php endif; ?>

						<div class="dt:lg:flex dt:flex-1 dt:flex-col dt:gap-16 dt:sm:flex-row dt:sm:items-center dt:sm:justify-between">	
							<div>
								<h3 class="dt:text-xl dt:font-semibold dt:max-w-44 dt:min-w-44 dt:mt-1 dt:mb-2">
									<a class="dt:text-green" href="<?php echo esc_url( $bet_link ); ?>"><?php echo esc_html( get_the_title( $bet_id ) ); ?></a>
								</h3>
								<div>
									<?php if ( $offer ) : ?>
										<p class="dt:font-sora dt:text-2xl dt:md:text-3xl dt:text-charcoal dt:font-semibold"><?php echo esc_html( $offer ); ?></p>
									<?php endif; ?>
									<?php if ( $text ) : ?>
										<div class="prose dt:mt-2 dt:text-sm dt:text-neutral-600"><?php echo wp_kses_post( $text ); ?></div>
									<?php endif; ?>
								</div>
							</div>
							<div class="dt:flex dt:flex-wrap dt:md:flex-nowrap dt:gap-4 dt:mt-6 dt:lg:mt-0">
								<a class="bet-claim-cta bet-claim-cta-lg bet-claim-cta-outline" href="<?php echo esc_url( $bet_link ); ?>">Read more</a>
								<?php if( $link ) { ?>
									<a class="bet-claim-cta bet-claim-cta-lg" href="<?php echo esc_url( $link ); ?>" target="_blank">
										<?php esc_html_e( 'Claim here', 'scores' ); ?>
									</a>
								<?php } ?>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
