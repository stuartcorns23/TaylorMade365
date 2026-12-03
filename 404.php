<?php
/**
 * Page not found: a search box and links to the main sections.
 *
 * @package TaylorMade365
 */

get_header();

$tm365_home = tm365_home_content();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => __( 'Error 404', 'taylormade365' ),
		'title'   => __( 'Page not found', 'taylormade365' ),
		'text'    => __( 'Sorry, the page you were looking for has moved or no longer exists. Try a search, or head to one of the pages below.', 'taylormade365' ),
		'icon'    => 'house',
	)
);
?>
<section class="tm-section tm-not-found">
	<div class="tm-container tm-not-found__inner">
		<?php get_search_form(); ?>

		<ul class="tm-not-found__links">
			<li><a class="tm-btn tm-btn--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'taylormade365' ); ?></a></li>
			<li><a class="tm-btn tm-btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'tm365_service' ) ); ?>"><?php esc_html_e( 'Our Services', 'taylormade365' ); ?></a></li>
			<li><a class="tm-btn tm-btn--outline" href="<?php echo esc_url( tm365_projects_url() ); ?>"><?php esc_html_e( 'Our Work', 'taylormade365' ); ?></a></li>
			<li><a class="tm-btn tm-btn--outline" href="<?php echo esc_url( tm365_blog_url() ); ?>"><?php echo esc_html( tm365_blog_title() ); ?></a></li>
			<li>
				<a class="tm-btn tm-btn--rainbow" href="<?php echo esc_url( tm365_contact_url() ); ?>">
					<?php esc_html_e( 'Contact Us', 'taylormade365' ); ?>
					<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
				</a>
			</li>
		</ul>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/cta', null, $tm365_home['cta'] );

get_footer();
