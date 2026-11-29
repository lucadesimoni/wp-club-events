#!/usr/bin/env python3
"""Write the German catalogs for Club Events (de_DE plus Swiss/Austrian
variants) and compile them with po2mo.php.

Until 1.4.0 these strings were forced to German on every site by a gettext
filter in the main plugin file. They now live in real catalogs, so German
applies only to German-language sites; translate.wordpress.org takes over
once the plugin is listed there.

Usage: python3 tools/i18n/build-de.py
"""
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
LANG = ROOT / "wp-club-events-simple" / "languages"
LOCALES = ["de_DE", "de_DE_formal", "de_CH", "de_CH_informal", "de_AT"]

STRINGS = {
    "All": "Alle",
    "No upcoming events.": "Keine bevorstehenden Anlässe.",
    "No events found.": "Keine Anlässe gefunden.",
    "Add to Calendar": "Zum Kalender hinzufügen",
    "Add to Calendar (.ics)": "Zum Kalender (.ics)",
    "Subscribe": "Abonnieren",
    "Subscribed!": "Abonniert!",
    "Subscribing…": "Wird abonniert…",
    "Loading…": "Wird geladen…",
    "All day": "Ganztägig",
    "All-day event": "Ganztägiger Anlass",
    "Location": "Ort",
    "Details": "Details",
    "Upcoming": "Bevorstehend",
    "Past": "Vergangen",
    "Read more": "Weiterlesen",
    "Share": "Teilen",
    "Copy link": "Link kopieren",
    "Link copied!": "Link kopiert!",
    # Added in 1.6.1: every visitor-facing string (the 1.2.x live site
    # carried these as a hand-edited gettext map).
    "Stay Updated": "Bleib auf dem Laufenden",
    "Subscribe to receive email notifications when new events are posted.": "Abonniere und erhalte eine E-Mail, sobald ein neuer Anlass veröffentlicht wird.",
    "Your Name": "Dein Name",
    "Optional": "Optional",
    "Email Address": "E-Mail-Adresse",
    "you@example.com": "name@beispiel.ch",
    "Categories (optional)": "Kategorien (optional)",
    "You are now subscribed to event updates!": "Du erhältst ab jetzt Benachrichtigungen zu neuen Anlässen!",
    "You have been unsubscribed.": "Du wurdest abgemeldet.",
    "Subscriptions are disabled.": "Anmeldungen sind zurzeit deaktiviert.",
    "Please enter a valid email address.": "Bitte gib eine gültige E-Mail-Adresse ein.",
    "You are already subscribed.": "Du bist bereits angemeldet.",
    "Please check your email to confirm your subscription.": "Bitte prüfe deine E-Mails, um deine Anmeldung zu bestätigen.",
    "Invalid or expired confirmation link.": "Ungültiger oder abgelaufener Bestätigungslink.",
    "Hi %s,": "Hallo %s,",
    "Hi there,": "Hallo,",
    "Confirm your event subscription — %s": "Bestätige dein Anlass-Abonnement — %s",
    "Please click the link below to confirm your subscription to event updates:": "Bitte klicke auf den folgenden Link, um dein Abonnement für Anlass-Benachrichtigungen zu bestätigen:",
    "If you did not request this, please ignore this email.": "Falls du dich nicht angemeldet hast, kannst du diese E-Mail ignorieren.",
    "A new event has been posted: %s": "Ein neuer Anlass wurde veröffentlicht: %s",
    "Date: %s": "Datum: %s",
    "Location: %s": "Ort: %s",
    "More information:": "Weitere Informationen:",
    "Unsubscribe: %s": "Abmelden: %s",
    "New Event: %s": "Neuer Anlass: %s",
    "Event Details": "Anlass-Details",
    "More Information": "Weitere Informationen",
    "All Events": "Alle Anlässe",
    "All events": "Alle Anlässe",
    "More details": "Mehr Details",
    "No events": "Keine Anlässe",
    "%1$d events in %2$d": "%1$d Anlässe im Jahr %2$d",
    "Add to calendar": "Zum Kalender hinzufügen",
    "Search events…": "Anlässe durchsuchen…",
    "Search events": "Anlässe durchsuchen",
    "View": "Ansicht",
    "Tiles": "Kacheln",
    "List": "Liste",
    "Timeline": "Zeitstrahl",
    "Calendar": "Kalender",
    "Cards": "Karten",
    "Subscribe (ICS)": "Abonnieren (ICS)",
    "Subscribe — add all events to your calendar": "Abonnieren — alle Anlässe in deinen Kalender",
    "No events match your search.": "Keine Anlässe passen zu deiner Suche.",
    "Upcoming events": "Nächste Anlässe",
    "Events": "Anlässe",
    "Home": "Startseite",
    "Event not found.": "Anlass nicht gefunden.",
    "Categories": "Kategorien",
    "Category": "Kategorie",
    "Event Types": "Gruppen",
    "Event Type": "Gruppe",
    "Please %s to submit events.": "Bitte %s, um Anlässe einzureichen.",
    "Please %s to view your events.": "Bitte %s, um deine Anlässe zu sehen.",
    "log in": "melde dich an",
    "You do not have permission to submit events.": "Du darfst keine Anlässe einreichen.",
    "Event Title": "Titel des Anlasses",
    "Start": "Beginn",
    "End": "Ende",
    "Description": "Beschreibung",
    "— Select —": "— Auswählen —",
    "Color": "Farbe",
    "Submit Event": "Anlass einreichen",
    "You have not submitted any events yet.": "Du hast noch keine Anlässe eingereicht.",
    "Event": "Anlass",
    "Date": "Datum",
    "Status": "Status",
    "Published": "Veröffentlicht",
    "Pending": "Ausstehend",
    "Draft": "Entwurf",
    "Delete": "Löschen",
    "You must be logged in.": "Du musst angemeldet sein.",
    "Event submissions are not enabled.": "Das Einreichen von Anlässen ist nicht aktiviert.",
    "Please enter an event title.": "Bitte gib einen Titel ein.",
    "Please enter a start date.": "Bitte gib ein Startdatum ein.",
    "Event published successfully!": "Anlass erfolgreich veröffentlicht!",
    "Event submitted for review. An admin will approve it shortly.": "Anlass zur Prüfung eingereicht. Ein Admin gibt ihn in Kürze frei.",
    "Not authorized.": "Nicht berechtigt.",
    "You can only delete your own events.": "Du kannst nur eigene Anlässe löschen.",
    "Published events can only be deleted by an admin.": "Veröffentlichte Anlässe kann nur ein Admin löschen.",
    "Submitting…": "Wird gesendet…",
    "Something went wrong. Please try again.": "Etwas ist schiefgelaufen. Bitte versuche es erneut.",
    "Delete this event?": "Diesen Anlass löschen?",
    "My Events": "Meine Anlässe",
    # Post type and taxonomy labels (breadcrumbs, archive titles, admin).
    "Add Event": "Anlass hinzufügen",
    "Add New Event": "Neuen Anlass hinzufügen",
    "Edit Event": "Anlass bearbeiten",
    "New Event": "Neuer Anlass",
    "View Event": "Anlass ansehen",
    "Search Events": "Anlässe durchsuchen",
    "No events in trash.": "Keine Anlässe im Papierkorb.",
    "Tag": "Schlagwort",
    "Tags": "Schlagwörter",
    "All Categories": "Alle Kategorien",
    "All Types": "Alle Gruppen",
    "Add New Category": "Neue Kategorie",
    "Add New Type": "Neue Gruppe",
    "Edit Category": "Kategorie bearbeiten",
    "Edit Type": "Gruppe bearbeiten",
    "Search Categories": "Kategorien durchsuchen",
    "Search Types": "Gruppen durchsuchen",
    "No categories found.": "Keine Kategorien gefunden.",
    "No types found.": "Keine Gruppen gefunden.",
    "No tags found.": "Keine Schlagwörter gefunden.",
    "Month heading level": "Überschriftenebene der Monate",
    "Pick the level below the heading above the timeline (event titles use the next level).": "Eine Ebene unter der Überschrift über dem Zeitstrahl wählen (Anlass-Titel nutzen die nächste Ebene).",
    # Added in 1.9.0: branded e-mails and the subscription form.
    "If the button does not work, copy this link into your browser:": "Falls der Button nicht funktioniert, kopiere diesen Link in deinen Browser:",
    "Unsubscribe": "Abmelden",
    "One click to confirm and you will receive new events by e-mail.": "Ein Klick zur Bestätigung – dann erhältst du neue Anlässe per E-Mail.",
    "Confirm your subscription": "Bestätige dein Abo",
    "Please confirm that you want to receive new events from %s by e-mail.": "Bitte bestätige, dass du neue Anlässe von %s per E-Mail erhalten möchtest.",
    "Confirm subscription": "Abo bestätigen",
    "You receive this e-mail because this address was entered in the event subscription form.": "Du erhältst diese E-Mail, weil diese Adresse im Anmeldeformular für Anlässe eingetragen wurde.",
    "Unsubscribe from event e-mails?": "Von den Anlass-E-Mails abmelden?",
    "You will no longer receive e-mails about new events.": "Du erhältst dann keine E-Mails mehr zu neuen Anlässen.",
    "Add to calendar (Apple, Outlook)": "In Kalender eintragen (Apple, Outlook)",
    "Google Calendar": "Google Kalender",
    "More information": "Weitere Informationen",
    "New event: %s": "Neuer Anlass: %s",
    "a new event has been published.": "ein neuer Anlass wurde veröffentlicht.",
    "View event": "Anlass ansehen",
    "The attached calendar file (.ics) adds the event to your calendar.": "Mit der angehängten Kalenderdatei (.ics) trägst du den Anlass in deinen Kalender ein.",
    "You receive this e-mail because you subscribed to new events.": "Du erhältst diese E-Mail, weil du neue Anlässe abonniert hast.",
    "[%1$s] New event submission: %2$s": "[%1$s] Neuer Anlass eingereicht: %2$s",
    "New event submission": "Neuer Anlass eingereicht",
    "%s submitted a new event for review.": "%s hat einen neuen Anlass zur Prüfung eingereicht.",
    "Review event": "Anlass prüfen",
    "Administrator notification from WP Club Events.": "Admin-Benachrichtigung von WP Club Events.",
    "Insufficient permissions.": "Keine Berechtigung.",
    "No calendars configured.": "Keine Kalender eingerichtet.",
    "No API key configured.": "Kein API-Schlüssel eingerichtet.",
    "[%1$s] Google Calendar sync failed: %2$s": "[%1$s] Google-Kalender-Sync fehlgeschlagen: %2$s",
    "Google Calendar sync failed": "Google-Kalender-Sync fehlgeschlagen",
    "The Google Calendar sync for \"%s\" has failed after 3 attempts.": "Der Google-Kalender-Sync für «%s» ist nach 3 Versuchen fehlgeschlagen.",
    "Error": "Fehler",
    "Check settings": "Einstellungen prüfen",
    "(No title)": "(Ohne Titel)",
    "Only certain categories (optional)": "Nur bestimmte Kategorien (optional)",
    "Without a selection you receive all events.": "Ohne Auswahl erhältst du alle Anlässe.",
    "You can unsubscribe at any time with the link in every e-mail.": "Abmelden kannst du dich jederzeit über den Link in jeder E-Mail.",
    # Added in 2.0.0.
    "No events match this selection.": "Keine Anlässe für diese Auswahl.",
    "WP Club Events Simple replaces the previous \"Club Events\" package. The old copy has been switched off; your events, settings and subscribers stay as they are. You can delete the old plugin from the plugin list.": "WP Club Events Simple ersetzt das bisherige Paket «Club Events». Die alte Kopie wurde ausgeschaltet; Anlässe, Einstellungen und Abonnenten bleiben unverändert. Das alte Plugin kannst du in der Plugin-Liste löschen.",
    "Uninstall": "Deinstallation",
    "Delete all data when the plugin is deleted": "Beim Löschen des Plugins alle Daten entfernen",
    "Off by default: events, subscribers and settings stay when the plugin is deleted, for example to reinstall it. Turn this on only to remove everything for good.": "Standardmässig aus: Anlässe, Abonnenten und Einstellungen bleiben erhalten, wenn das Plugin gelöscht wird, zum Beispiel für eine Neuinstallation. Nur einschalten, um alles endgültig zu entfernen.",
}


