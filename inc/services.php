<?php
/**
 * Services custom post type.
 *
 * Registers the "Services" post type (archive at /services/), an icon picker
 * that reuses the theme's rainbow line icons, and a few helpers the templates
 * use. No plugins needed: the icon is stored as plain post meta.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TM365_SERVICE_ICON_META', '_tm365_service_icon' );

/**
 * Register the post type and its meta.
 */
function tm365_register_services() {
	register_post_type(
		'tm365_service',
		array(
			'labels'          => array(
				'name'                  => __( 'Services', 'taylormade365' ),
				'singular_name'         => __( 'Service', 'taylormade365' ),
				'menu_name'             => __( 'Services', 'taylormade365' ),
				'all_items'             => __( 'All Services', 'taylormade365' ),
				'add_new'               => __( 'Add New', 'taylormade365' ),
				'add_new_item'          => __( 'Add New Service', 'taylormade365' ),
				'edit_item'             => __( 'Edit Service', 'taylormade365' ),
				'new_item'              => __( 'New Service', 'taylormade365' ),
				'view_item'             => __( 'View Service', 'taylormade365' ),
				'view_items'            => __( 'View Services', 'taylormade365' ),
				'search_items'          => __( 'Search Services', 'taylormade365' ),
				'not_found'             => __( 'No services found.', 'taylormade365' ),
				'not_found_in_trash'    => __( 'No services found in Trash.', 'taylormade365' ),
				'archives'              => __( 'Services', 'taylormade365' ),
				'featured_image'        => __( 'Service image', 'taylormade365' ),
				'set_featured_image'    => __( 'Set service image', 'taylormade365' ),
				'remove_featured_image' => __( 'Remove service image', 'taylormade365' ),
				'use_featured_image'    => __( 'Use as service image', 'taylormade365' ),
				'item_published'        => __( 'Service published.', 'taylormade365' ),
				'item_updated'          => __( 'Service updated.', 'taylormade365' ),
			),
			'description'     => __( 'Property maintenance and building services offered by Taylor Made 365.', 'taylormade365' ),
			'public'          => true,
			'show_in_rest'    => true,
			'menu_position'   => 20,
			'menu_icon'       => 'dashicons-hammer',
			'hierarchical'    => false,
			'has_archive'     => 'services',
			'rewrite'         => array(
				'slug'       => 'services',
				'with_front' => false,
			),
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'capability_type' => 'post',
		)
	);

	register_post_meta(
		'tm365_service',
		TM365_SERVICE_ICON_META,
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => 'house',
			'show_in_rest'      => true,
			'sanitize_callback' => 'tm365_sanitize_service_icon',
			'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
}
add_action( 'init', 'tm365_register_services' );

/**
 * Flush rewrite rules when the theme is switched on, so /services/ and /our-work/ work
 * straight away without visiting Settings > Permalinks.
 */
function tm365_services_flush_rewrites() {
	tm365_register_services();
	tm365_register_projects();
	flush_rewrite_rules();
	update_option( 'tm365_rewrite_version', TM365_VERSION );
}
add_action( 'after_switch_theme', 'tm365_services_flush_rewrites' );

/**
 * Icons an editor can choose for a service, keyed by icon name.
 *
 * @return array
 */
function tm365_service_icon_choices() {
	return array(
		'house'        => __( 'House', 'taylormade365' ),
		'wrench'       => __( 'Wrench', 'taylormade365' ),
		'bricks'       => __( 'Bricks', 'taylormade365' ),
		'roller'       => __( 'Paint roller', 'taylormade365' ),
		'droplet'      => __( 'Water drop', 'taylormade365' ),
		'leaf'         => __( 'Plant', 'taylormade365' ),
		'shield-check' => __( 'Shield', 'taylormade365' ),
		'clock'        => __( 'Clock', 'taylormade365' ),
	);
}

/**
 * Keep the icon meta to one of the known choices.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function tm365_sanitize_service_icon( $value ) {
	$value = sanitize_key( $value );
	return array_key_exists( $value, tm365_service_icon_choices() ) ? $value : 'house';
}

/**
 * The icon name chosen for a service.
 *
 * @param int|WP_Post|null $post Optional. Defaults to the current post.
 * @return string
 */
function tm365_service_icon( $post = null ) {
	$post = get_post( $post );
	$icon = $post ? get_post_meta( $post->ID, TM365_SERVICE_ICON_META, true ) : '';
	return $icon ? tm365_sanitize_service_icon( $icon ) : 'house';
}

/**
 * Short summary for a service card: the excerpt if one is set, otherwise a
 * trimmed version of the content.
 *
 * @param int|WP_Post|null $post Optional. Defaults to the current post.
 * @return string
 */
function tm365_service_summary( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( has_excerpt( $post ) ) {
		return get_the_excerpt( $post );
	}
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 22 );
}

/**
 * Get services in display order (the "Order" field, then title).
 *
 * @param array $args Optional. Extra WP_Query args.
 * @return WP_Post[]
 */
function tm365_get_services( $args = array() ) {
	return get_posts(
		wp_parse_args(
			$args,
			array(
				'post_type'      => 'tm365_service',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
			)
		)
	);
}

/**
 * Show every service on the archive, in the same order as the admin "Order"
 * field.
 *
 * @param WP_Query $query Main query.
 */
