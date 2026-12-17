<?php
/**
 * News Card.
 *
 * @package scores
 * @since 1.0.0
 */

$card_id = $args ?? get_the_ID();

$image = get_the_post_thumbnail(
	$card_id,
	'small',
	array(
		'class' => 'dt:w-full dt:h-56 dt:object-cover',
	)
);

$post_title = get_the_title( $card_id );
$excerpt    = get_the_excerpt( $card_id );
$post_link  = get_the_permalink( $card_id );
$categories = get_the_category( $card_id );
$post_time  = scores_get_post_time_ago( $card_id );
?>

<article class="dt:flex dt:flex-col dt:bg-white dt:border dt:border-mist dt:rounded-xl dt:overflow-hidden">
    <div>
        <a class="dt:block" href="<?php echo esc_url( $post_link ); ?>">
            <?php echo wp_kses_post( $image ); ?>
        </a>
    </div>
    <div class="dt:flex-1 dt:flex dt:flex-col dt:justify-between dt:p-6">
        <div>
            <div class="dt:flex dt:flex-wrap dt:items-center dt:gap-4 dt:mb-3">
                <?php if($categories) { ?>
                    <?php foreach ( $categories as $cat ) : ?>
                        <span class="dt:font-sora dt:text-xs dt:font-medium dt:text-green dt:tracking-wide dt:uppercase">
                            <?php echo esc_html( $cat->name ); ?>
                        </span>
                    <?php endforeach; ?>
                    <span class="dt:h-1.5 dt:w-1.5 dt:rounded-full dt:bg-neutral-300"></span>
                 <?php } ?>
                <time class="dt:text-xs dt:text-neutral-600" datetime="<?php echo esc_attr( get_post_time( DATE_W3C, false, $card_id ) ); ?>">
                    <?php echo esc_html( $post_time ); ?>
                </time>
            </div>
            <h3 class="dt:text-xl dt:mb-3">
                <a href="<?php echo esc_url( $post_link ); ?>"><?php echo esc_html( $post_title ); ?></a>
            </h3>
        </div>
        <div class="dt:mt-6">
			<a class="arrow-cta" href="<?php echo esc_url( $post_link ); ?>">Read more</a>
		</div>
    </div>
</article>
