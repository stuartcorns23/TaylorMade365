<?php
/**
 * Shared layout for ordinary pages: page hero, the page content and the
 * call-to-action banner. Used by page.php and the templates in
 * page-templates/.
 *
 * The hero shows the page title, the page excerpt (if one is written) as the
 * intro text, and the featured image (if one is set) as the background.
 *
 * @package TaylorMade365
 *
 * @var array $args {
 *     @type string $layout 'default' (readable column), 'wide' (full container
 *                          width) or 'sidebar' (content with quote box).
 * }
 */

$tm365_layout = isset( $args['layout'] ) && in_array( $args['layout'], array( 'default', 'wide', 'sidebar' ), true ) ? $args['layout'] : 'default';
$tm365_home   = tm365_home_content();

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'title'  => get_the_title(),
			'text'   => has_excerpt() ? get_the_excerpt() : '',
			'image'  => has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'full' ) : '',
			'crumbs' => tm365_page_crumbs(),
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
					<?php get_template_part( 'template-parts/quote-box' ); ?>
				</aside>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/home/cta', null, $tm365_home['cta'] );
