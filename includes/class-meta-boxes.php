<?php
class JW_Events_Meta_Boxes {

	public function __construct() {
		add_action('add_meta_boxes', [$this, 'add_boxes']);
		add_action('save_post', [$this, 'save_meta']);
	}

	public function add_boxes() {
		add_meta_box(
			'jw_event_details',
			__('Event Details', 'jw-events'),
			[$this, 'render_box'],
			'event'
		);
	}

	public function render_box($post) {
		wp_nonce_field('jw_event_nonce', 'jw_event_nonce');
		$date = get_post_meta($post->ID, '_event_date', true);
		$location = get_post_meta($post->ID, '_event_location', true);
		?>
		<p>
			<label>Date</label><br>
			<input type="date" name="event_date" value="<?php echo esc_attr($date); ?>">
		</p>
		<p>
			<label>Location</label><br>
			<input type="text" name="event_location" value="<?php echo esc_attr($location); ?>">
		</p>
		<?php
	}

	public function save_meta($post_id) {
		if (!isset($_POST['jw_event_nonce']) ||
			!wp_verify_nonce($_POST['jw_event_nonce'], 'jw_event_nonce')) {
			return;
		}

		update_post_meta($post_id, '_event_date', sanitize_text_field($_POST['event_date'] ?? ''));
		update_post_meta($post_id, '_event_location', sanitize_text_field($_POST['event_location'] ?? ''));
	}
}
new JW_Events_Meta_Boxes();