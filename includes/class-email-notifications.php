<?php
/**
 * JW Events Email Notifications
 * 
 * Handles all email notifications for events including:
 * - Event published/updated notifications
 * - RSVP confirmation emails
 * - Admin notifications
 * - Event reminders
 */

class JW_Events_Email_Notifications {

	const SETTING_ENABLED = 'jw_events_email_enabled';
	const SETTING_FROM_EMAIL = 'jw_events_email_from';
	const SETTING_FROM_NAME = 'jw_events_email_from_name';
	const SETTING_NOTIFY_ADMIN = 'jw_events_email_notify_admin';
	const SETTING_NOTIFY_USERS = 'jw_events_email_notify_users';
	const SETTING_SEND_REMINDERS = 'jw_events_email_send_reminders';
	const SETTING_REMINDER_DAYS = 'jw_events_email_reminder_days';

	public function __construct() {
		// Event hooks
		add_action('publish_event', [$this, 'on_event_published'], 10, 2);
		add_action('post_updated', [$this, 'on_event_updated'], 10, 3);

		// RSVP hooks
		add_action('jw_events_rsvp_submitted', [$this, 'on_rsvp_submitted']);

		// Settings registration
		add_action('init', [$this, 'register_settings']);

		// Scheduled reminders
		add_action('jw_events_send_reminders', [$this, 'send_event_reminders']);
		
		// Schedule recurring reminder task
		if (!wp_next_scheduled('jw_events_send_reminders')) {
			wp_schedule_event(time(), 'daily', 'jw_events_send_reminders');
		}
	}

	/**
	 * Register email settings
	 */
	public function register_settings() {
		$defaults = [
			self::SETTING_ENABLED => true,
			self::SETTING_FROM_EMAIL => get_option('admin_email'),
			self::SETTING_FROM_NAME => get_option('blogname'),
			self::SETTING_NOTIFY_ADMIN => true,
			self::SETTING_NOTIFY_USERS => true,
			self::SETTING_SEND_REMINDERS => true,
			self::SETTING_REMINDER_DAYS => 1,
		];

		foreach ($defaults as $key => $default) {
			if (get_option($key) === false) {
				update_option($key, $default);
			}
		}
	}

	/**
	 * Handle event published action
	 * 
	 * @param int $post_id
	 * @param WP_Post $post
	 */
	public function on_event_published($post_id, $post) {
		if ($post->post_status !== 'publish') {
			return;
		}

		// Only send if it's a new post (not updating)
		$previous_status = get_post_meta($post_id, '_previous_status', true);
		if ($previous_status === 'publish') {
			return;
		}

		// Notify admin
		if ($this->is_enabled('admin')) {
			$this->send_admin_event_notification($post_id, 'published');
		}

		// Notify subscribers
		if ($this->is_enabled('users')) {
			$this->send_event_notification_to_subscribers($post_id, 'published');
		}
	}

	/**
	 * Handle event updated action
	 * 
	 * @param int $post_id
	 * @param WP_Post $post_after
	 * @param WP_Post $post_before
	 */
	public function on_event_updated($post_id, $post_after, $post_before) {
		// Only process event CPT
		if ($post_after->post_type !== 'event' || $post_after->post_status !== 'publish') {
			return;
		}

		// Check if important fields changed
		$important_changed = (
			$post_after->post_title !== $post_before->post_title ||
			$post_after->post_content !== $post_before->post_content
		);

		// Check if event metadata changed
		$event_date = get_post_meta($post_id, '_event_date', true);
		$old_date = get_post_meta($post_id, '_old_event_date', true);
		$meta_changed = $event_date !== $old_date;

		if ($important_changed || $meta_changed) {
			// Store old date
			update_post_meta($post_id, '_old_event_date', $event_date);

			// Notify admin
			if ($this->is_enabled('admin')) {
				$this->send_admin_event_notification($post_id, 'updated');
			}

			// Notify RSVPed users
			if ($this->is_enabled('users')) {
				$this->send_rsvp_update_notification($post_id);
			}
		}
	}

