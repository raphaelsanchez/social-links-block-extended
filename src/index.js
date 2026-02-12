/**
 * Registers extended social link variations with React-rendered SVG icons.
 */

import { registerBlockVariation } from '@wordpress/blocks';
import domReady from '@wordpress/dom-ready';
import { createElement } from '@wordpress/element';
import './style.scss';

/**
 * Parses an SVG string and extracts attributes + inner content.
 *
 * @param {string} svgString - Full SVG markup.
 * @return {Object|null} Parsed { attrs, innerHTML } or null.
 */
function parseSvg( svgString ) {
	const match = svgString.match( /<svg([^>]*)>([\s\S]*)<\/svg>/i );
	if ( ! match ) {
		return null;
	}
	const attrsStr = match[ 1 ];
	const innerHTML = match[ 2 ].trim();
	const attrs = {
		width: 24,
		height: 24,
		viewBox: '0 0 24 24',
		fill: 'currentColor',
		'aria-hidden': true,
		focusable: false,
	};
	const viewBoxMatch = attrsStr.match( /viewBox\s*=\s*["']([^"']+)["']/i );
	if ( viewBoxMatch ) {
		attrs.viewBox = viewBoxMatch[ 1 ];
	}
	return { attrs, innerHTML };
}

/**
 * Creates a React element that renders an SVG string directly (no wrapper).
 *
 * @param {string} svgString - Full SVG markup.
 * @return {Function} Component that renders the SVG.
 */
function createSvgIcon( svgString ) {
	const parsed = parseSvg( svgString );
	if ( ! parsed ) {
		return function FallbackIcon() {
			return createElement( 'svg', {
				width: 24,
				height: 24,
				viewBox: '0 0 24 24',
			} );
		};
	}
	const { attrs, innerHTML } = parsed;
	return function SvgIcon() {
		return createElement( 'svg', {
			...attrs,
			dangerouslySetInnerHTML: { __html: innerHTML },
		} );
	};
}

domReady( () => {
	const services = window.socialLinksBlockExtended?.services || {};
	if ( Object.keys( services ).length === 0 ) {
		return;
	}

	Object.entries( services ).forEach( ( [ slug, service ] ) => {
		if ( ! service?.name || ! service?.icon ) {
			return;
		}

		registerBlockVariation( 'core/social-link', {
			name: slug,
			title: service.name,
			attributes: { service: slug },
			icon: createSvgIcon( service.icon ),
			isActive: [ 'service' ],
		} );
	} );
} );
