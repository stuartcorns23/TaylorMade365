<?php
/**
 * Theme options in Appearance > Customize.
 *
 * Every editable setting is described once in tm365_customizer_fields(): the
 * Customizer sections and controls are built from that list, and templates
 * read values through tm365_mod() (and the tm365_mod_*() helpers), which fall
 * back to the field's default. The defaults are the original hardcoded copy,
 * so the site looks the same until something is changed. No plugins needed.
 *
 * Settings are stored as theme mods named "tm365_<key>".
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icons that can be picked for service and value tiles.
 *
 * @return array Icon key => label.
 */
function tm365_icon_choices() {
	return array(
		'house'        => __( 'House', 'taylormade365' ),
		'wrench'       => __( 'Wrench', 'taylormade365' ),
		'bricks'       => __( 'Bricks', 'taylormade365' ),
		'roller'       => __( 'Paint roller', 'taylormade365' ),
		'droplet'      => __( 'Water drop', 'taylormade365' ),
		'leaf'         => __( 'Leaf', 'taylormade365' ),
		'shield-check' => __( 'Shield with tick', 'taylormade365' ),
		'users'        => __( 'People', 'taylormade365' ),
		'clock'        => __( 'Clock', 'taylormade365' ),
		'thumbs-up'    => __( 'Thumbs up', 'taylormade365' ),
		'check'        => __( 'Tick', 'taylormade365' ),
		'calendar'     => __( 'Calendar', 'taylormade365' ),
		'phone'        => __( 'Phone', 'taylormade365' ),
		'mail'         => __( 'Email', 'taylormade365' ),
		'map-pin'      => __( 'Map pin', 'taylormade365' ),
	);
}

/**
 * Brand colours: key => array( label, default ). Each one sets a CSS custom
 * property (--tm-<key>) and a stop in the rainbow gradient.
 *
 * @return array
 */
function tm365_brand_colour_defaults() {
	return array(
		'red'    => array( __( 'Rainbow colour 1 (red)', 'taylormade365' ), '#ff2a4d' ),
		'orange' => array( __( 'Rainbow colour 2 (orange)', 'taylormade365' ), '#ff9a1f' ),
		'yellow' => array( __( 'Rainbow colour 3 (yellow)', 'taylormade365' ), '#ffe21a' ),
		'green'  => array( __( 'Rainbow colour 4 (green)', 'taylormade365' ), '#3fd15a' ),
		'blue'   => array( __( 'Rainbow colour 5 (blue)', 'taylormade365' ), '#1e9bff' ),
	);
}

/**
 * Every Customizer section and field, with the defaults that match the
 * original design.
 *
 * Field types: text, textarea, lines (one item per line), url, email, image
 * (attachment ID, with a bundled 'file' and 'alt' as the fallback), icon and
 * color.
 *
 * @return array Section id => array( title, description, fields ).
 */
