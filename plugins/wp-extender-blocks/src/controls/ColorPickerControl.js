import { __ } from '@wordpress/i18n';
import { BaseControl, ColorPalette } from '@wordpress/components';

const COLORS = [
	{ name: __( 'Primary', 'wp-extender-blocks' ), color: '#7c5cfc' },
	{ name: __( 'Primary Dark', 'wp-extender-blocks' ), color: '#720eec' },
	{ name: __( 'Secondary', 'wp-extender-blocks' ), color: '#720eec' },
	{ name: __( 'White', 'wp-extender-blocks' ), color: '#ffffff' },
	{ name: __( 'Gray 50', 'wp-extender-blocks' ), color: '#f9fafb' },
	{ name: __( 'Gray 800', 'wp-extender-blocks' ), color: '#1f2937' },
];

export function ColorPickerControl( { label, value, onChange } ) {
	return (
		<BaseControl label={ label }>
			<ColorPalette
				colors={ COLORS }
				value={ value }
				onChange={ onChange }
				disableCustomColors={ false }
			/>
		</BaseControl>
	);
}
