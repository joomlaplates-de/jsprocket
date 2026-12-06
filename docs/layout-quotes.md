# Quotes

Testimonials and quotes. Text = quote, title = name, subtitle = role or company, image = photo.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Customer testimonials
- Reviews with star ratings
- Quotes of team members

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/quotes/tmpl/carousel.svg" width="240" alt=""><br>**Carousel** `carousel` | <img src="../src/com_jsprocket/site/layouts/quotes/tmpl/grid.svg" width="240" alt=""><br>**Grid** `grid` |

## Step by step

1. Create a widget with the layout **Quotes**: carousel or grid.
2. One entry per quote: text = quote, title = name, subtitle = role or company, image = photo, field *Rating* = 1–5 stars.

## Examples

The screenshots show the widgets of the demo page “Quotes” – open it to try them live.

![Carousel with photo and rating – One quote per slide, autoplay, arrows and indicators.](images/quotes-458.webp)

**Carousel with photo and rating** – One quote per slide, autoplay, arrows and indicators.

![Two quotes per slide – No autoplay, no rating, no photos.](images/quotes-459.webp)

**Two quotes per slide** – No autoplay, no rating, no photos.

![Grid – Three quotes side by side.](images/quotes-460.webp)

**Grid** – Three quotes side by side.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Quotes per View** | 1 · 2 · 3 | 1 | Carousel: quotes per slide. Grid: number of columns. |
| **Autoplay** | No · Yes | Yes |  |
| **Interval (seconds)** | Number 2–60 | 7 | (only shown for some settings) |
| **Arrows** | Hide · Show | Show |  |
| **Indicators (Dots)** | Hide · Show | Show |  |
| **Rating Stars** | Hide · Show | Show |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Rating (Quotes)** |  |

## Tips

- Square photos (e.g. 300 × 300 pixels) look best; they are shown round.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/quotes/<theme>.php` (themes: `carousel`, `grid`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
