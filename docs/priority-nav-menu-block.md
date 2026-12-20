# Priority Nav Menu block

**Use this when your menu is a classic WordPress menu** (built in **Appearance > Menus**), for example in a hybrid or classic theme. If you build your menu with the core **Navigation** block, use the [Priority Plus Navigation variation](navigation-variation.md) instead. Not sure? See [Which block do I need?](../README.md#which-block-do-i-need).

Priority Nav Menu is a standalone block (`priority-plus-navigation/priority-nav-menu`). It shows a classic menu in one row and moves the items that don't fit into a "More" dropdown. It needs WordPress 6.5 or later.

## Step 1: Create the menu

1. Go to **Appearance > Menus** and create a menu with your items. Nested items become submenus, up to three levels.
2. Optional: assign the menu to one of your theme's **menu locations**.

Menu locations come from your theme. A theme that calls `register_nav_menus()` provides them (and brings back the Menus screen). Many block themes register none. That's fine: you can pick the menu directly in the block instead of using a location.

## Step 2: Add the block

### In the editor

1. Open a page, template or template part (for example your header).
2. Click **+** and search for **Priority Nav Menu**.
3. In the settings sidebar, open the **Menu** panel and choose a **Menu location** or a specific **Menu**.

Until a menu with items is chosen, the editor shows a placeholder. Once chosen, it shows a preview of the top-level items and a More button.

The editor preview is a simplified look. It doesn't measure overflow, so use the frontend to see the real behavior.

### From PHP (hybrid and classic themes)

Render the block from a template such as `header.php` with `render_block()`:

```php
echo render_block( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the block.
	array(
		'blockName'    => 'priority-plus-navigation/priority-nav-menu',
		'attrs'        => array(
			'menuLocation' => 'primary',
			'layout'       => array(
				'type'           => 'flex',
				'justifyContent' => 'right',
			),
		),
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	)
);
```

See the full hybrid theme walkthrough below.

## Step 3: Configure it

### Block settings

**Settings tab**

| Panel | Setting | What it does | Default |
|---|---|---|---|
| **Menu** | **Menu location** | Uses the menu assigned to this theme location | None |
| **Menu** | **Menu** | Uses this specific menu. If set, it overrides the location | Use the location's menu |
| **Overflow** | **Toggle label** | Text on the More button | `More` |
| **Overflow** | **Collapse all items on mobile** | At 600px and below, every item moves into the dropdown | On |

You must choose either a location or a menu. With neither, the block renders nothing.

**Block toolbar**

Justification: left, center, right, or space between. The menu items and the More button move together.

**Styles tab**

Standard block settings: text and background color, typography, and spacing (margin and padding). To set the space between items, use CSS `gap` (see [styling.md](styling.md#spacing-between-items)). The **Block spacing** setting works only if your theme enables `spacing.blockGap` in `theme.json`.

### Block attributes (for `render_block()` and patterns)

| Attribute | Type | Default | Notes |
|---|---|---|---|
| `menuLocation` | string | `""` | A registered location slug, such as `primary` |
| `menuId` | number | `0` | A menu ID. Overrides `menuLocation` when set |
| `moreLabel` | string | `"More"` | More button text |
| `mobileCollapse` | boolean | `true` | Collapse every item into the dropdown at 600px and below |
| `layout` | object | flex | `justifyContent`: `left`, `center`, `right` or `space-between` |

Standard block-support attributes such as `style`, `fontSize` and `textColor` also apply. `style.spacing.blockGap` is ignored unless your theme enables `spacing.blockGap` in `theme.json`; use CSS `gap` instead. Color presets such as `textColor` need a `theme.json` palette that defines the slug. Otherwise use literal values under `style`.

### Styling beyond that

The More button and dropdown have no inspector controls in this block yet. Style them with CSS variables and `theme.json`. They share one set of settings with the Navigation variation. See [styling.md](styling.md#priority-nav-menu-block).

## How it behaves

- Top-level items that have a submenu are buttons. Clicking or tapping opens the submenu, and it works the same with a mouse, keyboard or touch.
- Submenus can be three levels deep. Third-level items open inside their parent.
- Items that don't fit move into the More dropdown. Parents there become accordions.
- Escape closes anything that's open and returns focus to the button that opened it. Clicking outside also closes it.
- On small screens with **Collapse all items on mobile** on, the row is empty and everything is in the dropdown. The dropdown fills the screen width, and the page doesn't scroll behind it.
- Without JavaScript, all items show in a single row.
- You can use several of these on one page. They work independently.

## Hybrid theme walkthrough

A hybrid theme uses PHP template files (`header.php`, `index.php`) but still benefits from blocks. Here is the minimum to put the menu in your header. (If you would rather use the core Navigation block in a hybrid theme, see [the variation's hybrid section](navigation-variation.md#using-it-in-a-hybrid-or-classic-theme).)

**1. Register a menu location** in `functions.php`:

```php
function my_theme_setup() {
	register_nav_menus(
		array(
			'primary' => __( 'Primary', 'my-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'my_theme_setup' );
```

**2. Create a menu** in **Appearance > Menus** and assign it to **Primary**.

**3. Render the block** in `header.php`, where the menu should appear:

```php
<header class="site-header">
	<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
	<?php
	echo render_block( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		array(
			'blockName'    => 'priority-plus-navigation/priority-nav-menu',
			'attrs'        => array(
				'menuLocation' => 'primary',
				'layout'       => array( 'type' => 'flex', 'justifyContent' => 'right' ),
			),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	);
	?>
</header>
```

**4. Let the block fill the space beside your logo** with a little CSS:

```css
.site-header {
	display: flex;
	align-items: center;
	gap: 2rem;
}

.site-header .wp-block-priority-plus-navigation-priority-nav-menu {
	flex: 1 1 0; /* fill the space beside the logo so justification has room to work */
	gap: 1.5rem; /* space between items */
}
```

The block measures overflow against its own width, so it should sit in a container that narrows with the window. Letting it fill the space beside your logo also gives the justification setting room to work. The plugin loads its own styles and scripts when the block renders.

**Tip:** if you see a brief unstyled flash of the menu on slow connections, render the block into a variable before `wp_head()` runs and echo it later. Block styles printed after `wp_head()` can load late.

## Troubleshooting

| Problem | Likely cause and fix |
|---|---|
| Nothing appears on the frontend | No location or menu is set, the location has no menu assigned, or the menu has no items. Check **Appearance > Menus** and the block's **Menu** panel |
| The **Menu location** list is empty | Your theme registers no menu locations. Choose a **Menu** directly, or register a location (step 1 above) |
| The editor shows a placeholder | No menu with items is selected, or your user can't read menus (the editor needs permission to edit theme options) |
| Everything is in the dropdown on small screens | That is **Collapse all items on mobile** (600px and below). Turn it off in the **Overflow** panel (or set `mobileCollapse` to `false`) to keep items in the row |
| More button looks wrong in my theme | Style it with the `--priority-plus-navigation--*` variables. See [styling.md](styling.md#priority-nav-menu-block) |
| Items don't move to More as the window narrows | The block's width isn't changing with the window (for example a fixed width). Let it fill its container |

## Limitations

- Three menu levels, and the menu is rendered three times in the page source (a hidden measuring copy, the visible row, and the dropdown). The measuring copy is hidden and inert, but plugins that hook into menu rendering will run for each copy.
- No inspector controls yet for More button colors or the dropdown customizer.
- No hamburger or overlay menu. Use **Collapse all items on mobile** for small screens.
