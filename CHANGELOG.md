# Changelog

All notable changes to **WP Club Events Simple** are documented here.
This project adheres to [Semantic Versioning](https://semver.org/).

## [2.1.20] — 2026-12-18

### Changed
- **Two-column timeline on desktop** (1024px and wider). When a timeline has
  a search box or filter chips, they move into a sticky column beside the
  list. The script keeps that column below a fixed or sticky theme header
  (Astra and others). Phones keep the folding Filter button.
- **Compact event rows on desktop.** Title, details and badges sit on the
  left, and "Details" with the calendar and share icon buttons on the right.
  The icon buttons have tooltips, and their labels stay for screen readers.

## [2.1.19] — 2026-12-17

### Added
- **Past events stay out of the search** (Settings, on by default). Events
  that are over no longer appear on the search results page or in Astra's
  search dropdown; their pages stay reachable through links, and the admin
  event list still searches everything. Lists already showed only upcoming
  events unless "Show past events" is on.

### Changed
- **Live search counts running events as upcoming.** Multi-day events in
  progress are listed with the upcoming ones, as in every list.
- **Filters on phones.** Below 600 px the category and group chips fold
  behind a "Filter" button next to the search box; a badge counts the active
  filters. Desktop is unchanged, and without JavaScript the chips stay open.

### Fixed
- **Search field focus.** Themes such as Astra drew a dotted border around the
  focused search field; it now keeps its solid rounded border.

## [2.1.18] — 2026-12-14

### Security
- **Subscribe form.** A hidden spam trap; at most 10 requests per visitor
  and hour (filter `ce_subscribe_max_per_hour`; the IP address is only kept
  hashed for an hour); at most one confirmation e-mail per address every 10
  minutes, so the form cannot flood someone's inbox. The answer no longer
  reveals whether an address is already subscribed. Unconfirmed sign-ups are
  removed after 7 days. Name and address lengths are limited.
- **Member submissions.** Only existing categories and groups can be chosen
  (members could create new terms before); unreadable dates and an end
  before the start are refused. Deleting someone else's event uses the
  `delete_post` capability.
- **Password-protected events** show no text in listings, the REST API, the
  calendar feed and e-mails; the abilities API returns their full text and
  edit link only to editors. Listing drafts or private events through the
  abilities API only returns events the user may read.
- **Calendar files.** Every kind of line break in a text value is escaped, so
  a title or location cannot add properties to an .ics file.
- **Colours** read from the database are checked before they reach a style
  attribute.

### Changed
- Settings only accept known roles and sync intervals.
- Views, the REST API and the abilities load at most 200 events; the
  calendar year from the address is kept within 100 years of today.
- Excerpts no longer show shortcode text.

## [2.1.17] — 2026-12-07

### Added
- **Search box for the timeline, cards and calendar.** New option
  `show_search` (off by default) for the Events Timeline, Events Cards and
  Events Calendar block, shortcode and Elementor widget. It shows the same
  search box as the events hub above the events; it combines with the
  filter chips and searches title, location, group and category. Example:
  `[club_events_timeline show_search="true"]`.

## [2.1.16] — 2026-12-07

### Changed
- **Astra live search sorted by type, with context.** The search dropdown in
  the Astra header lists pages first, then events, then posts, at most 5 of
  each (filters `ce_live_search_type_order`, `ce_live_search_per_type`).
  Astra's overall number of results still applies and is shared so every
  type with matches keeps some rows. Upcoming events come first, soonest on
  top, then past ones. Event rows show their date and group, post rows
  their date, so a yearly "Christmas party" no longer appears five times
  without telling which is which. Uses Astra's `astra_live_search_query_args`
  filter; a new setting turns it off.

## [2.1.15] — 2026-12-07

### Added
- **Setting "Show the group and category choice as a plain list".** Off by
  default. On, the subscribe form shows plain checkboxes without a frame
  around each choice, in even columns that follow the width of the form
  (one per line on phones and in narrow sidebars). A ticked choice only
  shows the tick, no coloured chip. Applies to every subscribe form,
  including the one on event pages.

## [2.1.14] — 2026-12-07

### Added
- **Swipe carousel on phones for event tiles.** New option "Swipe carousel on
  phones" on the Event Tiles block, `mobile_carousel="true"` on
  `[club_events_tiles]` and a switch on the Elementor widget. Below 600 px the
  tiles sit in one row that snaps card by card; the next card peeks in from
  the edge. Pure CSS (scroll snap), no script. Tablet and desktop keep the
  grid. The row reaches the screen edges while the first card lines up with
  the page content, whatever padding the theme uses.

## [2.1.13] — 2026-12-06

### Fixed
- **Event tiles without a photo no longer show a bent top line.** On rounded
  cards the coloured top border curved into an arc; it is now a short accent
  bar above the date, still in the group colour.

## [2.1.12] — 2026-12-06

### Changed
- **Small section headings use Astra's heading colour.** "Event details" and
  the month names were muted grey; they now match the theme's headings.
  Field labels such as Date, Location, Category and Group stay muted.

## [2.1.11] — 2026-12-06

### Added
- **Setting "Show the subscription form on every event page"** (on by
  default). Off, the form only appears where the block or shortcode is
  placed, e.g. on the events overview.

### Changed
- **Shorter subscribe form.** The group and category choice sits in a
  folded "Only certain groups or categories (optional)" section.
- **Own section on event pages.** The form moved out of the sidebar into a
  section below the event details.
- **Subscribe fields follow Astra's button radius**, like the theme's other
  forms.

## [2.1.10] — 2026-12-06

### Changed
- **Even spacing in the event archive.** The list, grid and calendar views no
  longer add a second section gap below the toolbar; header and filters use
  one consistent 24px rhythm.
- **Filters wrap on small screens.** Instead of a row that is cut off at the
  edge, the buttons wrap and the "Category"/"Group" label sits above them.
- **Card corners match the buttons.** When Astra's buttons are pills (20px
  radius or more), cards, calendar days and the subscribe box get 24px
  corners; smaller button radii keep the plugin defaults.

