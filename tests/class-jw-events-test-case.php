<?php
/**
 * Base test case for JW Events
 * 
 * @package JW_Events
 */

/**
 * JW Events test case class
 * 
 * Extends WP_UnitTestCase with JW Events specific methods
 */
class JW_Events_Test_Case extends WP_UnitTestCase {

    /**
     * Create a test event post
     * 
     * @param array $args Post arguments
     * @return int Post ID
     */
    protected function create_test_event($args = []) {
        $defaults = [
            'post_type' => 'event',
            'post_title' => 'Test Event',
            'post_content' => 'Test event content',
            'post_status' => 'publish',
        ];

        $post_args = array_merge($defaults, $args);
        return wp_insert_post($post_args);
    }

    /**
     * Create multiple test events
     * 
     * @param int $count Number of events to create
     * @param array $args Post arguments
     * @return array Array of post IDs
     */
    protected function create_test_events($count = 5, $args = []) {
        $post_ids = [];
        for ($i = 1; $i <= $count; $i++) {
            $post_args = array_merge($args, [
                'post_title' => "Test Event $i",
            ]);
            $post_ids[] = $this->create_test_event($post_args);
        }
        return $post_ids;
    }

    /**
     * Set event meta
     * 
     * @param int $post_id Post ID
     * @param string $meta_key Meta key
     * @param mixed $meta_value Meta value
     * @return int Meta ID
     */
    protected function set_event_meta($post_id, $meta_key, $meta_value) {
        return update_post_meta($post_id, $meta_key, $meta_value);
    }

    /**
     * Create a test event type term
     * 
     * @param string $name Term name
     * @param array $args Term arguments
     * @return WP_Term|WP_Error
     */
    protected function create_test_event_type($name = 'Test Type', $args = []) {
        $defaults = [
            'taxonomy' => 'event_type',
        ];
        $term_args = array_merge($defaults, $args);
        return wp_insert_term($name, 'event_type', $term_args);
    }

    /**
     * Assign event type to event
     * 
     * @param int $post_id Post ID
     * @param string|int $term Term slug or ID
     * @return array|WP_Error
     */
    protected function assign_event_type($post_id, $term) {
        return wp_set_post_terms($post_id, [$term], 'event_type');
    }

    /**
     * Assert post is an event
     * 
     * @param int $post_id Post ID
     */
    protected function assertIsEvent($post_id) {
        $post = get_post($post_id);
        $this->assertEquals('event', $post->post_type, "Post {$post_id} is not an event");
    }

    /**
     * Assert event has meta value
     * 
     * @param int $post_id Post ID
     * @param string $meta_key Meta key
     * @param mixed $meta_value Expected value
     */
    protected function assertEventHasMeta($post_id, $meta_key, $meta_value) {
        $value = get_post_meta($post_id, $meta_key, true);
        $this->assertEquals($meta_value, $value, "Event $post_id does not have expected meta: $meta_key");
    }

    /**
     * Get all test events
     * 
     * @return WP_Query
     */
    protected function get_test_events() {
        return new WP_Query([
            'post_type' => 'event',
            'posts_per_page' => -1,
        ]);
    }

    /**
     * Clear all test events
     */
    protected function clear_test_events() {
        $events = $this->get_test_events();
        foreach ($events->posts as $event) {
            wp_delete_post($event->ID, true);
        }
    }

    /**
     * Clear all test event types
     */
    protected function clear_test_event_types() {
        $terms = get_terms([
            'taxonomy' => 'event_type',
            'hide_empty' => false,
        ]);
        foreach ($terms as $term) {
            wp_delete_term($term->term_id, 'event_type');
        }
    }

    /**
     * Clear event caches
     */
    protected function clear_event_cache() {
        if (class_exists('JW_Events_Search_Filter')) {
            JW_Events_Search_Filter::clear_cache();
        }
    }

    /**
     * Tear down test environment
     */
    public function tearDown() {
        $this->clear_test_events();
        $this->clear_test_event_types();
        $this->clear_event_cache();
        parent::tearDown();
    }
}
