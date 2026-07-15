import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import { StandardAttributesPanel, ImageControl, ColorPickerControl } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'dynamic-hero', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const accent = attributes.accentColor || '#9d68f8';

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Dynamic Hero Settings', 'wp-extender-blocks' ) }>
					<TextControl
						label={ __( 'Title', 'wp-extender-blocks' ) }
						value={ attributes.title || '' }
						onChange={ ( title ) => setAttributes( { title } ) }
					/>
					<TextControl
						label={ __( 'Highlighted Text', 'wp-extender-blocks' ) }
						value={ attributes.titleHighlight || '' }
						onChange={ ( titleHighlight ) => setAttributes( { titleHighlight } ) }
						help={ __( 'Shown in accent color after the title.', 'wp-extender-blocks' ) }
					/>
					<ColorPickerControl
						label={ __( 'Accent Color', 'wp-extender-blocks' ) }
						value={ accent }
						onChange={ ( accentColor ) => setAttributes( { accentColor } ) }
					/>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { title: false, subtitle: false } }
					/>
					<ImageControl
						label={ __( 'Right Image / Screenshot', 'wp-extender-blocks' ) }
						imageUrl={ attributes.imageUrl }
						imageId={ attributes.imageId }
						imageAlt={ attributes.imageAlt }
						onChange={ ( data ) => setAttributes( {
							imageUrl: data.imageUrl,
							imageId: data.imageId,
							imageAlt: data.imageAlt,
						} ) }
					/>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-dynamic-hero__inner">
					<div className="wpext-dynamic-hero__content">
						<h2 className="wpext-dynamic-hero__title">
							{ attributes.title && <span>{ attributes.title } </span> }
							{ attributes.titleHighlight && (
								<span className="wpext-dynamic-hero__highlight" style={ { color: accent } }>
									{ attributes.titleHighlight }
								</span>
							) }
						</h2>
						{ attributes.description && <p className="wpext-dynamic-hero__description">{ attributes.description }</p> }
						{ attributes.buttonText && (
							<a
								href={ attributes.buttonUrl || '#' }
								className="wpext-dynamic-hero__btn"
								style={ { backgroundColor: accent } }
							>
								{ attributes.buttonText } <span aria-hidden="true">›</span>
							</a>
						) }
					</div>
					<div className="wpext-dynamic-hero__visual">
						{ attributes.imageUrl ? (
							<img src={ attributes.imageUrl } alt={ attributes.imageAlt || '' } className="wpext-dynamic-hero__image" />
						) : (
							<div className="wpext-dynamic-hero__image-placeholder">{ __( 'Add screenshot', 'wp-extender-blocks' ) }</div>
						) }
					</div>
				</div>
			</section>
		</>
	);
}