## [2.1.9] — 2026-12-06

### Changed
- **Breadcrumbs above the title.** On event pages Astra's breadcrumbs now sit
  at the top of the header instead of between title and details, with a
  quieter look (chevrons, rounded hover, current page in bold).
- **Every button follows Astra's button radius.** Filters, view switcher,
  "Subscribe (ICS)", card calendar links and the timeline actions all use
  the radius set in Astra (pill, rounded or square) instead of fixed values.

### Fixed
- The subscribe form's group and category lists are sanitized before they
  are checked against existing terms (WordPress coding standards).

## [2.1.8] — 2026-12-06

### Added
- **Subscribe to groups.** The subscribe form (block and
  `[club_events_subscribe]`) lists the groups (`event_type`) next to the
  categories. Choices within one list count as "any of"; when a subscriber
  picks both groups and categories, an event must match both. New attributes
  `show_groups` and `show_categories` (default on) and block toggles under
  "Choices". Stored in a new `types` column of `ce_subscribers` (added on
  update); the subscribers screen shows both choices. Posted slugs are
  checked against existing terms.

### Changed
- **Photos open the event.** In tiles and cards the event photo links to the
  event page like the title (hidden from screen readers and the tab order,
  so the title stays the one accessible link).

## [2.1.7] — 2026-12-01

### Changed
- **Lighter actions.** In the timeline the solid "Details" button becomes a
  "Details →" text link and the calendar/share buttons lose their frame
  (soft background, round icons on phones). `.ce-action-btn` (single event,
  tiles, cards) is unframed as well.

## [2.1.6] — 2026-12-01

### Changed
- **Timeline shows the day.** `.ce-timeline-date` (day in the group colour
  and weekday) is now visible beside each card in the list timeline; it was
  rendered but hidden, so only the month heading said when an event takes
  place. The centred timeline is unchanged.
- **Compact timeline on phones** (≤ 600 px): no rail or dot, tighter card
  padding, smaller title, badges and buttons (38 px instead of 48 px).

## [2.1.5] — 2026-12-01

### Changed
- **Lighter tiles without a photo.** `[club_events_tiles]` no longer renders
  the date placeholder block for events without a featured image (the date
  appeared twice). The card gets `ce-tile-card--no-image`: a 3px top line
  and the date in the group colour.

## [2.1.4] — 2026-12-01

### Changed
- **Event page follows the theme's spacing and text size.** The plain
  header, the body grid, the details card and the gaps between cards use
  the theme.json spacing presets (`--wp--preset--spacing--*`) and
  `--wp--style--block-gap`, which Astra and block themes provide; the
  previous pixel values remain as fallbacks. The description and the date
  line use the body font size and line height. Group colours stay a plugin
  setting, since they tell the groups apart.

