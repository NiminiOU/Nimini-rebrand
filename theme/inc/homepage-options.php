<?php
/**
 * Homepage option fields and helpers.
 *
 * @package Nimini_Custom
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register editable page options when ACF is active.
 */
function nimini_custom_register_page_options() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title'  => __( 'Page Options', 'nimini-custom' ),
			'menu_title'  => __( 'Page Options', 'nimini-custom' ),
			'menu_slug'   => 'nimini-page-options',
			'capability'  => 'edit_posts',
			'redirect'    => false,
			'position'    => 59,
			'icon_url'    => 'dashicons-admin-page',
			'post_id'     => 'option',
			'update_button' => __( 'Update Options', 'nimini-custom' ),
			'updated_message' => __( 'Options updated', 'nimini-custom' ),
		)
	);
}
add_action( 'acf/init', 'nimini_custom_register_page_options' );

/**
 * Register local ACF fields for the homepage.
 */
function nimini_custom_register_homepage_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_nimini_homepage_options',
			'title'    => __( 'Homepage', 'nimini-custom' ),
			'fields'   => array(
				array(
					'key'   => 'field_nimini_homepage_tab',
					'label' => __( 'Homepage', 'nimini-custom' ),
					'name'  => '',
					'type'  => 'tab',
					'placement' => 'top',
				),
				array(
					'key'     => 'field_nimini_home_hero_prefix',
					'label'   => __( 'Hero prefix', 'nimini-custom' ),
					'name'    => 'nimini_home_hero_prefix',
					'type'    => 'text',
					'default_value' => __( 'Me teeme', 'nimini-custom' ),
					'wpml_cf_preferences' => 2,
				),
				array(
					'key'          => 'field_nimini_home_hero_words',
					'label'        => __( 'Hero typing words', 'nimini-custom' ),
					'name'         => 'nimini_home_hero_words',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => __( 'Add word', 'nimini-custom' ),
					'wpml_cf_preferences' => 2,
					'sub_fields'   => array(
						array(
							'key'     => 'field_nimini_home_hero_word',
							'label'   => __( 'Word', 'nimini-custom' ),
							'name'    => 'word',
							'type'    => 'text',
							'wpml_cf_preferences' => 2,
						),
					),
				),
				array(
					'key'     => 'field_nimini_home_laptop_screen',
					'label'   => __( 'Laptop screen image', 'nimini-custom' ),
					'name'    => 'nimini_home_laptop_screen',
					'type'    => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'wpml_cf_preferences' => 1,
				),
				array(
					'key'   => 'field_nimini_home_projects_tab',
					'label' => __( 'Projects', 'nimini-custom' ),
					'name'  => '',
					'type'  => 'tab',
					'placement' => 'top',
				),
				array(
					'key'     => 'field_nimini_home_projects_heading',
					'label'   => __( 'Projects heading', 'nimini-custom' ),
					'name'    => 'nimini_home_projects_heading',
					'type'    => 'text',
					'default_value' => __( 'Meie tehtud tööd', 'nimini-custom' ),
					'wpml_cf_preferences' => 2,
				),
				array(
					'key'     => 'field_nimini_home_projects',
					'label'   => __( 'Featured projects', 'nimini-custom' ),
					'name'    => 'nimini_home_projects',
					'type'    => 'relationship',
					'post_type' => array( 'projekt' ),
					'filters' => array( 'search' ),
					'return_format' => 'id',
					'wpml_cf_preferences' => 1,
				),
				array(
					'key'   => 'field_nimini_home_services_tab',
					'label' => __( 'Services', 'nimini-custom' ),
					'name'  => '',
					'type'  => 'tab',
					'placement' => 'top',
				),
				array(
					'key'     => 'field_nimini_home_services_heading',
					'label'   => __( 'Services heading', 'nimini-custom' ),
					'name'    => 'nimini_home_services_heading',
					'type'    => 'text',
					'default_value' => __( 'Teenused', 'nimini-custom' ),
					'wpml_cf_preferences' => 2,
				),
				array(
					'key'     => 'field_nimini_home_services',
					'label'   => __( 'Featured services', 'nimini-custom' ),
					'name'    => 'nimini_home_services',
					'type'    => 'relationship',
					'post_type' => array( 'teenus' ),
					'filters' => array( 'search' ),
					'return_format' => 'id',
					'wpml_cf_preferences' => 1,
				),
				array(
					'key'   => 'field_nimini_home_testimonials_tab',
					'label' => __( 'Testimonials', 'nimini-custom' ),
					'name'  => '',
					'type'  => 'tab',
					'placement' => 'top',
				),
				array(
					'key'     => 'field_nimini_home_testimonials_heading',
					'label'   => __( 'Testimonials heading', 'nimini-custom' ),
					'name'    => 'nimini_home_testimonials_heading',
					'type'    => 'text',
					'default_value' => __( 'Kliendid räägivad', 'nimini-custom' ),
					'wpml_cf_preferences' => 2,
				),
				array(
					'key'          => 'field_nimini_home_testimonials',
					'label'        => __( 'Testimonials', 'nimini-custom' ),
					'name'         => 'nimini_home_testimonials',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Add testimonial', 'nimini-custom' ),
					'wpml_cf_preferences' => 2,
					'sub_fields'   => array(
						array(
							'key'     => 'field_nimini_home_testimonial_name',
							'label'   => __( 'Name', 'nimini-custom' ),
							'name'    => 'name',
							'type'    => 'text',
							'wpml_cf_preferences' => 2,
						),
						array(
							'key'     => 'field_nimini_home_testimonial_quote',
							'label'   => __( 'Quote', 'nimini-custom' ),
							'name'    => 'quote',
							'type'    => 'textarea',
							'rows'    => 5,
							'wpml_cf_preferences' => 2,
						),
						array(
							'key'     => 'field_nimini_home_testimonial_image',
							'label'   => __( 'Image', 'nimini-custom' ),
							'name'    => 'image',
							'type'    => 'image',
							'return_format' => 'id',
							'preview_size'  => 'thumbnail',
							'wpml_cf_preferences' => 1,
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'nimini-page-options',
					),
				),
			),
			'position' => 'normal',
			'style'    => 'default',
			'active'   => true,
		)
	);
}
add_action( 'acf/init', 'nimini_custom_register_homepage_fields' );

