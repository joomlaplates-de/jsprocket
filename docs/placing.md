# Module & shortcode

A widget can appear in a module position, inside articles via shortcode, or both – and the same widget can be used several times on one page.

## In a module position

Open the widget, tab **Module**:

1. Choose a **module position** of your template (e.g. `banner`, `sidebar-right`).
2. Choose on which pages it appears: on all pages, on no page, only on the pages selected, or on all except those selected.
3. Choose whether the module title is shown, and save.

JSprocket creates the module (`mod_jsprocket`) and keeps it in sync. You can also edit the module in **Content → Site Modules** – position, status and pages are read back from there, so both places always show the same. If you trash the widget, its module goes to the trash as well.

Leave the position empty if you use the widget only as a shortcode.

## In an article (shortcode)

Write the shortcode on a line of its own in any article or custom module:

```
{jsprocket id="12"}
```

The number is the ID of the widget. Copy the shortcode from the widget list with the copy button. A shortcode alone in a paragraph replaces the whole paragraph, so no empty `<p>` is left. Unpublished widgets and widgets the visitor may not see are removed silently.

> All demo pages of this site are normal Joomla articles with shortcodes.

## Creating the module by hand

You can also create a module of the type *JSprocket* in the module manager and choose the widget there – useful if one widget should appear in two positions.

## Side navigations

*Icon Nav*, *Floating Buttons* and *Dot Nav* are always fixed at the edge of the window, no matter in which position or article they are placed. Use the menu assignment to show them only on certain pages.

---

[← Documentation](README.md)
