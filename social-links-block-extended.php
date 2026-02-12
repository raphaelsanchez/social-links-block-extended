<?php
/**
 * Plugin Name: Social Links Block Extended
 * Plugin URI: https://github.com/raphaelsanchez/social-links-block-extended
 * Description: Extends the core Social Link block with additional social networks. Uses the block_core_social_link_get_services filter to add custom icons and names.
 * Version: 1.0.0
 * Requires at least: 6.9
 * Requires PHP: 8.0
 * Author: Raphael Sanchez
 * Author URI: https://raphaelsanchez.design
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: social-links-block-extended
 *
 * @package Social_Links_Block_Extended
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the extended services only if the core function exists (WordPress 6.9+).
 */
add_action( 'plugins_loaded', 'social_links_block_extended_init' );

/**
 * Initialize the plugin.
 */
function social_links_block_extended_init() {
	// Require WordPress 6.9+ for block_core_social_link_get_services filter.
	if ( ! function_exists( 'block_core_social_link_services' ) ) {
		return;
	}

	require_once __DIR__ . '/includes/services.php';

	add_action( 'enqueue_block_editor_assets', 'social_links_block_extended_editor_assets' );
	add_action( 'init', 'social_links_block_extended_register_block_styles', 20 );
}

/**
 * Registers additional block styles for extended social links.
 */
function social_links_block_extended_register_block_styles() {
	$style_path = plugin_dir_path( __FILE__ ) . 'build/style-index.css';
	if ( ! file_exists( $style_path ) ) {
		return;
	}

	wp_enqueue_block_style(
		'core/social-links',
		[
			'handle' => 'social-links-block-extended-style',
			'src'    => plugin_dir_url( __FILE__ ) . 'build/style-index.css',
			'path'   => $style_path,
			'ver'    => filemtime( $style_path ),
		]
	);
}

/**
 * Enqueue editor assets for custom social link icons.
 */
function social_links_block_extended_editor_assets() {
	$script_path = plugin_dir_path( __FILE__ ) . 'build/index.js';
	if ( ! file_exists( $script_path ) ) {
		return;
	}

	$asset_file = plugin_dir_path( __FILE__ ) . 'build/index.asset.php';
	$asset      = file_exists( $asset_file ) ? include $asset_file : [
		'dependencies' => [ 'wp-blocks', 'wp-element', 'wp-hooks' ],
		'version'      => filemtime( $script_path ),
	];

	wp_enqueue_script(
		'social-links-block-extended-editor',
		plugin_dir_url( __FILE__ ) . 'build/index.js',
		$asset['dependencies'],
		$asset['version'] ?? filemtime( $script_path ),
		true
	);

	wp_localize_script(
		'social-links-block-extended-editor',
		'socialLinksBlockExtended',
		[ 'services' => social_links_block_extended_get_services() ]
	);
}
