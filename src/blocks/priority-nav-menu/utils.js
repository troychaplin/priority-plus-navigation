/**
 * WordPress dependencies
 */
import { decodeEntities } from '@wordpress/html-entities';

/**
 * Convert REST menu item records into a nested `{ title, href, submenu }` tree,
 * keeping the same three levels the block renders on the server.
 *
 * @param {Array}  items    Menu item records from core-data (`root/menuItem`).
 * @param {number} maxDepth Number of levels to keep.
 * @return {Array} Nested `{ title, href, submenu }` items.
 */
export function buildMenuTree(items = [], maxDepth = 3) {
	const sorted = [...items].sort((a, b) => a.menu_order - b.menu_order);

	const branch = (parentId, depth) =>
		sorted
			.filter((item) => item.parent === parentId)
			.map((item) => {
				const submenu =
					depth < maxDepth ? branch(item.id, depth + 1) : [];

				return {
					id: item.id,
					title: decodeEntities(
						item.title?.rendered ?? item.title?.raw ?? ''
					),
					href: item.url,
					...(submenu.length ? { submenu } : {}),
				};
			});

	return branch(0, 1);
}
