<?php
/**
 * Services page option fields and helpers.
 *
 * @package Nimini_Custom
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'NIMINI_CUSTOM_SERVICES_STACK_OPTION' ) ) {
	define( 'NIMINI_CUSTOM_SERVICES_STACK_OPTION', 'nimini_services_stack_settings' );
}

/**
 * Default services stack items.
 *
 * @return array
 */
function nimini_custom_services_stack_defaults() {
	$theme_uri = get_template_directory_uri();
	$base_text = __( '%s on tänapäeval muutunud ettevõtte visiitkaardiks ning alustalaks, mis sisaldab kliendi jaoks olulist infot. Strateegiline suhtlus kodulehel aitab ettevõtte turundusele kaasa, ühtlasi on ta üks tähtsaimaid ettevõttele kuuluvaid kanaleid. Meie jaoks Niminis sisaldab kodulehe loomine kindlas järjekorras astutud samme, mis põhinevad terviklikul arusaamal äriprotsessidest. Töötame välja Sinu vajadusi ja eripära arvestades Sulle sobivama ja hästi töötava kodulehe!', 'nimini-custom' );

	return array(
		array(
			'label'          => 'PHP',
			'description'    => sprintf( $base_text, 'PHP' ),
			'icon_url'       => $theme_uri . '/images/stackday/phpw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/phpcol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'React',
			'description'    => sprintf( $base_text, 'React' ),
			'icon_url'       => $theme_uri . '/images/stackday/reactw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/reactcol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'WordPress',
			'description'    => sprintf( $base_text, 'WordPress' ),
			'icon_url'       => $theme_uri . '/images/stackday/wordpressw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/wordpresscol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'Adobe',
			'description'    => sprintf( $base_text, 'Adobe' ),
			'icon_url'       => $theme_uri . '/images/stackday/adobew.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/adobecol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'Canva',
			'description'    => sprintf( $base_text, 'Canva' ),
			'icon_url'       => $theme_uri . '/images/stackday/canvaw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/canvacol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'Tailwind CSS',
			'description'    => sprintf( $base_text, 'Tailwind CSS' ),
			'icon_url'       => $theme_uri . '/images/stackday/tailwindw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/tailcol.svg',
			'is_default'     => true,
		),
		array(
			'label'          => 'Elementor',
			'description'    => sprintf( $base_text, 'Elementor' ),
			'icon_url'       => $theme_uri . '/images/stackday/elementorw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/elementorcol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'Mailchimp',
			'description'    => sprintf( $base_text, 'Mailchimp' ),
			'icon_url'       => $theme_uri . '/images/stackday/mailchimpw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/mailchimpcol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'Meta',
			'description'    => sprintf( $base_text, 'Meta ehk Facebook' ),
			'icon_url'       => $theme_uri . '/images/stackday/metaw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/metacol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'Three.js',
			'description'    => sprintf( $base_text, 'Three.js' ),
			'icon_url'       => $theme_uri . '/images/stackday/threejsw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/threejscol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'Smaily',
			'description'    => sprintf( $base_text, 'Smaily' ),
			'icon_url'       => $theme_uri . '/images/stackday/smailyw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/smailcol.svg',
			'is_default'     => false,
		),
		array(
			'label'          => 'Figma',
			'description'    => sprintf( $base_text, 'Figma' ),
			'icon_url'       => $theme_uri . '/images/stackday/figmaw.svg',
			'hover_icon_url' => $theme_uri . '/images/stackcolor/figcol.svg',
			'is_default'     => false,
		),
	);
}

/**
 * Return default native services stack settings.
 *
 * @return array
 */
function nimini_custom_services_stack_default_settings() {
	return array(
		'heading' => __( 'Mida me kasutame oma töös igapäevaselt?', 'nimini-custom' ),
		'items'   => nimini_custom_services_stack_defaults(),
	);
}

/**
 * Normalize services stack settings before saving or rendering.
 *
 * @param array $settings Raw settings.
 * @return array
 */
