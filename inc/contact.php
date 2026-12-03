<?php
/**
 * Contact page: hardcoded copy, the page URL helper and the enquiry form
 * handler.
 *
 * The form posts back to the contact page itself. On success it redirects
 * (so a refresh does not resend the email) and shows a thank-you message; on
 * error it re-renders the page with the visitor's answers kept and the
 * problems listed. Spam protection is a nonce, a hidden honeypot field, a
 * minimum fill time and a small per-visitor hourly limit. No plugins needed.
 *
 * Enquiries go to the WordPress admin email (Settings > General). Use the
 * 'tm365_contact_recipient' filter to send them somewhere else.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact page copy. Like tm365_home_content(), change this function to make
 * the page dynamic later; the template only reads this array.
 *
 * @return array
 */
function tm365_contact_content() {
	return array(
		'hero'  => array(
			'eyebrow' => __( 'Contact Us', 'taylormade365' ),
			'title'   => __( 'Get Your Free Quote', 'taylormade365' ),
			'text'    => __( 'Tell us a little about your property and the work you need, and we will get back to you within one working day. No obligation, no hard sell.', 'taylormade365' ),
		),
		'form'  => array(
			'title' => __( 'Send us an enquiry', 'taylormade365' ),
			'text'  => __( 'Fields marked * are required.', 'taylormade365' ),
		),
		// Placeholder hours: replace with the real ones.
		'hours' => array(
			array( 'days' => __( 'Monday to Friday', 'taylormade365' ), 'time' => __( '8:00am – 6:00pm', 'taylormade365' ) ),
			array( 'days' => __( 'Saturday', 'taylormade365' ), 'time' => __( '9:00am – 1:00pm', 'taylormade365' ) ),
			array( 'days' => __( 'Sunday', 'taylormade365' ), 'time' => __( 'Closed', 'taylormade365' ) ),
		),
		'area'  => array(
			'title' => __( 'Areas we cover', 'taylormade365' ),
			'text'  => __( 'Based in Wolverhampton, we work with homeowners, landlords and businesses across the West Midlands, including:', 'taylormade365' ),
			'towns' => array( 'Wolverhampton', 'Walsall', 'Dudley', 'Cannock', 'Telford', 'Stafford', 'Bridgnorth', 'Birmingham' ),
		),
	);
}

/**
 * The contact page, if one exists: a page using the Contact template, or else
 * a page with the slug "contact".
 *
 * @return WP_Post|null
 */
function tm365_contact_page() {
	static $page = null;
	if ( $page ) {
		return $page;
	}

	$found = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => 'page-contact.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'no_found_rows'  => true,
		)
	);
	if ( $found ) {
		$page = $found[0];
	} else {
		$by_slug = get_page_by_path( 'contact' );
		if ( $by_slug && 'publish' === $by_slug->post_status ) {
			$page = $by_slug;
		}
	}
	return $page ? $page : null;
}

/**
 * URL of the contact page. Every "Get a Quote" and "Contact Us" button uses
 * this, so they follow the page if its slug changes.
 *
 * @param string $fragment Optional. Anchor to append, without the #.
 * @return string
 */
function tm365_contact_url( $fragment = '' ) {
	$page = tm365_contact_page();
	$url  = $page ? get_permalink( $page ) : home_url( '/contact/' );
	return $fragment ? $url . '#' . $fragment : $url;
}

/**
 * Whether the current request is the contact page.
 *
 * @return bool
 */
function tm365_is_contact_page() {
	$page = tm365_contact_page();
	return ( $page && is_page( $page->ID ) ) || is_page_template( 'page-contact.php' ) || tm365_contact_is_fallback();
}

/**
 * Whether this request is /contact/ on a site with no published contact page
 * (for example the page is still a draft, or is in the bin). The theme then
 * shows the contact template itself instead of a "Nothing found" page, so the
 * quote buttons never lead to a dead end.
 *
 * @return bool
 */
function tm365_contact_is_fallback() {
	global $wp;
	static $result = null;
	if ( null !== $result ) {
		return $result;
	}
	if ( ! did_action( 'wp' ) ) {
		return false; // Too early to know; don't cache.
	}
	$path   = isset( $wp->request ) ? trim( (string) $wp->request, '/' ) : '';
	$result = is_404() && 'contact' === $path && ! tm365_contact_page();
	return $result;
}

