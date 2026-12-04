<?php
/**
 * Homepage "Latest news" section: the newest blog posts as cards, with a
 * link to the Posts page. Hidden when the heading is empty or there are no
 * published posts yet.
 *
 * @package TaylorMade365
 *
 * @var array $args See tm365_home_content()['news'].
 */

$tm365_args = wp_parse_args(
	$args,
	array(
		'eyebrow' => '',
		'title'   => '',
		'text'    => '',
		'button'  => '',
		'count'   => 3,
	)
);

if ( '' === trim( $tm365_args['title'] ) ) {
	return;
}

$tm365_news = get_posts(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => max( 1, (int) $tm365_args['count'] ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $tm365_news ) {
	return;
}
?>
<section id="news" class="tm-section tm-home-news">
	<div class="tm-container">
		<header class="tm-section__head">
			<?php
			if ( $tm365_args['eyebrow'] ) {
				get_template_part( 'template-parts/eyebrow', null, array( 'text' => $tm365_args['eyebrow'] ) );
			}
			?>
			<h2 class="tm-section__title"><?php echo esc_html( $tm365_args['title'] ); ?></h2>
			<?php if ( $tm365_args['text'] ) : ?>
				<p class="tm-section__text"><?php echo esc_html( $tm365_args['text'] ); ?></p>
			<?php endif; ?>
		</header>

		<ul class="tm-project-cards">
			<?php
			foreach ( $tm365_news as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				setup_postdata( $post );
				get_template_part( 'template-parts/posts/card', null, array( 'heading' => 'h3' ) );
			endforeach;
			wp_reset_postdata();
			?>
		</ul>

		<?php if ( $tm365_args['button'] ) : ?>
			<p class="tm-home-news__more">
				<a class="tm-btn tm-btn--outline" href="<?php echo esc_url( tm365_blog_url() ); ?>">
					<?php echo esc_html( $tm365_args['button'] ); ?>
					<?php tm365_the_icon( 'arrow-right', array( 'stroke' => 2 ) ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</section>
