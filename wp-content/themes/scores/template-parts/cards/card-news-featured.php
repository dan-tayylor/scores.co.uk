<?php
/**
 * Featured news card.
 *
 * @package scores
 * @since 1.0.0
 */

$card_id    = get_the_ID();
$image      = get_the_post_thumbnail(
	$card_id,
	'large',
	array(
		'class' => 'dt:w-full dt:h-full dt:min-h-56 dt:sm:min-h-90 dt:object-cover',
	)
);
$post_title = get_the_title( $card_id );
$excerpt    = get_the_excerpt( $card_id );
$post_link  = get_the_permalink( $card_id );
$categories = get_the_category( $card_id );
$post_time  = scores_get_post_time_ago( $card_id );
?>

<article class="dt:sm:flex dt:gap-6 dt:bg-white dt:border dt:border-mist dt:rounded-xl dt:overflow-hidden">
	<div class="dt:sm:w-1/2">
		<a class="dt:block dt:h-full" href="<?php echo esc_url( $post_link ); ?>">
			<?php echo wp_kses_post( $image ); ?>
		</a>
	</div>
	<div class="dt:flex dt:flex-col dt:justify-center dt:p-6 dt:sm:w-1/2 dt:md:p-10">
		
		<div class="dt:flex dt:flex-wrap dt:items-center dt:gap-4 dt:mb-3">
			<?php if($categories) { ?>
				<?php foreach ( $categories as $cat ) : ?>
					<div class="dt:font-sora dt:text-xs dt:font-medium dt:text-green dt:tracking-wide dt:uppercase">
						<?php echo esc_html( $cat->name ); ?>
					</div>
				<?php endforeach; ?>
				<span class="dt:h-1.5 dt:w-1.5 dt:rounded-full dt:bg-neutral-300"></span>
			<?php } ?>
			<time class="dt:text-xs dt:text-neutral-600" datetime="<?php echo esc_attr( get_post_time( DATE_W3C, false, $card_id ) ); ?>">
				<?php echo esc_html( $post_time ); ?>
			</time>
		</div>
		<h3 class="dt:text-xl dt:sm:text-2xl dt:md:text-3xl dt:font-semibold dt:mb-3">
			<a href="<?php echo esc_url( $post_link ); ?>"><?php echo esc_html( $post_title ); ?></a>
		</h3>
		<div class="prose dt:text-neutral-600">
			<?php echo wp_kses_post( $excerpt ); ?>
		</div>
		<div class="dt:mt-6">
			<a class="arrow-cta" href="<?php echo esc_url( $post_link ); ?>">Read more</a>
		</div>
	</div>
</article>
