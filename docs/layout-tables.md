# Tables

Pricing and comparison tables with a highlighted entry.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Pricing tables
- Comparison of plans or packages

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |
| --- |
| <img src="../src/com_jsprocket/site/layouts/tables/tmpl/default.svg" width="240" alt=""><br>**Pricing Cards** `default` |

## Step by step

1. Create a widget with the layout **Tables**.
2. One entry per plan: title = plan name, fields *Price* and *Price Suffix* (e.g. “/ month”), *Features* with one feature per line.
3. Start a feature line with `-` to show it as “not included”.
4. Switch on *Highlight* for the recommended plan and add a *Badge* such as “Popular”.

## Examples

The screenshots show the widgets of the demo page “Tables” – open it to try them live.

![Three columns with highlighted plan – Centered, the middle plan is highlighted and has a badge.](images/tables-452.webp)

**Three columns with highlighted plan** – Centered, the middle plan is highlighted and has a badge.

![Four columns with images, left aligned – Image on top, text aligned left.](images/tables-453.webp)

**Four columns with images, left aligned** – Image on top, text aligned left.

![Two columns – Simple comparison of two plans.](images/tables-454.webp)

**Two columns** – Simple comparison of two plans.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Columns** | 2 · 3 · 4 · 5 | 3 | Maximum number of columns. Fewer columns are used automatically when the space is narrow. |
| **Alignment** | Centre · Left | Centre |  |
| **Image** | Hide · Show | Hide |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Price (Tables)** |  |
| **Price Suffix** |  |
| **Features** | One feature per line. Start a line with - for a feature that is not included. |
| **Badge** |  |
| **Highlight** |  |

## Tips

- The link of the entry becomes the button of the plan.
- A price such as “Call” or “On request” is fine – the field is free text.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/tables/<theme>.php` (themes: `default`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
