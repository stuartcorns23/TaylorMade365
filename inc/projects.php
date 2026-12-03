<?php
/**
 * Projects ("Our Work") custom post type.
 *
 * Registers the "Projects" post type (archive at /our-work/) with native meta
 * boxes for a photo gallery, optional before and after photos, the services a
 * project belongs to, and a location and completion date. No plugins needed:
 * everything is stored as plain post meta.
 *
 * @package TaylorMade365
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TM365_PROJECT_SERVICES_META', '_tm365_project_services' );
define( 'TM365_PROJECT_GALLERY_META', '_tm365_project_gallery' );
define( 'TM365_PROJECT_BEFORE_META', '_tm365_project_before' );
define( 'TM365_PROJECT_AFTER_META', '_tm365_project_after' );
define( 'TM365_PROJECT_LOCATION_META', '_tm365_project_location' );
define( 'TM365_PROJECT_DATE_META', '_tm365_project_date' );

/**
 * Register the post type and its meta.
 */
function tm365_register_projects() {
	register_post_type(
		'tm365_project',
		array(
			'labels'          => array(
				'name'                  => __( 'Projects', 'taylormade365' ),
				'singular_name'         => __( 'Project', 'taylormade365' ),
				'menu_name'             => __( 'Our Work', 'taylormade365' ),
				'all_items'             => __( 'All Projects', 'taylormade365' ),
				'add_new'               => __( 'Add New', 'taylormade365' ),
				'add_new_item'          => __( 'Add New Project', 'taylormade365' ),
				'edit_item'             => __( 'Edit Project', 'taylormade365' ),
				'new_item'              => __( 'New Project', 'taylormade365' ),
				'view_item'             => __( 'View Project', 'taylormade365' ),
				'view_items'            => __( 'View Projects', 'taylormade365' ),
				'search_items'          => __( 'Search Projects', 'taylormade365' ),
				'not_found'             => __( 'No projects found.', 'taylormade365' ),
				'not_found_in_trash'    => __( 'No projects found in Trash.', 'taylormade365' ),
				'archives'              => __( 'Our Work', 'taylormade365' ),
				'featured_image'        => __( 'Main project photo', 'taylormade365' ),
				'set_featured_image'    => __( 'Set main project photo', 'taylormade365' ),
				'remove_featured_image' => __( 'Remove main project photo', 'taylormade365' ),
				'use_featured_image'    => __( 'Use as main project photo', 'taylormade365' ),
				'item_published'        => __( 'Project published.', 'taylormade365' ),
				'item_updated'          => __( 'Project updated.', 'taylormade365' ),
			),
			'description'     => __( 'Recent projects completed by Taylor Made 365.', 'taylormade365' ),
			'public'          => true,
			'show_in_rest'    => true,
			'menu_position'   => 21,
			'menu_icon'       => 'dashicons-format-gallery',
			'hierarchical'    => false,
			'has_archive'     => 'our-work',
			'rewrite'         => array(
				'slug'       => 'our-work',
				'with_front' => false,
			),
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'capability_type' => 'post',
		)
	);

	$auth = function ( $allowed, $meta_key, $post_id ) {
		return current_user_can( 'edit_post', $post_id );
	};

	// One meta row per linked service, so projects can be queried by service.
	register_post_meta(
		'tm365_project',
		TM365_PROJECT_SERVICES_META,
		array(
			'type'              => 'integer',
			'single'            => false,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
			'auth_callback'     => $auth,
		)
	);

	register_post_meta(
		'tm365_project',
		TM365_PROJECT_GALLERY_META,
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'tm365_sanitize_id_list',
			'auth_callback'     => $auth,
		)
	);

	foreach ( array( TM365_PROJECT_BEFORE_META, TM365_PROJECT_AFTER_META ) as $key ) {
		register_post_meta(
			'tm365_project',
			$key,
			array(
				'type'              => 'integer',
				'single'            => true,
				'default'           => 0,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => $auth,
			)
		);
	}

	register_post_meta(
		'tm365_project',
		TM365_PROJECT_LOCATION_META,
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => $auth,
		)
	);

	register_post_meta(
		'tm365_project',
		TM365_PROJECT_DATE_META,
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'tm365_sanitize_project_date',
			'auth_callback'     => $auth,
		)
	);
}
add_action( 'init', 'tm365_register_projects' );