## [2.1.3] — 2026-12-01

### Changed
- **Lighter event page without a photo.** The hero gets
  `ce-event-hero--plain` when the event has no featured image: no coloured
  fill, the title in the heading colour, the group badge filled with its
  colour and other badges outlined, date and place as one muted line with
  coloured icons. With no description (`ce-event-hero--solo`) that line is
  left out, since the details card follows directly. Events with a photo
  keep the image hero.

## [2.1.2] — 2026-11-30

### Fixed
- **Events in site search and theme archives.** Their preview was empty
  (imported events often have no text) and the date shown was the day the
  event was imported. The excerpt now reads "date · time · place", followed
  by the event's own summary if it has one, and `get_the_date()` returns the
  event date for events on the front end. Admin, REST and feeds keep the
  real post data.

## [2.1.1] — 2026-11-29

### Changed
- **"du" in every German locale.** The formal overrides are gone: clubs
  address their members informally, so `de_DE_formal` and `de_CH` use
  "du" like the other German locales (widgets, blocks, e-mails, admin).
  `tests/i18n.php` now fails on any "Sie"/"Ihr" address. Swiss locales
  keep "ss".

## [2.1.0] — 2026-11-29

### Added
- **Complete German translation.** All 469 strings (admin screens, block
  editor, Elementor widgets, abilities/data API, patterns, loader notices)
  are translated; before only the 154 visitor-facing ones were.
- **German variants follow WordPress conventions.** `de_DE`, `de_AT` and
  `de_CH_informal` address the reader with "du", `de_DE_formal` and
  `de_CH` with "Sie" (`FORMAL` overrides in `tools/i18n/de_more.py`);
  Swiss locales replace "ß" with "ss"; non-Swiss locales use „…“.
- **Block editor translations.** `build-de.py` writes
  `wp-club-events-simple-<locale>-<md5(blocks/index.js)>.json`, which
  `wp_set_script_translations()` loads.
- **`tests/i18n.php`** fails the release when a string has no German
  translation, an editor string is missing from the JSON, a formal locale
  uses "du", a Swiss locale uses "ß", or a placeholder is lost.

## [2.0.0] — 2026-11-29

### Changed
- **Package name `wp-club-events-simple`.** Folder, main file
  (`wp-club-events-simple.php`), release asset (`wp-club-events-simple.zip`)
  and text domain now match the plugin name. Shortcodes, blocks
  (`club-events/*`), the `club_event` post type, taxonomies, options and
  tables keep their names, so existing pages and data keep working.
- **Uninstall keeps data by default.** `uninstall.php` only removes events,
  tables and options when `ce_delete_data_on_uninstall` is on (Settings >
  Uninstall).

### Added
- **Takeover of the old `club-events` package.** While the old copy is
  active, this one switches it off (`deactivate_plugins`) and runs its own
  activation on the next admin request. On `pre_uninstall_plugin` for
  `club-events/club-events.php` the old `uninstall.php` (which deleted all
  events) is removed first, so deleting the old copy is safe.
- **Group filter.** Timeline, cards and calendar render a second chip row
  for `event_type` when the listing is not limited to one group and shows
  more than one. Rows combine (AND). Chips come from the shown events only.
  Items carry `data-category` and `data-type`; bars carry
  `data-filter-key`. An empty state appears when no event matches.

### Improved
- **Events without a photo.** Cards use a date tile in the event colour
  (as in the tiles view) and drop the duplicate date badge.
- **Event page.** Group badge in the hero, hero text aligned with the
  content column (container query), no gap under the header, and a
  two-column details/subscribe layout when there is no description.

## [1.9.0] — 2026-11-26

### Added
- **Branded e-mails** (`CE_Mailer`). One template for the subscription
  confirmation, new-event notices and admin notifications: site logo (or
  name), brand and heading colours from Astra's global palette (hex, as
  e-mail clients ignore CSS variables), a bulletproof button, a details
  table and a footer with the reason for the e-mail. Messages are multipart
  (HTML with inline styles plus a plain-text `AltBody`). Filters:
  `ce_email_args`, `ce_email_colors`, `ce_email_logo_url`, `ce_email_html`.
