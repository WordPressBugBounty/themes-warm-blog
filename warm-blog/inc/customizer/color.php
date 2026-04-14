<?php

/**
 * Color Options
 */

// Site tagline color setting.
$wp_customize->add_setting(
	'warm_blog_header_tagline',
	array(
		'default'           => '#222222',
		'sanitize_callback' => 'warm_blog_sanitize_hex_color',
	)
);

$wp_customize->add_control(
	new WP_Customize_Color_Control(
		$wp_customize,
		'warm_blog_header_tagline',
		array(
			'label'   => esc_html__( 'Site tagline Color', 'warm-blog' ),
			'section' => 'colors',
		)
	)
);
