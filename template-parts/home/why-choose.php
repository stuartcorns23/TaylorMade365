<?php
/**
 * Homepage "Why choose us" section.
 *
 * @package TaylorMade365
 *
 * @var array $args See tm365_home_content()['why'].
 */

$tm365_images = $args['images'];
?>
<section class="tm-why">
	<div class="tm-why__gallery">
		<?php foreach ( $tm365_images as $tm365_i => $tm365_image ) : ?>
			<figure class="tm-why__img tm-why__img--<?php echo (int) $tm365_i + 1; ?>">
				<img src="<?php echo esc_url( $tm365_image['src'] ); ?>" alt="<?php echo esc_attr( $tm365_image['alt'] ); ?>" loading="lazy">
			</figure>
		<?php endforeach; ?>
	</div>

	<div class="tm-why__content">
		<div class="tm-why__copy">
			<?php get_template_part( 'template-parts/eyebrow', null, array( 'text' => $args['eyebrow'], 'align' => 'left' ) ); ?>
			<h2 class="tm-why__title"><?php echo esc_html( $args['title'] ); ?></h2>
			<ul class="tm-checklist">
				<?php foreach ( $args['checklist'] as $tm365_n => $tm365_point ) : ?>
					<li style="--tm-rot: <?php echo (int) $tm365_n * 55; ?>deg;">
						<span class="tm-checklist__mark"><?php tm365_the_icon( 'check', array( 'stroke' => 2.5 ) ); ?></span>
						<?php echo esc_html( $tm365_point ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="tm-why__script">
			<p class="tm-script"><?php echo esc_html( $args['script'] ); ?></p>
			<?php get_template_part( 'template-parts/swash' ); ?>
		</div>
	</div>
</section>
