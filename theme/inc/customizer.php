<?php
/**
 * Tailwind Theme Theme Customizer
 *
 * @package Nimini-custom
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function tailwindtheme_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial( 'blogname', array(
			'selector'        => '.site-title a',
			'render_callback' => 'tailwindtheme_customize_partial_blogname',
		) );
		$wp_customize->selective_refresh->add_partial( 'blogdescription', array(
			'selector'        => '.site-description',
			'render_callback' => 'tailwindtheme_customize_partial_blogdescription',
		) );
	}



	$wp_customize->add_section('tailwind_custom_social_icons_section',
        array(
            'title' => 'Social Icons + Header button'
        ));

	$wp_customize->add_setting('tailwind_facebook', array(
	    'default' => ''
    ));

    $wp_customize->add_setting('tailwind_twitter', array(
        'default' => ''
    ));

    $wp_customize->add_setting('tailwind_instagram', array(
        'default' => ''
    ));

    $wp_customize->add_setting('tailwind_headerbutton', array(
        'default' => ''
    ));
    $wp_customize->add_setting('tailwind_privacy', array(
        'default' => ''
    ));
    $wp_customize->add_setting('tailwind_selling', array(
        'default' => ''
    ));

    $wp_customize->add_control('tailwind_facebook_control',array(
        'label' => 'Facebook URL',
        'settings' => 'tailwind_facebook',
        'section' => 'tailwind_custom_social_icons_section'
    ));

    $wp_customize->add_control('tailwind_twitter_control',array(
        'label' => 'Twitter URL',
        'settings' => 'tailwind_twitter',
        'section' => 'tailwind_custom_social_icons_section'
    ));

    $wp_customize->add_control('tailwind_instagram_control',array(
        'label' => 'Instragram URL',
        'settings' => 'tailwind_instagram',
        'section' => 'tailwind_custom_social_icons_section'
    ));

    $wp_customize->add_control('tailwind_headerbutton_control',array(
        'label' => 'Header Button URL',
        'settings' => 'tailwind_headerbutton',
        'section' => 'tailwind_custom_social_icons_section'
    ));
    $wp_customize->add_control('tailwind_privacy_control',array(
        'label' => 'Privacy Policy Page URL',
        'settings' => 'tailwind_privacy',
        'section' => 'tailwind_custom_social_icons_section'
    ));
	    $wp_customize->add_control('tailwind_selling_control',array(
	        'label' => 'Terms of Sale Page URL',
	        'settings' => 'tailwind_selling',
	        'section' => 'tailwind_custom_social_icons_section'
	    ));

		$wp_customize->add_section(
			'nimini_footer_cta_section',
			array(
				'title'    => __( 'Footer CTA', 'nimini-custom' ),
				'priority' => 160,
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_cta_intro',
			array(
				'default'           => __( 'Soovid meiega koostööd teha?', 'nimini-custom' ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_cta_link_text',
			array(
				'default'           => __( 'Võta meiega ühendust ja Sa ei kahetse!', 'nimini-custom' ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_cta_link_url',
			array(
				'default'           => '#',
				'sanitize_callback' => 'nimini_custom_sanitize_url_or_fragment',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_cta_intro_control',
			array(
				'label'    => __( 'Intro text', 'nimini-custom' ),
				'settings' => 'nimini_footer_cta_intro',
				'section'  => 'nimini_footer_cta_section',
				'type'     => 'text',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_cta_link_text_control',
			array(
				'label'    => __( 'Underlined link text', 'nimini-custom' ),
				'settings' => 'nimini_footer_cta_link_text',
				'section'  => 'nimini_footer_cta_section',
				'type'     => 'text',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_cta_link_url_control',
			array(
				'label'    => __( 'Link URL', 'nimini-custom' ),
				'settings' => 'nimini_footer_cta_link_url',
				'section'  => 'nimini_footer_cta_section',
				'type'     => 'url',
			)
		);

		$wp_customize->add_section(
			'nimini_footer_main_section',
			array(
				'title'    => __( 'Footer Main Content', 'nimini-custom' ),
				'priority' => 161,
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_logo_light',
			array(
				'default'           => get_template_directory_uri() . '/images/Nim-logo.svg',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'nimini_footer_logo_light_control',
				array(
					'label'    => __( 'Logo for light footer text', 'nimini-custom' ),
					'settings' => 'nimini_footer_logo_light',
					'section'  => 'nimini_footer_main_section',
				)
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_logo_dark',
			array(
				'default'           => get_template_directory_uri() . '/images/Nim-logo-must.svg',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'nimini_footer_logo_dark_control',
				array(
					'label'    => __( 'Logo for dark mode footer text', 'nimini-custom' ),
					'settings' => 'nimini_footer_logo_dark',
					'section'  => 'nimini_footer_main_section',
				)
			)
		);

		$footer_main_controls = array(
			'nimini_footer_logo_alt' => array(
				'default' => __( 'Nimini', 'nimini-custom' ),
				'label'   => __( 'Logo alt text', 'nimini-custom' ),
				'type'    => 'text',
			),
			'nimini_footer_logo_url' => array(
				'default'  => home_url( '/' ),
				'label'    => __( 'Logo URL', 'nimini-custom' ),
				'type'     => 'url',
				'sanitize' => 'nimini_custom_sanitize_url_or_fragment',
			),
			'nimini_footer_tagline' => array(
				'default'  => __( "Teeme Sinu äri\nnähtavaks!", 'nimini-custom' ),
				'label'    => __( 'Tagline', 'nimini-custom' ),
				'type'     => 'textarea',
				'sanitize' => 'sanitize_textarea_field',
			),
			'nimini_footer_contact_heading' => array(
				'default' => __( 'Võta ühendust!', 'nimini-custom' ),
				'label'   => __( 'Contact heading', 'nimini-custom' ),
				'type'    => 'text',
			),
			'nimini_footer_contact_phone' => array(
				'default' => '5342276',
				'label'   => __( 'Contact phone', 'nimini-custom' ),
				'type'    => 'text',
			),
			'nimini_footer_contact_email' => array(
				'default'  => 'info@nimini.ee',
				'label'    => __( 'Contact email', 'nimini-custom' ),
				'type'     => 'email',
				'sanitize' => 'sanitize_email',
			),
			'nimini_footer_company_name' => array(
				'default' => __( 'Nimini OÜ', 'nimini-custom' ),
				'label'   => __( 'Company name', 'nimini-custom' ),
				'type'    => 'text',
			),
			'nimini_footer_company_address' => array(
				'default'  => __( 'Virvatule 4, Harjumaa, Eesti', 'nimini-custom' ),
				'label'    => __( 'Company address', 'nimini-custom' ),
				'type'     => 'textarea',
				'sanitize' => 'sanitize_textarea_field',
			),
			'nimini_footer_legal_text' => array(
				'default'     => __( 'Kõik õigused kaitstud © {year} NIMINI | NIMINI OÜ', 'nimini-custom' ),
				'label'       => __( 'Legal text', 'nimini-custom' ),
				'description' => __( 'Use {year} where the current year should appear.', 'nimini-custom' ),
				'type'        => 'text',
			),
		);

		foreach ( $footer_main_controls as $setting_id => $control ) {
			$wp_customize->add_setting(
				$setting_id,
				array(
					'default'           => $control['default'],
					'sanitize_callback' => isset( $control['sanitize'] ) ? $control['sanitize'] : 'sanitize_text_field',
				)
			);

			$wp_customize->add_control(
				$setting_id . '_control',
				array(
					'label'       => $control['label'],
					'description' => isset( $control['description'] ) ? $control['description'] : '',
					'settings'    => $setting_id,
					'section'     => 'nimini_footer_main_section',
					'type'        => $control['type'],
				)
			);
		}

		$wp_customize->add_section(
			'nimini_footer_partner_section',
			array(
				'title'    => __( 'Footer Partner Badge', 'nimini-custom' ),
				'priority' => 162,
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_partner_logo_light',
			array(
				'default'           => get_template_directory_uri() . '/images/veebimajutus-helee.svg',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'nimini_footer_partner_logo_light_control',
				array(
					'label'    => __( 'Partner badge for light footer text', 'nimini-custom' ),
					'settings' => 'nimini_footer_partner_logo_light',
					'section'  => 'nimini_footer_partner_section',
				)
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_partner_logo_dark',
			array(
				'default'           => get_template_directory_uri() . '/images/veebimajutus-tume.svg',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'nimini_footer_partner_logo_dark_control',
				array(
					'label'    => __( 'Partner badge for dark mode footer text', 'nimini-custom' ),
					'settings' => 'nimini_footer_partner_logo_dark',
					'section'  => 'nimini_footer_partner_section',
				)
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_partner_alt',
			array(
				'default'           => __( 'Veebimajutus', 'nimini-custom' ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_partner_alt_control',
			array(
				'label'    => __( 'Partner badge alt text', 'nimini-custom' ),
				'settings' => 'nimini_footer_partner_alt',
				'section'  => 'nimini_footer_partner_section',
				'type'     => 'text',
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_partner_url',
			array(
				'default'           => home_url( '/' ),
				'sanitize_callback' => 'nimini_custom_sanitize_url_or_fragment',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_partner_url_control',
			array(
				'label'    => __( 'Partner badge URL', 'nimini-custom' ),
				'settings' => 'nimini_footer_partner_url',
				'section'  => 'nimini_footer_partner_section',
				'type'     => 'url',
			)
		);

		$wp_customize->add_section(
			'nimini_footer_client_logos_section',
			array(
				'title'       => __( 'Footer Client Logo Slider', 'nimini-custom' ),
				'description' => __( 'Add up to 10 logos. Each logo can have its own URL and alt label.', 'nimini-custom' ),
				'priority'    => 163,
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_client_logos_heading',
			array(
				'default'           => __( 'Meie koostööpartnerid', 'nimini-custom' ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_client_logos_heading_control',
			array(
				'label'    => __( 'Slider heading', 'nimini-custom' ),
				'settings' => 'nimini_footer_client_logos_heading',
				'section'  => 'nimini_footer_client_logos_section',
				'type'     => 'text',
			)
		);

		for ( $logo_index = 1; $logo_index <= 10; $logo_index++ ) {
			$wp_customize->add_setting(
				'nimini_footer_client_logo_' . $logo_index . '_image',
				array(
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					'nimini_footer_client_logo_' . $logo_index . '_image_control',
					array(
						'label'    => sprintf( __( 'Client logo %d image', 'nimini-custom' ), $logo_index ),
						'settings' => 'nimini_footer_client_logo_' . $logo_index . '_image',
						'section'  => 'nimini_footer_client_logos_section',
					)
				)
			);

			$wp_customize->add_setting(
				'nimini_footer_client_logo_' . $logo_index . '_label',
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				)
			);

			$wp_customize->add_control(
				'nimini_footer_client_logo_' . $logo_index . '_label_control',
				array(
					'label'    => sprintf( __( 'Client logo %d label', 'nimini-custom' ), $logo_index ),
					'settings' => 'nimini_footer_client_logo_' . $logo_index . '_label',
					'section'  => 'nimini_footer_client_logos_section',
					'type'     => 'text',
				)
			);

			$wp_customize->add_setting(
				'nimini_footer_client_logo_' . $logo_index . '_url',
				array(
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
				)
			);

			$wp_customize->add_control(
				'nimini_footer_client_logo_' . $logo_index . '_url_control',
				array(
					'label'    => sprintf( __( 'Client logo %d URL', 'nimini-custom' ), $logo_index ),
					'settings' => 'nimini_footer_client_logo_' . $logo_index . '_url',
					'section'  => 'nimini_footer_client_logos_section',
					'type'     => 'url',
				)
			);
		}

		$wp_customize->add_section(
			'nimini_footer_newsletter_section',
			array(
				'title'    => __( 'Footer Newsletter', 'nimini-custom' ),
				'priority' => 164,
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_newsletter_heading',
			array(
				'default'           => __( 'Liitu uudiskirjaga!', 'nimini-custom' ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_newsletter_action_url',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_newsletter_placeholder',
			array(
				'default'           => __( 'Sinu e-mail', 'nimini-custom' ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_setting(
			'nimini_footer_newsletter_button_text',
			array(
				'default'           => __( 'Liitu', 'nimini-custom' ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_newsletter_heading_control',
			array(
				'label'    => __( 'Heading', 'nimini-custom' ),
				'settings' => 'nimini_footer_newsletter_heading',
				'section'  => 'nimini_footer_newsletter_section',
				'type'     => 'text',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_newsletter_action_url_control',
			array(
				'label'       => __( 'MailerLite form action URL', 'nimini-custom' ),
				'description' => __( 'Paste the action URL from your MailerLite embedded form HTML. The footer form posts the email as fields[email].', 'nimini-custom' ),
				'settings'    => 'nimini_footer_newsletter_action_url',
				'section'     => 'nimini_footer_newsletter_section',
				'type'        => 'url',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_newsletter_placeholder_control',
			array(
				'label'    => __( 'Email placeholder', 'nimini-custom' ),
				'settings' => 'nimini_footer_newsletter_placeholder',
				'section'  => 'nimini_footer_newsletter_section',
				'type'     => 'text',
			)
		);

		$wp_customize->add_control(
			'nimini_footer_newsletter_button_text_control',
			array(
				'label'    => __( 'Button text', 'nimini-custom' ),
				'settings' => 'nimini_footer_newsletter_button_text',
				'section'  => 'nimini_footer_newsletter_section',
				'type'     => 'text',
			)
		);
	}
add_action( 'customize_register', 'tailwindtheme_customize_register' );

/**
 * Sanitize a URL while allowing same-page fragment links such as #colophon.
 *
 * @param string $url URL or fragment.
 * @return string
 */
function nimini_custom_sanitize_url_or_fragment( $url ) {
	$url = trim( $url );

	if ( '' === $url || '#' === $url || 0 === strpos( $url, '#' ) ) {
		return sanitize_text_field( $url );
	}

	return esc_url_raw( $url );
}

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function tailwindtheme_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function tailwindtheme_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function tailwindtheme_customize_preview_js() {
	wp_enqueue_script( 'tailwindtheme-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), '20151215', true );
}
add_action( 'customize_preview_init', 'tailwindtheme_customize_preview_js' );
