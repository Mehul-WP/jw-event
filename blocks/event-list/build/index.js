/**
 * JW Events - Event List Block
 * WordPress Block Editor Implementation
 */

(function() {
	'use strict';

	// Check if WordPress block objects exist
	if (!wp.blocks || !wp.blockEditor || !wp.components || !wp.data || !wp.i18n || !wp.element) {
		console.error('JW Events: Required WordPress dependencies not found');
		return;
	}

	const { registerBlockType } = wp.blocks;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, RangeControl, SelectControl } = wp.components;
	const { useSelect } = wp.data;
	const { __ } = wp.i18n;
	const el = wp.element.createElement;

	/**
	 * Edit component
	 */
	function EditComponent(props) {
		const { attributes, setAttributes } = props;
		const { limit = 6, type = '' } = attributes;
		const blockProps = useBlockProps({
			className: 'wp-block-jw-events-event-list',
		});

		// Fetch event types from taxonomy
		const eventTypes = useSelect((select) => {
			try {
				return select('core').getEntityRecords('taxonomy', 'event_type', { 
					per_page: -1,
				});
			} catch (error) {
				console.warn('JW Events: Could not load event types:', error);
				return [];
			}
		}, []);

		// Build event type options
		const eventTypeOptions = eventTypes && eventTypes.length > 0
			? [
				{ value: '', label: __('All Types', 'jw-events') },
				...eventTypes.map((t) => ({
					value: t.slug,
					label: t.name,
				})),
			]
			: [{ value: '', label: __('No types available', 'jw-events') }];

		// Render inspector panel
		const inspectorPanel = el(
			InspectorControls,
			{ key: 'inspector' },
			el(
				PanelBody,
				{
					title: __('Event List Settings', 'jw-events'),
					initialOpen: true,
				},
				el(RangeControl, {
					label: __('Number of Events to Display', 'jw-events'),
					value: limit,
					onChange: (value) => setAttributes({ limit: parseInt(value) }),
					min: 1,
					max: 50,
					step: 1,
				}),
				el(SelectControl, {
					label: __('Filter by Event Type', 'jw-events'),
					value: type,
					options: eventTypeOptions,
					onChange: (value) => setAttributes({ type: value }),
				})
			)
		);

		// Render block preview
		const blockPreview = el(
			'div',
			blockProps,
			el(
				'div',
				{ className: 'jw-events-editor-preview' },
				el('p', null, el('strong', null, '📅 ' + __('Event List', 'jw-events'))),
				el(
					'p',
					{ className: 'jw-events-editor-info' },
					__('Limit: ', 'jw-events'),
					el('code', null, String(limit))
				),
				type && el(
					'p',
					{ className: 'jw-events-editor-info' },
					__('Type: ', 'jw-events'),
					el('code', null, type)
				),
				el(
					'p',
					{ className: 'jw-events-editor-notice' },
					__('Events will display here on the frontend.', 'jw-events')
				)
			)
		);

		return el(
			wp.element.Fragment,
			null,
			inspectorPanel,
			blockPreview
		);
	}

	/**
	 * Save component (server-side rendering via PHP)
	 */
	function SaveComponent() {
		return null;
	}

	// Register block type
	registerBlockType('jw-events/event-list', {
		edit: EditComponent,
		save: SaveComponent,
	});

})();
