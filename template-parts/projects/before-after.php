<?php
/**
 * Drag-to-compare before and after photos.
 *
 * @package TaylorMade365
 *
 * @var array $args { before: int, after: int } Attachment IDs.
 */

$tm365_after_src = wp_get_attachment_image_src( $args['after'], 'large' );
$tm365_ratio     = ( $tm365_after_src && $tm365_after_src[2] ) ? $tm365_after_src[1] / $tm365_after_src[2] : 1.5;
?>
<figure class="tm-ba" data-tm-ba style="--tm-ba-pos: 50%; --tm-ba-ratio: <?php echo esc_attr( round( $tm365_ratio, 4 ) ); ?>;">
	<div class="tm-ba__frame">
		<?php echo wp_get_attachment_image( $args['after'], 'large', false, array( 'class' => 'tm-ba__img tm-ba__img--after', 'loading' => 'lazy' ) ); ?>
		<div class="tm-ba__before">
			<?php echo wp_get_attachment_image( $args['before'], 'large', false, array( 'class' => 'tm-ba__img', 'loading' => 'lazy' ) ); ?>
		</div>
		<span class="tm-ba__label tm-ba__label--before" aria-hidden="true"><?php esc_html_e( 'Before', 'taylormade365' ); ?></span>
		<span class="tm-ba__label tm-ba__label--after" aria-hidden="true"><?php esc_html_e( 'After', 'taylormade365' ); ?></span>
		<span class="tm-ba__handle" aria-hidden="true">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="m9 6-6 6 6 6M15 6l6 6-6 6"/></svg>
		</span>
		<input class="tm-ba__range" type="range" min="0" max="100" value="50" step="1" aria-label="<?php esc_attr_e( 'Drag to compare before and after', 'taylormade365' ); ?>">
	</div>
	<figcaption class="tm-ba__caption"><?php esc_html_e( 'Drag the slider to compare before and after.', 'taylormade365' ); ?></figcaption>
</figure>
