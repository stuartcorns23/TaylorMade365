<?php
/**
 * Banner at the top of inner pages: eyebrow, title and intro text on a dark
 * background, with an optional rainbow icon and background image.
 *
 * @package TaylorMade365
 *
 * @var array $args {
 *     @type string $eyebrow Optional. Small label above the title.
 *     @type string $title   Page title.
 *     @type string $text    Optional. Intro text.
 *     @type string $icon    Optional. Icon name from tm365_icon_paths().
 *     @type string $image   Optional. Background image URL.
 *     @type array  $crumbs  Optional. Breadcrumb trail: arrays of label and url (url empty for the current page).
 *     @type array  $meta    Optional. Facts shown under the title (blog posts): arrays of icon, label and
 *                           optional url and datetime.
 * }
 */

$tm365_args = wp_parse_args(
	$args,
	array(
		'eyebrow' => '',
		'title'   => '',
		'text'    => '',
		'icon'    => '',
		'image'   => '',
		'crumbs'  => array(),
		'meta'    => array(),
	)
);
?>
<section class="tm-page-hero<?php echo $tm365_args['image'] ? ' tm-page-hero--image' : ''; ?>">
	<?php if ( $tm365_args['image'] ) : ?>
		<div class="tm-page-hero__media" style="background-image: url('<?php echo esc_url( $tm365_args['image'] ); ?>');" aria-hidden="true"></div>
	<?php endif; ?>
	<div class="tm-container tm-page-hero__inner">
		<?php if ( $tm365_args['crumbs'] ) : ?>
			<nav class="tm-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'taylormade365' ); ?>">
				<ol>
					<?php foreach ( $tm365_args['crumbs'] as $tm365_crumb ) : ?>
						<li>
							<?php if ( ! empty( $tm365_crumb['url'] ) ) : ?>
								<a href="<?php echo esc_url( $tm365_crumb['url'] ); ?>"><?php echo esc_html( $tm365_crumb['label'] ); ?></a>
							<?php else : ?>
								<span aria-current="page"><?php echo esc_html( $tm365_crumb['label'] ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</nav>
		<?php endif; ?>

		<?php if ( $tm365_args['icon'] ) : ?>
			<span class="tm-page-hero__icon"><?php tm365_the_icon( $tm365_args['icon'], array( 'gradient' => true, 'stroke' => 1.5 ) ); ?></span>
		<?php endif; ?>

		<?php
		if ( $tm365_args['eyebrow'] ) {
			get_template_part( 'template-parts/eyebrow', null, array( 'text' => $tm365_args['eyebrow'] ) );
		}
		?>

		<h1 class="tm-page-hero__title"><?php echo esc_html( $tm365_args['title'] ); ?></h1>

		<?php if ( $tm365_args['text'] ) : ?>
			<p class="tm-page-hero__text"><?php echo esc_html( $tm365_args['text'] ); ?></p>
		<?php endif; ?>

		<?php if ( $tm365_args['meta'] ) : ?>
			<ul class="tm-page-hero__meta">
				<?php foreach ( $tm365_args['meta'] as $tm365_fact ) : ?>
					<li>
						<?php
						if ( ! empty( $tm365_fact['icon'] ) ) {
							tm365_the_icon( $tm365_fact['icon'], array( 'gradient' => true, 'stroke' => 2 ) );
						}
						?>
						<?php if ( ! empty( $tm365_fact['url'] ) ) : ?>
							<a href="<?php echo esc_url( $tm365_fact['url'] ); ?>"><?php echo esc_html( $tm365_fact['label'] ); ?></a>
						<?php elseif ( ! empty( $tm365_fact['datetime'] ) ) : ?>
							<time datetime="<?php echo esc_attr( $tm365_fact['datetime'] ); ?>"><?php echo esc_html( $tm365_fact['label'] ); ?></time>
						<?php else : ?>
							<span><?php echo esc_html( $tm365_fact['label'] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
