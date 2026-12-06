# Tabs

Content in tabs, on top or on the left.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Services or product features in little space
- Step-by-step instructions
- Several short texts with an image each

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |
| --- |
| <img src="../src/com_jsprocket/site/layouts/tabs/tmpl/default.svg" width="240" alt=""><br>**Default** `default` |

## Step by step

1. Create a widget with the layout **Tabs**.
2. Add one entry per tab. The title is the tab label, text and image fill the panel. The field *Icon* shows a Font Awesome icon in the tab (e.g. `fa-solid fa-star`).
3. Choose position (top or left), style (tabs, pills or underline) and the image position.

## Examples

The screenshots show the widgets of the demo page “Tabs” – open it to try them live.

![Tabs on top, image on the right – Style “Tabs”, image right, title shown in the panel, icons from Font Awesome.](images/tabs-430.webp)

**Tabs on top, image on the right** – Style “Tabs”, image right, title shown in the panel, icons from Font Awesome.

![Pills with autoplay, image on top – Style “Pills”, switches automatically every five seconds (with pause button).](images/tabs-431.webp)

**Pills with autoplay, image on top** – Style “Pills”, switches automatically every five seconds (with pause button).

![Tabs on the left, underline style – Position left, style “Underline”, image left. Falls back to tabs on top on small screens.](images/tabs-432.webp)

**Tabs on the left, underline style** – Position left, style “Underline”, image left. Falls back to tabs on top on small screens.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Tab Position** | Top · Left | Top | Tabs on the left move to the top automatically when the space is too narrow. |
| **Tab Style** | Tabs · Pills · Underline | Tabs |  |
| **Fade** | No · Yes | Yes |  |
| **Autoplay** | No · Yes | No | Switches tabs automatically until the visitor selects one. |
| **Interval (seconds)** | Number 2–60 | 6 | Time until the next entry is shown. (only shown for some settings) |
| **Image Position** | Top · Left · Right | Right |  |
| **Title in Panel** | Hide · Show | Show | Repeat the tab title as heading inside the panel. |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Icon** | Font Awesome classes, e.g. fa-solid fa-star (Font Awesome is part of Joomla). |

## Tips

- Tabs on the left move to the top automatically when the space is too narrow (e.g. on phones).
- The tabs work with the keyboard (arrow keys) and are announced correctly by screen readers.
- Autoplay switches the tabs until the visitor selects one; a pause button is shown.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/tabs/<theme>.php` (themes: `default`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
