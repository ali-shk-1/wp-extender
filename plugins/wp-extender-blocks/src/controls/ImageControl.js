import { __ } from '@wordpress/i18n';
import { BaseControl, Button, TextControl } from '@wordpress/components';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';

export function ImageControl( { label, imageUrl, imageId, imageAlt, onChange } ) {
	return (
		<BaseControl label={ label || __( 'Image', 'wp-extender-blocks' ) }>
			<MediaUploadCheck>
				<MediaUpload
					onSelect={ ( media ) =>
						onChange( {
							imageUrl: media.url,
							imageId: media.id,
							imageAlt: media.alt || '',
						} )
					}
					allowedTypes={ [ 'image' ] }
					value={ imageId }
					render={ ( { open } ) => (
						<div className="wpext-image-control">
							{ imageUrl && (
								<img src={ imageUrl } alt={ imageAlt } style={ { maxWidth: '100%', marginBottom: '8px' } } />
							) }
							<Button variant="secondary" onClick={ open }>
								{ imageUrl ? __( 'Replace Image', 'wp-extender-blocks' ) : __( 'Select Image', 'wp-extender-blocks' ) }
							</Button>
							{ imageUrl && (
								<Button
									variant="link"
									isDestructive
									onClick={ () => onChange( { imageUrl: '', imageId: 0, imageAlt: '' } ) }
								>
									{ __( 'Remove', 'wp-extender-blocks' ) }
								</Button>
							) }
						</div>
					) }
				/>
			</MediaUploadCheck>
			<TextControl
				label={ __( 'Alt Text', 'wp-extender-blocks' ) }
				value={ imageAlt || '' }
				onChange={ ( alt ) => onChange( { imageAlt: alt } ) }
			/>
		</BaseControl>
	);
}
