<?php
/**
 * JW Events RSVP Management
 * 
 * Handles RSVP functionality, event attendance tracking, and related email notifications.
 * Provides both frontend and REST API interfaces for RSVP management.
 */

class JW_Events_RSVP {

	const RSVP_ATTENDING = 'attending';
	const RSVP_NOT_ATTENDING = 'not_attending';
	const RSVP_MAYBE = 'maybe';
	const RSVP_TABLE = 'jw_events_rsvp';

	public function __construct() {
		add_action('init', [$this, 'register_rsvp_endpoints']);
		add_action('wp_enqueue_scripts', [$this, 'enqueue_rsvp_assets']);
		add_action('wp_ajax_jw_rsvp_submit', [$this, 'handle_rsvp_submit']);
		add_action('wp_ajax_nopriv_jw_rsvp_submit', [$this, 'handle_rsvp_submit']);
		add_action('wp_ajax_jw_get_rsvp_count', [$this, 'handle_get_rsvp_count']);
		add_action('wp_ajax_nopriv_jw_get_rsvp_count', [$this, 'handle_get_rsvp_count']);
	}

	/**
	 * Register RSVP REST API endpoints
	 */
	public function register_rsvp_endpoints() {
		// Get event RSVPs
		register_rest_route('jw-events/v1', '/events/(?P<event_id>\d+)/rsvps', [
			'methods' => 'GET',
			'callback' => [$this, 'get_event_rsvps'],
			'permission_callback' => function() {
				return current_user_can('read');
			},
			'args' => [
				'event_id' => [
					'type' => 'integer',
					'required' => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
				],
				'status' => [
					'type' => 'string',
					'enum' => [self::RSVP_ATTENDING, self::RSVP_NOT_ATTENDING, self::RSVP_MAYBE],
				],
			],
		]);

		// Submit RSVP
		register_rest_route('jw-events/v1', '/events/(?P<event_id>\d+)/rsvp', [
			'methods' => 'POST',
			'callback' => [$this, 'submit_rsvp'],
			'permission_callback' => function() {
				return true; // Allow both authenticated and anonymous
			},
			'args' => [
				'event_id' => [
					'type' => 'integer',
					'required' => true,
				],
				'status' => [
					'type' => 'string',
					'enum' => [self::RSVP_ATTENDING, self::RSVP_NOT_ATTENDING, self::RSVP_MAYBE],
					'required' => true,
				],
				'name' => [
					'type' => 'string',
					'required' => false,
				],
				'email' => [
					'type' => 'string',
					'format' => 'email',
					'required' => false,
				],
				'attendees' => [
					'type' => 'integer',
					'minimum' => 1,
					'required' => false,
				],
			],
		]);

		// Get RSVP summary
		register_rest_route('jw-events/v1', '/events/(?P<event_id>\d+)/rsvp-summary', [
			'methods' => 'GET',
			'callback' => [$this, 'get_rsvp_summary'],
			'permission_callback' => function() {
				return current_user_can('read');
			},
		]);
	}

	/**
	 * Enqueue RSVP assets
	 */
	public function enqueue_rsvp_assets() {
		if (is_singular('event')) {
			wp_enqueue_script(
				'jw-events-rsvp',
				JW_EVENTS_URL . 'assets/js/rsvp.js',
				['jquery'],
				'1.0.0',
				true
			);

			wp_localize_script('jw-events-rsvp', 'jwEventsRSVP', [
				'ajaxUrl' => admin_url('admin-ajax.php'),
				'nonce' => wp_create_nonce('jw_rsvp_nonce'),
			]);

			wp_enqueue_style(
				'jw-events-rsvp',
				JW_EVENTS_URL . 'assets/css/rsvp.css',
				[],
				'1.0.0'
			);
		}
	}

