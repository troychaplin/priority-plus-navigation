
=== Priority Plus Navigation ===

Contributors:      areziaal
Tags:              block, navigation, responsive, priority-plus
Requires at least: 6.5
Requires PHP:      7.4
Tested up to:      7.0
Stable tag:        1.1.0
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Adds Priority Plus pattern to core Navigation block. Moves overflow items into responsive "More" dropdown as the users viewport narrows.

== Description ==

Priority Nav extends the core WordPress Navigation block as a variation, implementing the Priority Plus design pattern. It displays the most important navigation items in the main menu bar and automatically moves overflow items into a "More" dropdown menu (default label: "Browse") when horizontal space is limited.

Key Features:

* **Automatic Overflow Detection**: Continuously monitors available space and adjusts navigation visibility
* **Responsive by Design**: Adapts to any screen size or container width
* **Customizable Styling**: Per-block dropdown menu styling via inspector controls, using CSS custom properties
* **Customizable Labels**: Change the "More" button text and icon
* **Seamless Integration**: Works beautifully with WordPress themes
* **Performance Optimized**: Uses ResizeObserver for efficient layout calculations
* **Accessible**: Keyboard navigation and screen reader friendly

= Two ways to use it =

* **Navigation block variation**: select the "Priority Plus" style on the core Navigation block (block-based menus).
* **Priority Nav Menu block**: a standalone block for classic menus. Pick a menu location or a specific menu from Appearance > Menus. Requires WordPress 6.5 or later.

Perfect for sites with many navigation items that need to work across all device sizes without compromising usability.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/priority-plus-navigation` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Add a Navigation block and select the "Priority Plus Navigation" variation, or search for "Priority Plus Navigation" in the block inserter
4. Configure your navigation using the familiar WordPress navigation tools

== Frequently Asked Questions ==

= How does the Priority Plus pattern work? =

The Priority Plus pattern prioritizes the most important navigation items by keeping them visible in the main navigation bar. When there isn't enough horizontal space for all items, less important items are automatically moved into a "More" dropdown menu. As the viewport width changes, items dynamically move in and out of the dropdown.

= Can I customize the "More" button text? =

Yes! In the block inspector panel, you can customize both the "More" button label (default: "Browse") and choose from different icons: none (default), chevron down, plus, or menu symbols.

= Does it work with nested navigation items? =

Yes! Items with submenus in the dropdown are converted to accessible accordions that respect the Core Navigation "Open submenus on click" setting.

= How does it work with WordPress's responsive overlay menu? =

Priority Plus Navigation intelligently integrates with WordPress core navigation overlay menu settings:

* **Never**: Priority Plus is always active across all screen sizes
* **Mobile**: Priority Plus works on desktop and automatically disables when the hamburger menu activates
* **Always**: Not compatible - selecting it in the editor switches the overlay back to "Mobile" (with an explanatory notice), and Priority Plus is disabled on the frontend if the attribute is ever set to "Always"

= Does it work with classic menus (Appearance > Menus)? =

Yes. Add the "Priority Nav Menu" block, then choose a menu location or a specific menu in the block settings. It supports up to three menu levels, left/center/right justification, and the same dropdown styling tokens as the Navigation variation. Menu locations only appear if your theme registers them; otherwise, choose a menu directly.

= Is it accessible? =

Yes, the block is built with accessibility in mind, supporting keyboard navigation and providing proper ARIA labels for screen readers.

= Can I style the dropdown menu? =

Absolutely! The dropdown menu can be fully customized through the block inspector. You can control:

* Background color, item text color, and hover colors
* Separate submenu colors for nested accordion items
* Item spacing and hover effects
* Multi-level navigation indentation
* Box shadow, border radius, and item separators

== Screenshots ==

1. Priority Plus Navigation provides a highly customizable responsive variation of the core navigation block.
2. Priority Plus is a variation of the core navigation block and allows for an easy transition.
3. Several controls are available to customize your priority menu to fit your site design.