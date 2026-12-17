<?php
/**
 * Featured bets.
 *
 * @package scores
 * @since 1.0.0
 */

$heading = function_exists( 'get_field' ) ? get_field( 'heading' ) : '';
$text    = function_exists( 'get_field' ) ? get_field( 'text' ) : '';
$cta     = function_exists( 'get_field' ) ? get_field( 'cta' ) : '';
$bets    = function_exists( 'get_field' ) ? get_field( 'bets' ) : array();

if ( ! is_array( $cta ) || empty( $cta['url'] ) ) {
	$cta = array();
}

$cta_title = ! empty( $cta['title'] ) ? $cta['title'] : __( 'See all', 'scores' );

$block_id = 'featured-bets-block';
if ( ! empty( $block['anchor'] ) ) {
	$block_id = $block['anchor'];
}

$class_name = 'featured-bets-block';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}

if ( ! is_array( $bets ) || empty( $bets ) ) {
	return;
}
?>

<section id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( $class_name ); ?> dt:px-4 dt:md:px-8 dt:py-16">
	<div class="dt:w-full dt:max-w-site dt:mx-auto">
		<?php if ( $heading || $text || $cta ) : ?>
			<div class="dt:mb-8">
				<div class="dt:mb-6 dt:flex dt:items-center dt:justify-between">
					<?php if ( $heading ) : ?>
						<h2 class="dt:text-2xl dt:md:text-3xl dt:font-semibold"><?php echo esc_html( $heading ); ?></h2>
					<?php endif; ?>
					<?php if ( $cta ) : ?>
						<a class="arrow-cta dt:hidden dt:md:block" href="<?php echo esc_url( $cta['url'] ); ?>"><?php echo esc_html( $cta_title ); ?></a>
					<?php endif; ?>
				</div>
				<?php if ( $text ) : ?>
					<div class="prose prose-sm dt:text-neutral-600 dt:max-w-4xl"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="dt:grid dt:grid-cols-1 dt:gap-6 dt:sm:grid-cols-2 dt:lg:grid-cols-4">
			<?php foreach ( $bets as $bet ) : ?>
				<?php
				if ( ! ( $bet instanceof WP_Post ) || 'bets' !== $bet->post_type ) {
					continue;
				}

				$bet_id   = $bet->ID;
				$bet_url  = get_permalink( $bet_id );
				$offer  = function_exists( 'get_field' ) ? get_field( 'offer', $bet_id ) : '';

				?>
				<article class="dt:flex dt:flex-col dt:justify-between dt:rounded-xl dt:border dt:border-mist dt:bg-white dt:px-4 dt:py-6">
					<div class="">
						<?php if ( has_post_thumbnail( $bet_id ) ) : ?>
							<a class="dt:mt-1 dt:block dt:min-w-16 dt:max-w-16 dt:mb-4" href="<?php echo esc_url( $bet_url ); ?>" aria-label="<?php echo esc_attr( get_the_title( $bet_id ) ); ?>">
								<?php
								echo wp_get_attachment_image(
									get_post_thumbnail_id( $bet_id ),
									'thumbnail',
									false,
									array(
										'class' => 'bet-offer-thumbnail dt:w-full dt:rounded-md',
									)
								);
								?>
							</a>
						<?php endif; ?>
					
							<h3 class="dt:mb-2 dt:text-xl dt:font-semibold">
								<a class="dt:text-green" href="<?php echo esc_url( $bet_url ); ?>"><?php echo esc_html( get_the_title( $bet_id ) ); ?></a>
							</h3>
							<?php if ( $offer ) : ?>
								<p class="dt:mb-3 dt:text-sm"><?php echo esc_html( $offer ); ?></p>
							<?php endif; ?>
							
			
					</div>
					<div class="dt:mt-4">
								<a class="bet-claim-cta" href="<?php echo esc_url( $bet_url ); ?>"><?php esc_html_e( 'Read more', 'scores' ); ?></a>
							</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php if ( $cta ) : ?>
			<div class="dt:mt-12 dt:flex dt:justify-center dt:md:hidden">
				<a class="bet-claim-cta bet-claim-cta-lg" href="<?php echo esc_url( $cta['url'] ); ?>"><?php echo esc_html( $cta_title ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
