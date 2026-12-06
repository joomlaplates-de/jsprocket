# Headlines

Compact news ticker that cycles through headlines.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Tips](#tips)

## Good for

- A news ticker below the header
- Short announcements
- The latest articles in one line

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |
| --- |
| <img src="../src/com_jsprocket/site/layouts/headlines/tmpl/default.svg" width="240" alt=""><br>**Default** `default` |

## Step by step

1. Create a widget with the layout **Headlines**. Entries need only a title and a link; with Joomla articles as source everything is filled automatically.
2. Choose the animation: slide, fade or marquee (continuous scrolling).
3. Optionally add a label in front (e.g. “News”) and the date.

## Examples

The screenshots show the widgets of the demo page “Headlines” – open it to try them live.

![Slide with date and arrows – Mode “Slide up”, label “News”, date shown, previous/next and pause.](images/headlines-448.webp)

**Slide with date and arrows** – Mode “Slide up”, label “News”, date shown, previous/next and pause.

![Fade – Mode “Fade”, no arrows, no date.](images/headlines-449.webp)

**Fade** – Mode “Fade”, no arrows, no date.

![Marquee – Mode “Marquee”: runs continuously, pauses on hover and focus.](images/headlines-450.webp)

**Marquee** – Mode “Marquee”: runs continuously, pauses on hover and focus.

![Latest articles – Source “Joomla articles”, slide mode with date.](images/headlines-451.webp)

**Latest articles** – Source “Joomla articles”, slide mode with date.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Label** | Text | – | Text in front of the headlines. Leave empty for no label. |
| **Animation** | Slide up · Fade · Continuous band | Slide up |  |
| **Interval (seconds)** | Number 2–60 | 5 | (only shown for some settings) |
| **Speed** | Slow · Normal · Fast | Normal | (only shown for some settings) |
| **Arrows** | Hide · Show | Show | (only shown for some settings) |
| **Date** | Hide · Show | Hide |  |

## Tips

- The marquee stops on hover and has a pause button. Visitors with “reduce motion” see the headlines one after another without scrolling.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/headlines/<theme>.php` (themes: `default`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
