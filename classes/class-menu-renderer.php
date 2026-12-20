<?php
/**
 * Server-side rendering for the Priority Nav Menu block.
 *
 * @package PriorityPlusNavigation
 */

namespace PriorityPlusNavigation;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Menu_Renderer
 *
 * Renders a classic nav menu (theme location or a specific menu) with Priority
 * Plus overflow. The menu is rendered three times: a hidden measure list, the
 * visible row, and the overflow dropdown. The view script only updates
 * `visibleCount`; every visibility change falls out of the directive bindings
 * emitted by Priority_Menu_Walker.
 *
 * @package PriorityPlusNavigation
 */
class Menu_Renderer {

	/**
	 * Interactivity API store namespace (must match the block's view.js).
	 */
	public const STORE = 'priority-plus-navigation/priority-nav-menu';

	/**
	 * Chevron icon, identical to the core/navigation variation's More button.
	 */
	private const CHEVRON_SVG = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path d="M17.5 11.6L12 16l-5.5-4.4.9-1.2L12 13.5l4.5-3.1.9 1.2z"></path></svg>';

	/**
	 * Render the block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Block markup, or an empty string when there is nothing to show.
	 */
	public static function render( array $attributes ): string {
		$location = ! empty( $attributes['menuLocation'] ) ? (string) $attributes['menuLocation'] : '';
		$menu_id  = ! empty( $attributes['menuId'] ) ? (int) $attributes['menuId'] : 0;
		$label    = ! empty( $attributes['moreLabel'] ) ? (string) $attributes['moreLabel'] : __( 'More', 'priority-plus-navigation' );
		$collapse = ! isset( $attributes['mobileCollapse'] ) || (bool) $attributes['mobileCollapse'];

		// Without a location or menu, wp_nav_menu() falls back to the first non-empty menu.
		if ( '' === $location && 0 === $menu_id ) {
			return '';
		}

		$instance = wp_unique_id( 'priority-plus-navigation-menu-' );

		// `menu` is resolved before `theme_location`, so a selected menu overrides the location.
		$args = array(
			'theme_location' => $location,
			'menu'           => $menu_id ? $menu_id : '',
			'container'      => '',
			'items_wrap'     => '%3$s',
			'fallback_cb'    => false,
			'echo'           => false,
		);

		$main_walker = new Priority_Menu_Walker( 'main', $instance );

		$main = wp_nav_menu(
			array_merge(
				$args,
				array(
					'depth'  => 3,
					'walker' => $main_walker,
				)
			)
		);

		if ( empty( $main ) ) {
			return '';
		}

		$measure = wp_nav_menu(
			array_merge(
				$args,
				array(
					'depth'  => 1,
					'walker' => new Priority_Menu_Walker( 'measure', $instance ),
				)
			)
		);

		$browse = wp_nav_menu(
			array_merge(
				$args,
				array(
					'depth'  => 3,
					'walker' => new Priority_Menu_Walker( 'browse', $instance ),
				)
			)
		);

		$count = $main_walker->get_top_level_count();

		self::register_state();

		// All items start in the row (no overflow) so the pre-hydration and no-JS states are sane.
		$context = wp_interactivity_data_wp_context(
			array(
				'itemCount'      => $count,
				'visibleCount'   => $count,
				'mobileCollapse' => $collapse,
				'isMobile'       => false,
				'isBrowseOpen'   => false,
				'openSubmenu'    => null,
				'openNested'     => null,
			)
		);

		$dropdown_id = $instance . '-browse';
		$wrapper     = get_block_wrapper_attributes();

		ob_start();
		?>
		<div
			<?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>
			data-wp-interactive="<?php echo esc_attr( self::STORE ); ?>"
			<?php echo $context; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by wp_interactivity_data_wp_context(). ?>
			data-wp-init="callbacks.init"
			data-wp-watch="callbacks.syncScrollLock"
			data-wp-on-document--mousedown="actions.closeOnOutsideClick"
			data-wp-on-document--keydown="actions.closeOnEscape"
		>
			<ul class="priority-plus-navigation-menu__list priority-plus-navigation-menu__list--measure" aria-hidden="true" inert>
				<?php echo $measure; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Priority_Menu_Walker. ?>
			</ul>
			<ul class="priority-plus-navigation-menu__list">
				<?php echo $main; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Priority_Menu_Walker. ?>
			</ul>
			<div class="priority-plus-navigation-more is-ghost" data-wp-class--is-ghost="!state.hasOverflow">
				<button
					type="button"
					class="priority-plus-navigation-more-button"
					aria-haspopup="true"
					aria-controls="<?php echo esc_attr( $dropdown_id ); ?>"
					aria-expanded="false"
					aria-hidden="true"
					tabindex="-1"
					data-wp-on--click="actions.toggleBrowse"
					data-wp-bind--aria-hidden="state.browseAriaHidden"
					data-wp-bind--tabindex="state.browseTabindex"
					data-wp-bind--aria-expanded="state.browseExpanded"
				>
					<span class="priority-plus-navigation-more-label"><?php echo esc_html( $label ); ?></span>
					<span class="priority-plus-navigation-icon"><?php echo self::CHEVRON_SVG; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup. ?></span>
				</button>
				<ul
					id="<?php echo esc_attr( $dropdown_id ); ?>"
					class="priority-plus-navigation-dropdown"
					data-wp-class--is-open="state.isBrowseVisible"
				>
					<?php echo $browse; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Priority_Menu_Walker. ?>
				</ul>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Register the server-side derived state.
	 *
	 * Directives are processed on the server, so these mirror the getters in
	 * view.js; without them every `state.*` reference would evaluate to null and
	 * strip the initial `hidden` attributes and classes.
	 *
	 * @return void
	 */
	private static function register_state(): void {
		wp_interactivity_state(
			self::STORE,
			array(
				'isOverflowed'     => static function (): bool {
					$context = wp_interactivity_get_context();
					return isset( $context['index'] ) && $context['index'] >= $context['visibleCount'];
				},
				'hasOverflow'      => static function (): bool {
					$context = wp_interactivity_get_context();
					return $context['visibleCount'] < $context['itemCount'];
				},
				'isBrowseVisible'  => static function (): bool {
					$context = wp_interactivity_get_context();
					return $context['isBrowseOpen'] && $context['visibleCount'] < $context['itemCount'];
				},
				'isSubmenuOpen'    => static function (): bool {
					$context = wp_interactivity_get_context();
					return isset( $context['id'] ) && $context['openSubmenu'] === $context['id'];
				},
				'isNestedOpen'     => static function (): bool {
					$context = wp_interactivity_get_context();
					return isset( $context['nestedId'] ) && $context['openNested'] === $context['nestedId'];
				},
				'browseAriaHidden' => static function (): ?string {
					$context = wp_interactivity_get_context();
					return $context['visibleCount'] < $context['itemCount'] ? null : 'true';
				},
				'browseTabindex'   => static function (): ?string {
					$context = wp_interactivity_get_context();
					return $context['visibleCount'] < $context['itemCount'] ? null : '-1';
				},
				'browseExpanded'   => static function (): ?bool {
					$context = wp_interactivity_get_context();
					return $context['visibleCount'] < $context['itemCount'] ? (bool) $context['isBrowseOpen'] : null;
				},
			)
		);
	}
}
