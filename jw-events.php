<?php
/**
 * Plugin Name: JW Events Manager
 * Description: Custom Events plugin with CPT, REST API, RSVP, WP-CLI, and filters.
 * Version: 1.0.0
 * Author: Mehul L.
 * Text Domain: jw-events
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */

defined('ABSPATH') || exit;

define('JW_EVENTS_PATH', plugin_dir_path(__FILE__));
define('JW_EVENTS_URL', plugin_dir_url(__FILE__));

// Load text domain for translations
add_action('plugins_loaded', function () {
	load_plugin_textdomain('jw-events', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

require_once JW_EVENTS_PATH . 'includes/helpers.php';
require_once JW_EVENTS_PATH . 'includes/class-db.php';
require_once JW_EVENTS_PATH . 'includes/class-cpt.php';
require_once JW_EVENTS_PATH . 'includes/class-search-filter.php';
require_once JW_EVENTS_PATH . 'includes/class-shortcodes.php';
require_once JW_EVENTS_PATH . 'includes/class-block.php';
require_once JW_EVENTS_PATH . 'includes/class-taxonomy.php';
require_once JW_EVENTS_PATH . 'includes/class-meta-boxes.php';
require_once JW_EVENTS_PATH . 'includes/class-admin-columns.php';
require_once JW_EVENTS_PATH . 'includes/class-rest.php';
require_once JW_EVENTS_PATH . 'includes/class-rsvp.php';
require_once JW_EVENTS_PATH . 'includes/class-email-notifications.php';

if (defined('WP_CLI') && WP_CLI) {
	require_once JW_EVENTS_PATH . 'wp-cli/class-jw-events-cli.php';
}

// Include debug info page (only in admin)
if (is_admin()) {
	require_once JW_EVENTS_PATH . 'DEBUG_BLOCK_INFO.php';
}

// Enqueue block editor styles
add_action('enqueue_block_editor_assets', function () {
	wp_enqueue_style(
		'jw-events-block-editor-style',
		JW_EVENTS_URL . 'blocks/event-list/editor.css',
		[],
		'1.0.0'
	);
});

// Enqueue frontend styles
add_action('wp_enqueue_scripts', function () {
	if (
		is_singular('event') ||
		is_post_type_archive('event') ||
		(function_exists('has_block') && (has_block('jw-events/event-list') || has_shortcode(get_post()->post_content ?? '', 'jw_events')))
	) {
		wp_enqueue_style(
			'jw-events-style',
			JW_EVENTS_URL . 'assets/css/events.css',
			[],
			'1.0.0'
		);
	}
});

register_activation_hook(__FILE__, 'jw_events_activate');

function jw_events_activate() {
	// Create database tables
	require_once JW_EVENTS_PATH . 'includes/class-db.php';
	JW_Events_DB::create_tables();

	// Ensure CPT is registered before flushing
	require_once JW_EVENTS_PATH . 'includes/class-cpt.php';
	(new JW_Events_CPT())->register_cpt();
	flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, function () {
	flush_rewrite_rules();
});

register_uninstall_hook(__FILE__, 'jw_events_uninstall');

function jw_events_uninstall() {
	// Clean up database tables
	require_once JW_EVENTS_PATH . 'includes/class-db.php';
	JW_Events_DB::drop_tables();
}

add_filter('template_include', function ($template) {
	if (is_singular('event')) {
		$custom = JW_EVENTS_PATH . 'templates/single-event.php';
		return file_exists($custom) ? $custom : $template;
	}

	if (is_post_type_archive('event')) {
		$custom = JW_EVENTS_PATH . 'templates/archive-event.php';
		return file_exists($custom) ? $custom : $template;
	}

	return $template;
});