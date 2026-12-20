# Priority Plus Navigation (Navigation block variation)

**Use this when your menu is a block-based Navigation menu**, built with the core **Navigation** block in the editor. If your menu is a classic menu (Appearance > Menus), use the [Priority Nav Menu block](priority-nav-menu-block.md) instead. Not sure? See [Which block do I need?](../README.md#which-block-do-i-need).

Priority Plus Navigation is a variation of the core Navigation block. It keeps everything the Navigation block does (your menu content, submenus, Page List, overlay settings) and adds the Priority Plus overflow behavior on top.

## Add it

**To a new menu**

1. In the editor, click **+** and add a **Navigation** block.
2. Open the variation picker in the block toolbar or the block settings and choose **Priority Plus Navigation**.
3. Build your menu as usual.

**To an existing menu**

1. Select the existing **Navigation** block.
2. Choose **Priority Plus Navigation** from the variation picker.

**To turn it off**

Select the block and choose the standard **Navigation** variation. Your menu is unchanged.

You can use more than one on a page. When "Open submenus on click" is on, give each block its own navigation content so element IDs don't collide.

## Configure it

Open the block settings sidebar and go to the **Styles** tab. The controls are grouped in panels.

### Priority Plus Settings

| Setting | What it does | Default |
|---|---|---|
| **Button Label** | Text on the More button | `More` |
| **Mobile Collapse** | Moves every item into the More dropdown at the mobile breakpoint (600px) | On |
| **Customize Dropdown Menu** | Opens a modal with a live preview for the dropdown (see below) | |

### Button panels

These style the More button.

| Panel | Controls |
|---|---|
| **Priority Plus Button Colors** | Text color, text hover color, background color, background hover color |
| **Priority Plus Button Spacing** | Padding |
| **Priority Plus Button Border** | Border color, width and style (per side), border radius (per corner) |

### Dropdown menu (Customize Dropdown Menu modal)

| Section | Controls |
|---|---|
| **Menu Colors** | Background, item text color, item hover background, item hover text color |
| **Menu Styles** | Border (per side), border radius, box shadow |
| **Submenu Colors** | Background, item text color, item hover background, item hover text color for nested items |
| **Menu Items** | Item padding, submenu indent, item separator (color, width, style) |

A **Reset to Defaults** button in the modal clears your changes. To set the same look for every Priority Plus block on the site instead, use `theme.json` (see [styling.md](styling.md)). Block settings always win over `theme.json`.

### Core Navigation settings it respects

| Core setting | Effect |
|---|---|
| **Open submenus on click** | On: items with submenus in the More dropdown open as clickable accordions. Off: the link stays a link and a separate arrow button opens the submenu |
| **Overlay Menu: Never** | No hamburger menu. Priority Plus works at every screen size |
| **Overlay Menu: Mobile** | Priority Plus works on desktop and turns itself off when the hamburger menu is active |
| **Overlay Menu: Always** | Not compatible. The option is disabled in the editor, and selecting it switches the overlay back to "Mobile" with a notice |

It also supports the usual block settings: wide and full alignment, margin and padding, and background and text color.

## Using it in a hybrid or classic theme

Most hybrid themes should use the [Priority Nav Menu block](priority-nav-menu-block.md), which reads classic menus directly. Use the variation in a hybrid theme only when you want core's Navigation block features (its markup, its styling hooks, or a shared Navigation menu). It works from PHP, with these requirements:

- **Pass the class name `is-style-priority-plus-navigation`.** It is the only thing that turns Priority Plus on: the plugin's PHP, script and styles all key off `.wp-block-navigation.is-style-priority-plus-navigation`.
- **Pass `"overlayMenu": "never"`** unless you have tested the overlay (hamburger) behavior in your theme. The `"always"` overlay turns Priority Plus off.
- **Give the block its menu content.** A core Navigation block rendered from PHP has no editor, so it needs either a Navigation menu to reference (`ref`) or the menu items as inner blocks. Both options are below.

The plugin loads its scripts and styles automatically when the block renders.

### Option A: use a classic menu (no import)

Keep managing the menu in **Appearance > Menus**, and turn it into core Navigation blocks at render time. Add this helper to `functions.php`:

```php
/**
 * Build core Navigation link blocks from a classic menu location.
 */
function my_theme_classic_menu_blocks( $location ) {
	$locations = get_nav_menu_locations();
	$items     = ! empty( $locations[ $location ] ) ? wp_get_nav_menu_items( $locations[ $location ] ) : array();

	if ( ! $items ) {
		return '';
	}

	$children = array();
	foreach ( $items as $item ) {
		$children[ (int) $item->menu_item_parent ][] = $item;
	}

	$build = function ( $parent_id ) use ( &$build, $children ) {
		$markup = '';

		foreach ( $children[ $parent_id ] ?? array() as $item ) {
			$kind = 'custom';
			if ( 'post_type' === $item->type ) {
				$kind = 'post-type';
			} elseif ( 'taxonomy' === $item->type ) {
				$kind = 'taxonomy';
			}

			$attrs = serialize_block_attributes(
				array(
					'label'         => $item->title,
					'url'           => $item->url,
					'id'            => 'custom' === $kind ? null : (int) $item->object_id,
					'kind'          => $kind,
					'type'          => 'custom' === $kind ? 'custom' : $item->object,
					'opensInNewTab' => '_blank' === $item->target,
				)
			);

			if ( isset( $children[ $item->ID ] ) ) {
				$markup .= "<!-- wp:navigation-submenu {$attrs} -->" . $build( $item->ID ) . '<!-- /wp:navigation-submenu -->';
			} else {
				$markup .= "<!-- wp:navigation-link {$attrs} /-->";
			}
		}

		return $markup;
	};

	return $build( 0 );
}
```

Then render it in `header.php`:

```php
$links = my_theme_classic_menu_blocks( 'primary' );

if ( $links ) {
	echo do_blocks( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core renders and escapes the blocks.
		'<!-- wp:navigation {"className":"is-style-priority-plus-navigation","overlayMenu":"never"} -->'
		. $links
		. '<!-- /wp:navigation -->'
	);
}
```

### Option B: reference a Navigation menu

If you already have a Navigation menu (a `wp_navigation` post), reference it by ID:

```php
echo render_block( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'blockName'    => 'core/navigation',
		'attrs'        => array(
			'ref'         => 123, // The wp_navigation post ID.
			'className'   => 'is-style-priority-plus-navigation',
			'overlayMenu' => 'never',
		),
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	)
);
```

Find the ID with `wp post list --post_type=wp_navigation`. To create a Navigation menu from a classic menu once, core provides a converter:

```php
$menu   = wp_get_nav_menu_object( 'Main menu' );
$markup = WP_Classic_To_Block_Menu_Converter::convert( $menu );

$id = wp_insert_post(
	array(
		'post_type'    => 'wp_navigation',
		'post_title'   => 'Main menu',
		'post_status'  => 'publish',
		'post_content' => $markup,
	)
);
```

Whether you can edit that menu afterwards depends on your theme exposing the Navigation editor, which many hybrid themes don't. Option A avoids the question.

### Adding other elements to the header

Put extra elements **beside** the navigation, in the same row. For example, a logo, a call-to-action link or a search field:

```php
<header class="site-header">
	<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
	<?php /* the navigation, from Option A or B */ ?>
	<a class="cta" href="/apply">Apply</a>
	<form role="search" class="header-search">...</form>
</header>
```

Give the header `display: flex; align-items: center; gap: 2rem;` and keep the extras from shrinking (`flex-shrink: 0`). The navigation takes the remaining width, and the overflow adjusts itself as the extras change size. With a link and a search field beside the navigation, nothing overlapped and the row stayed on one line.

Do **not** put extra blocks *inside* the Navigation block (a Search block as an inner block, for example). Priority Plus only measures menu items, so an inner block isn't counted and can overlap the items next to it. Keep those elements outside the nav, as above.

## How the overflow behaves

1. All items show when there is room.
2. As the screen narrows, items from the end of the menu move into the More dropdown, one at a time.
3. When there is room again they move back.
4. With **Mobile Collapse** on, every item goes into the dropdown at 600px and below.
5. Items with submenus inside the dropdown become accordions.
6. Escape closes the dropdown and any open accordion.

For the technical detail, see [how-it-works.md](how-it-works.md).

## Next

- Style it: [styling.md](styling.md)
- Troubleshooting styles: [styling.md#troubleshooting](styling.md#troubleshooting)
