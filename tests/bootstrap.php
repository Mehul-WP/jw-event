<?php
/**
 * Bootstrap file for testing
 * 
 * Sets up WordPress testing environment
 * 
 * @package JW_Events
 */

// Get the WordPress test library
require_once getenv('WP_TESTS_DIR') . '/includes/functions.php';

// Load the plugin
function _manually_load_plugin() {
    require dirname(dirname(__FILE__)) . '/jw-events.php';
}
tests_add_filter('muplugins_loaded', '_manually_load_plugin');

// Start WordPress
require getenv('WP_TESTS_DIR') . '/includes/bootstrap.php';

// Plugin test case class
require_once dirname(__FILE__) . '/class-jw-events-test-case.php';
