=== WP Club Events Simple ===
Contributors: lucadesimoni
Tags: events, calendar, google calendar, ics, gutenberg
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.1.20
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Event calendar for clubs and associations: Google Calendar sync, timeline, calendar and tile views, ICS export, sharing and email subscriptions.

== Description ==

WP Club Events Simple helps clubs and associations publish their events with a
polished front end that adapts to the active theme.

* Create events in WordPress, or sync them from one or more Google Calendars.
* Show events as tiles, cards, a vertical timeline, a monthly calendar, a
  yearly agenda, compact lists, or an all-in-one events hub with search.
* One-click "Add to calendar" (.ics) per event, plus a subscribable ICS feed.
* Share buttons: the device's native share sheet, with WhatsApp, Facebook,
  email and copy-link as fallback.
* Email subscriptions for new events, and an optional front-end form where
  logged-in members submit events for review.
* Every view is available as a block (Gutenberg, Spectra), an Elementor widget
  and a shortcode, with alignment, spacing and colour controls.
* Follows the Astra theme's palette, buttons and typography automatically;
  works with any other theme using its own defaults.

== Installation ==

1. Upload the plugin through *Plugins > Add New > Upload Plugin*, or install it
   from the plugin directory, and activate it.
2. Add events under *Club Events > Add Event*, or connect a Google Calendar
   under *Club Events > Google Calendars*.
3. Insert one of the *Club Events* blocks (or Elementor widgets) on a page, or
   use a shortcode listed below.

== Frequently Asked Questions ==

= Do I need a Google account? =

No. Google Calendar sync is optional; events created in WordPress work
without it.

= Which themes are supported? =

Any theme. With Astra the plugin also picks up the global colour palette,
button style and heading font from the Customizer.

= Can other tools, apps or AI assistants edit events? =

Yes. All event fields (start, end, all-day, location, links, colour) are
registered post meta and readable and writable through the WordPress REST API
(`/wp/v2/club_event`, under `meta`) with the same permissions as the edit
screen. On WordPress 6.9+ the plugin also registers abilities
(`club-events/list-events`, `get-event`, `create-event`, `update-event`,
`delete-event`, `list-terms`), so MCP adapters and AI tools can find and use
them. Dates may be sent as `2026-06-26`, `2026-06-26 19:30` (site time) or ISO
8601 with an offset; they are stored in site time.

= Is the plugin translated? =

It is translation-ready and ships German (Germany, Switzerland, Austria).

== External services ==

This plugin connects to the **Google Calendar API** (Google LLC), only if you
connect a Google Calendar under *Club Events > Google Calendars*.

* What is sent: the calendar ID and the API key you entered, plus the date range
  to fetch. No visitor data is sent.
* When: on the scheduled sync (hourly by default, configurable) and when you
  press "Sync now".
* Terms of service: https://developers.google.com/terms
* Privacy policy: https://policies.google.com/privacy

