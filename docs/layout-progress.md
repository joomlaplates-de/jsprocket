# Progress bars

Percentages as bars or rings, e.g. skills or ratings.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Skills
- Ratings and survey results
- Project progress

**Content sources:** Own Entries (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/progress/tmpl/bars.svg" width="240" alt=""><br>**Bars** `bars` | <img src="../src/com_jsprocket/site/layouts/progress/tmpl/rings.svg" width="240" alt=""><br>**Rings** `rings` |

## Step by step

1. Create a widget with the layout **Progress**: bars or rings.
2. One entry per value: title, field *Percent*, optional *Value text* (e.g. “4.8 / 5”) and colour.

## Examples

The screenshots show the widgets of the demo page “Progress bars” – open it to try them live.

![Bars – Theme “Bars”, one below the other, medium size.](images/progress-476.webp)

**Bars** – Theme “Bars”, one below the other, medium size.

![Rings – Theme “Rings”, four side by side, own colours, “4.8” instead of 96 %.](images/progress-477.webp)

**Rings** – Theme “Rings”, four side by side, own colours, “4.8” instead of 96 %.

![Bars in two columns – Large bars, fast, value as text (“4.6 / 5”) and a short text per entry.](images/progress-478.webp)

**Bars in two columns** – Large bars, fast, value as text (“4.6 / 5”) and a short text per entry.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Columns** | Automatic · 1 · 2 · 3 · 4 · 5 · 6 | Automatic | Automatic = bars one below the other, rings side by side (at most 4). |
| **Size** | Small · Medium · Large | Medium |  |
| **Value** | Hide · Show | Show |  |
| **Count-up animation** | None · Fast · Normal · Slow | Normal |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Percent** |  |
| **Value text** | Shown instead of the percentage, e.g. “4.8 / 5”. |
| **Colour** | Empty = accent colour. |

## Tips

- Bars and rings are announced as progress bars with their value by screen readers.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/progress/<theme>.php` (themes: `bars`, `rings`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
