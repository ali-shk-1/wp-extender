import { __ } from '@wordpress/i18n';
import { BaseControl, RangeControl } from '@wordpress/components';

export function SpacingControl( { label, value = {}, onChange } ) {
	const spacing = {
		top: value.top ?? '0',
		right: value.right ?? '0',
		bottom: value.bottom ?? '0',
		left: value.left ?? '0',
	};

	const update = ( key, val ) => onChange( { ...spacing, [ key ]: String( val ) } );

	return (
		<BaseControl label={ label }>
			<RangeControl
				label={ __( 'Top', 'wp-extender-blocks' ) }
				value={ Number( spacing.top ) }
				onChange={ ( v ) => update( 'top', v ) }
				min={ 0 }
				max={ 200 }
			/>
			<RangeControl
				label={ __( 'Right', 'wp-extender-blocks' ) }
				value={ Number( spacing.right ) }
				onChange={ ( v ) => update( 'right', v ) }
				min={ 0 }
				max={ 200 }
			/>
			<RangeControl
				label={ __( 'Bottom', 'wp-extender-blocks' ) }
				value={ Number( spacing.bottom ) }
				onChange={ ( v ) => update( 'bottom', v ) }
				min={ 0 }
				max={ 200 }
			/>
			<RangeControl
				label={ __( 'Left', 'wp-extender-blocks' ) }
				value={ Number( spacing.left ) }
				onChange={ ( v ) => update( 'left', v ) }
				min={ 0 }
				max={ 200 }
			/>
		</BaseControl>
	);
}
