import { __ } from '@wordpress/i18n';
import { PanelBody, TextControl, TextareaControl } from '@wordpress/components';
import { ColorPickerControl } from './ColorPickerControl';
import { SpacingControl } from './SpacingControl';

export function StandardAttributesPanel( { attributes, setAttributes, show = {} } ) {
	const defaults = {
		title: true,
		subtitle: true,
		description: true,
		button: true,
		colors: true,
		spacing: true,
		...show,
	};

	return (
		<>
			{ defaults.title && (
				<TextControl
					label={ __( 'Title', 'wp-extender-blocks' ) }
					value={ attributes.title || '' }
					onChange={ ( title ) => setAttributes( { title } ) }
				/>
			) }
			{ defaults.subtitle && (
				<TextControl
					label={ __( 'Subtitle', 'wp-extender-blocks' ) }
					value={ attributes.subtitle || '' }
					onChange={ ( subtitle ) => setAttributes( { subtitle } ) }
				/>
			) }
			{ defaults.description && (
				<TextareaControl
					label={ __( 'Description', 'wp-extender-blocks' ) }
					value={ attributes.description || '' }
					onChange={ ( description ) => setAttributes( { description } ) }
				/>
			) }
			{ defaults.button && (
				<PanelBody title={ __( 'Button', 'wp-extender-blocks' ) } initialOpen={ false }>
					<TextControl
						label={ __( 'Button Text', 'wp-extender-blocks' ) }
						value={ attributes.buttonText || '' }
						onChange={ ( buttonText ) => setAttributes( { buttonText } ) }
					/>
					<TextControl
						label={ __( 'Button URL', 'wp-extender-blocks' ) }
						value={ attributes.buttonUrl || '' }
						onChange={ ( buttonUrl ) => setAttributes( { buttonUrl } ) }
					/>
					<TextControl
						label={ __( 'Secondary Button Text', 'wp-extender-blocks' ) }
						value={ attributes.buttonTextSecondary || '' }
						onChange={ ( buttonTextSecondary ) => setAttributes( { buttonTextSecondary } ) }
					/>
					<TextControl
						label={ __( 'Secondary Button URL', 'wp-extender-blocks' ) }
						value={ attributes.buttonUrlSecondary || '' }
						onChange={ ( buttonUrlSecondary ) => setAttributes( { buttonUrlSecondary } ) }
					/>
				</PanelBody>
			) }
			{ defaults.colors && (
				<PanelBody title={ __( 'Colors', 'wp-extender-blocks' ) } initialOpen={ false }>
					<ColorPickerControl
						label={ __( 'Background Color', 'wp-extender-blocks' ) }
						value={ attributes.backgroundColor }
						onChange={ ( backgroundColor ) => setAttributes( { backgroundColor } ) }
					/>
					<ColorPickerControl
						label={ __( 'Text Color', 'wp-extender-blocks' ) }
						value={ attributes.textColor }
						onChange={ ( textColor ) => setAttributes( { textColor } ) }
					/>
				</PanelBody>
			) }
			{ defaults.spacing && (
				<PanelBody title={ __( 'Spacing', 'wp-extender-blocks' ) } initialOpen={ false }>
					<SpacingControl
						label={ __( 'Padding', 'wp-extender-blocks' ) }
						value={ attributes.padding }
						onChange={ ( padding ) => setAttributes( { padding } ) }
					/>
				</PanelBody>
			) }
		</>
	);
}

export { ColorPickerControl } from './ColorPickerControl';
export { ImageControl } from './ImageControl';
export { SpacingControl } from './SpacingControl';
export { UrlControl } from './UrlControl';
