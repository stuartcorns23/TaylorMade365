<?php
/**
 * Fallback template.
 *
 * @package TaylorMade365
 */

get_header();
?>
<div class="tm-container tm-page">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tm-entry' ); ?>>
				<?php if ( is_singular() ) : ?>
					<h1 class="tm-entry__title"><?php the_title(); ?></h1>
				<?php else : ?>
					<h2 class="tm-entry__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php endif; ?>
				<div class="tm-entry__content">
					<?php is_singular() ? the_content() : the_excerpt(); ?>
				</div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'taylormade365' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