function tm365_services_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'tm365_service' ) ) {
		return;
	}
	$query->set( 'posts_per_page', -1 );
	$query->set(
		'orderby',
		array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		)
	);
}
add_action( 'pre_get_posts', 'tm365_services_archive_query' );

/* Admin ------------------------------------------------------------------- */

/**
 * Add the icon picker box to the service edit screen.
 */
function tm365_service_add_meta_box() {
	add_meta_box(
		'tm365-service-icon',
		__( 'Service icon', 'taylormade365' ),
		'tm365_service_icon_meta_box',
		'tm365_service',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'tm365_service_add_meta_box' );

/**
 * Icon picker markup: a grid of radio buttons showing each icon.
 *
 * @param WP_Post $post Current post.
 */
function tm365_service_icon_meta_box( $post ) {
	$current = tm365_service_icon( $post );
	wp_nonce_field( 'tm365_service_icon', 'tm365_service_icon_nonce' );
	tm365_svg_defs();
	?>
	<p class="description"><?php esc_html_e( 'Shown on the services page and the homepage cards.', 'taylormade365' ); ?></p>
	<div class="tm365-icon-picker">
		<?php foreach ( tm365_service_icon_choices() as $tm365_key => $tm365_label ) : ?>
			<label class="tm365-icon-picker__option" title="<?php echo esc_attr( $tm365_label ); ?>">
				<input type="radio" name="tm365_service_icon" value="<?php echo esc_attr( $tm365_key ); ?>" <?php checked( $current, $tm365_key ); ?>>
				<span class="tm365-icon-picker__tile">
					<?php tm365_the_icon( $tm365_key, array( 'gradient' => true, 'stroke' => 1.6 ) ); ?>
					<span class="tm365-icon-picker__label"><?php echo esc_html( $tm365_label ); ?></span>
				</span>
			</label>
		<?php endforeach; ?>
	</div>
	<style>
		.tm365-icon-picker { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 10px; }
		.tm365-icon-picker__option input { position: absolute; opacity: 0; }
		.tm365-icon-picker__tile { display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 10px 4px; border: 2px solid #dcdcde; border-radius: 8px; background: #111317; color: #fff; cursor: pointer; text-align: center; }
		.tm365-icon-picker__tile svg { width: 34px; height: 34px; }
		.tm365-icon-picker__label { font-size: 11px; line-height: 1.2; }
		.tm365-icon-picker__option input:checked + .tm365-icon-picker__tile { border-color: #2271b1; box-shadow: 0 0 0 2px #2271b1; }
		.tm365-icon-picker__option input:focus-visible + .tm365-icon-picker__tile { outline: 2px solid #2271b1; outline-offset: 2px; }
		.tm365-icon-picker .tm-svg-defs { position: absolute; width: 0; height: 0; overflow: hidden; }
	</style>
	<?php
}

/**
 * Save the chosen icon.
 *
 * @param int $post_id Post ID.
 */
function tm365_service_save_icon( $post_id ) {
	if ( ! isset( $_POST['tm365_service_icon_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['tm365_service_icon_nonce'] ), 'tm365_service_icon' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || ! isset( $_POST['tm365_service_icon'] ) ) {
		return;
	}
	update_post_meta( $post_id, TM365_SERVICE_ICON_META, tm365_sanitize_service_icon( wp_unslash( $_POST['tm365_service_icon'] ) ) );
}
add_action( 'save_post_tm365_service', 'tm365_service_save_icon' );

/**
 * Add an icon column and an order column to the services list.
 *
 * @param array $columns List table columns.
 * @return array
 */
function tm365_service_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$new['tm365_icon'] = __( 'Icon', 'taylormade365' );
		}
		$new[ $key ] = $label;
	}
	$new['menu_order'] = __( 'Order', 'taylormade365' );
	return $new;
}
add_filter( 'manage_tm365_service_posts_columns', 'tm365_service_columns' );

/**
 * Fill the custom list columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function tm365_service_column_content( $column, $post_id ) {
	if ( 'tm365_icon' === $column ) {
		echo '<span style="display:inline-grid;place-items:center;width:40px;height:40px;border-radius:6px;background:#111317;font-size:26px;">';
		tm365_the_icon( tm365_service_icon( $post_id ), array( 'gradient' => true, 'stroke' => 1.6 ) );
		echo '</span>';
	} elseif ( 'menu_order' === $column ) {
		echo esc_html( (string) get_post_field( 'menu_order', $post_id ) );
	}
}
add_action( 'manage_tm365_service_posts_custom_column', 'tm365_service_column_content', 10, 2 );

/**
 * Make the order column sortable.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function tm365_service_sortable_columns( $columns ) {
	$columns['menu_order'] = 'menu_order';
	return $columns;
}
add_filter( 'manage_edit-tm365_service_sortable_columns', 'tm365_service_sortable_columns' );

/**
 * Print the gradient defs and column widths on the services list screen.
 */
function tm365_service_list_head() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-tm365_service' !== $screen->id ) {
		return;
	}
	echo '<style>.column-tm365_icon{width:56px}.column-menu_order{width:70px}.column-tm365_icon .tm-icon{width:1em;height:1em}</style>';
}
add_action( 'admin_head', 'tm365_service_list_head' );

/**
 * The list icons need the gradient defs too.
 */
function tm365_service_list_defs() {
	$screen = get_current_screen();
	if ( $screen && 'edit-tm365_service' === $screen->id ) {
		tm365_svg_defs();
	}
}
add_action( 'admin_footer', 'tm365_service_list_defs' );