function nimini_custom_normalize_services_stack_settings( $settings ) {
	$defaults      = nimini_custom_services_stack_default_settings();
	$settings      = is_array( $settings ) ? $settings : array();
	$default_index = isset( $settings['default_item'] ) ? absint( $settings['default_item'] ) : null;
	$heading       = ! empty( $settings['heading'] ) ? sanitize_text_field( $settings['heading'] ) : $defaults['heading'];
	$raw_items     = ! empty( $settings['items'] ) && is_array( $settings['items'] ) ? $settings['items'] : $defaults['items'];
	$items         = array();

	foreach ( $raw_items as $index => $item ) {
		if ( ! empty( $item['remove'] ) ) {
			continue;
		}

		$label          = ! empty( $item['label'] ) ? sanitize_text_field( $item['label'] ) : '';
		$description    = ! empty( $item['description'] ) ? sanitize_textarea_field( $item['description'] ) : '';
		$icon_url       = ! empty( $item['icon_url'] ) ? esc_url_raw( $item['icon_url'] ) : '';
		$hover_icon_url = ! empty( $item['hover_icon_url'] ) ? esc_url_raw( $item['hover_icon_url'] ) : $icon_url;

		if ( ! $label || ! $description || ! $icon_url ) {
			continue;
		}

		$items[] = array(
			'label'          => $label,
			'description'    => $description,
			'icon_url'       => $icon_url,
			'hover_icon_url' => $hover_icon_url,
			'is_default'     => null !== $default_index ? ( absint( $index ) === $default_index ) : ! empty( $item['is_default'] ),
		);
	}

	if ( empty( $items ) ) {
		$items = $defaults['items'];
	}

	$has_default = false;
	foreach ( $items as $item ) {
		if ( ! empty( $item['is_default'] ) ) {
			$has_default = true;
			break;
		}
	}

	if ( ! $has_default && isset( $items[0] ) ) {
		$items[0]['is_default'] = true;
	}

	return array(
		'heading' => $heading,
		'items'   => $items,
	);
}

/**
 * Get native services stack settings, falling back to defaults.
 *
 * @return array
 */
function nimini_custom_get_services_stack_settings() {
	return nimini_custom_normalize_services_stack_settings( get_option( NIMINI_CUSTOM_SERVICES_STACK_OPTION, array() ) );
}

/**
 * Register the native Page Options admin menu for services stack editing.
 */
function nimini_custom_register_services_stack_admin_menu() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		add_menu_page(
			__( 'Page Options', 'nimini-custom' ),
			__( 'Page Options', 'nimini-custom' ),
			'manage_options',
			'nimini-page-options',
			'nimini_custom_render_page_options_admin_page',
			'dashicons-admin-page',
			59
		);
	}

	add_submenu_page(
		'nimini-page-options',
		__( 'Services Stack', 'nimini-custom' ),
		__( 'Services Stack', 'nimini-custom' ),
		'manage_options',
		'nimini-services-stack',
		'nimini_custom_render_services_stack_admin_page'
	);
}
add_action( 'admin_menu', 'nimini_custom_register_services_stack_admin_menu', 99 );

/**
 * Render the native Page Options landing page.
 */
function nimini_custom_render_page_options_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Page Options', 'nimini-custom' ); ?></h1>
		<p><?php esc_html_e( 'Edit theme-managed page settings here.', 'nimini-custom' ); ?></p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=nimini-services-stack' ) ); ?>">
				<?php esc_html_e( 'Edit Services Stack', 'nimini-custom' ); ?>
			</a>
		</p>
	</div>
	<?php
}

/**
 * Render the native Services Stack options page.
 */