/**
 * Serve the fallback contact page with a 200 status and the right title.
 */
function tm365_contact_fallback_setup() {
	if ( ! tm365_contact_is_fallback() ) {
		return;
	}
	global $wp_query;
	$wp_query->is_404 = false;
	status_header( 200 );

	add_filter(
		'template_include',
		function () {
			return get_template_directory() . '/page-contact.php';
		},
		99
	);
	add_filter(
		'document_title_parts',
		function ( $parts ) {
			$parts['title'] = __( 'Contact', 'taylormade365' );
			return $parts;
		}
	);
	add_filter(
		'body_class',
		function ( $classes ) {
			$classes   = array_diff( $classes, array( 'error404' ) );
			$classes[] = 'page-template-page-contact';
			return $classes;
		}
	);
}
add_action( 'template_redirect', 'tm365_contact_fallback_setup', 0 );

/**
 * Create a published "Contact" page using the Contact template the first time
 * the theme runs, unless the site already has one.
 */
function tm365_ensure_contact_page() {
	// Versioned so sites that ran 1.2.0 (which could skip this) check again.
	if ( get_option( 'tm365_contact_page_checked' ) === TM365_VERSION ) {
		return;
	}
	update_option( 'tm365_contact_page_checked', TM365_VERSION );

	if ( tm365_contact_page() || get_page_by_path( 'contact' ) ) {
		return;
	}

	wp_insert_post(
		array(
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'post_title'    => __( 'Contact', 'taylormade365' ),
			'post_name'     => 'contact',
			'post_content'  => '',
			'page_template' => 'page-contact.php',
		)
	);
}
add_action( 'init', 'tm365_ensure_contact_page', 100 );

/**
 * Services offered in the form's dropdown: titles from the Services post type.
 *
 * @return string[]
 */
function tm365_contact_service_options() {
	$titles = array();
	if ( function_exists( 'tm365_get_services' ) ) {
		foreach ( tm365_get_services() as $service ) {
			$titles[] = $service->post_title;
		}
	}
	if ( ! $titles ) {
		foreach ( tm365_home_content()['services']['items'] as $item ) {
			$titles[] = $item['title'];
		}
	}
	$titles = array_map(
		function ( $title ) {
			// Titles can be stored with entities (&amp;); compare plain text.
			return trim( html_entity_decode( wp_strip_all_tags( $title ), ENT_QUOTES, 'UTF-8' ) );
		},
		$titles
	);
	return array_values( array_unique( array_filter( $titles ) ) );
}

/**
 * Value used for "Something else / not sure" in the service dropdown.
 */
const TM365_CONTACT_OTHER = 'other';

/**
 * Seconds a person must spend on the form before submitting. Bots are faster.
 */
const TM365_CONTACT_MIN_SECONDS = 3;

/**
 * Enquiries allowed per visitor per hour.
 */
const TM365_CONTACT_HOURLY_LIMIT = 5;

/**
 * Form state shared between the handler and the template.
 *
 * @param array|null $set Optional. New state to store.
 * @return array { status: ''|'sent'|'error', errors: array, values: array }
 */
function tm365_contact_state( $set = null ) {
	static $state = array(
		'status' => '',
		'errors' => array(),
		'values' => array(),
	);
	if ( null !== $set ) {
		$state = array_merge( $state, $set );
	}
	return $state;
}

/**
 * Signed timestamp for the time trap, so it cannot be faked.
 *
 * @param int $time Unix time.
 * @return string
 */
function tm365_contact_stamp( $time ) {
	return $time . '.' . wp_hash( 'tm365_contact|' . $time, 'nonce' );
}

/**
 * Check a signed timestamp. Returns the seconds since the form was shown, or
 * false if the stamp is missing or tampered with.
 *
 * @param string $stamp Value from tm365_contact_stamp().
 * @return int|false
 */
function tm365_contact_stamp_age( $stamp ) {
	$parts = explode( '.', (string) $stamp, 2 );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return false;
	}
	if ( ! hash_equals( tm365_contact_stamp( (int) $parts[0] ), (string) $stamp ) ) {
		return false;
	}
	return time() - (int) $parts[0];
}

