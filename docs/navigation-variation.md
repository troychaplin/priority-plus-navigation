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