	/**
	 * Get all RSVPs for an event
	 * 
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_event_rsvps($request) {
		global $wpdb;

		$event_id = intval($request['event_id']);
		$status = $request->get_param('status');

		// Verify post exists
		if (!get_post($event_id) || get_post_type($event_id) !== 'event') {
			return new WP_Error('invalid_event', __('Event not found.', 'jw-events'), ['status' => 404]);
		}

		$query = "SELECT * FROM {$wpdb->prefix}" . self::RSVP_TABLE . " WHERE event_id = %d";
		$params = [$event_id];

		if ($status) {
			$query .= " AND status = %s";
			$params[] = $status;
		}

		$query .= " ORDER BY created_at DESC";

		$rsvps = $wpdb->get_results($wpdb->prepare($query, $params));

		return new WP_REST_Response([
			'success' => true,
			'data' => $rsvps,
			'total' => count($rsvps),
		]);
	}

	/**
	 * Submit RSVP
	 * 
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response|WP_Error
	 */
	public function submit_rsvp($request) {
		global $wpdb;

		$event_id = intval($request['event_id']);
		$status = sanitize_text_field($request['status']);
		$name = sanitize_text_field($request['name'] ?? '');
		$email = sanitize_email($request['email'] ?? '');
		$attendees = intval($request['attendees'] ?? 1);
		$user_id = get_current_user_id();

		// Validate event
		$event = get_post($event_id);
		if (!$event || $event->post_type !== 'event') {
			return new WP_Error('invalid_event', __('Event not found.', 'jw-events'), ['status' => 404]);
		}

		// Get user info if authenticated
		if ($user_id) {
			$user = get_user_by('ID', $user_id);
			$name = $user->display_name;
			$email = $user->user_email;
		}

		// Validate required fields
		if (!$name) {
			return new WP_Error('missing_name', __('Name is required.', 'jw-events'), ['status' => 400]);
		}

		if (!$email || !is_email($email)) {
			return new WP_Error('invalid_email', __('Valid email is required.', 'jw-events'), ['status' => 400]);
		}

		// Check existing RSVP
		$existing = $wpdb->get_row($wpdb->prepare(
			"SELECT * FROM {$wpdb->prefix}" . self::RSVP_TABLE . " WHERE event_id = %d AND email = %s",
			$event_id,
			$email
		));

		if ($existing) {
			// Update existing RSVP
			$updated = $wpdb->update(
				$wpdb->prefix . self::RSVP_TABLE,
				[
					'status' => $status,
					'attendees' => $attendees,
					'updated_at' => current_time('mysql'),
				],
				['id' => $existing->id],
				['%s', '%d', '%s'],
				['%d']
			);

			if ($updated === false) {
				return new WP_Error('update_failed', __('Failed to update RSVP.', 'jw-events'), ['status' => 500]);
			}

			$rsvp_id = $existing->id;
			$is_new = false;
		} else {
			// Create new RSVP
			$inserted = $wpdb->insert(
				$wpdb->prefix . self::RSVP_TABLE,
				[
					'event_id' => $event_id,
					'name' => $name,
					'email' => $email,
					'status' => $status,
					'attendees' => $attendees,
					'user_id' => $user_id,
					'ip_address' => sanitize_text_field($_SERVER['REMOTE_ADDR'] ?? ''),
					'created_at' => current_time('mysql'),
					'updated_at' => current_time('mysql'),
				],
				['%d', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s']
			);

			if ($inserted === false) {
				return new WP_REST_Response([
					'success' => false,
					'message' => __('Failed to save RSVP.', 'jw-events'),
				], 500);
			}

			$rsvp_id = $wpdb->insert_id;
			$is_new = true;
		}

		// Send confirmation email
		do_action('jw_events_rsvp_submitted', [
			'event_id' => $event_id,
			'rsvp_id' => $rsvp_id,
			'name' => $name,
			'email' => $email,
			'status' => $status,
			'attendees' => $attendees,
			'is_new' => $is_new,
		]);

		return new WP_REST_Response([
			'success' => true,
			'message' => $is_new ? __('RSVP received! Thank you for confirming your attendance.', 'jw-events') : __('RSVP updated successfully.', 'jw-events'),
			'data' => [
				'id' => $rsvp_id,
				'status' => $status,
			],
		], $is_new ? 201 : 200);
	}

	/**
	 * Get RSVP summary for an event
	 * 
	 * @param WP_REST_Request $request
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_rsvp_summary($request) {
		global $wpdb;

		$event_id = intval($request['event_id']);

		// Verify post exists
		if (!get_post($event_id) || get_post_type($event_id) !== 'event') {
			return new WP_Error('invalid_event', __('Event not found.', 'jw-events'), ['status' => 404]);
		}

		$results = $wpdb->get_results($wpdb->prepare(
			"SELECT status, COUNT(*) as count FROM {$wpdb->prefix}" . self::RSVP_TABLE . " WHERE event_id = %d GROUP BY status",
			$event_id
		));

		$summary = [
			self::RSVP_ATTENDING => 0,
			self::RSVP_NOT_ATTENDING => 0,
			self::RSVP_MAYBE => 0,
		];

		$total_attendees = 0;

		foreach ($results as $row) {
			$summary[$row->status] = intval($row->count);
		}

		// Get total attendees
		$attendees_result = $wpdb->get_var($wpdb->prepare(
			"SELECT SUM(attendees) FROM {$wpdb->prefix}" . self::RSVP_TABLE . " WHERE event_id = %d AND status = %s",
			$event_id,
			self::RSVP_ATTENDING
		));

		$total_attendees = $attendees_result ? intval($attendees_result) : 0;

		return new WP_REST_Response([
			'success' => true,
			'data' => [
				'event_id' => $event_id,
				'attending' => $summary[self::RSVP_ATTENDING],
				'not_attending' => $summary[self::RSVP_NOT_ATTENDING],
				'maybe' => $summary[self::RSVP_MAYBE],
				'total_attendees' => $total_attendees,
			],
		]);
	}

	/**
	 * Handle AJAX RSVP submit
	 */
	public function handle_rsvp_submit() {
		if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'jw_rsvp_nonce')) {
			wp_send_json_error(__('Security check failed.', 'jw-events'));
		}