def esc(text):
    return text.replace("\\", "\\\\").replace('"', '\\"')


from de_more import MORE, FORMAL  # noqa: E402  (same folder)

ALL = {**STRINGS, **MORE}
FORMAL_LOCALES = {"de_DE_formal", "de_CH"}
SWISS_LOCALES = {"de_CH", "de_CH_informal"}
# Words the Swiss-first catalog writes with "ss" that take "ß" elsewhere.
ESZETT = {"mässig": "mäßig", "Mässig": "Mäßig", "schliesslich": "schließlich",
          "grossartig": "großartig", "Grösse": "Größe", "grosse": "große", "gross": "groß"}


def localise(locale, msgid, text):
    if locale in FORMAL_LOCALES and msgid in FORMAL:
        text = FORMAL[msgid]
    if locale in SWISS_LOCALES:
        return text.replace("ß", "ss")
    for ch, de in ESZETT.items():
        text = text.replace(ch, de)
    return text.replace("«", "„").replace("»", "“")


def js_strings():
    """msgids used by the block editor script (blocks/index.js)."""
    import re
    src = (ROOT / "wp-club-events-simple" / "blocks" / "index.js").read_text(encoding="utf-8")
    return set(m.group(2).replace("\\'", "'") for m in re.finditer(r"__\(\s*(['\"])((?:\\.|(?!\1).)*)\1\s*,\s*['\"]wp-club-events-simple['\"]", src))


