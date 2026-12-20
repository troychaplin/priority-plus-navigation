/**
 * DOM utility functions for PriorityNav
 */

/**
 * Collect the top-level navigation items of a list container.
 *
 * The Page List block renders a single `<ul class="wp-block-page-list">` as a
 * direct child of the navigation container instead of one `<li>` per page.
 * Treating that wrapper as one item would squeeze every page into a single
 * wrapping block and prevent pages from moving to the More dropdown one at a
 * time, so its pages are flattened into the item list.
 *
 * @param {HTMLElement} list - Navigation list container
 * @return {Array<HTMLElement>} Navigation items, in document order
 */
export function getNavItems(list) {
	return Array.from(list.children).flatMap((child) =>
		child.classList.contains('wp-block-page-list')
			? Array.from(child.children)
			: [child]
	);
}

/**
 * Check if an element is visible and has dimensions
 * @param {HTMLElement} element - Element to check
 * @return {boolean} True if element is visible
 */
export function isElementVisible(element) {
	if (!element) {
		return false;
	}

	const styles = window.getComputedStyle(element);
	const rect = element.getBoundingClientRect();

	return (
		styles.display !== 'none' &&
		styles.visibility !== 'hidden' &&
		rect.width > 0 &&
		rect.height > 0
	);
}

/**
 * Get the visible width of an element
 * @param {HTMLElement} element - Element to measure
 * @return {number} Width in pixels, or 0 if not visible
 */
export function getElementWidth(element) {
	if (!isElementVisible(element)) {
		return 0;
	}
	return element.getBoundingClientRect().width;
}

/**
 * Check if the navigation list is measurable (visible and has dimensions)
 * @param {HTMLElement} list - List element to check
 * @return {boolean} True if measurable
 */
export function isMeasurable(list) {
	return isElementVisible(list);
}

/**
 * Check if navigation is in hamburger/responsive mode
 * Returns true if the responsive overlay container exists and is active
 * @param {HTMLElement} responsiveContainer - Responsive container element
 * @return {boolean} True if in hamburger mode
 */
export function isInHamburgerMode(responsiveContainer) {
	// No responsive container means overlayMenu is 'never' - not in hamburger mode
	if (!responsiveContainer) {
		return false;
	}

	// WordPress uses the 'is-menu-open' class to indicate when hamburger is active
	// Check for this class first
	const hasMenuOpenClass =
		responsiveContainer.classList.contains('is-menu-open') ||
		responsiveContainer.classList.contains('has-modal-open');

	// If menu is open, we're in hamburger mode
	if (hasMenuOpenClass) {
		return true;
	}

	// If no 'is-menu-open' class, we're in desktop mode (even if container exists)
	return false;
}
