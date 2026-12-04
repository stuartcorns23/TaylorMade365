<?php
/**
 * Blog (standard WordPress posts): helpers for the posts page, archives,
 * search results and single posts.
 *
 * The posts page is whichever page is chosen under Settings > Reading >
 * Posts page. Its title and excerpt become the blog's name and intro text.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Name of the blog: the posts page title, or "News & Advice" when no posts
 * page is set.
 *
 * @return string
 */
function tm365_blog_title() {
	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id && 'page' === get_option( 'show_on_front' ) ) {
		return get_the_title( $page_id );
	}
	return __( 'News & Advice', 'taylormade365' );
}

/**
 * URL of the blog's main listing.
 *
 * @return string
 */
function tm365_blog_url() {
	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id && 'page' === get_option( 'show_on_front' ) ) {
		return get_permalink( $page_id );
	}
	return home_url( '/' );
}

/**
 * Intro text for the blog's main listing: the posts page excerpt, or a
 * default line.
 *
 * @return string
 */
function tm365_blog_intro() {
	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id && has_excerpt( $page_id ) ) {
		return get_the_excerpt( $page_id );
	}
	return __( 'Project updates, home improvement tips and news from the Taylor Made 365 team in Wolverhampton and the West Midlands.', 'taylormade365' );
}

/**
 * Estimated reading time in minutes, at 200 words a minute.
 *
 * @param int|WP_Post|null $post Post. Defaults to the current post.
 * @return int
 */
function tm365_reading_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 1;
	}
	$text  = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Reading time as text, e.g. "4 min read".
 *
 * @param int|WP_Post|null $post Post. Defaults to the current post.
 * @return string
 */
function tm365_reading_time_label( $post = null ) {
	/* translators: %d: minutes. */
	return sprintf( __( '%d min read', 'taylormade365' ), tm365_reading_time( $post ) );
}

/**
 * The post's main category: the first one that isn't "Uncategorized", or
 * null when there is none.
 *
 * @param int|WP_Post|null $post Post. Defaults to the current post.
 * @return WP_Term|null
 */
function tm365_primary_category( $post = null ) {
	$post = get_post( $post );
	if ( ! $post || 'post' !== $post->post_type ) {
		return null;
	}
	$default = (int) get_option( 'default_category' );
	$terms   = get_the_category( $post->ID );
	foreach ( $terms as $term ) {
		if ( (int) $term->term_id !== $default ) {
			return $term;
		}
	}
	return null;
}

/**
 * Short label for a search result that isn't a blog post, e.g. "Service".
 *
 * @param int|WP_Post|null $post Post. Defaults to the current post.
 * @return string
 */
function tm365_post_type_label( $post = null ) {
	$post = get_post( $post );
	if ( ! $post || 'post' === $post->post_type ) {
		return '';
	}
	$object = get_post_type_object( $post->post_type );
	return $object ? $object->labels->singular_name : '';
}

/**
 * Card image for any post type: the featured image, or for projects the
 * project's own lead image.
 *
 * @param int|WP_Post|null $post Post. Defaults to the current post.
 * @return int Attachment ID, or 0.
 */
function tm365_card_image_id( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 0;
	}
	if ( 'tm365_project' === $post->post_type && function_exists( 'tm365_project_image_id' ) ) {
		return (int) tm365_project_image_id( $post );
	}
	return (int) get_post_thumbnail_id( $post );
}

/**
 * Page hero settings for the posts page, archives and search results.
 *
 * @return array Arguments for template-parts/page-hero.php.
 */
