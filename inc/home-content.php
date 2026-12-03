<?php
/**
 * Hardcoded site and homepage content.
 *
 * Every piece of homepage copy lives here, grouped by section, and the template
 * parts in template-parts/home/ only read from these arrays. To make the page
 * dynamic later, change these functions to pull from ACF fields, the
 * Customizer or a CPT and return the same array shape: the templates will not
 * need to change.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Business details used across header, footer and CTAs.
 *
 * @return array
 */
function tm365_site_info() {
	return array(
		'phone'         => '01902 288326',
		'phone_tagline' => __( 'Get a free quote today', 'taylormade365' ),
		'email'         => 'info@taylormade365.co.uk',
		'location'      => __( 'Wolverhampton, West Midlands', 'taylormade365' ),
		'tagline'       => __( 'Property Maintenance & Building Contractors', 'taylormade365' ),
		'footer_script' => __( 'Building better tomorrows', 'taylormade365' ),
		'socials'       => array(
			array( 'icon' => 'facebook', 'label' => 'Facebook', 'url' => '#' ),
			array( 'icon' => 'instagram', 'label' => 'Instagram', 'url' => '#' ),
			array( 'icon' => 'x', 'label' => 'X', 'url' => '#' ),
		),
		'legal_links'   => array(
			array( 'label' => __( 'Privacy Policy', 'taylormade365' ), 'url' => home_url( '/privacy-policy/' ) ),
			array( 'label' => __( 'Terms & Conditions', 'taylormade365' ), 'url' => home_url( '/terms-and-conditions/' ) ),
		),
	);
}

/**
 * Homepage sections.
 *
 * @return array
 */
function tm365_home_content() {
	return array(
		'hero'     => array(
			'eyebrow'   => __( 'Property Maintenance & Building Contractors', 'taylormade365' ),
			'title'     => __( 'Keeping Your Property in Top Condition', 'taylormade365' ),
			'text'      => __( 'From small repairs to full renovations, Taylormade365 provides reliable, high-quality property maintenance and building services across the West Midlands.', 'taylormade365' ),
			'image'     => tm365_image( 'hero-house.jpg' ),
			'image_alt' => __( 'Modern house extension with large glass doors lit up at dusk', 'taylormade365' ),
			'buttons'   => array(
				array( 'label' => __( 'Get a Quote', 'taylormade365' ), 'url' => home_url( '/contact/' ), 'style' => 'primary' ),
				array( 'label' => __( 'Our Services', 'taylormade365' ), 'url' => '#services', 'style' => 'outline' ),
			),
		),

		'services' => array(
			'eyebrow' => __( 'Our Services', 'taylormade365' ),
			'title'   => __( 'Total Property Solutions', 'taylormade365' ),
			'text'    => __( 'We offer a complete range of property maintenance and building services, covering everything from everyday repairs to major renovations.', 'taylormade365' ),
			'items'   => array(
				array(
					'icon'  => 'house',
					'title' => __( 'General Maintenance', 'taylormade365' ),
					'text'  => __( 'Keeping your property safe, functional and looking its best.', 'taylormade365' ),
				),
				array(
					'icon'  => 'wrench',
					'title' => __( 'Repairs & Improvements', 'taylormade365' ),
					'text'  => __( 'From minor fixes to bigger upgrades, we\'ve got it covered.', 'taylormade365' ),
				),
				array(
					'icon'  => 'bricks',
					'title' => __( 'Building Work', 'taylormade365' ),
					'text'  => __( 'Extensions, conversions and structural work carried out to the highest standards.', 'taylormade365' ),
				),
				array(
					'icon'  => 'roller',
					'title' => __( 'Decorating', 'taylormade365' ),
					'text'  => __( 'Professional interior and exterior decorating for a fresh new look.', 'taylormade365' ),
				),
				array(
					'icon'  => 'droplet',
					'title' => __( 'Plumbing & Electrical', 'taylormade365' ),
					'text'  => __( 'Qualified and trusted trades for all your plumbing and electrical needs.', 'taylormade365' ),
				),
				array(
					'icon'  => 'leaf',
					'title' => __( 'External Works', 'taylormade365' ),
					'text'  => __( 'Fencing, decking, patios, driveways and more.', 'taylormade365' ),
				),
			),
		),

		'why'      => array(
			'eyebrow'   => __( 'Why Choose Taylormade365', 'taylormade365' ),
			'title'     => __( 'Quality Work. Trusted Service. Every Time.', 'taylormade365' ),
			'checklist' => array(
				__( 'Experienced & skilled team', 'taylormade365' ),
				__( 'High standards of workmanship', 'taylormade365' ),
				__( 'Reliable and on time', 'taylormade365' ),
				__( 'Competitive pricing', 'taylormade365' ),
				__( 'Domestic & commercial work', 'taylormade365' ),
				__( 'Fully insured', 'taylormade365' ),
			),
			'script'    => __( 'Your property is our priority', 'taylormade365' ),
			'images'    => array(
				array( 'src' => tm365_image( 'why-kitchen.jpg' ), 'alt' => __( 'Fitted kitchen with a large island', 'taylormade365' ) ),
				array( 'src' => tm365_image( 'why-garden-room.jpg' ), 'alt' => __( 'Brick garden room extension', 'taylormade365' ) ),
				array( 'src' => tm365_image( 'why-bathroom.jpg' ), 'alt' => __( 'Modern tiled bathroom', 'taylormade365' ) ),
				array( 'src' => tm365_image( 'why-driveway.jpg' ), 'alt' => __( 'Block paved driveway', 'taylormade365' ) ),
			),
		),

		'values'   => array(
			array(
				'icon'  => 'shield-check',
				'title' => __( 'Reliable & Professional', 'taylormade365' ),
				'text'  => __( 'We turn up, do the job right and leave no mess.', 'taylormade365' ),
			),
			array(
				'icon'  => 'users',
				'title' => __( 'Local & Trusted', 'taylormade365' ),
				'text'  => __( 'Proud to work with homeowners, landlords and businesses across the West Midlands.', 'taylormade365' ),
			),
			array(
				'icon'  => 'clock',
				'title' => __( 'Flexible & Responsive', 'taylormade365' ),
				'text'  => __( 'We work around your schedule to keep disruption to a minimum.', 'taylormade365' ),
			),
			array(
				'icon'  => 'thumbs-up',
				'title' => __( 'Customer Focused', 'taylormade365' ),
				'text'  => __( 'Your satisfaction is at the heart of everything we do.', 'taylormade365' ),
			),
		),

		'cta'      => array(
			'title'     => __( 'Need a reliable property maintenance and building contractor?', 'taylormade365' ),
			'text'      => __( 'Get in touch today for a free, no-obligation quote.', 'taylormade365' ),
			'image'     => tm365_image( 'cta-tools.jpg' ),
			'button'    => array( 'label' => __( 'Contact Us', 'taylormade365' ), 'url' => home_url( '/contact/' ) ),
		),
	);
}
