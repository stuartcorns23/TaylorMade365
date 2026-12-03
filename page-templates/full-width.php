<?php
/**
 * Template Name: Full Width
 *
 * Page hero, then the content across the full width of the site container.
 * Good for pages built mostly from columns, galleries and cover blocks.
 *
 * @package TaylorMade365
 */

get_header();

get_template_part( 'template-parts/page/layout', null, array( 'layout' => 'wide' ) );

get_footer();
