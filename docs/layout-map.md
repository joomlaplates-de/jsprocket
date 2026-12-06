# Map / directions

Google Maps or OpenStreetMap with address card – loaded only after a click.

[Designs](#themes) · [Step by step](#setup) · [Examples](#examples) · [Options](#options) · [Entry fields](#fields) · [Tips](#tips)

## Good for

- Contact page with a map and directions
- Several locations with a switch

**Content sources:** Own Entries (see [Content sources](sources.md)).

## Designs (themes)

|   |
| --- |
| <img src="../src/com_jsprocket/site/layouts/map/tmpl/default.svg" width="240" alt=""><br>**Map with address card** `default` |

## Step by step

1. Create a widget with the layout **Map**.
2. One entry per location: title, fields *Address*, *Coordinates*, *Phone* and *E-mail*.
3. Choose the map service: Google Maps (finds the address) or OpenStreetMap (needs coordinates).

## Examples

The screenshots show the widgets of the demo page “Map / directions” – open it to try them live.

![Google Maps with address card – Card on the left with address, phone, e-mail and “Get directions”.](images/map-472.webp)

**Google Maps with address card** – Card on the left with address, phone, e-mail and “Get directions”.

![OpenStreetMap with two locations – Buttons switch between the locations, card on the right, black and white.](images/map-473.webp)

**OpenStreetMap with two locations** – Buttons switch between the locations, card on the right, black and white.

## Options of the layout

In the widget, tab **Display**. Below these follow the options every layout has – see [Display, design & effects](display.md).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Map service** | Google Maps · OpenStreetMap | Google Maps | OpenStreetMap needs coordinates, Google Maps also finds the address. |
| **Map type** | Road map · Satellite | Road map | (only shown for some settings) |
| **Zoom** | Number 1–20 | 15 | 1 = world, 15 = streets, 20 = buildings. |
| **Height (px)** | Number 250–900 | 450 |  |
| **Address card** | Left · Right · Hide | Left |  |
| **Route button** | Text | – | Text of the button that opens the route planner. Empty = “Get directions”. |
| **Black and white** | No · Yes | No |  |
| **Frame** | Rounded with shadow · Plain | Rounded with shadow |  |

## Entry fields of this layout

In addition to title, subtitle, image, text and link (see [Fields of an entry](widgets.md#entry-fields)), every entry has these fields:

| Field | Meaning |
| --- | --- |
| **Address** | Street, postcode and town – shown in the card and used to find the place (Google Maps). |
| **Coordinates** | Latitude, longitude, e.g. 50.110556, 8.682222 (right-click the place in Google Maps or OpenStreetMap to copy them). Required for OpenStreetMap. |
| **Phone** |  |
| **E-mail** |  |

## Tips

- Coordinates: right-click the place in Google Maps or OpenStreetMap and copy the two numbers, e.g. `50.110556, 8.682222`.
- The map is loaded only after a click (privacy) – like videos.
- With two or more entries visitors switch between the locations with buttons.

## Customising

Template override for a design: `templates/<template>/html/layouts/com_jsprocket/map/<theme>.php` (themes: `default`). More in [Templates & overrides](customizing.md).

---

[← Documentation](README.md)
