import { __ } from '@wordpress/i18n';
import { TextControl } from '@wordpress/components';

export function UrlControl( { label, value, onChange } ) {
	return (
		<TextControl
			label={ label || __( 'URL', 'wp-extender-blocks' ) }
			value={ value || '' }
			onChange={ onChange }
			type="url"
			placeholder="https://"
		/>
	);
}
