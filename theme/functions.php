<?php

/**
 * gnws functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package gnws
 */
$random_ver = rand(1, 1000000000);
if (! defined('GNWS_VERSION')) {
	/*
	 * Set the theme’s version number.
	 *
	 * This is used primarily for cache busting. If you use `npm run bundle`
	 * to create your production build, the value below will be replaced in the
	 * generated zip file with a timestamp, converted to base 36.
	 */
	define('GNWS_VERSION', $random_ver);
}

if (! defined('GNWS_TYPOGRAPHY_CLASSES')) {
	/*
	 * Set Tailwind Typography classes for the front end, block editor and
	 * classic editor using the constant below.
	 *
	 * For the front end, these classes are added by the `gnws_content_class`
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
		'GNWS_TYPOGRAPHY_CLASSES',
		'prose prose-neutral max-w-none prose-a:text-primary'
	);
}

if (! function_exists('gnws_setup')) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function gnws_setup()
	{
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on gnws, use a find and replace
		 * to change 'gnws' to the name of your theme in all the template files.
		 */
		load_theme_textdomain('gnws', get_template_directory() . '/languages');

		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support('title-tag');

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support('post-thumbnails');

		// This theme uses wp_nav_menu() in two locations.
		register_nav_menus(
			array(
				'menu-1' => __('Menu Chính', 'gnws'),
				'menu-2' => __('Footer Menu', 'gnws'),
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
		add_theme_support('customize-selective-refresh-widgets');

		// Add support for editor styles.
		add_theme_support('editor-styles');

		// Enqueue editor styles.
		add_editor_style('style-editor.css');
		add_editor_style('style-editor-extra.css');

		// Add support for responsive embedded content.
		add_theme_support('responsive-embeds');
		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height' => 250,
				'width' => 250,
				'flex-width' => true,
				'flex-height' => true,
			)
		);

		// Remove support for block templates.
		remove_theme_support('block-templates');
	}
