<?php
/**
 * Admin theme options page (lightweight).
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function blackcat_blog_admin_menu() {
	add_theme_page(
		__( 'BlackCat Theme Options', BLACKCAT_BLOG_TEXTDOMAIN ),
		__( 'BlackCat Options', BLACKCAT_BLOG_TEXTDOMAIN ),
		'manage_options',
		'blackcat-options',
		'blackcat_blog_render_options_page'
	);
}
add_action( 'admin_menu', 'blackcat_blog_admin_menu' );

function blackcat_blog_render_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$customize_url = admin_url( 'customize.php' );
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'BlackCat Theme Options', BLACKCAT_BLOG_TEXTDOMAIN ); ?></h1>

		<p>
			<?php echo esc_html__( 'Most design options live in the Customizer for live preview.', BLACKCAT_BLOG_TEXTDOMAIN ); ?>
		</p>

		<p>
			<a class="button button-primary" href="<?php echo esc_url( $customize_url ); ?>">
				<?php echo esc_html__( 'Open Customizer', BLACKCAT_BLOG_TEXTDOMAIN ); ?>
			</a>
		</p>

		<hr>

		<h2><?php echo esc_html__( 'Demo Import', BLACKCAT_BLOG_TEXTDOMAIN ); ?></h2>
		<p>
			<?php echo esc_html__( 'To import the pre-generated demo, install “One Click Demo Import”.', BLACKCAT_BLOG_TEXTDOMAIN ); ?>
		</p>
		<?php
		if ( function_exists( 'ocdi_import_files' ) || class_exists( 'OCDI\OneClickDemoImport' ) ) {
			echo '<p><a class="button" href="' . esc_url( admin_url( 'themes.php?page=pt-one-click-demo-import' ) ) . '">' .
				esc_html__( 'Open Demo Importer', BLACKCAT_BLOG_TEXTDOMAIN ) . '</a></p>';
		} else {
			echo '<p>' . wp_kses_post( blackcat_blog_get_plugin_install_link_html( 'one-click-demo-import', 'One Click Demo Import' ) ) . '</p>';
		}
		?>
	</div>
	<?php
}