<?php
/**
 * Default template for ordinary pages (About, Privacy Policy, Terms and so
 * on): page hero, content in a readable column, then the call-to-action
 * banner. Pick "Full Width" or "With Sidebar" under Page Attributes for the
 * other layouts.
 *
 * @package TaylorMade365
 */

get_header();

get_template_part( 'template-parts/page/layout', null, array( 'layout' => 'default' ) );

get_footer();
