<?php
/**
 * "Klient" custom post type for testimonials, plus its ACF field for the quote.
 *
 * Title  = person/company name
 * Thumb  = photo
 * ACF    = kliendi_tsitaat (the quote)
 *
 * @package Nimini_Custom
 */

defined( 'ABSPATH' ) || exit;

function nimini_custom_register_klient_cpt() {
	$labels = array(
		'name'               => __( 'Kliendid', 'nimini-custom' ),
		'singular_name'      => __( 'Klient', 'nimini-custom' ),
		'menu_name'          => __( 'Kliendid', 'nimini-custom' ),
		'add_new'            => __( 'Lisa uus', 'nimini-custom' ),
		'add_new_item'       => __( 'Lisa uus klient', 'nimini-custom' ),
		'edit_item'          => __( 'Muuda klienti', 'nimini-custom' ),
		'new_item'           => __( 'Uus klient', 'nimini-custom' ),
		'view_item'          => __( 'Vaata klienti', 'nimini-custom' ),
		'search_items'       => __( 'Otsi kliente', 'nimini-custom' ),
		'not_found'          => __( 'Kliente ei leitud', 'nimini-custom' ),
		'not_found_in_trash' => __( 'Prügikastis kliente ei leitud', 'nimini-custom' ),
	);

	register_post_type( 'klient', array(
		'labels'              => $labels,
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-format-quote',
		'menu_position'       => 22,
		'capability_type'     => 'post',
		'hierarchical'        => false,
		'has_archive'         => false,
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
	) );
}
add_action( 'init', 'nimini_custom_register_klient_cpt' );

function nimini_custom_register_klient_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_nimini_klient',
		'title'  => __( 'Kliendi info', 'nimini-custom' ),
		'fields' => array(
			array(
				'key'          => 'field_kliendi_tsitaat',
				'label'        => __( 'Tsitaat', 'nimini-custom' ),
				'name'         => 'kliendi_tsitaat',
				'type'         => 'textarea',
				'instructions' => __( 'Kliendi tagasiside / tsitaat.', 'nimini-custom' ),
				'rows'         => 5,
				'required'     => 1,
				'wpml_cf_preferences' => 2,
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'klient',
				),
			),
		),
		'style'           => 'default',
		'label_placement' => 'top',
	) );
}
add_action( 'acf/init', 'nimini_custom_register_klient_fields' );
