# Templates & overrides

Every layout is a folder with plain PHP template files. You can copy them into your template and change them safely – updates of JSprocket never overwrite your copies.

## Override a theme

The themes of a layout live in `components/com_jsprocket/layouts/<layout>/tmpl/`. To change one, copy the file to your template:

```
templates/<your-template>/html/layouts/com_jsprocket/<layout>/<theme>.php
```

Example: `templates/cassiopeia/html/layouts/com_jsprocket/tabs/default.php`. Child templates work too – the child is checked first, then the parent.

Many themes share their markup in a file starting with an underscore (e.g. `_timeline.php`). Copy that file as well if you want to change the markup of all themes of a layout.

## Add your own layout

A layout is just a folder. Put a new one into your template and it appears in the list of layouts:

```
templates/<your-template>/html/com_jsprocket/layouts/<name>/
  layout.xml        title, themes, options and entry fields
  layout.php        optional: sort or prepare the entries
  tmpl/default.php  one file per theme
  tmpl/default.svg  preview picture (320 × 200)
```

The easiest start is a copy of a similar layout (e.g. `lists`) under a new name.

## Data in template overrides

Every theme file receives `$items`: a list of entries with the same fields, no matter where they come from.

| Property | Content |
| --- | --- |
| `title`, `subtitle`, `text` | Texts of the entry (text is HTML). |
| `image`, `imageAlt`, `imageWidth`, `imageHeight` | Main picture. |
| `getImages()` | All pictures as `src`, `alt`, `width`, `height` (articles: intro and full-text image). |
| `link`, `linkText`, `linkTarget` | Link of the entry. |
| `dateStart`, `dateEnd` | Dates (articles: publishing date). |
| `category` | `id`, `title`, `alias` – or `null`. |
| `author` | Name of the author. |
| `tags` | Tags with `key` and `title`. |
| `fields`, `field('name')` | Custom fields (option “Load custom fields”): `label`, rendered `value`, `raw`, `type`. |
| `get('key')` | Layout fields such as price, icon or rating. |

Helpers of `ItemHelper` (imported as `H` in all theme files): `H::image($item)`, `H::icon($item)`, `H::linkAttributes($item)`, and `H::fields($item, ['budget', 'client'])` for a list of custom fields:

```
<?php echo $item->author; ?> · <?php echo $item->category['title'] ?? ''; ?>
<?php echo H::fields($item, ['budget', 'client']); ?>
```

## Add your own content source

Content sources (own entries, Joomla articles, image folder …) are pluggable. A plugin of the group `jsprocket` adds a source in the event `onJSprocketProviders`; it then appears in every layout that accepts its kind of content, with its own options in the tab *Content*.

```
public static function getSubscribedEvents(): array
{
    return ['onJSprocketProviders' => 'registerProviders'];
}

public function registerProviders(Event $event): void
{
    $event->getArgument('registry')->add(new ProviderDefinition(
        name: 'example',
        label: 'PLG_JSPROCKET_EXAMPLE_SOURCE',
        kinds: [ProviderDefinition::KIND_CONTENT],
        provider: static fn () => new ExampleProvider(),
        form: JPATH_PLUGINS . '/jsprocket/example/forms/source.xml',
    ));
}
```

- The provider implements `ProviderInterface::getItems()` and returns `Item` objects with the properties listed above – fill what the source has, the rest stays empty.
- The options form holds a fieldset `provider_<name>` inside `<fields name="params">`.
- Kinds: `content` (entries with text) or `images` (pictures only). A layout lists the kinds or source names it accepts in `<providers>` of its `layout.xml`.
- If the plugin is disabled, widgets keep their settings, show nothing on the site and a notice in the backend.

## Adjust with CSS

Every widget has the classes `jsprocket`, `jps-layout-<layout>` and `jps-theme-<theme>` plus your own *CSS class*. Most sizes and colours are CSS custom properties, e.g.:

```
.jsprocket { --jps-radius: 0; --jps-duration: 500ms; }
.jps-layout-timeline { --jps-tl-accent: #e30613; }
.jps-sn-iconnav { --jps-sn-bg: #222; --jps-sn-bg-hover: #e30613; }
```

Layouts react to the width of their module position (container queries), not only to the window – a slider in a narrow sidebar automatically uses its small layout.

## Accessibility

- All interactive layouts work with the keyboard and have visible focus outlines.
- Moving content (autoplay, ticker) has a pause button.
- Videos and maps load only after a click; their buttons have clear names.
- Colours of the default styles meet WCAG AA contrast in light and dark mode. If you choose your own colours, check the contrast.

---

[← Documentation](README.md)
