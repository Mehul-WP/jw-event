<?php
/**
 * Tests for Search and Filter functionality
 * 
 * @package JW_Events
 */

/**
 * Test search and filtering
 */
class Test_JW_Events_Search_Filter extends JW_Events_Test_Case {

    /**
     * Test can query all events
     */
    public function test_can_query_all_events() {
        $this->create_test_events(5);
        
        $query = new WP_Query([
            'post_type' => 'event',
            'posts_per_page' => -1,
        ]);
        
        $this->assertEquals(5, $query->found_posts);
    }

    /**
     * Test can filter by search term
     */
    public function test_can_search_events() {
        $this->create_test_event(['post_title' => 'WordPress Conference']);
        $this->create_test_event(['post_title' => 'PHP Workshop']);
        
        $query = new WP_Query([
            'post_type' => 'event',
            's' => 'WordPress',
        ]);
        
        $this->assertEquals(1, $query->found_posts);
    }

    /**
     * Test can filter by event type
     */
    public function test_can_filter_by_type() {
        $post_id_1 = $this->create_test_event(['post_title' => 'Conference']);
        $post_id_2 = $this->create_test_event(['post_title' => 'Workshop']);
        
        $term = $this->create_test_event_type('Conference');
        $this->assign_event_type($post_id_1, $term['term_id']);
        
        $query = new WP_Query([
            'post_type' => 'event',
            'tax_query' => [
                [
                    'taxonomy' => 'event_type',
                    'terms' => $term['term_id'],
                ],
            ],
        ]);
        
        $this->assertEquals(1, $query->found_posts);
    }

    /**
     * Test can filter by date range
     */
    public function test_can_filter_by_date_range() {
        $post_id_1 = $this->create_test_event();
        $post_id_2 = $this->create_test_event();
        
        update_post_meta($post_id_1, '_event_date', '2026-02-01');
        update_post_meta($post_id_2, '_event_date', '2026-04-01');
        
        $query = new WP_Query([
            'post_type' => 'event',
            'meta_query' => [
                [
                    'key' => '_event_date',
                    'value' => '2026-01-01',
                    'compare' => '>=',
                    'type' => 'DATE',
                ],
                [
                    'key' => '_event_date',
                    'value' => '2026-03-01',
                    'compare' => '<=',
                    'type' => 'DATE',
                ],
            ],
        ]);
        
        $this->assertEquals(1, $query->found_posts);
    }

    /**
     * Test can filter by location
     */
    public function test_can_filter_by_location() {
        $post_id_1 = $this->create_test_event();
        $post_id_2 = $this->create_test_event();
        
        update_post_meta($post_id_1, '_event_location', 'New York');
        update_post_meta($post_id_2, '_event_location', 'Los Angeles');
        
        $query = new WP_Query([
            'post_type' => 'event',
            'meta_query' => [
                [
                    'key' => '_event_location',
                    'value' => 'New York',
                    'compare' => '=',
                ],
            ],
        ]);
        
        $this->assertEquals(1, $query->found_posts);
    }

    /**
     * Test combined filters
     */
    public function test_combined_filters() {
        $post_id_1 = $this->create_test_event(['post_title' => 'NYC Conference']);
        $post_id_2 = $this->create_test_event(['post_title' => 'LA Workshop']);
        $post_id_3 = $this->create_test_event(['post_title' => 'NYC Workshop']);
        
        update_post_meta($post_id_1, '_event_location', 'New York');
        update_post_meta($post_id_2, '_event_location', 'Los Angeles');
        update_post_meta($post_id_3, '_event_location', 'New York');
        
        $term = $this->create_test_event_type('Workshop');
        $this->assign_event_type($post_id_2, $term['term_id']);
        $this->assign_event_type($post_id_3, $term['term_id']);
        
        $query = new WP_Query([
            'post_type' => 'event',
            'tax_query' => [
                [
                    'taxonomy' => 'event_type',
                    'terms' => $term['term_id'],
                ],
            ],
            'meta_query' => [
                [
                    'key' => '_event_location',
                    'value' => 'New York',
                ],
            ],
        ]);
        
        $this->assertEquals(1, $query->found_posts);
    }

    /**
     * Test sorting by date
     */
    public function test_sort_by_date() {
        $post_id_1 = $this->create_test_event();
        $post_id_2 = $this->create_test_event();
        
        update_post_meta($post_id_1, '_event_date', '2026-02-01');
        update_post_meta($post_id_2, '_event_date', '2026-04-01');
        
        $query = new WP_Query([
            'post_type' => 'event',
            'posts_per_page' => -1,
            'orderby' => 'date',
            'order' => 'ASC',
        ]);
        
        $this->assertEquals(2, $query->found_posts);
    }

    /**
     * Test pagination
     */
    public function test_pagination() {
        $this->create_test_events(25);
        
        $query = new WP_Query([
            'post_type' => 'event',
            'posts_per_page' => 10,
            'paged' => 1,
        ]);
        
        $this->assertEquals(25, $query->found_posts);
        $this->assertEquals(3, $query->max_num_pages);
        $this->assertCount(10, $query->posts);
    }
}