The share buttons link to WhatsApp (https://wa.me), Facebook
(https://www.facebook.com/sharer/sharer.php) and the visitor's email app.
Nothing is sent to these services unless a visitor clicks the button, and then
only the event's title and URL.

* WhatsApp terms and privacy: https://www.whatsapp.com/legal
* Facebook terms: https://www.facebook.com/terms.php, privacy:
  https://www.facebook.com/privacy/policy

== Shortcodes ==

* `[club_events]` — the full events hub: search, view switcher (tiles / list
  / timeline / calendar) and Subscribe (ICS).
* `[club_events_tiles]` — blog-card style previews of the next events.
* `[club_events_timeline]` — vertical timeline grouped by month.
* `[club_events_overview]` — monthly calendar grid + list.
* `[club_events_cards]` — responsive card grid.
* `[club_events_yearly]` — full-year agenda by month.
* `[club_events_list]` — compact list for sidebars.
* `[club_events_share]` — share + ICS actions for the current event.
* `[club_events_subscribe]` — email subscription form.
* `[club_events_submit]` — frontend event submission.
* `[club_events_my_events]` — user event dashboard.

== Changelog ==

= 2.1.20 =
* Timeline on desktop: search and filter chips sit in a sticky column beside the list, which stays below a pinned theme header.
* Each event is one compact row on desktop, with calendar and share as icon buttons (with tooltips).

= 2.1.19 =
* New setting, on by default: past events no longer show up in the site search or the search dropdown.
* On phones the filter chips fold behind a "Filter" button next to the search box, with a count of active filters.
* The focused search field keeps its solid border in themes that draw a dotted one.

= 2.1.18 =
* Security: the subscribe form has a spam trap, a limit per visitor and hour, and sends at most one confirmation e-mail per address every 10 minutes. It no longer tells whether an address is already subscribed. Unconfirmed sign-ups are removed after 7 days.
* Security: member submissions can only use existing categories and groups and need valid dates.
* Security: password-protected events show no text in listings, feeds and e-mails; colour values and line breaks in calendar files are checked.
* Settings only accept known roles and sync intervals; views load at most 200 events.

= 2.1.17 =
* New option for the Events Timeline, Cards and Calendar (block, shortcode, Elementor widget): a search box above the events, the same as on the events hub.

= 2.1.16 =
* Astra live search: pages first, then events, then posts, at most 5 of each. Events show their date and group, posts their date; upcoming events come first.

= 2.1.15 =
* New setting: show the group and category choice in the subscribe form as a plain list instead of chips.

= 2.1.14 =
* New option for the Event Tiles block, shortcode and Elementor widget: swipe carousel on phones.

= 2.1.13 =
* Event tiles without a photo show a short accent bar instead of a bent top line.

= 2.1.12 =
* Small section headings (event details, month names) use Astra's heading colour.

= 2.1.11 =
* Subscribe form is shorter: the group and category choice is folded away.
* Event pages show the form as its own section below the details, and a new
  setting turns it off there.
* Subscribe fields follow the button radius set in Astra.

= 2.1.10 =
* Archive: even spacing between toolbar, filters and events in all views.
* Filters wrap onto a new line on small screens instead of being cut off.
* With pill buttons in Astra, cards and calendar days get matching rounded corners.

= 2.1.9 =
* Event pages: breadcrumbs sit above the title with a quieter look.
* Every button-like control follows the button radius set in Astra.
* The subscribe form's lists are sanitized before use.

= 2.1.8 =
* The subscribe form also offers the groups (event types): subscribers
  can choose groups, categories or both. Block options and shortcode
  attributes show_groups / show_categories turn each choice on or off.
* Tiles and cards: the event photo links to the event page.

= 2.1.7 =
* Lighter actions: in the timeline "Details →" is a text link, calendar
  and share are unframed soft buttons (round icons on phones). The
  calendar/share buttons elsewhere lose their frame too.

= 2.1.6 =
* The timeline shows the day and weekday beside each event (before, only
  the month heading said when it takes place).
* Compact timeline on phones: no rail or dot, a lighter card, smaller
  badges and buttons.

= 2.1.5 =
* Tiles for events without a photo drop the date placeholder block (it
  showed the date twice): a thin top line and the date in the group colour
  mark the event instead.

= 2.1.4 =
* The event page uses the theme's spacing scale and body text size
  (Astra and block themes provide both), so it follows the site's
  rhythm. Group colours stay a plugin setting.

= 2.1.3 =
* Events without a photo get a plain header like a page title: group
  badge in its colour, the title in the heading colour and date and place
  as one quiet line, instead of a block filled with the group colour.
  Without a description, the date line is left out because the details
  card follows directly.

= 2.1.2 =
* Events in search results and theme archives show when and where they
  take place as their preview (e.g. "5. Dezember 2026 19:30 – 22:00 ·
  Mehrzweckhalle"), followed by their summary if they have one.
* The date themes print for an event is the event date, not the day it
  was published or imported.

= 2.1.1 =
* German uses "du" everywhere, in every German site language (also
  "Deutsch (Sie)" and "Deutsch (Schweiz)"), in all widgets, blocks,
  e-mails and admin screens. Swiss locales keep "ss" instead of "ß".

= 2.1.0 =
* Full German: every text of the plugin is translated, including the
  admin screens, the block editor, the Elementor widgets and the data
  API descriptions (469 texts, up from 154).
* Follows the WordPress language; Swiss locales write "ss" instead of
  "ß". Other languages show English.
* The block editor loads its own translation file.

= 2.0.0 =
* Renamed package: the plugin now installs as `wp-club-events-simple`
  (folder, main file and text domain). Activating it switches off an old
  `club-events` copy automatically; events, settings and subscribers stay.
* Safer uninstall: deleting the plugin keeps all data unless "Delete all
  data when the plugin is deleted" is turned on in Settings. Removing the
  old `club-events` copy from the plugin list no longer deletes events.
* New: filter by group (event type) next to the category filter in the
  timeline, cards and calendar, combined with the category filter. It
  appears on its own when the listing shows more than one group and is not
  limited to one. Only terms that occur in the listing become chips.
* Events without a photo: cards show the date as a calm tile in the event
  colour instead of a stock calendar icon, the same look as the tiles view.
* Event page: shows the group next to the category, the hero text lines up
  with the content, no gap under the header, and without a description the
  details and the subscription form sit side by side.

= 1.9.0 =
* New: branded e-mails (site logo, theme colour from Astra's palette,
  button, details table, footer) with a plain-text alternative, for
  subscription confirmations, new-event notices and admin notifications.
* New: event notices attach an .ics file and link to Apple/Outlook (.ics)
  and Google Calendar; date, location (with map link) and category are
  shown; subscribers who chose categories only get those events; no notices
  for events that are already over.
* New: List-Unsubscribe and one-click unsubscribe headers; the unsubscribe
  link asks for confirmation, so link scanners cannot unsubscribe anyone.
* Subscription form: category chips with 44 px tap targets, fieldset and
  hint ("without a selection you receive all events"), name and e-mail side
  by side on wide screens, fields and button follow the theme's form and
  button styles; optional title/text (show_heading, title, description).
* Fix: the sender name/address from the settings can no longer break the
  e-mail headers.
* Fix: the timeline was centred and indented inside block-theme groups
  (fixed 780 px width); it now uses the width of its container.

= 1.8.0 =
* New: event fields are available in the WordPress REST API (`meta` of
  `/wp/v2/club_event`), readable and writable with edit permissions, so
  apps, site-management and AI tools can change dates, locations and links.
* New: WordPress abilities (6.9+) to list, get, create, update and delete
  events and list categories/types, for MCP adapters and AI assistants.
* Dates from every source (edit screen, REST, abilities, frontend form)
  are normalised the same way; ISO 8601 with offset is converted to site time.

= 1.7.1 =
* Fix: event titles in timelines and lists were shown huge and extra bold;
  the event page title style no longer leaks into them.
* Astra: heading sizes and button size/padding follow Astra's tablet and
  mobile settings too, not only desktop. Plugin buttons have the same outer
  height as Astra buttons.
* Buttons are at least 44 px high (touch target), 48 px in event actions.

= 1.7.0 =
* Fix: events disappeared from "upcoming" lists on their own day and while
  still running; an event now stays listed until it ends (site timezone).
* Fix: ICS all-day events ended a day early; `/events/123.ics` no longer
  answers with a redirect first.
* Fix: Google Calendar sync stored timed events in UTC (1–2 h early) and
  added a day to all-day events.
* Fix: date lists were empty on SQLite databases (WordPress Playground,
  SQLite integration); dates now compare correctly on MySQL and SQLite.
* Fix: schema.org Event data is output with every theme (was Astra-only),
  with the correct UTC offset.
* Fix: a code comment was printed in the hub's list view.
* New: `heading_level` for the timeline and hub (block setting "Month
  heading level") so pages keep a valid heading order.
* Design: image-less tiles show a calm date block; phone listings use one
  "Details" button plus icon buttons; German compounds hyphenate; one-day
  events show a single date.
* Themes: the plugin's buttons, search field and titles keep their look
  under theme button/input/link styles (tested with Astra and Spectra);
  colours, fonts and radius still follow the theme.
* Security & standards: passes WordPress coding-standard checks for
  security, SQL, i18n and PHP 7.4+; safe redirects; JSON-LD hardened.
* German: catalogs cover every visitor-facing string (126 entries).

= 1.6.0 =
* Robustness: nothing the plugin renders or hooks into can take a page down.
  Every shortcode, block, Elementor widget and theme/template hook is guarded;
  if one fails, visitors see the rest of the page, editors see a short note,
  and the error is logged (with WP_DEBUG).
* The plugin refuses to load, with an admin notice instead of a fatal error,
  when a second copy is active, when another plugin uses one of its class
  names, or when WordPress/PHP are too old.
* The database schema is repaired automatically after an update (updates do
  not re-run activation); sites where the subscriber table was never created
  are fixed on the next page view.
* CSS no longer touches anything outside the plugin: the Astra header z-index
  rule now only applies on event pages, and the required-field asterisk style
  is scoped to the plugin's forms.
* Front-end scripts set up each component separately, so one failure cannot
  stop the others or other scripts on the page.
* Uninstall removes all plugin options.

= 1.5.0 =
* Renamed to WP Club Events Simple (the plugin slug, shortcodes and blocks
  are unchanged, so updating keeps everything working). Author: Outthinkx Club.
* Prepared for the WordPress.org plugin directory. No change for visitors on a
  German-language site.
* German now comes from bundled translation files (de_DE, de_CH, de_AT and
  their formal/informal variants) instead of being forced on every site; the
  default tile button label is the translatable "Read more".
* Club-specific import tools are no longer part of the plugin.
* Front-end scripts for the subscribe form, event submission, "My events" and
  the archive view switcher moved from inline <script> tags into the enqueued
  script.
* Fix: text entered in the settings and the calendar editor gained
  backslashes before quotes (request data was never unslashed).
* Fix: the database schema could not be upgraded (dbDelta could not parse
  CREATE TABLE IF NOT EXISTS).
* Readme: installation, FAQ and the External services disclosure.

= 1.4.0 =
* Requires WordPress 6.5 or later (tested up to 7.1). Block editor controls use
  the WordPress 7.0 control styles, so 6.7-6.9 no longer log deprecation
  warnings and nothing shifts on 7.x.
* Astra: the design-token bridge now actually applies. It was printed before
  the plugin stylesheet, whose own defaults overrode it, so events kept the
  plugin's blue instead of the Astra palette. It now loads after the
  stylesheet, and in the block editor and the Elementor preview too.
* Astra: palette slots fixed. Secondary text used Astra's "secondary
  background" colour (white) and subtle backgrounds used a supporting colour
  that is near-black in the default palette. Muted text and borders are now
  mixed from the text and surface colours, so dark palettes work.
* Astra: buttons, heading font and heading sizes are read from the Astra
  Customizer (radius, padding, colours, font size, weight, transform) instead
  of CSS variables Astra never defines.
* Astra: a sidebar chosen for events in the Astra meta box or Customizer is
  respected; breadcrumbs cover category, type and tag archives.
* Gutenberg / Spectra: blocks use block API v3 (iframed editor) and support
  wide/full alignment, anchors, margin, padding, and text/background colours.
  Wide or full alignment used to break the editor preview ("Invalid
  parameter(s): attributes") and was ignored on the front end.
* Gutenberg / Spectra: new Accent colour setting on every block, picked from
  the theme palette (Astra's global colours stay linked to the palette).
* Gutenberg / Spectra: category and event type are dropdowns of your terms.
* Gutenberg / Spectra: three block patterns under "Club Events".
* Elementor: every widget has a Style tab (colours, corner radius, title,
  text and button typography, Elementor global colours and fonts).
* Elementor: category and event type are dropdowns of your terms.
* Elementor: widgets now work in the editor preview after a setting changes.
  The Events Hub did not respond and timeline items stayed invisible.

= 1.3.0 =
* Every shortcode is now also a Gutenberg block and an Elementor widget.
* New Events Hub, Event Tiles, and Event Share blocks + Elementor widgets. The
  hub and tiles blocks were registered server-side but never appeared in the
  block inserter — they do now.
* Timeline layout (default / centred alternating) is now selectable in both
  editors.
* Fixed: block previews fell back to a static placeholder because the editor
  script did not declare wp-server-side-render.
* Fixed: Elementor toggles other than "show past / filter / image" did not
  override the shortcode default when switched off.
* Fixed: double-encoded ampersands in text values passed from Elementor.
* No markup or attribute changes — existing pages render exactly as before.

= 1.2.0 =
* New [club_events] hub: search, view switch (tiles/list/timeline/calendar),
  Subscribe (ICS), and a filter bar — a full "Anlässe" page in one shortcode.
* Central timeline layout with events alternating left/right.
* Backend management submenus for Categories, Event Types, and Tags.
* Configurable Events page + option to hide the built-in /events archive.
* Restyled Monday-first monthly calendar; all components Astra-aligned.

= 1.1.0 =
* Configurable event types with colour + Astra theme-colour fallback.
* Multiple calendars, each syncing multiple event types.
* Dashboard tiles / table / timeline views.
* New [club_events_tiles] blog-card preview shortcode (incl. no-image variant).
* Sharing (native + WhatsApp/Facebook/Email/Copy) and inline ICS download on
  overview listings and event pages.
* Comprehensive Astra design-token bridge; sleek mobile presentation.
* Fixed invalid nested-anchor markup in tile/card wrappers.

= 1.0.0 =
* Initial release: Google Calendar sync, timeline & overview views, blog
  embeds, ICS export, and email subscriptions.

== Upgrade Notice ==

= 2.1.20 =
Modern two-column timeline on desktop.

= 2.1.19 =
Tidier filters on phones; past events left out of the search.

= 2.1.18 =
Security hardening of the subscribe form, member submissions and feeds. Recommended.

= 2.1.17 =
Optional search box for the timeline, cards and calendar.

= 2.1.16 =
Clearer Astra live search: sorted by type, with dates.

= 2.1.15 =
Optional plain list for the subscribe form choices.

= 2.1.14 =
Event tiles can become a swipe carousel on phones.

= 2.1.13 =
Cleaner event tiles without a photo.

= 2.1.12 =
Small headings follow Astra's heading colour.

= 2.1.11 =
Shorter subscribe form; it can be turned off on event pages.

= 2.1.10 =
Even spacing in the event archive; card corners match Astra's buttons.

= 2.1.9 =
Breadcrumbs above the event title; buttons follow Astra's radius.

= 2.1.8 =
Subscribers can choose groups as well as categories.

= 2.1.7 =
Lighter event buttons: no solid Details button, no framed icons.

= 2.1.6 =
Timeline shows each event's day and is compact on phones.

= 2.1.5 =
Lighter event tiles for events without a photo.

= 2.1.4 =
Event page spacing and text size follow the theme.

= 2.1.3 =
Lighter event page for events without a photo.

= 2.1.2 =
Events in site search show their date, time and place instead of an empty preview.

= 2.1.1 =
German always uses the "du" form, also on Swiss and formal German sites.

= 2.1.0 =
Complete German translation in all five WordPress German variants, including admin and block editor.

= 2.0.0 =
New package name (wp-club-events-simple). Install it, activate it, then delete the old "club-events" copy from the plugin list; events, settings and subscribers stay.

= 1.9.0 =
Branded e-mails with calendar file and links, a cleaner subscription form, and the timeline lines up with the page content.

= 1.8.0 =
Event data can now be read and changed through the REST API and WordPress abilities (apps, MCP, AI tools).

= 1.7.1 =
Event titles in lists are no longer oversized, and buttons and headings follow Astra's mobile and tablet sizes.

= 1.7.0 =
Today's and running events stay listed, ICS all-day events end on the right day, lists work on SQLite, and the plugin fits cleanly into Astra and Spectra.

= 1.5.0 =
Club-specific import tools are no longer part of the plugin.
