# Strips

Cards side by side in a strip with previous/next.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Tips](#tips)

## Good for

- Cards side by side that scroll
- Logo strips of customers or partners
- Teasers of articles

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/strips/tmpl/default.svg" width="240" alt=""><br>**Text on the Image** `default` | <img src="../src/com_jsprocket/site/layouts/strips/tmpl/cards.svg" width="240" alt=""><br>**Cards** `cards` |

## Step by step

1. Create a widget with the layout **Strips**: theme *Text on the Image* or *Cards*.
2. Add entries or choose Joomla articles as source.
3. Set how many entries are visible at once, the image ratio, arrows, dots and autoplay.

## Examples

The screenshots show the widgets of the demo page “Strips” – open it to try them live.

![Text on the image – Theme “Text on the image”, 3 per view, portrait 3:4, arrows and dots.](images/strips-441.webp)

**Text on the image** – Theme “Text on the image”, 3 per view, portrait 3:4, arrows and dots.

![Cards with autoplay – Theme “Cards”, 4 per view, autoplay every four seconds with pause button.](images/strips-442.webp)

**Cards with autoplay** – Theme “Cards”, 4 per view, autoplay every four seconds with pause button.

![Logo strip – 6 per view, titles and buttons hidden, autoplay. Light background and uncropped logos come from the helper classes jps-surface-light jps-logos in the widget’s CSS class option.](images/strips-443.webp)

**Logo strip** – 6 per view, titles and buttons hidden, autoplay. Light background and uncropped logos come from the helper classes `jps-surface-light jps-logos` in the widget’s CSS class option.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Visible Entries** | 1 · 2 · 3 · 4 · 5 · 6 | 3 | Maximum number of entries visible at once. Fewer are shown automatically when the space is narrow. |
| **Image Ratio** | 1:1 · 4:3 · 3:2 · 16:9 · 3:4 · 2:3 | 4:3 |  |
| **Arrows** | Hide · Show | Show |  |
| **Indicators (Dots)** | Hide · Show | Show |  |
| **Autoplay** | No · Yes | No |  |
| **Interval (seconds)** | Number 2–60 | 5 | (only shown for some settings) |
| **Text** | Hide · Show | Show |  |

## Tips

- For logo strips: theme Cards, titles hidden (Display → Titles), CSS class `jps-logos` – logos are shown uncropped without card frame.
- The strip can be moved with the mouse, by swiping and with the keyboard.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/strips/<theme>.php` (themes: `default`, `cards`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
