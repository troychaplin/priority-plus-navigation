<?php
/**
 * Nav menu walker for the Priority Nav Menu block.
 *
 * @package PriorityPlusNavigation
 */

namespace PriorityPlusNavigation;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Priority_Menu_Walker
 *
 * Renders a classic nav menu as Priority Plus markup with Interactivity API
 * directives. The block renders the same menu three times, once per variant:
 *
 *   measure - Top-level items only, hidden, used to measure item widths.
 *   main    - The visible menu row; overflowed items are hidden.
 *   browse  - The overflow dropdown; only overflowed items are shown. It uses
 *             the same class names as the core/navigation variation's dropdown
 *             so both blocks share one set of styles and theme.json tokens.
 *
 * @package PriorityPlusNavigation
 */
class Priority_Menu_Walker extends \Walker_Nav_Menu {

	/**
	 * Deepest level rendered (0-based); items at this depth are always leaves.
	 */
	private const MAX_DEPTH = 2;

	/**
	 * Class prefix for the menu row markup.
	 */
	private const ROW = 'priority-plus-navigation-menu';

	/**
	 * Class prefix for the dropdown markup (shared with the nav variation).
	 */
	private const DROP = 'priority-plus-navigation';

	/**
	 * Which copy of the menu is being rendered: measure, main, or browse.
	 *
	 * @var string
	 */
	private string $variant;

	/**
	 * Per-block prefix used to build unique element IDs.
	 *
	 * @var string
	 */
	private string $instance_id;

	/**
	 * Number of top-level items rendered so far.
	 *
	 * @var int
	 */
	private int $top_level_count = 0;

	/**
	 * Menu item ID of the most recent parent, used by start_lvl().
	 *
	 * @var int
	 */
	private int $current_parent_id = 0;

	/**
	 * Constructor.
	 *
	 * @param string $variant     One of `measure`, `main`, or `browse`.
	 * @param string $instance_id Unique prefix for element IDs.
	 */
	public function __construct( string $variant, string $instance_id ) {
		$this->variant     = $variant;
		$this->instance_id = $instance_id;
	}

	/**
	 * Number of top-level items rendered.
	 *
	 * @return int
	 */
	public function get_top_level_count(): int {
		return $this->top_level_count;
	}

