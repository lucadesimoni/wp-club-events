# WP Club Events Simple

Modern event management for clubs — sync multiple Google Calendars, show events
as tiles, timelines, cards, or a monthly calendar, export ICS feeds, let members
subscribe by email, and drop a full events hub on any page. Built to adapt
automatically to the **Astra** theme (including Astra Pro).


---

## Features

- **Events hub** — the `[club_events]` shortcode/block renders a complete
  "Anlässe" page: a search box, a view switcher (tiles / list / timeline /
  calendar), a Subscribe (ICS) button, and a category/type filter bar. Views
  switch client-side and the chosen view is remembered.
- **Configurable event types & categories** with per-type colours (falling back
  to the Astra theme colour). Manage them from the backend; assign several to
  one event.
- **Multiple Google Calendars**, each syncing one or more event types, on a
  schedule.
- **Many display options** — tiles (blog-card style, with or without images),
  a vertical or **central/alternating** timeline, a responsive card grid, a
  restyled monthly calendar, a yearly agenda, and compact lists.
- **Sharing & ICS** — native Web Share (WhatsApp / Facebook / Email / Copy) and
  one-click "Add to calendar" inline on listings and event pages.
- **Email subscriptions** and a **frontend submission** form.
- **Configurable Events page** — point event links at an existing page (e.g.
  your "Anlässe" page) and optionally hide the built-in `/events` archive.
- **Astra (Pro) design-token bridge** — colours, typography, buttons, and inputs
  inherit your theme automatically. Also plays nicely with Elementor, Spectra,
  and the block editor.
- Mobile-optimized throughout.

## Requirements

- WordPress 6.5+
- PHP 7.4+

## Installation

1. Download the latest `wp-club-events-simple.zip` from the
   [Releases](https://github.com/lucadesimoni/wp_club_events/releases) page.
2. In WordPress: **Plugins → Add New → Upload Plugin**, choose the zip, install,
   and activate.
3. Open **Club Events** in the admin menu to add events, event types, and
   calendars.

**Coming from the old `club-events` package (up to 1.9)?** Install and
activate `wp-club-events-simple.zip` as above. It switches the old copy off
by itself; then delete "Club Events" (the old copy) from the plugin list.
Events, settings and subscribers are shared and stay as they are.

## Languages

The plugin follows the WordPress language (Settings → General → Site
Language). German is complete in all five WordPress variants: *Deutsch*
and *Deutsch (Österreich)* use "du", *Deutsch (Sie)* and *Deutsch
(Schweiz)* use "Sie", *Deutsch (Schweiz, Du)* uses "du"; the Swiss variants
write "ss". Any other language shows English. Translations are built with
`python3 tools/i18n/build-de.py`; `tests/i18n.php` checks them.

## Quick start

Create a page (e.g. *Anlässe*) and add the hub:

```
[club_events]
```

Then, under **Club Events → Settings → Events Page & Display**, select that page
as the Events Page and (optionally) tick *Hide the built-in events archive* so
there is a single events index.

## Data access for other tools

Events can be read and changed without plugin-specific code:

- **REST API.** All event fields are registered meta of `club_event`:

  ```http
  POST /wp-json/wp/v2/club_event/123
  { "meta": { "_ce_start_date": "2026-06-26 19:30", "_ce_location": "Turnhalle" } }
  ```

- **Abilities (WordPress 6.9+).** `club-events/list-events`, `get-event`,
  `create-event`, `update-event`, `delete-event` and `list-terms`. They are
  listed under `/wp-json/wp-abilities/v1/abilities` and work with the
  WordPress MCP adapter.

Dates are accepted as `2026-06-26`, `2026-06-26 19:30` (site time) or ISO
8601 with an offset, and are stored in site time.

## Shortcodes

| Shortcode | What it renders |
|-----------|-----------------|
| `[club_events]` | Full hub: search + view switch (tiles/list/timeline/calendar) + Subscribe (ICS) |
| `[club_events_tiles]` | Blog-card style previews of the next events |
| `[club_events_timeline]` | Vertical timeline grouped by month (`layout="center"` for an alternating central line) |
| `[club_events_overview]` | Monthly calendar grid + list |
| `[club_events_cards]` | Responsive card grid |
| `[club_events_yearly]` | Full-year agenda by month |
| `[club_events_list]` | Compact list for sidebars |
| `[club_events_share]` | Share + ICS actions for the current event |
| `[club_events_subscribe]` | Email subscription form |
| `[club_events_submit]` | Frontend event submission |
| `[club_events_my_events]` | A user's submitted events |

Common attributes: `event_type`, `category` (comma-separated slugs), `limit`,
`columns`, `views`, `default`, `show_search`, `show_filter`, `show_subscribe`,
`show_image`, `show_time`, `show_location`, `show_types`.

Every shortcode is also available as a **Gutenberg block** and an **Elementor
widget**, both under a *Club Events* category, with the same options exposed as
editor controls.

## Development

```
wp-club-events-simple/
├─ wp-club-events-simple.php         # plugin bootstrap + version
├─ includes/               # CPT, taxonomies, shortcodes, REST, ICS, Google sync, Astra bridge
├─ admin/                  # admin pages and views
├─ public/css|js/          # frontend + admin assets
├─ templates/              # single + archive templates
└─ tests/                  # standalone PHP e2e harness
```

Run the test suites (no WordPress required):

```bash
php wp-club-events-simple/tests/widgets-parity.php   # shortcode / block / Elementor parity
```

The parity test fails the moment the three editor surfaces drift apart — a
block registered on only one side, a block attribute that isn't a valid
shortcode attribute, an Elementor widget passing an unknown attribute, or a
version number that disagrees between `wp-club-events-simple.php`, `readme.txt`, and
`CHANGELOG.md`.

See [CHANGELOG.md](CHANGELOG.md) for release notes.

## License

GPL-2.0-or-later.
