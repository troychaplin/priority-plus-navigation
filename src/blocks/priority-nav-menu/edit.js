/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	Placeholder,
	SelectControl,
	Spinner,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { decodeEntities } from '@wordpress/html-entities';
import { menu as menuIcon } from '@wordpress/icons';

/**
 * Internal dependencies
 */
import { buildMenuTree } from './utils';
import { config } from '../../config';

/**
 * Map the layout control's justification values to flex values.
 */
const JUSTIFY_MAP = {
	left: 'flex-start',
	center: 'center',
	right: 'flex-end',
	'space-between': 'space-between',
};

/**
 * Stop preview links from navigating away from the editor.
 *
 * @param {Event} event Click event.
 */
const preventLinkNavigation = (event) => {
	if (event.target.closest('a')) {
		event.preventDefault();
	}
};

/**
 * Editor UI for the Priority Nav Menu block.
 *
 * The preview lists the top-level items in a clipped row followed by a static
 * More button, using the same classes as the frontend so the block's typography,
 * colors, spacing and justification controls are reflected as you edit. Overflow
 * is not measured in the editor; the frontend view script does that.
 *
 * @param {Object}   root0
 * @param {Object}   root0.attributes
 * @param {Function} root0.setAttributes
 * @return {Element} Element to render.
 */
export default function Edit({ attributes, setAttributes }) {
	const { menuLocation, menuId, moreLabel, mobileCollapse, layout } =
		attributes;

	const { locations, menus } = useSelect(
		(select) => ({
			locations: select(coreStore).getEntityRecords(
				'root',
				'menuLocation'
			),
			menus: select(coreStore).getEntityRecords('root', 'menu', {
				per_page: -1,
			}),
		}),
		[]
	);

	// A selected menu overrides the location, matching the server render.
	const location = locations?.find((item) => item.name === menuLocation);
	const resolvedMenuId = menuId || location?.menu || 0;

	const { menuItems, isResolving } = useSelect(
		(select) => {
			if (!resolvedMenuId) {
				return { menuItems: [], isResolving: false };
			}

			const query = { menus: resolvedMenuId, per_page: -1 };

			return {
				menuItems: select(coreStore).getEntityRecords(
					'root',
					'menuItem',
					query
				),
				isResolving: select(coreStore).isResolving('getEntityRecords', [
					'root',
					'menuItem',
					query,
				]),
			};
		},
		[resolvedMenuId]
	);

	const tree = buildMenuTree(menuItems ?? []);

	const locationOptions = [
		{
			label: __('Select a location', 'priority-plus-navigation'),
			value: '',
		},
		...(locations ?? []).map((item) => ({
			label: decodeEntities(item.description),
			value: item.name,
		})),
	];

	const menuOptions = [
		{
			label: __('Use the location’s menu', 'priority-plus-navigation'),
			value: 0,
		},
		...(menus ?? []).map((item) => ({
			label: decodeEntities(item.name),
			value: item.id,
		})),
	];

	const renderPreview = () => {
		if (isResolving) {
			return <Spinner />;
		}

		// Also covers a failed request (e.g. a user without permission to read
		// menus): records stay null, so show the placeholder instead of a spinner.
		if (!tree.length) {
			return (
				<Placeholder
					icon={menuIcon}
					label={__('Priority Nav Menu', 'priority-plus-navigation')}
					instructions={__(
						'Choose a menu location or a menu that has items in the block settings.',
						'priority-plus-navigation'
					)}
				/>
			);
		}

		return (
			<div
				className="priority-plus-navigation-menu__preview"
				style={{ justifyContent: JUSTIFY_MAP[layout?.justifyContent] }}
				onClickCapture={preventLinkNavigation}
			>
				<ul className="priority-plus-navigation-menu__list priority-plus-navigation-menu__list--preview">
					{tree.map((item) => (
						<li
							key={item.id}
							className="priority-plus-navigation-menu__item"
						>
							<a
								className="priority-plus-navigation-menu__link"
								href={item.href}
							>
								{item.title}
								{item.submenu && (
									<span
										className="priority-plus-navigation-menu__arrow"
										aria-hidden="true"
									/>
								)}
							</a>
						</li>
					))}
				</ul>
				<div className="priority-plus-navigation-more">
					<span className="priority-plus-navigation-more-button">
						<span className="priority-plus-navigation-more-label">
							{moreLabel ||
								__('More', 'priority-plus-navigation')}
						</span>
						<span
							className="priority-plus-navigation-icon"
							// Static, trusted markup shared with the frontend button.
							dangerouslySetInnerHTML={{
								__html: config.chevronIconSvg,
							}}
						/>
					</span>
				</div>
			</div>
		);
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={__('Menu', 'priority-plus-navigation')}>
					<SelectControl
						__next40pxDefaultSize
						label={__('Menu location', 'priority-plus-navigation')}
						value={menuLocation}
						options={locationOptions}
						onChange={(value) =>
							setAttributes({ menuLocation: value })
						}
					/>
					<SelectControl
						__next40pxDefaultSize
						label={__('Menu', 'priority-plus-navigation')}
						help={__(
							'Optional. Overrides the menu assigned to the location.',
							'priority-plus-navigation'
						)}
						value={menuId}
						options={menuOptions}
						onChange={(value) =>
							setAttributes({ menuId: Number(value) })
						}
					/>
				</PanelBody>
				<PanelBody title={__('Overflow', 'priority-plus-navigation')}>
					<TextControl
						__next40pxDefaultSize
						label={__('Toggle label', 'priority-plus-navigation')}
						value={moreLabel}
						onChange={(value) =>
							setAttributes({ moreLabel: value })
						}
					/>
					<ToggleControl
						label={__(
							'Collapse all items on mobile',
							'priority-plus-navigation'
						)}
						help={__(
							'Below 600px, every item moves into the dropdown.',
							'priority-plus-navigation'
						)}
						checked={mobileCollapse}
						onChange={(value) =>
							setAttributes({ mobileCollapse: value })
						}
					/>
				</PanelBody>
			</InspectorControls>

			<div {...useBlockProps()}>{renderPreview()}</div>
		</>
	);
}
