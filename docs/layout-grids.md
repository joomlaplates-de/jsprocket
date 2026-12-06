# Grids

Even column grid for portfolios and galleries with hover effects.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Tips](#tips)

## Good for

- Even grids of projects, team members or products
- Image grids with hover effects

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/grids/tmpl/default.svg" width="240" alt=""><br>**Text below the Image** `default` | <img src="../src/com_jsprocket/site/layouts/grids/tmpl/overlay.svg" width="240" alt=""><br>**Text on the Image** `overlay` |

## Step by step

1. Create a widget with the layout **Grids**: text below the image or on the image.
2. Choose columns, image ratio and hover effect (zoom, lift, tilt, grayscale).

## Examples

The screenshots show the widgets of the demo page “Grids” – open it to try them live.

![Text below the image, zoom – Theme “Text below the image”, 3 columns, 4:3, zoom on hover.](images/grids-444.webp)

**Text below the image, zoom** – Theme “Text below the image”, 3 columns, 4:3, zoom on hover.

![Overlay, lift, titles only – Theme “Text on the image”, 4 columns, square, lift on hover, text hidden.](images/grids-445.webp)

**Overlay, lift, titles only** – Theme “Text on the image”, 4 columns, square, lift on hover, text hidden.

![Two columns with tilt – Theme “Text on the image”, 2 columns, 16:9, 3D tilt on hover.](images/grids-446.webp)

**Two columns with tilt** – Theme “Text on the image”, 2 columns, 16:9, 3D tilt on hover.

![Grayscale until hover – 4 columns, portrait 3:4, black and white until the mouse moves over the image, text and buttons hidden.](images/grids-447.webp)

**Grayscale until hover** – 4 columns, portrait 3:4, black and white until the mouse moves over the image, text and buttons hidden.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Columns** | 2 · 3 · 4 · 5 · 6 | 3 | Maximum number of columns. Fewer columns are used automatically when the space is narrow. |
| **Image Ratio** | 1:1 · 4:3 · 3:2 · 16:9 · 3:4 | 4:3 |  |
| **Hover Effect** | Zoom · Lift · Zoom and Tilt · Grayscale to Colour · None | Zoom |  |
| **Text** | Hide · Show | Show |  |

## Tips

- Columns are a maximum: in narrow module positions and on phones fewer columns are used automatically.
- The overview of all layouts on the home page of this site is a Grids widget.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/grids/<theme>.php` (themes: `default`, `overlay`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
