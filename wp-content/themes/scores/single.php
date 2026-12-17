<?php
/**
 * The template for displaying single posts.
 *
 * @package scores
 * @since 1.0.0
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();

		$post_id      = get_the_ID();
		$categories   = get_the_category( $post_id );
		$author_id    = (int) get_post_field( 'post_author', $post_id );
		$author_name  = get_the_author_meta( 'display_name', $author_id );
		$author_bio   = get_the_author_meta( 'description', $author_id );
		$author_url   = get_author_posts_url( $author_id );
		$featured_img = get_the_post_thumbnail(
			$post_id,
			'large',
			array(
				'class' => 'dt:block dt:w-full dt:max-h-[36rem] dt:rounded-xl dt:object-cover',
			)
		);
		?>
		<div class="dt:px-4 dt:py-16 dt:md:px-8 dt:md:py-20">
			<div class="dt:w-full dt:max-w-site dt:mx-auto">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'dt:mx-auto dt:max-w-[52rem]' ); ?>>
					<header class="dt:mb-8">
						<div class="dt:flex dt:flex-wrap dt:items-center dt:gap-3 dt:mb-4 dt:text-sm dt:text-neutral-600">
							<?php if($categories) { ?>
								<?php foreach ( $categories as $category ) : ?>
									<a class="dt:font-sora dt:text-xs dt:font-semibold dt:text-green dt:tracking-wide dt:uppercase dt:no-underline" href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
										<?php echo esc_html( $category->name ); ?>
									</a>
								<?php endforeach; ?>
								<span class="dt:h-1.5 dt:w-1.5 dt:rounded-full dt:bg-neutral-300"></span>
							<?php } ?>
							<time class="dt:text-sm dt:text-neutral-600" datetime="<?php echo esc_attr( get_post_time( DATE_W3C, false, $post_id ) ); ?>">
								<?php echo esc_html( scores_get_post_time_ago( $post_id ) ); ?>
							</time>
						</div>

						<h1 class="dt:mb-6 dt:text-3xl dt:md:text-5xl dt:leading-[1.1]"><?php the_title(); ?></h1>

						<div class="dt:flex dt:items-center dt:gap-3 dt:text-sm dt:text-neutral-600">
							<?php echo get_avatar( $author_id, 48, '', $author_name, array( 'class' => 'dt:h-12 dt:w-12 dt:shrink-0 dt:rounded-full' ) ); ?>
							<div>
								<span><?php esc_html_e( 'By', 'scores' ); ?></span>
								<a class="dt:font-semibold dt:text-inherit dt:no-underline" href="<?php echo esc_url( $author_url ); ?>"><?php echo esc_html( $author_name ); ?></a>
							</div>
						</div>
					</header>

					<?php if ( $featured_img ) : ?>
						<div class="dt:mb-8">
							<?php echo wp_kses_post( $featured_img ); ?>
						</div>
					<?php endif; ?>

					<div class="prose dt:text-lg dt:leading-[1.8]">
						<?php
						the_content();

						wp_link_pages(
							array(
								'before' => '<nav class="dt:mt-8 dt:flex dt:flex-wrap dt:justify-center dt:gap-2" aria-label="' . esc_attr__( 'Post pages', 'scores' ) . '">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>
				</article>

				<?php if ( $author_bio ) : ?>
					<aside class="dt:mx-auto dt:mt-12 dt:flex dt:max-w-[52rem] dt:items-center dt:gap-3 dt:rounded-xl dt:border dt:border-mist dt:bg-white dt:p-6">
						<?php echo get_avatar( $author_id, 72, '', $author_name, array( 'class' => 'dt:h-[4.5rem] dt:w-[4.5rem] dt:shrink-0 dt:rounded-full' ) ); ?>
						<div>
							<h2 class="dt:mb-2 dt:text-lg">
								<a class="dt:text-inherit dt:no-underline" href="<?php echo esc_url( $author_url ); ?>"><?php echo esc_html( $author_name ); ?></a>
							</h2>
							<p class="dt:mb-0 dt:text-neutral-600"><?php echo esc_html( $author_bio ); ?></p>
						</div>
					</aside>
				<?php endif; ?>

				<?php
				$latest_posts = new WP_Query(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 3,
						'post__not_in'        => array( $post_id ),
						'orderby'             => 'date',
						'order'               => 'DESC',
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
				if ( $latest_posts->have_posts() ) :
					?>
					<section class="dt:mt-16">
						<h2 class="dt:mb-6 dt:text-3xl"><?php esc_html_e( 'Latest news', 'scores' ); ?></h2>
						<div class="dt:grid dt:grid-cols-1 dt:gap-6 dt:md:grid-cols-3">
							<?php
							while ( $latest_posts->have_posts() ) {
								$latest_posts->the_post();
								get_template_part( 'template-parts/cards/card', 'news' );
							}
							?>
						</div>
					</section>
					<?php
				endif;
				wp_reset_postdata();
				?>
			</div>
		</div>
		<?php
	endwhile;
else :
	get_template_part( 'template-parts/content/content-none' );
endif;

get_footer();
