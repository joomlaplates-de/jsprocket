# Portfolio

Projects as grid/masonry or as stripes. A click opens the Joomla article (or the entry) in a modal.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Tips](#tips)

## Good for

- Project portfolios whose details open in a window
- Case studies from Joomla articles

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/portfolio/tmpl/grid.svg" width="240" alt=""><br>**Grid / Masonry** `grid` | <img src="../src/com_jsprocket/site/layouts/portfolio/tmpl/stripes.svg" width="240" alt=""><br>**Stripes (image beside text)** `stripes` |

## Step by step

1. Create a category for your projects and write one Joomla article per project (intro image + text).
2. Create a widget with the layout **Portfolio**, source *Joomla Articles*, and choose the category.
3. Choose the theme: Grid / Masonry or Stripes (slider with image beside text).
4. Under *Click Opens* choose Modal: the article opens in a window on top of the page (split, centered or full screen).

## Examples

The screenshots show the widgets of the demo page “Portfolio” – open it to try them live.

![Masonry with filter and “load more” – modal “split” – Source “Joomla articles” (category Demo Portfolio), 3 columns, title fades in on hover, filter by tags, 6 projects at first, 3 more per click. The modal shows the picture on the left and the article on the right.](images/portfolio-465.webp)

**Masonry with filter and “load more” – modal “split”** – Source “Joomla articles” (category Demo Portfolio), 3 columns, title fades in on hover, filter by tags, 6 projects at first, 3 more per click. The modal shows the picture on the left and the article on the right.

![Square grid, title below – modal “centered” – 4 columns, 1:1, small spacing, black and white until hover. The modal opens as a window in the middle of the page.](images/portfolio-466.webp)

**Square grid, title below – modal “centered”** – 4 columns, 1:1, small spacing, black and white until hover. The modal opens as a window in the middle of the page.

![Stripes, image left – modal “full screen” – One stripe at a time, previous/next and dots. The modal shows a wide picture on top and the article below.](images/portfolio-467.webp)

**Stripes, image left – modal “full screen”** – One stripe at a time, previous/next and dots. The modal shows a wide picture on top and the article below.

![Two stripes, alternating – own entries – Own entries instead of articles: the text is written in the widget and appears in the modal. Image 40 %, alternating sides, autoplay with pause button.](images/portfolio-468.webp)

**Two stripes, alternating – own entries** – Own entries instead of articles: the text is written in the widget and appears in the modal. Image 40 %, alternating sides, autoplay with pause button.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Click Opens** | Modal window · Article page | Modal window | Modal: the article is loaded into a window on top of the page; the address bar shows the article URL, the back button closes it. Page: normal link. |
| **Modal Style** | Split (image \| text) · Centered window · Full screen | Split (image \| text) | Split: image left, text right. Centered: window in the middle, image on top. Full screen: wide image on top, text below. (only shown for some settings) |
| **Theme “Grid / Masonry”** |  |  |  |
| **Arrangement** | Masonry · Grid | Masonry |  |
| **Columns** | 2 · 3 · 4 · 5 · 6 | 3 | Maximum number of columns. Fewer columns are used automatically when the space is narrow. |
| **Image Ratio** | 1:1 · 4:3 · 3:2 · 16:9 · 3:4 | 4:3 | (only shown for some settings) |
| **Spacing** | None · Small · Medium · Large | Medium |  |
| **Title** | Fade in on hover · On the picture, bottom · Below the picture · None | Fade in on hover | Fade in: title on a veil on hover. Bottom: always visible on the picture. Below: under the picture. |
| **Hover Effect** | Zoom · Grayscale to Colour · None | Zoom |  |
| **Filter** | None · Category · Tags / keywords | None | Buttons above the grid. Category = category of the article (or subtitle of own entries). |
| **Pictures Shown** | Number 0– | 0 | Number of entries shown at first; more with the “Load more” button. 0 = show all. |
| **Pictures per “Load more”** | Number 0– | 0 | How many pictures each click reveals. 0 = same as “Pictures Shown”. (only shown for some settings) |
| **Theme “Stripes”** |  |  |  |
| **Stripes per View** | 1 · 2 | 1 | 2 stripes side by side only on wide areas, otherwise 1. |
| **Image Position** | Left · Right · Alternating | Left |  |
| **Image Width** | 40 % · 50 % · 60 % | 50 % |  |
| **Arrows** | Hide · Show | Show |  |
| **Indicators (Dots)** | Hide · Show | Show |  |
| **Autoplay** | No · Yes | No |  |
| **Interval (seconds)** | Number 2–60 | 6 | (only shown for some settings) |

## Tips

- The address bar shows the article URL while the modal is open, and the back button closes it – links can be shared.
- The filter can use the article categories or the tags.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/portfolio/<theme>.php` (themes: `grid`, `stripes`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
