<?php
/**
 * Single project page.
 *
 * @package TaylorMade365
 */

get_header();

$tm365_home = tm365_home_content();

while ( have_posts() ) :
	the_post();

	$tm365_archive_url = tm365_projects_url();
	$tm365_services    = tm365_project_services();
	$tm365_location    = tm365_project_location();
	$tm365_date        = tm365_project_date();
	$tm365_pair        = tm365_project_before_after();
	$tm365_gallery     = tm365_project_gallery();
	$tm365_hero_image  = tm365_project_image_id();
	$tm365_related     = tm365_get_related_projects( null, 3 );

	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => __( 'Our Work', 'taylormade365' ),
			'title'   => get_the_title(),
			'text'    => has_excerpt() ? get_the_excerpt() : '',
			'image'   => $tm365_hero_image ? wp_get_attachment_image_url( $tm365_hero_image, 'full' ) : '',
			'crumbs'  => array(
				array( 'label' => __( 'Home', 'taylormade365' ), 'url' => home_url( '/' ) ),
				array( 'label' => __( 'Our Work', 'taylormade365' ), 'url' => $tm365_archive_url ),
				array( 'label' => get_the_title(), 'url' => '' ),
			),
		)
	);
	?>
	<section class="tm-section tm-project-single">
		<div class="tm-container tm-service-single__grid">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tm-project-single__main' ); ?>>
				<?php
				if ( $tm365_pair ) {
					get_template_part( 'template-parts/projects/before-after', null, $tm365_pair );
				}
				?>

				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<div class="tm-prose">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>

				<?php if ( $tm365_gallery ) : ?>
					<div class="tm-project-gallery">
						<h2 class="tm-project-gallery__title"><?php esc_html_e( 'Project photos', 'taylormade365' ); ?></h2>
						<ul class="tm-gallery" data-tm-gallery>
							<?php foreach ( $tm365_gallery as $tm365_n => $tm365_photo ) : ?>
								<?php
								$tm365_caption = wp_get_attachment_caption( $tm365_photo );
								$tm365_alt     = get_post_meta( $tm365_photo, '_wp_attachment_image_alt', true );
								$tm365_label   = $tm365_caption ? $tm365_caption : ( $tm365_alt ? $tm365_alt : sprintf(
									/* translators: 1: photo number, 2: project title. */
									__( 'Photo %1$d of %2$s', 'taylormade365' ),
									$tm365_n + 1,
									get_the_title()
								) );
								?>
								<li class="tm-gallery__item">
									<a class="tm-gallery__link" href="<?php echo esc_url( wp_get_attachment_image_url( $tm365_photo, 'full' ) ); ?>" data-tm-lightbox data-src="<?php echo esc_url( wp_get_attachment_image_url( $tm365_photo, '1536x1536' ) ); ?>" data-caption="<?php echo esc_attr( $tm365_caption ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: photo description. */ __( 'View larger: %s', 'taylormade365' ), $tm365_label ) ); ?>">
										<?php echo wp_get_attachment_image( $tm365_photo, 'medium_large', false, array( 'loading' => 'lazy', 'alt' => $tm365_alt ? $tm365_alt : $tm365_label ) ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</article>

			<aside class="tm-service-single__aside">
				<?php if ( $tm365_services || $tm365_location || $tm365_date ) : ?>
					<div class="tm-project-facts">
						<h2 class="tm-project-facts__title"><?php esc_html_e( 'Project details', 'taylormade365' ); ?></h2>
						<dl>
							<?php if ( $tm365_location ) : ?>
								<div>
									<dt><?php tm365_the_icon( 'map-pin' ); ?><?php esc_html_e( 'Location', 'taylormade365' ); ?></dt>
									<dd><?php echo esc_html( $tm365_location ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( $tm365_date ) : ?>
								<div>
									<dt><?php tm365_the_icon( 'clock' ); ?><?php esc_html_e( 'Completed', 'taylormade365' ); ?></dt>
									<dd><?php echo esc_html( $tm365_date ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( $tm365_services ) : ?>
								<div>
									<dt><?php tm365_the_icon( 'wrench' ); ?><?php echo esc_html( _n( 'Service', 'Services', count( $tm365_services ), 'taylormade365' ) ); ?></dt>
									<dd class="tm-project-facts__tags">
										<?php foreach ( $tm365_services as $tm365_service ) : ?>
											<a class="tm-tag tm-tag--link" href="<?php echo esc_url( get_permalink( $tm365_service ) ); ?>"><?php echo esc_html( get_the_title( $tm365_service ) ); ?></a>
										<?php endforeach; ?>
									</dd>
								</div>
							<?php endif; ?>
						</dl>
					</div>
				<?php endif; ?>

				<?php
				get_template_part(
					'template-parts/quote-box',
					null,
					array(
						'title' => __( 'Want something similar?', 'taylormade365' ),
						'text'  => __( 'Tell us about your project and we will get back to you with a free, no-obligation quote.', 'taylormade365' ),
					)
				);
				?>
			</aside>
		</div>
	</section>

	<?php if ( $tm365_related ) : ?>
		<section class="tm-section tm-related-projects">
			<div class="tm-container">
				<div class="tm-related-projects__head">
					<h2 class="tm-related-projects__title"><?php esc_html_e( 'More of our work', 'taylormade365' ); ?></h2>
					<a class="tm-link-arrow" href="<?php echo esc_url( $tm365_archive_url ); ?>">
						<?php esc_html_e( 'View all projects', 'taylormade365' ); ?>
						<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
					</a>
				</div>
				<ul class="tm-project-cards">
					<?php
					foreach ( $tm365_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						get_template_part( 'template-parts/projects/card', null, array( 'heading' => 'h3' ) );
					endforeach;
					wp_reset_postdata();
					?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_template_part( 'template-parts/home/cta', null, $tm365_home['cta'] );

get_footer();
