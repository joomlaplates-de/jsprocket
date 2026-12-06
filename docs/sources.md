# Content sources

The **content source** decides where the entries of a widget come from. Change it in the tab *Widget*; the layout and its options stay the same. The options of the chosen source are in the tab *Content*.

| Source | Edition | Good for |
| --- | --- | --- |
| [Own entries](#custom) | JSprocket (free) | Content that exists only in this widget: slides, FAQs, prices, quotes, contact buttons. Every layout supports it. |
| [Image folder](#folder) | JSprocket (free) | Galleries: every picture of a folder, without typing anything. |
| [Joomla articles](#articles) | `Pro` | Blogs, news, portfolios – new articles appear by themselves. |
| [Joomla categories](#categories) | `Pro` | Services or topics as tiles: each category with its image, description and link to the category page. |
| [Joomla contacts](#contacts) | `Pro` | Team pages, contact persons. |
| [Tagged content](#tags) | `Pro` | Everything about one topic: articles, contacts, categories with the same tag. |
| [RSS / JSON feed](#feed) | `Pro` | News of another site or your own other sites. |

Each layout offers the sources that fit it: layouts with fields only own entries have (Counter, Map, Icon Nav …) offer only own entries, the image folder appears only in picture layouts. The page of every layout lists its sources. See all Pro sources in action on the demo page.

## Own entries

You type the entries directly in the widget (tab *Content*): add, remove and drag them into order. The fields are described in [Widgets & entries](widgets.md).

## Image folder

Choose a folder inside `/images`; every JPG, PNG, WebP, AVIF or GIF in it is shown. Upload new pictures with the media manager and they appear automatically.

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Folder** | /images | /images | Folder inside /images. |
| **Include Subfolders** | No · Yes | No |  |
| **Order** | File name A–Z · File name Z–A · Newest first · Oldest first · Random | File name A–Z |  |

> Folder pictures have no title or text. The file name is used as alt text – name your files well (`team-summer-party.jpg`), or use own entries for pictures that need a real description.

## JSprocket Pro

JSprocket Pro is an add-on package with further content sources. Install the free JSprocket first, then JSprocket Pro – nothing else changes, all widgets keep working. Updates of Pro need your download key: enter it under **System → Update Sites** at “JSprocket Pro”.

Widgets keep their source even if Pro is removed or a source plugin is disabled: they keep all settings, show nothing on the site and a notice in the backend.

### Joomla articles `Pro`

Articles from your categories. Title, intro text, picture, link and tags come from the article; the publishing date becomes the date of the entry (e.g. in Events and Timeline). Every entry also knows its category, author, both pictures and – if switched on – its custom fields (see [Templates & overrides](customizing.md)).

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Category** | Text | – |  |
| **Include Subcategories** | No · Yes | Yes |  |
| **Tags** | Text | – |  |
| **Featured Articles** | Show · Hide · Only Featured | Show |  |
| **Number of Articles** | Number 1–100 | 10 |  |
| **Order** | Publish Date · Created Date · Modified Date · Title · Article Order · Hits · Random | Publish Date |  |
| **Direction** | Descending · Ascending | Descending | (only shown for some settings) |
| **Image** | Intro Image · Full Article Image · None | Intro Image |  |
| **Load custom fields** | No · Yes | No | Makes the custom fields of the articles available to the layout and to template overrides (one extra database query per article). Layouts that show custom fields need this. |

### Joomla categories `Pro`

Article categories as entries: title, description, the category image (category options → *Image*), a link to the category page and – if switched on – the number of articles (“6 articles”) as subtitle. Choose the categories directly, or choose a parent category and switch on “Show their subcategories instead” – new subcategories then appear by themselves. Without a choice, all categories of the top level are shown.

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Categories** | Text | – | These categories are shown. Empty = all categories of the top level. |
| **Show their subcategories instead** | No · Yes | No | Shows the direct subcategories of the chosen categories (e.g. all topics below “Services”) instead of the categories themselves. |
| **Hide empty categories** | No · Yes | No |  |
| **Number of categories** | Number 1–100 | 12 |  |
| **Order** | Category order (as in the category manager) · Title · Newest first · Random | Category order (as in the category manager) |  |
| **Image** | Hide · Show | Show |  |
| **Number of articles** | Hide · Show | Show | Shows “6 articles” as subtitle (published articles directly in the category). |

### Joomla contacts `Pro`

Contacts of the component “Contacts”: name (title), position (subtitle), picture, the text “Miscellaneous information” and a link to the contact page. Phone, mobile, website and address are available to template overrides as `$item->get('telephone')` etc.; the e-mail address only with the option “Pass on e-mail address”.

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Category** | Text | – |  |
| **Include subcategories** | No · Yes | Yes |  |
| **Tags** | Text | – |  |
| **Featured contacts** | Show · Hide · Only featured | Show |  |
| **Number of contacts** | Number 1–100 | 12 |  |
| **Order** | Contact ordering · Name · Sort name (first sort field) · Created · Random | Contact ordering |  |
| **Direction** | Ascending · Descending | Ascending | (only shown for some settings) |
| **Image** | Hide · Show | Show |  |
| **Pass on e-mail address** | No · Yes | No | Makes the e-mail address available to template overrides. Off by default, so no address ends up in the page by accident. |
| **Load custom fields** | No · Yes | No | Makes the custom fields of the contacts available to layouts and template overrides (one extra database query per contact). |

### Tagged content `Pro`

Everything with one or all of the chosen Joomla tags – articles, contacts, categories and the content of other extensions that use Joomla tags, mixed and newest first. Restrict it to some content types if needed.

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Tags** | Text | – |  |
| **Match** | Any of the tags · All of the tags | Any of the tags |  |
| **Content types** | Text | – | Only these types, e.g. only articles. Empty = all types. |
| **Number of entries** | Number 1–100 | 12 |  |
| **Order** | Newest first · Title · Random | Newest first |  |
| **Image** | Hide · Show | Show |  |

### RSS / JSON feed `Pro`

Entries of an RSS 2.0, Atom or JSON Feed. Your server loads the feed and keeps it for the cache time – visitors are never connected to the other site, except for pictures if “Images” is on. The HTML of the feed is cleaned (no scripts, frames or event handlers) and only http(s) links are used.

| Option | Values | Default | Description |
| --- | --- | --- | --- |
| **Feed address** | Text | – | Full address of the feed, starting with https:// (RSS 2.0, Atom or JSON Feed). |
| **Number of entries** | Number 1–50 | 10 |  |
| **Cache time (minutes)** | Number 5–1440 | 60 | How long the loaded feed is kept, 5–1440 minutes. Clear the Joomla cache to load it at once. |
| **Images** | Hide · Show | Show | Picture of the entry (enclosure, media tag or the first picture in the text). Pictures are loaded from the other site. |
| **Open links in a new window** | No · Yes | Yes |  |

Access level, language and publishing dates are always respected for articles, categories, contacts and tagged content: visitors only see what they may see.

---

[← Documentation](README.md)
