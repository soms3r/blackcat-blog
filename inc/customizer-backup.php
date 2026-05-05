<?php
/**
 * Customizer settings.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Debug: Log that this file is being loaded.
error_log( 'BlackCat: customizer.php loaded' );

/**
 * Sanitize textarea value.
 */
function blackcat_blog_sanitize_textarea( $value ) {
	$value = (string) $value;
	$value = wp_strip_all_tags( $value );
	return trim( $value );
}

/**
 * Sanitize checkbox value.
 */
function blackcat_blog_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize select value against allowed choices.
 */
function blackcat_blog_sanitize_select( $value ) {
	$allowed = array( 'comments', 'views', 'recent' );
	return in_array( $value, $allowed, true ) ? $value : 'comments';
}

/**
 * Sanitize ad code (allow limited HTML).
 */
function blackcat_blog_sanitize_ads( $value ) {
	$allowed_tags = array(
		'a'      => array( 'href' => true, 'rel' => true, 'target' => true, 'class' => true, 'title' => true ),
		'div'    => array( 'class' => true, 'id' => true, 'style' => true ),
		'span'   => array( 'class' => true, 'id' => true, 'style' => true ),
		'ins'    => array( 'class' => true, 'style' => true, 'data-ad-client' => true, 'data-ad-slot' => true, 'data-ad-format' => true, 'data-full-width-responsive' => true ),
		'script' => array( 'src' => true, 'async' => true, 'crossorigin' => true ),
	);
	return wp_kses( $value, $allowed_tags );
}

/**
 * Register customizer settings and controls.
 */