/**
 * Hashed visitor key for the hourly limit. The IP address is not stored.
 *
 * @return string
 */
function tm365_contact_rate_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'tm365_enq_' . substr( wp_hash( $ip ), 0, 20 );
}

/**
 * Clean and validate a submission.
 *
 * @param array $raw Unslashed $_POST.
 * @return array { values: array, errors: array }
 */
function tm365_contact_validate( $raw ) {
	$services = tm365_contact_service_options();

	$values = array(
		'name'     => isset( $raw['tm_name'] ) ? sanitize_text_field( $raw['tm_name'] ) : '',
		'email'    => isset( $raw['tm_email'] ) ? sanitize_email( $raw['tm_email'] ) : '',
		'phone'    => isset( $raw['tm_phone'] ) ? sanitize_text_field( $raw['tm_phone'] ) : '',
		'postcode' => isset( $raw['tm_postcode'] ) ? strtoupper( sanitize_text_field( $raw['tm_postcode'] ) ) : '',
		'service'  => isset( $raw['tm_service'] ) ? sanitize_text_field( $raw['tm_service'] ) : '',
		'message'  => isset( $raw['tm_message'] ) ? sanitize_textarea_field( $raw['tm_message'] ) : '',
	);

	$errors = array();

	if ( '' === $values['name'] ) {
		$errors['name'] = __( 'Please enter your name.', 'taylormade365' );
	} elseif ( mb_strlen( $values['name'] ) > 100 ) {
		$errors['name'] = __( 'Please enter a shorter name.', 'taylormade365' );
	}

	$typed_email = isset( $raw['tm_email'] ) ? trim( sanitize_text_field( $raw['tm_email'] ) ) : '';
	if ( '' === $typed_email ) {
		$errors['email'] = __( 'Please enter your email address.', 'taylormade365' );
	} elseif ( ! is_email( $values['email'] ) || $values['email'] !== $typed_email ) {
		$errors['email'] = __( 'Please enter a valid email address, like name@example.com.', 'taylormade365' );
		$values['email'] = $typed_email; // Show back what they typed so they can fix it.
	}

	if ( '' !== $values['phone'] ) {
		$digits = preg_replace( '/\D/', '', $values['phone'] );
		if ( ! preg_match( '/^[0-9+()\s.-]+$/', $values['phone'] ) || strlen( $digits ) < 10 || strlen( $digits ) > 15 ) {
			$errors['phone'] = __( 'Please enter a valid phone number, or leave it blank.', 'taylormade365' );
		}
	}

	if ( mb_strlen( $values['postcode'] ) > 40 ) {
		$errors['postcode'] = __( 'Please enter just your postcode or town.', 'taylormade365' );
	}

	if ( '' !== $values['service'] && TM365_CONTACT_OTHER !== $values['service'] && ! in_array( $values['service'], $services, true ) ) {
		$values['service'] = '';
	}

	if ( '' === trim( $values['message'] ) ) {
		$errors['message'] = __( 'Please tell us a little about the work you need.', 'taylormade365' );
	} elseif ( mb_strlen( $values['message'] ) > 5000 ) {
		$errors['message'] = __( 'Please keep your message under 5,000 characters.', 'taylormade365' );
	}

	return array(
		'values' => $values,
		'errors' => $errors,
	);
}

/**
 * Send the enquiry email.
 *
 * @param array $values Clean values from tm365_contact_validate().
 * @return bool
 */
