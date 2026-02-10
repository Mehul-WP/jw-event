/**
 * JW Events - Search and Filter JavaScript
 */

(function($) {
	'use strict';

	var JWEventsFilter = {
		init: function() {
			this.bindEvents();
		},

		bindEvents: function() {
			var self = this;

			// Form submission
			$(document).on('submit', '.jw-events-filter-form', function(e) {
				e.preventDefault();
				self.filterEvents($(this));
			});

			// Real-time filtering on input/select change
			$(document).on('change', '.jw-events-filter-form .jw-filter-field input, .jw-events-filter-form .jw-filter-field select', function() {
				// Optional: Auto-submit on change
				// $(this).closest('.jw-events-filter-form').submit();
			});

			// Search input with debounce
			$(document).on('keyup', '.jw-events-filter-form input[name="jw_search"]', function() {
				self.debounceSearch($(this));
			});
		},

		debounceSearch: function($input) {
			clearTimeout($input.data('search-timeout'));
			var timeout = setTimeout(function() {
				// Auto-search on type (optional - commented out by default)
				// $input.closest('.jw-events-filter-form').submit();
			}, 500);
			$input.data('search-timeout', timeout);
		},

		filterEvents: function($form) {
			var self = this;
			var $container = $form.next('.jw-events-block, .jw-events-shortcode');

			if (!$container.length) {
				$container = $form.closest('.jw-events-container').find('.jw-events-block, .jw-events-shortcode');
			}

			var params = {
				action: 'jw_events_filter',
				nonce: jwEventsFilter.nonce,
				search: $form.find('input[name="jw_search"]').val(),
				type: $form.find('select[name="jw_type"]').val(),
				location: $form.find('select[name="jw_location"]').val(),
				date_from: $form.find('input[name="jw_date_from"]').val(),
				date_to: $form.find('input[name="jw_date_to"]').val(),
				limit: $form.data('limit') || 6,
				orderby: $form.data('orderby') || 'date',
				order: $form.data('order') || 'DESC',
			};

			// Show loading state
			$container.addClass('jw-events-loading');
			$container.fadeTo(0.3, 0.3);

			$.ajax({
				type: 'POST',
				url: jwEventsFilter.ajaxurl,
				data: params,
				success: function(response) {
					if (response.success) {
						$container.html(response.data.html);
						$container.fadeTo(0.3, 1);

						// Trigger custom event for additional functionality
						$(document).trigger('jw_events_filtered', [response.data]);

						// Scroll to results
						$('html, body').animate({
							scrollTop: $container.offset().top - 100
						}, 500);
					}
				},
				error: function(xhr, status, error) {
					console.error('Filter error:', error);
					$container.html('<p class="jw-error">' + jwEventsFilter.errorMessage + '</p>');
				},
				complete: function() {
					$container.removeClass('jw-events-loading');
				}
			});
		}
	};

	// Initialize on document ready
	$(document).ready(function() {
		JWEventsFilter.init();
	});

	// Export for external use
	window.JWEventsFilter = JWEventsFilter;

})(jQuery);
