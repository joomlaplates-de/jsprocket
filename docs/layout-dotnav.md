# Dot Nav

Dots at the window edge that jump to the sections of a page and show where the visitor is.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Tips](#tips)

## Good for

- One-page sites
- Long landing pages with sections

**Content sources:** Own Entries (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/dotnav/tmpl/dots.svg" width="240" alt=""><br>**Dots** `dots` | <img src="../src/com_jsprocket/site/layouts/dotnav/tmpl/lines.svg" width="240" alt=""><br>**Lines** `lines` |

## Step by step

1. Give every section of the page an id, e.g. `<section id="about">` (article editor in code view, or the id field of a page builder section).
2. Create a widget with the layout **Dot Nav**: dots or lines.
3. One entry per section: title = name of the section (tooltip), link = the anchor, e.g. `#about`.
4. Keep *Highlight current section* on: the dot of the section in view is marked while scrolling.

## Examples

The screenshots show the widgets of the demo page “Dot Nav” – open it to try them live.

![Dots on the right – Theme “Dots”: round dots on the right edge with a tooltip; the current section gets a larger dot in the accent colour.](images/dotnav-494.webp)

**Dots on the right** – Theme “Dots”: round dots on the right edge with a tooltip; the current section gets a larger dot in the accent colour.

![Lines on the left – Theme “Lines”: short dashes on the left edge, the current one is long. Tooltips are switched off here – the names are still read by screen readers.](images/dotnav-495.webp)

**Lines on the left** – Theme “Lines”: short dashes on the left edge, the current one is long. Tooltips are switched off here – the names are still read by screen readers.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Window edge** | Left · Right | Right |  |
| **Vertical position (%)** | Number 5–95 | 50 | Middle of the bar in percent of the window height: 50 = centred, 30 = upper third. |
| **Size** | Small · Medium · Large | Medium |  |
| **Dot colour** | Colour (empty = default) | – | Empty = default (dark buttons, accent colour of the template on hover / for the current dot). |
| **Colour of the current dot** | Colour (empty = default) | – | Empty = default (dark buttons, accent colour of the template on hover / for the current dot). |
| **Tooltips** | Hide · Show | Show | Shows the title of the entry next to the button on hover and keyboard focus. Hidden tooltips are still read by screen readers. |
| **Highlight current section** | No · Yes | Yes | Marks the dot of the section that is in view. Works for links to anchors on the same page, e.g. #about (the section needs id=&quot;about&quot;). |
| **Hide on small screens** | Always show · Hide on phones · Hide on phones and tablets | Hide on phones |  |

## Tips

- Five to eight dots are easy to use.
- After a jump the section starts 5rem below the window top, so a sticky header does not cover the heading. Change it with `--jps-sn-scroll-offset` in your template CSS.
- Hidden on phones by default, because there is little space at the edge of the screen.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/dotnav/<theme>.php` (themes: `dots`, `lines`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
