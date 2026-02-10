<?php
/**
 * JW Events REST API Class
 * 
 * Handles REST API endpoints for events, including custom routes
 * and metadata field exposure.
 * 
 * @package JW_Events
 * @version 1.0.0
 */

class JW_Events_REST {

	/**
	 * Constructor
	 * 
	 * Registers hooks for REST API initialization
	 */
	public function __construct() {
		add_action('rest_api_init', [$this, 'register_routes']);
		add_action('rest_api_init', [$this, 'register_meta_fields']);
	}

	/**
	 * Register custom REST routes
	 * 
	 * Registers custom REST endpoints for events beyond
	 * the default post type routes.
	 * 
	 * @return void
	 */
	public function register_routes() {
		// GET /wp-json/jw-events/v1/events - Get filtered events
		register_rest_route('jw-events/v1', '/events', [
			'methods' => 'GET',
			'callback' => [$this, 'get_events'],
			'permission_callback' => '__return_true',
			'args' => [
				'page' => [
					'type' => 'integer',
					'default' => 1,
				],
				'per_page' => [
					'type' => 'integer',
					'default' => 10,
					'maximum' => 100,
				],
				'search' => [
					'type' => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'type' => [
					'type' => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'location' => [
					'type' => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'date_from' => [
					'type' => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'date_to' => [
					'type' => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'orderby' => [
					'type' => 'string',
					'enum' => ['date', 'title', 'ID'],
					'default' => 'date',
				],
				'order' => [
					'type' => 'string',
					'enum' => ['ASC', 'DESC'],
					'default' => 'DESC',
				],
			],
		]);

		// GET /wp-json/jw-events/v1/events/<id> - Get single event (already provided by CPT)
		// Documented here for completeness

		// GET /wp-json/jw-events/v1/event-types - Get all event types
		register_rest_route('jw-events/v1', '/event-types', [
			'methods' => 'GET',
			'callback' => [$this, 'get_event_types'],
			'permission_callback' => '__return_true',
		]);

		// GET /wp-json/jw-events/v1/locations - Get all event locations
		register_rest_route('jw-events/v1', '/locations', [
			'methods' => 'GET',
			'callback' => [$this, 'get_locations'],
			'permission_callback' => '__return_true',
		]);

		// POST /wp-json/jw-events/v1/events - Create new event
		register_rest_route('jw-events/v1', '/events', [
			'methods' => 'POST',
			'callback' => [$this, 'create_event'],
			'permission_callback' => [$this, 'create_event_permission_check'],
			'args' => [
				'title' => [
					'type' => 'string',
					'required' => true,
					'sanitize_callback' => 'sanitize_text_field',
				],
				'content' => [
					'type' => 'string',
					'sanitize_callback' => 'wp_kses_post',
				],
				'date' => [
					'type' => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'time' => [
					'type' => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'location' => [
					'type' => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'type' => [
					'type' => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
			],
		]);
	}

	/**
	 * Register meta fields for REST API
	 * 
	 * Exposes custom post meta fields in REST API
	 * 
	 * @return void
	 */
	public function register_meta_fields() {
		$meta_fields = [
			'_event_date' => 'event_date',
			'_event_time' => 'event_time',
			'_event_location' => 'event_location',
		];

		foreach ($meta_fields as $meta_key => $rest_key) {
			register_rest_field('event', $rest_key, [
				'get_callback' => function ($post) use ($meta_key) {
					return get_post_meta($post['id'], $meta_key, true);
				},
				'update_callback' => function ($value, $post) use ($meta_key) {
					if (!current_user_can('edit_post', $post->ID)) {
						return new \WP_Error('rest_forbidden', __('Insufficient permissions', 'jw-events'), ['status' => 403]);
					}
					return update_post_meta($post->ID, $meta_key, sanitize_text_field($value));
				},
				'schema' => [
					'type' => 'string',
					'context' => ['view', 'edit'],
				],
			]);
		}
	}

	/**
	 * Get events with optional filters
	 * 
	 * @param WP_REST_Request $request The REST request object
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_events(\WP_REST_Request $request) {
		try {
			$page = absint($request->get_param('page')) ?: 1;
			$per_page = min(absint($request->get_param('per_page')) ?: 10, 100);
			$search = sanitize_text_field($request->get_param('search')) ?: '';
			$type = sanitize_text_field($request->get_param('type')) ?: '';
			$location = sanitize_text_field($request->get_param('location')) ?: '';
			$date_from = sanitize_text_field($request->get_param('date_from')) ?: '';
			$date_to = sanitize_text_field($request->get_param('date_to')) ?: '';
			$orderby = sanitize_text_field($request->get_param('orderby')) ?: 'date';
			$order = sanitize_text_field($request->get_param('order')) ?: 'DESC';

			$args = [
				'post_type' => 'event',
				'posts_per_page' => $per_page,
				'paged' => $page,
				'orderby' => $orderby,
				'order' => strtoupper($order),
				's' => $search,
			];

			// Type filter
			if (!empty($type)) {
				$args['tax_query'] = [
					[
						'taxonomy' => 'event_type',
						'field' => 'slug',
						'terms' => explode(',', $type),
					],
				];
			}

			// Location and date filters via meta query
			$meta_query = [];
			if (!empty($location)) {
				$meta_query[] = [
					'key' => '_event_location',
					'value' => $location,
					'compare' => 'LIKE',
				];
			}

			if (!empty($date_from) || !empty($date_to)) {
				if (!empty($date_from)) {
					$meta_query[] = [
						'key' => '_event_date',
						'value' => $date_from,
						'compare' => '>=',
						'type' => 'DATE',
					];
				}
				if (!empty($date_to)) {
					$meta_query[] = [
						'key' => '_event_date',
						'value' => $date_to,
						'compare' => '<=',
						'type' => 'DATE',
					];
				}
				if (count($meta_query) > 1) {
					$meta_query['relation'] = 'AND';
				}
			}

			if (!empty($meta_query)) {
				$args['meta_query'] = $meta_query;
			}

			$query = new \WP_Query($args);
			$events = [];

			foreach ($query->posts as $post) {
				$events[] = $this->prepare_event($post);
			}

			return new \WP_REST_Response([
				'success' => true,
				'data' => $events,
				'pagination' => [
					'page' => $page,
					'per_page' => $per_page,
					'total' => $query->found_posts,
					'pages' => $query->max_num_pages,
				],
			], 200);
		} catch (\Exception $e) {
			return new \WP_Error('rest_error', $e->getMessage(), ['status' => 500]);
		}
	}

	/**
	 * Get event types
	 * 
	 * @param WP_REST_Request $request The REST request object
	 * @return WP_REST_Response
	 */
	public function get_event_types(\WP_REST_Request $request) {
		$types = get_terms([
			'taxonomy' => 'event_type',
			'hide_empty' => false,
		]);

		$formatted = [];
		foreach ($types as $type) {
			$formatted[] = [
				'id' => $type->term_id,
				'name' => $type->name,
				'slug' => $type->slug,
				'count' => $type->count,
			];
		}

		return new \WP_REST_Response([
			'success' => true,
			'data' => $formatted,
		], 200);
	}

	/**
	 * Get locations
	 * 
	 * @param WP_REST_Request $request The REST request object
	 * @return WP_REST_Response
	 */
	public function get_locations(\WP_REST_Request $request) {
		global $wpdb;

		$locations = $wpdb->get_col(
			"SELECT DISTINCT meta_value FROM {$wpdb->postmeta} 
			WHERE meta_key = '_event_location' AND meta_value != '' 
			ORDER BY meta_value ASC"
		);

		$locations = array_filter(array_map('trim', $locations));

		return new \WP_REST_Response([
			'success' => true,
			'data' => array_values($locations),
		], 200);
	}

	/**
	 * Create a new event
	 * 
	 * @param WP_REST_Request $request The REST request object
	 * @return WP_REST_Response|WP_Error
	 */
	public function create_event(\WP_REST_Request $request) {
		try {
			$post_id = wp_insert_post([
				'post_type' => 'event',
				'post_title' => sanitize_text_field($request->get_param('title')),
				'post_content' => wp_kses_post($request->get_param('content')),
				'post_status' => 'publish',
			]);

			if (is_wp_error($post_id)) {
				return $post_id;
			}

			// Save meta fields
			$meta_fields = [
				'_event_date' => 'date',
				'_event_time' => 'time',
				'_event_location' => 'location',
			];

			foreach ($meta_fields as $meta_key => $param_name) {
				$value = $request->get_param($param_name);
				if ($value !== null) {
					update_post_meta($post_id, $meta_key, sanitize_text_field($value));
				}
			}

			// Assign type if provided
			$type = $request->get_param('type');
			if (!empty($type)) {
				wp_set_post_terms($post_id, [sanitize_text_field($type)], 'event_type');
			}

			$post = get_post($post_id);
			return new \WP_REST_Response([
				'success' => true,
				'data' => $this->prepare_event($post),
			], 201);
		} catch (\Exception $e) {
			return new \WP_Error('rest_error', $e->getMessage(), ['status' => 500]);
		}
	}

	/**
	 * Check permission to create event
	 * 
	 * @return bool|WP_Error
	 */
	public function create_event_permission_check() {
		if (!current_user_can('publish_posts')) {
			return new \WP_Error(
				'rest_forbidden',
				__('You do not have permission to create events', 'jw-events'),
				['status' => 403]
			);
		}
		return true;
	}

	/**
	 * Prepare event data for REST response
	 * 
	 * @param WP_Post $post The post object
	 * @return array
	 */
	private function prepare_event($post) {
		return [
			'id' => $post->ID,
			'title' => $post->post_title,
			'content' => $post->post_content,
			'excerpt' => $post->post_excerpt,
			'featured_image' => get_the_post_thumbnail_url($post->ID),
			'date' => get_post_meta($post->ID, '_event_date', true),
			'time' => get_post_meta($post->ID, '_event_time', true),
			'location' => get_post_meta($post->ID, '_event_location', true),
			'types' => wp_get_post_terms($post->ID, 'event_type', ['fields' => 'names']),
			'permalink' => get_permalink($post->ID),
			'status' => $post->post_status,
			'created' => $post->post_date_gmt,
			'modified' => $post->post_modified_gmt,
		];
	}
}

// Initialize REST class
new JW_Events_REST();