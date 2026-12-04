<?php
/**
 * Sidebar box listing services with their rainbow icons. Used on single
 * service pages ("Other services") and ordinary pages ("Our services").
 *
 * @package TaylorMade365
 *
 * @var array $args {
 *     @type string    $title    Box heading.
 *     @type WP_Post[] $services Services to list. Nothing is printed when empty.
 * }
 */

$tm365_services = isset( $args['services'] ) ? $args['services'] : array();
$tm365_title    = isset( $args['title'] ) ? $args['title'] : __( 'Our services', 'taylormade365' );

if ( ! $tm365_services ) {
	return;
}
?>
<nav class="tm-service-list" aria-label="<?php echo esc_attr( $tm365_title ); ?>">
	<h2 class="tm-service-list__title"><?php echo esc_html( $tm365_title ); ?></h2>
	<ul>
		<?php foreach ( $tm365_services as $tm365_service ) : ?>
			<li>
				<a href="<?php echo esc_url( get_permalink( $tm365_service ) ); ?>">
					<span class="tm-service-list__icon"><?php tm365_the_icon( tm365_service_icon( $tm365_service ), array( 'gradient' => true, 'stroke' => 1.6 ) ); ?></span>
					<span><?php echo esc_html( get_the_title( $tm365_service ) ); ?></span>
					<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2, 'class' => 'tm-service-list__arrow' ) ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
