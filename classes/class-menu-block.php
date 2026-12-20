<?php
/**
 * Registers the Priority Nav Menu block.
 *
 * @package PriorityPlusNavigation
 */

namespace PriorityPlusNavigation;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Menu_Block
 *
 * Registers the standalone Priority Nav Menu block, which renders a classic
 * WordPress nav menu with Priority Plus overflow. Its assets are declared in the
 * block's block.json and built by wp-scripts into the build directory.
 *
 * @package PriorityPlusNavigation
 */
class Menu_Block extends Plugin_Module {

	/**
	 * Path resolver for build directory.
	 *
	 * @var Plugin_Paths
	 */
	private Plugin_Paths $build_dir;

	/**
	 * Setup the class.
	 *
	 * @param string $build_path Absolute path to the build directory for all assets.
	 */
	public function __construct( string $build_path ) {
		$this->build_dir = new Plugin_Paths( $build_path );
	}

	/**
	 * Initialize the module.
	 */
	public function init() {
		add_action( 'init', array( $this, 'register_block' ) );
	}

	/**
	 * Register the block from its built block.json.
	 *
	 * @return void
	 */
	public function register_block(): void {
		$block_dir = $this->build_dir->get_path( 'blocks/priority-nav-menu' );

		if ( ! file_exists( $block_dir . '/block.json' ) ) {
			return;
		}

		register_block_type( $block_dir );
	}
}
