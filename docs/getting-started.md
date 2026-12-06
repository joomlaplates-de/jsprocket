# Getting started

JSprocket shows your content as sliders, tabs, accordions, galleries, tickers, pricing tables, timelines and more – 21 layouts in one extension for Joomla 5 and 6. You build a **widget** once and show it in a module position or anywhere in an article.

## What is installed

JSprocket is a package of three extensions that work together:

| Extension | What it does |
| --- | --- |
| **Component** `com_jsprocket` | Components → JSprocket. Here you create and edit widgets: layout, design, entries and options. All layouts, styles and scripts live here. |
| **Module** `mod_jsprocket` | Shows a widget in a module position of your template. You normally never create it by hand – the widget creates and updates its module for you (tab *Module*). |
| **Content plugin** `plg_content_jsprocket` | Replaces the shortcode `{jsprocket id="12"}` in articles and custom modules with the widget. |

## JSprocket and JSprocket Pro

**JSprocket** is free: all 21 layouts with every option, own entries and image folders – nothing is locked. **JSprocket Pro** is an add-on package that adds content sources: Joomla articles (with custom fields), Joomla categories, Joomla contacts, tagged content and RSS / JSON feeds. See [Content sources](sources.md).

## Requirements

- Joomla 5.0 or newer, Joomla 6
- PHP 8.2 or newer
- Any template based on Bootstrap 5 (Cassiopeia, Astroid, Helix, YOOtheme Pro and others). Layouts adapt to the template colours and fonts.
- No jQuery, no UIkit, no other libraries – everything is plain CSS and small JavaScript modules that load only on pages that use them.

## Installation and updates

1. Download `pkg_jsprocket-<version>.zip`.
2. In the Joomla backend go to **System → Install → Extensions** and upload the file.
3. The package installs and enables component, module and plugin. You find JSprocket under **Components → JSprocket**.

Updates are shown in Joomla under **System → Update → Extensions**, or install the new package on top of the old version. Your widgets and entries stay untouched.

**JSprocket Pro:** install `pkg_jsprocket_pro-<version>.zip` the same way, after JSprocket. Its content sources are active at once. For updates enter your download key under **System → Update Sites** at “JSprocket Pro”.

## Your first widget in five steps

1. Open **Components → JSprocket** and click **New**.
2. Choose a layout – for example *Tabs*. Every layout shows a small preview of its designs.
3. Give the widget a title, pick a **theme** (the visual variant) and the **content source**: own entries, an image folder or – with JSprocket Pro – Joomla articles, categories, contacts, tagged content or a feed.
4. Tab **Content**: add a few entries (title, text, image) – or set the options of the source, e.g. the category of the articles.
5. Tab **Module**: choose a module position and save. The widget now appears on your site. Alternatively copy the shortcode from the widget list into an article.

## Where to go next

- [Widgets & entries](widgets.md) – all fields of the widget and its entries
- [Content sources](sources.md) – own entries and image folders, with Pro also articles, categories, contacts, tags and feeds
- [Display, design & effects](display.md) – design, colours, scroll effects and the global options
- [Module & shortcode](placing.md) – module positions and shortcodes
- One page per layout with screenshots and every option – see the menu *Documentation*.

---

[← Documentation](README.md)
