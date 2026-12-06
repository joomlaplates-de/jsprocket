# Features

Hero slider with large images, title, text and button.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Tips](#tips)

## Good for

- A large hero slider at the top of the home page
- Showcasing products or services with image and text side by side
- Featured articles as a slideshow

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |   |   |
| --- | --- | --- |
| <img src="../src/com_jsprocket/site/layouts/features/tmpl/slideshow.svg" width="240" alt=""><br>**Slideshow (text on the image)** `slideshow` | <img src="../src/com_jsprocket/site/layouts/features/tmpl/showcase.svg" width="240" alt=""><br>**Showcase (image and text side by side)** `showcase` | <img src="../src/com_jsprocket/site/layouts/features/tmpl/overlap.svg" width="240" alt=""><br>**Image with card (slider)** `overlap` |

## Step by step

1. Create a widget with the layout **Features** and choose a theme: *Slideshow* (text on the image), *Showcase* (image and text side by side) or *Image with card* (text card overlapping the image).
2. Add one entry per slide: image, title, text and – if wanted – a link with link text (this becomes the button).
3. Under **Options** choose height, transition (slide or fade), autoplay and whether arrows and dots are shown.
4. Put the widget into a wide module position (e.g. below the header) or into an article with the shortcode.

## Examples

The screenshots show the widgets of the demo page “Features” – open it to try them live.

![Slideshow – slide with Ken Burns effect – Theme “Slideshow”, height 60vh, slide animation, Ken Burns zoom, autoplay with pause on hover, arrows and indicators.](images/features-424.webp)

**Slideshow – slide with Ken Burns effect** – Theme “Slideshow”, height 60vh, slide animation, Ken Burns zoom, autoplay with pause on hover, arrows and indicators.

![Slideshow – fade with centered caption – Fade animation, caption centered, no arrows, height 50vh, no Ken Burns effect.](images/features-425.webp)

**Slideshow – fade with centered caption** – Fade animation, caption centered, no arrows, height 50vh, no Ken Burns effect.

![Showcase – image and text side by side – Theme “Showcase”, automatic height, no autoplay. Ideal for products and services.](images/features-426.webp)

**Showcase – image and text side by side** – Theme “Showcase”, automatic height, no autoplay. Ideal for products and services.

![Slideshow from Joomla articles – Source “Joomla articles”: the latest four articles of the blog category with their intro image, caption on the right.](images/features-427.webp)

**Slideshow from Joomla articles** – Source “Joomla articles”: the latest four articles of the blog category with their intro image, caption on the right.

![Image with card – card on the right – Theme “Image with card”: a large picture with an overlapping text card that glides in with every slide. Text position “right”, autoplay, Ken Burns zoom.](images/features-428.webp)

**Image with card – card on the right** – Theme “Image with card”: a large picture with an overlapping text card that glides in with every slide. Text position “right”, autoplay, Ken Burns zoom.

![Image with card – card on the left – Text position “left”, no autoplay, no zoom.](images/features-429.webp)

**Image with card – card on the left** – Text position “left”, no autoplay, no zoom.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Height** | Image height · 400 px · 600 px · 50 % of the screen · 60 % of the screen · 80 % of the screen · Full screen | 60 % of the screen | Fixed heights crop the images to fill the slide. Only used by the theme Slideshow. |
| **Transition** | Slide · Fade | Slide |  |
| **Animation speed** | Slow · Normal · Fast | Normal | How fast slides change and texts or the card fade in. 'Slow' feels particularly calm. |
| **Zoom Effect** | No · Yes | Yes | The image of the active slide slowly zooms in (Ken Burns effect). |
| **Autoplay** | No · Yes | Yes |  |
| **Interval (seconds)** | Number 2–60 | 6 | Time until the next entry is shown. (only shown for some settings) |
| **Pause on Hover** | No · Yes | Yes | (only shown for some settings) |
| **Arrows** | Hide · Show | Show |  |
| **Indicators (Dots)** | Hide · Show | Show |  |
| **Text Position** | Left · Centre · Right | Left |  |
| **Darken Image** | No · Yes | Yes | Gradient behind the text so it stays readable on bright images. |
| **Title Tag** | h2 · h3 · h4 · div | h2 |  |

## Tips

- Use images of at least 1920 pixels width for full-width sliders, in landscape format. Fixed heights crop the images – the important part of the picture should be in the middle.
- “Darken Image” puts a gradient behind the text so it stays readable on bright pictures.
- With autoplay a pause button is shown automatically (accessibility, WCAG 2.2.2). Autoplay stops while the mouse is over the slider if “Pause on Hover” is on.
- The Ken Burns effect and all transitions are switched off for visitors who chose “reduce motion” in their system.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/features/<theme>.php` (themes: `slideshow`, `showcase`, `overlap`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