- **Calendar in event notices.** An `.ics` file is attached
  (`CE_ICS_Export::event_ics()`), plus links to the event's `.ics` and to
  Google Calendar (`CE_ICS_Export::google_calendar_url()`). Date range,
  location (linked to the map URL) and categories/types are listed.
- **List-Unsubscribe** (RFC 2369) and **List-Unsubscribe-Post** one-click
  (RFC 8058) headers.
- Subscribe form/block attributes `show_heading`, `title`, `description`.
- `tests/mail-wp.php` (19 checks, `wp eval-file` on a real site; mails are
  captured, not sent). German strings for all new texts.

### Changed
- Unsubscribe links show a confirmation button (GET) and unsubscribe on
  POST, so link scanners and mail prefetchers cannot unsubscribe anyone.
  Confirm/unsubscribe redirect to the events page, where the form shows the
  result.
- Event notices respect the categories a subscriber chose, and are not sent
  for events that are already over.
- Subscription form: name and e-mail side by side on wide screens, 48 px
  fields with 16 px text, category chips (44 px, selected state via
  `:has()`) in a `<fieldset>` with legend and hint, unsubscribe hint below
  the button, live region for messages. Borders, radius and fonts of the
  fields come from the theme (zero-specificity `:where()` defaults).

### Fixed
- The From name/address from the settings were written into the header
  unchecked; line breaks, quotes and angle brackets are stripped and the
  address is validated.
- **Indented timeline.** `.ce-timeline-wrap` had `max-width: 780px`.
  Constrained group layouts (block themes, Astra with core groups) centre
  narrower children with `margin-inline: auto !important`, so the timeline
  sat indented against the page heading. It now uses `max-width: 100%`;
  the centred variant (`--center`) keeps its 960 px column.

## [1.8.0] — 2026-11-25

### Added
- **Event data for other tools.** New `CE_Data_API`:
  - The event fields `_ce_start_date`, `_ce_end_date`, `_ce_all_day`,
    `_ce_location`, `_ce_location_url`, `_ce_external_url` and `_ce_color`
    are registered post meta with schemas, sanitising and an
    `edit_post` auth callback. They are read and written through
    `/wp/v2/club_event` (`meta`), which makes them usable from the block
    editor, the WordPress apps, WP-CLI and site-management tools. The
    `event_type` colour (`_ce_color`) is registered term meta.
  - WordPress Abilities API (6.9+): category `club-events` with
    `club-events/list-events`, `get-event`, `create-event`,
    `update-event`, `delete-event` (trash by default) and `list-terms`,
    with input/output schemas, permission checks and MCP annotations
    (`readonly`, `destructive`, `idempotent`, `mcp.public`).
  - One write path (`CE_Data_API::save_event()`) for all tools; terms can
    be given as IDs, slugs or names.
- `CE_CPT::normalize_date()`: one date normaliser for the edit screen,
  REST, abilities and the `/club-events/v1/events` range filter. Plain dates
  become start/end of day, ISO 8601 with offset is converted to site time.
- Tests: date normalisation cases in `tests/dates.php`, and
  `tests/data-api-wp.php` (26 checks, run with `wp eval-file` on a real
  WordPress 6.9 site).

## [1.7.1] — 2026-11-25

### Fixed
- **Oversized event titles in lists.** The single-event hero rule
  (`.ce-event-title { font-size: 2rem; font-weight: 800; color: #fff }`)
  was not scoped, so timeline, list and card titles rendered at hero size
  and weight. It now only applies inside `.ce-event-hero`.

### Changed
- **Astra bridge is responsive.** Heading sizes (`font-size-h1`–`h4`),
  button font size and button padding are read for tablet and mobile as
  well and emitted at Astra's breakpoints. Previously only desktop values
  were used, so e.g. the event title stayed 56 px on phones.
  `ce_astra_tokens` receives the device as a second argument.
- Plugin buttons subtract their 1.5 px border from Astra's padding, so they
  have the same outer height as Astra's buttons; the event title uses
  Astra's heading weight.
- Default buttons (without Astra) are at least 44 px high and use 15 px
  text; event action buttons on phones are 48 px.

## [1.7.0] — 2026-11-24

Fixes found by checking a live club site (which still ran 1.2.1).

