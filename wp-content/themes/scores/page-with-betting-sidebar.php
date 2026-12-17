<?php
/**
 * Template Name: Page with Betting Sidebar
 * Template Post Type: page
 *
 * Displays page content alongside sticky free-bet links.
 *
 * @package scores
 * @since 1.0.0
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		$page_id      = get_the_ID();
		$hero_heading = function_exists( 'get_field' ) ? get_field( 'heading', $page_id ) : '';
		$hero_text    = function_exists( 'get_field' ) ? get_field( 'text', $page_id ) : '';
		$news_bets    = function_exists( 'get_field' ) ? get_field( 'news_bets', 'option' ) : array();

		if ( ! is_array( $news_bets ) ) {
			$news_bets = array();
		}
		?>
		<div class="dt:px-4 dt:py-12 dt:md:px-8 dt:md:py-16">
			<div class="dt:mx-auto dt:w-full dt:max-w-site">
				<?php if ( $hero_heading || $hero_text ) : ?>
					<header class="dt:mb-16 dt:pb-16 dt:md:px-4 dt:border-b dt:border-mist">
						<?php if ( $hero_heading ) : ?>
							<h1 class="dt:mb-4 dt:text-3xl dt:md:text-4xl dt:font-semibold"><?php echo esc_html( $hero_heading ); ?></h1>
						<?php endif; ?>
						<?php if ( $hero_text ) : ?>
							<div class="prose dt:max-w-4xl dt:text-neutral-600"><?php echo wp_kses_post( wpautop( $hero_text ) ); ?></div>
						<?php endif; ?>
					</header>
				<?php endif; ?>
				<div class="dt:flex dt:flex-col dt:gap-10 dt:lg:flex-row dt:lg:gap-8">
					<main id="post-<?php the_ID(); ?>" <?php post_class( 'dt:min-w-0 dt:lg:flex-1' ); ?>>
						<?php the_content(); ?>
					</main>

					<aside class="dt:relative dt:mt-2 dt:lg:mt-0 dt:lg:w-1/4 dt:lg:shrink-0" aria-label="<?php esc_attr_e( 'Free bets', 'scores' ); ?>">
						<div class="dt:sticky dt:top-6 dt:rounded-xl dt:border dt:border-mist dt:bg-white">
							<div class="dt:border-b dt:border-mist dt:p-6">
								<h2 class="dt:text-xl dt:font-semibold"><?php esc_html_e( 'Free Bets', 'scores' ); ?></h2>
							</div>
							<?php if ( ! empty( $news_bets ) ) : ?>
								<div class="dt:px-6 dt:pb-6 dt:pt-4">
									<?php foreach ( $news_bets as $sidebar_bet ) : ?>
										<?php
										if ( ! ( $sidebar_bet instanceof WP_Post ) || 'bets' !== $sidebar_bet->post_type ) {
											continue;
										}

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
