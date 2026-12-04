<?php
/**
 * Blog post card for the posts page, archives, search results and related
 * posts. Uses the current post and the project card styles, so any post
 * type (pages, services, projects in search results) can use it too.
 *
 * @package TaylorMade365
 *
 * @var array $args { heading: 'h2'|'h3' } Optional.
 */

$tm365_heading  = ( isset( $args['heading'] ) && 'h3' === $args['heading'] ) ? 'h3' : 'h2';
$tm365_image    = tm365_card_image_id();
$tm365_is_post  = 'post' === get_post_type();
$tm365_category = tm365_primary_category();
$tm365_type     = tm365_post_type_label();
$tm365_excerpt  = wp_trim_words( get_the_excerpt(), 24, '…' );
?>
<li class="tm-project-card tm-post-card">
	<a class="tm-project-card__link" href="<?php the_permalink(); ?>">
		<span class="tm-project-card__media">
			<?php
			if ( $tm365_image ) {
				echo wp_get_attachment_image( $tm365_image, 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy' ) );
			} else {
				echo '<span class="tm-project-card__placeholder">';
				tm365_the_icon( 'house', array( 'gradient' => true, 'stroke' => 1.4 ) );
				echo '</span>';
			}
			?>
			<?php if ( $tm365_category || $tm365_type ) : ?>
				<span class="tm-project-card__badge"><?php echo esc_html( $tm365_category ? $tm365_category->name : $tm365_type ); ?></span>
			<?php endif; ?>
		</span>
		<span class="tm-project-card__body">
			<?php if ( $tm365_is_post ) : ?>
				<span class="tm-post-card__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span aria-hidden="true">·</span>
					<span><?php echo esc_html( tm365_reading_time_label() ); ?></span>
				</span>
			<?php endif; ?>
			<<?php echo esc_html( $tm365_heading ); ?> class="tm-project-card__title"><?php the_title(); ?></<?php echo esc_html( $tm365_heading ); ?>>
			<?php if ( $tm365_excerpt ) : ?>
				<span class="tm-post-card__excerpt"><?php echo esc_html( $tm365_excerpt ); ?></span>
			<?php endif; ?>
			<span class="tm-project-card__more">
				<?php $tm365_is_post ? esc_html_e( 'Read more', 'taylormade365' ) : esc_html_e( 'View page', 'taylormade365' ); ?>
				<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
			</span>
		</span>
	</a>
</li>