	/**
	 * Starts a submenu list.
	 *
	 * @param string    $output Used to append additional content (passed by reference).
	 * @param int       $depth  Depth of the parent item.
	 * @param \stdClass $args   wp_nav_menu() arguments.
	 * @return void
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$id = $this->submenu_id( $this->current_parent_id );

		if ( 'browse' === $this->variant ) {
			$open = 0 === $depth ? 'state.isSubmenuOpen' : 'state.isNestedOpen';

			$output .= sprintf(
				'<ul id="%1$s" class="%2$s-accordion-content" aria-hidden="true" data-wp-class--is-open="%3$s" data-wp-bind--aria-hidden="!%3$s">',
				esc_attr( $id ),
				esc_attr( self::DROP ),
				esc_attr( $open )
			);
			return;
		}

		$classes = self::ROW . '__submenu';
		$binding = '!state.isSubmenuOpen';

		if ( $depth > 0 ) {
			$classes .= ' ' . self::ROW . '__submenu--nested';
			$binding  = '!state.isNestedOpen';
		}

		$output .= sprintf(
			'<ul id="%1$s" class="%2$s" hidden data-wp-bind--hidden="%3$s">',
			esc_attr( $id ),
			esc_attr( $classes ),
			esc_attr( $binding )
		);
	}

	/**
	 * Ends a submenu list.
	 *
	 * @param string    $output Used to append additional content (passed by reference).
	 * @param int       $depth  Depth of the parent item.
	 * @param \stdClass $args   wp_nav_menu() arguments.
	 * @return void
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * Starts a menu item.
	 *
	 * @param string    $output            Used to append additional content (passed by reference).
	 * @param \WP_Post  $data_object       Menu item data object.
	 * @param int       $depth             Depth of menu item.
	 * @param \stdClass $args              wp_nav_menu() arguments.
	 * @param int       $current_object_id Optional. ID of the current menu item.
	 * @return void
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item      = $data_object;
		$is_parent = $this->has_children && $depth < self::MAX_DEPTH;
		$title     = $this->item_title( $item, $args, $depth );

		if ( $is_parent ) {
			$this->current_parent_id = (int) $item->ID;
		}

		if ( 0 === $depth ) {
			$output .= $this->start_top_level_item( $item, $title, $is_parent, $args );
			++$this->top_level_count;
			return;
		}

		$output .= 'browse' === $this->variant
			? $this->start_browse_nested_item( $item, $title, $is_parent, $args, $depth )
			: $this->start_main_nested_item( $item, $title, $is_parent, $args, $depth );
	}

	/**
	 * Ends a menu item.
	 *
	 * @param string    $output      Used to append additional content (passed by reference).
	 * @param \WP_Post  $data_object Menu item data object.
	 * @param int       $depth       Depth of menu item.
	 * @param \stdClass $args        wp_nav_menu() arguments.
	 * @return void
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}

	/**
	 * Builds the opening markup for a top-level item in the current variant.
	 *
	 * Top-level parents are toggle buttons, so their own URL is not rendered.
	 *
	 * @param \WP_Post  $item      Menu item.
	 * @param string    $title     Filtered item title.
	 * @param bool      $is_parent Whether the item renders a submenu.
	 * @param \stdClass $args      wp_nav_menu() arguments.
	 * @return string
	 */
	private function start_top_level_item( \WP_Post $item, string $title, bool $is_parent, $args ): string {
		$row_arrow = '<span class="' . self::ROW . '__arrow" aria-hidden="true" data-wp-class--is-open="state.isSubmenuOpen"></span>';

		// The measure copy mirrors the main row's element types so widths match.
		if ( 'measure' === $this->variant ) {
			return $is_parent
				? '<li class="' . self::ROW . '__item"><button type="button" class="' . self::ROW . '__link" tabindex="-1">' . wp_kses_post( $title ) . '<span class="' . self::ROW . '__arrow" aria-hidden="true"></span></button>'
				: '<li class="' . self::ROW . '__item"><a class="' . self::ROW . '__link" tabindex="-1">' . wp_kses_post( $title ) . '</a>';
		}

		$is_browse = 'browse' === $this->variant;

		$li = sprintf(
			'<li class="%1$s" %2$s%3$s data-wp-bind--hidden="%4$s">',
			esc_attr( $this->item_classes( $is_browse ? '' : self::ROW . '__item', $item, $args, 0 ) ),
			wp_interactivity_data_wp_context(
				array(
					'index' => $this->top_level_count,
					'id'    => $this->item_key( $item ),
				)
			),
			$is_browse ? ' hidden' : '',
			$is_browse ? '!state.isOverflowed' : 'state.isOverflowed'
		);

		if ( ! $is_parent ) {
			return $li . $this->link( $item, $title, $is_browse ? '' : self::ROW . '__link', $args, 0 );
		}

		if ( $is_browse ) {
			return $li . sprintf(
				'<button type="button" class="%1$s-accordion-toggle %1$s-accordion-toggle-full" aria-expanded="false" aria-controls="%2$s" data-wp-on--click="actions.toggleBrowseItem" data-wp-bind--aria-expanded="state.isSubmenuOpen"><span class="%1$s-accordion-text">%3$s</span><span class="%1$s-accordion-arrow" aria-hidden="true">›</span></button>',
				esc_attr( self::DROP ),
				esc_attr( $this->submenu_id( (int) $item->ID ) ),
				wp_kses_post( $title )
			);
		}

		return $li . sprintf(
			'<button type="button" class="%1$s__link %1$s__link--parent" aria-expanded="false" aria-controls="%2$s" data-wp-on--click="actions.toggleSubmenu" data-wp-bind--aria-expanded="state.isSubmenuOpen">%3$s%4$s</button>',
			esc_attr( self::ROW ),
			esc_attr( $this->submenu_id( (int) $item->ID ) ),
			wp_kses_post( $title ),
			$row_arrow
		);
	}

	/**
	 * Builds the opening markup for a nested item in the visible row's flyout.
	 *
	 * @param \WP_Post  $item      Menu item.
	 * @param string    $title     Filtered item title.
	 * @param bool      $is_parent Whether the item renders a submenu.
	 * @param \stdClass $args      wp_nav_menu() arguments.
	 * @param int       $depth     Depth of menu item.
	 * @return string
	 */
	private function start_main_nested_item( \WP_Post $item, string $title, bool $is_parent, $args, int $depth ): string {
		$item_class = self::ROW . '__submenu-item';
		$link       = self::ROW . '__submenu-link';

		if ( ! $is_parent ) {
			return sprintf(
				'<li class="%1$s">%2$s',
				esc_attr( $this->item_classes( $item_class, $item, $args, $depth ) ),
				$this->link( $item, $title, $link, $args, $depth )
			);
		}

		return sprintf(
			'<li class="%1$s" %2$s><div class="%3$s__submenu-row">%4$s<button type="button" class="%3$s__submenu-expand" aria-expanded="false" aria-controls="%5$s" aria-label="%6$s" data-wp-on--click="actions.toggleNested" data-wp-bind--aria-expanded="state.isNestedOpen"><span class="%3$s__arrow" aria-hidden="true" data-wp-class--is-open="state.isNestedOpen"></span></button></div>',
			esc_attr( $this->item_classes( $item_class, $item, $args, $depth ) ),
			wp_interactivity_data_wp_context( array( 'nestedId' => $this->item_key( $item ) ) ),
			esc_attr( self::ROW ),
			$this->link( $item, $title, $link, $args, $depth ),
			esc_attr( $this->submenu_id( (int) $item->ID ) ),
			esc_attr( $this->submenu_label( $title ) )
		);
	}

