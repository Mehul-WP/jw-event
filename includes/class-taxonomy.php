<?php
class JW_Events_Taxonomy {

	public function __construct() {
		add_action('init', [$this, 'register_taxonomy']);
	}

	public function register_taxonomy() {
		register_taxonomy('event_type', 'event', [
			'label' => __('Event Types', 'jw-events'),
			'hierarchical' => true,
			'show_in_rest' => true,
		]);
	}
}
new JW_Events_Taxonomy();