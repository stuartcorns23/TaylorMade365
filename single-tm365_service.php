<?php
/**
 * Single service page.
 *
 * @package TaylorMade365
 */

get_header();

$tm365_home = tm365_home_content();

while ( have_posts() ) :
	the_post();

	$tm365_archive_url = get_post_type_archive_link( 'tm365_service' );
	$tm365_others      = tm365_get_services( array( 'post__not_in' => array( get_the_ID() ) ) );
	$tm365_projects    = tm365_get_projects_for_service( get_the_ID(), array( 'posts_per_page' => 3 ) );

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
				<?php get_template_part( 'template-parts/quote-box' ); ?>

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

	<?php if ( $tm365_projects ) : ?>
		<section class="tm-section tm-related-projects">
			<div class="tm-container">
				<div class="tm-related-projects__head">
					<h2 class="tm-related-projects__title">
						<?php
						/* translators: %s: service name. */
						echo esc_html( sprintf( __( 'Recent %s projects', 'taylormade365' ), get_the_title() ) );
						?>
					</h2>
					<a class="tm-link-arrow" href="<?php echo esc_url( tm365_projects_url( get_the_ID() ) ); ?>">
						<?php esc_html_e( 'See more of our work', 'taylormade365' ); ?>
						<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
					</a>
				</div>
				<ul class="tm-project-cards">
					<?php
					foreach ( $tm365_projects as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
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
