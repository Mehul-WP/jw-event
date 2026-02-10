/**
 * JW Events RSVP Frontend JavaScript
 * 
 * Handles RSVP form submission and AJAX interactions
 */

(function($) {
	'use strict';

	const JWEventsRSVP = {
		init: function() {
			this.bindEvents();
			this.loadRSVPCount();
		},

		bindEvents: function() {
			// RSVP form submission
			$(document).on('submit', '.jw-rsvp-form', (e) => {
				e.preventDefault();
				this.submitRSVP($(e.target));
			});

			// Status change
			$(document).on('change', '.jw-rsvp-status', (e) => {
				const form = $(e.target).closest('.jw-rsvp-form');
				const status = $(e.target).val();
				
				// Show/hide attendees field
				if (status === 'attending') {
					form.find('.jw-rsvp-attendees-field').slideDown();
				} else {
					form.find('.jw-rsvp-attendees-field').slideUp();
				}
			});
		},

		submitRSVP: function(form) {
			const eventId = form.data('event-id');
			const name = form.find('input[name="name"]').val();
			const email = form.find('input[name="email"]').val();
			const status = form.find('select[name="status"]').val();
			const attendees = form.find('input[name="attendees"]').val() || 1;

			// Validate
			if (!name || !email || !status) {
				this.showMessage(form, 'error', jwEventsRSVP.invalidFieldsMsg || 'Please fill in all required fields.');
				return;
			}

			if (!this.isValidEmail(email)) {
				this.showMessage(form, 'error', jwEventsRSVP.invalidEmailMsg || 'Please enter a valid email address.');
				return;
			}

			// Show loading state
			const btn = form.find('button[type="submit"]');
			const originalText = btn.text();
			btn.prop('disabled', true).text(jwEventsRSVP.submittingMsg || 'Submitting...');

			// Submit via AJAX
			$.ajax({
				url: jwEventsRSVP.ajaxUrl,
				type: 'POST',
				dataType: 'json',
				data: {
					action: 'jw_rsvp_submit',
					nonce: jwEventsRSVP.nonce,
					event_id: eventId,
					name: name,
					email: email,
					status: status,
					attendees: attendees,
				},
				success: (response) => {
					if (response.success) {
						this.showMessage(form, 'success', response.data.message || 'RSVP submitted successfully!');
						this.updateRSVPStatus(form, status);
						this.loadRSVPCount();
						
						// Reset form after delay
						setTimeout(() => {
							form[0].reset();
						}, 1500);
					} else {
						this.showMessage(form, 'error', response.data || 'An error occurred.');
					}
				},
				error: () => {
					this.showMessage(form, 'error', jwEventsRSVP.errorMsg || 'An error occurred while submitting your RSVP.');
				},
				complete: () => {
					btn.prop('disabled', false).text(originalText);
				},
			});
		},

		loadRSVPCount: function() {
			const eventId = $('.jw-rsvp-form').data('event-id');
			if (!eventId) return;

			$.ajax({
				url: jwEventsRSVP.ajaxUrl,
				type: 'POST',
				dataType: 'json',
				data: {
					action: 'jw_get_rsvp_count',
					nonce: jwEventsRSVP.nonce,
					event_id: eventId,
				},
				success: (response) => {
					if (response.success && response.data) {
						this.updateRSVPDisplay(response.data.data);
					}
				},
			});
		},

		updateRSVPDisplay: function(data) {
			const total = data.attending + data.not_attending + data.maybe;

			$('.jw-rsvp-count-attending').text(data.attending);
			$('.jw-rsvp-count-not-attending').text(data.not_attending);
			$('.jw-rsvp-count-maybe').text(data.maybe);
			$('.jw-rsvp-count-total').text(total);
			$('.jw-rsvp-total-attendees').text(data.total_attendees);
		},

		updateRSVPStatus: function(form, status) {
			const statusLabel = form.find('select[name="status"] option:selected').text();
			form.find('.jw-rsvp-current-status').html(statusLabel);
		},

		showMessage: function(form, type, message) {
			const messageEl = form.find('.jw-rsvp-message');
			if (messageEl.length === 0) {
				form.prepend(`<div class="jw-rsvp-message"></div>`);
			}

			const msg = form.find('.jw-rsvp-message');
			msg.removeClass('error success').addClass(type).text(message).fadeIn();

			// Auto-hide success messages
			if (type === 'success') {
				setTimeout(() => {
					msg.fadeOut();
				}, 5000);
			}
		},

		isValidEmail: function(email) {
			return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
		},
	};

	// Initialize when document is ready
	$(document).ready(() => {
		JWEventsRSVP.init();
	});

	// Expose to global scope
	window.JWEventsRSVP = JWEventsRSVP;

})(jQuery);
