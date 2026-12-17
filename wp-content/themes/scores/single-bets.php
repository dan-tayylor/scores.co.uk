<?php
/**
 * The template for displaying single Bets posts.
 *
 * @package scores
 * @since 1.0.0
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();

		$bet_id   = get_the_ID();
		$offer    = function_exists( 'get_field' ) ? get_field( 'offer', $bet_id ) : '';
		$bet_text = function_exists( 'get_field' ) ? get_field( 'text', $bet_id ) : '';
		$news_bets = function_exists( 'get_field' ) ? get_field( 'news_bets', 'option' ) : array();
		$link	= function_exists( 'get_field' ) ? get_field( 'link', $bet_id ) : '';
		?>
		<div class="dt:px-4 dt:py-16 dt:md:px-8 dt:md:py-20">
			<div class="dt:w-full dt:max-w-site dt:mx-auto">
				<header class="dt:sm:flex dt:gap-10 dt:mb-8 dt:sm:mb-12 dt:border-b dt:border-mist dt:pb-8">
					<?php if ( has_post_thumbnail( $bet_id ) ) : ?>
						<figure class="dt:mb-8">
							<?php
							echo get_the_post_thumbnail(
								$bet_id,
								'large',
								array(
									'class' => 'dt:block dt:max-w-32 dt:lg:max-w-60 dt:rounded-lg',
								)
							);
							?>
						</figure>
					<?php endif; ?>
					<div class="dt:pt-2">
						<h1 class="dt:mb-4 dt:text-4xl"><?php the_title(); ?></h1>
						<?php if ( $offer ) : ?>
							<p class="dt:font-sora dt:text-2xl dt:font-semibold dt:md:text-3xl"><?php echo esc_html( $offer ); ?></p>
						<?php endif; ?>
						<?php if ( $link ) : ?>
							<a class="bet-claim-cta bet-claim-cta-lg dt:mt-6" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'Claim here', 'scores' ); ?></a>
						<?php endif; ?>
					</div>
				</header>
				<div class="dt:flex dt:flex-col dt:gap-10 dt:lg:flex-row dt:lg:gap-8">
					<main class="dt:min-w-0 dt:lg:flex-1">
						<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
							<?php if ( $bet_text ) : ?>
								<div class="prose dt:text-lg dt:leading-[1.8]">
									<?php echo wp_kses_post( $bet_text ); ?>
								</div>
							<?php endif; ?>

							<?php if ( trim( get_the_content() ) ) : ?>
								<div class="prose dt:mt-8 dt:text-lg dt:leading-[1.8]">
									<?php the_content(); ?>
								</div>
							<?php endif; ?>
						</article>
					</main>

					<aside class="dt:relative dt:mt-2 dt:lg:mt-0 dt:lg:w-1/4 dt:lg:shrink-0">
						<div class="dt:sticky dt:top-6 dt:rounded-xl dt:border dt:border-mist dt:bg-white">
							<div class="dt:border-b dt:border-mist dt:p-6">
								<h2 class="dt:text-xl dt:font-semibold"><?php esc_html_e( 'Free Bets', 'scores' ); ?></h2>
							</div>
							<?php if ( is_array( $news_bets ) && ! empty( $news_bets ) ) : ?>
								<div class="dt:px-6 dt:pb-6 dt:pt-4">
									<?php foreach ( $news_bets as $sidebar_bet ) : ?>
										<?php if ( $sidebar_bet instanceof WP_Post ) : ?>
											<?php
											$sidebar_bet_id = $sidebar_bet->ID;
											$sidebar_offer  = function_exists( 'get_field' ) ? get_field( 'offer', $sidebar_bet_id ) : '';
											$sidebar_link   = get_permalink( $sidebar_bet_id );
											?>
											<div class="dt:mb-8 dt:last:mb-0 dt:flex dt:gap-3">
												<?php if ( has_post_thumbnail( $sidebar_bet_id ) ) : ?>
													<a class="dt:mt-1 dt:block dt:min-w-16 dt:max-w-16" href="<?php echo esc_url( $sidebar_link ); ?>" aria-label="<?php echo esc_attr( get_the_title( $sidebar_bet_id ) ); ?>">
														<?php
														echo get_the_post_thumbnail(
															$sidebar_bet_id,
															'thumbnail',
															array(
																'class' => 'dt:w-full dt:rounded-md',
															)
														);
														?>
													</a>
												<?php endif; ?>
												<div>
													<a class="dt:font-semibold dt:text-green" href="<?php echo esc_url( $sidebar_link ); ?>"><?php echo esc_html( get_the_title( $sidebar_bet_id ) ); ?></a>
													<?php if ( $sidebar_offer ) : ?>
														<p class="dt:mt-1 dt:mb-3 dt:text-sm dt:text-neutral-600"><?php echo esc_html( $sidebar_offer ); ?></p>
													<?php endif; ?>
													<a class="bet-claim-cta" href="<?php echo esc_url( $sidebar_link ); ?>"><?php esc_html_e( 'Claim here', 'scores' ); ?></a>
												</div>
											</div>
										<?php endif; ?>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</aside>
				</div>
			</div>
		</div>
		<?php
	endwhile;
else :
	get_template_part( 'template-parts/content/content-none' );
endif;

get_footer();
