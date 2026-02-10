<?php
/**
 * Tests for Taxonomy functionality
 * 
 * @package JW_Events
 */

/**
 * Test event type taxonomy
 */
class Test_JW_Events_Taxonomy extends JW_Events_Test_Case {

    /**
     * Test taxonomy is registered
     */
    public function test_event_type_taxonomy_registered() {
        $taxonomy_obj = get_taxonomy('event_type');
        $this->assertNotNull($taxonomy_obj, 'event_type taxonomy not registered');
        $this->assertTrue($taxonomy_obj->public, 'event_type taxonomy is not public');
    }

    /**
     * Test taxonomy is hierarchical
     */
    public function test_event_type_is_hierarchical() {
        $taxonomy_obj = get_taxonomy('event_type');
        // Note: This depends on actual implementation
        // Update assertion based on actual registration
    }

    /**
     * Test can create event type
     */
    public function test_can_create_event_type() {
        $term = $this->create_test_event_type('Workshop');
        $this->assertFalse(is_wp_error($term), 'Could not create event type');
        $this->assertGreater($term['term_id'], 0);
    }

    /**
     * Test can assign event type to event
     */
    public function test_can_assign_event_type_to_event() {
        $post_id = $this->create_test_event();
        $term = $this->create_test_event_type('Conference');
        
        $this->assign_event_type($post_id, $term['term_id']);
        
        $terms = wp_get_post_terms($post_id, 'event_type');
        $this->assertCount(1, $terms);
        $this->assertEquals('Conference', $terms[0]->name);
    }

    /**
     * Test can assign multiple event types
     */
    public function test_can_assign_multiple_event_types() {
        $post_id = $this->create_test_event();
        $term1 = $this->create_test_event_type('Workshop');
        $term2 = $this->create_test_event_type('Training');
        
        wp_set_post_terms($post_id, [
            $term1['term_id'],
            $term2['term_id'],
        ], 'event_type');
        
        $terms = wp_get_post_terms($post_id, 'event_type');
        $this->assertCount(2, $terms);
    }

    /**
     * Test event type term count
     */
    public function test_event_type_term_count() {
        $term = $this->create_test_event_type('Webinar');
        $post_id = $this->create_test_event();
        
        $this->assign_event_type($post_id, $term['term_id']);
        
        // Refresh term
        $term_obj = get_term($term['term_id'], 'event_type');
        $this->assertEquals(1, $term_obj->count);
    }

    /**
     * Test can delete event type
     */
    public function test_can_delete_event_type() {
        $term = $this->create_test_event_type('Temporary');
        wp_delete_term($term['term_id'], 'event_type');
        
        $term_obj = get_term($term['term_id'], 'event_type');
        $this->assertFalse($term_obj || is_wp_error($term_obj));
    }

    /**
     * Test cache invalidation on term change
     */
    public function test_cache_invalidation_on_term_change() {
        wp_cache_set('jw_events_types', ['cached'], '', 3600);
        
        $term = $this->create_test_event_type('Test');
        $post_id = $this->create_test_event();
        $this->assign_event_type($post_id, $term['term_id']);
        
        $cached = wp_cache_get('jw_events_types');
        $this->assertFalse($cached, 'Cache not invalidated on term assignment');
    }
}