	/**
	 * Builds the opening markup for a nested item in the overflow dropdown.
	 *
	 * Uses the accordion class names the core/navigation variation's dropdown
	 * already defines, so the shared dropdown styles apply as-is.
	 *
	 * @param \WP_Post  $item      Menu item.
	 * @param string    $title     Filtered item title.
	 * @param bool      $is_parent Whether the item renders a submenu.
	 * @param \stdClass $args      wp_nav_menu() arguments.
	 * @param int       $depth     Depth of menu item.
	 * @return string
	 */
	private function start_browse_nested_item( \WP_Post $item, string $title, bool $is_parent, $args, int $depth ): string {
		$classes = $this->item_classes( '', $item, $args, $depth );

		if ( ! $is_parent ) {
			return sprintf(
				'<li class="%1$s">%2$s',
				esc_attr( $classes ),
				$this->link( $item, $title, '', $args, $depth )
			);
		}

		return sprintf(
			'<li class="%1$s" %2$s><div class="%3$s-accordion-wrapper">%4$s<button type="button" class="%3$s-accordion-toggle %3$s-accordion-toggle-arrow" aria-expanded="false" aria-controls="%5$s" aria-label="%6$s" data-wp-on--click="actions.toggleNested" data-wp-bind--aria-expanded="state.isNestedOpen"><span class="%3$s-accordion-arrow" aria-hidden="true">›</span></button></div>',
			esc_attr( $classes ),
			wp_interactivity_data_wp_context( array( 'nestedId' => $this->item_key( $item ) ) ),
			esc_attr( self::DROP ),
			$this->link( $item, $title, self::DROP . '-accordion-link', $args, $depth ),
			esc_attr( $this->submenu_id( (int) $item->ID ) ),
			esc_attr( $this->submenu_label( $title ) )
		);
	}

	/**
	 * Builds a menu item link, honouring core's `nav_menu_link_attributes` filter.
	 *
	 * @param \WP_Post  $item       Menu item.
	 * @param string    $title      Filtered item title.
	 * @param string    $link_class Link class (may be empty).
	 * @param \stdClass $args       wp_nav_menu() arguments.
	 * @param int       $depth      Depth of menu item.
	 * @return string
	 */
	private function link( \WP_Post $item, string $title, string $link_class, $args, int $depth ): string {
		$atts = array(
			'class'        => $link_class,
			'href'         => ! empty( $item->url ) ? $item->url : '',
			'title'        => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'target'       => ! empty( $item->target ) ? $item->target : '',
			'rel'          => ! empty( $item->xfn ) ? $item->xfn : '',
			'aria-current' => ! empty( $item->current ) ? 'page' : '',
		);

		if ( '_blank' === $atts['target'] && '' === $atts['rel'] ) {
			$atts['rel'] = 'noopener';
		}

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core nav menu filter.
		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$html = '';
		foreach ( (array) $atts as $name => $value ) {
			if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
				$value = 'href' === $name ? esc_url( (string) $value ) : esc_attr( (string) $value );
				$html .= ' ' . esc_attr( (string) $name ) . '="' . $value . '"';
			}
		}

		return '<a' . $html . '>' . wp_kses_post( $title ) . '</a>';
	}

	/**
	 * Applies the core title filters to a menu item.
	 *
	 * @param \WP_Post  $item  Menu item.
	 * @param \stdClass $args  wp_nav_menu() arguments.
	 * @param int       $depth Depth of menu item.
	 * @return string
	 */
	private function item_title( \WP_Post $item, $args, int $depth ): string {
		// `title` is added by wp_setup_nav_menu_item(); fall back to the raw post title.
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core filter.
		$title = apply_filters( 'the_title', $item->title ?? $item->post_title, $item->ID );

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core nav menu filter.
		return (string) apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );
	}

	/**
	 * Combines a base class with the menu item's own classes.
	 *
	 * @param string    $base  Base class (may be empty).
	 * @param \WP_Post  $item  Menu item.
	 * @param \stdClass $args  wp_nav_menu() arguments.
	 * @param int       $depth Depth of menu item.
	 * @return string
	 */
	private function item_classes( string $base, \WP_Post $item, $args, int $depth ): string {
		$classes = array_merge( array( $base ), empty( $item->classes ) ? array() : (array) $item->classes );

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core nav menu filter.
		$classes = apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth );

		return implode( ' ', array_filter( (array) $classes ) );
	}

	/**
	 * Accessible name for a submenu expand button.
	 *
	 * @param string $title Filtered item title.
	 * @return string
	 */
	private function submenu_label( string $title ): string {
		/* translators: %s: Menu item title. */
		return sprintf( __( '%s submenu', 'priority-plus-navigation' ), wp_strip_all_tags( $title ) );
	}

	/**
	 * Stable key identifying a menu item in Interactivity context.
	 *
	 * @param \WP_Post $item Menu item.
	 * @return string
	 */
	private function item_key( \WP_Post $item ): string {
		return 'item-' . $item->ID;
	}

	/**
	 * Element ID for a menu item's submenu, unique per block and variant.
	 *
	 * @param int $item_id Menu item ID.
	 * @return string
	 */
	private function submenu_id( int $item_id ): string {
		return $this->instance_id . '-' . $this->variant . '-' . $item_id;
	}
}