/**
 * Flush rewrite rules once after the theme is updated, so /our-work/ works on
 * sites that already had the theme switched on before this post type existed.
 */
function tm365_maybe_flush_rewrites() {
	if ( get_option( 'tm365_rewrite_version' ) === TM365_VERSION ) {
		return;
	}
	flush_rewrite_rules();
	update_option( 'tm365_rewrite_version', TM365_VERSION );
}
add_action( 'init', 'tm365_maybe_flush_rewrites', 99 );

/**
 * Let ?service=<service-slug> filter the projects archive.
 *
 * @param array $vars Public query vars.
 * @return array
 */
function tm365_project_query_vars( $vars ) {
	$vars[] = 'service';
	return $vars;
}
add_filter( 'query_vars', 'tm365_project_query_vars' );

/* Sanitising and helpers --------------------------------------------------- */

/**
 * Turn a list of IDs into a clean comma-separated string.
 *
 * @param mixed $value Array or comma-separated string.
 * @return string
 */
function tm365_sanitize_id_list( $value ) {
	if ( ! is_array( $value ) ) {
		$value = explode( ',', (string) $value );
	}
	$ids = array_values( array_unique( array_filter( array_map( 'absint', $value ) ) ) );
	return implode( ',', $ids );
}

/**
 * Keep the completion date to YYYY-MM (or empty).
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function tm365_sanitize_project_date( $value ) {
	$value = trim( (string) $value );
	return preg_match( '/^\d{4}-(0[1-9]|1[0-2])$/', $value ) ? $value : '';
}

/**
 * Services linked to a project, in the services' display order.
 *
 * @param int|WP_Post|null $post Optional. Defaults to the current post.
 * @return WP_Post[]
 */
function tm365_project_services( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$ids = array_filter( array_map( 'absint', (array) get_post_meta( $post->ID, TM365_PROJECT_SERVICES_META, false ) ) );
	if ( ! $ids ) {
		return array();
	}
	return tm365_get_services( array( 'post__in' => $ids ) );
}

/**
 * Gallery attachment IDs for a project, in the order the editor chose.
 *
 * @param int|WP_Post|null $post Optional. Defaults to the current post.
 * @return int[]
 */
function tm365_project_gallery( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$list = tm365_sanitize_id_list( get_post_meta( $post->ID, TM365_PROJECT_GALLERY_META, true ) );
	$ids  = $list ? array_map( 'absint', explode( ',', $list ) ) : array();
	return array_values( array_filter( $ids, 'wp_attachment_is_image' ) );
}

/**
 * Before and after photos for a project, or null unless both are set.
 *
 * @param int|WP_Post|null $post Optional. Defaults to the current post.
 * @return array|null { before: int, after: int }
 */
function tm365_project_before_after( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$before = absint( get_post_meta( $post->ID, TM365_PROJECT_BEFORE_META, true ) );
	$after  = absint( get_post_meta( $post->ID, TM365_PROJECT_AFTER_META, true ) );
	if ( ! $before || ! $after || ! wp_attachment_is_image( $before ) || ! wp_attachment_is_image( $after ) ) {
		return null;
	}
	return array(
		'before' => $before,
		'after'  => $after,
	);
}

/**
 * Project location, e.g. "Wolverhampton".
 *
 * @param int|WP_Post|null $post Optional. Defaults to the current post.
 * @return string
 */
function tm365_project_location( $post = null ) {
	$post = get_post( $post );
	return $post ? (string) get_post_meta( $post->ID, TM365_PROJECT_LOCATION_META, true ) : '';
}

/**
 * Completion date for display, e.g. "March 2026".
 *
 * @param int|WP_Post|null $post Optional. Defaults to the current post.
 * @return string
 */
function tm365_project_date( $post = null ) {
	$post  = get_post( $post );
	$value = $post ? tm365_sanitize_project_date( get_post_meta( $post->ID, TM365_PROJECT_DATE_META, true ) ) : '';
	if ( ! $value ) {
		return '';
	}
	$time = strtotime( $value . '-01 00:00:00 UTC' );
	return $time ? wp_date( 'F Y', $time, new DateTimeZone( 'UTC' ) ) : '';
}

