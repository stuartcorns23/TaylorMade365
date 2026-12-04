<?php
/**
 * Inline SVG icon set.
 *
 * Icons are simple 24x24 line drawings (the wrench follows Lucide, ISC licence). Pass 'gradient' => true to stroke with
 * the brand rainbow gradient (defined once in tm365_svg_defs()).
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Raw inner markup for each icon.
 *
 * @return array
 */
function tm365_icon_paths() {
	return array(
		// Services.
		'house'        => '<path d="M3 11.5 12 4l9 7.5"/><path d="M5.5 9.5V20h13V9.5"/><path d="M10 20v-6h4v6"/>',
		'wrench'       => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/>',
		'bricks'       => '<rect x="3" y="4" width="18" height="16" rx="1"/><path d="M3 8h18M3 12h18M3 16h18"/><path d="M9 4v4M15 4v4M6 8v4M12 8v4M18 8v4M9 12v4M15 12v4M6 16v4M12 16v4M18 16v4"/>',
		'roller'       => '<rect x="3" y="3" width="15" height="5" rx="1.5"/><path d="M18 5.5h2.5V11H11v3"/><rect x="9.5" y="14" width="3" height="7" rx="1"/>',
		'droplet'      => '<path d="M12 3s6.5 7 6.5 11.5a6.5 6.5 0 0 1-13 0C5.5 10 12 3 12 3z"/><path d="M9 15a3 3 0 0 0 3 3"/>',
		'leaf'         => '<path d="M12 22v-9"/><path d="M12 15.5C7 15.5 3 12 3 6.5c5 0 9 3.5 9 9z"/><path d="M12 15.5c5 0 9-3.5 9-9-5 0-9 3.5-9 9z"/><path d="M12 12c-2.6-2.6-2.6-6.6 0-10 2.6 3.4 2.6 7.4 0 10z"/>',

		// Values.
		'shield-check' => '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.3 7.5 9.5 4.3-1.2 7.5-4.9 7.5-9.5V6z"/><path d="m8.8 12 2.2 2.2 4.2-4.4"/>',
		'users'        => '<circle cx="12" cy="7.5" r="3"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/><circle cx="5" cy="9.5" r="2.2"/><path d="M1.8 18.5v-.8A3.6 3.6 0 0 1 6 14.2"/><circle cx="19" cy="9.5" r="2.2"/><path d="M22.2 18.5v-.8A3.6 3.6 0 0 0 18 14.2"/>',
		'clock'        => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'thumbs-up'    => '<path d="M7 10v11H3.5V10z"/><path d="M7 10l4-7a2.2 2.2 0 0 1 2.5 2.6L12.8 9H19a2 2 0 0 1 2 2.3l-1.3 7.6A2.5 2.5 0 0 1 17.2 21H7"/>',

		// UI and contact.
		'phone'        => '<path d="M21 16.5v3a2 2 0 0 1-2.2 2A19 19 0 0 1 2.5 5.2 2 2 0 0 1 4.5 3h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.4 10.9a16 16 0 0 0 4.7 4.7l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
		'mail'         => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/>',
		'map-pin'      => '<path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'check'        => '<path d="m6 12.5 4 4 8-9"/>',
		'arrow-right'  => '<path d="M4 12h16"/><path d="m14 6 6 6-6 6"/>',
		'menu'         => '<path d="M3 6h18M3 12h18M3 18h18"/>',
		'close'        => '<path d="M5 5l14 14M19 5 5 19"/>',
		'arrow-left'   => '<path d="M20 12H4"/><path d="m10 6-6 6 6 6"/>',
		'calendar'     => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'folder'       => '<path d="M3 6.5A1.5 1.5 0 0 1 4.5 5H9l2 2.5h8.5A1.5 1.5 0 0 1 21 9v9.5a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.5z"/>',
		'search'       => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
		'link'         => '<path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1.2 1.2"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1.2-1.2"/>',

		// Social.
		'facebook'     => '<path d="M14.5 8H16V5h-2a4 4 0 0 0-4 4v2H8v3h2v7h3v-7h2.2l.5-3H13V9a1 1 0 0 1 1-1z"/>',
		'instagram'    => '<rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.6"/><circle cx="16.8" cy="7.2" r=".6"/>',
		'x'            => '<path d="M5 4h4l10 16h-4z"/><path d="M19 4l-6 6.8M5 20l6-6.8"/>',
		'linkedin'     => '<rect x="3.5" y="3.5" width="17" height="17" rx="2.5"/><path d="M8 10.5V16M8 7.6v.1M11.5 16v-5.5M11.5 13a2.5 2.5 0 0 1 5 0v3"/>',
		'tiktok'       => '<path d="M14 3v11.5a4 4 0 1 1-4-4"/><path d="M14 3c.4 2.8 2.3 4.6 5 4.8"/>',
		'youtube'      => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9.2 5 2.8-5 2.8z"/>',
		'pinterest'    => '<circle cx="12" cy="12" r="9"/><path d="M11 8.5c3-1 5.5.6 5 3.3-.4 2.2-2.4 3.3-4 2.4"/><path d="m11.4 10.5-2.4 10"/>',
		'whatsapp'     => '<path d="M4 20l1.2-4.1A8.3 8.3 0 1 1 8.4 19z"/><path d="M9 8.6c0 3.3 3 6.4 6.4 6.4l1-1.3-1.9-1-1 .8a5 5 0 0 1-2.2-2.2l.8-1-1-1.9z"/>',
	);
}