### Fixed
- **Events vanished on their own day.** "Upcoming" compared the start date
  with the current **UTC** time, while dates are stored in site-local time.
  All-day events (stored at 00:00) disappeared from the timeline, tiles,
  cards, list, hub and the admin dashboard on the day they took place, and
  multi-day events vanished as soon as they had started. `CE_CPT::get_events()`
  gains `upcoming => true`: an event is listed until its end date passes in
  local time (events without an end stay listed for their day).
- **ICS all-day end dates.** `DTEND;VALUE=DATE` is exclusive (RFC 5545), but
  the last day was exported, so a 26.–28.6. event appeared in
  calendars as 26.–27.6. and one-day events had zero length. The feed range
  now also uses local time.
- **Google Calendar sync timezone.** Timed events were stored as UTC and
  shown one/two hours early; Google's exclusive all-day end date added a
  day. Both are converted to the stored site-local format.
- **schema.org dates** carry the real UTC offset (`+01:00`/`+02:00`) instead
  of labelling local time as UTC; all-day events use a plain date.
- "Today" in the monthly calendar and yearly agenda, and the default
  month/year, use the site's timezone; a multi-day event is only greyed out
  in the yearly agenda once it has ended.
- The subscribe form's e-mail placeholder is translatable.

### German
- The catalogs grew from 19 to 104 strings and now cover every
  visitor-facing text (subscribe form and its messages, confirmation and
  notification e-mails, event page, search/views, submission form). The live
  site had these in a hand-edited gettext map in 1.2.1, so updating to
  1.5/1.6.0 would have turned them back to English.

### Accessibility & mobile
- Single event page: the "Event details" box title is an `h2` (it jumped
  from the page `h1` to `h3`, flagged by Lighthouse `heading-order`).
- Links in event descriptions, tile excerpts and the subscribe text are
  underlined, so they do not rely on colour alone (`link-in-text-block`).
- Phones (≤ 480px): listing action buttons share the row evenly and are at
  least 40px tall.

### Design & mobile (from screenshots of a live club site)
- Tiles without an image show a calm date block (day + month in the event
  colour) instead of a large gradient with a calendar icon; the tile title
  loses its coloured underline.
- Phones: listing actions are one "Details" button plus 44px icon buttons
  for calendar and share (labels stay for screen readers).
- Titles hyphenate German compounds instead of breaking mid-word, and theme
  heading decorations (`h2::after` bars) no longer leak into plugin titles.
