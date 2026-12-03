<?php
/**
 * Service card used on the services archive. Uses the current post.
 *
 * @package TaylorMade365
 */

?>
<li class="tm-service-card">
	<a class="tm-service-card__link" href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<span class="tm-service-card__media">
				<?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?>
			</span>
		<?php endif; ?>
		<span class="tm-service-card__body">
			<span class="tm-service-card__icon"><?php tm365_the_icon( tm365_service_icon(), array( 'gradient' => true, 'stroke' => 1.6 ) ); ?></span>
			<h2 class="tm-service-card__title"><?php the_title(); ?></h2>
			<p class="tm-service-card__text"><?php echo esc_html( tm365_service_summary() ); ?></p>
			<span class="tm-service-card__more">
				<?php esc_html_e( 'Find out more', 'taylormade365' ); ?>
				<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
			</span>
		</span>
	</a>
</li>
