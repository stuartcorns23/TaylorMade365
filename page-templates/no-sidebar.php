<?php
/**
 * Template Name: No Sidebar
 *
 * Page header, then the content in a single readable column with no sidebar.
 *
 * @package TaylorMade365
 */

get_header();

get_template_part( 'template-parts/page/layout', null, array( 'layout' => 'narrow' ) );

get_footer();
