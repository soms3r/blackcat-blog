<?php
/**
 * Customizer settings.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer panels, sections, and settings.
 */
function blackcat_blog_customize_register( $wp_customize ) {

	// ===== Panels =====
	$wp_customize->add_panel(
		'blackcat_theme_options',
		array(
			'title'       => __( 'BlackCat Theme Options', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Customize your BlackCat Blog theme.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'priority'    => 30,
		)
	);

	// ===== Sections =====
	$wp_customize->add_section(
		'blackcat_hero',
		array(
			'title'       => __( 'Hero Section', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Configure the terminal-style hero section on the homepage.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'panel'       => 'blackcat_theme_options',
		)
	);

	$wp_customize->add_section(
		'blackcat_colors',
		array(
			'title'       => __( 'Colors', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Set primary and accent colors.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'panel'       => 'blackcat_theme_options',
		)
	);

	$wp_customize->add_section(
		'blackcat_layout',
		array(
			'title'       => __( 'Layout', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Grid columns and layout settings.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'panel'       => 'blackcat_theme_options',
		)
	);

	$wp_customize->add_section(
		'blackcat_trending',
		array(
			'title'       => __( 'Trending Section', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Configure trending posts sorting.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'panel'       => 'blackcat_theme_options',
		)
	);

	$wp_customize->add_section(
		'blackcat_ads',
		array(
			'title'       => __( 'Ad Slots', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Insert ad codes (AdSense, etc.) into designated slots.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'panel'       => 'blackcat_theme_options',
		)
	);

	$wp_customize->add_section(
		'blackcat_footer',
		array(
			'title'       => __( 'Footer', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Footer text and credits.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'panel'       => 'blackcat_theme_options',
		)
	);

	$wp_customize->add_section(
		'blackcat_sidebar',
		array(
			'title'       => __( 'Sidebar', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Sidebar behavior settings.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'panel'       => 'blackcat_theme_options',
		)
	);

	// ===== Hero Settings =====
	$wp_customize->add_setting(
		'blackcat_hero_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'blackcat_hero_enabled',
		array(
			'type'        => 'checkbox',
			'label'       => __( 'Enable Hero Section', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_title',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'blackcat_hero_title',
		array(
			'label'       => __( 'Hero Title (typing animation target)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Leave blank to use site name.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_subtitle',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'blackcat_hero_subtitle',
		array(
			'label'       => __( 'Hero Subtitle (static output text)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Leave blank to use site tagline.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_words',
		array(
			'default'           => "Retro\nModern\nEditorial\nTrusted",
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'blackcat_hero_words',
		array(
			'label'       => __( 'Typing Words', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'One word per line for the typing animation.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'type'        => 'textarea',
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
			'label'       => __( 'Typing Speed (ms)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Milliseconds per character typed.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 10, 'max' => 300 ),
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
			'label'       => __( 'Erase Speed (ms)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Milliseconds per character erased.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'type'        => 'number',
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
			'label'       => __( 'Pause Between Words (ms)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'How long to wait after typing a full word.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 100, 'max' => 5000 ),
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_cta_label',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'blackcat_hero_cta_label',
		array(
			'label'       => __( 'CTA Button Label', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Leave blank to use "Browse latest".', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'blackcat_hero_cta_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'blackcat_hero_cta_url',
		array(
			'label'       => __( 'CTA Button URL', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Leave blank to use homepage URL.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_hero',
			'type'        => 'url',
		)
	);

	// ===== Colors =====
	$wp_customize->add_setting(
		'blackcat_primary_color',
		array(
			'default'           => '#111827',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'blackcat_primary_color',
			array(
				'label'   => __( 'Primary Color', BLACKCAT_BLOG_TEXTDOMAIN ),
				'section' => 'blackcat_colors',
			)
		)
	);

	// ===== Layout =====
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
			'label'       => __( 'Desktop Grid Columns', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Number of columns for post grids (2-6).', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_layout',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 2, 'max' => 6 ),
		)
	);

	$wp_customize->add_setting(
		'blackcat_infinite_scroll',
		array(
			'default'           => false,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'blackcat_infinite_scroll',
		array(
			'label'       => __( 'Enable Infinite Scroll (JS placeholder)', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Passes setting to JS. Load More button still renders.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_layout',
			'type'        => 'checkbox',
		)
	);

	// ===== Trending =====
	$wp_customize->add_setting(
		'blackcat_trending_sort',
		array(
			'default'           => 'comments',
			'sanitize_callback' => 'sanitize_key',
		)
	);
	$wp_customize->add_control(
		'blackcat_trending_sort',
		array(
			'label'       => __( 'Trending Sort By', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_trending',
			'type'        => 'select',
			'choices'     => array(
				'comments' => __( 'Comment Count', BLACKCAT_BLOG_TEXTDOMAIN ),
				'views'    => __( 'Post Views', BLACKCAT_BLOG_TEXTDOMAIN ),
				'recent'   => __( 'Most Recent', BLACKCAT_BLOG_TEXTDOMAIN ),
			),
		)
	);

	// ===== Ads =====
	$ad_slots = array(
		'header'    => __( 'Header Ad', BLACKCAT_BLOG_TEXTDOMAIN ),
		'sidebar_1' => __( 'Sidebar Ad 1', BLACKCAT_BLOG_TEXTDOMAIN ),
		'sidebar_2' => __( 'Sidebar Ad 2', BLACKCAT_BLOG_TEXTDOMAIN ),
		'incontent' => __( 'In-Content Ad', BLACKCAT_BLOG_TEXTDOMAIN ),
		'footer'    => __( 'Footer Ad', BLACKCAT_BLOG_TEXTDOMAIN ),
	);

	foreach ( $ad_slots as $slot_key => $label ) {
		$wp_customize->add_setting(
			'blackcat_ads_' . $slot_key,
			array(
				'default'           => '',
				'sanitize_callback' => 'wp_kses_post',
			)
		);
		$wp_customize->add_control(
			'blackcat_ads_' . $slot_key,
			array(
				'label'       => $label,
				'description' => __( 'Paste ad code (HTML/JS). Allowed: div, span, ins, script, a tags.', BLACKCAT_BLOG_TEXTDOMAIN ),
				'section'     => 'blackcat_ads',
				'type'        => 'textarea',
			)
		);
	}

	// ===== Footer =====
	$wp_customize->add_setting(
		'blackcat_copyright_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'blackcat_copyright_text',
		array(
			'label'       => __( 'Copyright Text', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Leave blank for default.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_footer',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'blackcat_powered_by_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'blackcat_powered_by_text',
		array(
			'label'       => __( 'Powered By Text', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Leave blank for default "Powered by WordPress".', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_footer',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'blackcat_powered_by_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'blackcat_powered_by_url',
		array(
			'label'       => __( 'Powered By URL', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Leave blank for default WordPress.org URL.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_footer',
			'type'        => 'url',
		)
	);

	// ===== Sidebar =====
	$wp_customize->add_setting(
		'blackcat_sky_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'blackcat_sky_enabled',
		array(
			'label'       => __( 'Enable Time-Based Sky Gradient', BLACKCAT_BLOG_TEXTDOMAIN ),
			'description' => __( 'Changes background gradient based on time of day.', BLACKCAT_BLOG_TEXTDOMAIN ),
			'section'     => 'blackcat_sidebar',
			'type'        => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'blackcat_blog_customize_register' );
