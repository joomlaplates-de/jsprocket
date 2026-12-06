# Icon Nav

Icon buttons fixed at the left or right window edge, with a tooltip – for contact, social media or jump links.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Phone, e-mail and social media always at hand
- Quick links to important pages
- “Back to top” button

**Content sources:** Own Entries (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/iconnav/tmpl/buttons.svg" width="240" alt=""><br>**Single buttons** `buttons` | <img src="../src/com_jsprocket/site/layouts/iconnav/tmpl/bar.svg" width="240" alt=""><br>**Joined bar at the edge** `bar` |

## Step by step

1. Create a widget with the layout **Icon Nav**: single buttons or a joined bar at the edge.
2. One entry per button: title (shown as tooltip and read by screen readers), field *Icon*, link (`tel:`, `mailto:`, a page or an anchor such as `#contact`).
3. Choose the window edge, vertical position, size, shape and colours.
4. Put the widget into any module position on the pages where it should appear – the bar always sits at the window edge.

## Examples

The screenshots show the widgets of the demo page “Icon Nav” – open it to try them live.

![Single buttons on the left – Theme “Single buttons”: rounded dark buttons with some space to the edge, accent colour on hover. Links to phone, e-mail, a page and the blog.](images/iconnav-490.webp)

**Single buttons on the left** – Theme “Single buttons”: rounded dark buttons with some space to the edge, accent colour on hover. Links to phone, e-mail, a page and the blog.

![Joined bar on the right – Theme “Joined bar”: one bar attached to the right edge, own colours (dark blue, orange on hover), placed at 40% of the window height.](images/iconnav-491.webp)

**Joined bar on the right** – Theme “Joined bar”: one bar attached to the right edge, own colours (dark blue, orange on hover), placed at 40% of the window height.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Window edge** | Left · Right | Left |  |
| **Vertical position (%)** | Number 5–95 | 50 | Middle of the bar in percent of the window height: 50 = centred, 30 = upper third. |
| **Size** | Small · Medium · Large | Medium |  |
| **Shape** | Rounded · Square · Round | Rounded |  |
| **Background** | Colour (empty = default) | – | Empty = default (dark buttons, accent colour of the template on hover / for the current dot). |
| **Icon colour** | Colour (empty = default) | – | Empty = default (dark buttons, accent colour of the template on hover / for the current dot). |
| **Background on hover** | Colour (empty = default) | – | Empty = default (dark buttons, accent colour of the template on hover / for the current dot). |
| **Icon colour on hover** | Colour (empty = default) | – | Empty = default (dark buttons, accent colour of the template on hover / for the current dot). |
| **Tooltips** | Hide · Show | Show | Shows the title of the entry next to the button on hover and keyboard focus. Hidden tooltips are still read by screen readers. |
| **Hide on small screens** | Always show · Hide on phones · Hide on phones and tablets | Always show |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Icon** | Font Awesome classes, e.g. fa-solid fa-star (Font Awesome is part of Joomla). |

## Tips

- Entries without a link are not shown.
- Keep enough contrast between background and icon colour (at least 3:1).
- On phones the bar can be hidden (*Hide on small screens*), so it does not cover the text.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/iconnav/<theme>.php` (themes: `buttons`, `bar`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
