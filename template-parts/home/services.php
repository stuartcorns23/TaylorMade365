<?php
/**
 * Homepage services grid.
 *
 * @package TaylorMade365
 *
 * @var array $args See tm365_home_content()['services'].
 */

?>
<section id="services" class="tm-section tm-services">
	<div class="tm-container">
		<header class="tm-section__head">
			<?php get_template_part( 'template-parts/eyebrow', null, array( 'text' => $args['eyebrow'] ) ); ?>
			<h2 class="tm-section__title"><?php echo esc_html( $args['title'] ); ?></h2>
			<p class="tm-section__text"><?php echo esc_html( $args['text'] ); ?></p>
		</header>

		<ul class="tm-services__grid">
			<?php foreach ( $args['items'] as $tm365_service ) : ?>
				<li class="tm-service">
					<span class="tm-service__icon"><?php tm365_the_icon( $tm365_service['icon'], array( 'gradient' => true, 'stroke' => 1.6 ) ); ?></span>
					<h3 class="tm-service__title"><?php echo esc_html( $tm365_service['title'] ); ?></h3>
					<p class="tm-service__text"><?php echo esc_html( $tm365_service['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
