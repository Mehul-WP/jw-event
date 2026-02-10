/**
 * JW Events - Event List Block
 */

const { registerBlockType } = wp.blocks;
const { InspectorControls } = wp.blockEditor;
const { PanelBody, RangeControl, SelectControl } = wp.components;
const { useSelect } = wp.data;
const { __ } = wp.i18n;

registerBlockType('jw-events/event-list', {
	edit: function(props) {
		const { attributes, setAttributes } = props;
		const { limit, type } = attributes;

		// Get event types from taxonomy
		const eventTypes = useSelect((select) => {
			return select('core').getEntityRecords('taxonomy', 'event_type');
		});

		const eventTypeOptions = eventTypes
			? [
				{ value: '', label: __('All Types', 'jw-events') },
				...eventTypes.map((t) => ({
					value: t.slug,
					label: t.name,
				})),
			]
			: [{ value: '', label: __('All Types', 'jw-events') }];

		return (
			<>
				<InspectorControls>
					<PanelBody title={__('Event List Settings', 'jw-events')}>
						<RangeControl
							label={__('Number of Events', 'jw-events')}
							value={limit}
							onChange={(value) => setAttributes({ limit: value })}
							min={1}
							max={50}
						/>
						<SelectControl
							label={__('Filter by Event Type', 'jw-events')}
							value={type}
							options={eventTypeOptions}
							onChange={(value) => setAttributes({ type: value })}
						/>
					</PanelBody>
				</InspectorControls>

				<div className="wp-block-jw-events-event-list">
					<div className="jw-events-editor-preview">
						<p>
							<strong>{__('Event List', 'jw-events')}</strong>
						</p>
						<p className="jw-events-editor-info">
							{__('Limit: ', 'jw-events')}
							<code>{limit}</code>
						</p>
						{type && (
							<p className="jw-events-editor-info">
								{__('Type: ', 'jw-events')}
								<code>{type}</code>
							</p>
						)}
						<p className="jw-events-editor-notice">
							{__('This block will display your events on the frontend.', 'jw-events')}
						</p>
					</div>
				</div>
			</>
		);
	},

	save: function() {
		// Server-side rendering is handled by block.json render callback
		return null;
	},
});
