<?php
/**
 * Extended social link services.
 *
 * Adds custom social networks to the core Social Link block.
 * Single source of truth for both front-end rendering and editor variations.
 *
 * @package Social_Links_Block_Extended
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the list of extended social services (not in core).
 *
 * Add your custom networks here. Each service needs:
 * - slug: unique key (used as array key, avoid core slugs like facebook, instagram)
 * - name: display label
 * - icon: SVG markup (24x24, aria-hidden="true", focusable="false")
 *
 * @return array<string, array{name: string, icon: string}>
 */
function social_links_block_extended_get_services() {
	return [
		'substack'  => [
			'name' => _x( 'Substack', 'social link block variation name', 'social-links-block-extended' ),
			'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M22.539 8.242H1.46V5.406h21.08zM1.46 10.812V24L12 18.11L22.54 24V10.812zM22.54 0H1.46v2.836h21.08z"/></svg>',
		],
		'linktree'  => [
			'name' => _x( 'Linktree', 'social link block variation name', 'social-links-block-extended' ),
			'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="m13.736 5.853l4.005-4.117l2.325 2.38l-4.2 4.005h5.908v3.305h-5.937l4.229 4.108l-2.325 2.334l-5.74-5.769l-5.741 5.769l-2.325-2.325l4.229-4.108H2.226V8.121h5.909l-4.2-4.004l2.324-2.381l4.005 4.117V0h3.472zm-3.472 10.306h3.472V24h-3.472z"/></svg>',
		],
	];
}

/**
 * Filter block_core_social_link_get_services to add extended networks.
 *
 * @param array<string, array{name: string, icon: string}> $services_data Core services.
 * @return array<string, array{name: string, icon: string}>
 */
function social_links_block_extended_add_services( $services_data ) {
	$extended = social_links_block_extended_get_services();
	return array_merge( $services_data, $extended );
}
add_filter( 'block_core_social_link_get_services', 'social_links_block_extended_add_services', 10, 1 );
