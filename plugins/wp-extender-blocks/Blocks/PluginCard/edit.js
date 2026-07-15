import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, RangeControl } from '@wordpress/components';
import { ImageControl, ColorPickerControl, SpacingControl } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'plugin-card', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const name = attributes.pluginName || attributes.title || '';

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Plugin Card Settings', 'wp-extender-blocks' ) }>
					<TextControl
						label={ __( 'Plugin Name', 'wp-extender-blocks' ) }
						value={ attributes.pluginName || '' }
						onChange={ ( pluginName ) => setAttributes( { pluginName } ) }
					/>
					<TextControl
						label={ __( 'Description', 'wp-extender-blocks' ) }
						value={ attributes.description || '' }
						onChange={ ( description ) => setAttributes( { description } ) }
					/>
					<TextControl
						label={ __( 'Version', 'wp-extender-blocks' ) }
						value={ attributes.version || '' }
						onChange={ ( version ) => setAttributes( { version } ) }
					/>
					<TextControl
						label={ __( 'Category', 'wp-extender-blocks' ) }
						value={ attributes.category || '' }
						onChange={ ( category ) => setAttributes( { category } ) }
					/>
					<TextControl
						label={ __( 'Price', 'wp-extender-blocks' ) }
						value={ attributes.price || '' }
						onChange={ ( price ) => setAttributes( { price } ) }
					/>
					<RangeControl
						label={ __( 'Rating', 'wp-extender-blocks' ) }
						value={ attributes.rating || 5 }
						onChange={ ( rating ) => setAttributes( { rating } ) }
						min={ 0 }
						max={ 5 }
					/>
					<TextControl
						label={ __( 'Download URL', 'wp-extender-blocks' ) }
						value={ attributes.downloadUrl || '' }
						onChange={ ( downloadUrl ) => setAttributes( { downloadUrl } ) }
					/>
					<TextControl
						label={ __( 'Button Text', 'wp-extender-blocks' ) }
						value={ attributes.buttonText || '' }
						onChange={ ( buttonText ) => setAttributes( { buttonText } ) }
					/>
					<ImageControl
						imageUrl={ attributes.imageUrl }
						imageId={ attributes.imageId }
						imageAlt={ name }
						onChange={ ( data ) => setAttributes( data ) }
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

			<article { ...blockProps }>
				<div className="wpext-plugin-card__inner">
					<div className="wpext-plugin-card__icon wpext-plugin-card__icon--placeholder">
						{ attributes.imageUrl ? (
							<img src={ attributes.imageUrl } alt={ name } />
						) : (
							<span>🔌</span>
						) }
					</div>
					<div className="wpext-plugin-card__meta">
						{ attributes.category && <span className="wpext-plugin-card__category">{ attributes.category }</span> }
						{ attributes.version && <span className="wpext-plugin-card__version">v{ attributes.version }</span> }
					</div>
					{ name && <h3 className="wpext-plugin-card__title">{ name }</h3> }
					{ attributes.description && <p className="wpext-plugin-card__description">{ attributes.description }</p> }
					<div className="wpext-plugin-card__rating">
						{ Array.from( { length: 5 }, ( _, i ) => (
							<span key={ i } className={ `wpext-plugin-card__star${ i < ( attributes.rating || 5 ) ? ' is-filled' : '' }` }>★</span>
						) ) }
					</div>
					<div className="wpext-plugin-card__footer">
						{ attributes.price && <span className="wpext-plugin-card__price">{ attributes.price }</span> }
						{ attributes.buttonText && <span className="wpext-btn wpext-btn--primary">{ attributes.buttonText }</span> }
					</div>
				</div>
			</article>
		</>
	);
}