function tm365_contact_send( $values ) {
	$to = apply_filters( 'tm365_contact_recipient', get_option( 'admin_email' ), $values );

	$service = TM365_CONTACT_OTHER === $values['service'] ? __( 'Something else / not sure', 'taylormade365' ) : $values['service'];

	/* translators: 1: visitor name, 2: site name. */
	$subject = sprintf( __( 'New enquiry from %1$s via %2$s', 'taylormade365' ), $values['name'], wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );

	$lines = array(
		__( 'Name', 'taylormade365' )            => $values['name'],
		__( 'Email', 'taylormade365' )           => $values['email'],
		__( 'Phone', 'taylormade365' )           => $values['phone'],
		__( 'Postcode / town', 'taylormade365' ) => $values['postcode'],
		__( 'Service', 'taylormade365' )         => $service,
	);

	$body = '';
	foreach ( $lines as $label => $value ) {
		$body .= $label . ': ' . ( '' !== $value ? $value : '-' ) . "\n";
	}
	$body .= "\n" . __( 'Message', 'taylormade365' ) . ":\n" . $values['message'] . "\n\n";
	/* translators: %s: contact page URL. */
	$body .= '-- ' . "\n" . sprintf( __( 'Sent from the contact form at %s', 'taylormade365' ), tm365_contact_url() ) . "\n";

	// The name is already single-line; strip characters that matter in headers.
	$reply_name = trim( str_replace( array( '"', '<', '>', ',', ';', "\r", "\n" ), '', $values['name'] ) );
	$headers    = array( 'Reply-To: ' . ( $reply_name ? '"' . $reply_name . '" ' : '' ) . '<' . $values['email'] . '>' );

	return wp_mail( $to, $subject, $body, $headers );
}

/**
 * Handle a form submission on the contact page.
 */
function tm365_contact_handle() {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || ! isset( $_POST['tm365_contact'] ) ) { // phpcs:ignore WordPress.Security
		return;
	}
	if ( ! tm365_is_contact_page() ) {
		return;
	}

	$raw = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified below.

	$fail = function ( $message, $values = array(), $errors = array() ) {
		tm365_contact_state(
			array(
				'status' => 'error',
				'errors' => array_merge( array( 'form' => $message ), $errors ),
				'values' => $values,
			)
		);
	};

	$check = tm365_contact_validate( $raw );

	if ( ! isset( $raw['tm365_contact_nonce'] ) || ! wp_verify_nonce( $raw['tm365_contact_nonce'], 'tm365_contact' ) ) {
		$fail( __( 'Your session expired. Please check your details and send the form again.', 'taylormade365' ), $check['values'] );
		return;
	}

	$sent_url = add_query_arg( 'enquiry', 'sent', tm365_contact_url() ) . '#enquiry';

	// Honeypot filled in or form sent too fast: almost certainly a bot. Show
	// the normal thank-you page so it learns nothing, but send nothing.
	$age = tm365_contact_stamp_age( isset( $raw['tm365_ts'] ) ? $raw['tm365_ts'] : '' );
	if ( ! empty( $raw['tm_website'] ) || false === $age || $age < TM365_CONTACT_MIN_SECONDS ) {
		wp_safe_redirect( $sent_url, 303 );
		exit;
	}

	if ( $check['errors'] ) {
		$fail( __( 'Please check the highlighted fields and try again.', 'taylormade365' ), $check['values'], $check['errors'] );
		return;
	}

	$rate_key = tm365_contact_rate_key();
	$count    = (int) get_transient( $rate_key );
	if ( $count >= TM365_CONTACT_HOURLY_LIMIT ) {
		$fail( __( 'You have sent a few enquiries already. Please give us a call instead, or try again in an hour.', 'taylormade365' ), $check['values'] );
		return;
	}

	if ( ! tm365_contact_send( $check['values'] ) ) {
		$fail( __( 'Sorry, your message could not be sent. Please try again, or give us a call.', 'taylormade365' ), $check['values'] );
		return;
	}

	set_transient( $rate_key, $count + 1, HOUR_IN_SECONDS );

	wp_safe_redirect( $sent_url, 303 );
	exit;
}
add_action( 'template_redirect', 'tm365_contact_handle' );

/**
 * Pick up the thank-you state after the redirect, and keep the contact page
 * out of page caches while it shows a result.
 */
function tm365_contact_status_from_query() {
	if ( ! tm365_is_contact_page() ) {
		return;
	}
	if ( isset( $_GET['enquiry'] ) && 'sent' === $_GET['enquiry'] && '' === tm365_contact_state()['status'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		tm365_contact_state( array( 'status' => 'sent' ) );
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true ); // Nonce and timestamp must be fresh.
	}
	nocache_headers();
}
add_action( 'template_redirect', 'tm365_contact_status_from_query', 11 );

/**
 * Don't index the thank-you URL.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function tm365_contact_robots( $robots ) {
	if ( 'sent' === tm365_contact_state()['status'] ) {
		$robots['noindex'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'tm365_contact_robots' );
