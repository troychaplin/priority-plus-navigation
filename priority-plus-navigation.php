<?php
/**
 * Plugin Name:       Priority Plus Navigation
 * Plugin URI:        https://github.com/troychaplin/priority-plus-nav-block
 * Description:       Keeps your navigation on one line by moving items that don't fit into a "More" dropdown. Includes a variation of the core Navigation block and a standalone Priority Nav Menu block for classic menus.
 * Version:           2.0.1
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Troy Chaplin
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       priority-plus-navigation
 *
 * @package PriorityPlusNavigation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Always include our bundled autoload when present. A site-level Composer
// autoloader may also know about this plugin, but its classmap can be stale
// (e.g. after the plugin is updated from wp-admin), so we cannot rely on it.
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	require_once __DIR__ . '/vendor/autoload.php';
}

if ( ! class_exists( PriorityPlusNavigation\Plugin_Paths::class ) ) {
	wp_trigger_error( 'Priority Plus Navigation: Composer autoload file not found. Please run `composer install`.', E_USER_ERROR );
	return;
}

// Initialize plugin modules.
( function () {
	// Create shared dependencies.
	$enqueues      = new PriorityPlusNavigation\Enqueues( __DIR__ . '/build' );
	$css_converter = new PriorityPlusNavigation\CSS_Converter();

	// Create block renderer with callback to enqueue frontend assets.
	$block_renderer = new PriorityPlusNavigation\Block_Renderer(
		$css_converter,
		array( $enqueues, 'enqueue_frontend_assets' )
	);

	// Standalone Priority Nav Menu block (classic WordPress nav menus).
	$menu_block = new PriorityPlusNavigation\Menu_Block( __DIR__ . '/build' );

	// Initialize all modules.
	$modules = array(
		$enqueues,
		$block_renderer,
		$menu_block,
	);

	foreach ( $modules as $module ) {
		if ( is_a( $module, PriorityPlusNavigation\Plugin_Module::class ) ) {
			$module->init();
		}
	}
} )();
