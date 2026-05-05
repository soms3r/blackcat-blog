<?php
/**
 * Demo import integration (One Click Demo Import).
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Provide demo import files to OCDI.
 */
function blackcat_blog_ocdi_import_files() {
	return array(
		array(
			'import_file_name'             => 'BlackCat Demo',
			'local_import_file'            => BLACKCAT_BLOG_DIR . 'demo/demo-content.xml',
			'local_import_widget_file'     => BLACKCAT_BLOG_DIR . 'demo/widgets.wie',
			'local_import_customizer_file' => BLACKCAT_BLOG_DIR . 'demo/customizer.dat',
			'import_preview_image_url'     => BLACKCAT_BLOG_URI . 'assets/images/demo-preview.jpg',
			'import_notice'                => __( 'Importing demo content may take a few minutes.', BLACKCAT_BLOG_TEXTDOMAIN ),
		),
	);
}
add_filter( 'ocdi/import_files', 'blackcat_blog_ocdi_import_files' );

/**
 * After import: set reading + menus (safe defaults).
 */
function blackcat_blog_ocdi_after_import_setup() {
	// Assign menus if they exist.
	$primary = get_term_by( 'name', 'Primary', 'nav_menu' );
	$footer  = get_term_by( 'name', 'Footer', 'nav_menu' );

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( $primary ) {
		$locations['primary'] = (int) $primary->term_id;
	}
	if ( $footer ) {
		$locations['footer'] = (int) $footer->term_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	// Optional: set homepage to "Home" if present.
	$home = get_page_by_title( 'Home' );
	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $home->ID );
	}
}
add_action( 'ocdi/after_import', 'blackcat_blog_ocdi_after_import_setup' );