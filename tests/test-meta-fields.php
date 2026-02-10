<?php
/**
 * Tests for Meta Fields functionality
 * 
 * @package JW_Events
 */

/**
 * Test meta field handling
 */
class Test_JW_Events_Meta_Fields extends JW_Events_Test_Case {

    /**
     * Test can set event date
     */
    public function test_can_set_event_date() {
        $post_id = $this->create_test_event();
        $date = '2026-03-15';
        
        $this->set_event_meta($post_id, '_event_date', $date);
        $this->assertEventHasMeta($post_id, '_event_date', $date);
    }

    /**
     * Test can set event location
     */
    public function test_can_set_event_location() {
        $post_id = $this->create_test_event();
        $location = 'New York City';
        
        $this->set_event_meta($post_id, '_event_location', $location);
        $this->assertEventHasMeta($post_id, '_event_location', $location);
    }

    /**
     * Test can set event time
     */
    public function test_can_set_event_time() {
        $post_id = $this->create_test_event();
        $time = '14:30';
        
        $this->set_event_meta($post_id, '_event_time', $time);
        $this->assertEventHasMeta($post_id, '_event_time', $time);
    }

    /**
     * Test can update event meta
     */
    public function test_can_update_event_meta() {
        $post_id = $this->create_test_event();
        
        update_post_meta($post_id, '_event_date', '2026-03-15');
        update_post_meta($post_id, '_event_date', '2026-04-20');
        
        $date = get_post_meta($post_id, '_event_date', true);
        $this->assertEquals('2026-04-20', $date);
    }

    /**
     * Test can delete event meta
     */
    public function test_can_delete_event_meta() {
        $post_id = $this->create_test_event();
        
        update_post_meta($post_id, '_event_location', 'NYC');
        delete_post_meta($post_id, '_event_location');
        
        $location = get_post_meta($post_id, '_event_location', true);
        $this->assertEmpty($location);
    }

    /**
     * Test default empty meta
     */
    public function test_empty_meta_by_default() {
        $post_id = $this->create_test_event();
        
        $date = get_post_meta($post_id, '_event_date', true);
        $location = get_post_meta($post_id, '_event_location', true);
        $time = get_post_meta($post_id, '_event_time', true);
        
        $this->assertEmpty($date);
        $this->assertEmpty($location);
        $this->assertEmpty($time);
    }

    /**
     * Test meta is not shared between posts
     */
    public function test_meta_isolation() {
        $post_id_1 = $this->create_test_event();
        $post_id_2 = $this->create_test_event();
        
        update_post_meta($post_id_1, '_event_location', 'NYC');
        update_post_meta($post_id_2, '_event_location', 'LA');
        
        $location_1 = get_post_meta($post_id_1, '_event_location', true);
        $location_2 = get_post_meta($post_id_2, '_event_location', true);
        
        $this->assertEquals('NYC', $location_1);
        $this->assertEquals('LA', $location_2);
    }

    /**
     * Test meta with special characters
     */
    public function test_meta_with_special_characters() {
        $post_id = $this->create_test_event();
        $location = "O'Reilly's Coffee Shop, 123 Main St. (Downtown)";
        
        update_post_meta($post_id, '_event_location', $location);
        $retrieved = get_post_meta($post_id, '_event_location', true);
        
        $this->assertEquals($location, $retrieved);
    }
}
