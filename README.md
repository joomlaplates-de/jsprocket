# JSprocket

**21 content layouts for Joomla 5 and 6 in one extension** – sliders, tabs, accordions, galleries, tickers, pricing tables, timelines, counters, side navigations and more. Build a widget once and show it in any module position or anywhere in an article with a shortcode.

![JSprocket – Features layout](docs/images/features-424.webp)

## Features

- **21 layouts** with several designs each: Features, Tabs, Lists, Mosaic, Strips, Grids, Headlines, Tables, Sliders, Quotes, Gallery, Portfolio, Video, Map, Counter, Progress, Events, Timeline, Icon Nav, Floating Buttons and Dot Nav.
- **Content sources:** your own entries (typed in the widget) or every picture of an image folder.
- **One widget, two places:** JSprocket creates and updates its module for you, or you paste `{jsprocket id="12"}` into an article.
- **Fits your template:** plain CSS and small JavaScript modules on top of Bootstrap 5. No jQuery, no UIkit. Works with Cassiopeia, Astroid, Helix, YOOtheme Pro and others.
- **Privacy and accessibility:** videos and maps load only after a click. The layouts work with the keyboard and screen readers and respect “reduce motion”.
- **Template overrides** for every design, CSS custom properties for colours and sizes, and your own layouts.

Nothing is locked: the free version contains every layout with every option.

## Requirements

- Joomla 5.0 or newer, or Joomla 6
- PHP 8.2 or newer

## Installation

1. Download [pkg_jsprocket.zip](https://github.com/joomlaplates-de/jsprocket/releases/latest/download/pkg_jsprocket.zip) from the latest release, choose a versioned archive from the [releases](../../releases), or build it yourself (see below).
2. In Joomla go to **System → Install → Extensions** and upload the file.
3. Go to **Components → JSprocket** and create your first widget.

Updates appear in Joomla under **System → Update → Extensions**.

## Documentation

Start with [Getting started](docs/getting-started.md). The [documentation](docs/README.md) covers every option of each layout, with screenshots.

## Building

```bash
./build.sh
```

This creates `dist/pkg_jsprocket-<version>.zip` and a byte-identical `dist/pkg_jsprocket.zip`, containing the component, module and content plugin. It also creates `dist/updates/pkg_jsprocket.xml` for the update server. Building needs `bash`, `zip` and `sha512sum`.

When publishing a GitHub release, upload both ZIPs. Always attach `pkg_jsprocket.zip` to the latest release so the stable download link above keeps working as versions change. The package manifest inside the ZIP still contains the actual version number.

## Repository layout

| Folder | Content |
| --- | --- |
| `src/com_jsprocket` | Component: widgets, layouts (`site/layouts/<layout>/`), CSS and JavaScript (`media/`) |
| `src/mod_jsprocket` | Module that shows a widget in a module position |
| `src/plg_content_jsprocket` | Content plugin for the `{jsprocket id="…"}` shortcode |
| `src/pkg_jsprocket` | Package manifest and install script |
| `docs` | User documentation |

## JSprocket Pro

JSprocket Pro is an optional paid add-on. It adds content sources: Joomla articles with custom fields, categories, contacts, tagged content and RSS / JSON feeds. You install it on top of the free version. More at [jsprocket.com](https://jsprocket.com/).

## Support

Read the [online documentation](https://jsprocket.com/docs/) and [FAQ](https://jsprocket.com/docs/faq/) first. For free-version help, public bug reports and feature requests, use [GitHub Issues](https://github.com/joomlaplates-de/jsprocket/issues). Active Pro customers can use [Pro email support](https://jsprocket.com/index.php/pro-support).

## License

GNU General Public License version 2 or later. See [LICENSE.txt](LICENSE.txt).

© 2026 JoomlaPlates
