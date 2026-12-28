# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

Prefix the change with one of these keywords:

-   _Added_: for new features.
-   _Changed_: for changes in existing functionality.
-   _Deprecated_: for soon-to-be removed features.
-   _Removed_: for now removed features.
-   _Fixed_: for any bug fixes.
-   _Security_: in case of vulnerabilities.

## [Unreleased]

## [2.0.1]

-   _Fixed_: Fatal error `Class "PriorityPlusNavigation\Menu_Block" not found` after updating to 2.0.0 on sites where another Composer autoloader (for example a project-level `vendor/autoload.php`) already knew about the plugin. The bundled autoloader was skipped whenever `Plugin_Paths` was already defined, so an out-of-date classmap from 1.x that lacked the new 2.0 classes was used instead. The plugin now always loads its bundled `vendor/autoload.php` when present

## [2.0.0]

-   _Changed_: Switched the package manager from npm to pnpm (pinned with the `packageManager` field). `package-lock.json` is replaced by `pnpm-lock.yaml`, the CI build installs with `pnpm install --frozen-lockfile`, and Node.js 22+ is now required to match the upgraded `@wordpress/scripts` toolchain
-   _Added_: **Priority Nav Menu** block (`priority-plus-navigation/priority-nav-menu`) that renders a classic WordPress nav menu (a theme menu location or a specific menu from Appearance > Menus) with Priority Plus overflow. It reuses the plugin's More button and dropdown markup, CSS classes and theme.json tokens, and is built on the Interactivity API
-   _Added_: Shared `_more-dropdown.scss` mixins so the core/navigation variation and the new block use one set of More button and dropdown styles (compiled variation CSS is unchanged)
-   _Changed_: Minimum WordPress version raised from 6.0 to 6.5 (required for script modules and the Interactivity API)
-   _Fixed_: `Block_Renderer` now enables Priority Plus only when the block has the `is-style-priority-plus-navigation` class, matching the frontend script and styles. Previously `priorityPlusEnabled` alone made the PHP inject data attributes while the script never ran. Blocks inserted via the variation are unaffected, since they always carry the class
-   _Added_: Docs for using the Navigation variation in a hybrid theme (classic menu as core Navigation blocks, or a `wp_navigation` reference)
-   _Changed_: Documentation reorganized around the two blocks: a which-block comparison in the README, a dedicated guide for each block (`docs/navigation-variation.md`, `docs/priority-nav-menu-block.md`), a hybrid theme walkthrough, and a refocused styling guide. Fixed the default More label and icon claims in `readme.txt`
-   _Changed_: Build now runs `wp-scripts` with `--experimental-modules` so the new block's `view.js` ships as a script module
-   _Added_: `ColorToolsPanel` component replicating core's private color panel wrapper (`color-block-support-panel` class, `hasInnerWrapper`, first/last item classes) for identical grouped-item styling
-   _Changed_: Migrated `useSetting` to `useSettings` (stable block editor API)
-   _Changed_: Border controls updated to use stable `BorderBoxControl` and `BorderRadiusControl` imports, replacing experimental aliases
-   _Changed_: Replaced `PanelColorSettings` with `ColorGradientSettingsDropdown` and `useMultipleOriginColorsAndGradients` in the button color panel, menu color panel, and submenu color panel — matches core's own color control pattern and restores the CSS grid layout shared by all other panels
-   _Changed_: Replaced regex-based HTML attribute injection in `Block_Renderer` with `WP_HTML_Tag_Processor`, aligning with core's own render-block pattern
-   _Changed_: Frontend assets now register early on `wp_enqueue_scripts` and enqueue at render time, so scripts and styles only load on pages that contain a Priority+ navigation block
-   _Changed_: Updated FAQ entry for the "Always" overlay option to reflect the new normalize-to-mobile behaviour
-   _Fixed_: Editor "More" button preview now renders inside the navigation block, so it inherits the nav's typography and follows the left / center / right / space-between justification together with the menu items; the editor no longer forces items to `flex-start`
-   _Fixed_: Menus built from a Page List block no longer wrap or squeeze at narrow widths; each page is now treated as its own item, so pages overflow into the More dropdown one at a time
-   _Fixed_: The "Always" overlay info notice in the block inspector now has the same 16px side padding as core's panels instead of touching the sidebar edges
-   _Removed_: `addDisableAlwaysOption` HOC that manipulated the DOM to disable the "Always" overlay button; selecting "Always" now normalizes back to "Mobile" via an effect, with an explanatory inspector notice