		$event_id = intval($_POST['event_id'] ?? 0);
		$status = sanitize_text_field($_POST['status'] ?? '');
		$name = sanitize_text_field($_POST['name'] ?? '');
		$email = sanitize_email($_POST['email'] ?? '');

		if (!$event_id || !$status || !$name || !is_email($email)) {
			wp_send_json_error(__('All fields are required.', 'jw-events'));
		}

		// Create WP_REST_Request and use submit_rsvp
		$request = new WP_REST_Request('POST', '/jw-events/v1/events/' . $event_id . '/rsvp');
		$request->set_param('status', $status);
		$request->set_param('name', $name);
		$request->set_param('email', $email);
		$request->set_param('attendees', intval($_POST['attendees'] ?? 1));

		$response = $this->submit_rsvp($request);

		if (is_wp_error($response)) {
			wp_send_json_error($response->get_error_message());
		}

		wp_send_json_success($response->get_data());
	}

	/**
	 * Handle AJAX get RSVP count
	 */
	public function handle_get_rsvp_count() {
		if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'jw_rsvp_nonce')) {
			wp_send_json_error(__('Security check failed.', 'jw-events'));
		}

		$event_id = intval($_POST['event_id'] ?? 0);

		if (!$event_id) {
			wp_send_json_error(__('Event ID is required.', 'jw-events'));
		}

		$request = new WP_REST_Request('GET', '/jw-events/v1/events/' . $event_id . '/rsvp-summary');
		$response = $this->get_rsvp_summary($request);

		if (is_wp_error($response)) {
			wp_send_json_error($response->get_error_message());
		}

		wp_send_json_success($response->get_data());
	}

	/**
	 * Get user's RSVP status for an event
	 * 
	 * @param int $event_id
	 * @param string $email
	 * @return string|false
	 */
	public static function get_user_rsvp_status($event_id, $email) {
		global $wpdb;

		return $wpdb->get_var($wpdb->prepare(
			"SELECT status FROM {$wpdb->prefix}" . self::RSVP_TABLE . " WHERE event_id = %d AND email = %s",
			$event_id,
			$email
		));
	}

	/**
	 * Get RSVP count by status
	 * 
	 * @param int $event_id
	 * @param string $status
	 * @return int
	 */
	public static function get_rsvp_count($event_id, $status = null) {
		global $wpdb;

		$query = "SELECT COUNT(*) FROM {$wpdb->prefix}" . self::RSVP_TABLE . " WHERE event_id = %d";
		$params = [$event_id];

		if ($status) {
			$query .= " AND status = %s";
			$params[] = $status;
		}

		return intval($wpdb->get_var($wpdb->prepare($query, $params)));
	}

	/**
	 * Delete RSVP record
	 * 
	 * @param int $rsvp_id
	 * @return bool
	 */
	public static function delete_rsvp($rsvp_id) {
		global $wpdb;

		return $wpdb->delete(
			$wpdb->prefix . self::RSVP_TABLE,
			['id' => $rsvp_id],
			['%d']
		) !== false;
	}

	/**
	 * Export RSVPs to CSV
	 * 
	 * @param int $event_id
	 * @return array
	 */
	public static function export_rsvps($event_id) {
		global $wpdb;

		return $wpdb->get_results($wpdb->prepare(
			"SELECT * FROM {$wpdb->prefix}" . self::RSVP_TABLE . " WHERE event_id = %d ORDER BY created_at DESC",
			$event_id
		), ARRAY_A);
	}
}

// Initialize RSVP class
new JW_Events_RSVP();
