<?php
/**
 * Displays mobile nav
 *
 * @since Scores 1.0.0
 * @package WordPress
 */

$social_links       = function_exists( 'get_field' ) ? get_field( 'social_links', 'option' ) : array();
?>

<div id="site-nav-mobile" class="mobile-nav dt:fixed dt:top-24 dt:left-full dt:w-full dt:h-[100dvh] dt:z-100 dt:overflow-x-hidden dt:bg-white dt:transition-all dt:duration-300 dt:ease-bezier">
	<div class="dt:h-full dt:pt-[88px] dt:p-4 dt:overflow-y-auto">
		<?php wp_nav_menu(
			array(
				'theme_location'  => 'primary',
				'menu_class'      => 'dt:text-3xl dt:font-semibold dt:text-black dt:text-center',
				'container_class' => 'primary-menu-container',
				'items_wrap'      => '<ul id="primary-menu-list" class="%2$s">%3$s</ul>',
				'add_li_class'    => 'dt:leading-none dt:mb-4',
				'fallback_cb'     => false,
			)
		); ?>
		<div class="dt:border-t dt:border-mist dt:mt-8 dt:pt-8">
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Secondary menu', 'scores' ); ?>" class="footer-navigation dt:font-sora dt:text-sm">
					<ul class="footer-navigation-wrapper dt:flex dt:flex-wrap dt:items-center dt:justify-center dt:gap-6">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'items_wrap'     => '%3$s',
								'container'      => false,
								'depth'          => 1,
								'link_before'    => '<span>',
								'link_after'     => '</span>',
								'fallback_cb'    => false,
							)
						);
						?>
					</ul>
				</nav>
			<?php endif; ?>

			<?php if ( is_array( $social_links ) && ! empty( $social_links ) ) : ?>
				<nav class="footer-social-links dt:flex dt:justify-center dt:gap-5 dt:pt-2" aria-label="<?php esc_attr_e( 'Social media', 'scores' ); ?>">
					<?php foreach ( $social_links as $social_item ) : ?>
						<?php
						$social_link = is_array( $social_item['link'] ?? null ) ? $social_item['link'] : array();
						if ( empty( $social_link['url'] ) ) {
							continue;
						}

						$social_title    = ! empty( $social_link['title'] ) ? $social_link['title'] : __( 'Social media profile', 'scores' );
						$social_icon_id  = absint( $social_item['icon'] ?? 0 );
						$social_icon     = $social_icon_id ? wp_get_attachment_image(
							$social_icon_id,
							'thumbnail',
							false,
							array(
								'class'       => 'footer-social-icon dt:block dt:w-6 dt:h-6 dt:object-contain',
								'alt'         => '',
								'aria-hidden' => 'true',
							)
						) : '';
						$link_target     = ! empty( $social_link['target'] ) ? $social_link['target'] : '_self';

						if ( $social_icon ) {
							$social_icon_markup = $social_icon . '<span class="screen-reader-text">' . esc_html( $social_title ) . '</span>';
						} else {
							$social_icon        = scores_get_social_link_svg( $social_link['url'], 24 );
							$social_icon_markup = $social_icon ? $social_icon . esc_html( $social_title ) . '</span>' : esc_html( $social_title );
						}
						?>
						<a class="dt:inline-flex dt:items-center dt:justify-center dt:text-green dt:hover:opacity-60" href="<?php echo esc_url( $social_link['url'] ); ?>" aria-label="<?php echo esc_attr( $social_title ); ?>" target="<?php echo esc_attr( $link_target ); ?>"<?php echo '_blank' === $link_target ? ' rel="noopener noreferrer"' : ''; ?>>
							<?php echo $social_icon_markup; ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</div>