<?php
/**
 * Template Name: Contact
 *
 * Contact page: hero, enquiry form, contact details, opening hours and the
 * areas we cover. WordPress uses this automatically for a page with the slug
 * "contact"; it can also be picked as the template for any other page.
 *
 * Copy lives in tm365_contact_content() (inc/contact.php). Anything written in
 * the page editor is shown above the form.
 *
 * @package TaylorMade365
 */

get_header();

$tm365_home    = tm365_home_content();
$tm365_info    = tm365_site_info();
$tm365_contact = tm365_contact_content();
$tm365_state   = tm365_contact_state();
$tm365_values  = wp_parse_args(
	$tm365_state['values'],
	array(
		'name'     => '',
		'email'    => '',
		'phone'    => '',
		'postcode' => '',
		'service'  => isset( $_GET['service'] ) ? sanitize_text_field( wp_unslash( $_GET['service'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- preselects the dropdown only.
		'message'  => '',
	)
);
$tm365_errors   = $tm365_state['errors'];
$tm365_services = tm365_contact_service_options();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => $tm365_contact['hero']['eyebrow'],
		'title'   => $tm365_contact['hero']['title'],
		'text'    => $tm365_contact['hero']['text'],
		'crumbs'  => array(
			array( 'label' => __( 'Home', 'taylormade365' ), 'url' => home_url( '/' ) ),
			array( 'label' => get_the_title() ? get_the_title() : __( 'Contact', 'taylormade365' ), 'url' => '' ),
		),
	)
);

/**
 * Print a text field with its label and error.
 *
 * @param string $key      Field key (name is tm_{key}).
 * @param string $label    Visible label.
 * @param array  $field    { type, required, autocomplete, inputmode, values, errors }.
 */
$tm365_field = function ( $key, $label, $field ) {
	$id    = 'tm-' . $key;
	$error = isset( $field['errors'][ $key ] ) ? $field['errors'][ $key ] : '';
	?>
	<div class="tm-field<?php echo $error ? ' has-error' : ''; ?>">
		<label class="tm-field__label" for="<?php echo esc_attr( $id ); ?>">
			<?php echo esc_html( $label ); ?><?php echo ! empty( $field['required'] ) ? ' <span class="tm-field__req" aria-hidden="true">*</span>' : ''; ?>
		</label>
		<input
			class="tm-field__input"
			type="<?php echo esc_attr( $field['type'] ); ?>"
			id="<?php echo esc_attr( $id ); ?>"
			name="tm_<?php echo esc_attr( $key ); ?>"
			value="<?php echo esc_attr( $field['values'][ $key ] ); ?>"
			autocomplete="<?php echo esc_attr( $field['autocomplete'] ); ?>"
			<?php echo ! empty( $field['inputmode'] ) ? 'inputmode="' . esc_attr( $field['inputmode'] ) . '"' : ''; ?>
			<?php echo ! empty( $field['maxlength'] ) ? 'maxlength="' . esc_attr( $field['maxlength'] ) . '"' : ''; ?>
			<?php echo ! empty( $field['required'] ) ? 'required aria-required="true"' : ''; ?>
			<?php echo $error ? 'aria-invalid="true" aria-describedby="' . esc_attr( $id ) . '-error"' : ''; ?>
		>
		<?php if ( $error ) : ?>
			<p class="tm-field__error" id="<?php echo esc_attr( $id ); ?>-error"><?php echo esc_html( $error ); ?></p>
		<?php endif; ?>
	</div>
	<?php
};

$tm365_common = array(
	'values' => $tm365_values,
	'errors' => $tm365_errors,
);
?>
<section class="tm-section tm-contact">
	<div class="tm-container tm-contact__grid">
		<div class="tm-contact__main">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( '' !== trim( get_the_content() ) ) :
					?>
					<div class="tm-contact__intro tm-prose"><?php the_content(); ?></div>
					<?php
				endif;
			endwhile;
			?>

			<div class="tm-enquiry" id="enquiry">
				<?php if ( 'sent' === $tm365_state['status'] ) : ?>
					<div class="tm-enquiry__done" role="status" tabindex="-1" data-tm-focus>
						<span class="tm-enquiry__done-icon"><?php tm365_the_icon( 'check', array( 'gradient' => true, 'stroke' => 2 ) ); ?></span>
						<h2 class="tm-enquiry__title"><?php esc_html_e( 'Thank you, your enquiry has been sent', 'taylormade365' ); ?></h2>
						<p><?php esc_html_e( 'We will be in touch within one working day. If it is urgent, give us a call.', 'taylormade365' ); ?></p>
						<a class="tm-enquiry__phone" href="<?php echo esc_attr( tm365_tel( $tm365_info['phone'] ) ); ?>">
							<?php tm365_the_icon( 'phone' ); ?>
							<strong><?php echo esc_html( $tm365_info['phone'] ); ?></strong>
						</a>
						<a class="tm-link-arrow" href="<?php echo esc_url( remove_query_arg( 'enquiry', tm365_contact_url() ) ); ?>#enquiry">
							<?php esc_html_e( 'Send another enquiry', 'taylormade365' ); ?>
							<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
						</a>
					</div>
				<?php else : ?>
					<h2 class="tm-enquiry__title"><?php echo esc_html( $tm365_contact['form']['title'] ); ?></h2>
					<p class="tm-enquiry__text"><?php echo esc_html( $tm365_contact['form']['text'] ); ?></p>

					<?php if ( ! empty( $tm365_errors['form'] ) ) : ?>
						<div class="tm-form-notice tm-form-notice--error" role="alert" tabindex="-1" data-tm-focus>
							<p><strong><?php echo esc_html( $tm365_errors['form'] ); ?></strong></p>
							<?php
							$tm365_field_errors = array_diff_key( $tm365_errors, array( 'form' => true ) );
							if ( $tm365_field_errors ) :
								?>
								<ul>
									<?php foreach ( $tm365_field_errors as $tm365_key => $tm365_message ) : ?>
										<li><a href="#tm-<?php echo esc_attr( $tm365_key ); ?>"><?php echo esc_html( $tm365_message ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<form class="tm-form" method="post" action="<?php echo esc_url( tm365_contact_url( 'enquiry' ) ); ?>">
						<input type="hidden" name="tm365_contact" value="1">
						<input type="hidden" name="tm365_ts" value="<?php echo esc_attr( tm365_contact_stamp( time() ) ); ?>">
						<?php wp_nonce_field( 'tm365_contact', 'tm365_contact_nonce', false ); ?>

						<div class="tm-form__hp" aria-hidden="true">
							<label for="tm-website"><?php esc_html_e( 'Leave this field empty', 'taylormade365' ); ?></label>
							<input type="text" id="tm-website" name="tm_website" value="" tabindex="-1" autocomplete="off">
						</div>

						<div class="tm-form__row">
							<?php
							$tm365_field( 'name', __( 'Your name', 'taylormade365' ), $tm365_common + array( 'type' => 'text', 'required' => true, 'autocomplete' => 'name', 'maxlength' => 100 ) );
							$tm365_field( 'email', __( 'Email address', 'taylormade365' ), $tm365_common + array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email', 'maxlength' => 200 ) );
							?>
						</div>
						<div class="tm-form__row">
							<?php
							$tm365_field( 'phone', __( 'Phone number', 'taylormade365' ), $tm365_common + array( 'type' => 'tel', 'autocomplete' => 'tel', 'inputmode' => 'tel', 'maxlength' => 30 ) );
							$tm365_field( 'postcode', __( 'Postcode or town', 'taylormade365' ), $tm365_common + array( 'type' => 'text', 'autocomplete' => 'postal-code', 'maxlength' => 40 ) );
							?>
						</div>

						<div class="tm-field">
							<label class="tm-field__label" for="tm-service"><?php esc_html_e( 'What do you need help with?', 'taylormade365' ); ?></label>
							<div class="tm-field__select">
								<select class="tm-field__input" id="tm-service" name="tm_service">
									<option value=""><?php esc_html_e( 'Choose a service (optional)', 'taylormade365' ); ?></option>
									<?php foreach ( $tm365_services as $tm365_service ) : ?>
										<option value="<?php echo esc_attr( $tm365_service ); ?>" <?php selected( $tm365_values['service'], $tm365_service ); ?>><?php echo esc_html( $tm365_service ); ?></option>
									<?php endforeach; ?>
									<option value="<?php echo esc_attr( TM365_CONTACT_OTHER ); ?>" <?php selected( $tm365_values['service'], TM365_CONTACT_OTHER ); ?>><?php esc_html_e( 'Something else / not sure', 'taylormade365' ); ?></option>
								</select>
							</div>
						</div>

						<div class="tm-field<?php echo isset( $tm365_errors['message'] ) ? ' has-error' : ''; ?>">
							<label class="tm-field__label" for="tm-message"><?php esc_html_e( 'Tell us about the job', 'taylormade365' ); ?> <span class="tm-field__req" aria-hidden="true">*</span></label>
							<textarea
								class="tm-field__input"
								id="tm-message"
								name="tm_message"
								rows="6"
								maxlength="5000"
								required
								aria-required="true"
								placeholder="<?php esc_attr_e( 'What needs doing, roughly how big the job is, and when you would like it done.', 'taylormade365' ); ?>"
								<?php echo isset( $tm365_errors['message'] ) ? 'aria-invalid="true" aria-describedby="tm-message-error"' : ''; ?>
							><?php echo esc_textarea( $tm365_values['message'] ); ?></textarea>
							<?php if ( isset( $tm365_errors['message'] ) ) : ?>
								<p class="tm-field__error" id="tm-message-error"><?php echo esc_html( $tm365_errors['message'] ); ?></p>
							<?php endif; ?>
						</div>

						<div class="tm-form__foot">
							<p class="tm-form__privacy">
								<?php
								printf(
									/* translators: %s: privacy policy link. */
									esc_html__( 'We only use your details to reply to your enquiry. See our %s.', 'taylormade365' ),
									'<a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '">' . esc_html__( 'privacy policy', 'taylormade365' ) . '</a>'
								);
								?>
							</p>
							<button class="tm-btn tm-btn--rainbow" type="submit">
								<?php esc_html_e( 'Send Enquiry', 'taylormade365' ); ?>
								<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
							</button>
						</div>
					</form>
				<?php endif; ?>
			</div>
		</div>

		<aside class="tm-contact__aside">
			<div class="tm-contact-card tm-contact-card--details">
				<h2 class="tm-contact-card__title"><?php esc_html_e( 'Talk to us', 'taylormade365' ); ?></h2>
				<ul class="tm-contact-list">
					<li>
						<span class="tm-contact-list__icon"><?php tm365_the_icon( 'phone', array( 'gradient' => true, 'stroke' => 1.6 ) ); ?></span>
						<span>
							<small><?php esc_html_e( 'Call us', 'taylormade365' ); ?></small>
							<a class="tm-contact-list__phone" href="<?php echo esc_attr( tm365_tel( $tm365_info['phone'] ) ); ?>"><?php echo esc_html( $tm365_info['phone'] ); ?></a>
						</span>
					</li>
					<?php if ( $tm365_info['mobile'] ) : ?>
						<li>
							<span class="tm-contact-list__icon"><?php tm365_the_icon( 'phone', array( 'gradient' => true, 'stroke' => 1.6 ) ); ?></span>
							<span>
								<small><?php esc_html_e( 'Mobile', 'taylormade365' ); ?></small>
								<a href="<?php echo esc_attr( tm365_tel( $tm365_info['mobile'] ) ); ?>"><?php echo esc_html( $tm365_info['mobile'] ); ?></a>
							</span>
						</li>
					<?php endif; ?>
					<li>
						<span class="tm-contact-list__icon"><?php tm365_the_icon( 'mail', array( 'gradient' => true, 'stroke' => 1.6 ) ); ?></span>
						<span>
							<small><?php esc_html_e( 'Email us', 'taylormade365' ); ?></small>
							<a href="mailto:<?php echo esc_attr( $tm365_info['email'] ); ?>"><?php echo esc_html( $tm365_info['email'] ); ?></a>
						</span>
					</li>
					<li>
						<span class="tm-contact-list__icon"><?php tm365_the_icon( 'map-pin', array( 'gradient' => true, 'stroke' => 1.6 ) ); ?></span>
						<span>
							<?php if ( $tm365_info['address'] ) : ?>
								<small><?php esc_html_e( 'Find us', 'taylormade365' ); ?></small>
								<?php echo implode( '<br>', array_map( 'esc_html', $tm365_info['address'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each line escaped. ?>
							<?php else : ?>
								<small><?php esc_html_e( 'Based in', 'taylormade365' ); ?></small>
								<?php echo esc_html( $tm365_info['location'] ); ?>
							<?php endif; ?>
						</span>
					</li>
				</ul>
			</div>

			<?php if ( $tm365_contact['hours'] ) : ?>
			<div class="tm-contact-card">
				<h2 class="tm-contact-card__title">
					<?php tm365_the_icon( 'clock', array( 'gradient' => true, 'stroke' => 1.6 ) ); ?>
					<?php esc_html_e( 'Opening hours', 'taylormade365' ); ?>
				</h2>
				<dl class="tm-hours">
					<?php foreach ( $tm365_contact['hours'] as $tm365_row ) : ?>
						<div class="tm-hours__row">
							<dt><?php echo esc_html( $tm365_row['days'] ); ?></dt>
							<dd><?php echo esc_html( $tm365_row['time'] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
				<?php if ( $tm365_contact['hours_note'] ) : ?>
					<p class="tm-contact-card__text tm-hours__note"><?php echo nl2br( esc_html( $tm365_contact['hours_note'] ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<div class="tm-contact-card">
				<h2 class="tm-contact-card__title">
					<?php tm365_the_icon( 'map-pin', array( 'gradient' => true, 'stroke' => 1.6 ) ); ?>
					<?php echo esc_html( $tm365_contact['area']['title'] ); ?>
				</h2>
				<p class="tm-contact-card__text"><?php echo esc_html( $tm365_contact['area']['text'] ); ?></p>
				<?php if ( $tm365_contact['area']['towns'] ) : ?>
					<ul class="tm-towns">
						<?php foreach ( $tm365_contact['area']['towns'] as $tm365_town ) : ?>
							<li><?php echo esc_html( $tm365_town ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</aside>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/values', null, array( 'items' => $tm365_home['values'] ) );

get_footer();
