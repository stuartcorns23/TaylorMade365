<?php
/**
 * Taylor Made 365 theme setup.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TM365_VERSION', '1.2.0' );

require get_template_directory() . '/inc/icons.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/home-content.php';
require get_template_directory() . '/inc/services.php';
require get_template_directory() . '/inc/projects.php';
require get_template_directory() . '/inc/contact.php';

/**
 * Theme supports and menus.
 */
function tm365_setup() {
	load_theme_textdomain( 'taylormade365', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 160,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'taylormade365' ),
			'footer'  => __( 'Footer Legal Menu', 'taylormade365' ),
		)
	);
}
add_action( 'after_setup_theme', 'tm365_setup' );

/**
 * Styles and scripts.
 */
function tm365_assets() {
	wp_enqueue_style(
		'tm365-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Caveat:wght@500;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'tm365-main', get_template_directory_uri() . '/assets/css/main.css', array( 'tm365-fonts' ), TM365_VERSION );
	wp_enqueue_script( 'tm365-main', get_template_directory_uri() . '/assets/js/main.js', array(), TM365_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'tm365_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function tm365_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'tm365_resource_hints', 10, 2 );