/**
 * Card image for a project: the featured image, else the "after" photo, else
 * the first gallery photo.
 *
 * @param int|WP_Post|null $post Optional. Defaults to the current post.
 * @return int Attachment ID, or 0.
 */
function tm365_project_image_id( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 0;
	}
	if ( has_post_thumbnail( $post ) ) {
		return (int) get_post_thumbnail_id( $post );
	}
	$pair = tm365_project_before_after( $post );
	if ( $pair ) {
		return $pair['after'];
	}
	$gallery = tm365_project_gallery( $post );
	return $gallery ? $gallery[0] : 0;
}

/**
 * Published projects linked to a service, newest first.
 *
 * @param int   $service_id Service post ID.
 * @param array $args       Optional. Extra WP_Query args.
 * @return WP_Post[]
 */
function tm365_get_projects_for_service( $service_id, $args = array() ) {
	return get_posts(
		wp_parse_args(
			$args,
			array(
				'post_type'      => 'tm365_project',
				'post_status'    => 'publish',
				'posts_per_page' => 3,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'   => TM365_PROJECT_SERVICES_META,
						'value' => (int) $service_id,
						'type'  => 'NUMERIC',
					),
				),
			)
		)
	);
}

/**
 * Projects that share a service with the given project, newest first. Falls
 * back to the latest projects when none share a service.
 *
 * @param int|WP_Post|null $post  Optional. Defaults to the current post.
 * @param int              $count Number of projects.
 * @return WP_Post[]
 */
function tm365_get_related_projects( $post = null, $count = 3 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$args = array(
		'post_type'      => 'tm365_project',
		'post_status'    => 'publish',
		'posts_per_page' => $count,
		'post__not_in'   => array( $post->ID ),
	);
	$ids  = array_filter( array_map( 'absint', (array) get_post_meta( $post->ID, TM365_PROJECT_SERVICES_META, false ) ) );

	$related = array();
	if ( $ids ) {
		$related = get_posts(
			$args + array(
				'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => TM365_PROJECT_SERVICES_META,
						'value'   => $ids,
						'compare' => 'IN',
						'type'    => 'NUMERIC',
					),
				),
			)
		);
	}
	if ( count( $related ) < $count ) {
		$args['post__not_in']   = array_merge( array( $post->ID ), wp_list_pluck( $related, 'ID' ) );
		$args['posts_per_page'] = $count - count( $related );
		$related                = array_merge( $related, get_posts( $args ) );
	}
	return $related;
}

/**
 * Services that have at least one published project, for the archive filter.
 *
 * @return WP_Post[]
 */
function tm365_services_with_projects() {
	global $wpdb;
	$ids = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT DISTINCT pm.meta_value FROM {$wpdb->postmeta} pm
			INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			WHERE pm.meta_key = %s AND p.post_type = 'tm365_project' AND p.post_status = 'publish'",
			TM365_PROJECT_SERVICES_META
		)
	);
	$ids = array_filter( array_map( 'absint', $ids ) );
	return $ids ? tm365_get_services( array( 'post__in' => $ids ) ) : array();
}

/**
 * The service chosen in the archive filter, if any.
 *
 * @return WP_Post|null
 */
function tm365_current_project_service() {
	$slug = sanitize_title( (string) get_query_var( 'service' ) );
	if ( ! $slug ) {
		return null;
	}
	$service = get_page_by_path( $slug, OBJECT, 'tm365_service' );
	return ( $service && 'publish' === $service->post_status ) ? $service : null;
}

/**
 * URL of the projects archive, optionally filtered to one service.
 *
 * @param int|WP_Post|null $service Optional service.
 * @return string
 */
function tm365_projects_url( $service = null ) {
	$url     = get_post_type_archive_link( 'tm365_project' );
	$service = $service ? get_post( $service ) : null;
	return $service ? add_query_arg( 'service', $service->post_name, $url ) : $url;
}

/**
 * Archive query: 12 per page, newest first, filtered by ?service= when set.
 *
 * @param WP_Query $query Main query.
 */
