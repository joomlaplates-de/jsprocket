# Counter

Large numbers that count up while scrolling.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Key figures (“1,250 customers”)
- Statistics on the home page

**Content sources:** Own Entries (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/counter/tmpl/default.svg" width="240" alt=""><br>**Numbers** `default` | <img src="../src/com_jsprocket/site/layouts/counter/tmpl/cards.svg" width="240" alt=""><br>**Cards** `cards` |

## Step by step

1. Create a widget with the layout **Counter**.
2. One entry per number: field *Number* (e.g. `1250` or `4.8`), title = label below the number, optional *prefix* (€), *suffix* (+, %) and icon.

## Examples

The screenshots show the widgets of the demo page “Counter” – open it to try them live.

![Numbers with icons – Theme “Numbers”, automatic columns, Font Awesome icons, centered.](images/counter-474.webp)

**Numbers with icons** – Theme “Numbers”, automatic columns, Font Awesome icons, centered.

![Cards with decimals and text – Theme “Cards”, 3 columns, slow count-up, aligned left, “4.8” keeps its decimal.](images/counter-475.webp)

**Cards with decimals and text** – Theme “Cards”, 3 columns, slow count-up, aligned left, “4.8” keeps its decimal.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Columns** | Automatic · 2 · 3 · 4 · 5 · 6 | Automatic | Automatic = one column per number, at most 4. |
| **Count-up animation** | None · Fast · Normal · Slow | Normal |  |
| **Icons** | Hide · Show | Show |  |
| **Alignment** | Centre · Left | Centre |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Number** | e.g. 1250 or 4.8 – the title is the label below the number. |
| **Before the number** |  |
| **After the number** |  |
| **Icon** | Font Awesome classes, e.g. fa-solid fa-star (Font Awesome is part of Joomla). |

## Tips

- The final number is in the HTML (search engines, no JavaScript); it counts up once it is visible.
- Thousands separators follow the site language.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/counter/<theme>.php` (themes: `default`, `cards`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
