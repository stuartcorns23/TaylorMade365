<?php
/**
 * Taylor Made 365 theme setup.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TM365_VERSION', '1.6.0' );

require get_template_directory() . '/inc/icons.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/business-details.php';
require get_template_directory() . '/inc/home-content.php';
require get_template_directory() . '/inc/services.php';
require get_template_directory() . '/inc/projects.php';
require get_template_directory() . '/inc/contact.php';
require get_template_directory() . '/inc/blog.php';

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

	// Block editor: wide/full-width blocks, responsive video embeds, the brand
	// colours and rainbow gradient, and a dark editor that matches the site.
	$brand = tm365_brand_colours();
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => __( 'White', 'taylormade365' ), 'slug' => 'tm-white', 'color' => '#ffffff' ),
			array( 'name' => __( 'Light grey', 'taylormade365' ), 'slug' => 'tm-muted', 'color' => '#c9ccd3' ),
			array( 'name' => __( 'Charcoal', 'taylormade365' ), 'slug' => 'tm-charcoal', 'color' => '#16181d' ),
			array( 'name' => __( 'Black', 'taylormade365' ), 'slug' => 'tm-black', 'color' => '#0b0c0f' ),
			array( 'name' => __( 'Red', 'taylormade365' ), 'slug' => 'tm-red', 'color' => $brand['red'] ),
			array( 'name' => __( 'Orange', 'taylormade365' ), 'slug' => 'tm-orange', 'color' => $brand['orange'] ),
			array( 'name' => __( 'Yellow', 'taylormade365' ), 'slug' => 'tm-yellow', 'color' => $brand['yellow'] ),
			array( 'name' => __( 'Green', 'taylormade365' ), 'slug' => 'tm-green', 'color' => $brand['green'] ),
			array( 'name' => __( 'Blue', 'taylormade365' ), 'slug' => 'tm-blue', 'color' => $brand['blue'] ),
		)
	);
	add_theme_support(
		'editor-gradient-presets',
		array(
			array(
				'name'     => __( 'Rainbow', 'taylormade365' ),
				'slug'     => 'tm-rainbow',
				'gradient' => sprintf( 'linear-gradient(90deg, %1$s 0%%, %2$s 25%%, %3$s 45%%, %4$s 65%%, %5$s 100%%)', $brand['red'], $brand['orange'], $brand['yellow'], $brand['green'], $brand['blue'] ),
			),
		)
	);
	add_theme_support( 'editor-styles' );
	add_editor_style(
		array(
			'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap',
			'assets/css/editor.css',
		)
	);

	// Pages: the excerpt becomes the intro text under the title in the page hero.
	add_post_type_support( 'page', 'excerpt' );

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
