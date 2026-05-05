<?php
/**
 * Theme setup.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Setup theme defaults and register support.
 */
function blackcat_blog_setup() {
	load_theme_textdomain( BLACKCAT_BLOG_TEXTDOMAIN, get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );

	// Gutenberg alignment / wide.
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', BLACKCAT_BLOG_TEXTDOMAIN ),
			'footer'  => __( 'Footer Menu', BLACKCAT_BLOG_TEXTDOMAIN ),
		)
	);

	// Content width.
	if ( ! isset( $GLOBALS['content_width'] ) ) {
		$GLOBALS['content_width'] = 840;
	}
}
add_action( 'after_setup_theme', 'blackcat_blog_setup' );

/**
 * Register widget areas.
 */
function blackcat_blog_register_sidebars() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', BLACKCAT_BLOG_TEXTDOMAIN ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Main sidebar area.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'before_widget' => '<section id="%1$s" class="widget %2$s blackcat-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Column 1', BLACKCAT_BLOG_TEXTDOMAIN ),
			'id'            => 'footer-1',
			'before_widget' => '<section id="%1$s" class="widget %2$s blackcat-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Column 2', BLACKCAT_BLOG_TEXTDOMAIN ),
			'id'            => 'footer-2',
			'before_widget' => '<section id="%1$s" class="widget %2$s blackcat-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Column 3', BLACKCAT_BLOG_TEXTDOMAIN ),
			'id'            => 'footer-3',
			'before_widget' => '<section id="%1$s" class="widget %2$s blackcat-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Column 4', BLACKCAT_BLOG_TEXTDOMAIN ),
			'id'            => 'footer-4',
			'before_widget' => '<section id="%1$s" class="widget %2$s blackcat-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'blackcat_blog_register_sidebars' );
