<?php
/**
 * Recommended plugins notice (lightweight).
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * After theme switch, show notice once.
 */
function blackcat_blog_after_switch_theme() {
	update_option( 'blackcat_blog_show_plugin_notice', 1, false );
}
add_action( 'after_switch_theme', 'blackcat_blog_after_switch_theme' );

/**
 * Build a safe install link (requires proper caps).
 */
function blackcat_blog_get_plugin_install_link_html( $slug, $name ) {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return '';
	}

	$url = wp_nonce_url(
		self_admin_url( 'update.php?action=install-plugin&plugin=' . rawurlencode( $slug ) ),
		'install-plugin_' . $slug
	);

	return '<a class="button" href="' . esc_url( $url ) . '">' .
		esc_html( sprintf( __( 'Install %s', BLACKCAT_BLOG_TEXTDOMAIN ), $name ) ) .
	'</a>';
}

function blackcat_blog_admin_plugin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$show = (int) get_option( 'blackcat_blog_show_plugin_notice', 0 );
	if ( 1 !== $show ) {
		return;
	}

	// Dismiss action.
	if ( isset( $_GET['blackcat_dismiss_plugins'] ) && check_admin_referer( 'blackcat_dismiss_plugins' ) ) {
		update_option( 'blackcat_blog_show_plugin_notice', 0, false );
		return;
	}

	$dismiss_url = wp_nonce_url(
		add_query_arg( array( 'blackcat_dismiss_plugins' => 1 ) ),
		'blackcat_dismiss_plugins'
	);

	// Check which plugins are not yet active.
	$missing = array();

	if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
		$missing[] = array(
			'slug' => 'elementor',
			'name' => 'Elementor',
		);
	}

	if ( ! function_exists( 'ocdi_import_files' ) && ! class_exists( 'OCDI\OneClickDemoImport' ) ) {
		$missing[] = array(
			'slug' => 'one-click-demo-import',
			'name' => 'One Click Demo Import',
		);
	}

	if ( empty( $missing ) ) {
		update_option( 'blackcat_blog_show_plugin_notice', 0, false );
		return;
	}

	?>
	<div class="notice notice-info is-dismissible">
		<p><strong><?php echo esc_html__( 'BlackCat Blog: Recommended plugins', BLACKCAT_BLOG_TEXTDOMAIN ); ?></strong></p>
		<p>
			<?php echo esc_html__( 'For the best experience, we recommend installing:', BLACKCAT_BLOG_TEXTDOMAIN ); ?>
		</p>
		<p style="display:flex; gap:10px; flex-wrap:wrap;">
			<?php foreach ( $missing as $plugin ) : ?>
				<?php echo wp_kses_post( blackcat_blog_get_plugin_install_link_html( $plugin['slug'], $plugin['name'] ) ); ?>
			<?php endforeach; ?>
		</p>
		<p>
			<a href="<?php echo esc_url( $dismiss_url ); ?>"><?php echo esc_html__( 'Dismiss', BLACKCAT_BLOG_TEXTDOMAIN ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'blackcat_blog_admin_plugin_notice' );