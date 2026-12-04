<?php
/**
 * Shared layout for ordinary pages: page hero, the page content and the
 * call-to-action banner. Used by page.php and the templates in
 * page-templates/.
 *
 * The hero matches the services pages: breadcrumbs, rainbow house icon, an
 * eyebrow (the parent page's title, or the site name), the page title, the
 * page excerpt (if one is written) as intro text, and the featured image as
 * the background, falling back to the homepage hero image.
 *
 * @package TaylorMade365
 *
 * @var array $args {
 *     @type string $layout 'sidebar' (content with the quote box and services
 *                          list, the default), 'narrow' (readable column, no
 *                          sidebar) or 'wide' (full container width).
 * }
 */

$tm365_layout = isset( $args['layout'] ) && in_array( $args['layout'], array( 'sidebar', 'narrow', 'wide' ), true ) ? $args['layout'] : 'sidebar';
$tm365_home   = tm365_home_content();

while ( have_posts() ) :
	the_post();

	$tm365_parent = wp_get_post_parent_id( get_the_ID() );

	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => $tm365_parent ? get_the_title( $tm365_parent ) : get_bloginfo( 'name' ),
			'title'   => get_the_title(),
			'text'    => has_excerpt() ? get_the_excerpt() : '',
			'icon'    => 'house',
			'image'   => has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'full' ) : tm365_mod_image( 'hero_image' )['src'],
			'crumbs'  => tm365_page_crumbs(),
		)
	);
	?>
	<section class="tm-section tm-page-body tm-page-body--<?php echo esc_attr( $tm365_layout ); ?>">
		<div class="tm-container tm-page-body__grid">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tm-page-body__content tm-prose' ); ?>>
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<nav class="tm-page-links" aria-label="' . esc_attr__( 'Page sections', 'taylormade365' ) . '"><span class="tm-page-links__label">' . esc_html__( 'Pages:', 'taylormade365' ) . '</span>',
						'after'  => '</nav>',
					)
				);
				?>
			</article>

			<?php if ( 'sidebar' === $tm365_layout ) : ?>
				<aside class="tm-page-body__aside">
					<?php
					get_template_part( 'template-parts/quote-box' );
					get_template_part(
						'template-parts/services/list',
						null,
						array(
							'title'    => __( 'Our services', 'taylormade365' ),
							'services' => tm365_get_services(),
						)
					);
					?>
				</aside>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/home/cta', null, $tm365_home['cta'] );