	/**
	 * Handle RSVP submitted action
	 * 
	 * @param array $rsvp_data
	 */
	public function on_rsvp_submitted($rsvp_data) {
		if (!$this->is_enabled('users')) {
			return;
		}

		$event_id = $rsvp_data['event_id'];
		$email = $rsvp_data['email'];
		$name = $rsvp_data['name'];
		$status = $rsvp_data['status'];

		// Send confirmation email
		$this->send_rsvp_confirmation($event_id, $email, $name, $status);

		// Notify admin of new RSVP
		if ($this->is_enabled('admin')) {
			$this->send_admin_rsvp_notification($event_id, $name, $email, $status);
		}
	}

	/**
	 * Send RSVP confirmation email
	 * 
	 * @param int $event_id
	 * @param string $email
	 * @param string $name
	 * @param string $status
	 */
	public function send_rsvp_confirmation($event_id, $email, $name, $status) {
		$event = get_post($event_id);
		if (!$event) {
			return;
		}

		$subject = sprintf(
			__('RSVP Confirmation: %s', 'jw-events'),
			get_the_title($event_id)
		);

		$message = $this->get_rsvp_confirmation_template([
			'event_id' => $event_id,
			'event_title' => get_the_title($event_id),
			'event_date' => get_post_meta($event_id, '_event_date', true),
			'event_time' => get_post_meta($event_id, '_event_time', true),
			'event_location' => get_post_meta($event_id, '_event_location', true),
			'event_url' => get_permalink($event_id),
			'name' => $name,
			'status' => $this->get_status_label($status),
			'status_value' => $status,
		]);

		$this->send_email($email, $subject, $message);
	}

	/**
	 * Send event notification to subscribers
	 * 
	 * @param int $event_id
	 * @param string $action 'published' or 'updated'
	 */
	public function send_event_notification_to_subscribers($event_id, $action = 'published') {
		// Get all users who have opted in to notifications
		$users = get_users([
			'meta_key' => 'jw_events_notifications_enabled',
			'meta_value' => true,
		]);

		if (empty($users)) {
			return;
		}

		$subject = sprintf(
			__('New Event: %s', 'jw-events'),
			get_the_title($event_id)
		);

		foreach ($users as $user) {
			$message = $this->get_event_notification_template([
				'event_id' => $event_id,
				'event_title' => get_the_title($event_id),
				'event_excerpt' => get_the_excerpt($event_id) ?: substr(get_the_content(null, false, $event_id), 0, 200),
				'event_date' => get_post_meta($event_id, '_event_date', true),
				'event_location' => get_post_meta($event_id, '_event_location', true),
				'event_url' => get_permalink($event_id),
				'user_name' => $user->display_name,
				'action' => $action,
			]);

			$this->send_email($user->user_email, $subject, $message);
		}
	}

	/**
	 * Send notification to RSVPed users when event is updated
	 * 
	 * @param int $event_id
	 */
	public function send_rsvp_update_notification($event_id) {
		global $wpdb;

		// Get all RSVPed users
		$rsvps = $wpdb->get_results($wpdb->prepare(
			"SELECT DISTINCT name, email FROM {$wpdb->prefix}jw_events_rsvp 
			 WHERE event_id = %d AND status = %s",
			$event_id,
			'attending'
		));

		if (empty($rsvps)) {
			return;
		}

		$subject = sprintf(
			__('Update: %s', 'jw-events'),
			get_the_title($event_id)
		);

		foreach ($rsvps as $rsvp) {
			$message = $this->get_event_update_template([
				'event_id' => $event_id,
				'event_title' => get_the_title($event_id),
				'event_date' => get_post_meta($event_id, '_event_date', true),
				'event_time' => get_post_meta($event_id, '_event_time', true),
				'event_location' => get_post_meta($event_id, '_event_location', true),
				'event_url' => get_permalink($event_id),
				'name' => $rsvp->name,
			]);

			$this->send_email($rsvp->email, $subject, $message);
		}
	}

	/**
	 * Send admin notification for event
	 * 
	 * @param int $event_id
	 * @param string $action 'published' or 'updated'
	 */
	public function send_admin_event_notification($event_id, $action = 'published') {
		$admin_email = get_option('admin_email');

		$subject = sprintf(
			__('[%s] Event %s: %s', 'jw-events'),
			get_option('blogname'),
			ucfirst($action),
			get_the_title($event_id)
		);

		$message = $this->get_admin_event_template([
			'event_id' => $event_id,
			'event_title' => get_the_title($event_id),
			'event_date' => get_post_meta($event_id, '_event_date', true),
			'event_location' => get_post_meta($event_id, '_event_location', true),
			'event_url' => get_permalink($event_id),
			'edit_url' => get_edit_post_link($event_id, 'raw'),
			'action' => $action,
			'author' => get_the_author_meta('display_name', get_post_field('post_author', $event_id)),
		]);

		$this->send_email($admin_email, $subject, $message);
	}