endif;
add_action('after_setup_theme', 'gnws_setup');

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function gnws_widgets_init()
{
	register_sidebar(
		array(
			'name' => __('Footer', 'gnws'),
			'id' => 'sidebar-1',
			'description' => __('Add widgets here to appear in your footer.', 'gnws'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'gnws_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function gnws_scripts()
{
	if (class_exists('WPCF7')) {
		wp_enqueue_style('gnws-alert', get_template_directory_uri() . '/assets/alert/css/cf7simplepopup-core.css', array(), GNWS_VERSION);
		wp_enqueue_script('gnws-jquery_alert', get_template_directory_uri() . '/assets/alert/js/cf7simplepopup-core.js', array(), GNWS_VERSION, true);
		wp_enqueue_script('gnws-jquery_alert_main', get_template_directory_uri() . '/assets/alert/js/sweetalert.js', array(), GNWS_VERSION, true);
	}
	// wp_enqueue_style( 'gnws-fancybox', get_template_directory_uri() . '/assets/libs/jquery.fancybox.css' );
	// wp_enqueue_style( 'gnws-css-flickity', get_template_directory_uri() . '/assets/libs/flickity.min.css' );
	wp_enqueue_style('gnws-css-font', get_template_directory_uri() . '/assets/fonts/font.css');
	wp_enqueue_style('gnws-style', get_stylesheet_uri(), array(), GNWS_VERSION);

	// ==================== CSS từ assets/css ====================

	wp_enqueue_style('gnws-styles', get_template_directory_uri() . '/assets/css/styles.css', array(), GNWS_VERSION);
	wp_enqueue_style('gnws-pum-site-styles', get_template_directory_uri() . '/assets/css/pum-site-styles.css', array(), GNWS_VERSION);
	wp_enqueue_style('gnws-flatsome-css', get_template_directory_uri() . '/assets/css/flatsome.css', array(), GNWS_VERSION);
	wp_enqueue_style('gnws-style-1', get_template_directory_uri() . '/assets/css/style_1.css', array(), GNWS_VERSION);


	// ==================== JS ====================
	wp_enqueue_script('jquery');

	// JS từ assets/js (theo thứ tự dependencies)
	wp_enqueue_script('gnws-jquery-migrate', get_template_directory_uri() . '/assets/js/jquery-migrate.min.js', array('jquery'), GNWS_VERSION, true);
	wp_enqueue_script('gnws-hooks', get_template_directory_uri() . '/assets/js/hooks.min.js', array(), GNWS_VERSION, true);
	wp_enqueue_script('gnws-i18n', get_template_directory_uri() . '/assets/js/i18n.min.js', array(), GNWS_VERSION, true);

	wp_enqueue_script('gnws-flatsome-live-search', get_template_directory_uri() . '/assets/js/flatsome-live-search.js', array('jquery'), GNWS_VERSION, true);
	wp_enqueue_script('gnws-openseadragon', get_template_directory_uri() . '/assets/js/openseadragon.min.js', array(), GNWS_VERSION, true);
	wp_enqueue_script('gnws-v2', get_template_directory_uri() . '/assets/js/v2.js', array('jquery'), GNWS_VERSION, true);
	wp_enqueue_script('gnws-wp-emoji', get_template_directory_uri() . '/assets/js/wp-emoji-release.min.js', array(), GNWS_VERSION, true);
	wp_enqueue_script('gnws-wpmssab', get_template_directory_uri() . '/assets/js/wpmssab.min.js', array(), GNWS_VERSION, true);
	wp_enqueue_script('gnws-smooth-scroll', get_template_directory_uri() . '/assets/js/SmoothScroll.min.js', array(), GNWS_VERSION, true);
	wp_enqueue_script('gnws-wpmss', get_template_directory_uri() . '/assets/js/wpmss.min.js', array(), GNWS_VERSION, true);
	wp_enqueue_script('gnws-core', get_template_directory_uri() . '/assets/js/core.min.js', array('jquery'), GNWS_VERSION, true);
	wp_enqueue_script('gnws-pum-site-scripts', get_template_directory_uri() . '/assets/js/pum-site-scripts.js', array('jquery'), GNWS_VERSION, true);
	wp_enqueue_script('gnws-smush-lazy-load', get_template_directory_uri() . '/assets/js/smush-lazy-load.min.js', array(), GNWS_VERSION, true);
	wp_enqueue_script('gnws-wp-polyfill', get_template_directory_uri() . '/assets/js/wp-polyfill.min.js', array(), GNWS_VERSION, true);
	wp_enqueue_script('gnws-hoverIntent', get_template_directory_uri() . '/assets/js/hoverIntent.min.js', array('jquery'), GNWS_VERSION, true);
	wp_enqueue_script('gnws-flatsome', get_template_directory_uri() . '/assets/js/flatsome.js', array('jquery'), GNWS_VERSION, true);
	wp_enqueue_script('gnws-flatsome-lazy-load', get_template_directory_uri() . '/assets/js/flatsome-lazy-load.js', array('jquery'), GNWS_VERSION, true);

	wp_enqueue_script('gnws-index', get_template_directory_uri() . '/assets/js/index.js', array('jquery'), GNWS_VERSION, true);
	wp_enqueue_script('gnws-index-1', get_template_directory_uri() . '/assets/js/index_1.js', array('jquery'), GNWS_VERSION, true);

	// wp_enqueue_script( 'gnws-js-flickity', get_template_directory_uri() . '/assets/libs/flickity.pkgd.js', array(), GNWS_VERSION, true );
	// wp_enqueue_script( 'gnws-js-fancybox', get_template_directory_uri() . '/assets/libs/jquery.fancybox.js', array(), GNWS_VERSION, true );
	wp_enqueue_script('gnws-script', get_template_directory_uri() . '/js/script.min.js', array(), GNWS_VERSION, true);

	wp_localize_script('gnws-script', 'ajaxurl', array('ajaxurl' => admin_url('admin-ajax.php')));

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'gnws_scripts');


/**
 * Add the Tailwind Typography classes to TinyMCE.
 *
 * @param array $settings TinyMCE settings.
 * @return array
 */
function gnws_tinymce_add_class($settings)
{
	$settings['body_class'] = GNWS_TYPOGRAPHY_CLASSES;
	return $settings;
}
add_filter('tiny_mce_before_init', 'gnws_tinymce_add_class');

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer Wordpress.
 */
require get_template_directory() . '/inc/customizer-wp.php';

/**
 * Customizer Widget.
 */
require get_template_directory() . '/inc/customizer-widget.php';


/**
 * Customizer Block.
 */
require get_template_directory() . '/inc/customizer-block.php';

/**
 * ACF Block Iframe Compatibility for WordPress 7.1+
 */
require get_template_directory() . '/inc/acf-iframe-compat.php';
/**
 * Hide Custom Theme
 */
// define('DISALLOW_FILE_EDIT', true);
// add_filter('acf/settings/show_admin', '__return_false');
// Ẩn "Theme File Editor" khỏi menu Appearance
// add_action('admin_menu', function () {
//     remove_submenu_page('themes.php', 'theme-editor.php');
// }, 999);