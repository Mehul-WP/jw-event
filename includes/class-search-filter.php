<?php
/**
 * JW Events Search and Filter Class
 * Handles filtering events by various criteria
 */

class JW_Events_Search_Filter {

	public function __construct() {
		add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
	}

	public function enqueue_assets() {
		wp_enqueue_script(
			'jw-events-search-filter',
			JW_EVENTS_URL . 'assets/js/search-filter.js',
			['jquery'],
			'1.0.0',
			true
		);

		wp_localize_script('jw-events-search-filter', 'jwEventsFilter', [
			'ajaxurl' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('jw_events_filter'),
		]);
	}

	/**
	 * Build WP_Query args based on filter parameters
	 */
	public function build_query_args($params = []) {
		$args = [
			'post_type' => 'event',
			'posts_per_page' => isset($params['limit']) ? (int)$params['limit'] : 6,
			'orderby' => isset($params['orderby']) ? $params['orderby'] : 'date',
			'order' => isset($params['order']) ? strtoupper($params['order']) : 'DESC',
		];

		// Filter by event type
		if (!empty($params['type'])) {
			$args['tax_query'] = [
				[
					'taxonomy' => 'event_type',
					'field' => 'slug',
					'terms' => $params['type'],
				],
			];
		}

		// Search by keyword
		if (!empty($params['search'])) {
			$args['s'] = sanitize_text_field($params['search']);
		}

		// Filter by date range
		if (!empty($params['date_from']) || !empty($params['date_to'])) {
			$args['meta_query'] = $this->build_date_query($params);
		}

		// Filter by location
		if (!empty($params['location'])) {
			if (!isset($args['meta_query'])) {
				$args['meta_query'] = [];
			}
			
			$args['meta_query'][] = [
				'key' => '_event_location',
				'value' => sanitize_text_field($params['location']),
				'compare' => 'LIKE',
			];
		}

		// Combine multiple meta queries with AND
		if (isset($args['meta_query']) && count($args['meta_query']) > 1) {
			$args['meta_query']['relation'] = 'AND';
		}

		return apply_filters('jw_events_query_args', $args, $params);
	}

	/**
	 * Build date range query
	 */
	private function build_date_query($params) {
		$meta_query = [];
		
		if (!empty($params['date_from'])) {
			$meta_query[] = [
				'key' => '_event_date',
				'value' => sanitize_text_field($params['date_from']),
				'compare' => '>=',
				'type' => 'DATE',
			];
		}

		if (!empty($params['date_to'])) {
			$meta_query[] = [
				'key' => '_event_date',
				'value' => sanitize_text_field($params['date_to']),
				'compare' => '<=',
				'type' => 'DATE',
			];
		}

		return $meta_query;
	}

	/**
	 * Get available event types with caching
	 * 
	 * @return array Event types
	 */
	public function get_event_types() {
		// Try to get from cache
		$cache_key = 'jw_events_types';
		$types = wp_cache_get($cache_key);

		if (false === $types) {
			// Not in cache, fetch from database
			$types = get_terms([
				'taxonomy' => 'event_type',
				'hide_empty' => false,
			]);

			// Cache for 12 hours (43200 seconds)
			wp_cache_set($cache_key, $types, '', 43200);
		}

		return $types;
	}

	/**
	 * Get available locations with caching
	 * 
	 * @return array Locations
	 */
	public function get_locations() {
		// Try to get from cache
		$cache_key = 'jw_events_locations';
		$locations = wp_cache_get($cache_key);

		if (false === $locations) {
			// Not in cache, fetch from database
			global $wpdb;
			$results = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT DISTINCT meta_value FROM {$wpdb->postmeta}
					WHERE meta_key = %s AND meta_value != ''
					ORDER BY meta_value ASC",
					'_event_location'
				)
			);

			$locations = array_filter(array_map(function($result) {
				return sanitize_text_field($result->meta_value);
			}, $results));

