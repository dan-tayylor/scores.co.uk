<?php
/**
 * Latest news.
 *
 * @package scores
 * @since 1.0.0
 */

$heading = function_exists( 'get_field' ) ? get_field( 'heading', false ) : '';
$cta = function_exists( 'get_field' ) ? get_field( 'cta', false ) : '';
$text = function_exists( 'get_field' ) ? get_field( 'text', false ) : '';

$latest_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

$block_id = 'latest-news-block';
if ( ! empty( $block['anchor'] ) ) {
	$block_id = $block['anchor'];
}

$class_name = 'latest-news-block';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
?>

<?php if ( $latest_posts->have_posts() ) : ?>
	<section id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?> dt:px-4 dt:md:px-8 dt:py-12 dt:md:py-16">
		<div class="dt:w-full dt:max-w-site dt:mx-auto">
			<div class="dt:flex dt:justify-between dt:items-center dt:mb-6">
				<h2 class="dt:text-2xl dt:md:text-3xl"><?php esc_html_e( 'Latest news', 'scores' ); ?></h2>
				<?php if ( $cta ) : ?>
					<a class="arrow-cta dt:hidden dt:md:block" href="<?php echo esc_url( $cta['url'] ); ?>"><?php echo esc_html( $cta['title'] ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( $text ) : ?>
				<div class="prose dt:mb-6 dt:text-neutral-600 dt:max-w-4xl"><?php echo wp_kses_post( $text ); ?></div>
			<?php endif; ?>
			<div class="dt:grid dt:grid-cols-1 dt:gap-6 dt:md:grid-cols-3">
				<?php
				while ( $latest_posts->have_posts() ) {
					$latest_posts->the_post();
					get_template_part( 'template-parts/cards/card', 'news' );
				}
				?>
			</div>
			<?php if ( $cta ) : ?>
				<div class="dt:flex dt:justify-center dt:mt-12 dt:md:hidden">
					<a class="bet-claim-cta bet-claim-cta-lg" href="<?php echo esc_url( $cta['url'] ); ?>"><?php echo esc_html( $cta['title'] ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>
