<?php
/**
 * Site and homepage content.
 *
 * Every piece of homepage copy is read here, grouped by section, and the
 * template parts in template-parts/home/ only read from these arrays. Copy
 * comes from Appearance > Customize > Taylor Made 365 (see inc/customizer.php),
 * and contact details from the Business Details plugin.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Business details used across header, footer and CTAs. Contact details and
 * social links come from the Business Details plugin (inc/business-details.php).
 *
 * @return array
 */
function tm365_site_info() {
	return array(
		'phone'          => tm365_bd_detail( 'phone' ),
		'mobile'         => tm365_bd( 'mobile' ),
		'phone_tagline'  => tm365_mod( 'phone_tagline' ),
		'email'          => tm365_bd_detail( 'email' ),
		'location'       => tm365_bd_detail( 'location' ),
		'address'        => tm365_bd_address_lines(),
		'tagline'        => tm365_mod( 'tagline' ),
		'footer_script'  => tm365_mod( 'footer_script' ),
		'copyright_name' => tm365_mod( 'copyright_name' ),
		'socials'        => tm365_bd_socials(),
		'legal_links'    => tm365_legal_links(),
	);
}

/**
 * Footer legal links: the Footer Legal Menu when one is assigned, otherwise
 * the Privacy Policy and Terms links from the Customizer.
 *
 * @return array[] { label, url }
 */
function tm365_legal_links() {
	$links     = array();
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations['footer'] ) ) {
		$items = wp_get_nav_menu_items( $locations['footer'] );
		foreach ( (array) $items as $item ) {
			if ( empty( $item->menu_item_parent ) ) {
				$links[] = array( 'label' => $item->title, 'url' => $item->url );
			}
		}
		if ( $links ) {
			return $links;
		}
	}

	$defaults = array(
		'privacy_url' => __( 'Privacy Policy', 'taylormade365' ),
		'terms_url'   => __( 'Terms & Conditions', 'taylormade365' ),
	);
	foreach ( $defaults as $key => $label ) {
		$url = tm365_mod_url( $key );
		if ( '' !== $url ) {
			$links[] = array( 'label' => $label, 'url' => $url );
		}
	}
	return $links;
}

/**
 * Numbered icon/title/text tiles from the Customizer. Tiles with no title
 * are left out.
 *
 * @param string $prefix Field prefix: 'service' or 'value'.
 * @param int    $count  Number of tiles.
 * @return array[]
 */
function tm365_mod_tiles( $prefix, $count ) {
	$tiles = array();
	for ( $n = 1; $n <= $count; $n++ ) {
		$title = trim( (string) tm365_mod( "{$prefix}_{$n}_title" ) );
		if ( '' === $title ) {
			continue;
		}
		$tiles[] = array(
			'icon'  => tm365_mod( "{$prefix}_{$n}_icon" ),
			'title' => $title,
			'text'  => tm365_mod( "{$prefix}_{$n}_text" ),
		);
	}
	return $tiles;
}

/**
 * Homepage sections.
 *
 * @return array
 */
function tm365_home_content() {
	$hero_image = tm365_mod_image( 'hero_image' );

	$buttons = array(
		array( 'label' => tm365_mod( 'hero_button_1_label' ), 'url' => tm365_mod_url( 'hero_button_1_url', tm365_contact_url() ), 'style' => 'primary' ),
		array( 'label' => tm365_mod( 'hero_button_2_label' ), 'url' => tm365_mod_url( 'hero_button_2_url', '#services' ), 'style' => 'outline' ),
	);
	$buttons = array_values(
		array_filter(
			$buttons,
			function ( $button ) {
				return '' !== trim( (string) $button['label'] );
			}
		)
	);

	$why_images = array();
	for ( $n = 1; $n <= 4; $n++ ) {
		$why_images[] = tm365_mod_image( "why_image_{$n}", 'large' );
	}

	return array(
		'hero'     => array(
			'eyebrow'   => tm365_mod( 'hero_eyebrow' ),
			'title'     => tm365_mod( 'hero_title' ),
			'text'      => tm365_mod( 'hero_text' ),
			'image'     => $hero_image['src'],
			'image_alt' => $hero_image['alt'],
			'buttons'   => $buttons,
		),

		'services' => array(
			'eyebrow' => tm365_mod( 'services_eyebrow' ),
			'title'   => tm365_mod( 'services_title' ),
			'text'    => tm365_mod( 'services_text' ),
			'items'   => tm365_mod_tiles( 'service', 6 ),
		),

		'why'      => array(
			'eyebrow'   => tm365_mod( 'why_eyebrow' ),
			'title'     => tm365_mod( 'why_title' ),
			'checklist' => tm365_mod_lines( 'why_checklist' ),
			'script'    => tm365_mod( 'why_script' ),
			'images'    => $why_images,
		),

		'values'   => tm365_mod_tiles( 'value', 4 ),

		'news'     => array(
			'eyebrow' => tm365_mod( 'news_eyebrow' ),
			'title'   => tm365_mod( 'news_title' ),
			'text'    => tm365_mod( 'news_text' ),
			'button'  => tm365_mod( 'news_button' ),
			'count'   => 3,
		),

		'cta'      => array(
			'title'  => tm365_mod( 'cta_title' ),
			'text'   => tm365_mod( 'cta_text' ),
			'image'  => tm365_mod_image( 'cta_image', 'large' )['src'],
			'button' => array(
				'label' => tm365_mod( 'cta_button_label' ),
				'url'   => tm365_mod_url( 'cta_button_url', tm365_contact_url() ),
			),
		),
	);
}
