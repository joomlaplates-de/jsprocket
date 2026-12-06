# Lists

Collapsible list (accordion).

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Tips](#tips)

## Good for

- FAQ pages
- Service descriptions
- A list of the latest articles that open on click

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |
| --- |
| <img src="../src/com_jsprocket/site/layouts/lists/tmpl/accordion.svg" width="240" alt=""><br>**Accordion** `accordion` |

## Step by step

1. Create a widget with the layout **Lists** (theme Accordion).
2. Add entries: title = question or heading, text = answer. Images are optional.
3. Decide whether the first entry is open and whether several entries may be open at the same time.

## Examples

The screenshots show the widgets of the demo page “Lists” – open it to try them live.

![Accordion with image on the left – First entry open, heading h3, image left.](images/lists-433.webp)

**Accordion with image on the left** – First entry open, heading h3, image left.

![Accordion with image on the right – All entries closed, heading h4, image right.](images/lists-434.webp)

**Accordion with image on the right** – All entries closed, heading h4, image right.

![FAQ – text only – Images and buttons hidden with the display options.](images/lists-435.webp)

**FAQ – text only** – Images and buttons hidden with the display options.

![Latest articles – Source “Joomla articles”, image on top, text shortened to 160 characters.](images/lists-436.webp)

**Latest articles** – Source “Joomla articles”, image on top, text shortened to 160 characters.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **First Entry Open** | No · Yes | Yes |  |
| **Allow Several Open** | No · Yes | No | Entries stay open when another one is opened. |
| **Image Position** | Top · Left · Right | Left |  |
| **Title** | h2 · h3 · h4 · h5 · h6 | h3 |  |

## Tips

- Choose the heading level (h2–h6) so it fits the headings around the widget – important for accessibility and SEO.
- For a plain FAQ switch off *Image* and *Link Button* under Display.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/lists/<theme>.php` (themes: `accordion`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
