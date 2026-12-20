# Priority Plus Navigation

A WordPress plugin that keeps your navigation on one line. Items that don't fit are moved into a "More" dropdown as the screen gets narrower, and move back out as it gets wider.

<img src="assets/informational.png" alt="A graphical representation of a navigation before and after enabling the priority plus navigation functionality" style="width: 100%; height: auto;">

## Which block do I need?

The plugin gives you **two ways** to add the same Priority Plus behavior. Pick based on where your menu is built.

| | **Priority Plus Navigation** (variation of the core Navigation block) | **Priority Nav Menu** (standalone block) |
|---|---|---|
| **Use it when** | Your menu is a block-based Navigation menu (the core Navigation block) | Your menu is a classic menu (Appearance > Menus), for example in a hybrid or classic theme |
| **Where the menu comes from** | The Navigation block's own content | A menu location your theme registers, or any menu you pick |
| **How you add it** | Add or select a Navigation block, then choose the **Priority Plus Navigation** variation | Insert the **Priority Nav Menu** block, or render it from PHP with `render_block()` |
| **More button styling** | Inspector controls (colors, padding, border, radius) | CSS variables (see [styling](docs/styling.md)) |
| **Dropdown styling** | "Customize Dropdown Menu" modal, or `theme.json` | `theme.json` or CSS |
| **Submenus** | Follow the core Navigation "Open submenus on click" setting | Always open on click or tap, up to 3 levels |
| **Hamburger / overlay menu** | Respects the core Navigation overlay setting | Not used. Choose whether everything collapses into the More dropdown on small screens |

Both blocks can be used on the same site, and both share the same dropdown look, so one `theme.json` configuration styles them together.

**Quick answer:** block theme with the Navigation block? Use the variation. Classic menus or a hybrid theme? Use Priority Nav Menu. (A hybrid theme can also use the variation if you want core's Navigation block; see [the hybrid section](docs/navigation-variation.md#using-it-in-a-hybrid-or-classic-theme).)

## Requirements

- WordPress 6.5 or later
- PHP 7.4 or later

## Installation

1. Upload the plugin folder to `/wp-content/plugins/`, or install it from the Plugins screen.
2. Activate **Priority Plus Navigation** in **Plugins**.

Building from source? See [Development](#development).

## Quick start

### Priority Plus Navigation (Navigation block)

1. Edit a page or template and add a **Navigation** block, or select an existing one.
2. Open the block's variation picker (the block toolbar or the block settings) and choose **Priority Plus Navigation**.
3. Build your menu as usual. Overflow items move into the More dropdown automatically.
4. To turn it off, choose the standard **Navigation** variation again.

Full guide: [docs/navigation-variation.md](docs/navigation-variation.md). Using it from PHP in a hybrid theme? See [Using it in a hybrid or classic theme](docs/navigation-variation.md#using-it-in-a-hybrid-or-classic-theme).

### Priority Nav Menu (classic menus)

1. Create a menu in **Appearance > Menus**. If you want it tied to a location, assign it to one of your theme's menu locations.
2. Add the **Priority Nav Menu** block (search for "Priority Nav Menu").
3. In the block settings under **Menu**, choose a **Menu location** or a specific **Menu**.
4. Optionally change the More label and the mobile collapse setting under **Overflow**.

In a hybrid or classic theme you can render it straight from a template:

```php
echo render_block(
	array(
		'blockName'    => 'priority-plus-navigation/priority-nav-menu',
		'attrs'        => array( 'menuLocation' => 'primary' ),
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	)
);
```

Full guide: [docs/priority-nav-menu-block.md](docs/priority-nav-menu-block.md)

## Configuration at a glance

| Setting | Variation | Priority Nav Menu |
|---|---|---|
| More button label | Inspector > Button Label | Inspector > Overflow > Toggle label |
| Collapse everything on small screens | Inspector > Mobile Collapse | Inspector > Overflow > Collapse all items on mobile |
| More button colors, padding, border | Inspector panels | CSS variables |
| Dropdown colors, borders, spacing | Customize Dropdown Menu modal or `theme.json` | `theme.json` or CSS |
| Alignment and justification | Core Navigation controls | Block toolbar (left, center, right, space between) |
| Colors, typography, spacing | Core Navigation controls | Standard block settings |

The mobile breakpoint for both blocks is **600px**.

## Documentation

| I want to... | Read |
|---|---|
| Use and configure the Navigation variation | [docs/navigation-variation.md](docs/navigation-variation.md) |
| Use and configure Priority Nav Menu, including in a hybrid theme | [docs/priority-nav-menu-block.md](docs/priority-nav-menu-block.md) |
| Style either block with `theme.json`, CSS variables or custom CSS | [docs/styling.md](docs/styling.md) |
| Understand how the overflow works | [docs/how-it-works.md](docs/how-it-works.md) |
| Find my way around the code | [docs/architecture.md](docs/architecture.md) |

## Accessibility

- Toggle buttons expose `aria-expanded`, `aria-controls` and related ARIA attributes.
- Escape closes an open dropdown or submenu. Priority Nav Menu also returns focus to the button that opened it.
- Items with submenus inside the More dropdown become accessible accordions.
- In Priority Nav Menu, items that have moved into the More dropdown are hidden from the row, and the hidden measuring copy of the menu is excluded from keyboard and screen reader navigation.

## Browser support

Modern browsers (Chrome, Firefox, Safari, Edge) that support `ResizeObserver`. If JavaScript is disabled, the navigation still renders: Priority Nav Menu shows all of its items in a single row, and the variation falls back to the standard Navigation block.

## Known limitations

- Rendering the variation from PHP requires the `is-style-priority-plus-navigation` class name. Extra blocks placed *inside* the Navigation block are not measured and can overlap items; keep them beside it.
- Priority Plus Navigation (variation) is not compatible with the core Navigation "Always" overlay setting. Selecting it switches the overlay back to "Mobile".
- With "Open submenus on click" on, use unique navigation content in each variation block on a page to avoid ID conflicts.
- Priority Nav Menu supports up to three menu levels, and a menu with no items renders nothing on the frontend.
- Priority Nav Menu does not yet have inspector controls for the More button or a dropdown customizer. Use CSS variables and `theme.json` ([styling guide](docs/styling.md)).

## Development

Requires Node.js 22 or later (see `.nvmrc`), [pnpm](https://pnpm.io) 12 or later and Composer. The `packageManager` field in `package.json` pins the pnpm version, so with Corepack or pnpm's version management the right one is used automatically.

```bash
pnpm install
composer install

pnpm start           # development build with watch
pnpm build           # production build
pnpm lint:js         # lint JavaScript
pnpm lint:css        # lint SCSS
composer lint        # lint PHP (WordPress Coding Standards)
pnpm plugin-zip      # create a distributable zip
```

Commit `pnpm-lock.yaml` with any dependency change. The `build/` and `vendor/` folders are committed. After adding a PHP class, run `composer dump-autoload` and commit the regenerated files. For the file map and how the pieces fit together, see [docs/architecture.md](docs/architecture.md).

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

GPL-2.0-or-later