			// Cache for 12 hours (43200 seconds)
			wp_cache_set($cache_key, $locations, '', 43200);
		}

		return $locations;
	}

	/**
	 * Clear cached data when events are updated
	 * 
	 * @return void
	 */
	public static function clear_cache() {
		wp_cache_delete('jw_events_types');
		wp_cache_delete('jw_events_locations');
	}

	/**
	 * Render filter form
	 */
	public function render_filter_form($args = []) {
		$defaults = [
			'show_search' => true,
			'show_type' => true,
			'show_date_range' => true,
			'show_location' => true,
			'class' => 'jw-events-filter-form',
			'form_id' => 'jw-events-filter-' . uniqid(),
		];

		$args = wp_parse_args($args, $defaults);
		?>
		<form class="<?php echo esc_attr($args['class']); ?>" id="<?php echo esc_attr($args['form_id']); ?>" method="GET">
			<div class="jw-filter-fields">
				<?php if ($args['show_search']) : ?>
					<div class="jw-filter-field jw-filter-search">
						<label for="jw-search-<?php echo esc_attr($args['form_id']); ?>">
							<?php esc_html_e('Search Events', 'jw-events'); ?>
						</label>
						<input 
							type="text" 
							id="jw-search-<?php echo esc_attr($args['form_id']); ?>"
							name="jw_search" 
							placeholder="<?php esc_attr_e('Enter event name...', 'jw-events'); ?>"
							value="<?php echo isset($_GET['jw_search']) ? esc_attr($_GET['jw_search']) : ''; ?>"
						>
					</div>
				<?php endif; ?>

				<?php if ($args['show_type']) : ?>
					<div class="jw-filter-field jw-filter-type">
						<label for="jw-type-<?php echo esc_attr($args['form_id']); ?>">
							<?php esc_html_e('Event Type', 'jw-events'); ?>
						</label>
						<select 
							id="jw-type-<?php echo esc_attr($args['form_id']); ?>"
							name="jw_type" 
							class="jw-filter-select"
						>
							<option value=""><?php esc_html_e('All Types', 'jw-events'); ?></option>
							<?php
							$types = $this->get_event_types();
							$selected_type = isset($_GET['jw_type']) ? sanitize_text_field($_GET['jw_type']) : '';
							foreach ($types as $type) :
								?>
								<option value="<?php echo esc_attr($type->slug); ?>" <?php selected($selected_type, $type->slug); ?>>
									<?php echo esc_html($type->name); ?>
								</option>
								<?php
							endforeach;
							?>
						</select>
					</div>
				<?php endif; ?>

				<?php if ($args['show_location']) : ?>
					<div class="jw-filter-field jw-filter-location">
						<label for="jw-location-<?php echo esc_attr($args['form_id']); ?>">
							<?php esc_html_e('Location', 'jw-events'); ?>
						</label>
						<select 
							id="jw-location-<?php echo esc_attr($args['form_id']); ?>"
							name="jw_location" 
							class="jw-filter-select"
						>
							<option value=""><?php esc_html_e('All Locations', 'jw-events'); ?></option>
							<?php
							$locations = $this->get_locations();
							$selected_location = isset($_GET['jw_location']) ? sanitize_text_field($_GET['jw_location']) : '';
							foreach ($locations as $location) :
								?>
								<option value="<?php echo esc_attr($location); ?>" <?php selected($selected_location, $location); ?>>
									<?php echo esc_html($location); ?>
								</option>
								<?php
							endforeach;
							?>
						</select>
					</div>
				<?php endif; ?>

				<?php if ($args['show_date_range']) : ?>
					<div class="jw-filter-field jw-filter-date-range">
						<div class="jw-filter-date-from">
							<label for="jw-date-from-<?php echo esc_attr($args['form_id']); ?>">
								<?php esc_html_e('From', 'jw-events'); ?>
							</label>
							<input 
								type="date" 
								id="jw-date-from-<?php echo esc_attr($args['form_id']); ?>"
								name="jw_date_from" 
								value="<?php echo isset($_GET['jw_date_from']) ? esc_attr($_GET['jw_date_from']) : ''; ?>"
							>
						</div>
						<div class="jw-filter-date-to">
							<label for="jw-date-to-<?php echo esc_attr($args['form_id']); ?>">
								<?php esc_html_e('To', 'jw-events'); ?>
							</label>
							<input 
								type="date" 
								id="jw-date-to-<?php echo esc_attr($args['form_id']); ?>"
								name="jw_date_to" 
								value="<?php echo isset($_GET['jw_date_to']) ? esc_attr($_GET['jw_date_to']) : ''; ?>"
							>
						</div>
					</div>
				<?php endif; ?>

				<div class="jw-filter-actions">
					<button type="submit" class="jw-filter-button">
						<?php esc_html_e('Search Events', 'jw-events'); ?>
					</button>
					<a href="<?php echo esc_url(remove_query_arg(['jw_search', 'jw_type', 'jw_location', 'jw_date_from', 'jw_date_to'])); ?>" class="jw-filter-reset">
						<?php esc_html_e('Reset Filters', 'jw-events'); ?>
					</a>
				</div>
			</div>
		</form>
		<?php
	}

	/**
	 * AJAX endpoint for filtering events
	 */
	public function ajax_filter_events() {
		check_ajax_referer('jw_events_filter', 'nonce');

		$params = [
			'limit' => isset($_POST['limit']) ? (int)$_POST['limit'] : 6,
			'search' => isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '',
			'type' => isset($_POST['type']) ? sanitize_text_field($_POST['type']) : '',
			'location' => isset($_POST['location']) ? sanitize_text_field($_POST['location']) : '',
			'date_from' => isset($_POST['date_from']) ? sanitize_text_field($_POST['date_from']) : '',
			'date_to' => isset($_POST['date_to']) ? sanitize_text_field($_POST['date_to']) : '',
			'orderby' => isset($_POST['orderby']) ? sanitize_text_field($_POST['orderby']) : 'date',
			'order' => isset($_POST['order']) ? sanitize_text_field($_POST['order']) : 'DESC',
		];

		$args = $this->build_query_args($params);
		$query = new WP_Query($args);

		ob_start();
		if ($query->have_posts()) {
			echo '<ul class="jw-events-list">';
			while ($query->have_posts()) {
				$query->the_post();
				$this->render_event_item();
			}
			echo '</ul>';
		} else {
			echo '<p class="jw-no-events">' . esc_html__('No events found matching your criteria.', 'jw-events') . '</p>';
		}
		wp_reset_postdata();

		$html = ob_get_clean();

		wp_send_json_success([
			'html' => $html,
			'count' => $query->found_posts,
			'pages' => $query->max_num_pages,
		]);
	}

	/**
	 * Render a single event item
	 */
	public function render_event_item() {
		$event_date = get_post_meta(get_the_ID(), '_event_date', true);
		$event_time = get_post_meta(get_the_ID(), '_event_time', true);
		$event_location = get_post_meta(get_the_ID(), '_event_location', true);
		?>
		<li class="jw-event-item">
			<div class="jw-event-header">
				<a href="<?php echo esc_url(get_permalink()); ?>" class="jw-event-title">
					<?php echo esc_html(get_the_title()); ?>
				</a>
			</div>

			<?php if ($event_date || $event_location) : ?>
				<div class="jw-event-meta">
					<?php if ($event_date) : ?>
						<span class="jw-event-date">
							<strong><?php esc_html_e('Date:', 'jw-events'); ?></strong>
							<?php echo esc_html($event_date); ?>
							<?php if ($event_time) : ?>
								@ <?php echo esc_html($event_time); ?>
							<?php endif; ?>
						</span>
					<?php endif; ?>

					<?php if ($event_location) : ?>
						<span class="jw-event-location">
							<strong><?php esc_html_e('Location:', 'jw-events'); ?></strong>
							<?php echo esc_html($event_location); ?>
						</span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if (has_excerpt()) : ?>
				<p class="jw-event-excerpt">
					<?php echo esc_html(get_the_excerpt()); ?>
				</p>
			<?php endif; ?>

			<a href="<?php echo esc_url(get_permalink()); ?>" class="jw-event-link">
				<?php esc_html_e('View Details', 'jw-events'); ?>
			</a>
		</li>
		<?php
	}
}

// Add AJAX handler
add_action('wp_ajax_jw_events_filter', function() {
	$filter = new JW_Events_Search_Filter();
	$filter->ajax_filter_events();
});
add_action('wp_ajax_nopriv_jw_events_filter', function() {
	$filter = new JW_Events_Search_Filter();
	$filter->ajax_filter_events();
});

new JW_Events_Search_Filter();
