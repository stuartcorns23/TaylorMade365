<?php
/**
 * Template Name: With Sidebar
 *
 * Same as the default page template (content with the quote box and services
 * list alongside). Kept so pages already set to it keep working.
 *
 * @package TaylorMade365
 */

get_header();

get_template_part( 'template-parts/page/layout', null, array( 'layout' => 'sidebar' ) );

get_footer();