function tm365_projects_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'tm365_project' ) ) {
		return;
	}
	$query->set( 'posts_per_page', 12 );

	$slug = sanitize_title( (string) $query->get( 'service' ) );
	if ( ! $slug ) {
		return;
	}
	$service = get_page_by_path( $slug, OBJECT, 'tm365_service' );
	$query->set(
		'meta_query',
		array(
			array(
				'key'   => TM365_PROJECT_SERVICES_META,
				'value' => $service ? (int) $service->ID : 0,
				'type'  => 'NUMERIC',
			),
		)
	);
}
add_action( 'pre_get_posts', 'tm365_projects_archive_query' );

/* Admin ------------------------------------------------------------------- */

/**
 * Add the project meta boxes.
 */
function tm365_project_add_meta_boxes() {
	add_meta_box( 'tm365-project-details', __( 'Project details', 'taylormade365' ), 'tm365_project_details_meta_box', 'tm365_project', 'side', 'high' );
	add_meta_box( 'tm365-project-photos', __( 'Project photos', 'taylormade365' ), 'tm365_project_photos_meta_box', 'tm365_project', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'tm365_project_add_meta_boxes' );

/**
 * Services, location and completion date.
 *
 * @param WP_Post $post Current post.
 */
function tm365_project_details_meta_box( $post ) {
	wp_nonce_field( 'tm365_project_meta', 'tm365_project_meta_nonce' );
	$chosen   = array_map( 'absint', (array) get_post_meta( $post->ID, TM365_PROJECT_SERVICES_META, false ) );
	$services = tm365_get_services( array( 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ) ) );
	?>
	<fieldset class="tm365-project-services">
		<legend><strong><?php esc_html_e( 'Services', 'taylormade365' ); ?></strong></legend>
		<p class="description"><?php esc_html_e( 'Used to filter the Our Work page and to show this project on those service pages.', 'taylormade365' ); ?></p>
		<?php if ( $services ) : ?>
			<?php foreach ( $services as $tm365_service ) : ?>
				<label>
					<input type="checkbox" name="tm365_project_services[]" value="<?php echo esc_attr( $tm365_service->ID ); ?>" <?php checked( in_array( $tm365_service->ID, $chosen, true ) ); ?>>
					<?php echo esc_html( get_the_title( $tm365_service ) ); ?>
				</label>
			<?php endforeach; ?>
		<?php else : ?>
			<p>
				<?php
				printf(
					/* translators: %s: link to add a service. */
					esc_html__( 'No services yet. %s first.', 'taylormade365' ),
					'<a href="' . esc_url( admin_url( 'post-new.php?post_type=tm365_service' ) ) . '">' . esc_html__( 'Add a service', 'taylormade365' ) . '</a>'
				);
				?>
			</p>
		<?php endif; ?>
	</fieldset>

	<p class="tm365-project-field">
		<label for="tm365-project-location"><strong><?php esc_html_e( 'Location', 'taylormade365' ); ?></strong></label>
		<input type="text" id="tm365-project-location" name="tm365_project_location" class="widefat" value="<?php echo esc_attr( tm365_project_location( $post ) ); ?>" placeholder="<?php esc_attr_e( 'e.g. Wolverhampton', 'taylormade365' ); ?>">
	</p>

	<p class="tm365-project-field">
		<label for="tm365-project-date"><strong><?php esc_html_e( 'Completed', 'taylormade365' ); ?></strong></label>
		<input type="month" id="tm365-project-date" name="tm365_project_date" class="widefat" value="<?php echo esc_attr( tm365_sanitize_project_date( get_post_meta( $post->ID, TM365_PROJECT_DATE_META, true ) ) ); ?>">
	</p>
	<style>
		.tm365-project-services { margin-bottom: 14px; }
		.tm365-project-services label { display: block; margin: 6px 0; }
		.tm365-project-services .description { margin: 4px 0 8px; }
		.tm365-project-field label { display: block; margin-bottom: 4px; }
	</style>
	<?php
}

/**
 * Markup for one image slot in the photos box.
 *
 * @param int $id Attachment ID.
 * @return string
 */
function tm365_project_admin_thumb( $id ) {
	$img = $id ? wp_get_attachment_image( $id, 'thumbnail' ) : '';
	return $img ? $img : '';
}

/**
 * Gallery plus optional before and after photos.
 *
 * @param WP_Post $post Current post.
 */
