<?php
/**
 * Front page template.
 *
 * Each section is a template part that receives its data as $args. The data
 * comes from tm365_home_content() in inc/home-content.php.
 *
 * @package TaylorMade365
 */

get_header();

$tm365_home = tm365_home_content();

get_template_part( 'template-parts/home/hero', null, $tm365_home['hero'] );
get_template_part( 'template-parts/home/services', null, $tm365_home['services'] );
get_template_part( 'template-parts/home/why-choose', null, $tm365_home['why'] );
get_template_part( 'template-parts/home/values', null, array( 'items' => $tm365_home['values'] ) );
get_template_part( 'template-parts/home/news', null, $tm365_home['news'] );
get_template_part( 'template-parts/home/cta', null, $tm365_home['cta'] );

get_footer();
