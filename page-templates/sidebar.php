<?php
/**
 * Template Name: With Sidebar
 *
 * Page hero, then the content with the "Get a free quote" box alongside.
 *
 * @package TaylorMade365
 */

get_header();

get_template_part( 'template-parts/page/layout', null, array( 'layout' => 'sidebar' ) );

get_footer();
