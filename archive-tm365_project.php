<?php
/**
 * Our Work archive (/our-work/): a grid of project cards, filterable by
 * service with ?service=<service-slug>.
 *
 * @package TaylorMade365
 */

get_header();

$tm365_home     = tm365_home_content();
$tm365_services = tm365_services_with_projects();
$tm365_current  = tm365_current_project_service();
$tm365_all_url  = tm365_projects_url();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => __( 'Our Work', 'taylormade365' ),
		'title'   => $tm365_current
			/* translators: %s: service name. */
			? sprintf( __( '%s Projects', 'taylormade365' ), get_the_title( $tm365_current ) )
			: __( 'Recent Projects', 'taylormade365' ),
		'text'    => __( 'A look at some of the jobs we have completed for homeowners, landlords and businesses across Wolverhampton and the West Midlands.', 'taylormade365' ),
		'crumbs'  => array(
			array( 'label' => __( 'Home', 'taylormade365' ), 'url' => home_url( '/' ) ),
			array( 'label' => __( 'Our Work', 'taylormade365' ), 'url' => $tm365_current ? $tm365_all_url : '' ),
		),
	)
);
?>
<section class="tm-section tm-projects-archive">
	<div class="tm-container">
		<?php if ( count( $tm365_services ) > 1 || $tm365_current ) : ?>
			<nav class="tm-filter" aria-label="<?php esc_attr_e( 'Filter projects by service', 'taylormade365' ); ?>">
				<ul class="tm-filter__list">
					<li>
						<a class="tm-filter__item" href="<?php echo esc_url( $tm365_all_url ); ?>"<?php echo $tm365_current ? '' : ' aria-current="page"'; ?>>
							<?php esc_html_e( 'All projects', 'taylormade365' ); ?>
						</a>
					</li>
					<?php foreach ( $tm365_services as $tm365_service ) : ?>
						<?php $tm365_is_current = $tm365_current && $tm365_current->ID === $tm365_service->ID; ?>
						<li>
							<a class="tm-filter__item" href="<?php echo esc_url( tm365_projects_url( $tm365_service ) ); ?>"<?php echo $tm365_is_current ? ' aria-current="page"' : ''; ?>>
								<?php tm365_the_icon( tm365_service_icon( $tm365_service ), array( 'gradient' => true, 'stroke' => 1.8 ) ); ?>
								<?php echo esc_html( get_the_title( $tm365_service ) ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<ul class="tm-project-cards">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/projects/card' );
				endwhile;
				?>
			</ul>

			<?php
			the_posts_pagination(
				array(
					'class'     => 'tm-pagination',
					'mid_size'  => 1,
					'prev_text' => __( 'Previous', 'taylormade365' ),
					'next_text' => __( 'Next', 'taylormade365' ),
				)
			);
			?>
		<?php elseif ( $tm365_current ) : ?>
			<p class="tm-empty">
				<?php esc_html_e( 'No projects for this service yet.', 'taylormade365' ); ?>
				<a href="<?php echo esc_url( $tm365_all_url ); ?>"><?php esc_html_e( 'See all projects', 'taylormade365' ); ?></a>
			</p>
		<?php else : ?>
			<p class="tm-empty"><?php esc_html_e( 'Photos of our latest projects are coming soon. In the meantime, give us a call for a free quote.', 'taylormade365' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/values', null, array( 'items' => $tm365_home['values'] ) );
get_template_part( 'template-parts/home/cta', null, $tm365_home['cta'] );

get_footer();
