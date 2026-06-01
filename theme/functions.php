<?php
/**
 * Nimini Custom functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Nimini_Custom
 */

if ( ! defined( 'NIMINI_CUSTOM_VERSION' ) ) {
	/*
	 * Set the theme’s version number.
	 *
	 * This is used primarily for cache busting. If you use `npm run bundle`
	 * to create your production build, the value below will be replaced in the
	 * generated zip file with a timestamp, converted to base 36.
	 */
	define( 'NIMINI_CUSTOM_VERSION', '0.1.0' );
}

if ( ! defined( 'NIMINI_CUSTOM_TYPOGRAPHY_CLASSES' ) ) {
	/*
	 * Set Tailwind Typography classes for the front end, block editor and
	 * classic editor using the constant below.
	 *
	 * For the front end, these classes are added by the `nimini_custom_content_class`
	 * function. You will see that function used everywhere an `entry-content`
	 * or `page-content` class has been added to a wrapper element.
	 *
	 * For the block editor, these classes are converted to a JavaScript array
	 * and then used by the `./javascript/block-editor.js` file, which adds
	 * them to the appropriate elements in the block editor (and adds them
	 * again when they’re removed.)
	 *
	 * For the classic editor (and anything using TinyMCE, like Advanced Custom
	 * Fields), these classes are added to TinyMCE’s body class when it
	 * initializes.
	 */
	define(
		'NIMINI_CUSTOM_TYPOGRAPHY_CLASSES',
		'prose prose-neutral max-w-none prose-a:text-primary'
	);
}

/**
 * Resolve a site asset that may live in the Nimini Core plugin.
 *
 * @param string $relative_path Asset path relative to the Nimini Core plugin root.
 * @param string $fallback_relative_path Optional asset path relative to the theme root.
 * @return string
 */
function nimini_custom_asset_path( $relative_path, $fallback_relative_path = '' ) {
	$relative_path          = ltrim( $relative_path, '/' );
	$fallback_relative_path = $fallback_relative_path ? ltrim( $fallback_relative_path, '/' ) : $relative_path;

	if ( function_exists( 'nimini_core_asset_path' ) ) {
		$core_asset_path = nimini_core_asset_path( $relative_path );

		if ( file_exists( $core_asset_path ) ) {
			return $core_asset_path;
		}
	}

	if ( defined( 'WP_PLUGIN_DIR' ) ) {
		$core_asset_path = trailingslashit( WP_PLUGIN_DIR ) . 'nimini-core/' . $relative_path;

		if ( file_exists( $core_asset_path ) ) {
			return $core_asset_path;
		}
	}

	$theme_asset_path = get_template_directory() . '/' . $fallback_relative_path;

	return file_exists( $theme_asset_path ) ? $theme_asset_path : '';
}

/**
 * Resolve a site asset URL that may live in the Nimini Core plugin.
 *
 * @param string $relative_path Asset path relative to the Nimini Core plugin root.
 * @param string $fallback_relative_path Optional asset path relative to the theme root.
 * @return string
 */
function nimini_custom_asset_url( $relative_path, $fallback_relative_path = '' ) {
	$relative_path          = ltrim( $relative_path, '/' );
	$fallback_relative_path = $fallback_relative_path ? ltrim( $fallback_relative_path, '/' ) : $relative_path;

	if ( function_exists( 'nimini_core_asset_url' ) && function_exists( 'nimini_core_asset_exists' ) && nimini_core_asset_exists( $relative_path ) ) {
		return nimini_core_asset_url( $relative_path );
	}

	if ( defined( 'WP_PLUGIN_DIR' ) ) {
		$core_asset_path = trailingslashit( WP_PLUGIN_DIR ) . 'nimini-core/' . $relative_path;

		if ( file_exists( $core_asset_path ) ) {
			return content_url( 'plugins/nimini-core/' . $relative_path );
		}
	}

	$theme_asset_path = get_template_directory() . '/' . $fallback_relative_path;

	return file_exists( $theme_asset_path ) ? get_template_directory_uri() . '/' . $fallback_relative_path : '';
}

