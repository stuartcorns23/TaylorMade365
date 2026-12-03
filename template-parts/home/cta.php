<?php
/**
 * Homepage call-to-action banner.
 *
 * @package TaylorMade365
 *
 * @var array $args See tm365_home_content()['cta'].
 */

?>
<section class="tm-cta-wrap">
	<div class="tm-container">
		<div class="tm-cta">
			<div class="tm-cta__media" style="background-image: url('<?php echo esc_url( $args['image'] ); ?>');" aria-hidden="true"></div>
			<div class="tm-cta__body">
				<div class="tm-cta__copy">
					<h2 class="tm-cta__title"><?php echo esc_html( $args['title'] ); ?></h2>
					<p class="tm-cta__text"><?php echo esc_html( $args['text'] ); ?></p>
				</div>
				<a class="tm-btn tm-btn--rainbow" href="<?php echo esc_url( $args['button']['url'] ); ?>">
					<?php echo esc_html( $args['button']['label'] ); ?>
					<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
