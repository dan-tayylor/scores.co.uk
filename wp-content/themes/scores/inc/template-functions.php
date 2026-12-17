<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @since Scores 1.0.0
 * @package WordPress
 */

/**
 * Gets the SVG code for a given icon.
 *
 * @since Scores 1.0.0
 * @package WordPress
 *
 * @param string $group The icon group.
 * @param string $icon  The icon.
 * @param int    $size  The icon size in pixels.
 * @return string
 */
function scores_get_icon_svg( $group, $icon, $size = 24 ) {
	return scores_SVG_Icons::get_svg( $group, $icon, $size );
}


/**
 * Add a WYSIWYG body block to empty standard post editors.
 *
 * @param array                   $editor_settings Block editor settings.
 * @param WP_Block_Editor_Context $context         Block editor context.
 * @return array Block editor settings.
 */
function scores_set_post_body_block_template( $editor_settings, $context ) {
	if (
		empty( $context->post ) ||
		! ( $context->post instanceof WP_Post ) ||
		'post' !== $context->post->post_type ||
		'' !== trim( $context->post->post_content ) ||
		! class_exists( 'WP_Block_Type_Registry' ) ||
		! WP_Block_Type_Registry::get_instance()->is_registered( 'acf/post-body' )
	) {
		return $editor_settings;
	}

	$editor_settings['template']     = array(
		array( 'acf/post-body', array() ),
	);
	$editor_settings['templateLock'] = false;

	return $editor_settings;
}
add_filter( 'block_editor_settings_all', 'scores_set_post_body_block_template', 10, 2 );

/**
 * Gets a post's relative publication time.
 *
 * @param int $post_id Post ID.
 * @return string Relative publication time.
 */
function scores_get_post_time_ago( $post_id ) {
	$elapsed = max( 0, current_time( 'timestamp', true ) - get_post_time( 'U', true, $post_id ) );

	if ( $elapsed < HOUR_IN_SECONDS ) {
		$amount = max( 1, (int) floor( $elapsed / MINUTE_IN_SECONDS ) );
		$format = _n( '%d min ago', '%d mins ago', $amount, 'scores' );
	} elseif ( $elapsed < DAY_IN_SECONDS ) {
		$amount = (int) floor( $elapsed / HOUR_IN_SECONDS );
		$format = _n( '%d hour ago', '%d hours ago', $amount, 'scores' );
	} elseif ( $elapsed < WEEK_IN_SECONDS ) {
		$amount = (int) floor( $elapsed / DAY_IN_SECONDS );
		$format = _n( '%d day ago', '%d days ago', $amount, 'scores' );
	} elseif ( $elapsed < MONTH_IN_SECONDS ) {
		$amount = (int) floor( $elapsed / WEEK_IN_SECONDS );
		$format = _n( '%d week ago', '%d weeks ago', $amount, 'scores' );
	} elseif ( $elapsed < YEAR_IN_SECONDS ) {
		$amount = (int) floor( $elapsed / MONTH_IN_SECONDS );
		$format = _n( '%d month ago', '%d months ago', $amount, 'scores' );
	} else {
		$amount = (int) floor( $elapsed / YEAR_IN_SECONDS );
		$format = _n( '%d year ago', '%d years ago', $amount, 'scores' );
	}

	return sprintf( $format, number_format_i18n( $amount ) );
}

/**
 * Sets the number of posts shown on frontend listings.
 *
 * @param WP_Query $query The WordPress query.
 */
function scores_set_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() || $query->is_singular() ) {
		return;
	}

	$query->set( 'posts_per_page', 9 );
}
add_action( 'pre_get_posts', 'scores_set_posts_per_page' );

if ( ! function_exists( 'scores_post_thumbnail' ) ) {
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function scores_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>

			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div>

		<?php else : ?>

		<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php
			the_post_thumbnail(
				'post-thumbnail',
				array(
					'alt' => the_title_attribute(
						array(
							'echo' => false,
						)
					),
				)
			);
			?>
		</a>

			<?php
		endif; // End is_singular().
	}
}
