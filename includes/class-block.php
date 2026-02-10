<?php
class JW_Events_Block {

	public function __construct() {
		add_action('init', [$this, 'register_block'], 100);
	}

	public function register_block() {
		$block_json_path = JW_EVENTS_PATH . 'blocks/event-list/block.json';

		if (!file_exists($block_json_path)) {
			error_log('JW Events: block.json not found at ' . $block_json_path);
			return;
		}

		$result = register_block_type(
			$block_json_path,
			[
				'render_callback' => [$this, 'render_block'],
			]
		);

		if (is_wp_error($result)) {
			error_log('JW Events: Block registration error: ' . $result->get_error_message());
		} else {
			error_log('JW Events: Block registered successfully');
		}
	}

	public function render_block($attributes, $content) {
		$args = [
			'post_type' => 'event',
			'posts_per_page' => isset($attributes['limit']) ? (int)$attributes['limit'] : 6,
			'orderby' => 'date',
			'order' => 'DESC',
		];

		// Filter by event type if specified
		if (!empty($attributes['type'])) {
			$args['tax_query'] = [
				[
					'taxonomy' => 'event_type',
					'field' => 'slug',
					'terms' => $attributes['type'],
				],
			];
		}

		$query = new WP_Query($args);
		ob_start();

		if ($query->have_posts()) {
			echo '<div class="jw-events-block">';
			echo '<ul class="jw-events-list">';

			while ($query->have_posts()) {
				$query->the_post();
				$event_date = get_post_meta(get_the_ID(), '_event_date', true);
				$event_time = get_post_meta(get_the_ID(), '_event_time', true);
				$event_location = get_post_meta(get_the_ID(), '_event_location', true);

				echo '<li class="jw-event-item">';
				echo '<div class="jw-event-header">';
				echo '<a href="' . esc_url(get_permalink()) . '" class="jw-event-title">';
				echo esc_html(get_the_title());
				echo '</a>';
				echo '</div>';

				// Event metadata
				if ($event_date || $event_location) {
					echo '<div class="jw-event-meta">';
					
					if ($event_date) {
						echo '<span class="jw-event-date">';
						echo '<strong>' . esc_html__('Date:', 'jw-events') . '</strong> ';
						echo esc_html($event_date);
						if ($event_time) {
							echo ' @ ' . esc_html($event_time);
						}
						echo '</span>';
					}
					
					if ($event_location) {
						echo '<span class="jw-event-location">';
						echo '<strong>' . esc_html__('Location:', 'jw-events') . '</strong> ';
						echo esc_html($event_location);
						echo '</span>';
					}
					
					echo '</div>';
				}

				// Event excerpt
				if (has_excerpt()) {
					echo '<p class="jw-event-excerpt">';
					echo esc_html(get_the_excerpt());
					echo '</p>';
				}

				// View details link
				echo '<a href="' . esc_url(get_permalink()) . '" class="jw-event-link">';
				echo esc_html__('View Details', 'jw-events');
				echo '</a>';

				echo '</li>';
			}

			echo '</ul>';
			echo '</div>';
		} else {
			echo '<p class="jw-no-events">' . esc_html__('No events found.', 'jw-events') . '</p>';
		}

		wp_reset_postdata();
		return ob_get_clean();
	}
}

new JW_Events_Block();