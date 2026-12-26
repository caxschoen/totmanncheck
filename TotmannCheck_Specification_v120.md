# TotmannCheck Plugin — Specification v1.2.0 (Multilingual Edition)

**Version:** 1.2.0  
**Author:** SIO Tech, CS  
**WordPress Compatibility:** 6.0+  
**PHP Requirement:** 8.1+  
**License:** GPLv2 or later  
**Plugin URI:** https://blog.siotech.at

---

## Table of Contents

1. [Overview](#overview)
2. [Core Functionality](#core-functionality)
3. [Multilingual Support](#multilingual-support)
4. [Architecture & Design Principles](#architecture--design-principles)
5. [Installation & Deinstallation](#installation--deinstallation)
6. [Configuration](#configuration)
7. [Alert Profiles](#alert-profiles)
8. [Automation & Cron](#automation--cron)
9. [Security](#security)
10. [Internationalization](#internationalization)
11. [Non-Functional Requirements](#non-functional-requirements)
12. [REST API & WP-CLI](#rest-api--wp-cli)
13. [File Structure](#file-structure)
14. [Database Schema](#database-schema)
15. [Error Handling](#error-handling)
16. [Logbook](#logbook)

---

## Overview

**TotmannCheck** is a WordPress plugin that monitors user activity on a WordPress site and sends configurable email notifications when a monitored user has been inactive for a defined period. Inspired by the "Dead Man's Switch" concept, the plugin is designed for use cases such as:

- Emergency contact notifications
- Monitoring users living alone
- Handover of important information
- Digital estate planning
- Content preservation for long-term absence

The plugin operates with minimal database changes, uses WordPress Cron for scheduling, and supports multiple independent alert profiles.

---

## Core Functionality

### Monitoring Mechanism

The plugin monitors a designated **Check User** (a specific WordPress user account) and checks whether that user has created or modified any posts or pages. The monitoring is based on the following WordPress fields:

- `post_modified` — last modification timestamp of a post/page
- `post_modified_gmt` — last modification timestamp in UTC
- `post_author` — author ID of the post/page

### Trigger Logic

1. **Warning Phase:** After a configurable warning period (`warning_duration`), a warning email is sent to the Check User.
2. **Trigger Phase:** After the trigger duration (`trigger_duration`) has elapsed without further activity, a final alert email is sent to configured recipients.
3. **Reminder Phase (optional):** Additional reminder emails can be sent at configurable intervals after the trigger fires.

### Reset Behavior

When any monitored user shows activity (creates or modifies a post/page), the relevant timers are reset independently:

- **Warning reset:** If the Check User is active after the last warning was sent, the warning timer resets.
- **Trigger reset:** If the Check User is active after the trigger was sent, the trigger timer and all associated reminders are reset.

---

## Multilingual Support

Version 1.2.0 introduces full multilingual support with German (`de_DE`) and English (`en_US`) language packs.

### Language Detection & Loading

The plugin automatically detects the site language and loads the appropriate translation:

1. **Explicit setting:** If a language is stored in the `totmanncheck_language` option, it is used.
2. **Fallback:** The site's locale (`get_locale()`) is checked. If it starts with `de_`, German is used; if it starts with `en_`, English is used.
3. **Ultimate fallback:** English is always available as a built-in fallback.

### Translation File

All translatable strings are stored in a JSON file:

```
languages/totmanncheck.json
```

The file contains a complete translation dictionary for all user-facing strings. The plugin loads this file on initialization and merges it with built-in fallback translations.

### Adding New Translations

To add a new language, simply add an entry to the JSON file:

```json
{
    "fr_FR": {
        "totmanncheck": {
            "plugin_name": "TotmannCheck",
            "settings_link": "Paramètres",
            ...
        }
    }
}
```

The plugin will automatically load and use any language present in the JSON file.

---

## Architecture & Design Principles

### Minimum Database Changes

The plugin performs only minimal database modifications:

- **Settings:** Stored in the `wp_options` table (`totmanncheck_settings`).
- **Logbook:** Stored in a dedicated table `wp_totmanncheck_log` (prefix-dependent).
- **Read-only access:** User data, posts, and pages are queried exclusively in read-only mode.

### Cron Strategy

By default, the plugin uses WordPress Cron (`wp_schedule_event` with a 1-hour interval). For low-traffic or private installations, the plugin supports three alternatives:

1. **Server Cron:** Set `DISABLE_WP_CRON = true` in `wp-config.php` and configure a system cronjob to call `wp-cron.php?doing_wp_cron` hourly.
2. **WP-CLI:** Use the command `wp totmanncheck run --allow-root` via a system cronjob.
3. **External Cron:** Use the plugin's REST API endpoint (see [REST API & WP-CLI](#rest-api--wp-cli)) with an external service like cron-job.org.

### Data Privacy (GDPR)

The plugin stores only technical metadata:

- Timestamps
- User IDs
- Recipient email addresses
- Send status

No IP addresses or visitor data are stored.

### Multisite

The plugin is designed for **Single-Site** installations. It uses the WordPress database prefix system and the Options API, which makes it safe for use on Multisite networks (though it is not registered as a network plugin).

---

## Installation & Deinstallation

### Installation

1. Upload the `totmanncheck` folder (containing `totmanncheck.php` and `uninstall.php`) to `/wp-content/plugins/`.
2. Or, zip the folder and upload it via **Plugins → Add New → Upload Plugin** in the WordPress admin.
3. Activate the plugin via **Plugins → Installed Plugins**.
4. Navigate to **Tools → Dead Man's Switch** to configure the plugin.

### Deinstallation

The plugin provides an `uninstall.php` file that runs when the plugin is deleted.

- **Delete all data:** By default, all plugin settings and the logbook are deleted.
- **Keep data:** In the general settings, you can check "Keep data on uninstallation." In this case, settings and the logbook are preserved.

---

## Configuration

### General Settings

| Setting | Description |
|---------|-------------|
| **Keep data on uninstall** | Checkbox. If checked, settings and the logbook are preserved after plugin deletion. |
| **Secret Key** | A 32-character random string generated on activation. Used to secure the REST API endpoint. Can be regenerated at any time. |

### Language Selection

The plugin supports multiple languages. To change the language:

1. Go to **Tools → Dead Man's Switch**.
2. Under **General Settings**, select your preferred language from the dropdown.
3. Save settings.

The plugin will automatically load the corresponding translation from `languages/totmanncheck.json`.

---

## Alert Profiles

Up to **10 independent profiles** can be configured. Each profile is a separate tab on the configuration page. Profiles are stored in the `totmanncheck_settings` option under the `profiles` key.

### Profile Fields

| Field | Description |
|-------|-------------|
| **Enable Profile** | Checkbox to activate/deactivate the profile. |
| **Check User** | Dropdown selecting the WordPress user to monitor. |
| **Warning Duration** | Minutes (1–100,000). Time before the first warning email is sent. |
| **Trigger Duration** | Minutes (1–100,000). Time after which the final alert email is sent. |
| **Number of Reminder Emails** | How many reminder emails to send after the trigger fires (0 = none). |
| **Reminder Interval** | Minutes between reminder emails (1–100,000). |
| **Trigger Subject** | Email subject line. Supports placeholders: `{Checked_User}`, `{Last_Activity}`. |
| **Trigger Message** | Email body. Supports placeholders: `{Checked_User}`, `{Last_Activity}`. |
| **Recipients** | Comma or semicolon-separated list of email addresses. Invalid addresses are logged but ignored. |
| **Attachment** | Files selected from the WordPress Media Library. Multiple files can be attached. |

---

## Automation & Cron

### Default Cron Interval

The plugin registers a custom cron schedule named `totmanncheck_custom` with a **1-hour interval**.

### Cron Alternatives

For private sites with low traffic, the plugin provides three alternatives:

#### Alternative 1: Server Cron

Add to `wp-config.php` (before the "That's all, stop editing!" comment):

```php
define('DISABLE_WP_CRON', true);
```

Then configure a system cronjob (e.g., via cPanel/Plesk or SSH):

```bash
0 * * * * wget -q -O - https://your-site.com/wp-cron.php?doing_wp_cron
```

#### Alternative 2: WP-CLI

If you have SSH access, use:

```bash
wp totmanncheck run --allow-root
```

#### Alternative 3: External Cron (REST API)

1. Navigate to **Tools → Dead Man's Switch**.
2. Copy the **REST API URL** shown on the page (e.g., `https://your-site.com/wp-json/totmanncheck/v1/run?key=YOUR_SECRET_KEY`).
3. Create a cronjob on cron-job.org (or similar) that calls this URL hourly.
4. The plugin validates the request using the **Secret Key** to prevent unauthorized use.

---

## Security

| Aspect | Implementation |
|--------|---------------|
| **Nonces** | `wp_nonce_url()` on the "Send Test Email" button. |
| **Capability Check** | `manage_options` capability required to access the admin page. |
| **Prepared Statements** | All database queries use `$wpdb->prepare()` to prevent SQL injection. |
| **Input Sanitization** | `sanitize_text_field()`, `sanitize_textarea_field()`, `absint()`, `is_email()`. |
| **Secret Key** | 32-character random key generated on activation for REST API authentication. |
| **Hash Verification** | `hash_equals()` is used to compare the Secret Key against the request parameter (constant-time comparison). |
| **Uninstall** | `uninstall.php` is included for clean removal. |
| **No External Tracking** | No telemetry or external tracking services are used. |

---

## Internationalization

All visible text uses WordPress internationalization functions:

- `__()` — for strings that are translated (used in HTML attributes and echoed).
- `_e()` — for strings that are translated and echoed directly.

The plugin's text domain is `totmanncheck`. A `/languages` folder is included with a JSON-based translation file (`totmanncheck.json`) containing all translatable strings.

### Adding a New Language

To add a new language:

1. Add a new language code entry (e.g., `"fr_FR"`) to `languages/totmanncheck.json`.
2. Provide complete translations for all strings in the `totmanncheck` sub-object.
3. The plugin will automatically load and use the new language.

### Translation File Structure

```json
{
    "de_DE": {
        "totmanncheck": {
            "plugin_name": "TotmannCheck",
            "settings_link": "Einstellungen",
            ...
        }
    },
    "en_US": {
        "totmanncheck": {
            "plugin_name": "TotmannCheck",
            "settings_link": "Settings",
            ...
        }
    }
}
```

---

## Non-Functional Requirements

| Requirement | Specification |
|-------------|---------------|
| **WordPress Compatibility** | 6.0+ (supports up to 7.x) |
| **PHP Version** | 8.1 – 8.4 |
| **Core Changes** | None. No modifications to WordPress core files. |
| **Database Changes** | Only `wp_options` (settings) and `wp_totmanncheck_log` (logbook). No changes to existing tables. |
| **External Services** | None. No external APIs or tracking services. |
| **GDPR** | Only technical metadata is stored. No personal data of site visitors is processed. |
| **Multisite** | Single-site only (safe for Multisite via prefix-aware queries, but not registered as a network plugin). |
| **Multilingual** | Supports German (`de_DE`) and English (`en_US`) via JSON-based translation file. |

---

## REST API & WP-CLI

### REST Endpoint

The plugin registers a REST endpoint at:

```
GET /wp-json/totmanncheck/v1/run?key={SECRET_KEY}
```

**Authentication:** The `key` query parameter must match the Secret Key stored in the `totmanncheck_settings` option. Requests without a valid key receive a `403 Forbidden` response.

**Usage:** Call this endpoint via HTTP GET to trigger a manual check. Suitable for external cron services.

### WP-CLI Command

```bash
wp totmanncheck run --allow-root
```

This command runs the same check as the internal cron hook. Requires `WP_CLI` to be loaded.

---

## File Structure

```
totmanncheck/
├── totmanncheck_v120.php    # Main plugin file (all logic)
├── uninstall.php             # Deinstallation routine
└── languages/
    └── totmanncheck.json     # Translations (de_DE, en_US, and additional languages)
```

---

## Database Schema

### `wp_totmanncheck_log`

| Column | Type | Description |
|--------|------|-------------|
| `id` | BIGINT UNSIGNED AUTO_INCREMENT | Primary key |
| `log_time` | DATETIME | Timestamp of the log entry |
| `user_checked` | VARCHAR(255) | Name/login of the monitored user |
| `profile_id` | INT | Profile number (1–10) |
| `recipients` | TEXT | Recipient email addresses |
| `result` | TEXT | Result of the check (e.g., "sent", "error") |

The table is capped at **1,000 entries**. Older entries are automatically deleted via `DELETE FROM wp_totmanncheck_log ORDER BY id ASC LIMIT <count>`.

---

## Error Handling

The plugin handles the following error cases:

| Error Condition | Handling |
|-----------------|-----------|
| **Invalid email address** | Logged with the invalid address listed. The email is skipped. |
| **No recipients configured** | Logged as an error. No email is sent. |
| **Monitored user deleted** | Logged as "User deleted or invalid." |
| **User deactivated** | Logged as "User deleted or invalid." |
| **SMTP failure** | Logged as a generic mail send error. |
| **Attachment not found** | Logged per missing attachment ID. The email is sent without that attachment. |
| **Invalid REST API key** | Returns `403 Forbidden` with message "Invalid or missing security key." |
| **Insufficient permissions** | Returns a die message or 403, depending on context. |

All errors are recorded in the logbook for audit purposes.

---

## Logbook

The logbook is displayed on the plugin's admin page under the **Logbook** section.

### Logbook Columns

| Column | Description |
|--------|-------------|
| **Date/Time** | Timestamp of the check run |
| **User** | Name/login of the monitored user |
| **Profile** | Profile number (1–10) |
| **Recipients** | Recipient email addresses |
| **Result** | Result (e.g., "sent", "Error: User deleted or invalid", etc.) |

The logbook retains the most recent **1,000 entries**.

---

## Appendix: Key Code Sections

### Language Detection & Loading

```php
function totmanncheck_get_language() {
    $lang = get_option( 'totmanncheck_language', 'de_DE' );
    if ( ! in_array( $lang, array( 'de_DE', 'en_US' ) ) ) {
        if ( function_exists( 'get_locale' ) ) {
            $site_locale = get_locale();
            if ( strpos( $site_locale, 'de_' ) === 0 ) return 'de_DE';
            if ( strpos( $site_locale, 'en_' ) === 0 ) return 'en_US';
        }
    }
    return $lang;
}

function totmanncheck_load_language() {
    $lang = totmanncheck_get_language();
    $translations = array();
    if ( file_exists( TOTMANNCHECK_LANGUAGES_FILE ) ) {
        $json = file_get_contents( TOTMANNCHECK_LANGUAGES_FILE );
        if ( $json !== false ) $translations = json_decode( $json, true );
    }
    // Merge with built-in fallbacks...
    return $translations[ $lang ] ?? array();
}
```

### Parameter Renaming (v1.2.0)

All parameter names have been renamed from German to English for consistency:

| Old Name (German) | New Name (English) |
|---|---|
| `triggerbetreff` | `trigger_subject` |
| `triggermeldung` | `trigger_message` |
| `triggerempfaenger` | `trigger_recipients` |
| `triggeranhang` | `trigger_attachments` |
| `warndauer` | `warning_duration` |
| `triggerdauer` | `trigger_duration` |
| `erinnerung_anzahl` | `reminder_count` |
| `erinnerung_abstand` | `reminder_interval` |
| `warning_sent` | `warning_last_sent` |
| `trigger_sent` | `trigger_last_sent` |
| `erinnerung_count` | `reminder_count` |
| `erinnerung_last_sent` | `reminder_last_sent` |

### Placeholder Replacement (in Emails)

```php
private function replace_placeholders( $text, $user, $last_activity_gmt ) {
    if ( empty( $text ) ) return $text;
    $checked_user            = $user ? $user->user_login : '';
    $last_activity_formatted = $last_activity_gmt ? wp_date( 'd.m.Y H:i', $last_activity_gmt ) : '';
    return str_ireplace(
        array( '{Checked_User}', '{Last_Activity}' ),
        array( $checked_user, $last_activity_formatted ),
        $text
    );
}
```

### Reminder Email Logic

```php
if ( $p['trigger_last_sent'] > 0 && $p['reminder_count'] > 0 && $p['reminder_count'] < $p['reminder_count'] ) {
    $reference_time = $p['reminder_last_sent'] > 0 ? $p['reminder_last_sent'] : $p['trigger_last_sent'];
    $next_due = $reference_time + ( $p['reminder_interval'] * 60 );

    if ( $current_time_gmt >= $next_due ) {
        $reminder_num = $p['reminder_count'] + 1;
        $result = $this->send_email( $p, false, $user, $last_activity_gmt, $reminder_num );
        // ... logging and state update ...
    }
}
```

---

## Version History

| Version | Date | Changes |
|---------|------|---------|
| 1.2.0 | 2026 | Renamed all parameter names from German to English; updated JSON translations; updated README and specification. |
| 1.1.9 | 2026 | Added multilingual support (German/English via JSON file); language selector in settings. |
| 1.1.8 | 2026 | Added `{Checked_User}` and `{Last_Activity}` placeholders; corrected reset timing; added reminder emails; tab persistence via localStorage. |
| 1.1.7 | — | Added reminder email configuration fields. |
| 1.1.6 | — | Added WP-CLI and REST API support. |
| 1.1.5 | — | Fixed tab persistence (localStorage). |
| 1.1.4 | — | Media Library picker for attachments. |
| 1.1.3 | — | Added reminder email configuration fields. |
| 1.1.2 | — | WP-CLI and REST API support added. |
| 1.1.1 | — | Fixed tab persistence bug. |
| 1.1.0 | — | Initial release. |

---

## Support

- **Plugin Author:** SIO Tech, CS
- **Website:** https://blog.siotech.at
- **License:** GPLv2 or later

---

*End of Specification*
