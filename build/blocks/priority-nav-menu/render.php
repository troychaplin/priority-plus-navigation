<?php
/**
 * Server-side rendering of the Priority Nav Menu block.
 *
 * @var array $attributes Block attributes.
 *
 * @package PriorityPlusNavigation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Escaped inside Menu_Renderer::render().
echo PriorityPlusNavigation\Menu_Renderer::render( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
