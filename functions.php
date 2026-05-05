<?php
/**
 * BlackCat Blog functions and definitions.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BLACKCAT_BLOG_VERSION', '1.0' );
define( 'BLACKCAT_BLOG_TEXTDOMAIN', 'blackcat-blog' );
define( 'BLACKCAT_BLOG_DIR', trailingslashit( get_template_directory() ) );
define( 'BLACKCAT_BLOG_URI', trailingslashit( get_template_directory_uri() ) );

require_once BLACKCAT_BLOG_DIR . 'inc/theme-setup.php';
require_once BLACKCAT_BLOG_DIR . 'inc/helpers.php';
require_once BLACKCAT_BLOG_DIR . 'inc/widgets.php';
require_once BLACKCAT_BLOG_DIR . 'inc/customizer.php';
require_once BLACKCAT_BLOG_DIR . 'inc/elementor-widgets.php';
require_once BLACKCAT_BLOG_DIR . 'inc/admin-options.php';
require_once BLACKCAT_BLOG_DIR . 'inc/recommended-plugins.php';
require_once BLACKCAT_BLOG_DIR . 'inc/demo-import.php';

/**
 * Enqueue scripts and styles.
 */
function blackcat_blog_enqueue_assets() {
	wp_enqueue_style(
		'blackcat-blog-bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
		array(),
		'5.3.3'
	);

	wp_enqueue_style(
		'blackcat-blog-theme',
		BLACKCAT_BLOG_URI . 'assets/css/theme.css',
		array( 'blackcat-blog-bootstrap' ),
		BLACKCAT_BLOG_VERSION
	);

	wp_enqueue_script(
		'blackcat-blog-bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
		array(),
		'5.3.3',
		true
	);

	wp_enqueue_script(
		'blackcat-blog-theme',
		BLACKCAT_BLOG_URI . 'assets/js/theme.js',
		array(),
		BLACKCAT_BLOG_VERSION,
		true
	);

	$settings = array(
		'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
		'nonce'           => wp_create_nonce( 'blackcat_blog_nonce' ),
		'infiniteScroll'  => (bool) get_theme_mod( 'blackcat_infinite_scroll', false ),

		// New: Sky gradient toggle.
		'skyEnabled'      => (bool) get_theme_mod( 'blackcat_sky_enabled', true ),

		// New: Hero typing.
		'heroEnabled'     => (bool) get_theme_mod( 'blackcat_hero_enabled', true ),
		'heroTypingSpeed' => absint( get_theme_mod( 'blackcat_hero_typing_speed', 70 ) ),
		'heroEraseSpeed'  => absint( get_theme_mod( 'blackcat_hero_erase_speed', 35 ) ),
		'heroPauseMs'     => absint( get_theme_mod( 'blackcat_hero_pause_ms', 1100 ) ),
	);

	wp_localize_script( 'blackcat-blog-theme', 'BlackCatBlog', $settings );
}
add_action( 'wp_enqueue_scripts', 'blackcat_blog_enqueue_assets' );

/**
 * Output primary color as CSS variable.
 */
function blackcat_blog_inline_css_vars() {
	$primary = get_theme_mod( 'blackcat_primary_color', '#111827' );
	$primary = sanitize_hex_color( $primary );
	if ( empty( $primary ) ) {
		$primary = '#111827';
	}

	$css = ':root{--blackcat-primary:' . $primary . ';}';
	wp_add_inline_style( 'blackcat-blog-theme', $css );
}
add_action( 'wp_enqueue_scripts', 'blackcat_blog_inline_css_vars', 20 );

/**
 * Editor styles.
 */
function blackcat_blog_add_editor_styles() {
	add_editor_style( 'assets/css/theme.css' );
}
add_action( 'after_setup_theme', 'blackcat_blog_add_editor_styles' );

/**
 * AJAX: Load more posts.
 */
function blackcat_blog_ajax_load_more_posts() {
	check_ajax_referer( 'blackcat_blog_nonce', 'nonce' );

	$paged = isset( $_POST['paged'] ) ? absint( $_POST['paged'] ) : 1;
	$paged = max( 1, $paged + 1 );

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
	);

	if ( isset( $_POST['cat'] ) && '' !== $_POST['cat'] ) {
		$query_args['cat'] = absint( $_POST['cat'] );
	}

	$q = new WP_Query( $query_args );

	ob_start();

	if ( $q->have_posts() ) {
		while ( $q->have_posts() ) {
			$q->the_post();
			get_template_part( 'template-parts/content', 'excerpt' );
		}
	}

	wp_reset_postdata();

	$html = ob_get_clean();

	wp_send_json_success(
		array(
			'html'      => $html,
			'nextPaged' => $paged,
			'hasMore'   => (bool) $q->have_posts(),
		)
	);
}
add_action( 'wp_ajax_blackcat_load_more', 'blackcat_blog_ajax_load_more_posts' );
add_action( 'wp_ajax_nopriv_blackcat_load_more', 'blackcat_blog_ajax_load_more_posts' );

/**
 * Track post views using post meta (with bot protection and rate limiting).
 */
function blackcat_blog_track_post_views( $post_id ) {
	if ( ! is_single() ) {
		return;
	}
	if ( empty( $post_id ) ) {
		$post_id = get_the_ID();
	}
	if ( ! $post_id ) {
		return;
	}

	// Skip bots/crawlers.
	if ( ! empty( $_SERVER['HTTP_USER_AGENT'] ) && preg_match( '/bot|crawl|slurp|spider|mediapartners/i', $_SERVER['HTTP_USER_AGENT'] ) ) {
		return;
	}

	// Rate limit: only count once per hour per IP.
	$ip      = ! empty( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	$cache_key = 'blackcat_viewed_' . $post_id . '_' . md5( $ip );
	if ( false !== wp_cache_get( $cache_key ) ) {
		return;
	}
	wp_cache_set( $cache_key, '1', '', HOUR_IN_SECONDS );

	$key   = 'blackcat_post_views';
	$views = (int) get_post_meta( $post_id, $key, true );
	update_post_meta( $post_id, $key, $views + 1 );
}
add_action( 'wp_head', function() {
	if ( is_single() ) {
		blackcat_blog_track_post_views( get_the_ID() );
	}
}, 10 );

/**
 * Get post views count.
 */
function blackcat_blog_get_post_views( $post_id ) {
	return (int) get_post_meta( $post_id, 'blackcat_post_views', true );
}