	/**
	 * Send admin notification for new RSVP
	 * 
	 * @param int $event_id
	 * @param string $name
	 * @param string $email
	 * @param string $status
	 */
	public function send_admin_rsvp_notification($event_id, $name, $email, $status) {
		$admin_email = get_option('admin_email');

		$subject = sprintf(
			__('[%s] New RSVP: %s - %s', 'jw-events'),
			get_option('blogname'),
			get_the_title($event_id),
			$this->get_status_label($status)
		);

		$message = $this->get_admin_rsvp_template([
			'event_id' => $event_id,
			'event_title' => get_the_title($event_id),
			'rsvp_name' => $name,
			'rsvp_email' => $email,
			'rsvp_status' => $this->get_status_label($status),
			'event_url' => get_permalink($event_id),
			'rsvp_list_url' => add_query_arg([
				'post' => $event_id,
				'action' => 'edit',
				'tab' => 'rsvp',
			], admin_url('post.php')),
		]);

		$this->send_email($admin_email, $subject, $message);
	}

	/**
	 * Send event reminders
	 */
	public function send_event_reminders() {
		if (!$this->is_enabled('reminders')) {
			return;
		}

		$reminder_days = intval(get_option(self::SETTING_REMINDER_DAYS, 1));
		$reminder_date = date('Y-m-d', strtotime("+{$reminder_days} days"));

		$args = [
			'post_type' => 'event',
			'post_status' => 'publish',
			'posts_per_page' => -1,
			'meta_query' => [
				[
					'key' => '_event_date',
					'value' => $reminder_date,
					'compare' => '=',
				],
			],
		];

		$events = get_posts($args);

		foreach ($events as $event) {
			$this->send_event_reminder($event->ID);
		}
	}

	/**
	 * Send reminder for specific event
	 * 
	 * @param int $event_id
	 */
	public function send_event_reminder($event_id) {
		global $wpdb;

		// Get RSVPed attendees
		$rsvps = $wpdb->get_results($wpdb->prepare(
			"SELECT name, email FROM {$wpdb->prefix}jw_events_rsvp 
			 WHERE event_id = %d AND status = %s",
			$event_id,
			'attending'
		));

		if (empty($rsvps)) {
			return;
		}

		$subject = sprintf(
			__('Reminder: %s is tomorrow!', 'jw-events'),
			get_the_title($event_id)
		);

		foreach ($rsvps as $rsvp) {
			$message = $this->get_event_reminder_template([
				'event_id' => $event_id,
				'event_title' => get_the_title($event_id),
				'event_date' => get_post_meta($event_id, '_event_date', true),
				'event_time' => get_post_meta($event_id, '_event_time', true),
				'event_location' => get_post_meta($event_id, '_event_location', true),
				'event_url' => get_permalink($event_id),
				'name' => $rsvp->name,
			]);

			$this->send_email($rsvp->email, $subject, $message);
		}

		// Mark as reminder sent
		update_post_meta($event_id, '_reminder_sent', true);
	}

	/**
	 * Check if email notifications are enabled
	 * 
	 * @param string $type 'admin', 'users', or 'reminders'
	 * @return bool
	 */
	private function is_enabled($type = null) {
		$enabled = get_option(self::SETTING_ENABLED, true);

		if (!$enabled) {
			return false;
		}

		if (!$type) {
			return true;
		}

		if ($type === 'admin') {
			return get_option(self::SETTING_NOTIFY_ADMIN, true);
		}

		if ($type === 'users') {
			return get_option(self::SETTING_NOTIFY_USERS, true);
		}

		if ($type === 'reminders') {
			return get_option(self::SETTING_SEND_REMINDERS, true);
		}

		return false;
	}

