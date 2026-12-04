<?php
/**
 * Default template for ordinary pages (About, Privacy Policy, Terms and so
 * on): the same header as the services pages, the content with the "Get a
 * free quote" box and services list alongside, then the call-to-action
 * banner. Pick "No Sidebar" or "Full Width" under Page Attributes for the
 * other layouts.
 *
 * @package TaylorMade365
 */

get_header();

get_template_part( 'template-parts/page/layout', null, array( 'layout' => 'sidebar' ) );

get_footer();