def main():
    import hashlib
    import json
    LANG.mkdir(parents=True, exist_ok=True)
    js_ids = js_strings()
    js_hash = hashlib.md5(b"blocks/index.js").hexdigest()
    for locale in LOCALES:
        lines = [
            'msgid ""',
            'msgstr ""',
            '"Project-Id-Version: WP Club Events Simple\\n"',
            f'"Language: {locale}\\n"',
            '"MIME-Version: 1.0\\n"',
            '"Content-Type: text/plain; charset=UTF-8\\n"',
            '"Content-Transfer-Encoding: 8bit\\n"',
            '"Plural-Forms: nplurals=2; plural=(n != 1);\\n"',
            '"X-Domain: wp-club-events-simple\\n"',
            "",
        ]
        messages = {}
        for msgid, msgstr in ALL.items():
            text = localise(locale, msgid, msgstr)
            lines += [f'msgid "{esc(msgid)}"', f'msgstr "{esc(text)}"', ""]
            if msgid in js_ids:
                messages[msgid] = [text]
        po = LANG / f"wp-club-events-simple-{locale}.po"
        po.write_text("\n".join(lines), encoding="utf-8")
        subprocess.run(["php", str(ROOT / "tools/i18n/po2mo.php"), str(po)], check=True)
        # Block editor: WordPress loads <domain>-<locale>-<md5 of script path>.json.
        messages[""] = {"domain": "messages", "lang": locale, "plural-forms": "nplurals=2; plural=(n != 1);"}
        data = {"translation-revision-date": "", "generator": "build-de.py", "domain": "messages",
                "locale_data": {"messages": messages}}
        (LANG / f"wp-club-events-simple-{locale}-{js_hash}.json").write_text(
            json.dumps(data, ensure_ascii=False, sort_keys=True), encoding="utf-8")


if __name__ == "__main__":
    main()