function tm365_listing_hero() {
	$blog   = tm365_blog_title();
	$home   = array( 'label' => __( 'Home', 'taylormade365' ), 'url' => home_url( '/' ) );
	$crumbs = array( $home );
	$args   = array(
		'eyebrow' => $blog,
		'title'   => $blog,
		'text'    => '',
		'image'   => '',
	);

	if ( is_home() ) {
		$args['text'] = tm365_blog_intro();
		$page_id      = (int) get_option( 'page_for_posts' );
		if ( $page_id && has_post_thumbnail( $page_id ) ) {
			$args['image'] = get_the_post_thumbnail_url( $page_id, 'full' );
		}
		$args['eyebrow'] = __( 'Latest posts', 'taylormade365' );
		$crumbs[]        = array( 'label' => $blog, 'url' => is_paged() ? tm365_blog_url() : '' );
	} elseif ( is_search() ) {
		$args['eyebrow'] = __( 'Search', 'taylormade365' );
		$args['title']   = '' !== get_search_query()
			/* translators: %s: search terms. */
			? sprintf( __( 'Results for “%s”', 'taylormade365' ), get_search_query() )
			: __( 'Search the site', 'taylormade365' );
		$crumbs[]        = array( 'label' => __( 'Search', 'taylormade365' ), 'url' => '' );
	} else {
		$crumbs[] = array( 'label' => $blog, 'url' => tm365_blog_url() );

		if ( is_category() || is_tag() || is_tax() ) {
			$term            = get_queried_object();
			$args['title']   = single_term_title( '', false );
			$args['text']    = wp_strip_all_tags( term_description() );
			$args['eyebrow'] = is_tag() ? __( 'Tag', 'taylormade365' ) : __( 'Category', 'taylormade365' );
			if ( $term instanceof WP_Term && $term->parent ) {
				foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $ancestor ) {
					$crumbs[] = array(
						'label' => get_term( $ancestor )->name,
						'url'   => get_term_link( $ancestor ),
					);
				}
			}
		} elseif ( is_author() ) {
			$args['eyebrow'] = __( 'Author', 'taylormade365' );
			$args['title']   = get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
			$args['text']    = wp_strip_all_tags( get_the_author_meta( 'description', (int) get_query_var( 'author' ) ) );
		} elseif ( is_year() ) {
			$args['eyebrow'] = __( 'Archive', 'taylormade365' );
			$args['title']   = get_the_date( _x( 'Y', 'yearly archives date format', 'taylormade365' ) );
		} elseif ( is_month() ) {
			$args['eyebrow'] = __( 'Archive', 'taylormade365' );
			$args['title']   = get_the_date( _x( 'F Y', 'monthly archives date format', 'taylormade365' ) );
		} elseif ( is_day() ) {
			$args['eyebrow'] = __( 'Archive', 'taylormade365' );
			$args['title']   = get_the_date();
		} else {
			$args['title'] = wp_strip_all_tags( get_the_archive_title() );
		}

		$crumbs[] = array( 'label' => $args['title'], 'url' => '' );
	}

	if ( is_paged() ) {
		$args['text'] = sprintf(
			/* translators: 1: page number, 2: total pages. */
			__( 'Page %1$d of %2$d', 'taylormade365' ),
			max( 1, (int) get_query_var( 'paged' ) ),
			max( 1, (int) $GLOBALS['wp_query']->max_num_pages )
		);
	}

	$args['crumbs'] = $crumbs;
	return $args;
}

/**
 * Categories to show as filter pills on the blog: those with posts, apart
 * from "Uncategorized".
 *
 * @return WP_Term[]
 */
function tm365_blog_categories() {
	return get_categories(
		array(
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_category' ) ),
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 8,
		)
	);
}

/**
 * Share links for the current post.
 *
 * @param int|WP_Post|null $post Post. Defaults to the current post.
 * @return array[] Each with network, label, icon and url.
 */
function tm365_share_links( $post = null ) {
	$post  = get_post( $post );
	$url   = rawurlencode( get_permalink( $post ) );
	$title = rawurlencode( html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ) );

	return array(
		array(
			'network' => 'facebook',
			'label'   => __( 'Share on Facebook', 'taylormade365' ),
			'icon'    => 'facebook',
			'url'     => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
		),
		array(
			'network' => 'x',
			'label'   => __( 'Share on X', 'taylormade365' ),
			'icon'    => 'x',
			'url'     => 'https://x.com/intent/post?url=' . $url . '&text=' . $title,
		),
		array(
			'network' => 'linkedin',
			'label'   => __( 'Share on LinkedIn', 'taylormade365' ),
			'icon'    => 'linkedin',
			'url'     => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url,
		),
		array(
			'network' => 'whatsapp',
			'label'   => __( 'Share on WhatsApp', 'taylormade365' ),
			'icon'    => 'whatsapp',
			'url'     => 'https://wa.me/?text=' . $title . '%20' . $url,
		),
		array(
			'network' => 'email',
			'label'   => __( 'Share by email', 'taylormade365' ),
			'icon'    => 'mail',
			'url'     => 'mailto:?subject=' . $title . '&body=' . $url,
		),
	);
}

/**
 * Posts related to a post: others in the same categories, topped up with
 * the latest posts.
 *
 * @param int|WP_Post|null $post  Post. Defaults to the current post.
 * @param int              $count How many to return.
 * @return WP_Post[]
 */
function tm365_get_related_posts( $post = null, $count = 3 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}

	$exclude = array( $post->ID );
	$related = array();
	$cats    = wp_get_post_categories( $post->ID );
	$cats    = array_diff( $cats, array( (int) get_option( 'default_category' ) ) );

	if ( $cats ) {
		$related = get_posts(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => $count,
				'post__not_in'        => $exclude,
				'category__in'        => $cats,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
	}

	if ( count( $related ) < $count ) {
		$exclude = array_merge( $exclude, wp_list_pluck( $related, 'ID' ) );
		$related = array_merge(
			$related,
			get_posts(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => $count - count( $related ),
					'post__not_in'        => $exclude,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			)
		);
	}

	return $related;
}

/**
 * Highlight the blog's menu item on single posts and blog archives, when the
 * menu is built in Appearance > Menus.
 *
 * @param string[] $classes Menu item classes.
 * @param WP_Post  $item    Menu item.
 * @return string[]
 */
function tm365_menu_current_blog( $classes, $item ) {
	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id && ( is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() ) && 'page' === $item->object && (int) $item->object_id === $page_id ) {
		$classes[] = 'current_page_parent';
		$classes[] = 'current-menu-item';
	}
	return array_unique( $classes );
}
add_filter( 'nav_menu_css_class', 'tm365_menu_current_blog', 10, 2 );
