<?php
/**
 * Small uppercase label with rainbow rules either side.
 *
 * @package TaylorMade365
 *
 * @var array $args { text: string, align: 'center'|'left' }
 */

$tm365_align = isset( $args['align'] ) ? $args['align'] : 'center';
?>
<p class="tm-eyebrow tm-eyebrow--<?php echo esc_attr( $tm365_align ); ?>">
	<span class="tm-eyebrow__rule" aria-hidden="true"></span>
	<span class="tm-eyebrow__text"><?php echo esc_html( $args['text'] ); ?></span>
	<span class="tm-eyebrow__rule" aria-hidden="true"></span>
</p>
