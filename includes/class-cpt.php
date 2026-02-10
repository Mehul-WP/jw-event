<?php
/**
 * JW Events Custom Post Type Class
 * 
 * Registers the 'event' custom post type with REST API support.
 * 
 * @package JW_Events
 * @version 1.0.0
 */

class JW_Events_CPT {

	/**
	 * Constructor
	 * 
	 * Registers hooks for CPT initialization and cache invalidation.
	 */
	public function __construct() {
		add_action('init', [$this, 'register_cpt']);
		// Clear cache when events are saved or deleted
		add_action('save_post_event', [$this, 'invalidate_cache']);
		add_action('delete_post', [$this, 'invalidate_cache_on_delete']);
		// Fix: set_object_terms passes 6 arguments, we need to accept all of them
		add_action('set_object_terms', [$this, 'invalidate_cache_on_term_change'], 10, 6);
	}

	/**
	 * Register the Event custom post type
	 * 
	 * @return void
	 */
	public function register_cpt() {
		register_post_type('event', [
			'labels' => [
				'name' => __('Events', 'jw-events'),
				'singular_name' => __('Event', 'jw-events'),
				'add_new' => __('Add New', 'jw-events'),
				'add_new_item' => __('Add New Event', 'jw-events'),
				'edit_item' => __('Edit Event', 'jw-events'),
				'new_item' => __('New Event', 'jw-events'),
				'view_item' => __('View Event', 'jw-events'),
				'view_items' => __('View Events', 'jw-events'),
				'search_items' => __('Search Events', 'jw-events'),
				'not_found' => __('No events found', 'jw-events'),
				'not_found_in_trash' => __('No events found in trash', 'jw-events'),
				'all_items' => __('All Events', 'jw-events'),
			],
			'description' => __('Events for the site', 'jw-events'),
			'public' => true,
			'publicly_queryable' => true,
			'show_ui' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'show_in_rest' => true,
			'rest_base' => 'events',
			'has_archive' => true,
			'hierarchical' => false,
			'delete_with_user' => false,
			'rewrite' => [
				'slug' => 'event',
				'with_front' => false,
			],
			'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'author', 'custom-fields'],
			'taxonomies' => ['event_type'],
			'menu_icon' => 'dashicons-calendar-alt',
			'can_export' => true,
			'capability_type' => 'post',
		]);
	}

	/**
	 * Invalidate cache when event is saved
	 * 
	 * @param int $post_id Post ID
	 * @return void
	 */
	public function invalidate_cache($post_id) {
		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
			return;
		}

		// Clear related caches
		JW_Events_Search_Filter::clear_cache();
	}

	/**
	 * Invalidate cache when event is deleted
	 * 
	 * @param int $post_id Post ID
	 * @return void
	 */
	public function invalidate_cache_on_delete($post_id) {
		$post = get_post($post_id);
		if ($post && $post->post_type === 'event') {
			JW_Events_Search_Filter::clear_cache();
		}
	}

	/**
	 * Invalidate cache when event terms are changed
	 * 
	 * @param int $object_id Object ID
	 * @param array $terms Terms array
	 * @param array $tt_ids Term taxonomy IDs
	 * @param string $taxonomy Taxonomy name
	 * @param bool $append Whether to append or replace terms
	 * @param array $old_tt_ids Old term taxonomy IDs
	 * @return void
	 */
	public function invalidate_cache_on_term_change($object_id, $terms, $tt_ids, $taxonomy, $append, $old_tt_ids) {
		// Only clear cache for event_type taxonomy changes
		if ($taxonomy === 'event_type') {
			JW_Events_Search_Filter::clear_cache();
		}
	}
}

new JW_Events_CPT();