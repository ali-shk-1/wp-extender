import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { StandardAttributesPanel, ImageControl } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const position = attributes.imagePosition || 'left';
	const vAlign = attributes.verticalAlign || 'center';

	const blockProps = useBlockProps( {
		className: `${ getWrapperClasses( 'image-content', attributes ) } wpext-image-content--image-${ position } wpext-image-content--align-${ vAlign }`,
		style: getWrapperStyles( attributes ),
	} );

	const media = (
		<div className="wpext-image-content__media">
			{ attributes.imageUrl ? (
				<img src={ attributes.imageUrl } alt={ attributes.imageAlt || '' } className="wpext-image-content__image" />
			) : (
				<div className="wpext-image-content__placeholder">{ __( 'Select image', 'wp-extender-blocks' ) }</div>
			) }
		</div>
	);

	const content = (
		<div className="wpext-image-content__content">
			{ attributes.subtitle && <p className="wpext-image-content__subtitle">{ attributes.subtitle }</p> }
			{ attributes.title && <h2 className="wpext-image-content__title">{ attributes.title }</h2> }
			{ attributes.description && <p className="wpext-image-content__description">{ attributes.description }</p> }
			<div className="wpext-image-content__actions">
				{ attributes.buttonText && (
					<span className="wpext-btn wpext-btn--primary">{ attributes.buttonText }</span>
				) }
				{ attributes.buttonTextSecondary && (
					<span className="wpext-btn wpext-btn--secondary">{ attributes.buttonTextSecondary }</span>
				) }
			</div>
		</div>
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Image + Content Settings', 'wp-extender-blocks' ) }>
					<SelectControl
						label={ __( 'Image Position', 'wp-extender-blocks' ) }
						value={ position }
						options={ [
							{ label: __( 'Left', 'wp-extender-blocks' ), value: 'left' },
							{ label: __( 'Right', 'wp-extender-blocks' ), value: 'right' },
						] }
						onChange={ ( imagePosition ) => setAttributes( { imagePosition } ) }
					/>
					<SelectControl
						label={ __( 'Vertical Alignment', 'wp-extender-blocks' ) }
						value={ vAlign }
						options={ [
							{ label: __( 'Center', 'wp-extender-blocks' ), value: 'center' },
							{ label: __( 'Top', 'wp-extender-blocks' ), value: 'top' },
							{ label: __( 'Bottom', 'wp-extender-blocks' ), value: 'bottom' },
						] }
						onChange={ ( verticalAlign ) => setAttributes( { verticalAlign } ) }
					/>
					<StandardAttributesPanel attributes={ attributes } setAttributes={ setAttributes } />
					<ImageControl
						label={ __( 'Image', 'wp-extender-blocks' ) }
						imageUrl={ attributes.imageUrl }
						imageId={ attributes.imageId }
						imageAlt={ attributes.imageAlt }
						onChange={ ( data ) => setAttributes( data ) }
					/>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-image-content__inner">
					{ position === 'left' ? (
						<>
							{ media }
							{ content }
						</>
					) : (
						<>
							{ content }
							{ media }
						</>
					) }
				</div>
			</section>
		</>
	);
}
