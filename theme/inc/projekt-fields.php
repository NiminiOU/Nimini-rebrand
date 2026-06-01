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
		'title'  => __( 'Project Details', 'nimini-custom' ),
		'fields' => array(
			array(
				'key'       => 'field_projekti_card_tab',
				'label'     => __( 'Project card', 'nimini-custom' ),
				'type'      => 'tab',
				'placement' => 'top',
			),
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
			array(
				'key'       => 'field_projekti_popup_tab',
				'label'     => __( 'Project popup', 'nimini-custom' ),
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'          => 'field_projekti_popup_pealkiri',
				'label'        => __( 'Popup title', 'nimini-custom' ),
				'name'         => 'projekti_popup_pealkiri',
				'type'         => 'text',
				'instructions' => __( 'Optional. Leave empty to use the project name.', 'nimini-custom' ),
			),
			array(
				'key'          => 'field_projekti_popup_kirjeldus',
				'label'        => __( 'Popup intro text', 'nimini-custom' ),
				'name'         => 'projekti_popup_kirjeldus',
				'type'         => 'textarea',
				'instructions' => __( 'Optional. Leave empty to use the project description or post content.', 'nimini-custom' ),
				'rows'         => 5,
				'new_lines'    => '',
			),
			array(
				'key'           => 'field_projekti_fullpage_screenshot',
				'label'         => __( 'Long homepage screenshot', 'nimini-custom' ),
				'name'          => 'projekti_fullpage_screenshot',
				'type'          => 'image',
				'instructions'  => __( 'Upload the tall full-page website image used inside the project popup.', 'nimini-custom' ),
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			array(
				'key'          => 'field_projekti_popup_url',
				'label'        => __( 'Project website URL', 'nimini-custom' ),
				'name'         => 'projekti_popup_url',
				'type'         => 'url',
				'instructions' => __( 'Optional. Adds a button inside the popup.', 'nimini-custom' ),
			),
			array(
				'key'           => 'field_projekti_popup_cta_tekst',
				'label'         => __( 'Popup button text', 'nimini-custom' ),
				'name'          => 'projekti_popup_cta_tekst',
				'type'          => 'text',
				'instructions'  => __( 'Used only when the project website URL is filled.', 'nimini-custom' ),
				'default_value' => __( 'Vaata kodulehte', 'nimini-custom' ),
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
