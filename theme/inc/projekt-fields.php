<?php
/**
 * ACF field group for the 'projekt' post type — device mockup screenshots.
 *
 * @package Nimini_Custom
 */

add_action( 'acf/init', 'nimini_custom_register_projekt_fields' );

function nimini_custom_register_projekt_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_nimini_projekt_mockups',
		'title'  => __( 'Project Mockups', 'nimini-custom' ),
		'fields' => array(
			array(
				'key'           => 'field_projekti_mobiil_screenshot',
				'label'         => __( 'Mobile screenshot', 'nimini-custom' ),
				'name'          => 'projekti_mobiil_screenshot',
				'type'          => 'image',
				'instructions'  => __( 'Upload a portrait screenshot of the mobile view.', 'nimini-custom' ),
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			array(
				'key'           => 'field_projekti_desktop_screenshot',
				'label'         => __( 'Desktop screenshot', 'nimini-custom' ),
				'name'          => 'projekti_desktop_screenshot',
				'type'          => 'image',
				'instructions'  => __( 'Upload a landscape screenshot of the desktop view.', 'nimini-custom' ),
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'projekt',
				),
			),
		),
		'style'           => 'default',
		'label_placement' => 'top',
	) );
}
