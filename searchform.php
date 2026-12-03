<?php
/**
 * Search form, used on the search results page, the 404 page and in the
 * Search widget.
 *
 * @package TaylorMade365
 */

$tm365_search_id = wp_unique_id( 'tm-search-' );
?>
<form role="search" method="get" class="tm-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $tm365_search_id ); ?>"><?php esc_html_e( 'Search for:', 'taylormade365' ); ?></label>
	<span class="tm-search__icon" aria-hidden="true"><?php tm365_the_icon( 'search' ); ?></span>
	<input type="search" id="<?php echo esc_attr( $tm365_search_id ); ?>" class="tm-search__input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search the site…', 'taylormade365' ); ?>">
	<button type="submit" class="tm-btn tm-btn--rainbow tm-search__btn"><?php esc_html_e( 'Search', 'taylormade365' ); ?></button>
</form>
