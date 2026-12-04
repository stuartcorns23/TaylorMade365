<?php
/**
 * Contact details, opening hours and social links from the Business Details
 * plugin (Settings > Business Details).
 *
 * The theme reads the plugin's data through these helpers only. When the
 * plugin is not active, or a detail is left empty there, the original
 * Taylor Made 365 details are used so the site never shows a blank.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the Business Details plugin is active.
 *
 * @return bool
 */
function tm365_bd_active() {
	return function_exists( 'bd_get_details' );
}

/**
 * Details used when the plugin is missing or a field is empty there.
 *
 * @return array
 */
function tm365_bd_fallbacks() {
	return array(
		'phone'    => '01902 288326',
		'email'    => 'info@taylormade365.co.uk',
		'location' => __( 'Wolverhampton, West Midlands', 'taylormade365' ),
		'hours'    => array(
			array( 'days' => __( 'Monday to Friday', 'taylormade365' ), 'time' => __( '8:00am – 6:00pm', 'taylormade365' ) ),
			array( 'days' => __( 'Saturday', 'taylormade365' ), 'time' => __( '9:00am – 1:00pm', 'taylormade365' ) ),
			array( 'days' => __( 'Sunday', 'taylormade365' ), 'time' => __( 'Closed', 'taylormade365' ) ),
		),
	);
}

/**
 * One business detail from the plugin, trimmed. Empty when the plugin is off.
 *
 * @param string $key Plugin field, e.g. 'phone', 'email', 'city'.
 * @return string
 */
function tm365_bd( $key ) {
	if ( ! tm365_bd_active() ) {
		return '';
	}
	$value = bd_get( $key );
	return is_string( $value ) ? trim( $value ) : '';
}

/**
 * A contact detail with the theme fallback.
 *
 * @param string $key 'phone', 'email' or 'location'.
 * @return string
 */
function tm365_bd_detail( $key ) {
	if ( 'location' === $key ) {
		$value = implode( ', ', array_filter( array( tm365_bd( 'city' ), tm365_bd( 'county' ) ) ) );
	} else {
		$value = tm365_bd( $key );
	}

	$fallbacks = tm365_bd_fallbacks();
	return '' !== $value ? $value : $fallbacks[ $key ];
}

/**
 * Full postal address lines from the plugin (empty when none is set).
 *
 * @return string[]
 */
function tm365_bd_address_lines() {
	return tm365_bd_active() && function_exists( 'bd_address_lines' ) ? bd_address_lines() : array();
}

/**
 * Opening hours as rows of { days, time }, with neighbouring days that share
 * the same hours combined, e.g. "Monday to Friday".
 *
 * @return array[]
 */
function tm365_bd_hours() {
	if ( ! tm365_bd_active() || ! function_exists( 'bd_days' ) ) {
		return tm365_bd_fallbacks()['hours'];
	}

	$details = bd_get_details();
	$groups  = array();

	foreach ( bd_days() as $day => $label ) {
		$h = isset( $details['hours'][ $day ] ) ? $details['hours'][ $day ] : array();
		if ( ! empty( $h['closed'] ) || empty( $h['open'] ) || empty( $h['close'] ) ) {
			$time = __( 'Closed', 'taylormade365' );
		} else {
			$time = bd_format_time( $h['open'] ) . ' – ' . bd_format_time( $h['close'] );
		}

		$last = count( $groups ) - 1;
		if ( $last >= 0 && $groups[ $last ]['time'] === $time ) {
			$groups[ $last ]['labels'][] = $label;
		} else {
			$groups[] = array( 'labels' => array( $label ), 'time' => $time );
		}
	}

	$rows = array();
	foreach ( $groups as $group ) {
		$labels = $group['labels'];
		$count  = count( $labels );
		if ( 1 === $count ) {
			$days = $labels[0];
		} elseif ( 2 === $count ) {
			/* translators: 1: first day, 2: second day. */
			$days = sprintf( __( '%1$s & %2$s', 'taylormade365' ), $labels[0], $labels[1] );
		} else {
			/* translators: 1: first day, 2: last day. */
			$days = sprintf( __( '%1$s to %2$s', 'taylormade365' ), $labels[0], $labels[ $count - 1 ] );
		}
		$rows[] = array( 'days' => $days, 'time' => $group['time'] );
	}

	return $rows;
}

/**
 * Note shown under the opening hours (e.g. bank holidays), from the plugin.
 *
 * @return string
 */
function tm365_bd_hours_note() {
	return tm365_bd( 'hours_note' );
}

/**
 * Social links filled in on the plugin, as { icon, label, url }.
 *
 * @return array[]
 */
function tm365_bd_socials() {
	if ( ! tm365_bd_active() || ! function_exists( 'bd_social_links' ) ) {
		return array();
	}

	$networks = function_exists( 'bd_social_networks' ) ? bd_social_networks() : array();
	$icons    = tm365_icon_paths();
	$socials  = array();

	foreach ( bd_social_links() as $network => $url ) {
		$socials[] = array(
			'icon'  => isset( $icons[ $network ] ) ? $network : 'link',
			'label' => isset( $networks[ $network ]['label'] ) ? $networks[ $network ]['label'] : ucfirst( $network ),
			'url'   => $url,
		);
	}

	return $socials;
}
