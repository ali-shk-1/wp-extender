/**
 * Build wrapper inline styles from common attributes.
 *
 * @param {Object} attributes Block attributes.
 * @return {Object} React style object.
 */
export function getWrapperStyles( attributes ) {
	const styles = {};

	if ( attributes.backgroundColor ) {
		styles.backgroundColor = attributes.backgroundColor;
	}
	if ( attributes.textColor ) {
		styles.color = attributes.textColor;
	}
	if ( attributes.backgroundImageUrl ) {
		styles.backgroundImage = `url(${ attributes.backgroundImageUrl })`;
		styles.backgroundSize = 'cover';
		styles.backgroundPosition = 'center';
	}
	if ( attributes.padding ) {
		const p = attributes.padding;
		styles.padding = `${ p.top || 0 }px ${ p.right || 0 }px ${ p.bottom || 0 }px ${ p.left || 0 }px`;
	}
	if ( attributes.borderRadius ) {
		styles.borderRadius = `${ attributes.borderRadius }px`;
	}

	return styles;
}

/**
 * Get wrapper class names.
 *
 * @param {string} slug Block slug.
 * @param {Object} attributes Block attributes.
 * @return {string} Class names.
 */
export function getWrapperClasses( slug, attributes ) {
	const classes = [ 'wpext-block', `wpext-block--${ slug }` ];
	if ( attributes.align ) {
		classes.push( `wpext-align--${ attributes.align }` );
	}
	return classes.join( ' ' );
}
