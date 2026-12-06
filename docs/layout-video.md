# Video (privacy-friendly)

YouTube, Vimeo or your own video file – external videos only after a click.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- YouTube and Vimeo videos without loading anything before a click (privacy)
- Own video files
- Video galleries

**Content sources:** Own Entries (see [Content sources](sources.md)).

## Designs (themes)

|   |   |
| --- | --- |
| <img src="../src/com_jsprocket/site/layouts/video/tmpl/default.svg" width="240" alt=""><br>**Large (one below the other)** `default` | <img src="../src/com_jsprocket/site/layouts/video/tmpl/grid.svg" width="240" alt=""><br>**Grid (video gallery)** `grid` |

## Step by step

1. Create a widget with the layout **Video**.
2. One entry per video: field *Video* = YouTube or Vimeo link, or a file such as `images/videos/film.mp4`. The image of the entry is the preview picture.
3. Choose aspect ratio, theme (large or grid) and where title and text are shown.

## Examples

The screenshots show the widgets of the demo page “Video (privacy-friendly)” – open it to try them live.

![One large video – Theme “Large”, 16:9, rounded with shadow, title and text below the video.](images/video-469.webp)

**One large video** – Theme “Large”, 16:9, rounded with shadow, title and text below the video.

![Video gallery – Theme “Grid”, 3 columns – YouTube, Vimeo and a video without preview picture.](images/video-470.webp)

**Video gallery** – Theme “Grid”, 3 columns – YouTube, Vimeo and a video without preview picture.

![Cinema format, plain – 21:9, plain frame, without title and text.](images/video-471.webp)

**Cinema format, plain** – 21:9, plain frame, without title and text.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Aspect ratio** | 16:9 · 4:3 · 21:9 · 1:1 · 9:16 (portrait, e.g. Shorts) | 16:9 |  |
| **Columns** | 2 · 3 · 4 | 3 |  |
| **Player controls** | Hide · Show | Show |  |
| **Muted** | No · Yes | No |  |
| **Loop** | No · Yes | No |  |
| **Autoplay own files** | No · Yes | No | Only for video files on your own site; they then play muted. YouTube and Vimeo always start with a click, because nothing may be loaded from them before. |
| **Frame** | Rounded with shadow · Plain | Rounded with shadow |  |
| **Title and text** | Below the video · Above the video · Hide | Below the video |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Video** | YouTube or Vimeo link, or a video file of this site, e.g. images/videos/film.mp4. The image of the entry is the preview picture. |

## Tips

- YouTube and Vimeo are loaded only after the visitor clicks and agrees. The notice text and the link to your privacy policy are set in the global **Options** (tab Privacy).
- Visitors can choose “always load” – this is stored in their browser and can be revoked below the video.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/video/<theme>.php` (themes: `default`, `grid`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
