<?php
/**
 * Rainbow-bordered "Get a free quote" box used in page sidebars.
 *
 * @package TaylorMade365
 *
 * @var array $args { title: string, text: string } Both optional.
 */

$tm365_info = tm365_site_info();

// On a service page, preselect that service in the enquiry form.
$tm365_quote_url = tm365_contact_url();
if ( is_singular( 'tm365_service' ) ) {
	$tm365_quote_url = add_query_arg( 'service', rawurlencode( html_entity_decode( get_post_field( 'post_title' ), ENT_QUOTES, 'UTF-8' ) ), $tm365_quote_url );
}
$tm365_args = wp_parse_args(
	$args,
	array(
		'title' => __( 'Get a free quote', 'taylormade365' ),
		'text'  => __( 'Tell us about your project and we will get back to you with a free, no-obligation quote.', 'taylormade365' ),
	)
);
?>
<div class="tm-quote-box">
	<h2 class="tm-quote-box__title"><?php echo esc_html( $tm365_args['title'] ); ?></h2>
	<p class="tm-quote-box__text"><?php echo esc_html( $tm365_args['text'] ); ?></p>
	<a class="tm-quote-box__phone" href="<?php echo esc_attr( tm365_tel( $tm365_info['phone'] ) ); ?>">
		<?php tm365_the_icon( 'phone' ); ?>
		<strong><?php echo esc_html( $tm365_info['phone'] ); ?></strong>
	</a>
	<a class="tm-quote-box__email" href="mailto:<?php echo esc_attr( $tm365_info['email'] ); ?>">
		<?php tm365_the_icon( 'mail' ); ?>
		<?php echo esc_html( $tm365_info['email'] ); ?>
	</a>
	<a class="tm-btn tm-btn--rainbow" href="<?php echo esc_url( $tm365_quote_url . '#enquiry' ); ?>">
		<?php esc_html_e( 'Contact Us', 'taylormade365' ); ?>
		<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
	</a>
</div>
