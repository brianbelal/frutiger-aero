<?php
/**
 * Frutiger Aero functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Frutiger_Aero
 */

if ( ! defined( 'FRUTIGER_AERO_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'FRUTIGER_AERO_VERSION', '2.0.0-dev' );
}

if ( ! defined( 'FRUTIGER_AERO_DEFAULT_COLOR_HEX' ) ) {
	define( 'FRUTIGER_AERO_DEFAULT_COLOR_HEX', '9fffc5' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function frutiger_aero_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Frutiger Aero, use a find and replace
		* to change 'frutiger-aero' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'frutiger-aero', get_template_directory() . '/languages' );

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

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'frutiger_aero_custom_background_args',
			array(
				'default-color' => FRUTIGER_AERO_DEFAULT_COLOR_HEX,
				'default-image' => '',
			)
		)
	);

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'frutiger_aero_setup' );

/**
 * Enqueue scripts and styles.
 */
function frutiger_aero_scripts() {
	wp_enqueue_style( 'frutiger-aero-style', get_stylesheet_uri(), array(), FRUTIGER_AERO_VERSION );
	wp_style_add_data( 'frutiger-aero-style', 'rtl', 'replace' );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'frutiger_aero_scripts' );

// TODO: For v2, we need a better way to implement this.
function frutiger_aero_custom_background() {
	if ( get_header_image() ) {
		$bg_img = get_header_image();
	} else if ( get_background_image() ) {
		$bg_img = get_background_image();
	} else {
		$bg_img = false;
	}

	if ( $bg_img ) {
		$body_css = array(
			sprintf('background-image: url("%s") !important', $bg_img),
			'background-size: cover !important',
		);
	} else {
		$body_css = array(
			'background: linear-gradient('
				. '135deg,'
				. '#00000066 0%,'
				. '#ffffff1a 50%,'
				. '#ffffff33 100%) #' . FRUTIGER_AERO_DEFAULT_COLOR_HEX,
			'background-repeat: no-repeat',
			'background-attachment: fixed',
		);
	}
	wp_add_inline_style(
		'frutiger-aero-style',
		'body { ' . implode('; ', $body_css) . ';}'
	);
}
add_action( 'wp_enqueue_scripts', 'frutiger_aero_custom_background' );
