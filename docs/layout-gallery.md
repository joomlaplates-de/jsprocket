# Gallery

Image gallery as grid or masonry with lightbox and “load more”. Pictures from own entries or a folder.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Photo galleries with a lightbox
- All pictures of a folder without typing anything
- Masonry walls

**Content sources:** Own Entries, Image Folder, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/gallery/tmpl/grid.svg" width="240" alt=""><br>**Grid (tile sizes)** `grid` | <img src="../src/com_jsprocket/site/layouts/gallery/tmpl/masonry.svg" width="240" alt=""><br>**Masonry (original proportions)** `masonry` |

## Step by step

1. Create a widget with the layout **Gallery**: theme Grid (tiles in a fixed ratio, with tile sizes) or Masonry (original proportions).
2. Source *Image Folder*: choose a folder inside `/images` – every picture in it is shown, new pictures appear automatically. Source *Own Entries*: pictures with title and text.
3. Set columns, spacing, hover effect and whether the lightbox is used.
4. “Load more”: set *Pictures Shown* (e.g. 12) and *Pictures per “Load more”* (e.g. 6).

## Examples

The screenshots show the widgets of the demo page “Gallery” – open it to try them live.

![Grid with tile sizes – own entries – Theme “Grid”, 4 columns, 4:3. Single pictures are big, wide or tall. Titles appear on hover; title and text are shown in the lightbox.](images/gallery-461.webp)

**Grid with tile sizes – own entries** – Theme “Grid”, 4 columns, 4:3. Single pictures are big, wide or tall. Titles appear on hover; title and text are shown in the lightbox.

![Masonry from a folder with “load more” – Source “Image folder” (images/jps-demo-gallery). 12 pictures at first, 8 more per click. No texts – folder galleries only show the pictures.](images/gallery-462.webp)

**Masonry from a folder with “load more”** – Source “Image folder” (images/jps-demo-gallery). 12 pictures at first, 8 more per click. No texts – folder galleries only show the pictures.

![Square grid from a folder, no spacing – 6 columns, 1:1, no gaps, black and white until hover, 18 pictures at first, 6 more per click.](images/gallery-463.webp)

**Square grid from a folder, no spacing** – 6 columns, 1:1, no gaps, black and white until hover, 18 pictures at first, 6 more per click.

![Masonry with captions – 3 columns, large spacing, captions always visible, 6 pictures at first.](images/gallery-464.webp)

**Masonry with captions** – 3 columns, large spacing, captions always visible, 6 pictures at first.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Columns** | 2 · 3 · 4 · 5 · 6 | 4 | Maximum number of columns. Fewer columns are used automatically when the space is narrow. |
| **Image Ratio** | 1:1 · 4:3 · 3:2 · 16:9 · 3:4 · 2:3 | 1:1 | Only for the grid theme. Masonry always keeps the proportions of the pictures. |
| **Spacing** | None · Small · Medium · Large | Medium |  |
| **Pictures Shown** | Number 0– | 0 | Number of pictures shown at first. More can be revealed with the “Load more” button. 0 = show all. |
| **Pictures per “Load more”** | Number 0– | 0 | How many pictures each click reveals. 0 = same as “Pictures Shown”. (only shown for some settings) |
| **Lightbox** | No · Yes | Yes | A click on a picture opens it large in a popup where visitors can browse through the gallery. |
| **Text in Lightbox** | Hide · Show | Show | Shows title and text of the entry below the large picture (not for folder galleries). (only shown for some settings) |
| **Title on Picture** | None · On hover · Always | On hover | Title and subtitle of own entries on the picture. Folder galleries never show texts. |
| **Hover Effect** | Zoom · Grayscale to Colour · Darken · None | Zoom |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Tile Size (Mosaic)** | Only for the grid theme: wide = 2 columns, tall = 2 rows, big = 2 × 2. |

## Tips

- Folder galleries never show texts; the file name is used as alt text. For important pictures use own entries with a real description.
- The lightbox works with arrow keys, Escape and swiping.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/gallery/<theme>.php` (themes: `grid`, `masonry`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
