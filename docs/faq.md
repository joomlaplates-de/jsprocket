# FAQ & troubleshooting

## The widget does not appear

- Is the widget published, and does the visitor have the access level?
- Module: is a position set that your template really shows on this page, and is the menu assignment right?
- Shortcode: is the plugin *Content – JSprocket* enabled? Is the ID correct?
- Source *Joomla articles*: are there published articles in the chosen categories?
- Side navigations without a link in an entry show nothing – every entry needs a link.

## It looks different from the demo

Layouts take colours, fonts and buttons from your template. Check the design (*Modern* or *Template*) and the accent colour in [Display, design & effects](display.md). The demo site uses Astroid with the default Bootstrap blue.

## Changes do not show

Clear the Joomla cache (**System → Clear Cache**) and, if your template has its own cache (Astroid, Helix), clear that too.

## Can I use a widget twice on one page?

Yes. Every copy gets its own IDs, so sliders and tabs work independently.

## Which image sizes should I use?

- Full-width sliders: at least 1920 pixels wide.
- Cards and grids: 800–1200 pixels wide in the ratio of the layout (e.g. 4:3).
- Photos in quotes: square, 300 × 300 pixels.
- WebP or AVIF keep pages fast. Images are loaded lazily, except the first slide.

## Languages

The backend is available in English and German. Widgets respect the language field, so you can create one widget per language on multilingual sites.

## What happens when I uninstall?

Uninstall the package *JSprocket* under **System → Manage → Extensions**. Widgets, entries and their modules are removed. Shortcodes in articles then stay visible as text – remove them before uninstalling.

---

[← Documentation](README.md)
