<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @since Scores 1.0.0
 * @package WordPress
 */

get_header();

if ( have_posts() ) {

	if ( is_home() ) {
		$news_intro      = function_exists( 'get_field' ) ? get_field( 'news_intro', 'option', false ) : '';
		$news_bets       = function_exists( 'get_field' ) ? get_field( 'news_bets', 'option' ) : array();
		$blog_page_id    = (int) get_option( 'page_for_posts' );
		$blog_page_title = $blog_page_id ? get_the_title( $blog_page_id ) : '';
		$blog_page_title = $blog_page_title ? $blog_page_title : __( 'Latest News', 'scores' );
		?>
		<div class="dt:px-4 dt:md:px-8 dt:py-16">
			<div class="dt:w-full dt:max-w-site dt:mx-auto">
				<div class="dt:mb-10 dt:pb-8 dt:border-b dt:border-mist">
					<h1 class="dt:text-3xl dt:font-semibold dt:mb-1"><?php echo esc_html( $blog_page_title ); ?></h1>
					<?php if ( $news_intro ) : ?>
						<div class="dt:text-neutral-600"><?php echo wp_kses_post( wpautop( $news_intro ) ); ?></div>
					<?php endif; ?>
				</div>
				<div class="dt:lg:flex dt:gap-8">
					<div class="dt:lg:w-3/4">
						<?php
						if ( ! is_paged() ) {
							the_post();
							get_template_part( 'template-parts/cards/card', 'news-featured' );
						}

						if ( have_posts() ) :
							?>
							<div class="dt:mt-6 dt:md:mt-8 dt:grid dt:grid-cols-1 dt:sm:grid-cols-2 dt:gap-6">
								<?php
								while ( have_posts() ) {
									the_post();
									get_template_part( 'template-parts/cards/card', 'news' );
								}
								?>
							</div>
						<?php endif; ?>
						<?php the_posts_pagination(); ?>
					</div>
					<div class="dt:lg:w-1/4 dt:relative dt:mt-10 dt:lg:mt-0">
						<div class="dt:sticky dt:top-6 dt:bg-white dt:border dt:border-mist dt:rounded-xl">
							<div class="dt:mb-8 dt:p-6 dt:border-b dt:border-mist">
								<h3 class="dt:text-xl dt:font-semibold">Free Bets</h3>
							</div>
							<?php if ( is_array( $news_bets ) && ! empty( $news_bets ) ) : ?>
								<div class="dt:px-6 dt:pb-6">
									<?php foreach ( $news_bets as $bet ) : ?>
										<?php if ( $bet instanceof WP_Post ) : ?>
											<?php $bet_offer = function_exists( 'get_field' ) ? get_field( 'offer', $bet->ID ) : ''; ?>
											<div class="bet-offer-item dt:flex dt:gap-3 dt:mb-4">
												<a class="bet-offer-image dt:block dt:min-w-16 dt:max-w-16 dt:mt-1" href="<?php echo esc_url( get_permalink( $bet->ID ) ); ?>">
													<?php
													echo wp_get_attachment_image(
														get_post_thumbnail_id( $bet->ID ),
														'thumbnail',
														false,
														array(
															'class' => 'bet-offer-thumbnail dt:w-full dt:rounded-md',
														)
													);
													?>
												</a>
												<div class="bet-offer-details">
													<a class="bet-offer-title dt:text-green dt:font-semibold" href="<?php echo esc_url( get_permalink( $bet->ID ) ); ?>">
														<?php echo esc_html( get_the_title( $bet->ID ) ); ?>
													</a>
													<?php if ( $bet_offer ) : ?>
														<p class="bet-offer-description dt:mt-1 dt:mb-3 dt:text-neutral-600 dt:text-sm"><?php echo esc_html( $bet_offer ); ?></p>
													<?php endif; ?>
													<a class="bet-claim-cta" href="<?php echo esc_url( get_permalink( $bet->ID ) ); ?>">
														<?php esc_html_e( 'Claim here', 'scores' ); ?>
													</a>
												</div>
											</div>
										<?php endif; ?>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	} else {
		while ( have_posts() ) {
			the_post();

			the_content();
		}
	}

} else {

	get_template_part( 'template-parts/content/content-none' );

}

get_footer();