/**
 * Get a translatable option string.
 *
 * @param string $field    Option field name.
 * @param string $fallback Fallback string.
 * @return string
 */
function nimini_custom_home_option_text( $field, $fallback = '' ) {
	$value = function_exists( 'get_field' ) ? get_field( $field, 'option' ) : '';
	$value = $value ? $value : $fallback;

	if ( $value && has_action( 'wpml_register_single_string' ) ) {
		do_action( 'wpml_register_single_string', 'nimini-custom', 'Homepage - ' . $field, $value );
		$value = apply_filters( 'wpml_translate_single_string', $value, 'nimini-custom', 'Homepage - ' . $field );
	}

	return $value;
}

/**
 * Translate a dynamic homepage string through WPML String Translation when available.
 *
 * @param string $value String value.
 * @param string $name  String name.
 * @return string
 */
function nimini_custom_translate_home_string( $value, $name ) {
	if ( $value && has_action( 'wpml_register_single_string' ) ) {
		do_action( 'wpml_register_single_string', 'nimini-custom', 'Homepage - ' . $name, $value );
		$value = apply_filters( 'wpml_translate_single_string', $value, 'nimini-custom', 'Homepage - ' . $name );
	}

	return $value;
}

/**
 * Return a translated post ID when WPML is active.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function nimini_custom_translate_post_id( $post_id ) {
	if ( $post_id instanceof WP_Post ) {
		$post_id = $post_id->ID;
	}

	$post_id = absint( $post_id );

	if ( $post_id && has_filter( 'wpml_object_id' ) ) {
		$post_type     = get_post_type( $post_id );
		$translated_id = apply_filters( 'wpml_object_id', $post_id, $post_type, true );
		return $translated_id ? absint( $translated_id ) : $post_id;
	}

	return $post_id;
}

/**
 * Resolve an image ID/array/url into a URL.
 *
 * @param mixed  $image    Image value.
 * @param string $fallback Fallback URL.
 * @return string
 */
function nimini_custom_home_image_url( $image, $fallback = '' ) {
	if ( is_numeric( $image ) ) {
		$image_url = wp_get_attachment_image_url( absint( $image ), 'full' );
		return $image_url ? $image_url : $fallback;
	}

	if ( is_array( $image ) && ! empty( $image['url'] ) ) {
		return $image['url'];
	}

	if ( is_string( $image ) && filter_var( $image, FILTER_VALIDATE_URL ) ) {
		return $image;
	}

	return $fallback;
}