function tm365_customizer_fields() {
	static $sections = null;
	if ( null !== $sections ) {
		return $sections;
	}

	$lines = function ( $items ) {
		return implode( "\n", $items );
	};

	$sections = array(
		'contact'  => array(
			'title'       => __( 'Contact Details', 'taylormade365' ),
			'description' => __( 'Shown in the header, footer, contact page and quote boxes.', 'taylormade365' ),
			'fields'      => array(
				'phone'         => array( 'label' => __( 'Phone number', 'taylormade365' ), 'type' => 'text', 'default' => '01902 288326' ),
				'phone_tagline' => array( 'label' => __( 'Text under the phone number in the header', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Get a free quote today', 'taylormade365' ) ),
				'email'         => array( 'label' => __( 'Email address', 'taylormade365' ), 'type' => 'email', 'default' => 'info@taylormade365.co.uk' ),
				'location'      => array( 'label' => __( 'Location', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Wolverhampton, West Midlands', 'taylormade365' ) ),
			),
		),

		'social'   => array(
			'title'       => __( 'Social Links', 'taylormade365' ),
			'description' => __( 'Full profile addresses, such as https://www.facebook.com/yourpage. Leave a box empty to hide that icon.', 'taylormade365' ),
			'fields'      => array(
				'social_facebook'  => array( 'label' => 'Facebook', 'type' => 'url', 'default' => '#' ),
				'social_instagram' => array( 'label' => 'Instagram', 'type' => 'url', 'default' => '#' ),
				'social_x'         => array( 'label' => 'X (Twitter)', 'type' => 'url', 'default' => '#' ),
				'social_linkedin'  => array( 'label' => 'LinkedIn', 'type' => 'url', 'default' => '' ),
				'social_whatsapp'  => array( 'label' => 'WhatsApp', 'type' => 'url', 'default' => '', 'description' => __( 'For example https://wa.me/447700900000', 'taylormade365' ) ),
			),
		),

		'footer'   => array(
			'title'  => __( 'Footer', 'taylormade365' ),
			'fields' => array(
				'footer_script'   => array( 'label' => __( 'Handwritten slogan', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Building better tomorrows', 'taylormade365' ) ),
				'copyright_name'  => array( 'label' => __( 'Copyright name', 'taylormade365' ), 'type' => 'text', 'default' => 'Taylormade365', 'description' => __( 'Shown after the © and the current year.', 'taylormade365' ) ),
				'tagline'         => array( 'label' => __( 'Footer tagline', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Property Maintenance & Building Contractors', 'taylormade365' ) ),
				'privacy_url'     => array( 'label' => __( 'Privacy Policy link', 'taylormade365' ), 'type' => 'url', 'default' => '/privacy-policy/', 'description' => __( 'Leave empty to hide. Ignored when a Footer Legal Menu is set in Menus.', 'taylormade365' ) ),
				'terms_url'       => array( 'label' => __( 'Terms & Conditions link', 'taylormade365' ), 'type' => 'url', 'default' => '/terms-and-conditions/', 'description' => __( 'Leave empty to hide. Ignored when a Footer Legal Menu is set in Menus.', 'taylormade365' ) ),
			),
		),

		'hero'     => array(
			'title'  => __( 'Homepage: Hero', 'taylormade365' ),
			'fields' => array(
				'hero_eyebrow'         => array( 'label' => __( 'Small heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Property Maintenance & Building Contractors', 'taylormade365' ) ),
				'hero_title'           => array( 'label' => __( 'Main heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Keeping Your Property in Top Condition', 'taylormade365' ) ),
				'hero_text'            => array( 'label' => __( 'Intro text', 'taylormade365' ), 'type' => 'textarea', 'default' => __( 'From small repairs to full renovations, Taylormade365 provides reliable, high-quality property maintenance and building services across the West Midlands.', 'taylormade365' ) ),
				'hero_image'           => array( 'label' => __( 'Background image', 'taylormade365' ), 'type' => 'image', 'file' => 'hero-house.jpg', 'alt' => __( 'Modern house extension with large glass doors lit up at dusk', 'taylormade365' ), 'description' => __( 'Landscape, at least 1800px wide.', 'taylormade365' ) ),
				'hero_button_1_label'  => array( 'label' => __( 'First button text', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Get a Quote', 'taylormade365' ) ),
				'hero_button_1_url'    => array( 'label' => __( 'First button link', 'taylormade365' ), 'type' => 'url', 'default' => '', 'description' => __( 'Leave empty to link to the contact page.', 'taylormade365' ) ),
				'hero_button_2_label'  => array( 'label' => __( 'Second button text', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Our Services', 'taylormade365' ), 'description' => __( 'Leave empty to hide the button.', 'taylormade365' ) ),
				'hero_button_2_url'    => array( 'label' => __( 'Second button link', 'taylormade365' ), 'type' => 'url', 'default' => '#services' ),
			),
		),

		'services' => array(
			'title'       => __( 'Homepage: Services', 'taylormade365' ),
			'description' => __( 'The heading is also used on the Services page. Leave a service title empty to hide that tile.', 'taylormade365' ),
			'fields'      => array(
				'services_eyebrow' => array( 'label' => __( 'Small heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Our Services', 'taylormade365' ) ),
				'services_title'   => array( 'label' => __( 'Main heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Total Property Solutions', 'taylormade365' ) ),
				'services_text'    => array( 'label' => __( 'Intro text', 'taylormade365' ), 'type' => 'textarea', 'default' => __( 'We offer a complete range of property maintenance and building services, covering everything from everyday repairs to major renovations.', 'taylormade365' ) ),
			),
		),

		'why'      => array(
			'title'  => __( 'Homepage: Why Choose Us', 'taylormade365' ),
			'fields' => array(
				'why_eyebrow'   => array( 'label' => __( 'Small heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Why Choose Taylormade365', 'taylormade365' ) ),
				'why_title'     => array( 'label' => __( 'Main heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Quality Work. Trusted Service. Every Time.', 'taylormade365' ) ),
				'why_checklist' => array(
					'label'       => __( 'Ticked points', 'taylormade365' ),
					'type'        => 'lines',
					'description' => __( 'One per line. Six fit the design best.', 'taylormade365' ),
					'default'     => $lines(
						array(
							__( 'Experienced & skilled team', 'taylormade365' ),
							__( 'High standards of workmanship', 'taylormade365' ),
							__( 'Reliable and on time', 'taylormade365' ),
							__( 'Competitive pricing', 'taylormade365' ),
							__( 'Domestic & commercial work', 'taylormade365' ),
							__( 'Fully insured', 'taylormade365' ),
						)
					),
				),
				'why_script'    => array( 'label' => __( 'Handwritten slogan', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Your property is our priority', 'taylormade365' ) ),
				'why_image_1'   => array( 'label' => __( 'Photo 1 (large, top left)', 'taylormade365' ), 'type' => 'image', 'file' => 'why-kitchen.jpg', 'alt' => __( 'Fitted kitchen with a large island', 'taylormade365' ) ),
				'why_image_2'   => array( 'label' => __( 'Photo 2', 'taylormade365' ), 'type' => 'image', 'file' => 'why-garden-room.jpg', 'alt' => __( 'Brick garden room extension', 'taylormade365' ) ),
				'why_image_3'   => array( 'label' => __( 'Photo 3', 'taylormade365' ), 'type' => 'image', 'file' => 'why-bathroom.jpg', 'alt' => __( 'Modern tiled bathroom', 'taylormade365' ) ),
				'why_image_4'   => array( 'label' => __( 'Photo 4', 'taylormade365' ), 'type' => 'image', 'file' => 'why-driveway.jpg', 'alt' => __( 'Block paved driveway', 'taylormade365' ) ),
			),
		),

		'values'   => array(
			'title'       => __( 'Value Tiles', 'taylormade365' ),
			'description' => __( 'The four tiles under the homepage, Services, Our Work and Contact pages. Leave a title empty to hide that tile.', 'taylormade365' ),
			'fields'      => array(),
		),

		'cta'      => array(
			'title'       => __( 'Call to Action Banner', 'taylormade365' ),
			'description' => __( 'The banner near the bottom of most pages.', 'taylormade365' ),
			'fields'      => array(
				'cta_title'        => array( 'label' => __( 'Heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Need a reliable property maintenance and building contractor?', 'taylormade365' ) ),
				'cta_text'         => array( 'label' => __( 'Text', 'taylormade365' ), 'type' => 'textarea', 'default' => __( 'Get in touch today for a free, no-obligation quote.', 'taylormade365' ) ),
				'cta_button_label' => array( 'label' => __( 'Button text', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Contact Us', 'taylormade365' ) ),
				'cta_button_url'   => array( 'label' => __( 'Button link', 'taylormade365' ), 'type' => 'url', 'default' => '', 'description' => __( 'Leave empty to link to the contact page.', 'taylormade365' ) ),
				'cta_image'        => array( 'label' => __( 'Image', 'taylormade365' ), 'type' => 'image', 'file' => 'cta-tools.jpg', 'alt' => '' ),
			),
		),

		'contact_page' => array(
			'title'       => __( 'Contact Page', 'taylormade365' ),
			'description' => __( 'Phone, email and location come from Contact Details.', 'taylormade365' ),
			'fields'      => array(
				'contact_eyebrow'    => array( 'label' => __( 'Small heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Contact Us', 'taylormade365' ) ),
				'contact_title'      => array( 'label' => __( 'Main heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Get Your Free Quote', 'taylormade365' ) ),
				'contact_text'       => array( 'label' => __( 'Intro text', 'taylormade365' ), 'type' => 'textarea', 'default' => __( 'Tell us a little about your property and the work you need, and we will get back to you within one working day. No obligation, no hard sell.', 'taylormade365' ) ),
				'contact_form_title' => array( 'label' => __( 'Form heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Send us an enquiry', 'taylormade365' ) ),
				'contact_form_text'  => array( 'label' => __( 'Form note', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Fields marked * are required.', 'taylormade365' ) ),
				'contact_hours'      => array(
					'label'       => __( 'Opening hours', 'taylormade365' ),
					'type'        => 'lines',
					'description' => __( 'One row per line, with the days and times split by a | character. For example: Saturday | 9:00am – 1:00pm', 'taylormade365' ),
					'default'     => $lines(
						array(
							__( 'Monday to Friday', 'taylormade365' ) . ' | ' . __( '8:00am – 6:00pm', 'taylormade365' ),
							__( 'Saturday', 'taylormade365' ) . ' | ' . __( '9:00am – 1:00pm', 'taylormade365' ),
							__( 'Sunday', 'taylormade365' ) . ' | ' . __( 'Closed', 'taylormade365' ),
						)
					),
				),
				'contact_area_title' => array( 'label' => __( 'Areas heading', 'taylormade365' ), 'type' => 'text', 'default' => __( 'Areas we cover', 'taylormade365' ) ),
				'contact_area_text'  => array( 'label' => __( 'Areas text', 'taylormade365' ), 'type' => 'textarea', 'default' => __( 'Based in Wolverhampton, we work with homeowners, landlords and businesses across the West Midlands, including:', 'taylormade365' ) ),
				'contact_towns'      => array(
					'label'       => __( 'Towns covered', 'taylormade365' ),
					'type'        => 'lines',
					'description' => __( 'One per line.', 'taylormade365' ),
					'default'     => $lines( array( 'Wolverhampton', 'Walsall', 'Dudley', 'Cannock', 'Telford', 'Stafford', 'Bridgnorth', 'Birmingham' ) ),
				),
			),
		),

		'colours'  => array(
			'title'       => __( 'Brand Colours', 'taylormade365' ),
			'description' => __( 'The five colours of the rainbow accent, from left to right. Used for the gradient bars, buttons, icons and highlights.', 'taylormade365' ),
			'fields'      => array(),
		),
	);

	// Six homepage service tiles.
	$service_defaults = array(
		array( 'house', __( 'General Maintenance', 'taylormade365' ), __( 'Keeping your property safe, functional and looking its best.', 'taylormade365' ) ),
		array( 'wrench', __( 'Repairs & Improvements', 'taylormade365' ), __( 'From minor fixes to bigger upgrades, we\'ve got it covered.', 'taylormade365' ) ),
		array( 'bricks', __( 'Building Work', 'taylormade365' ), __( 'Extensions, conversions and structural work carried out to the highest standards.', 'taylormade365' ) ),
		array( 'roller', __( 'Decorating', 'taylormade365' ), __( 'Professional interior and exterior decorating for a fresh new look.', 'taylormade365' ) ),
		array( 'droplet', __( 'Plumbing & Electrical', 'taylormade365' ), __( 'Qualified and trusted trades for all your plumbing and electrical needs.', 'taylormade365' ) ),
		array( 'leaf', __( 'External Works', 'taylormade365' ), __( 'Fencing, decking, patios, driveways and more.', 'taylormade365' ) ),
	);
	foreach ( $service_defaults as $i => $tile ) {
		$n = $i + 1;
		/* translators: %d: tile number. */
		$sections['services']['fields'][ "service_{$n}_icon" ] = array( 'label' => sprintf( __( 'Service %d: icon', 'taylormade365' ), $n ), 'type' => 'icon', 'default' => $tile[0] );
		/* translators: %d: tile number. */
		$sections['services']['fields'][ "service_{$n}_title" ] = array( 'label' => sprintf( __( 'Service %d: title', 'taylormade365' ), $n ), 'type' => 'text', 'default' => $tile[1] );
		/* translators: %d: tile number. */
		$sections['services']['fields'][ "service_{$n}_text" ] = array( 'label' => sprintf( __( 'Service %d: text', 'taylormade365' ), $n ), 'type' => 'textarea', 'default' => $tile[2] );
	}

	// Four value tiles.
	$value_defaults = array(
		array( 'shield-check', __( 'Reliable & Professional', 'taylormade365' ), __( 'We turn up, do the job right and leave no mess.', 'taylormade365' ) ),
		array( 'users', __( 'Local & Trusted', 'taylormade365' ), __( 'Proud to work with homeowners, landlords and businesses across the West Midlands.', 'taylormade365' ) ),
		array( 'clock', __( 'Flexible & Responsive', 'taylormade365' ), __( 'We work around your schedule to keep disruption to a minimum.', 'taylormade365' ) ),
		array( 'thumbs-up', __( 'Customer Focused', 'taylormade365' ), __( 'Your satisfaction is at the heart of everything we do.', 'taylormade365' ) ),
	);
	foreach ( $value_defaults as $i => $tile ) {
		$n = $i + 1;
		/* translators: %d: tile number. */
		$sections['values']['fields'][ "value_{$n}_icon" ] = array( 'label' => sprintf( __( 'Tile %d: icon', 'taylormade365' ), $n ), 'type' => 'icon', 'default' => $tile[0] );
		/* translators: %d: tile number. */
		$sections['values']['fields'][ "value_{$n}_title" ] = array( 'label' => sprintf( __( 'Tile %d: title', 'taylormade365' ), $n ), 'type' => 'text', 'default' => $tile[1] );
		/* translators: %d: tile number. */
		$sections['values']['fields'][ "value_{$n}_text" ] = array( 'label' => sprintf( __( 'Tile %d: text', 'taylormade365' ), $n ), 'type' => 'textarea', 'default' => $tile[2] );
	}

	foreach ( tm365_brand_colour_defaults() as $key => $colour ) {
		$sections['colours']['fields'][ "colour_{$key}" ] = array( 'label' => $colour[0], 'type' => 'color', 'default' => $colour[1] );
	}

	return $sections;
}

/**
 * Every field, keyed by its setting key.
 *
 * @return array
 */
function tm365_customizer_field_list() {
	static $list = null;
	if ( null === $list ) {
		$list = array();
		foreach ( tm365_customizer_fields() as $section ) {
			$list += $section['fields'];
		}
	}
	return $list;
}

/**
 * A theme option, or its default when it has not been set.
 *
 * @param string $key Field key from tm365_customizer_fields().
 * @return mixed
 */
function tm365_mod( $key ) {
	$fields  = tm365_customizer_field_list();
	$default = isset( $fields[ $key ]['default'] ) ? $fields[ $key ]['default'] : '';
	if ( isset( $fields[ $key ]['type'] ) && 'image' === $fields[ $key ]['type'] ) {
		$default = 0;
	}
	return get_theme_mod( 'tm365_' . $key, $default );
}

/**
 * A "one per line" option as an array of non-empty lines.
 *
 * @param string $key Field key.
 * @return string[]
 */
function tm365_mod_lines( $key ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) tm365_mod( $key ) );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * An image option: the chosen Media Library image, or the bundled fallback.
 *
 * @param string $key  Field key.
 * @param string $size Image size for a Media Library image.
 * @return array { src: string, alt: string }
 */
function tm365_mod_image( $key, $size = 'full' ) {
	$fields = tm365_customizer_field_list();
	$field  = isset( $fields[ $key ] ) ? $fields[ $key ] : array();
	$id     = absint( tm365_mod( $key ) );

	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, $size );
		if ( $src ) {
			return array(
				'src' => $src,
				'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
			);
		}
	}

	return array(
		'src' => isset( $field['file'] ) ? tm365_image( $field['file'] ) : '',
		'alt' => isset( $field['alt'] ) ? $field['alt'] : '',
	);
}

/**
 * A link option as a full URL. Site-relative paths ("/about/") are resolved
 * against the home URL, and an empty value gives $fallback.
 *
 * @param string $key      Field key.
 * @param string $fallback URL to use when the option is empty.
 * @return string
 */
function tm365_mod_url( $key, $fallback = '' ) {
	$url = trim( (string) tm365_mod( $key ) );
	if ( '' === $url ) {
		return $fallback;
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Brand colours, as set in the Customizer.
 *
 * @return array Key (red, orange, ...) => hex colour.
 */
function tm365_brand_colours() {
	$colours = array();
	foreach ( tm365_brand_colour_defaults() as $key => $colour ) {
		$value            = sanitize_hex_color( tm365_mod( "colour_{$key}" ) );
		$colours[ $key ] = $value ? $value : $colour[1];
	}
	return $colours;
}

/**
 * Sanitise a link: keeps full URLs, site-relative paths and #anchors.
 *
 * @param string $value Raw value.
 * @return string
 */
function tm365_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( '#' === $value[0] ) {
		return '#' . sanitize_title( substr( $value, 1 ) );
	}
	return esc_url_raw( $value, array( 'http', 'https', 'mailto', 'tel' ) );
}

/**
 * Sanitise an icon choice.
 *
 * @param string               $value   Raw value.
 * @param WP_Customize_Setting $setting Setting.
 * @return string
 */
function tm365_sanitize_icon( $value, $setting ) {
	return array_key_exists( $value, tm365_icon_choices() ) ? $value : $setting->default;
}

/**
 * Register the panel, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function tm365_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'tm365_theme',
		array(
			'title'       => __( 'Taylor Made 365', 'taylormade365' ),
			'description' => __( 'Contact details, homepage copy, banners and colours. The logo is under Site Identity, and menus under Menus.', 'taylormade365' ),
			'priority'    => 25,
		)
	);

	$sanitizers = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'lines'    => 'sanitize_textarea_field',
		'url'      => 'tm365_sanitize_link',
		'email'    => 'sanitize_email',
		'image'    => 'absint',
		'icon'     => 'tm365_sanitize_icon',
		'color'    => 'sanitize_hex_color',
	);

	$priority = 10;
	foreach ( tm365_customizer_fields() as $section_id => $section ) {
		$section_id = 'tm365_' . $section_id;
		$wp_customize->add_section(
			$section_id,
			array(
				'title'       => $section['title'],
				'description' => isset( $section['description'] ) ? $section['description'] : '',
				'panel'       => 'tm365_theme',
				'priority'    => $priority,
			)
		);
		$priority += 10;

		foreach ( $section['fields'] as $key => $field ) {
			$setting_id = 'tm365_' . $key;
			$type       = $field['type'];

			$wp_customize->add_setting(
				$setting_id,
				array(
					'default'           => 'image' === $type ? 0 : $field['default'],
					'sanitize_callback' => $sanitizers[ $type ],
					'transport'         => 'refresh',
				)
			);

			$args = array(
				'label'       => $field['label'],
				'description' => isset( $field['description'] ) ? $field['description'] : '',
				'section'     => $section_id,
			);

			if ( 'image' === $type ) {
				$args['mime_type'] = 'image';
				$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $setting_id, $args ) );
			} elseif ( 'color' === $type ) {
				$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting_id, $args ) );
			} else {
				$control_types = array(
					'lines' => 'textarea',
					'url'   => 'text',
					'icon'  => 'select',
				);
				$args['type'] = isset( $control_types[ $type ] ) ? $control_types[ $type ] : $type;
				if ( 'icon' === $type ) {
					$args['choices'] = tm365_icon_choices();
				}
				if ( 'url' === $type ) {
					$args['input_attrs'] = array( 'placeholder' => 'https://' );
				}
				$wp_customize->add_control( $setting_id, $args );
			}
		}
	}
}
add_action( 'customize_register', 'tm365_customize_register' );

/**
 * Print the brand colours as CSS custom properties when they differ from
 * the stylesheet defaults.
 */
function tm365_brand_colour_css() {
	$css      = '';
	$defaults = tm365_brand_colour_defaults();
	foreach ( tm365_brand_colours() as $key => $value ) {
		if ( strtolower( $value ) !== $defaults[ $key ][1] ) {
			$css .= '--tm-' . $key . ':' . $value . ';';
		}
	}
	if ( $css ) {
		wp_add_inline_style( 'tm365-main', ':root{' . $css . '}' );
	}
}
add_action( 'wp_enqueue_scripts', 'tm365_brand_colour_css', 20 );
