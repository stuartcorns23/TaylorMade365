<?php
/**
 * Small template helpers.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL for an image bundled with the theme.
 *
 * @param string $file File name inside assets/images.
 * @return string
 */
function tm365_image( $file ) {
	return get_template_directory_uri() . '/assets/images/' . ltrim( $file, '/' );
}

/**
 * Turn a phone number into a tel: link value.
 *
 * @param string $phone Display phone number.
 * @return string
 */
function tm365_tel( $phone ) {
	$digits = preg_replace( '/[^0-9+]/', '', $phone );
	if ( 0 === strpos( $digits, '0' ) ) {
		$digits = '+44' . substr( $digits, 1 );
	}
	return 'tel:' . $digits;
}

/**
 * Brand logo. Uses the Customizer logo when one is set, otherwise a built-in
 * SVG and text version of the Taylor Made 365 mark.
 *
 * @param string $layout 'stacked' (header) or 'inline' (footer).
 */
function tm365_logo( $layout = 'stacked' ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="tm-logo tm-logo--<?php echo esc_attr( $layout ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<svg class="tm-logo__mark" viewBox="0 0 72 40" fill="none" stroke="url(#tm365-grad-logo)" stroke-width="4.5" stroke-linejoin="round" stroke-linecap="square" aria-hidden="true" focusable="false">
			<path d="M4 37V16L19 4l13 10.5"/>
			<path d="M40 14.5 53 4l15 12v21"/>
			<path d="M23 37V22l13-10 13 10v15"/>
			<path d="M31 37v-8h10v8"/>
		</svg>
		<span class="tm-logo__text">
			<span class="tm-logo__name">Taylor Made</span>
			<span class="tm-logo__num">365</span>
		</span>
		<span class="screen-reader-text"><?php bloginfo( 'name' ); ?></span>
	</a>
	<?php
}

/**
 * Fallback for the primary menu before one is set up in Appearance > Menus.
 */
function tm365_primary_menu_fallback() {
	$items = array(
		array( 'label' => __( 'Home', 'taylormade365' ), 'url' => home_url( '/' ), 'current' => is_front_page() ),
		array( 'label' => __( 'About', 'taylormade365' ), 'url' => home_url( '/about/' ) ),
		array( 'label' => __( 'Services', 'taylormade365' ), 'url' => home_url( '/services/' ), 'current' => is_post_type_archive( 'tm365_service' ) || is_singular( 'tm365_service' ) ),
		array( 'label' => __( 'Our Work', 'taylormade365' ), 'url' => get_post_type_archive_link( 'tm365_project' ), 'current' => is_post_type_archive( 'tm365_project' ) || is_singular( 'tm365_project' ) ),
		array( 'label' => __( 'Contact', 'taylormade365' ), 'url' => tm365_contact_url(), 'current' => tm365_is_contact_page() ),
	);

	echo '<ul id="primary-menu" class="tm-nav__list">';
	foreach ( $items as $item ) {
		$current = ! empty( $item['current'] ) ? ' current-menu-item' : '';
		printf(
			'<li class="menu-item%1$s"><a href="%2$s"%3$s>%4$s</a></li>',
			esc_attr( $current ),
			esc_url( $item['url'] ),
			$current ? ' aria-current="page"' : '',
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Highlight the Services or Our Work menu item on their single pages too,
 * when the menu is built in Appearance > Menus.
 *
 * @param string[] $classes Menu item classes.
 * @param WP_Post  $item    Menu item.
 * @return string[]
 */
function tm365_menu_current_section( $classes, $item ) {
	foreach ( array( 'tm365_service', 'tm365_project' ) as $post_type ) {
		if ( ! is_singular( $post_type ) ) {
			continue;
		}
		$archive = get_post_type_archive_link( $post_type );
		if ( $archive && untrailingslashit( $item->url ) === untrailingslashit( $archive ) ) {
			$classes[] = 'current-menu-ancestor';
			$classes[] = 'current-menu-item';
		}
	}
	return array_unique( $classes );
}
add_filter( 'nav_menu_css_class', 'tm365_menu_current_section', 10, 2 );

/**
 * Breadcrumb trail for the current page: Home, any parent pages, then the
 * page itself. In the format template-parts/page-hero.php expects.
 *
 * @param int|WP_Post|null $post Page. Defaults to the current post.
 * @return array[]
 */
function tm365_page_crumbs( $post = null ) {
	$post   = get_post( $post );
	$crumbs = array(
		array( 'label' => __( 'Home', 'taylormade365' ), 'url' => home_url( '/' ) ),
	);

	if ( ! $post ) {
		return $crumbs;
	}

	foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
		$crumbs[] = array(
			'label' => get_the_title( $ancestor ),
			'url'   => get_permalink( $ancestor ),
		);
	}

	$crumbs[] = array( 'label' => get_the_title( $post ), 'url' => '' );

	return $crumbs;
}
