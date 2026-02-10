<?php
/**
 * Tests for CPT functionality
 * 
 * @package JW_Events
 */

/**
 * Test custom post type registration
 */
class Test_JW_Events_CPT extends JW_Events_Test_Case {

    /**
     * Test CPT is registered
     */
    public function test_event_cpt_is_registered() {
        $post_type_obj = get_post_type_object('event');
        $this->assertNotNull($post_type_obj, 'Event post type not registered');
        $this->assertTrue($post_type_obj->public, 'Event post type is not public');
        $this->assertTrue($post_type_obj->show_ui, 'Event post type not shown in UI');
    }

    /**
     * Test CPT has correct labels
     */
    public function test_event_cpt_labels() {
        $post_type_obj = get_post_type_object('event');
        $this->assertNotNull($post_type_obj->label, 'Event post type has no label');
        $this->assertStringContainsString('Event', $post_type_obj->label);
    }

    /**
     * Test CPT supports required features
     */
    public function test_event_cpt_supports() {
        $post_type_obj = get_post_type_object('event');
        $this->assertTrue(
            post_type_supports('event', 'title'),
            'Event CPT does not support title'
        );
        $this->assertTrue(
            post_type_supports('event', 'editor'),
            'Event CPT does not support editor'
        );
        $this->assertTrue(
            post_type_supports('event', 'thumbnail'),
            'Event CPT does not support thumbnail'
        );
    }

    /**
     * Test can create event
     */
    public function test_can_create_event() {
        $post_id = $this->create_test_event();
        $this->assertGreater($post_id, 0, 'Could not create event');
        $this->assertIsEvent($post_id);
    }

    /**
     * Test can update event
     */
    public function test_can_update_event() {
        $post_id = $this->create_test_event();
        $updated = wp_update_post([
            'ID' => $post_id,
            'post_title' => 'Updated Event',
        ]);
        $this->assertEquals($post_id, $updated);
        
        $post = get_post($post_id);
        $this->assertEquals('Updated Event', $post->post_title);
    }

    /**
     * Test can delete event
     */
    public function test_can_delete_event() {
        $post_id = $this->create_test_event();
        wp_delete_post($post_id, true);
        
        $post = get_post($post_id);
        $this->assertNull($post, 'Event was not deleted');
    }

    /**
     * Test cache invalidation on save
     */
    public function test_cache_invalidation_on_save() {
        // Create test event type
        $this->create_test_event_type('Test Type');
        wp_cache_set('jw_events_types', ['cached'], '', 3600);
        
        // Update event should clear cache
        $post_id = $this->create_test_event();
        wp_update_post(['ID' => $post_id]);
        
        $cached = wp_cache_get('jw_events_types');
        $this->assertFalse($cached, 'Cache not invalidated on post save');
    }

    /**
     * Test REST API is enabled
     */
    public function test_rest_api_enabled() {
        $post_type_obj = get_post_type_object('event');
        $this->assertTrue($post_type_obj->show_in_rest, 'REST API not enabled for events');
    }
}
