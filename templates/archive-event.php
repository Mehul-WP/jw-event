<?php
/**
 * Event Archive Template
 */

defined('ABSPATH') || exit;

get_header();
?>

<main class="jw-event-archive">

	<header class="jw-event-archive-header">
		<h1><?php esc_html_e('Events', 'jw-events'); ?></h1>
	</header>

	<?php if (have_posts()) : ?>
		<ul class="jw-event-list">
			<?php
			while (have_posts()) :
				the_post();

				$event_date = get_post_meta(get_the_ID(), '_event_date', true);
				?>
				<li <?php post_class('jw-event-item'); ?>>
					<h2>
						<a href="<?php the_permalink(); ?>">
							<?php the_title(); ?>
						</a>
					</h2>

					<?php if ($event_date) : ?>
						<p class="jw-event-date">
							<?php echo esc_html($event_date); ?>
						</p>
					<?php endif; ?>

					<div class="jw-event-excerpt">
						<?php the_excerpt(); ?>
					</div>
				</li>
			<?php endwhile; ?>
		</ul>

		<?php the_posts_pagination(); ?>

	<?php else : ?>
		<p><?php esc_html_e('No events found.', 'jw-events'); ?></p>
	<?php endif; ?>

</main>

<?php
get_footer();