if ( ! function_exists( 'nimini_custom_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function nimini_custom_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on Nimini Custom, use a find and replace
		 * to change 'nimini-custom' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'nimini-custom', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in two locations.
		register_nav_menus(
			array(
				'menu-1' => __( 'Primary', 'nimini-custom' ),
				'menu-2' => __( 'Footer Menu', 'nimini-custom' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for editor styles.
		add_theme_support( 'editor-styles' );

		// Enqueue editor styles.
		add_editor_style( 'style-editor.css' );
		add_editor_style( 'style-editor-extra.css' );

		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		// Remove support for block templates.
		remove_theme_support( 'block-templates' );
	}
endif;
add_action( 'after_setup_theme', 'nimini_custom_setup' );

// Three js support 


// Enqueue extra css File //
function enqueue_extra_styles() {
    wp_enqueue_style( 'extra-style', get_template_directory_uri() . '/css/extra-styles.css', array( 'nimini-custom-style' ), filemtime( get_template_directory() . '/css/extra-styles.css' ), 'all' );
}
add_action( 'wp_enqueue_scripts', 'enqueue_extra_styles', 20 );

/**
 * Apply the saved color scheme before styles render to avoid a light-mode flash.
 */
function nimini_custom_print_color_scheme_script() {
	?>
	<script>
		(function () {
			var prefersDark = false;
			var storedTheme = null;

			try {
				storedTheme = window.localStorage.getItem('theme');
			} catch (error) {
				storedTheme = null;
			}

			if (window.matchMedia) {
				prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
			}

			var isDark = storedTheme === 'dark' || (!storedTheme && prefersDark);
			document.documentElement.classList.toggle('dark', isDark);
			document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
		})();
	</script>
	<?php
}
add_action( 'wp_head', 'nimini_custom_print_color_scheme_script', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function nimini_custom_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', 'nimini-custom' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here to appear in your footer.', 'nimini-custom' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'nimini_custom_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function nimini_custom_scripts() {
	wp_enqueue_style( 'nimini-custom-style', get_stylesheet_uri(), array(), NIMINI_CUSTOM_VERSION );

	$footer_slider_script_path    = get_template_directory() . '/js/footer-logo-slider.js';
	$footer_slider_script_version = file_exists( $footer_slider_script_path ) ? filemtime( $footer_slider_script_path ) : NIMINI_CUSTOM_VERSION;

	wp_enqueue_script( 'nimini-footer-logo-slider', get_template_directory_uri() . '/js/footer-logo-slider.js', array(), $footer_slider_script_version, true );

	if ( is_front_page() || is_page_template( array( 'esileht-template.php', 'projektid-template.php' ) ) ) {
		$theme_script_path    = get_template_directory() . '/js/script.min.js';
		$theme_script_version = file_exists( $theme_script_path ) ? filemtime( $theme_script_path ) : NIMINI_CUSTOM_VERSION;

		wp_enqueue_script( 'nimini-custom-script', get_template_directory_uri() . '/js/script.min.js', array(), $theme_script_version, true );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'nimini_custom_scripts' );

/**
 * Enqueue the tailwind darkmode js file
 */

 function enqueue_toggle_dark_script() {
	$toggle_dark_script_path = get_template_directory() . '/js/toggle-dark.js';
	$toggle_dark_version     = file_exists( $toggle_dark_script_path ) ? filemtime( $toggle_dark_script_path ) : NIMINI_CUSTOM_VERSION;

	wp_enqueue_script( 'toggle-dark', get_template_directory_uri() . '/js/toggle-dark.js', array(), $toggle_dark_version, true );
}
add_action( 'wp_enqueue_scripts', 'enqueue_toggle_dark_script' );

/**
 * Enqueue the block editor script.
 */
function nimini_custom_enqueue_block_editor_script() {
	if ( is_admin() ) {
		wp_enqueue_script(
			'nimini-custom-editor',
			get_template_directory_uri() . '/js/block-editor.min.js',
			array(
				'wp-blocks',
				'wp-edit-post',
			),
			NIMINI_CUSTOM_VERSION,
			true
		);
		wp_add_inline_script( 'nimini-custom-editor', "tailwindTypographyClasses = '" . esc_attr( NIMINI_CUSTOM_TYPOGRAPHY_CLASSES ) . "'.split(' ');", 'before' );
	}
}
add_action( 'enqueue_block_assets', 'nimini_custom_enqueue_block_editor_script' );

/**
 * Enqueue Font Awesome
 */
function enqueue_font_awesome() {
    wp_enqueue_script( 'font-awesome', 'https://kit.fontawesome.com/71210f1bc1.js', array(), '5.15.4', false );
}
add_action( 'wp_enqueue_scripts', 'enqueue_font_awesome' );

/**
 * Add the Tailwind Typography classes to TinyMCE.
 *
 * @param array $settings TinyMCE settings.
 * @return array
 */
function nimini_custom_tinymce_add_class( $settings ) {
	$settings['body_class'] = NIMINI_CUSTOM_TYPOGRAPHY_CLASSES;
	return $settings;
}
add_filter( 'tiny_mce_before_init', 'nimini_custom_tinymce_add_class' );

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * WPML helpers for dynamic theme strings.
 */
require get_template_directory() . '/inc/wpml-helpers.php';

/**
* Customizer additions.
*/
require get_template_directory() .'/inc/customizer.php';

/**
 * Homepage option fields and helpers.
 */
require get_template_directory() . '/inc/homepage-options.php';

/**
 * Services page option fields and helpers.
 */
require get_template_directory() . '/inc/services-options.php';

/**
 * Projekt post type ACF fields (device mockup screenshots).
 */
require get_template_directory() . '/inc/projekt-fields.php';

/**
 * Klient (testimonial) custom post type + ACF fields.
 */
require get_template_directory() . '/inc/klient-cpt.php';

// Adding Dashicons in WordPress Front-end
/********************************************************/
add_action( 'wp_enqueue_scripts', 'load_dashicons_front_end' );
function load_dashicons_front_end() {
  wp_enqueue_style( 'dashicons' );
}

// Custom logo setup

add_theme_support( 'custom-logo' );

function themename_custom_logo_setup() {
	$defaults = array(
		'height'               => 100,
		'width'                => 100,
		'flex-height'          => true,
		'flex-width'           => true,
		'header-text'          => array( 'site-title', 'site-description' ),
		'unlink-homepage-logo' => true, 
	);
	add_theme_support( 'custom-logo', $defaults );
}
add_action( 'after_setup_theme', 'themename_custom_logo_setup' );

// Limit blog posts page to 9 per page
function nimini_custom_blog_posts_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_home() ) {
		$query->set( 'posts_per_page', 9 );
	}
}
add_action( 'pre_get_posts', 'nimini_custom_blog_posts_per_page' );

// Three.js and 3D model stuff
function enqueue_threejs() {
	if ( ! is_page_template( 'template-3d.php' ) ) {
		return;
	}

    wp_enqueue_script('three-js', 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js', array(), '128', true);
    wp_enqueue_script('gltf-loader', 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js', array('three-js'), '128', true);
    wp_enqueue_script('orbit-controls', 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js', array('three-js'), '128', true);
}
add_action('wp_enqueue_scripts', 'enqueue_threejs');
