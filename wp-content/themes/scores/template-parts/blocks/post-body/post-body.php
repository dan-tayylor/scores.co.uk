<?php
/**
 * Post body content block.
 *
 * @package scores
 * @since 1.0.0
 */

$body_content = get_field( 'body_content' );

if ( $body_content ) :
	?>
	<div class="post-body-content prose">
		<?php echo wp_kses_post( $body_content ); ?>
	</div>
	<?php
endif;
