<?php
/**
 * Shared layout for lists of posts: the posts page (home.php), category,
 * tag, author and date archives (archive.php) and search results
 * (search.php). Page hero, category filter or search box, a grid of post
 * cards, pagination and the call-to-action banner.
 *
 * @package TaylorMade365
 */

$tm365_home      = tm365_home_content();
$tm365_is_search = is_search();
$tm365_cats      = $tm365_is_search ? array() : tm365_blog_categories();
$tm365_current   = is_category() ? get_queried_object_id() : 0;

get_template_part( 'template-parts/page-hero', null, tm365_listing_hero() );
?>
<section class="tm-section tm-projects-archive tm-blog">
	<div class="tm-container">
		<?php if ( $tm365_is_search ) : ?>
			<div class="tm-blog__search">
				<?php get_search_form(); ?>
			</div>
		<?php elseif ( count( $tm365_cats ) > 1 || $tm365_current ) : ?>
			<nav class="tm-filter" aria-label="<?php esc_attr_e( 'Filter posts by category', 'taylormade365' ); ?>">
				<ul class="tm-filter__list">
					<li>
						<a class="tm-filter__item" href="<?php echo esc_url( tm365_blog_url() ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>>
							<?php esc_html_e( 'All posts', 'taylormade365' ); ?>
						</a>
					</li>
					<?php foreach ( $tm365_cats as $tm365_cat ) : ?>
						<li>
							<a class="tm-filter__item" href="<?php echo esc_url( get_category_link( $tm365_cat ) ); ?>"<?php echo $tm365_current === $tm365_cat->term_id ? ' aria-current="page"' : ''; ?>>
								<?php echo esc_html( $tm365_cat->name ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<?php if ( $tm365_is_search ) : ?>
				<p class="tm-blog__count">
					<?php
					$tm365_found = (int) $GLOBALS['wp_query']->found_posts;
					/* translators: %s: number of results. */
					echo esc_html( sprintf( _n( '%s result', '%s results', $tm365_found, 'taylormade365' ), number_format_i18n( $tm365_found ) ) );
					?>
				</p>
			<?php endif; ?>

			<ul class="tm-project-cards">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/posts/card' );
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
		<?php elseif ( $tm365_is_search ) : ?>
			<p class="tm-empty">
				<?php esc_html_e( 'Nothing matched your search. Try different words, or get in touch and we will be happy to help.', 'taylormade365' ); ?>
				<a href="<?php echo esc_url( tm365_contact_url() ); ?>"><?php esc_html_e( 'Contact us', 'taylormade365' ); ?></a>
			</p>
		<?php elseif ( ! is_home() ) : ?>
			<p class="tm-empty">
				<?php esc_html_e( 'No posts here yet.', 'taylormade365' ); ?>
				<a href="<?php echo esc_url( tm365_blog_url() ); ?>"><?php esc_html_e( 'See all posts', 'taylormade365' ); ?></a>
			</p>
		<?php else : ?>
			<p class="tm-empty"><?php esc_html_e( 'Our first posts are coming soon. In the meantime, give us a call for a free quote.', 'taylormade365' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/cta', null, $tm365_home['cta'] );
