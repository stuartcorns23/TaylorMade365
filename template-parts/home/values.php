<?php
/**
 * Homepage value tiles.
 *
 * @package TaylorMade365
 *
 * @var array $args { items: array } See tm365_home_content()['values'].
 */

?>
<section class="tm-values">
	<div class="tm-container">
		<ul class="tm-values__grid">
			<?php foreach ( $args['items'] as $tm365_value ) : ?>
				<li class="tm-value">
					<span class="tm-value__icon"><?php tm365_the_icon( $tm365_value['icon'], array( 'stroke' => 1.5 ) ); ?></span>
					<h3 class="tm-value__title"><?php echo esc_html( $tm365_value['title'] ); ?></h3>
					<p class="tm-value__text"><?php echo esc_html( $tm365_value['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
