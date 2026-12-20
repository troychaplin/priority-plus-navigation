/**
 * WordPress dependencies
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

/**
 * Matches the breakpoint used by the core/navigation variation
 * (`mobileBreakpoint` in src/config.js).
 */
const MOBILE_QUERY = '(max-width: 600px)';

const MORE_BUTTON = '.priority-plus-navigation-more-button';
const MEASURE_LIST = '.priority-plus-navigation-menu__list--measure';
const MAIN_LIST =
	':scope > .priority-plus-navigation-menu__list:not(.priority-plus-navigation-menu__list--measure)';

/**
 * Close the More dropdown and every submenu.
 *
 * @param {Object} context Root block context.
 */
const closeAll = (context) => {
	context.isBrowseOpen = false;
	context.openSubmenu = null;
	context.openNested = null;
};

/*
 * Item contexts inherit from the root context, and writes to inherited keys
 * (openSubmenu, openNested, isBrowseOpen) land on the root. Keep these getters
 * in sync with the derived state closures in Menu_Renderer::register_state().
 */
const { state } = store('priority-plus-navigation/priority-nav-menu', {
	state: {
		get isOverflowed() {
			const { index, visibleCount } = getContext();
			return index >= visibleCount;
		},
		get hasOverflow() {
			const { visibleCount, itemCount } = getContext();
			return visibleCount < itemCount;
		},
		get isBrowseVisible() {
			return getContext().isBrowseOpen && state.hasOverflow;
		},
		get isSubmenuOpen() {
			const { id, openSubmenu } = getContext();
			return !!id && openSubmenu === id;
		},
		get isNestedOpen() {
			const { nestedId, openNested } = getContext();
			return !!nestedId && openNested === nestedId;
		},
		// While nothing overflows the More button is a hidden "ghost" that is
		// only kept for measuring, so it leaves the tab order and the a11y tree.
		get browseAriaHidden() {
			return state.hasOverflow ? null : 'true';
		},
		get browseTabindex() {
			return state.hasOverflow ? null : '-1';
		},
		get browseExpanded() {
			return state.hasOverflow ? getContext().isBrowseOpen : null;
		},
	},
	actions: {
		toggleSubmenu() {
			const context = getContext();
			const isOpen = context.openSubmenu === context.id;
			context.isBrowseOpen = false;
			context.openNested = null;
			context.openSubmenu = isOpen ? null : context.id;
		},
		toggleBrowseItem() {
			const context = getContext();
			const isOpen = context.openSubmenu === context.id;
			context.openNested = null;
			context.openSubmenu = isOpen ? null : context.id;
		},
		toggleBrowse() {
			if (!state.hasOverflow) {
				return;
			}
			const context = getContext();
			context.openSubmenu = null;
			context.openNested = null;
			context.isBrowseOpen = !context.isBrowseOpen;
		},
		toggleNested() {
			const context = getContext();
			context.openNested =
				context.openNested === context.nestedId
					? null
					: context.nestedId;
		},
		closeOnOutsideClick(event) {
			const { ref } = getElement();
			if (!ref.contains(event.target)) {
				closeAll(getContext());
			}
		},
		closeOnEscape(event) {
			const context = getContext();
			if (
				event.key !== 'Escape' ||
				(!context.isBrowseOpen && context.openSubmenu === null)
			) {
				return;
			}

			// Return focus to the toggle that controls the open panel.
			const { ref } = getElement();
			const toggle = context.isBrowseOpen
				? ref.querySelector(MORE_BUTTON)
				: ref.querySelector(`${MAIN_LIST} [aria-expanded="true"]`);
			const hadFocus = ref.contains(ref.ownerDocument.activeElement);

			closeAll(context);

			if (hadFocus && toggle) {
				toggle.focus();
			}
		},
	},
	callbacks: {
		/**
		 * Measure the hidden copy of the top-level items and work out how many
		 * fit beside the More button.
		 *
		 * @return {(() => void)|undefined} Cleanup that disconnects the observers.
		 */
		init() {
			const { ref } = getElement();
			const measureList = ref.querySelector(MEASURE_LIST);
			const moreButton = ref.querySelector(MORE_BUTTON);

			if (!measureList || !moreButton) {
				return;
			}

			const context = getContext();
			const mediaQuery = window.matchMedia(MOBILE_QUERY);
			let frame = 0;
			let isDisposed = false;

			const recalc = () => {
				if (isDisposed) {
					return;
				}

				context.isMobile = mediaQuery.matches;

				if (context.mobileCollapse && context.isMobile) {
					context.visibleCount = 0;
					return;
				}

				const items = Array.from(measureList.children);
				const rootStyles = window.getComputedStyle(ref);
				const containerWidth =
					ref.clientWidth -
					(parseFloat(rootStyles.paddingLeft) || 0) -
					(parseFloat(rootStyles.paddingRight) || 0);
				const listLeft = measureList.getBoundingClientRect().left;
				const rightEdge = (item) =>
					item.getBoundingClientRect().right - listLeft;
				const lastItem = items[items.length - 1];

				if (!lastItem || rightEdge(lastItem) <= containerWidth) {
					context.visibleCount = context.itemCount;
					context.isBrowseOpen = false;
					return;
				}

				const gap = parseFloat(rootStyles.columnGap) || 0;
				const available =
					containerWidth -
					moreButton.getBoundingClientRect().width -
					gap;

				let count = 0;
				for (const item of items) {
					if (rightEdge(item) > available) {
						break;
					}
					count++;
				}

				context.visibleCount = count;
			};

			const schedule = () => {
				window.cancelAnimationFrame(frame);
				frame = window.requestAnimationFrame(recalc);
			};

			const resizeObserver = new window.ResizeObserver(schedule);
			resizeObserver.observe(ref);
			mediaQuery.addEventListener('change', schedule);

			// Web fonts change item widths without resizing the container.
			ref.ownerDocument.fonts?.ready.then(schedule);

			recalc();

			return () => {
				isDisposed = true;
				resizeObserver.disconnect();
				mediaQuery.removeEventListener('change', schedule);
				window.cancelAnimationFrame(frame);
			};
		},

		/**
		 * Lock page scroll while the full-width More dropdown is open on mobile.
		 *
		 * @return {(() => void)|undefined} Cleanup that restores scrolling.
		 */
		syncScrollLock() {
			const { isBrowseOpen, isMobile } = getContext();

			if (!isBrowseOpen || !isMobile || !state.hasOverflow) {
				return;
			}

			const { body } = getElement().ref.ownerDocument;
			body.style.overflow = 'hidden';

			return () => {
				body.style.overflow = '';
			};
		},
	},
});
