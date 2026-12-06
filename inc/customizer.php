<?php
/**
 * Customizer: Appearance > Customize > Zalabia House.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function zh_customize( $wp_customize ) {
	$d = zh_defaults();

	$wp_customize->add_panel( 'zh_panel', array( 'title' => __( 'Zalabia House', 'zalabia-house' ), 'priority' => 20 ) );

	/* Contact */
	$wp_customize->add_section( 'zh_contact', array( 'title' => __( 'Contact and ordering', 'zalabia-house' ), 'panel' => 'zh_panel' ) );
	$fields = array(
		'whatsapp'         => array( __( 'WhatsApp number with country code (digits only, e.g. 15550102468)', 'zalabia-house' ), 'text', 'sanitize_text_field' ),
		'whatsapp_display' => array( __( 'WhatsApp number as shown on the site', 'zalabia-house' ), 'text', 'sanitize_text_field' ),
		'instagram'        => array( __( 'Instagram profile URL', 'zalabia-house' ), 'url', 'esc_url_raw' ),
		'address'          => array( __( 'Street address (shown under Find us)', 'zalabia-house' ), 'textarea', 'sanitize_textarea_field' ),
		'map_url'          => array( __( 'Google Maps link', 'zalabia-house' ), 'url', 'esc_url_raw' ),
		'pair_discount'    => array( __( 'Pair discount in percent', 'zalabia-house' ), 'number', 'absint' ),
	);
	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting( 'zh_' . $key, array( 'default' => $d[ $key ], 'sanitize_callback' => $f[2] ) );
		$wp_customize->add_control( 'zh_' . $key, array( 'label' => $f[0], 'section' => 'zh_contact', 'type' => $f[1] ) );
	}

	/* Hours */
	$wp_customize->add_section(
		'zh_hours',
		array(
			'title'       => __( 'Opening hours', 'zalabia-house' ),
			'panel'       => 'zh_panel',
			'description' => __( 'Use 24-hour times like 14-22 (2 pm to 10 pm) or 12-24 (noon to midnight). Leave empty or write closed for a closed day.', 'zalabia-house' ),
		)
	);
	$days = array( __( 'Sunday', 'zalabia-house' ), __( 'Monday', 'zalabia-house' ), __( 'Tuesday', 'zalabia-house' ), __( 'Wednesday', 'zalabia-house' ), __( 'Thursday', 'zalabia-house' ), __( 'Friday', 'zalabia-house' ), __( 'Saturday', 'zalabia-house' ) );
	foreach ( $days as $i => $day ) {
		$wp_customize->add_setting( 'zh_hours_' . $i, array( 'default' => $d[ 'hours_' . $i ], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'zh_hours_' . $i, array( 'label' => $day, 'section' => 'zh_hours', 'type' => 'text' ) );
	}

	/* Trays */
	$wp_customize->add_section(
		'zh_trays',
		array(
			'title'       => __( 'Party trays', 'zalabia-house' ),
			'panel'       => 'zh_panel',
			'description' => __( 'One tray per line: Name | pieces | serves from | serves to | price', 'zalabia-house' ),
		)
	);
	$wp_customize->add_setting( 'zh_trays', array( 'default' => $d['trays'], 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'zh_trays', array( 'label' => __( 'Trays', 'zalabia-house' ), 'section' => 'zh_trays', 'type' => 'textarea' ) );

	/* Hero */
	$wp_customize->add_section( 'zh_hero', array( 'title' => __( 'Hero video', 'zalabia-house' ), 'panel' => 'zh_panel' ) );
	$wp_customize->add_setting( 'zh_hero_video', array( 'default' => $d['hero_video'], 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Upload_Control( $wp_customize, 'zh_hero_video', array( 'label' => __( 'Hero video (MP4, short and under 3 MB)', 'zalabia-house' ), 'section' => 'zh_hero', 'mime_type' => 'video' ) ) );
	$wp_customize->add_setting( 'zh_hero_poster', array( 'default' => $d['hero_poster'], 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'zh_hero_poster', array( 'label' => __( 'Hero still image (shown while the video loads)', 'zalabia-house' ), 'section' => 'zh_hero' ) ) );
}
add_action( 'customize_register', 'zh_customize' );
