<?php
class JW_Events_Shortcodes {

	private $search_filter;

	public function __construct() {
		$this->search_filter = new JW_Events_Search_Filter();
		add_shortcode('jw_events', [$this, 'render_events']);
	}

	public function render_events($atts) {
		$args = shortcode_atts([
			'limit' => 6,
			'type' => '',
			'orderby' => 'date',
			'order' => 'DESC',
			'show_filter' => 'yes',
			'show_search' => 'yes',
			'show_date_range' => 'yes',
			'show_location' => 'yes',
		], $atts);

		// Build dynamic container ID
		$container_id = 'jw-events-' . uniqid();

		ob_start();
		?>
		<div class="jw-events-container" id="<?php echo esc_attr($container_id); ?>">
			<?php 
			// Show filter form if enabled
			if ($args['show_filter'] === 'yes') :
				$filter_args = [
					'show_search' => $args['show_search'] === 'yes',
					'show_type' => true,
					'show_date_range' => $args['show_date_range'] === 'yes',
					'show_location' => $args['show_location'] === 'yes',
					'class' => 'jw-events-filter-form',
					'form_id' => $container_id . '-filter',
				];
				?>
				<div class="jw-events-filter-wrapper">
					<?php $this->search_filter->render_filter_form($filter_args); ?>
				</div>
			<?php endif; ?>

			<div class="jw-events-shortcode" data-limit="<?php echo esc_attr($args['limit']); ?>" data-orderby="<?php echo esc_attr($args['orderby']); ?>" data-order="<?php echo esc_attr($args['order']); ?>">
				<?php 
				// Get current filter values from GET parameters
				$filter_params = [
					'limit' => (int)$args['limit'],
					'type' => isset($_GET['jw_type']) ? sanitize_text_field($_GET['jw_type']) : $args['type'],
					'search' => isset($_GET['jw_search']) ? sanitize_text_field($_GET['jw_search']) : '',
					'location' => isset($_GET['jw_location']) ? sanitize_text_field($_GET['jw_location']) : '',
					'date_from' => isset($_GET['jw_date_from']) ? sanitize_text_field($_GET['jw_date_from']) : '',
					'date_to' => isset($_GET['jw_date_to']) ? sanitize_text_field($_GET['jw_date_to']) : '',
					'orderby' => $args['orderby'],
					'order' => $args['order'],
				];

				$query_args = $this->search_filter->build_query_args($filter_params);
				$query = new WP_Query($query_args);
				?>

				<?php if ($query->have_posts()) : ?>
					<ul class="jw-events-list">
						<?php 
						while ($query->have_posts()) : 
							$query->the_post();
							$this->search_filter->render_event_item();
						endwhile; 
						?>
					</ul>
				<?php else : ?>
					<p class="jw-no-events">
						<?php esc_html_e('No events found matching your criteria.', 'jw-events'); ?>
					</p>
				<?php endif; ?>

				<?php wp_reset_postdata(); ?>
			</div>
		</div>
		<?php

		return ob_get_clean();
	}
}

new JW_Events_Shortcodes();