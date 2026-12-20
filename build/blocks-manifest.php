<?php
// This file is generated. Do not modify it manually.
return array(
	'priority-nav-menu' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'priority-plus-navigation/priority-nav-menu',
		'version' => '1.0.0',
		'title' => 'Priority Nav Menu',
		'category' => 'design',
		'description' => 'A classic WordPress nav menu that moves items that don\'t fit into a "More" dropdown.',
		'keywords' => array(
			'menu',
			'navigation',
			'priority',
			'nav menu'
		),
		'textdomain' => 'priority-plus-navigation',
		'attributes' => array(
			'menuLocation' => array(
				'type' => 'string',
				'default' => ''
			),
			'menuId' => array(
				'type' => 'number',
				'default' => 0
			),
			'moreLabel' => array(
				'type' => 'string',
				'default' => 'More'
			),
			'mobileCollapse' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'reusable' => false,
			'interactivity' => true,
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => false
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalFontFamily' => true,
				'__experimentalFontWeight' => true,
				'__experimentalFontStyle' => true,
				'__experimentalTextTransform' => true,
				'__experimentalLetterSpacing' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			),
			'layout' => array(
				'allowSwitching' => false,
				'allowInheriting' => false,
				'allowOrientation' => false,
				'allowVerticalAlignment' => false,
				'default' => array(
					'type' => 'flex',
					'flexWrap' => 'nowrap'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	)
);
