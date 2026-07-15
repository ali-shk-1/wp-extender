import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';
import { ColorPickerControl, SpacingControl } from '../../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'container', attributes ),
		style: {
			...getWrapperStyles( attributes ),
			'--wpext-container-width': `${ attributes.maxWidth || 1200 }px`,
		},
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Container Settings', 'wp-extender-blocks' ) }>
					<RangeControl
						label={ __( 'Max Width (px)', 'wp-extender-blocks' ) }
						value={ Number( attributes.maxWidth || 1200 ) }
						onChange={ ( maxWidth ) => setAttributes( { maxWidth: String( maxWidth ) } ) }
						min={ 600 }
						max={ 1600 }
						step={ 20 }
					/>
					<ColorPickerControl
						label={ __( 'Background Color', 'wp-extender-blocks' ) }
						value={ attributes.backgroundColor }
						onChange={ ( backgroundColor ) => setAttributes( { backgroundColor } ) }
					/>
					<SpacingControl
						label={ __( 'Padding', 'wp-extender-blocks' ) }
						value={ attributes.padding }
						onChange={ ( padding ) => setAttributes( { padding } ) }
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<div className="wpext-container__inner" style={ { maxWidth: `${ attributes.maxWidth || 1200 }px`, margin: '0 auto' } }>
					<InnerBlocks />
				</div>
			</div>
		</>
	);
}