	/**
	 * Send email with proper headers
	 * 
	 * @param string $to
	 * @param string $subject
	 * @param string $message
	 * @param array $headers
	 * @return bool
	 */
	private function send_email($to, $subject, $message, $headers = []) {
		$from_name = get_option(self::SETTING_FROM_NAME, get_option('blogname'));
		$from_email = get_option(self::SETTING_FROM_EMAIL, get_option('admin_email'));

		$default_headers = [
			'Content-Type: text/html; charset=UTF-8',
			sprintf('From: %s <%s>', $from_name, $from_email),
			'X-Plugin: JW Events Manager',
		];

		$headers = array_merge($default_headers, $headers);

		return wp_mail($to, $subject, $message, $headers);
	}

	/**
	 * Get status label
	 * 
	 * @param string $status
	 * @return string
	 */
	private function get_status_label($status) {
		$labels = [
			'attending' => __('Attending', 'jw-events'),
			'not_attending' => __('Not Attending', 'jw-events'),
			'maybe' => __('Maybe', 'jw-events'),
		];

		return $labels[$status] ?? ucfirst($status);
	}

	/**
	 * Get RSVP confirmation email template
	 * 
	 * @param array $data
	 * @return string
	 */
	private function get_rsvp_confirmation_template($data) {
		$template = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
		$template .= '<div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; padding: 20px;">';

		$template .= sprintf(
			'<h2 style="color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px;">%s</h2>',
			sprintf(__('Thank you for your RSVP, %s!', 'jw-events'), esc_html($data['name']))
		);

		$template .= '<p>' . sprintf(
			__('Your attendance status for <strong>%s</strong> has been confirmed as: <strong style="color: #27ae60;">%s</strong>', 'jw-events'),
			esc_html($data['event_title']),
			esc_html($data['status'])
		) . '</p>';

		$template .= '<div style="background: #ecf0f1; padding: 15px; border-radius: 5px; margin: 20px 0;">';
		$template .= '<h3>' . __('Event Details', 'jw-events') . '</h3>';
		
		if ($data['event_date']) {
			$template .= '<p><strong>' . __('Date:', 'jw-events') . '</strong> ' . esc_html($data['event_date']);
			if ($data['event_time']) {
				$template .= ' @ ' . esc_html($data['event_time']);
			}
			$template .= '</p>';
		}
		
		if ($data['event_location']) {
			$template .= '<p><strong>' . __('Location:', 'jw-events') . '</strong> ' . esc_html($data['event_location']) . '</p>';
		}

		$template .= '</div>';

		$template .= sprintf(
			'<p><a href="%s" style="display: inline-block; background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px;">%s</a></p>',
			esc_url($data['event_url']),
			__('View Event', 'jw-events')
		);

		$template .= $this->get_email_footer();
		$template .= '</div></body></html>';

		return apply_filters('jw_events_rsvp_confirmation_template', $template, $data);
	}

	/**
	 * Get event notification template
	 * 
	 * @param array $data
	 * @return string
	 */
	private function get_event_notification_template($data) {
		$template = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
		$template .= '<div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; padding: 20px;">';

		$template .= sprintf(
			'<h2 style="color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px;">%s %s</h2>',
			ucfirst($data['action']),
			__('Event', 'jw-events')
		);

		$template .= sprintf(
			'<h3 style="color: #2980b9;">%s</h3>',
			esc_html($data['event_title'])
		);

		if ($data['event_excerpt']) {
			$template .= '<p>' . wp_kses_post($data['event_excerpt']) . '</p>';
		}

		$template .= '<div style="background: #ecf0f1; padding: 15px; border-radius: 5px; margin: 20px 0;">';
		
		if ($data['event_date']) {
			$template .= '<p><strong>' . __('Date:', 'jw-events') . '</strong> ' . esc_html($data['event_date']) . '</p>';
		}
		
		if ($data['event_location']) {
			$template .= '<p><strong>' . __('Location:', 'jw-events') . '</strong> ' . esc_html($data['event_location']) . '</p>';
		}

		$template .= '</div>';

		$template .= sprintf(
			'<p><a href="%s" style="display: inline-block; background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px;">%s</a></p>',
			esc_url($data['event_url']),
			__('View Event', 'jw-events')
		);

		$template .= $this->get_email_footer();
		$template .= '</div></body></html>';

		return apply_filters('jw_events_notification_template', $template, $data);
	}

