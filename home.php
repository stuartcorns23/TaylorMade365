<?php
/**
 * Blog posts page: the page chosen under Settings > Reading > Posts page.
 * Its title, excerpt and featured image fill the page hero.
 *
 * @package TaylorMade365
 */

get_header();

get_template_part( 'template-parts/posts/listing' );

get_footer();
