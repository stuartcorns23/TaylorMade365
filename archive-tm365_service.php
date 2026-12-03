<?php
/**
 * Services archive (/services/).
 *
 * The intro copy reuses the homepage services heading so the two stay in step.
 *
 * @package TaylorMade365
 */

get_header();

$tm365_home  = tm365_home_content();
$tm365_intro = $tm365_home['services'];

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => $tm365_intro['eyebrow'],
		'title'   => $tm365_intro['title'],
		'text'    => $tm365_intro['text'],
		'crumbs'  => array(
			array( 'label' => __( 'Home', 'taylormade365' ), 'url' => home_url( '/' ) ),
			array( 'label' => __( 'Services', 'taylormade365' ), 'url' => '' ),
		),
	)
);
?>
<section class="tm-section tm-services-archive">
	<div class="tm-container">
		<?php if ( have_posts() ) : ?>
			<ul class="tm-service-cards">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/services/card' );
				endwhile;
				?>
			</ul>
		<?php else : ?>
			<p class="tm-empty"><?php esc_html_e( 'Our services will be listed here soon. In the meantime, give us a call for a free quote.', 'taylormade365' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/values', null, array( 'items' => $tm365_home['values'] ) );
get_template_part( 'template-parts/home/cta', null, $tm365_home['cta'] );

get_footer();
