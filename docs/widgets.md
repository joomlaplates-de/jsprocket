# Widgets & entries

A **widget** is one block of content with one layout, for example “Customer quotes” as a carousel. It holds its entries (or the settings of another content source), its options and its link to a module.

## The widget list

**Components → JSprocket** lists all widgets with status, title, layout (with a preview of the theme), shortcode and module. The copy button next to the shortcode puts it on the clipboard. Use the filters to find widgets by layout, source, status, access or language; the note field (e.g. “Home page”) is searchable too.

## Tab “Widget”

| Field | Meaning |
| --- | --- |
| Title | Name of the widget in the backend and – if shown – title of its module. |
| Layout | Slider, tabs, gallery … Changing the layout reloads the form with the options of the new layout. Entries are kept. |
| Theme | The visual variant of the layout, chosen with preview pictures. |
| Content source | *Own entries*, *Image folder* or a source of JSprocket Pro – only the sources that make sense for the layout are offered. See [Content sources](sources.md). |
| Status, Access, Language, Note | As everywhere in Joomla. Access and language are respected when the widget is shown. |

## Tab “Content”

With the source *Own entries* you add, remove and sort the entries here (drag them by the handle). With any other source this tab holds the settings of that source (folder, categories, feed address …).

### Fields of an entry

| Field | Used for |
| --- | --- |
| Title | Heading of the slide, tab, card … Some layouts use it differently, e.g. the name of the person in *Quotes* or the tooltip in *Icon Nav*. |
| Subtitle | Small line above or below the title (role, category, date text). |
| Image | Chosen with the Joomla media manager. Width and height are stored, so the page does not jump while loading. |
| Image description (alt text) | Describes the picture for screen readers and search engines. Leave it empty only for purely decorative pictures. |
| Text | Editor field; content plugins run on it if *Run content plugins* is on. |
| Link URL, Link text, Open link | Button or link of the entry. Link text empty = no button in most layouts. “New window” adds `rel="noopener"`. |
| Joomla tags, Own keywords | Used as filters in *Mosaic* and *Portfolio*. |
| Start date, End date | Used by *Events*, *Headlines* (date) and *Timeline*. |
| Status | Unpublished entries are kept but not shown. |
| Layout fields | Some layouts add fields, e.g. price and features (Tables), rating (Quotes), icon (Tabs, Icon Nav), number (Counter). They are listed on the page of each layout. |

## Tab “Display”

Layout options (columns, autoplay, height …) followed by the options every layout has: number of entries, text length, image/title/button on or off, design, colours and scroll effects. Details: [Display, design & effects](display.md).

## Tab “Module”

Every widget can have one module. Choose a position and the menu items – JSprocket creates and updates the module for you. Details: [Module & shortcode](placing.md).

---

[← Documentation](README.md)
