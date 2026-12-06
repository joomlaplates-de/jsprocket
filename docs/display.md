# Display, design & effects

Below the options of the layout (tab *Display*) every widget has the same groups: display, design and effects. Defaults for all widgets are set in the global options.

## Display

| Option | Meaning |
| --- | --- |
| Display limit | Maximum number of entries. 0 = all. |
| Text length | Shortens the text to this number of characters (at a word boundary). 0 = full text. |
| Strip HTML | Plain text only – useful for article intros in small cards. |
| Run content plugins | Processes the text with content plugins (e-mail cloaking, other shortcodes). |
| Image, Titles, Link button | Show or hide these parts in all entries. Hidden titles stay readable for screen readers. |
| CSS class | Extra classes for the widget. Included: `jps-surface-dark` / `jps-surface-light` (dark or light background), `jps-logos` (logos uncropped, without card frame). |

## Design

Two looks, chosen globally and per widget:

- **Modern** – more whitespace, soft surfaces, rounded corners, pill buttons and segmented controls. Colours and fonts still come from your template.
- **Template (Bootstrap)** – the plain Bootstrap look of your template, nothing added.

With *Modern* you can fine-tune: corner radius, accent colour, button style (tinted, filled, outline, text) and shape, the style of arrow buttons and their icon, and shadows. “Use global” takes the value from the global options.

## Effects

| Option | Meaning |
| --- | --- |
| Scroll effect | Entries fade or slide in when they are scrolled into view: up, fade, zoom, from the left, from the right, or none. |
| One after another | Entries appear with a short delay between them. |
| Effect speed | Fast, normal or slow. |
| Animation speed | Speed of the transitions inside the widget: switching tabs, opening panels, hover effects. |

All movement is switched off for visitors who chose “reduce motion” in their operating system.

## Global options

The button **Options** in the widget list opens the settings for all widgets:

- **General** – default module position for new widgets.
- **Design** and **Effects** – the defaults described above.
- **Privacy** – YouTube, Vimeo, Google Maps and OpenStreetMap are loaded only after a click. Set the notice text, your privacy policy (menu item or address) and whether visitors may choose “always load”.
- **Permissions** – who may create, edit and delete widgets.

## Dark mode

All layouts follow the light/dark mode of Bootstrap 5.3 (`data-bs-theme="dark"`), which Astroid, Cassiopeia and many other templates use. Text colours are checked for contrast in both modes.

---

[← Documentation](README.md)
