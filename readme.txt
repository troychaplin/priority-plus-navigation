
=== Priority Plus Navigation ===

Contributors:      areziaal
Tags:              block, navigation, responsive, priority-plus
Requires at least: 6.5
Requires PHP:      7.4
Tested up to:      7.2
Stable tag:        2.0.0
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Keeps your navigation on one line. Items that don't fit move into a "More" dropdown as the screen narrows. Works with the core Navigation block and with classic menus.

== Description ==

Priority Plus Navigation keeps a menu on a single line. When items don't fit, the last ones move into a "More" dropdown, and they move back as the screen gets wider. No hamburger menu required.

= Two blocks: pick the one that matches your menu =

**Priority Plus Navigation** is a variation of the core Navigation block. Use it when your menu is a block-based Navigation menu. Add a Navigation block and choose the "Priority Plus Navigation" variation.

**Priority Nav Menu** is a standalone block for classic menus (Appearance > Menus). Use it in a hybrid or classic theme, or any time your menu is a classic menu. Choose a menu location or a specific menu in the block settings, or render it from PHP with `render_block()`. Requires WordPress 6.5 or later.

Both blocks share the same More button and dropdown look, so one theme.json configuration styles them together. You can use both on the same site.

= Features =

* **Automatic overflow**: items move in and out of the More dropdown as space changes
* **Mobile collapse**: optionally move every item into the dropdown on small screens (600px and below)
* **Customizable More button**: change the label, and for the Navigation variation its colors, padding and border
* **Customizable dropdown**: colors, borders, shadows, spacing and separators, per block or site-wide with theme.json
* **Submenu support**: submenus in the dropdown become accessible accordions
* **Accessible**: keyboard support (Escape closes) and ARIA attributes
* **Works with your theme**: inherits your theme's typography and colors

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/priority-plus-navigation` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. For a block-based menu: add a Navigation block and choose the "Priority Plus Navigation" variation.
4. For a classic menu: add the "Priority Nav Menu" block and choose a menu location or menu in the block settings.

== Frequently Asked Questions ==

= How does the Priority Plus pattern work? =

The Priority Plus pattern prioritizes the most important navigation items by keeping them visible in the main navigation bar. When there isn't enough horizontal space for all items, less important items are automatically moved into a "More" dropdown menu. As the viewport width changes, items dynamically move in and out of the dropdown.

= Which block should I use? =

If your menu is built with the core Navigation block, use the "Priority Plus Navigation" variation of that block. If your menu is a classic menu from Appearance > Menus (common in hybrid and classic themes), use the "Priority Nav Menu" block.

= Can I customize the "More" button text? =

Yes. For the Navigation variation, change "Button Label" in the Priority Plus Settings panel (Styles tab). For Priority Nav Menu, change "Toggle label" in the Overflow panel. The default is "More".

= Does it work with nested navigation items? =

Yes. Items with submenus in the dropdown are converted to accessible accordions. In the Navigation variation they respect the core "Open submenus on click" setting. Priority Nav Menu supports three menu levels, and its submenus open on click or tap.

= How does it work with WordPress's responsive overlay menu? =

This applies to the Navigation variation. Priority Nav Menu has no overlay menu; use its "Collapse all items on mobile" setting instead.


Priority Plus Navigation intelligently integrates with WordPress core navigation overlay menu settings:

* **Never**: Priority Plus is always active across all screen sizes
* **Mobile**: Priority Plus works on desktop and automatically disables when the hamburger menu activates
* **Always**: Not compatible - selecting it in the editor switches the overlay back to "Mobile" (with an explanatory notice), and Priority Plus is disabled on the frontend if the attribute is ever set to "Always"

= Does it work with classic menus (Appearance > Menus)? =

Yes, with the "Priority Nav Menu" block. Add it, then choose a menu location or a specific menu in the block settings. It supports up to three menu levels and left, center, right or space-between justification. Menu locations only appear if your theme registers them; otherwise, choose a menu directly.

= Can I use it in a hybrid or classic theme? =

Yes. Register a menu location, then render the block from a template such as header.php:

`echo render_block( array( 'blockName' => 'priority-plus-navigation/priority-nav-menu', 'attrs' => array( 'menuLocation' => 'primary' ), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() ) );`

See the plugin's documentation for a full walkthrough.

= Is it accessible? =

Yes, the block is built with accessibility in mind, supporting keyboard navigation and providing proper ARIA labels for screen readers.

= Can I style the dropdown menu? =

Yes, for both blocks. You can control:

* Background color, item text color, and hover colors
* Separate submenu colors for nested accordion items
* Item spacing and hover effects
* Multi-level navigation indentation
* Box shadow, border radius, and item separators

For the Navigation variation, use the "Customize Dropdown Menu" button in the block inspector, or set site-wide defaults in theme.json. For Priority Nav Menu, use theme.json (the same settings apply) or CSS.

= Can I style the More button on Priority Nav Menu? =

Yes, with CSS variables such as `--priority-plus-navigation--background` and `--priority-plus-navigation--padding`, set on the block. It has no inspector controls for the button yet. See the styling guide in the plugin's docs folder.

== Screenshots ==

1. Priority Plus Navigation provides a highly customizable responsive variation of the core navigation block.
2. Priority Plus is a variation of the core navigation block and allows for an easy transition.
3. Several controls are available to customize your priority menu to fit your site design.