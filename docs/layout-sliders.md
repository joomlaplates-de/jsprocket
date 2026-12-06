# Sliders

Image accordion: panels open on hover or click.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Tips](#tips)

## Good for

- An eye-catching image accordion
- Categories or services with a large picture each

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |
| --- |
| <img src="../src/com_jsprocket/site/layouts/sliders/tmpl/default.svg" width="240" alt=""><br>**Accordion** `default` |

## Step by step

1. Create a widget with the layout **Sliders**.
2. Add 3–6 entries with an image, title and short text.
3. Choose whether the panels open on hover or click, and the height.

## Examples

The screenshots show the widgets of the demo page “Sliders” – open it to try them live.

![Open on hover – Height 420 px, five panels, dark overlay, text shown.](images/sliders-455.webp)

**Open on hover** – Height 420 px, five panels, dark overlay, text shown.

![Open on click – Height 600 px, six panels, opens on click or with the arrow keys.](images/sliders-456.webp)

**Open on click** – Height 600 px, six panels, opens on click or with the arrow keys.

![Images only – Height 300 px, no overlay, no text.](images/sliders-457.webp)

**Images only** – Height 300 px, no overlay, no text.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Height** | 300 px · 360 px · 420 px · 500 px · 600 px | 420 px |  |
| **Open Panels** | On hover (and click) · On click only | On hover (and click) |  |
| **Darken Closed Panels** | No · Yes | Yes | Puts the focus on the open panel. |
| **Text** | Hide · Show | Show |  |

## Tips

- On phones the panels are stacked one below the other.
- Closed panels are darkened so the open one stands out; switch it off for bright designs.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/sliders/<theme>.php` (themes: `default`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
