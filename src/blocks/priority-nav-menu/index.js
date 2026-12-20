/**
 * WordPress dependencies
 */
import { registerBlockType } from '@wordpress/blocks';
import { menu } from '@wordpress/icons';

/**
 * Internal dependencies
 */
import './style.scss';
import Edit from './edit';
import metadata from './block.json';

/**
 * Register the Priority Nav Menu block. It renders on the server, so there is
 * no `save` function.
 */
registerBlockType(metadata.name, {
	icon: menu,
	edit: Edit,
});
