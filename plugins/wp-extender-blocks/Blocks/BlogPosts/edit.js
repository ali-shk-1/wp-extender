import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, RangeControl } from '@wordpress/components';
import { StandardAttributesPanel } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'blog-posts', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Blog Posts', 'wp-extender-blocks' ) }>
					<TextControl label={ __( 'Badge', 'wp-extender-blocks' ) } value={ attributes.badge || '' } onChange={ ( badge ) => setAttributes( { badge } ) } />
					<StandardAttributesPanel attributes={ attributes } setAttributes={ setAttributes } show={ { subtitle: false, description: false, button: false } } />
					<TextControl label={ __( 'See All Text', 'wp-extender-blocks' ) } value={ attributes.seeAllText || '' } onChange={ ( seeAllText ) => setAttributes( { seeAllText } ) } />
					<TextControl label={ __( 'See All URL', 'wp-extender-blocks' ) } value={ attributes.seeAllUrl || '' } onChange={ ( seeAllUrl ) => setAttributes( { seeAllUrl } ) } />
					<TextControl label={ __( 'Read More Text', 'wp-extender-blocks' ) } value={ attributes.readMoreText || '' } onChange={ ( readMoreText ) => setAttributes( { readMoreText } ) } />
					<RangeControl label={ __( 'Columns per row', 'wp-extender-blocks' ) } value={ attributes.columns || 3 } onChange={ ( columns ) => setAttributes( { columns } ) } min={ 1 } max={ 4 } />
					<RangeControl label={ __( 'Posts to show', 'wp-extender-blocks' ) } value={ attributes.perPage || 3 } onChange={ ( perPage ) => setAttributes( { perPage } ) } min={ 1 } max={ 12 } />
					<TextControl label={ __( 'Category slug (optional)', 'wp-extender-blocks' ) } value={ attributes.category || '' } onChange={ ( category ) => setAttributes( { category } ) } />
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-blog-posts__inner">
					<div className="wpext-blog-posts__header">
						<div className="wpext-blog-posts__header-left">
							{ attributes.badge && <span className="wpext-blog-posts__badge">{ attributes.badge }</span> }
							{ attributes.title && <h2 className="wpext-blog-posts__title">{ attributes.title }</h2> }
						</div>
						{ attributes.seeAllText && <span className="wpext-btn wpext-btn--outline">{ attributes.seeAllText }</span> }
					</div>
					<div className="wpext-blog-posts__grid" style={ { '--wpext-columns': attributes.columns || 3 } }>
						{ Array.from( { length: attributes.perPage || 3 } ).map( ( _, i ) => (
							<article key={ i } className="wpext-blog-posts__card">
								<div className="wpext-blog-posts__card-image wpext-blog-posts__card-image--placeholder">📝</div>
								<div className="wpext-blog-posts__card-body">
									<div className="wpext-blog-posts__card-meta">
										<span className="wpext-blog-posts__card-author">AUTHOR</span>
										<span className="wpext-blog-posts__card-date">JULY 8, 2026</span>
									</div>
									<h3 className="wpext-blog-posts__card-title">{ __( 'Blog post title preview', 'wp-extender-blocks' ) }</h3>
									<span className="wpext-btn wpext-btn--outline wpext-btn--sm">{ attributes.readMoreText || 'Read More' }</span>
								</div>
							</article>
						) ) }
					</div>
				</div>
			</section>
		</>
	);
}