function tm365_project_photos_meta_box( $post ) {
	$gallery = tm365_project_gallery( $post );
	$before  = absint( get_post_meta( $post->ID, TM365_PROJECT_BEFORE_META, true ) );
	$after   = absint( get_post_meta( $post->ID, TM365_PROJECT_AFTER_META, true ) );
	?>
	<div class="tm365-photos">
		<h4><?php esc_html_e( 'Gallery', 'taylormade365' ); ?></h4>
		<p class="description"><?php esc_html_e( 'Photos shown on the project page. Drag to reorder. Visitors can click a photo to see it full size.', 'taylormade365' ); ?></p>
		<input type="hidden" name="tm365_project_gallery" class="tm365-gallery-input" value="<?php echo esc_attr( implode( ',', $gallery ) ); ?>">
		<ul class="tm365-gallery-list">
			<?php foreach ( $gallery as $tm365_id ) : ?>
				<li data-id="<?php echo esc_attr( $tm365_id ); ?>">
					<?php echo tm365_project_admin_thumb( $tm365_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<button type="button" class="tm365-gallery-remove" aria-label="<?php esc_attr_e( 'Remove photo', 'taylormade365' ); ?>">&times;</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<p><button type="button" class="button tm365-gallery-add"><?php esc_html_e( 'Add photos', 'taylormade365' ); ?></button></p>

		<h4><?php esc_html_e( 'Before and after (optional)', 'taylormade365' ); ?></h4>
		<p class="description"><?php esc_html_e( 'Set both to show a drag-to-compare slider on the project page. Photos taken from the same spot work best.', 'taylormade365' ); ?></p>
		<div class="tm365-ba">
			<?php
			foreach (
				array(
					'before' => array( __( 'Before', 'taylormade365' ), $before ),
					'after'  => array( __( 'After', 'taylormade365' ), $after ),
				) as $tm365_key => $tm365_slot
			) :
				?>
				<div class="tm365-single-image" data-title="<?php echo esc_attr( $tm365_slot[0] ); ?>">
					<strong><?php echo esc_html( $tm365_slot[0] ); ?></strong>
					<input type="hidden" name="tm365_project_<?php echo esc_attr( $tm365_key ); ?>" value="<?php echo esc_attr( $tm365_slot[1] ? $tm365_slot[1] : '' ); ?>">
					<div class="tm365-single-image__preview"><?php echo tm365_project_admin_thumb( $tm365_slot[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<button type="button" class="button tm365-single-image__choose"><?php esc_html_e( 'Choose photo', 'taylormade365' ); ?></button>
					<button type="button" class="button-link tm365-single-image__remove"<?php echo $tm365_slot[1] ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove', 'taylormade365' ); ?></button>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * Save the project meta.
 *
 * @param int $post_id Post ID.
 */
function tm365_project_save_meta( $post_id ) {
	if ( ! isset( $_POST['tm365_project_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['tm365_project_meta_nonce'] ), 'tm365_project_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Services: replace all rows with the ticked ones.
	delete_post_meta( $post_id, TM365_PROJECT_SERVICES_META );
	$services = isset( $_POST['tm365_project_services'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['tm365_project_services'] ) ) : array();
	foreach ( array_unique( array_filter( $services ) ) as $service_id ) {
		if ( 'tm365_service' === get_post_type( $service_id ) ) {
			add_post_meta( $post_id, TM365_PROJECT_SERVICES_META, $service_id );
		}
	}

	if ( isset( $_POST['tm365_project_location'] ) ) {
		update_post_meta( $post_id, TM365_PROJECT_LOCATION_META, sanitize_text_field( wp_unslash( $_POST['tm365_project_location'] ) ) );
	}
	if ( isset( $_POST['tm365_project_date'] ) ) {
		update_post_meta( $post_id, TM365_PROJECT_DATE_META, tm365_sanitize_project_date( wp_unslash( $_POST['tm365_project_date'] ) ) );
	}
	if ( isset( $_POST['tm365_project_gallery'] ) ) {
		update_post_meta( $post_id, TM365_PROJECT_GALLERY_META, tm365_sanitize_id_list( wp_unslash( $_POST['tm365_project_gallery'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}
	foreach ( array( 'before' => TM365_PROJECT_BEFORE_META, 'after' => TM365_PROJECT_AFTER_META ) as $field => $key ) {
		if ( isset( $_POST[ 'tm365_project_' . $field ] ) ) {
			update_post_meta( $post_id, $key, absint( $_POST[ 'tm365_project_' . $field ] ) );
		}
	}
}
add_action( 'save_post_tm365_project', 'tm365_project_save_meta' );

/**
 * Media library and the photos box script on the project edit screen.
 *
 * @param string $hook Current admin page.
 */
function tm365_project_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! $screen || 'tm365_project' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'tm365-admin-project', get_template_directory_uri() . '/assets/js/admin-project.js', array( 'jquery', 'jquery-ui-sortable' ), TM365_VERSION, true );
	wp_localize_script(
		'tm365-admin-project',
		'tm365Project',
		array(
			'galleryTitle' => __( 'Add photos to the gallery', 'taylormade365' ),
			'galleryButton' => __( 'Add to gallery', 'taylormade365' ),
			'chooseButton' => __( 'Use this photo', 'taylormade365' ),
			'removeLabel'  => __( 'Remove photo', 'taylormade365' ),
		)
	);
	wp_add_inline_style(
		'wp-admin',
		'.tm365-photos h4{margin:18px 0 4px}.tm365-photos h4:first-child{margin-top:4px}'
		. '.tm365-gallery-list{display:flex;flex-wrap:wrap;gap:8px;margin:10px 0}'
		. '.tm365-gallery-list li{position:relative;margin:0;width:96px;height:96px;cursor:move;border-radius:4px;overflow:hidden;background:#f0f0f1}'
		. '.tm365-gallery-list img{width:100%;height:100%;object-fit:cover;display:block}'
		. '.tm365-gallery-list .ui-sortable-placeholder{visibility:visible!important;border:2px dashed #c3c4c7;background:none}'
		. '.tm365-gallery-remove{position:absolute;top:4px;right:4px;width:22px;height:22px;border:0;border-radius:50%;background:rgba(0,0,0,.7);color:#fff;font-size:16px;line-height:20px;cursor:pointer;padding:0}'
		. '.tm365-ba{display:flex;flex-wrap:wrap;gap:24px;margin-top:10px}'
		. '.tm365-single-image{display:flex;flex-direction:column;align-items:flex-start;gap:8px}'
		. '.tm365-single-image__preview img{width:150px;height:150px;object-fit:cover;border-radius:4px;display:block}'
		. '.tm365-single-image__remove{color:#b32d2e}'
	);
}
add_action( 'admin_enqueue_scripts', 'tm365_project_admin_assets' );

/**
 * Admin list columns: photo, services, location and completion date.
 *
 * @param array $columns List table columns.
 * @return array
 */
function tm365_project_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$new['tm365_photo'] = __( 'Photo', 'taylormade365' );
		}
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['tm365_services'] = __( 'Services', 'taylormade365' );
			$new['tm365_location'] = __( 'Location', 'taylormade365' );
			$new['tm365_done']     = __( 'Completed', 'taylormade365' );
		}
	}
	return $new;
}
add_filter( 'manage_tm365_project_posts_columns', 'tm365_project_columns' );

/**
 * Fill the custom list columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function tm365_project_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'tm365_photo':
			$image = tm365_project_image_id( $post_id );
			echo $image ? wp_get_attachment_image( $image, array( 60, 60 ) ) : '&mdash;'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			break;
		case 'tm365_services':
			$names = wp_list_pluck( tm365_project_services( $post_id ), 'post_title' );
			echo $names ? esc_html( implode( ', ', $names ) ) : '&mdash;';
			break;
		case 'tm365_location':
			$location = tm365_project_location( $post_id );
			echo $location ? esc_html( $location ) : '&mdash;';
			break;
		case 'tm365_done':
			$date = tm365_project_date( $post_id );
			echo $date ? esc_html( $date ) : '&mdash;';
			break;
	}
}
add_action( 'manage_tm365_project_posts_custom_column', 'tm365_project_column_content', 10, 2 );

/**
 * Column widths on the projects list.
 */
function tm365_project_list_head() {
	$screen = get_current_screen();
	if ( $screen && 'edit-tm365_project' === $screen->id ) {
		echo '<style>.column-tm365_photo{width:72px}.column-tm365_photo img{width:60px;height:60px;object-fit:cover;border-radius:4px}.column-tm365_done{width:120px}</style>';
	}
}
add_action( 'admin_head', 'tm365_project_list_head' );
