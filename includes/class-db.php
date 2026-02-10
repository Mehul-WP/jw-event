<?php
/**
 * JW Events Database Setup
 * 
 * Creates and manages custom database tables for the plugin
 */

class JW_Events_DB {

	/**
	 * Create required database tables
	 */
	public static function create_tables() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		// RSVP table
		$rsvp_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}jw_events_rsvp (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
			event_id BIGINT(20) UNSIGNED NOT NULL,
			user_id BIGINT(20) UNSIGNED DEFAULT NULL,
			name VARCHAR(255) NOT NULL,
			email VARCHAR(100) NOT NULL,
			status VARCHAR(20) NOT NULL DEFAULT 'attending',
			attendees INT(11) DEFAULT 1,
			ip_address VARCHAR(45) DEFAULT NULL,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			KEY event_id (event_id),
			KEY user_id (user_id),
			KEY email (email),
			KEY status (status),
			UNIQUE KEY event_email (event_id, email)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta($rsvp_table);

		// Create indexes for better query performance
		self::create_indexes();
	}

	/**
	 * Create database indexes
	 */
	public static function create_indexes() {
		global $wpdb;

		$table = $wpdb->prefix . 'jw_events_rsvp';

		$indexes = [
			"event_id" => "ALTER TABLE {$table} ADD INDEX idx_event_id (event_id)",
			"status" => "ALTER TABLE {$table} ADD INDEX idx_status (status)",
			"created_at" => "ALTER TABLE {$table} ADD INDEX idx_created_at (created_at)",
		];

		foreach ($indexes as $name => $query) {
			// Check if index exists before creating
			$index_exists = $wpdb->get_var(
				"SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS 
				 WHERE TABLE_SCHEMA = '{$wpdb->dbname}' 
				 AND TABLE_NAME = '{$table}' 
				 AND INDEX_NAME = 'idx_" . $name . "'"
			);

			if (!$index_exists) {
				$wpdb->query($query);
			}
		}
	}

	/**
	 * Drop tables on plugin uninstall
	 */
	public static function drop_tables() {
		global $wpdb;

		$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}jw_events_rsvp");
	}

	/**
	 * Get table name
	 * 
	 * @param string $table
	 * @return string
	 */
	public static function get_table_name($table = 'rsvp') {
		global $wpdb;

		if ($table === 'rsvp') {
			return $wpdb->prefix . 'jw_events_rsvp';
		}

		return $wpdb->prefix . 'jw_events_' . $table;
	}
}
