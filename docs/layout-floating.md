# Floating Buttons

Coloured buttons at the window edge: only the icon is visible, on hover the button slides out with its text.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- A contact button that is always visible
- Call, WhatsApp or newsletter buttons

**Content sources:** Own Entries (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/floating/tmpl/slide.svg" width="240" alt=""><br>**Slide out from the edge** `slide` | <img src="../src/com_jsprocket/site/layouts/floating/tmpl/expand.svg" width="240" alt=""><br>**Round, grow into a pill** `expand` |

## Step by step

1. Create a widget with the layout **Floating Buttons**: slide out from the edge, or round buttons that grow into a pill.
2. One entry per button: title = text, icon, link and – if wanted – an own *Button colour*.
3. Set the width when open, the window edge and the vertical position.

## Examples

The screenshots show the widgets of the demo page “Floating Buttons” – open it to try them live.

![Slide out on the right – Theme “Slide out from the edge”: attached to the right edge, 240 pixels wide when open. One colour per button (accent colour, green, orange).](images/floating-492.webp)

**Slide out on the right** – Theme “Slide out from the edge”: attached to the right edge, 240 pixels wide when open. One colour per button (accent colour, green, orange).

![Round buttons on the left – Theme “Round, grow into a pill”: small round buttons with some space to the edge, they grow to 200 pixels. Hidden on phones.](images/floating-493.webp)

**Round buttons on the left** – Theme “Round, grow into a pill”: small round buttons with some space to the edge, they grow to 200 pixels. Hidden on phones.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Window edge** | Left · Right | Right |  |
| **Vertical position (%)** | Number 5–95 | 50 | Middle of the bar in percent of the window height: 50 = centred, 30 = upper third. |
| **Size** | Small · Medium · Large | Medium |  |
| **Width when open (px)** | Number 140–480 | 240 | Width of a button with its text, 140–480 pixels. |
| **Button colour** | Colour (empty = default) | – | Default for all buttons (empty = accent colour of the template). Every entry can have its own colour. |
| **Text and icon colour** | Colour (empty = default) | #ffffff |  |
| **Hide on small screens** | Always show · Hide on phones · Hide on phones and tablets | Always show |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Icon** | Font Awesome classes, e.g. fa-solid fa-star (Font Awesome is part of Joomla). |
| **Button colour** | Own colour for this button (Floating Buttons). Empty = button colour of the widget. |

## Tips

- On touch screens the first tap opens the button and the second tap follows the link.
- White text needs a dark button: choose colours with a contrast of at least 4.5:1.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/floating/<theme>.php` (themes: `slide`, `expand`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
