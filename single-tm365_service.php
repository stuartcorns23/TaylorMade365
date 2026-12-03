<?php
/**
 * Single service page.
 *
 * @package TaylorMade365
 */

get_header();

$tm365_home = tm365_home_content();
$tm365_info = tm365_site_info();

while ( have_posts() ) :
	the_post();

	$tm365_archive_url = get_post_type_archive_link( 'tm365_service' );
	$tm365_others      = tm365_get_services( array( 'post__not_in' => array( get_the_ID() ) ) );

	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => __( 'Our Services', 'taylormade365' ),
			'title'   => get_the_title(),
			'text'    => has_excerpt() ? get_the_excerpt() : '',
			'icon'    => tm365_service_icon(),
			'image'   => has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'full' ) : '',
			'crumbs'  => array(
				array( 'label' => __( 'Home', 'taylormade365' ), 'url' => home_url( '/' ) ),
				array( 'label' => __( 'Services', 'taylormade365' ), 'url' => $tm365_archive_url ),
				array( 'label' => get_the_title(), 'url' => '' ),
			),
		)
	);
	?>
	<section class="tm-section tm-service-single">
		<div class="tm-container tm-service-single__grid">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tm-service-single__content tm-prose' ); ?>>
				<?php the_content(); ?>
			</article>

			<aside class="tm-service-single__aside">
				<div class="tm-quote-box">
					<h2 class="tm-quote-box__title"><?php esc_html_e( 'Get a free quote', 'taylormade365' ); ?></h2>
					<p class="tm-quote-box__text"><?php esc_html_e( 'Tell us about your project and we will get back to you with a free, no-obligation quote.', 'taylormade365' ); ?></p>
					<a class="tm-quote-box__phone" href="<?php echo esc_attr( tm365_tel( $tm365_info['phone'] ) ); ?>">
						<?php tm365_the_icon( 'phone' ); ?>
						<strong><?php echo esc_html( $tm365_info['phone'] ); ?></strong>
					</a>
					<a class="tm-quote-box__email" href="mailto:<?php echo esc_attr( $tm365_info['email'] ); ?>">
						<?php tm365_the_icon( 'mail' ); ?>
						<?php echo esc_html( $tm365_info['email'] ); ?>
					</a>
					<a class="tm-btn tm-btn--rainbow" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
						<?php esc_html_e( 'Contact Us', 'taylormade365' ); ?>
						<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
					</a>
				</div>

				<?php if ( $tm365_others ) : ?>
					<nav class="tm-service-list" aria-label="<?php esc_attr_e( 'Other services', 'taylormade365' ); ?>">
						<h2 class="tm-service-list__title"><?php esc_html_e( 'Other services', 'taylormade365' ); ?></h2>
						<ul>
							<?php foreach ( $tm365_others as $tm365_other ) : ?>
								<li>
									<a href="<?php echo esc_url( get_permalink( $tm365_other ) ); ?>">
										<span class="tm-service-list__icon"><?php tm365_the_icon( tm365_service_icon( $tm365_other ), array( 'gradient' => true, 'stroke' => 1.6 ) ); ?></span>
										<span><?php echo esc_html( get_the_title( $tm365_other ) ); ?></span>
										<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2, 'class' => 'tm-service-list__arrow' ) ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/home/cta', null, $tm365_home['cta'] );

get_footer();
