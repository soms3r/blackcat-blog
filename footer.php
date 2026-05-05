<?php
/**
 * Footer template.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

		<?php
		$footer_ad = blackcat_blog_get_ad_code( 'footer' );
		if ( ! empty( $footer_ad ) ) :
			?>
			<div class="blackcat-ad blackcat-ad--footer mt-3">
				<?php echo $footer_ad; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
</main>

<footer class="blackcat-footer">
	<div class="blackcat-container py-4">

		<div class="row g-4 mb-4">
			<div class="col-12 col-md-3">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php endif; ?>
			</div>
			<div class="col-12 col-md-3">
				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				<?php endif; ?>
			</div>
			<div class="col-12 col-md-3">
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php endif; ?>
			</div>
			<div class="col-12 col-md-3">
				<?php if ( is_active_sidebar( 'footer-4' ) ) : ?>
					<?php dynamic_sidebar( 'footer-4' ); ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="blackcat-footer-bottom d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2">
		<div class="blackcat-copyright">
			<?php
			$default_cr = sprintf( esc_html__( '© %s BlackCat Blog. All rights reserved.', BLACKCAT_BLOG_TEXTDOMAIN ), gmdate( 'Y' ) );
			$cr_text    = (string) get_theme_mod( 'blackcat_copyright_text', $default_cr );
			if ( ! empty( $cr_text ) ) {
				echo wp_kses_post( $cr_text );
			}
			?>
			</div>

			<div class="blackcat-poweredby">
				<?php
				$pb_text = (string) get_theme_mod( 'blackcat_powered_by_text', __( 'Powered by WordPress', BLACKCAT_BLOG_TEXTDOMAIN ) );
				$pb_url  = (string) get_theme_mod( 'blackcat_powered_by_url', 'https://wordpress.org' );

				if ( ! empty( $pb_text ) ) {
					if ( ! empty( $pb_url ) ) {
						echo '<a href="' . esc_url( $pb_url ) . '" rel="nofollow noopener" target="_blank">' . esc_html( $pb_text ) . '</a>';
					} else {
						echo esc_html( $pb_text );
					}
				}
				?>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>