	/**
	 * Get event update template
	 * 
	 * @param array $data
	 * @return string
	 */
	private function get_event_update_template($data) {
		$template = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
		$template .= '<div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; padding: 20px;">';

		$template .= sprintf(
			'<h2 style="color: #2c3e50; border-bottom: 3px solid #e67e22; padding-bottom: 10px;">%s</h2>',
			sprintf(__('Important Update: %s', 'jw-events'), esc_html($data['event_title']))
		);

		$template .= sprintf(
			'<p>%s</p>',
			sprintf(__('Hi %s, the event you have confirmed attendance for has been updated. Please review the updated details below.', 'jw-events'), esc_html($data['name']))
		);

		$template .= '<div style="background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; border-radius: 5px; margin: 20px 0;">';
		
		if ($data['event_date']) {
			$template .= '<p><strong>' . __('Date:', 'jw-events') . '</strong> ' . esc_html($data['event_date']);
			if ($data['event_time']) {
				$template .= ' @ ' . esc_html($data['event_time']);
			}
			$template .= '</p>';
		}
		
		if ($data['event_location']) {
			$template .= '<p><strong>' . __('Location:', 'jw-events') . '</strong> ' . esc_html($data['event_location']) . '</p>';
		}

		$template .= '</div>';

		$template .= sprintf(
			'<p><a href="%s" style="display: inline-block; background: #e67e22; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px;">%s</a></p>',
			esc_url($data['event_url']),
			__('View Updated Event', 'jw-events')
		);

		$template .= $this->get_email_footer();
		$template .= '</div></body></html>';

		return apply_filters('jw_events_update_template', $template, $data);
	}

	/**
	 * Get event reminder template
	 * 
	 * @param array $data
	 * @return string
	 */
	private function get_event_reminder_template($data) {
		$template = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
		$template .= '<div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; padding: 20px;">';

		$template .= sprintf(
			'<h2 style="color: #e74c3c; border-bottom: 3px solid #e74c3c; padding-bottom: 10px;">%s</h2>',
			__('Event Reminder!', 'jw-events')
		);

		$template .= sprintf(
			'<p>%s</p>',
			sprintf(__('Hi %s, a quick reminder that <strong>%s</strong> is happening tomorrow!', 'jw-events'), esc_html($data['name']), esc_html($data['event_title']))
		);

		$template .= '<div style="background: #ffe5e5; padding: 15px; border-radius: 5px; margin: 20px 0;">';
		
		if ($data['event_date']) {
			$template .= '<p><strong>' . __('Date:', 'jw-events') . '</strong> ' . esc_html($data['event_date']);
			if ($data['event_time']) {
				$template .= ' @ ' . esc_html($data['event_time']);
			}
			$template .= '</p>';
		}
		
		if ($data['event_location']) {
			$template .= '<p><strong>' . __('Location:', 'jw-events') . '</strong> ' . esc_html($data['event_location']) . '</p>';
		}

		$template .= '</div>';

		$template .= sprintf(
			'<p><a href="%s" style="display: inline-block; background: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px;">%s</a></p>',
			esc_url($data['event_url']),
			__('View Event', 'jw-events')
		);

		$template .= $this->get_email_footer();
		$template .= '</div></body></html>';

		return apply_filters('jw_events_reminder_template', $template, $data);
	}

	/**
	 * Get admin event template
	 * 
	 * @param array $data
	 * @return string
	 */
	private function get_admin_event_template($data) {
		$template = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
		$template .= '<div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; padding: 20px;">';

		$template .= sprintf(
			'<h2 style="color: #2c3e50;">Event %s</h2>',
			ucfirst($data['action'])
		);

		$template .= sprintf(
			'<h3>%s</h3>',
			esc_html($data['event_title'])
		);

		$template .= '<div style="background: #ecf0f1; padding: 15px; border-radius: 5px; margin: 20px 0;">';
		$template .= '<p><strong>' . __('Author:', 'jw-events') . '</strong> ' . esc_html($data['author']) . '</p>';
		
		if ($data['event_date']) {
			$template .= '<p><strong>' . __('Date:', 'jw-events') . '</strong> ' . esc_html($data['event_date']) . '</p>';
		}
		
		if ($data['event_location']) {
			$template .= '<p><strong>' . __('Location:', 'jw-events') . '</strong> ' . esc_html($data['event_location']) . '</p>';
		}

		$template .= '</div>';

		$template .= sprintf(
			'<p><a href="%s" style="display: inline-block; background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px;">%s</a></p>',
			esc_url($data['edit_url']),
			__('Edit Event', 'jw-events')
		);

		$template .= '</div></body></html>';

		return apply_filters('jw_events_admin_event_template', $template, $data);
	}

