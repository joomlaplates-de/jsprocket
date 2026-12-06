# Events

Events as a list, cards or month calendar.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Event lists
- Workshop dates
- A month calendar

**Content sources:** Own Entries, Joomla Articles `Pro`, Joomla contacts `Pro`, Tagged content `Pro`, RSS / JSON feed `Pro`, Joomla categories `Pro` (see [Content sources](sources.md)).

## Designs (themes)

|   |   |   |
| --- | --- | --- |
| <img src="../src/com_jsprocket/site/layouts/events/tmpl/list.svg" width="240" alt=""><br>**List** `list` | <img src="../src/com_jsprocket/site/layouts/events/tmpl/cards.svg" width="240" alt=""><br>**Cards** `cards` | <img src="../src/com_jsprocket/site/layouts/events/tmpl/calendar.svg" width="240" alt=""><br>**Month calendar** `calendar` |

## Step by step

1. Create a widget with the layout **Events**: list, cards or month calendar.
2. One entry per event: title, *Start Date* (with time), optional *End Date*, fields *Place* and *Event type*, a link for registration.
3. With Joomla articles as source the publishing date is the event date.
4. Switch on the *View switch* to let visitors choose between list, cards, month and day.

## Examples

The screenshots show the widgets of the demo page “Events” – open it to try them live.

![List – Theme “List”, past dates hidden, picture on the left.](images/events-479.webp)

**List** – Theme “List”, past dates hidden, picture on the left.

![Cards – Theme “Cards”, 3 columns, the past date is shown dimmed.](images/events-480.webp)

**Cards** – Theme “Cards”, 3 columns, the past date is shown dimmed.

![Month calendar with view switch – Theme “Month calendar”: visitors can switch between list, cards, month and day; their choice is remembered. A click on a day opens the day view.](images/events-481.webp)

**Month calendar with view switch** – Theme “Month calendar”: visitors can switch between list, cards, month and day; their choice is remembered. A click on a day opens the day view.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Past events** | Hide · Show (dimmed) | Hide | Hidden events disappear automatically after their (end) date – also on cached pages. |
| **View switch for visitors** | No · Yes | No | Buttons for list, cards, month and day. The theme is the start view, the visitor's choice is remembered. |
| **Image** | Hide · Show | Show |  |
| **Columns** | 2 · 3 · 4 | 3 | Columns of the cards. |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Place** |  |
| **Event type** |  |

## Tips

- Past events disappear automatically after their end date – also on cached pages.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/events/<theme>.php` (themes: `list`, `cards`, `calendar`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