## [1.1.0]

-   _Added_: Editor preview of the More button that reflects label, colors, and padding settings
-   _Added_: Transform to convert Priority Plus Navigation back to standard Navigation block
-   _Added_: Mobile collapse option to collapse all items into the toggle button at the mobile breakpoint (enabled by default)
-   _Added_: Button border controls (color, width, style) with per-side support in new "Priority Plus Button Border" panel
-   _Added_: Button border radius control with per-corner support
-   _Changed_: All items can now move into the dropdown when space is insufficient, removing the forced minimum of one visible item
-   _Changed_: Refactored constants into structured design tokens (`src/tokens.js`) and runtime config (`src/config.js`), replacing flat `DEFAULT_*` exports
-   _Changed_: Refactored CSS custom properties to use readable `--ppn-dropdown-*` aliases defined in a single `@mixin dropdown-aliases` in `_variables.scss`, shared by both frontend and editor stylesheets
-   _Fixed_: Navigation items and More button no longer wrap to a second line
-   _Fixed_: Initial page load now correctly calculates overflow and shows the More button
-   _Fixed_: Items correctly restore from mobile collapse when resizing to desktop
-   _Fixed_: More button chevron icon spacing — offset SVG internal padding so the arrow sits flush with the button's right edge (frontend and editor)
-   _Fixed_: Clicking the More button preview in the editor now selects the Priority Plus Navigation block instead of the parent block
-   _Fixed_: Resolved all 36 CSS lint errors (`no-descending-specificity`, `no-duplicate-selectors`) by restructuring SCSS selector order and grouping submenu styles per selector

## [1.0.0]

### Core

-   _Added_: Priority Plus Navigation as a block variation of the core Navigation block
-   _Added_: Automatic overflow detection using ResizeObserver to show/hide items based on available space
-   _Added_: Dynamic "More" dropdown that collects overflow navigation items
-   _Added_: Support for multiple Priority Plus Navigation instances on the same page
-   _Added_: Width caching and requestAnimationFrame for performant resize calculations

### Editor Controls

-   _Added_: Customizable "More" button label
-   _Added_: Button color controls for text, background, and hover states
-   _Added_: Button padding controls with theme spacing size support
-   _Added_: Dropdown customizer modal with live preview
-   _Added_: Dropdown menu color controls (background, item text, hover states)
-   _Added_: Dropdown border controls with per-side support, radius, and box shadow
-   _Added_: Dropdown item padding and separator styling
-   _Added_: Submenu color controls (background, text, hover states)
-   _Added_: Submenu indentation control for nested menu levels
-   _Added_: Reset to defaults for all dropdown styles

### Submenu & Accordion Support

-   _Added_: Accordion pattern for nested submenus within the dropdown
-   _Added_: Click mode (full button toggle) and arrow mode (separate toggle button) based on core submenu settings
-   _Added_: Keyboard navigation with Escape key to close dropdowns and accordions
-   _Added_: Full ARIA support for accordion expand/collapse states

### Overlay Menu Compatibility

-   _Added_: Automatic detection of WordPress overlay/hamburger menu state
-   _Added_: Priority Plus disables when hamburger menu is active, re-enables on desktop
-   _Changed_: "Always" overlay option is prevented and auto-converted to "Mobile" with editor notice

### Theme Integration

-   _Added_: theme.json support via `settings.custom.priorityPlusNavigation.dropdown` path
-   _Added_: CSS custom properties for all styling options
-   _Added_: WordPress preset value support (spacing sizes, colors)
-   _Added_: Block-level overrides that take precedence over theme.json defaults