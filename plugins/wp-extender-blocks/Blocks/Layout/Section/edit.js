import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks, InspectorControls } from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import { StandardAttributesPanel } from '../../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../../src/helpers';

const TEMPLATE = [
	[ 'wpext/container', {}, [
		[ 'core/heading', { level: 2, placeholder: __( 'Section title', 'wp-extender-blocks' ) } ],
		[ 'core/paragraph', { placeholder: __( 'Add content…', 'wp-extender-blocks' ) } ],
	] ],
];

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'section', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Section Settings', 'wp-extender-blocks' ) }>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { button: false } }
					/>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-section__inner">
					<InnerBlocks template={ TEMPLATE } templateLock={ false } />
				</div>
			</section>
		</>
	);
}
