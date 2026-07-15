import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import { StandardAttributesPanel } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'cta', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'CTA Settings', 'wp-extender-blocks' ) }>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { subtitle: false } }
					/>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-cta__inner">
					{ attributes.title && <h2 className="wpext-cta__title">{ attributes.title }</h2> }
					{ attributes.description && <p className="wpext-cta__description">{ attributes.description }</p> }
					{ attributes.buttonText && (
						<span className="wpext-btn wpext-btn--white">{ attributes.buttonText }</span>
					) }
				</div>
			</section>
		</>
	);
}
