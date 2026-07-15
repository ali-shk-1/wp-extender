import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import { StandardAttributesPanel, ImageControl } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'hero', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Hero Settings', 'wp-extender-blocks' ) }>
					<TextControl
						label={ __( 'Badge', 'wp-extender-blocks' ) }
						value={ attributes.badge || '' }
						onChange={ ( badge ) => setAttributes( { badge } ) }
					/>
					<StandardAttributesPanel attributes={ attributes } setAttributes={ setAttributes } />
					<ImageControl
						imageUrl={ attributes.imageUrl }
						imageId={ attributes.imageId }
						imageAlt={ attributes.imageAlt }
						onChange={ ( data ) => setAttributes( data ) }
					/>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-hero__inner">
					<div className="wpext-hero__content">
						{ attributes.badge && <span className="wpext-hero__badge">{ attributes.badge }</span> }
						{ attributes.subtitle && <p className="wpext-hero__subtitle">{ attributes.subtitle }</p> }
						{ attributes.title && <h1 className="wpext-hero__title">{ attributes.title }</h1> }
						{ attributes.description && <p className="wpext-hero__description">{ attributes.description }</p> }
						<div className="wpext-hero__actions">
							{ attributes.buttonText && (
								<span className="wpext-btn wpext-btn--primary">{ attributes.buttonText }</span>
							) }
							{ attributes.buttonTextSecondary && (
								<span className="wpext-btn wpext-btn--secondary">{ attributes.buttonTextSecondary }</span>
							) }
						</div>
					</div>
					{ attributes.imageUrl && (
						<div className="wpext-hero__media">
							<img src={ attributes.imageUrl } alt={ attributes.imageAlt || '' } className="wpext-hero__image" />
						</div>
					) }
				</div>
			</section>
		</>
	);
}