function nimini_custom_render_services_stack_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$nonce = isset( $_POST['nimini_services_stack_nonce'] ) && is_string( $_POST['nimini_services_stack_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nimini_services_stack_nonce'] ) ) : '';

	if ( $nonce && wp_verify_nonce( $nonce, 'nimini_services_stack_save' ) ) {
		$raw_settings = isset( $_POST['nimini_services_stack'] ) && is_array( $_POST['nimini_services_stack'] ) ? wp_unslash( $_POST['nimini_services_stack'] ) : array();
		update_option( NIMINI_CUSTOM_SERVICES_STACK_OPTION, nimini_custom_normalize_services_stack_settings( $raw_settings ), false );
		add_settings_error( 'nimini_services_stack', 'nimini_services_stack_saved', __( 'Services stack saved.', 'nimini-custom' ), 'updated' );
	}

	$settings      = nimini_custom_get_services_stack_settings();
	$items         = $settings['items'];
	$default_index = 0;

	foreach ( $items as $index => $item ) {
		if ( ! empty( $item['is_default'] ) ) {
			$default_index = $index;
			break;
		}
	}
	?>
	<div class="wrap nimini-services-stack-admin">
		<h1><?php esc_html_e( 'Services Stack', 'nimini-custom' ); ?></h1>
		<p><?php esc_html_e( 'Edit the technology stack section shown near the footer of the services templates.', 'nimini-custom' ); ?></p>
		<?php settings_errors( 'nimini_services_stack' ); ?>

		<form method="post">
			<?php wp_nonce_field( 'nimini_services_stack_save', 'nimini_services_stack_nonce' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="nimini-services-stack-heading"><?php esc_html_e( 'Heading', 'nimini-custom' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="nimini-services-stack-heading"
							class="regular-text"
							name="nimini_services_stack[heading]"
							value="<?php echo esc_attr( $settings['heading'] ); ?>"
						>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Stack items', 'nimini-custom' ); ?></h2>
			<div id="nimini-services-stack-items">
				<?php foreach ( $items as $index => $item ) : ?>
					<?php nimini_custom_render_services_stack_admin_item( $item, $index, $default_index ); ?>
				<?php endforeach; ?>
			</div>

			<p>
				<button type="button" class="button" id="nimini-add-services-stack-item"><?php esc_html_e( 'Add stack item', 'nimini-custom' ); ?></button>
			</p>

			<?php submit_button( __( 'Save Services Stack', 'nimini-custom' ) ); ?>
		</form>

		<template id="nimini-services-stack-item-template">
			<?php
			nimini_custom_render_services_stack_admin_item(
				array(
					'label'          => '',
					'description'    => '',
					'icon_url'       => '',
					'hover_icon_url' => '',
					'is_default'     => false,
				),
				'__INDEX__',
				-1
			);
			?>
		</template>

		<style>
			.nimini-services-stack-item {
				max-width: 1040px;
				margin: 0 0 1rem;
				padding: 1rem;
				border: 1px solid #c3c4c7;
				background: #fff;
			}

			.nimini-services-stack-item__header {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 1rem;
				margin-bottom: 1rem;
			}

			.nimini-services-stack-item label {
				display: block;
				margin-bottom: 0.35rem;
				font-weight: 600;
			}

			.nimini-services-stack-item .large-text {
				max-width: 820px;
			}
		</style>

		<script>
		document.addEventListener('DOMContentLoaded', function () {
			const wrapper = document.getElementById('nimini-services-stack-items');
			const template = document.getElementById('nimini-services-stack-item-template');
			const addButton = document.getElementById('nimini-add-services-stack-item');

			if (!wrapper || !template || !addButton) {
				return;
			}

			addButton.addEventListener('click', function () {
				const index = Date.now();
				wrapper.insertAdjacentHTML('beforeend', template.innerHTML.split('__INDEX__').join(index));
			});
		});
		</script>
	</div>
	<?php
}

/**
 * Render one stack item field group in the native admin page.
 *
 * @param array      $item          Stack item.
 * @param int|string $index         Field index.
 * @param int        $default_index Default item index.
 */
function nimini_custom_render_services_stack_admin_item( $item, $index, $default_index ) {
	?>
	<div class="nimini-services-stack-item">
		<div class="nimini-services-stack-item__header">
			<strong><?php echo esc_html( sprintf( __( 'Stack item %s', 'nimini-custom' ), is_numeric( $index ) ? ( absint( $index ) + 1 ) : '' ) ); ?></strong>
			<label>
				<input type="checkbox" name="nimini_services_stack[items][<?php echo esc_attr( $index ); ?>][remove]" value="1">
				<?php esc_html_e( 'Remove', 'nimini-custom' ); ?>
			</label>
		</div>

		<p>
			<label for="nimini-services-stack-label-<?php echo esc_attr( $index ); ?>"><?php esc_html_e( 'Label', 'nimini-custom' ); ?></label>
			<input
				type="text"
				id="nimini-services-stack-label-<?php echo esc_attr( $index ); ?>"
				class="regular-text"
				name="nimini_services_stack[items][<?php echo esc_attr( $index ); ?>][label]"
				value="<?php echo esc_attr( $item['label'] ); ?>"
			>
		</p>

		<p>
			<label for="nimini-services-stack-description-<?php echo esc_attr( $index ); ?>"><?php esc_html_e( 'Description', 'nimini-custom' ); ?></label>
			<textarea
				id="nimini-services-stack-description-<?php echo esc_attr( $index ); ?>"
				class="large-text"
				rows="4"
				name="nimini_services_stack[items][<?php echo esc_attr( $index ); ?>][description]"
			><?php echo esc_textarea( $item['description'] ); ?></textarea>
		</p>

		<p>
			<label for="nimini-services-stack-icon-<?php echo esc_attr( $index ); ?>"><?php esc_html_e( 'Default icon URL', 'nimini-custom' ); ?></label>
			<input
				type="url"
				id="nimini-services-stack-icon-<?php echo esc_attr( $index ); ?>"
				class="large-text code"
				name="nimini_services_stack[items][<?php echo esc_attr( $index ); ?>][icon_url]"
				value="<?php echo esc_url( $item['icon_url'] ); ?>"
			>
		</p>

		<p>
			<label for="nimini-services-stack-hover-icon-<?php echo esc_attr( $index ); ?>"><?php esc_html_e( 'Hover icon URL', 'nimini-custom' ); ?></label>
			<input
				type="url"
				id="nimini-services-stack-hover-icon-<?php echo esc_attr( $index ); ?>"
				class="large-text code"
				name="nimini_services_stack[items][<?php echo esc_attr( $index ); ?>][hover_icon_url]"
				value="<?php echo esc_url( $item['hover_icon_url'] ); ?>"
			>
		</p>

		<p>
			<label>
				<input
					type="radio"
					name="nimini_services_stack[default_item]"
					value="<?php echo esc_attr( $index ); ?>"
					<?php checked( (string) $index, (string) $default_index ); ?>
				>
				<?php esc_html_e( 'Show this item by default', 'nimini-custom' ); ?>
			</label>
		</p>
	</div>
	<?php
}

/**
 * Register local ACF fields for the services page.
 */
function nimini_custom_register_services_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_nimini_services_options',
			'title'    => __( 'Services Page', 'nimini-custom' ),
			'fields'   => array(
				array(
					'key'   => 'field_nimini_services_stack_tab',
					'label' => __( 'Teenused', 'nimini-custom' ),
					'name'  => '',
					'type'  => 'tab',
					'placement' => 'top',
				),
				array(
					'key'     => 'field_nimini_services_stack_heading',
					'label'   => __( 'Stack heading', 'nimini-custom' ),
					'name'    => 'nimini_services_stack_heading',
					'type'    => 'text',
					'default_value' => __( 'Mida me kasutame oma töös igapäevaselt?', 'nimini-custom' ),
					'wpml_cf_preferences' => 2,
				),
				array(
					'key'          => 'field_nimini_services_stack_items',
					'label'        => __( 'Stack items', 'nimini-custom' ),
					'name'         => 'nimini_services_stack_items',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Add stack item', 'nimini-custom' ),
					'wpml_cf_preferences' => 2,
					'sub_fields'   => array(
						array(
							'key'     => 'field_nimini_services_stack_label',
							'label'   => __( 'Label', 'nimini-custom' ),
							'name'    => 'label',
							'type'    => 'text',
							'wpml_cf_preferences' => 2,
						),
						array(
							'key'     => 'field_nimini_services_stack_description',
							'label'   => __( 'Description', 'nimini-custom' ),
							'name'    => 'description',
							'type'    => 'textarea',
							'rows'    => 5,
							'wpml_cf_preferences' => 2,
						),
						array(
							'key'     => 'field_nimini_services_stack_icon_url',
							'label'   => __( 'Default icon URL', 'nimini-custom' ),
							'name'    => 'icon_url',
							'type'    => 'url',
							'wpml_cf_preferences' => 1,
						),
						array(
							'key'     => 'field_nimini_services_stack_hover_icon_url',
							'label'   => __( 'Hover icon URL', 'nimini-custom' ),
							'name'    => 'hover_icon_url',
							'type'    => 'url',
							'wpml_cf_preferences' => 1,
						),
						array(
							'key'     => 'field_nimini_services_stack_is_default',
							'label'   => __( 'Default visible item', 'nimini-custom' ),
							'name'    => 'is_default',
							'type'    => 'true_false',
							'ui'      => 1,
							'message' => __( 'Show this item first in the text/icon preview.', 'nimini-custom' ),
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
add_action( 'acf/init', 'nimini_custom_register_services_fields' );

/**
 * Seed editable stack options once, so the admin starts with current defaults.
 */
function nimini_custom_seed_services_stack_options() {
	if ( ! function_exists( 'get_field' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$items = get_field( 'nimini_services_stack_items', 'option' );

	if ( get_option( 'nimini_custom_services_stack_seeded' ) && ! empty( $items ) ) {
		return;
	}

	if ( empty( $items ) ) {
		update_field( 'field_nimini_services_stack_heading', __( 'Mida me kasutame oma töös igapäevaselt?', 'nimini-custom' ), 'option' );
		update_field( 'field_nimini_services_stack_items', nimini_custom_services_stack_defaults(), 'option' );
	}

	update_option( 'nimini_custom_services_stack_seeded', '1', false );
}
add_action( 'acf/init', 'nimini_custom_seed_services_stack_options', 20 );

/**
 * Get a translatable services option string.
 *
 * @param string $field    Option field name.
 * @param string $fallback Fallback string.
 * @return string
 */
function nimini_custom_services_option_text( $field, $fallback = '' ) {
	$native_settings = nimini_custom_get_services_stack_settings();
	$value           = '';

	if ( 'nimini_services_stack_heading' === $field && ! empty( $native_settings['heading'] ) ) {
		$value = $native_settings['heading'];
	}

	if ( ! $value ) {
		$value = function_exists( 'get_field' ) ? get_field( $field, 'option' ) : '';
	}

	$value = $value ? $value : $fallback;

	if ( $value && has_action( 'wpml_register_single_string' ) ) {
		do_action( 'wpml_register_single_string', 'nimini-custom', 'Services - ' . $field, $value );
		$value = apply_filters( 'wpml_translate_single_string', $value, 'nimini-custom', 'Services - ' . $field );
	}

	return $value;
}

/**
 * Translate a dynamic services string through WPML String Translation when available.
 *
 * @param string $value String value.
 * @param string $name  String name.
 * @return string
 */
function nimini_custom_translate_services_string( $value, $name ) {
	if ( $value && has_action( 'wpml_register_single_string' ) ) {
		do_action( 'wpml_register_single_string', 'nimini-custom', 'Services - ' . $name, $value );
		$value = apply_filters( 'wpml_translate_single_string', $value, 'nimini-custom', 'Services - ' . $name );
	}

	return $value;
}

/**
 * Return normalized stack items for the services page.
 *
 * @return array
 */
function nimini_custom_get_services_stack_items() {
	$native_settings = nimini_custom_get_services_stack_settings();
	$rows            = ! empty( $native_settings['items'] ) ? $native_settings['items'] : array();

	if ( empty( $rows ) && function_exists( 'get_field' ) ) {
		$rows = get_field( 'nimini_services_stack_items', 'option' );
	}

	$rows  = is_array( $rows ) && $rows ? $rows : nimini_custom_services_stack_defaults();
	$items = array();

	foreach ( $rows as $index => $row ) {
		$label          = ! empty( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';
		$description    = ! empty( $row['description'] ) ? (string) $row['description'] : '';
		$icon_url       = ! empty( $row['icon_url'] ) ? esc_url_raw( $row['icon_url'] ) : '';
		$hover_icon_url = ! empty( $row['hover_icon_url'] ) ? esc_url_raw( $row['hover_icon_url'] ) : $icon_url;

		if ( ! $label || ! $description || ! $icon_url ) {
			continue;
		}

		$items[] = array(
			'label'          => nimini_custom_translate_services_string( $label, 'Stack item ' . ( $index + 1 ) . ' label' ),
			'description'    => nimini_custom_translate_services_string( $description, 'Stack item ' . ( $index + 1 ) . ' description' ),
			'icon_url'       => $icon_url,
			'hover_icon_url' => $hover_icon_url,
			'is_default'     => ! empty( $row['is_default'] ),
		);
	}

	return $items ? $items : nimini_custom_services_stack_defaults();
}

/**
 * Return the stack item that should be visible initially.
 *
 * @param array $items Stack items.
 * @return array
 */
function nimini_custom_get_services_stack_active_item( $items ) {
	foreach ( $items as $item ) {
		if ( ! empty( $item['is_default'] ) ) {
			return $item;
		}
	}

	return reset( $items );
}