/**
 * Return an inline SVG icon.
 *
 * @param string $name Icon key.
 * @param array  $args Optional. 'gradient' (bool), 'class' (string), 'stroke' (float).
 * @return string
 */
function tm365_icon( $name, $args = array() ) {
	$paths = tm365_icon_paths();
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	$args = wp_parse_args(
		$args,
		array(
			'gradient' => false,
			'class'    => '',
			'stroke'   => 1.75,
		)
	);

	$stroke = $args['gradient'] ? 'url(#tm365-grad)' : 'currentColor';
	$class  = trim( 'tm-icon tm-icon--' . $name . ' ' . $args['class'] );

	return sprintf(
		'<svg class="%1$s" viewBox="0 0 24 24" fill="none" stroke="%2$s" stroke-width="%3$s" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg>',
		esc_attr( $class ),
		esc_attr( $stroke ),
		esc_attr( $args['stroke'] ),
		$paths[ $name ] // Static markup defined above.
	);
}

/**
 * Echo an icon.
 *
 * @param string $name Icon key.
 * @param array  $args Icon args.
 */
function tm365_the_icon( $name, $args = array() ) {
	echo tm365_icon( $name, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * The five <stop> elements of the brand rainbow gradient, in the colours set
 * in the Customizer.
 */
function tm365_rainbow_stops() {
	$offsets = array( 'red' => '0', 'orange' => '0.25', 'yellow' => '0.45', 'green' => '0.65', 'blue' => '1' );
	foreach ( tm365_brand_colours() as $key => $colour ) {
		printf( '<stop offset="%1$s" stop-color="%2$s"/>', esc_attr( $offsets[ $key ] ), esc_attr( $colour ) );
	}
}

/**
 * Shared SVG gradient definitions, printed once after <body>.
 */
function tm365_svg_defs() {
	?>
	<svg class="tm-svg-defs" width="0" height="0" aria-hidden="true" focusable="false">
		<defs>
			<linearGradient id="tm365-grad" gradientUnits="userSpaceOnUse" x1="2" y1="2" x2="22" y2="22">
				<?php tm365_rainbow_stops(); ?>
			</linearGradient>
			<linearGradient id="tm365-grad-h" x1="0" y1="0" x2="1" y2="0">
				<?php tm365_rainbow_stops(); ?>
			</linearGradient>
			<linearGradient id="tm365-grad-logo" gradientUnits="userSpaceOnUse" x1="2" y1="0" x2="70" y2="0">
				<?php tm365_rainbow_stops(); ?>
			</linearGradient>
		</defs>
	</svg>
	<?php
}
add_action( 'wp_body_open', 'tm365_svg_defs' );
