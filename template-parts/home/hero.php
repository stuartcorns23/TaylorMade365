<?php
/**
 * Homepage hero.
 *
 * @package TaylorMade365
 *
 * @var array $args See tm365_home_content()['hero'].
 */

?>
<section class="tm-hero">
	<div class="tm-hero__media">
		<img src="<?php echo esc_url( $args['image'] ); ?>" alt="<?php echo esc_attr( $args['image_alt'] ); ?>" width="1800" height="1176" fetchpriority="high">
	</div>
	<div class="tm-container tm-hero__inner">
		<div class="tm-hero__content">
			<p class="tm-hero__eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
			<h1 class="tm-hero__title"><?php echo esc_html( $args['title'] ); ?></h1>
			<p class="tm-hero__text"><?php echo esc_html( $args['text'] ); ?></p>
			<div class="tm-hero__actions">
				<?php foreach ( $args['buttons'] as $tm365_button ) : ?>
					<a class="tm-btn tm-btn--<?php echo esc_attr( $tm365_button['style'] ); ?>" href="<?php echo esc_url( $tm365_button['url'] ); ?>"><?php echo esc_html( $tm365_button['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