- Event page: one-day events read "27. November 2026" (not "27. November
  2026 – 27. November 2026"); timed events over midnight show the end date;
  the hero colour follows the event type / theme; the subscribe form in the
  sidebar is no longer a card inside a card. New `CE_CPT::date_range()`.
- German labels for the post type and taxonomies (the breadcrumb read
  "Events"), 124 catalog entries.

### Tested on a real WordPress install
Installed on WordPress 6.9 (SQLite) with a German locale and realistic
events, then checked every shortcode, block, single page, ICS, REST, the
admin screens and the block editor. Findings fixed:
- **Date queries returned nothing on SQLite** (`type => DATETIME` casts).
  Stored values are `Y-m-d H:i:s`, so they are now compared as text: correct
  on MySQL/MariaDB and SQLite (WordPress Playground, SQLite integration).
- **`/events/123.ics` answered 301** to `/events/123.ics/` (canonical
  redirect ran first); the feed handler now runs before it.
- **schema.org Event data only appeared with Astra**; it is now output on
  every theme, and `JSON_HEX_TAG` keeps a `</script>` in a title from
  breaking out of the JSON-LD tag.
- **A code comment was printed on the page** in the hub's list view
  (`// phpcs:ignore …` outside the PHP tag).
- Google sync: the stale-event window compared UTC with local times.

### Fits into Astra + Spectra (tested with Astra 4.14 and Spectra)
- Theme-proof controls: themes pad every `<button>` (Astra: 12×24px, which
  left the hub's view-switch icons 0px wide), restyle `input[type=search]`
  (the search icon covered the text) and underline content links (titles,
  "Details" and "Subscribe" were underlined). The plugin's own controls now
  keep their size and look; colours, fonts and radius still come from Astra.
- Hub toolbar wraps on phones (the Subscribe button ran off-screen).
- Event page: no empty content area (and gap) when an event has no text.

### WordPress coding standards
`phpcs.xml.dist` (WordPress.Security, prepared SQL, i18n, globals, PHP 7.4+)
passes and runs in CI. Request data is unslashed and sanitised everywhere,
redirects use `wp_safe_redirect()`, the subscriber table is passed with the
`%i` identifier placeholder, translatable strings carry translator comments
and ordered placeholders, and admin views/templates no longer overwrite
WordPress globals (`$post`, `$term`, `$cat`, `$post_id`, `$id`).

### Headings
- `[club_events_timeline]` and `[club_events]` take `heading_level`
  (default 3: month = h3, event titles = h4). Set `2` when the timeline sits
  directly below the page title, so no heading level is skipped. The
  Timeline block has a "Month heading level" select for it.

### Tests
- `club-events/tests/dates.php` (28 checks, run in CI).

## [1.6.0] — 2026-09-26

Makes sure the plugin cannot break a website.

### Added
- **Error containment (`CE_Safe`).** Every shortcode, block render, Elementor
  hook and theme/template hook (`pre_get_posts`, `template_include`,
  `body_class`, the Astra filters, `wp_head`, `init` handlers, publish
  notifications) runs inside a guard. A failure discards its partial output,
  returns the unfiltered value or an empty string (a short note for editors),
  and is reported via `wp_trigger_error()` under WP_DEBUG and the
  `ce_render_error` action. Verified by injecting failures into every renderer
  in a sandbox: each page still loaded completely.
- **Safe loading.** Instead of fataling, the plugin shows an admin notice and
  stays inactive when a second copy is active, when another plugin already
  defines one of its classes (checked for all 25), or on WordPress < 6.5 /
  PHP < 7.4. Start-up errors are caught the same way. `ce_plugin()` is
  declared conditionally.
- **Schema self-repair.** `ce_db_version` triggers `create_tables()` once per
  version, because updates do not run the activation hook; this also creates
  the subscriber table on sites where 1.4.0 and earlier never did.
- `club-events/tests/robustness.php` (22 checks, run in CI).

### Changed
- The Astra header `z-index` rule (previously `!important` on every page)
  only applies on single event pages; `.required` is scoped to the plugin's
  forms.
- Front-end initialisation is isolated per component (`safely()`).
- Uninstall removes all 14 plugin options (it left six behind).

## [1.5.0] — 2026-09-26

Prepares the plugin for the WordPress.org plugin directory. Visitors on a
German-language site see no difference.

### Changed
- **Renamed to WP Club Events Simple**, author Outthinkx Club. Display name
  only: the `club-events` slug, text domain, shortcodes, blocks and options are
  unchanged, so existing sites update in place.
- **German via translation files.** A `gettext` filter forced 15 strings to
  German on every site, whatever its language. They now ship as catalogs in
  `club-events/languages/` (de_DE, de_DE_formal, de_CH, de_CH_informal, de_AT;
  built by `tools/i18n/build-de.py`), and the tile button default is the
  translatable "Read more" instead of a hard-coded "Weiterlesen".
- **Club-specific import moved out** of the plugin.
- **No inline scripts.** The subscribe form, event submission, "My events"
  delete and the archive view switcher were printed as inline `<script>`
  tags; they now live in the enqueued `club-events-public.js` as delegated
  handlers (strings via `wp_localize_script`, nonce via a data attribute).
- `date()` → `gmdate()` (identical under WordPress, which runs PHP in UTC);
  renderer output that is escaped internally is annotated for PHPCS.
- Plugin header: author, GPL-2.0-or-later, Plugin URI; readme gains
  Installation, FAQ, **External services** (Google Calendar API, share links)
  and Upgrade Notice sections.

### Fixed
- **Backslashes in saved text.** Request data was sanitised but never
  unslashed, so a quote in the sender name, a calendar name or a submitted
  event gained a backslash (`Kid\'s Club`). All 21 inputs now use
  `wp_unslash()` before sanitising.
- **Schema upgrades never applied.** `CREATE TABLE IF NOT EXISTS` made
  `dbDelta()` read the table name as "IF"; the sync-status columns are now part
  of the table definition.

## [1.4.0] — 2026-09-25

Makes the plugin a first-class citizen of Astra, Spectra / Gutenberg and
Elementor. No shortcode, attribute or option changed; existing pages keep
rendering, now in the theme's colours.

### Compatibility
- Requires WordPress **6.5** or later; tested up to **7.1**. Block API v3 and
  the iframed editor need 6.3+, and 6.5 is the supported floor.
- Editor controls opt into the WordPress 7.0 control styles
  (`__nextHasNoMarginBottom`, `__next40pxDefaultSize`). WordPress 6.7-6.9
  logged a deprecation warning for every text, select, range and toggle
  control in the block inspector; 7.0 removed the old styles.

### Fixed
- **The Astra bridge never took effect.** It was printed in `wp_head` before
  the plugin stylesheet, so the stylesheet's `:root` defaults won the cascade:
  events stayed plugin-blue and only a few button rules followed Astra. The
  bridge is now inline CSS on the `club-events` stylesheet (printed after it),
  which also carries it into the block-editor iframe and the Elementor preview.
- **Wrong Astra palette slots.** Secondary text mapped to
  `--ast-global-color-5` (Astra's secondary *background*, white) and subtle
  backgrounds to `--ast-global-color-7` (near-black in the default palette).
  Slots now follow Astra's meaning (0 brand, 1 alternate brand, 2 headings,
  3 text, 4 primary background, 5 surfaces); muted text and borders are mixed
  from text and surface, so dark palettes stay legible.
- **Astra typography and buttons.** The bridge referenced CSS variables Astra
  does not define (`--ast-button-border-radius`, `--ast-heading-font-family`,
  …), so the hard-coded fallbacks always won and headings were forced to the
  body font. Button colours, radius (Astra 4 four-corner and legacy), padding,
  font size, weight, transform and letter spacing, plus heading font, weight
  and H1–H4 sizes, are now read from the Customizer (`ce_astra_tokens` filter).
- **Aligned blocks broke the editor preview.** Alignment was declared only in
  JavaScript, so choosing Wide/Full made the server-side-render request fail
  with "Invalid parameter(s): attributes", and the front end ignored it.
- **Elementor editor preview.** Widgets re-rendered after a setting change
  were never initialised: the Events Hub did not respond and timeline items
  stayed at opacity 0. The front-end script now initialises idempotently and
  hooks `frontend/element_ready/global` (exposed as `ClubEvents.init()`).
- Single events no longer override a sidebar chosen in the Astra meta box or
  Customizer (the full-bleed hero applies only to the full-width layout);
  Astra breadcrumbs now cover category, type and tag archives.

### Added
- **Blocks on API v3** with server-side supports: wide/full alignment, anchor,
  margin, padding, text and background colour — usable from Gutenberg and
  Spectra alike. Blocks render inside a wrapper that applies them, and stay
  inside flex parents such as Spectra containers.
- **Accent colour** on every block, chosen from the theme palette. Palette
  values such as `var(--ast-global-color-0)` are kept, so the block follows
  later palette changes.
- **Term dropdowns** for category and event type, in the block inspector and
  the Elementor panel (previously free-text slugs).
- **Block patterns** ("Club Events" category): Events page, Upcoming events
  teaser, Calendar with subscribe form — core blocks only.
- **Elementor Style tab** on all 11 widgets: accent, title, text, secondary
  text, card background, subtle background and border colours; card and
  button corner radius; title, text and button typography — with Elementor
  global colours and fonts. Widgets declare their style/script dependencies.
- `club-events/tests/theme-integration.php` (run in CI): Astra token parsing,
  the colour sanitiser, the block wrapper, and static checks for API v3,
  iframe-ready assets and the Elementor re-init hook.

## [1.3.0] — 2026-08-11

Completes the editor surface: every shortcode is now also a Gutenberg block
**and** an Elementor widget. No markup, attribute, or option changed, so
existing pages render exactly as before.

### Added
- **Events Hub block & Elementor widget** (`[club_events]`). The hub block was
  registered server-side in 1.2.0 but never registered in the editor script, so
  it never appeared in the inserter; it now does, with controls for the enabled
  views, the default view, columns, search, filter bar, and the Subscribe (ICS)
  button.
- **Event Tiles block & Elementor widget** (`[club_events_tiles]`) — same fix,
  plus controls for excerpt, location, time, type badges, share, ICS, and the
  call-to-action label.
- **Event Share Actions block & Elementor widget** (`[club_events_share]`) —
  previously shortcode-only.
- **Timeline layout control** in both editors, exposing the
  `layout="center"` alternating timeline added in 1.2.0.
- `club-events/tests/widgets-parity.php` — a static test that fails if the
  shortcode, block, and Elementor surfaces drift apart again (a block missing
  on either side, an attribute mismatch, a widget passing an attribute the
  shortcode does not accept, or an inconsistent version number).

### Fixed
- Block previews in the editor: the block script never declared
  `wp-server-side-render`, so on sites where nothing else enqueued it every
  block silently fell back to a static placeholder instead of a live preview.
- Elementor switchers that are off now send an explicit `0` for every `show_*`
  attribute. Previously only `show_past`, `show_filter`, and `show_image` were
  translated, so any other toggle turned off would have fallen back to the
  shortcode default (on).
- Elementor text controls (category, event type, CTA label) no longer run
  through `esc_attr()` before being spliced into a shortcode string, which
  double-encoded ampersands in rendered output. Characters that would break
  shortcode parsing are stripped instead.

## [1.2.0] — 2026-07-05

### Added
- **`[club_events]` hub** — a complete "Anlässe" page in one shortcode/block:
  a search box, a view switcher (tiles / list / timeline / calendar), a
  Subscribe (ICS) button, and a category/type filter bar. Views are rendered
  once and switched client-side; search and filter apply across views; the
  chosen view is remembered.
- **Central timeline** — `[club_events_timeline layout="center"]` renders a
  central line with event cards alternating left and right (collapses to a
  single rail on mobile). Also available as the hub's timeline view.
- **Taxonomy management in the backend** — Categories, Event Types, and Tags
  now have their own submenus under *Club Events*, so terms can be added,
  renamed, and deleted freely (e.g. use Categories for teams or sections). Events can be
  assigned to multiple categories and multiple event types.
- **Configurable Events page** (Settings → Events Page & Display): pick an
  existing page (e.g. an "Anlässe" page that already lists all events) as the
  events index. Event back-links and breadcrumbs point there instead of the
  built-in `/events` archive.
- **Hide built-in events archive** option — redirects `/events` to the chosen
  Events page so there is a single events index.

### Changed
- **Restyled the monthly calendar** (`[club_events_overview]`): clean rounded
  day cells, a clear "today" highlight, pill-style event chips, and it now
  honours the site's start-of-week with localized weekday names (Monday-first
  for de-CH).
- All new components inherit Astra (Pro) design tokens via the `--ce-*` bridge.

## [1.1.0] — 2026-06-29

### Added
- **Configurable event types** with full CRUD UI and per-type colour. When a
  colour isn't set, the type falls back to the Astra theme primary
  (`var(--ce-primary)`) so every type always renders with a colour. A
  "Use theme color (Astra)" toggle stores an empty colour to inherit the theme.
- **Multiple calendars**, each able to sync multiple event types.
- **Comprehensive Astra theme bridge** — maps Astra design tokens
  (colours, typography, buttons, inputs, spacing) onto the plugin's components.
- **Dashboard overview** with switchable **tiles / table / timeline** views
  (preference persisted), plus an event-types stat tile.
- **`[club_events_tiles]`** shortcode — blog-card style homepage previews,
  filterable by one or more event types/categories. Options: `columns`,
  `limit`, `show_image`, `show_excerpt`, `show_time`, `show_location`,
  `show_types`, `show_share`, `show_ics`, `cta`. Works with no images for a
  sleek text-only card (colored top accent).
- **Sharing** — native Web Share API with a WhatsApp / Facebook / Email / Copy
  popover fallback, available inline on overview listings (tiles, cards,
  timeline) and on event pages.
- **Inline ICS download** alongside share on overview listings and event pages.
- **`[club_events_share]`** shortcode for standalone share/ICS actions.

### Changed
- Consolidated Google Calendar configuration onto the Calendars admin page
  (removed the duplicate Settings section).
- Improved admin styling across dashboard, calendars, and settings.
- Sleek mobile-optimized presentation of upcoming events.

### Fixed
- Invalid nested-anchor markup in tile/card wrappers that could break the card
  layout — wrappers are now `<div>` with a stretched title-overlay link, so
  action buttons are independently clickable.

## [1.0.0]

### Added
- Initial release: Google Calendar sync, timeline & overview views, blog
  embeds, ICS export, and email subscriptions.

[1.1.0]: https://github.com/lucadesimoni/wp_club_events/releases/tag/v1.1.0
[1.0.0]: https://github.com/lucadesimoni/wp_club_events/releases/tag/v1.0.0
