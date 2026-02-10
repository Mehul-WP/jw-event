<?php
/**
 * Single Event Template
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
	the_post();

	$event_date     = get_post_meta(get_the_ID(), '_event_date', true);
	$event_location = get_post_meta(get_the_ID(), '_event_location', true);
	?>

	<main class="jw-event-single">
		<article <?php post_class(); ?>>

			<h1><?php the_title(); ?></h1>

			<?php if ($event_date || $event_location) : ?>
				<div class="jw-event-meta">
					<?php if ($event_date) : ?>
						<p>
							<strong><?php esc_html_e('Date:', 'jw-events'); ?></strong>
							<?php echo esc_html($event_date); ?>
						</p>
					<?php endif; ?>

					<?php if ($event_location) : ?>
						<p>
							<strong><?php esc_html_e('Location:', 'jw-events'); ?></strong>
							<?php echo esc_html($event_location); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="jw-event-content">
				<?php the_content(); ?>
			</div>

			<div class="jw-event-taxonomy">
				<?php
				$terms = get_the_terms(get_the_ID(), 'event_type');
				if (!empty($terms) && !is_wp_error($terms)) {
					echo '<p><strong>' . esc_html__('Event Type:', 'jw-events') . '</strong> ';
					echo esc_html(implode(', ', wp_list_pluck($terms, 'name')));
					echo '</p>';
				}
				?>
			</div>

		</article>
	</main>

<?php
endwhile;

get_footer();