/**
 * Elephanta Review Slider – block editor script (no build step required).
 *
 * @package Elephanta\ReviewSlider
 */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var settingsUrl = ( window.elrsBlock && window.elrsBlock.settingsUrl ) || '';

	function EmptyPlaceholder() {
		return el(
			components.Placeholder,
			{
				icon: 'star-filled',
				label: __( 'Review Slider for Google Reviews', 'elephanta-review-slider-for-google-reviews' ),
				instructions: __( 'Your Google reviews will appear here after you add your API key and Place ID in the plugin settings.', 'elephanta-review-slider-for-google-reviews' ),
			},
			settingsUrl ? el( components.ExternalLink, { href: settingsUrl }, __( 'Open settings', 'elephanta-review-slider-for-google-reviews' ) ) : null
		);
	}

	blocks.registerBlockType( 'elephanta/review-slider', {
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps();

			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Review source', 'elephanta-review-slider-for-google-reviews' ) },
						el( components.TextControl, {
							label: __( 'Place ID (optional)', 'elephanta-review-slider-for-google-reviews' ),
							help: __( 'Leave empty to use the Place ID from the plugin settings.', 'elephanta-review-slider-for-google-reviews' ),
							value: props.attributes.placeId,
							onChange: function ( value ) {
								props.setAttributes( { placeId: value } );
							},
						} ),
						settingsUrl ? el( 'p', null, el( components.ExternalLink, { href: settingsUrl }, __( 'Design and slider settings', 'elephanta-review-slider-for-google-reviews' ) ) ) : null
					)
				),
				el(
					'div',
					blockProps,
					el( serverSideRender, {
						block: 'elephanta/review-slider',
						attributes: props.attributes,
						EmptyResponsePlaceholder: EmptyPlaceholder,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
}(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender,
	window.wp.i18n
) );
