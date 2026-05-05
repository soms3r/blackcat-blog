<?php
/**
 * Minimal Customizer test.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function blackcat_test_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'blackcat_test',
		array(
			'title'    => 'BlackCat Test',
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'blackcat_test_setting',
		array(
			'default' => 'test',
		)
	);

	$wp_customize->add_control(
		'blackcat_test_setting',
		array(
			'type'    => 'text',
			'label'   => 'Test Setting',
			'section' => 'blackcat_test',
		)
	);
}
add_action( 'customize_register', 'blackcat_test_customizer', 10 );