function blackcat_blog_customize_register( $wp_customize ) {

	// ===== Sky background =====
	$wp_customize->add_section(
		'blackcat_sky',
		array(
			'title'    => __( 'Sky Background', BLACKCAT_BLOG_TEXTDOMAIN ),
			'priority' => 31,
		)
	);

	$wp_customize->add_setting(
		'blackcat_sky_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'blackcat_blog_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'blackcat_sky_enabled',
		array(
			'type'    => 'checkbox',
			'label'   => __( 'Enable time-based sky gradient background', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_sky',
		)
	);

	// ===== Hero =====
	$wp_customize->add_section(
		'blackcat_hero',
		array(
			'title'    => __( 'Homepage Hero', BLACKCAT_BLOG_TEXTDOMAIN ),
			'priority' => 33,
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'blackcat_blog_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'blackcat_hero_enabled',
		array(
			'type'    => 'checkbox',
			'label'   => __( 'Enable hero section on homepage', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_hero',
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_title',
		array(
			'default'           => __( 'BlackCat Blog', BLACKCAT_BLOG_TEXTDOMAIN ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'blackcat_hero_title',
		array(
			'type'    => 'text',
			'label'   => __( 'Hero Title', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_hero',
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_words',
		array(
			'default'           => "Retro\nModern\nEditorial\nTrusted",
			'sanitize_callback' => 'blackcat_blog_sanitize_textarea',
		)
	);

	$wp_customize->add_control(
		'blackcat_hero_words',
		array(
			'type'        => 'textarea',
			'label'       => __( 'Animated Words (one per line)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'input_attrs' => array( 'rows' => 6 ),
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_subtitle',
		array(
			'default'           => __( 'A clean magazine-style blog with modern performance.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'blackcat_hero_subtitle',
		array(
			'type'    => 'text',
			'label'   => __( 'Hero Subtitle', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_hero',
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_cta_label',
		array(
			'default'           => __( 'Browse latest', BLACKCAT_BLOG_TEXTDOMAIN ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'blackcat_hero_cta_label',
		array(
			'type'    => 'text',
			'label'   => __( 'CTA Button Label', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_hero',
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_cta_url',
		array(
			'default'           => home_url( '/' ),
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'blackcat_hero_cta_url',
		array(
			'type'    => 'url',
			'label'   => __( 'CTA Button URL', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_hero',
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_typing_speed',
		array(
			'default'           => 70,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'blackcat_hero_typing_speed',
		array(
			'type'        => 'number',
			'label'       => __( 'Typing speed (ms per char)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'input_attrs' => array( 'min' => 20, 'max' => 200 ),
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_erase_speed',
		array(
			'default'           => 35,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'blackcat_hero_erase_speed',
		array(
			'type'        => 'number',
			'label'       => __( 'Erase speed (ms per char)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'input_attrs' => array( 'min' => 10, 'max' => 200 ),
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_pause_ms',
		array(
			'default'           => 1100,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'blackcat_hero_pause_ms',
		array(
			'type'        => 'number',
			'label'       => __( 'Pause between words (ms)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'input_attrs' => array( 'min' => 200, 'max' => 5000 ),
		)
	);

	// ===== Homepage Trending Section =====
	$wp_customize->add_section(
		'blackcat_trending',
		array(
			'title'    => __( 'Homepage Trending', BLACKCAT_BLOG_TEXTDOMAIN ),
			'priority' => 32,
		)
	);

	$wp_customize->add_setting(
		'blackcat_trending_sort',
		array(
			'default'           => 'comments',
			'sanitize_callback' => 'blackcat_blog_sanitize_select',
		)
	);

	$wp_customize->add_control(
		'blackcat_trending_sort',
		array(
			'type'    => 'select',
			'label'   => __( 'Sort trending posts by', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_trending',
			'choices' => array(
				'comments' => __( 'Most Commented', BLACKCAT_BLOG_TEXTDOMAIN ),
				'views'    => __( 'Most Viewed', BLACKCAT_BLOG_TEXTDOMAIN ),
				'recent'   => __( 'Recent Posts', BLACKCAT_BLOG_TEXTDOMAIN ),
			),
		)
	);

	// ===== Post grid density =====
	$wp_customize->add_section(
		'blackcat_grid',
		array(
			'title'    => __( 'Post Grid', BLACKCAT_BLOG_TEXTDOMAIN ),
			'priority' => 34,
		)
	);

	$wp_customize->add_setting(
		'blackcat_grid_columns_desktop',
		array(
			'default'           => 4,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'blackcat_grid_columns_desktop',
		array(
			'type'        => 'number',
			'label'       => __( 'Desktop columns (min 4 recommended)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_grid',
			'input_attrs' => array( 'min' => 4, 'max' => 6 ),
		)
	);

	// ===== Footer credit =====
	$wp_customize->add_section(
		'blackcat_footer_credit',
		array(
			'title'    => __( 'Footer Credit', BLACKCAT_BLOG_TEXTDOMAIN ),
			'priority' => 41,
		)
	);

	$wp_customize->add_setting(
		'blackcat_copyright_text',
		array(
			'default'           => sprintf( __( '© %s BlackCat Blog. All rights reserved.', BLACKCAT_BLOG_TEXTDOMAIN ), gmdate( 'Y' ) ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'blackcat_copyright_text',
		array(
			'type'    => 'text',
			'label'   => __( 'Copyright text (left side)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_footer_credit',
		)
	);

	$wp_customize->add_setting(
		'blackcat_powered_by_text',
		array(
			'default'           => __( 'Powered by WordPress', BLACKCAT_BLOG_TEXTDOMAIN ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'blackcat_powered_by_text',
		array(
			'type'    => 'text',
			'label'   => __( 'Powered by text', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_footer_credit',
		)
	);

	$wp_customize->add_setting(
		'blackcat_powered_by_url',
		array(
			'default'           => 'https://wordpress.org',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'blackcat_powered_by_url',
		array(
			'type'    => 'url',
			'label'   => __( 'Powered by link URL', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_footer_credit',
		)
	);

	// ===== Sticky Sidebar =====
	$wp_customize->add_setting(
		'blackcat_sticky_sidebar',
		array(
			'default'           => true,
			'sanitize_callback' => 'blackcat_blog_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'blackcat_sticky_sidebar',
		array(
			'type'    => 'checkbox',
			'label'   => __( 'Enable sticky sidebar', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'blackcat_grid',
		)
	);

	// ===== Primary Color =====
	// Ensure 'colors' section exists.
	if ( ! $wp_customize->get_section( 'colors' ) ) {
		$wp_customize->add_section(
			'colors',
			array(
				'title'    => __( 'Colors', BLACKCAT_BLOG_TEXTDOMAIN ),
				'priority' => 40,
			)
		);
	}

	$wp_customize->add_setting(
		'blackcat_primary_color',
		array(
			'default'           => '#111827',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		'blackcat_primary_color',
		array(
			'type'    => 'color',
			'label'   => __( 'Primary Color', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section' => 'colors',
		)
	);

	// ===== Ad Slots =====
	$wp_customize->add_section(
		'blackcat_ads',
		array(
			'title'    => __( 'Ad Slots', BLACKCAT_BLOG_TEXTDOMAIN ),
			'priority' => 42,
		)
	);

	$ad_slots = array(
		'header'     => __( 'Header', BLACKCAT_BLOG_TEXTDOMAIN ),
		'sidebar_1'  => __( 'Sidebar 1', BLACKCAT_BLOG_TEXTDOMAIN ),
		'sidebar_2'  => __( 'Sidebar 2', BLACKCAT_BLOG_TEXTDOMAIN ),
		'incontent'  => __( 'In-content', BLACKCAT_BLOG_TEXTDOMAIN ),
		'footer'     => __( 'Footer', BLACKCAT_BLOG_TEXTDOMAIN ),
	);

	foreach ( $ad_slots as $key => $label ) {
		$wp_customize->add_setting(
			'blackcat_ads_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'blackcat_blog_sanitize_ads',
			)
		);

		$wp_customize->add_control(
			'blackcat_ads_' . $key,
			array(
				'type'        => 'textarea',
				'label'       => $label,
				'description' => __( 'Paste ad code (AdSense, HTML, etc.). Limited HTML allowed.', BLACKCAT_BLOG_TEXTDOMAIN ),
				'section'     => 'blackcat_ads',
				'input_attrs' => array( 'rows' => 4 ),
			)
		);
	}

}
// Use priority 20 to ensure WordPress is fully loaded.
add_action( 'customize_register', 'blackcat_blog_customize_register', 20 );