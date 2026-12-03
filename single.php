<?php
/**
 * Single blog post: page hero with the post's date, category and reading
 * time, the content in the same readable column and block styles as
 * ordinary pages, tags and share links, previous / next posts, related
 * posts and the call-to-action banner.
 *
 * Other post types without their own template fall back to the plain page
 * layout.
 *
 * @package TaylorMade365
 */

get_header();

if ( 'post' !== get_post_type() ) {
	get_template_part( 'template-parts/page/layout', null, array( 'layout' => 'default' ) );
	get_footer();
	return;
}

$tm365_home = tm365_home_content();
$tm365_blog = tm365_blog_url();

while ( have_posts() ) :
	the_post();

	$tm365_category = tm365_primary_category();
	$tm365_tags     = get_the_tags();
	$tm365_prev     = get_previous_post();
	$tm365_next     = get_next_post();
	$tm365_related  = tm365_get_related_posts( null, 3 );

	$tm365_crumbs = array(
		array( 'label' => __( 'Home', 'taylormade365' ), 'url' => home_url( '/' ) ),
		array( 'label' => tm365_blog_title(), 'url' => $tm365_blog ),
	);
	if ( $tm365_category ) {
		$tm365_crumbs[] = array( 'label' => $tm365_category->name, 'url' => get_category_link( $tm365_category ) );
	}
	$tm365_crumbs[] = array( 'label' => get_the_title(), 'url' => '' );

	$tm365_meta = array(
		array(
			'icon'     => 'calendar',
			'label'    => get_the_date(),
			'datetime' => get_the_date( 'c' ),
		),
	);
	if ( $tm365_category ) {
		$tm365_meta[] = array(
			'icon'  => 'folder',
			'label' => $tm365_category->name,
			'url'   => get_category_link( $tm365_category ),
		);
	}
	$tm365_meta[] = array(
		'icon'  => 'clock',
		'label' => tm365_reading_time_label(),
	);

	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => tm365_blog_title(),
			'title'   => get_the_title(),
			'text'    => has_excerpt() ? get_the_excerpt() : '',
			'image'   => has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'full' ) : '',
			'crumbs'  => $tm365_crumbs,
			'meta'    => $tm365_meta,
		)
	);
	?>
	<section class="tm-section tm-page-body tm-page-body--default tm-post-body">
		<div class="tm-container tm-page-body__grid">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tm-page-body__content' ); ?>>
				<div class="tm-prose">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="tm-page-links" aria-label="' . esc_attr__( 'Post sections', 'taylormade365' ) . '"><span class="tm-page-links__label">' . esc_html__( 'Pages:', 'taylormade365' ) . '</span>',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<footer class="tm-post-footer">
					<?php if ( $tm365_tags ) : ?>
						<div class="tm-post-footer__tags">
							<span class="tm-post-footer__label"><?php esc_html_e( 'Tagged', 'taylormade365' ); ?></span>
							<?php foreach ( $tm365_tags as $tm365_tag ) : ?>
								<a class="tm-tag tm-tag--link" href="<?php echo esc_url( get_tag_link( $tm365_tag ) ); ?>" rel="tag"><?php echo esc_html( $tm365_tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="tm-share">
						<span class="tm-post-footer__label" id="tm-share-label"><?php esc_html_e( 'Share this post', 'taylormade365' ); ?></span>
						<ul class="tm-share__list" aria-labelledby="tm-share-label">
							<?php foreach ( tm365_share_links() as $tm365_share ) : ?>
								<li>
									<a class="tm-share__btn tm-share__btn--<?php echo esc_attr( $tm365_share['network'] ); ?>" href="<?php echo esc_url( $tm365_share['url'] ); ?>"<?php echo 'email' === $tm365_share['network'] ? '' : ' target="_blank" rel="noopener noreferrer"'; ?>>
										<?php tm365_the_icon( $tm365_share['icon'] ); ?>
										<span class="screen-reader-text"><?php echo esc_html( $tm365_share['label'] ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
							<li>
								<button type="button" class="tm-share__btn tm-share__btn--copy" data-tm-copy="<?php echo esc_url( get_permalink() ); ?>" data-copied="<?php esc_attr_e( 'Link copied', 'taylormade365' ); ?>">
									<?php tm365_the_icon( 'link' ); ?>
									<span class="screen-reader-text"><?php esc_html_e( 'Copy link', 'taylormade365' ); ?></span>
								</button>
								<span class="tm-share__status" role="status" aria-live="polite"></span>
							</li>
						</ul>
					</div>
				</footer>

				<?php if ( $tm365_prev || $tm365_next ) : ?>
					<nav class="tm-post-nav" aria-label="<?php esc_attr_e( 'More posts', 'taylormade365' ); ?>">
						<?php if ( $tm365_prev ) : ?>
							<a class="tm-post-nav__link tm-post-nav__link--prev" href="<?php echo esc_url( get_permalink( $tm365_prev ) ); ?>" rel="prev">
								<span class="tm-post-nav__dir"><?php tm365_the_icon( 'arrow-left', array( 'stroke' => 2 ) ); ?><?php esc_html_e( 'Previous post', 'taylormade365' ); ?></span>
								<span class="tm-post-nav__title"><?php echo esc_html( get_the_title( $tm365_prev ) ); ?></span>
							</a>
						<?php endif; ?>
						<?php if ( $tm365_next ) : ?>
							<a class="tm-post-nav__link tm-post-nav__link--next" href="<?php echo esc_url( get_permalink( $tm365_next ) ); ?>" rel="next">
								<span class="tm-post-nav__dir"><?php esc_html_e( 'Next post', 'taylormade365' ); ?><?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?></span>
								<span class="tm-post-nav__title"><?php echo esc_html( get_the_title( $tm365_next ) ); ?></span>
							</a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			</article>
		</div>
	</section>

	<?php if ( $tm365_related ) : ?>
		<section class="tm-section tm-related-projects">
			<div class="tm-container">
				<div class="tm-related-projects__head">
					<h2 class="tm-related-projects__title"><?php esc_html_e( 'You might also like', 'taylormade365' ); ?></h2>
					<a class="tm-link-arrow" href="<?php echo esc_url( $tm365_blog ); ?>">
						<?php esc_html_e( 'View all posts', 'taylormade365' ); ?>
						<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
					</a>
				</div>
				<ul class="tm-project-cards">
					<?php
					foreach ( $tm365_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						get_template_part( 'template-parts/posts/card', null, array( 'heading' => 'h3' ) );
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
