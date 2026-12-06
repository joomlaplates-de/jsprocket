# Mosaic

Tile grid with tag filter, sorting and load more.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Portfolios and references with a filter
- Blog overviews with tags
- Image walls with different tile sizes

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/mosaic/tmpl/default.svg" width="240" alt=""><br>**Cards** `default` | <img src="../src/com_jsprocket/site/layouts/mosaic/tmpl/gallery.svg" width="240" alt=""><br>**Gallery (image tiles)** `gallery` |

## Step by step

1. Create a widget with the layout **Mosaic**. Theme *Cards* shows image, title and text; theme *Gallery* shows image tiles.
2. Give the entries tags: Joomla tags and/or *Own Keywords* (comma-separated). With Joomla articles as source the article tags are used.
3. Switch on the tag filter and, if wanted, sorting and “Load more” (*Entries per View*).
4. Gallery theme: the field *Tile Size* per entry makes tiles wide, tall or big.

## Examples

The screenshots show the widgets of the demo page “Mosaic” – open it to try them live.

![Cards with filter, sorting and load more – Theme “Cards”, 3 columns, 4:3, filter by own keywords, sort by title or date, six tiles per step.](images/mosaic-437.webp)

**Cards with filter, sorting and load more** – Theme “Cards”, 3 columns, 4:3, filter by own keywords, sort by title or date, six tiles per step.

![Masonry gallery – Theme “Gallery”, masonry with original image ratios, 4 columns, filter on.](images/mosaic-438.webp)

**Masonry gallery** – Theme “Gallery”, masonry with original image ratios, 4 columns, filter on.

![Tile grid with big, wide and tall tiles – Theme “Gallery”, square grid; the tile size is set per entry.](images/mosaic-439.webp)

**Tile grid with big, wide and tall tiles** – Theme “Gallery”, square grid; the tile size is set per entry.

![Articles with Joomla tags – Source “Joomla articles”: the filter uses the Joomla tags of the articles.](images/mosaic-440.webp)

**Articles with Joomla tags** – Source “Joomla articles”: the filter uses the Joomla tags of the articles.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Columns** | 2 · 3 · 4 · 5 · 6 | 3 | Maximum number of columns. Fewer columns are used automatically when the space is narrow. |
| **Arrangement** | Grid · Masonry | Grid | Grid: tiles of equal height. Masonry: tiles keep their natural height. The gallery theme always uses the grid. |
| **Image Ratio** | Original · 1:1 · 4:3 · 3:2 · 16:9 · 3:4 | 4:3 | (only shown for some settings) |
| **Tag Filter** | Hide · Show | Show |  |
| **Only These Tags** | Text | – | Comma-separated. Leave empty to use all tags of the entries. (only shown for some settings) |
| **Sorting** | Hide · Show | Hide | Lets visitors sort by title or date. |
| **Entries per View** | Number 0– | 0 | Number of entries shown first. Further entries appear with the button Load More. 0 = show all. |
| **Tags on Cards** | Hide · Show | Show |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Tile Size (Mosaic)** | Wide = 2 columns, tall = 2 rows (gallery theme), big = both. |

## Tips

- *Only These Tags* limits the filter buttons to a few tags, e.g. “Web, Print, Branding”.
- Filtering and sorting run in the browser with a smooth animation; “Load more” loads no new page.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/mosaic/<theme>.php` (themes: `default`, `gallery`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
