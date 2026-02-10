<?php
/**
 * JW Events Block Status Check
 * 
 * Usage: Add to a page template or access via admin to verify block setup
 * 
 * Add this line to a test page or template:
 * require_once('/path/to/jw-events/debug/block-status.php');
 */

// Only show to administrators
if (!current_user_can('manage_options')) {
    die('Only administrators can view this.');
}

echo '<div style="font-family: monospace; background: #f5f5f5; padding: 20px; margin: 20px 0; border: 1px solid #ddd;">';
echo '<h2>JW Events Block Status Check</h2>';

// 1. Check file existence
echo '<h3>1. File Existence Check</h3>';
$files_to_check = [
    'Plugin Main' => JW_EVENTS_PATH . 'jw-events.php',
    'Block Class' => JW_EVENTS_PATH . 'includes/class-block.php',
    'block.json' => JW_EVENTS_PATH . 'blocks/event-list/block.json',
    'Editor JS' => JW_EVENTS_PATH . 'blocks/event-list/build/index.js',
    'Editor CSS' => JW_EVENTS_PATH . 'blocks/event-list/editor.css',
];

foreach ($files_to_check as $name => $path) {
    $exists = file_exists($path);
    $status = $exists ? '✓ EXISTS' : '✗ MISSING';
    $color = $exists ? 'green' : 'red';
    echo "<p><span style=\"color: $color;\">$status</span> - $name</p>";
    echo "<small>$path</small><br><br>";
}

// 2. Check block.json validity
echo '<h3>2. block.json Validity Check</h3>';
$block_json_path = JW_EVENTS_PATH . 'blocks/event-list/block.json';
if (file_exists($block_json_path)) {
    $json_content = file_get_contents($block_json_path);
    $block_config = json_decode($json_content, true);
    
    if (json_last_error() === JSON_ERROR_NONE) {
        echo '<p style="color: green;">✓ Valid JSON</p>';
        echo '<pre>' . json_encode($block_config, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
    } else {
        echo '<p style="color: red;">✗ Invalid JSON: ' . json_last_error_msg() . '</p>';
        echo '<pre>' . htmlspecialchars($json_content) . '</pre>';
    }
} else {
    echo '<p style="color: red;">✗ block.json not found</p>';
}

// 3. Check if block is registered
echo '<h3>3. Block Registration Status</h3>';
$registry = WP_Block_Type_Registry::get_instance();
$block = $registry->get_registered('jw-events/event-list');

if ($block) {
    echo '<p style="color: green;">✓ Block is registered</p>';
    echo '<p><strong>Block Name:</strong> ' . $block->name . '</p>';
    echo '<p><strong>Render Callback:</strong> ' . (isset($block->render_callback) ? 'Yes' : 'No') . '</p>';
    if ($block->render_callback) {
        echo '<small>Callback: ' . gettype($block->render_callback) . '</small><br>';
    }
} else {
    echo '<p style="color: red;">✗ Block is NOT registered</p>';
    echo '<p><strong>Available blocks:</strong></p>';
    $blocks = $registry->get_registered();
    if (!empty($blocks)) {
        echo '<ul>';
        foreach ($blocks as $b) {
            echo '<li>' . $b->name . '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>No blocks registered at all!</p>';
    }
}

// 4. Check event posts exist
echo '<h3>4. Event Posts Check</h3>';
$event_count = wp_count_posts('event');
if ($event_count && ($event_count->publish > 0 || $event_count->draft > 0)) {
    echo '<p style="color: green;">✓ Event posts exist</p>';
    echo '<ul>';
    echo '<li>Published: ' . ($event_count->publish ?? 0) . '</li>';
    echo '<li>Draft: ' . ($event_count->draft ?? 0) . '</li>';
    echo '<li>Total: ' . ($event_count->trash + ($event_count->publish ?? 0) + ($event_count->draft ?? 0)) . '</li>';
    echo '</ul>';
} else {
    echo '<p style="color: orange;">⚠ No event posts found</p>';
    echo '<p>You need to create at least one event for the block to display content.</p>';
}

// 5. Check REST API
echo '<h3>5. REST API Check</h3>';
$rest_base = get_post_type_object('event')->rest_base ?? 'events';
echo '<p>Event REST base: <code>' . $rest_base . '</code></p>';
echo '<p>Test endpoint: <code>/wp-json/jw-events/v1/events</code></p>';

// 6. Check permissions
echo '<h3>6. WordPress Capabilities</h3>';
echo '<ul>';
echo '<li>Edit Posts: ' . (current_user_can('edit_posts') ? '✓ Yes' : '✗ No') . '</li>';
echo '<li>Manage Options: ' . (current_user_can('manage_options') ? '✓ Yes' : '✗ No') . '</li>';
echo '<li>Edit Others Posts: ' . (current_user_can('edit_others_posts') ? '✓ Yes' : '✗ No') . '</li>';
echo '</ul>';

// 7. Check PHP errors
echo '<h3>7. Recent Errors</h3>';
$debug_log = WP_CONTENT_DIR . '/debug.log';
if (file_exists($debug_log)) {
    $lines = file($debug_log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $recent = array_slice($lines, -20);
    
    $jw_errors = array_filter($recent, function($line) {
        return stripos($line, 'jw') !== false || stripos($line, 'block') !== false;
    });
    
    if (!empty($jw_errors)) {
        echo '<p style="color: orange;">⚠ Found JW Events related errors:</p>';
        echo '<pre>' . htmlspecialchars(implode("\n", $jw_errors)) . '</pre>';
    } else {
        echo '<p style="color: green;">✓ No JW Events errors in debug log</p>';
    }
} else {
    echo '<p>Debug log not found. Enable WP_DEBUG_LOG in wp-config.php to see errors.</p>';
}

// 8. Browser cache warning
echo '<h3>8. Cache Notes</h3>';
echo '<p>If you made changes:</p>';
echo '<ul>';
echo '<li>Clear WordPress cache: <code>wp_cache_flush()</code></li>';
echo '<li>Clear browser cache: <strong>Ctrl + Shift + Delete</strong></li>';
echo '<li>Deactivate caching plugins temporarily</li>';
echo '<li>Refresh page: <strong>Ctrl + F5</strong> (hard refresh)</li>';
echo '</ul>';

echo '</div>';

// Optional: Provide a reset function
if (isset($_GET['jw_reset_block'])) {
    if (wp_verify_nonce($_GET['nonce'] ?? '', 'jw_reset')) {
        wp_cache_flush();
        echo '<p style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb;">Cache cleared successfully!</p>';
    }
}
?>
