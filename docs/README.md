# Priority Plus Navigation documentation

Priority Plus Navigation keeps a menu on one line. When items don't fit, the last ones move into a "More" dropdown, and they move back as the screen gets wider.

The plugin has **two blocks**. Start by picking the right one.

| If your menu is... | Use | Guide |
|---|---|---|
| A block-based menu built with the core **Navigation** block | **Priority Plus Navigation** (a variation of the Navigation block) | [navigation-variation.md](navigation-variation.md) |
| A classic menu from **Appearance > Menus**, or you're in a hybrid or classic theme | **Priority Nav Menu** (a standalone block) | [priority-nav-menu-block.md](priority-nav-menu-block.md) |

There is a side-by-side comparison in the [main README](../README.md#which-block-do-i-need).

## I want to...

| Goal | Read |
|---|---|
| Add the Priority Plus behavior to a Navigation block | [navigation-variation.md](navigation-variation.md) |
| Show a classic WordPress menu with overflow | [priority-nav-menu-block.md](priority-nav-menu-block.md) |
| Put the menu in my hybrid theme's header | [Hybrid theme walkthrough](priority-nav-menu-block.md#hybrid-theme-walkthrough) |
| Use the Navigation block variation in a hybrid theme | [Using it in a hybrid or classic theme](navigation-variation.md#using-it-in-a-hybrid-or-classic-theme) |
| Change the More button label or turn off mobile collapse | The **Configure it** section of either guide |
| Change colors, borders, shadows or spacing | [styling.md](styling.md) |
| Style the dropdown for my whole site | [styling.md: theme.json](styling.md#using-themejson) |
| Fix something that isn't working | The **Troubleshooting** section of [priority-nav-menu-block.md](priority-nav-menu-block.md#troubleshooting) or [styling.md](styling.md#troubleshooting) |

## The Priority+ pattern

Traditional navigation runs into trouble on small screens: items wrap or overflow, a hamburger menu hides everything, and mega menus are hard to maintain. Priority+ is a middle path:

1. **Wide screens**: all items are visible.
2. **Medium screens**: the least important items (the ones at the end) move into the More dropdown.
3. **Narrow screens**: only the most important items stay visible.
4. **Mobile**: optionally, everything moves into the dropdown.

It adjusts continuously as the window changes size, so important items stay discoverable and nothing breaks the layout.

## For developers

| Document | What's in it |
|---|---|
| [how-it-works.md](how-it-works.md) | The overflow algorithm, width caching, hamburger detection, mobile collapse, accordions, and how Priority Nav Menu differs |
| [architecture.md](architecture.md) | File map, the PHP classes, JavaScript modules, CSS architecture, design tokens, and data flow for both blocks |

The [planned-updates](../planned-updates/README.md) folder holds the roadmap.

## Support

For issues, questions or contributions, visit the plugin repository.
