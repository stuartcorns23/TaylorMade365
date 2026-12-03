<?php
/**
 * Project card used on the Our Work page, project pages and service pages.
 * Uses the current post.
 *
 * @package TaylorMade365
 *
 * @var array $args { heading: 'h2'|'h3' } Optional.
 */

$tm365_heading  = ( isset( $args['heading'] ) && 'h3' === $args['heading'] ) ? 'h3' : 'h2';
$tm365_image    = tm365_project_image_id();
$tm365_services = tm365_project_services();
$tm365_location = tm365_project_location();
$tm365_has_ba   = (bool) tm365_project_before_after();
?>
<li class="tm-project-card">
	<a class="tm-project-card__link" href="<?php the_permalink(); ?>">
		<span class="tm-project-card__media">
			<?php
			if ( $tm365_image ) {
				echo wp_get_attachment_image( $tm365_image, 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy' ) );
			} else {
				echo '<span class="tm-project-card__placeholder">';
				tm365_the_icon( 'house', array( 'gradient' => true, 'stroke' => 1.4 ) );
				echo '</span>';
			}
			?>
			<?php if ( $tm365_has_ba ) : ?>
				<span class="tm-project-card__badge"><?php esc_html_e( 'Before & after', 'taylormade365' ); ?></span>
			<?php endif; ?>
		</span>
		<span class="tm-project-card__body">
			<?php if ( $tm365_services ) : ?>
				<span class="tm-project-card__tags">
					<?php foreach ( $tm365_services as $tm365_service ) : ?>
						<span class="tm-tag"><?php echo esc_html( get_the_title( $tm365_service ) ); ?></span>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>
			<<?php echo esc_html( $tm365_heading ); ?> class="tm-project-card__title"><?php the_title(); ?></<?php echo esc_html( $tm365_heading ); ?>>
			<?php if ( $tm365_location ) : ?>
				<span class="tm-project-card__meta"><?php tm365_the_icon( 'map-pin' ); ?><?php echo esc_html( $tm365_location ); ?></span>
			<?php endif; ?>
			<span class="tm-project-card__more">
				<?php esc_html_e( 'View project', 'taylormade365' ); ?>
				<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
			</span>
		</span>
	</a>
</li>
