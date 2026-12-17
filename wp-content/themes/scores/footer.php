<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @since Scores 1.0.0
 * @package WordPress
 */

?>
</main>
</div>
</div>

<footer id="colophon" class="site-footer dt:bg-white dt:border-t dt:border-mist dt:px-4 dt:md:px-8 dt:pt-16 dt:pb-8">
	<div class="site-footer-inner dt:w-full dt:max-w-site dt:mx-auto">
		<?php
		$gamble_aware_logos = function_exists( 'get_field' ) ? get_field( 'gamble_aware_logos', 'option' ) : array();
		$social_links       = function_exists( 'get_field' ) ? get_field( 'social_links', 'option' ) : array();
		if ( is_array( $gamble_aware_logos ) && ! empty( $gamble_aware_logos ) ) :
			?>
			<div class="footer-gamble-aware-logos dt:flex dt:flex-wrap dt:items-center dt:justify-center dt:gap-6 dt:pb-8 dt:border-b dt:border-mist" role="group" aria-label="<?php esc_attr_e( 'GambleAware supporters', 'scores' ); ?>">
				<?php foreach ( $gamble_aware_logos as $logo ) : ?>
					<?php if ( is_array( $logo ) && ! empty( $logo['logo'] ) ) : ?>
						<?php
						$logo_image = wp_get_attachment_image(
							(int) $logo['logo'],
							'medium',
							false,
							array(
								'class' => 'footer-gamble-aware-logo dt:block dt:w-auto dt:h-10 dt:object-contain',
							)
						);
						$logo_link = is_array( $logo['link'] ?? null ) ? $logo['link'] : array();

						if ( ! empty( $logo_link['url'] ) ) :
							$link_target = ! empty( $logo_link['target'] ) ? $logo_link['target'] : '_self';
							?>
							<a href="<?php echo esc_url( $logo_link['url'] ); ?>" target="<?php echo esc_attr( $link_target ); ?>"<?php echo '_blank' === $link_target ? ' rel="noopener noreferrer"' : ''; ?>>
								<?php echo wp_kses_post( $logo_image ); ?>
							</a>
						<?php else : ?>
							<?php echo wp_kses_post( $logo_image ); ?>
						<?php endif; ?>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="footer-bottom dt:flex dt:flex-col dt:md:flex-row dt:items-center dt:justify-between dt:pt-8 dt:gap-6">
			<?php if ( is_array( $social_links ) && ! empty( $social_links ) ) : ?>
				<nav class="footer-social-links dt:flex dt:justify-center dt:gap-5" aria-label="<?php esc_attr_e( 'Social media', 'scores' ); ?>">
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
			<div class="dt:md:flex dt:gap-6">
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
				<div class="site-info dt:text-sm dt:text-center dt:mt-4 dt:md:mt-0">
					<div class="footer-copyright dt:font-sora">
						<?php
						printf(
							/* translators: 1: Copyright symbol, 2: Current year, 3: Site name. */
							esc_html__( '%1$s Copyright %2$s %3$s.', 'scores' ),
							'&copy;',
							esc_html( date_i18n( 'Y' ) ),
							esc_html( get_bloginfo( 'name' ) )
						);
						?>
					</div>
				</div>
			</div>
			
		</div>
	</div>
</footer>
</div>

<?php wp_footer(); ?>

</body>

</html>