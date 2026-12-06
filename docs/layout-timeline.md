# Timeline

Milestones along a line – company history, project steps or a CV. Six designs.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Company history
- Project steps
- A CV
- The latest articles along a line

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |   |   |
| --- | --- | --- |
| <img src="../src/com_jsprocket/site/layouts/timeline/tmpl/classic.svg" width="240" alt=""><br>**Classic** `classic` | <img src="../src/com_jsprocket/site/layouts/timeline/tmpl/axis.svg" width="240" alt=""><br>**Date on the line** `axis` | <img src="../src/com_jsprocket/site/layouts/timeline/tmpl/line.svg" width="240" alt=""><br>**Line and dots** `line` |
| <img src="../src/com_jsprocket/site/layouts/timeline/tmpl/blocks.svg" width="240" alt=""><br>**Blocks** `blocks` | <img src="../src/com_jsprocket/site/layouts/timeline/tmpl/pills.svg" width="240" alt=""><br>**Icon pills** `pills` | <img src="../src/com_jsprocket/site/layouts/timeline/tmpl/circles.svg" width="240" alt=""><br>**Icon circles** `circles` |

## Step by step

1. Create a widget with the layout **Timeline** and choose one of the six designs.
2. One entry per milestone: the field *Date text* is free text (“2008”, “Spring 2015”, “Step 1”). Without it the start date is used in the chosen format.
3. Designs “Icon pills” and “Icon circles”: give each entry an icon (e.g. `fa-solid fa-flag`).
4. Choose the arrangement: alternating left and right, or all on one side.

## Examples

The screenshots show the widgets of the demo page “Timeline” – open it to try them live.

![Classic – Theme “Classic”: date badge with pointer, boxes with an arrow towards the line, pictures and a button in single entries.](images/timeline-483.webp)

**Classic** – Theme “Classic”: date badge with pointer, boxes with an arrow towards the line, pictures and a button in single entries.

![Date on the line – Theme “Date on the line”: the year sits on a wide line, tinted boxes.](images/timeline-484.webp)

**Date on the line** – Theme “Date on the line”: the year sits on a wide line, tinted boxes.

![Line and dots – Theme “Line and dots”: ring markers, a thin connector to each box, large date.](images/timeline-485.webp)

**Line and dots** – Theme “Line and dots”: ring markers, a thin connector to each box, large date.

![Blocks – Theme “Blocks”: tinted boxes with a rounded outer side, the date inside the box.](images/timeline-486.webp)

**Blocks** – Theme “Blocks”: tinted boxes with a rounded outer side, the date inside the box.

![Icon pills – Theme “Icon pills”: a Font Awesome icon per entry, boxes rounded towards the line.](images/timeline-487.webp)

**Icon pills** – Theme “Icon pills”: a Font Awesome icon per entry, boxes rounded towards the line.

![Icon circles in green – Theme “Icon circles” with its own colour (#2f9e6b) instead of the accent colour.](images/timeline-488.webp)

**Icon circles in green** – Theme “Icon circles” with its own colour (#2f9e6b) instead of the accent colour.

![Latest articles on one side – Source “Joomla articles”: the latest four blog articles, newest first, full publishing date, line on the left, transparent boxes, shortened text with “Read more”.](images/timeline-489.webp)

**Latest articles on one side** – Source “Joomla articles”: the latest four blog articles, newest first, full publishing date, line on the left, transparent boxes, shortened text with “Read more”.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Arrangement** | Alternating · One side (line on the left) | Alternating | Alternating = entries left and right of a centred line (on small screens all on one side). |
| **Order** | As entered / as in the source · Oldest first · Newest first | As entered / as in the source | Sorts by the start date (own entries) or the publishing date (articles). Entries without a date come last. |
| **Date format** | Year (2026) · Month and year (December 2026) · Full date · Only the date text | Year (2026) | Used when an entry has no date text of its own: start date (own entries) or publishing date (articles). |
| **Date size** | Small · Medium · Large | Medium |  |
| **Boxes** | White with shadow · Tinted · Transparent | White with shadow | Background of the text boxes. All variants follow the light/dark mode of the template. |
| **Colour** | Colour (empty = default) | – | Line, markers and date. Empty = accent colour of the design (template primary colour). |
| **Icons** | Hide · Show | Show | Only for the designs “Icon pills” and “Icon circles”. Entries without an icon show a clock. |
| **Title Tag** | h2 · h3 · h4 · h5 · div | h3 |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Date text** | Free text, e.g. 2008, Spring 2015 or Step 1. Empty = start date in the chosen format. |
| **Icon** | Font Awesome classes, e.g. fa-solid fa-flag – shown by the designs “Icon pills” and “Icon circles”. |

## Tips

- From a width of about 640 pixels the entries alternate; below that all entries sit next to the line.
- *Order* can sort by date, so the entry order in the form does not matter.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/timeline/<theme>.php` (themes: `classic`, `axis`, `line`, `blocks`, `pills`, `circles`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