	/**
	 * Get admin RSVP template
	 * 
	 * @param array $data
	 * @return string
	 */
	private function get_admin_rsvp_template($data) {
		$template = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
		$template .= '<div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; padding: 20px;">';

		$template .= '<h2 style="color: #2c3e50;">New RSVP Received</h2>';

		$template .= '<div style="background: #ecf0f1; padding: 15px; border-radius: 5px; margin: 20px 0;">';
		$template .= '<p><strong>' . __('Event:', 'jw-events') . '</strong> ' . esc_html($data['event_title']) . '</p>';
		$template .= '<p><strong>' . __('Name:', 'jw-events') . '</strong> ' . esc_html($data['rsvp_name']) . '</p>';
		$template .= '<p><strong>' . __('Email:', 'jw-events') . '</strong> ' . esc_html($data['rsvp_email']) . '</p>';
		$template .= '<p><strong>' . __('Status:', 'jw-events') . '</strong> ' . esc_html($data['rsvp_status']) . '</p>';
		$template .= '</div>';

		$template .= sprintf(
			'<p><a href="%s" style="display: inline-block; background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px;">%s</a></p>',
			esc_url($data['rsvp_list_url']),
			__('View All RSVPs', 'jw-events')
		);

		$template .= '</div></body></html>';

		return apply_filters('jw_events_admin_rsvp_template', $template, $data);
	}

	/**
	 * Get email footer
	 * 
	 * @return string
	 */
	private function get_email_footer() {
		$blog_url = home_url();
		$blog_name = get_option('blogname');

		return sprintf(
			'<hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;"><footer style="text-align: center; color: #7f8c8d; font-size: 12px;"><p>%s</p><p><a href="%s" style="color: #3498db; text-decoration: none;">%s</a></p></footer>',
			__('© All rights reserved.', 'jw-events'),
			esc_url($blog_url),
			esc_html($blog_name)
		);
	}

	/**
	 * Get email template options (for admin settings)
	 * 
	 * @return array
	 */
	public static function get_email_settings() {
		return [
			self::SETTING_ENABLED => get_option(self::SETTING_ENABLED, true),
			self::SETTING_FROM_EMAIL => get_option(self::SETTING_FROM_EMAIL, get_option('admin_email')),
			self::SETTING_FROM_NAME => get_option(self::SETTING_FROM_NAME, get_option('blogname')),
			self::SETTING_NOTIFY_ADMIN => get_option(self::SETTING_NOTIFY_ADMIN, true),
			self::SETTING_NOTIFY_USERS => get_option(self::SETTING_NOTIFY_USERS, true),
			self::SETTING_SEND_REMINDERS => get_option(self::SETTING_SEND_REMINDERS, true),
			self::SETTING_REMINDER_DAYS => intval(get_option(self::SETTING_REMINDER_DAYS, 1)),
		];
	}

	/**
	 * Update email settings
	 * 
	 * @param array $settings
	 */
	public static function update_email_settings($settings) {
		if (isset($settings['enabled'])) {
			update_option(self::SETTING_ENABLED, (bool)$settings['enabled']);
		}
		if (isset($settings['from_email'])) {
			update_option(self::SETTING_FROM_EMAIL, sanitize_email($settings['from_email']));
		}
		if (isset($settings['from_name'])) {
			update_option(self::SETTING_FROM_NAME, sanitize_text_field($settings['from_name']));
		}
		if (isset($settings['notify_admin'])) {
			update_option(self::SETTING_NOTIFY_ADMIN, (bool)$settings['notify_admin']);
		}
		if (isset($settings['notify_users'])) {
			update_option(self::SETTING_NOTIFY_USERS, (bool)$settings['notify_users']);
		}
		if (isset($settings['send_reminders'])) {
			update_option(self::SETTING_SEND_REMINDERS, (bool)$settings['send_reminders']);
		}
		if (isset($settings['reminder_days'])) {
			update_option(self::SETTING_REMINDER_DAYS, absint($settings['reminder_days']));
		}
	}
}

// Initialize email notifications
new JW_Events_Email_Notifications();
