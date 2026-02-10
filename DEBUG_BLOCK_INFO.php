<?php
/**
 * Debug script to verify block registration
 * Access via: wp-admin/admin.php?page=jw-events-debug
 */

if (!defined('ABSPATH')) {
	exit;
}

// Add debug page to admin menu
add_action('admin_menu', function() {
	add_submenu_page(
		'edit.php?post_type=event',
		'JW Events Debug',
		'Debug Info',
		'manage_options',
		'jw-events-debug',
		'jw_events_debug_page'
	);
});

function jw_events_debug_page() {
	echo '<div class="wrap">';
	echo '<h1>JW Events Block Debug Information</h1>';

	echo '<h2>Block Registration Status:</h2>';
	echo '<pre>';

	// Check if block.json exists
	$block_json_path = JW_EVENTS_PATH . 'blocks/event-list/block.json';
	if (file_exists($block_json_path)) {
		echo "✓ block.json exists at: " . $block_json_path . "\n";
		$block_data = json_decode(file_get_contents($block_json_path), true);
		echo "  Block Name: " . $block_data['name'] . "\n";
		echo "  Block Title: " . $block_data['title'] . "\n";
	} else {
		echo "✗ block.json NOT FOUND at: " . $block_json_path . "\n";
	}

	// Check if build/index.js exists
	$build_js_path = JW_EVENTS_PATH . 'blocks/event-list/build/index.js';
	if (file_exists($build_js_path)) {
		echo "✓ build/index.js exists at: " . $build_js_path . "\n";
		echo "  File size: " . filesize($build_js_path) . " bytes\n";
	} else {
		echo "✗ build/index.js NOT FOUND at: " . $build_js_path . "\n";
	}

	// Check if editor.css exists
	$editor_css_path = JW_EVENTS_PATH . 'blocks/event-list/editor.css';
	if (file_exists($editor_css_path)) {
		echo "✓ editor.css exists at: " . $editor_css_path . "\n";
	} else {
		echo "✗ editor.css NOT FOUND at: " . $editor_css_path . "\n";
	}

	echo "\n";
	echo "Plugin Path: " . JW_EVENTS_PATH . "\n";
	echo "Plugin URL: " . JW_EVENTS_URL . "\n";

	echo "\n";
	echo "Registered Block Types:\n";
	$registry = WP_Block_Type_Registry::get_instance();
	if ($registry->is_registered('jw-events/event-list')) {
		echo "✓ jw-events/event-list is REGISTERED\n";
		$block = $registry->get_registered('jw-events/event-list');
		echo "  Editor Script: " . ($block->editor_script ?? 'N/A') . "\n";
		echo "  Editor Style: " . ($block->editor_style ?? 'N/A') . "\n";
	} else {
		echo "✗ jw-events/event-list is NOT REGISTERED\n";
	}

	echo '</pre>';

	echo '<h2>Next Steps:</h2>';
	echo '<ol>';
	echo '<li>Go to WordPress Editor (Add New Page)</li>';
	echo '<li>Click the "+" button to add a block</li>';
	echo '<li>Search for "Event List" or "jw-events"</li>';
	echo '<li>If the block appears, it has been successfully registered</li>';
	echo '</ol>';

	echo '</div>';
}
