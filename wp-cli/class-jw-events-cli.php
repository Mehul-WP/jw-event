<?php
class JW_Events_CLI {

	/**
	 * Generate sample events.
	 *
	 * ## OPTIONS
	 * [--count=<number>]
	 */
	public function generate($args, $assoc_args) {
		$count = $assoc_args['count'] ?? 5;

		for ($i = 0; $i < $count; $i++) {
			wp_insert_post([
				'post_type' => 'event',
				'post_title' => 'Sample Event ' . ($i + 1),
				'post_status' => 'publish',
			]);
		}

		\WP_CLI::success('Sample events generated.');
	}
}

\WP_CLI::add_command('jw-events', 'JW_Events_CLI');