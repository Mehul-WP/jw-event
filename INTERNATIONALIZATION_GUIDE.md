# Internationalization & Localization Guide

## Overview

The JW Events Manager plugin is fully internationalized and supports translation into multiple languages. This guide explains how the plugin handles localization and how to add or update translations.

## Translation Files

### Location
All translation files are located in the `/languages` directory:
```
jw-events/languages/
├── jw-events.pot
├── jw-events-es_ES.po
├── jw-events-de_DE.po
├── jw-events-es_ES.mo (compiled)
├── jw-events-de_DE.mo (compiled)
└── README.md (this file)
```

### File Types

**POT File (jw-events.pot)**
- Template file containing all translatable strings
- Used as a reference for translators
- Generated automatically by scanning code for `__()` and `_e()` functions
- Never edit this file manually

**PO Files (jw-events-es_ES.po, jw-events-de_DE.po)**
- Human-readable translation files
- Editable by translators
- Contains original English text and translations
- Format: `msgid` = source, `msgstr` = translation

**MO Files (jw-events-es_ES.mo, jw-events-de_DE.mo)**
- Compiled binary translation files
- Generated from PO files
- Used by WordPress at runtime
- Created using tools like Poedit or msgfmt command

## Current Supported Languages

- 🇪🇸 Spanish (Spain) - `es_ES`
- 🇩🇪 German (Germany) - `de_DE`
- 🇬🇧 English (default) - `en_US`

## Text Domain

The plugin uses the text domain: **`jw-events`**

All translatable strings should use this text domain:
```php
// Display translated string
echo __('Events', 'jw-events');

// Display escaped translated string
echo esc_html__('Events', 'jw-events');

// Echo translated string
_e('Events', 'jw-events');
```

## Translatable Strings in Code

### Correct Usage

```php
// Simple translation
$label = __('Event Date', 'jw-events');

// Escaped HTML output
echo esc_html__('Event Details', 'jw-events');

// With attributes
echo esc_attr__('Select a type', 'jw-events');

// Plural forms
printf(
    _n('%d event', '%d events', $count, 'jw-events'),
    $count
);

// With placeholders
printf(
    __('Event: %s', 'jw-events'),
    $event_title
);
```

### Incorrect Usage (Will NOT be translated)

```php
// Missing text domain
$label = __('Event Date');

// Using concatenation
$message = 'Hello ' . __('World', 'jw-events');

// Stored in variable then translated
$string = 'Event Date';
echo __($string, 'jw-events');
```

## Generating Translations

### Using Poedit (Recommended)

1. Open Poedit
2. File → New Catalog from POT file
3. Select `jw-events.pot`
4. Choose target language (Spanish, German, etc.)
5. Translate strings
6. Save as `.po` file (e.g., `jw-events-es_ES.po`)
7. File → Compile to .mo
8. Upload both files to `/languages` directory

### Using WP-CLI

```bash
# Create POT file
wp i18n make-pot . languages/jw-events.pot \
  --domain=jw-events

# Create PO file from POT
wp i18n make-php . --domain=jw-events
```

### Using Command Line

```bash
# Compile PO to MO
msgfmt jw-events-es_ES.po -o jw-events-es_ES.mo

# Extract translatable strings from code
xgettext -k__ -k_e -k_n -o jw-events.pot **/*.php
```

## Adding a New Translation

### Step 1: Copy the POT file
```bash
cp languages/jw-events.pot languages/jw-events-fr_FR.po
```

### Step 2: Edit the PO file header
```
"Language: fr_FR\n"
"Language-Team: French\n"
```

### Step 3: Translate strings
Replace empty `msgstr` with translations:
```
msgid "Events"
msgstr "Événements"
```

### Step 4: Compile to MO file
```bash
msgfmt jw-events-fr_FR.po -o jw-events-fr_FR.mo
```

### Step 5: Upload files
Upload both `.po` and `.mo` files to `/languages` directory.

## Testing Translations

### WordPress Language Settings

1. Go to Settings → General
2. Set Site Language to desired language
3. WordPress automatically loads appropriate translation files

### Using WP-CLI

```bash
# Set site language
wp option update WPLANG es_ES

# Verify site language
wp option get WPLANG
```

### Using PHP

```php
// Check if translation is loaded
if (is_textdomain_loaded('jw-events')) {
    echo 'Translations loaded';
}

// Get translated string
$translated = __('Events', 'jw-events');
echo $translated; // Should display "Eventos" if Spanish
```

## Translation Guidelines for Translators

### 1. Formatting
- Preserve HTML tags exactly
- Keep punctuation the same
- Don't add or remove spaces

### 2. Context
- Read comments in PO file for context
- Check how string is used in code
- Consider target audience

### 3. Consistency
- Use consistent terminology across plugin
- Check glossary for standard terms
- Review previous translations

### 4. Testing
- Test translations in actual WordPress
- Check layout and spacing
- Verify special characters display correctly

## Translation Statistics

| Language | Strings | Translated | Progress |
|----------|---------|------------|----------|
| Spanish (es_ES) | 45 | 45 | 100% ✅ |
| German (de_DE) | 45 | 45 | 100% ✅ |
| English (en_US) | 45 | 45 | 100% ✅ (default) |

## Translatable Strings Reference

### Core Strings (18 total)
- Events
- Event Type / Event Types
- Event Details
- Date
- Location
- Time
- No events found
- Search / Search events...

### Filter & Form Strings (8 total)
- Event Type dropdown
- Location dropdown
- Date Range
- From / To
- Reset
- Search button

### Error & Permission Strings (2 total)
- Insufficient permissions
- You do not have permission to create events

### Single Event Page Strings (5 total)
- Event Date: / Event Time: / Location:
- Event Types:
- RSVP for this event

### CLI Strings (4 total)
- JW Events CLI
- Event created successfully
- Failed to create event
- Event deleted successfully
- Event not found

### RSVP Strings (3 total)
- RSVP Status
- RSVP
- Cancel RSVP

## Creating Translation Snippets

### Escaping Context
```php
// HTML context - escape HTML entities
_e('This is <strong>bold</strong>', 'jw-events');

// URL context - escape URL
echo esc_url(__('https://example.com', 'jw-events'));

// Attribute context - escape HTML attributes
echo esc_attr__('data-value', 'jw-events');
```

### Plural Forms
```php
// Simple plural
printf(
    _n('%s event', '%s events', $count, 'jw-events'),
    number_format_i18n($count)
);

// Complex plural with format
$message = sprintf(
    _n(
        'Found %d event on %s',
        'Found %d events on %s',
        count($events),
        'jw-events'
    ),
    count($events),
    $location
);
```

### Translation Domains
```php
// Plugin translation
__('My String', 'jw-events');

// Core WordPress
__('Posts', 'default');

// Another plugin
__('String', 'other-plugin-domain');
```

## Performance Impact

### Minimal Overhead
- Translations loaded only once
- Binary .mo files are very fast
- WordPress caches translation files
- No impact if site language matches default

### Optimization Tips
1. Use .mo files (compiled) not .po files
2. Remove unused languages from `/languages`
3. Enable translation caching
4. Minimize custom translatable strings

## Common Translation Issues

### Issue: Strings not translating
**Solution:**
- Verify text domain matches plugin text domain
- Check if translation file exists for site language
- Ensure .mo file is compiled correctly
- Clear WordPress caches

### Issue: Untranslated strings in frontend
**Solution:**
- Verify strings use `__()` not variable concatenation
- Check translation file is loaded
- Verify file encoding is UTF-8
- Test with WordPress language settings

### Issue: Special characters display wrong
**Solution:**
- Ensure PO/MO files are UTF-8 encoded
- Check MySQL character set is utf8mb4
- Verify WordPress charset setting (wp-config.php)

## Resources

### Tools
- **Poedit**: https://poedit.net/ (Easy GUI translator)
- **Lokalize**: https://userbase.kde.org/Lokalize (Linux)
- **msgfmt**: Command-line tool (included in gettext)
- **WP-CLI i18n**: WordPress command-line internationalization

### Documentation
- WordPress i18n: https://developer.wordpress.org/plugins/internationalization/
- gettext specification: https://www.gnu.org/software/gettext/
- Translation communities: https://translate.wordpress.org/

## Contributing Translations

To contribute a new language translation:

1. **Fork the repository** (if using GitHub)
2. **Create a PO file** for your language
   ```bash
   cp languages/jw-events.pot languages/jw-events-xx_XX.po
   ```
3. **Translate all strings** in the PO file
4. **Compile to MO file**
   ```bash
   msgfmt jw-events-xx_XX.po -o jw-events-xx_XX.mo
   ```
5. **Test** in WordPress
6. **Submit pull request** with both `.po` and `.mo` files

### Translation Credits
- Spanish: [Translator Name]
- German: [Translator Name]

## Plugin Localization Support

### By Feature

| Feature | i18n Support | Status |
|---------|--------------|--------|
| Post Type Labels | ✅ Yes | Translatable |
| Taxonomy Labels | ✅ Yes | Translatable |
| Meta Box Labels | ✅ Yes | Translatable |
| Shortcode Output | ✅ Yes | Translatable |
| REST API Messages | ✅ Yes | Translatable |
| RSVP Interface | ✅ Yes | Translatable |
| Search/Filter UI | ✅ Yes | Translatable |
| Email Notifications | ⚠️ Partial | Text only |
| CLI Output | ✅ Yes | Translatable |

## Code Examples

### Registering a Custom Post Type (with translations)
```php
register_post_type('event', [
    'label' => __('Events', 'jw-events'),
    'labels' => [
        'singular_name' => __('Event', 'jw-events'),
        'add_new_item' => __('Add New Event', 'jw-events'),
        'edit_item' => __('Edit Event', 'jw-events'),
        'view_item' => __('View Event', 'jw-events'),
    ],
]);
```

### Translating Plugin Settings
```php
// Register setting
register_setting('jw-events-settings', 'jw_events_email_from');

// Display setting with translation
echo __('Email From:', 'jw-events');
echo get_option('jw_events_email_from');
```

### Using Translated Data in AJAX
```php
// In PHP (server-side)
wp_localize_script('script-handle', 'jwEvents', [
    'labels' => [
        'loading' => __('Loading...', 'jw-events'),
        'error' => __('An error occurred', 'jw-events'),
    ],
]);

// In JavaScript (client-side)
console.log(jwEvents.labels.loading); // Uses translated string
```

## Summary

The JW Events Manager plugin is fully internationalized with:
- ✅ Complete i18n function usage throughout codebase
- ✅ Translation files for Spanish and German
- ✅ POT template for new translations
- ✅ Proper text domain usage
- ✅ UTF-8 encoded files
- ✅ Support for plural forms
- ✅ Escaped output in all contexts

To add your language:
1. Copy `jw-events.pot` to `jw-events-[LANG_CODE].po`
2. Translate strings using Poedit or text editor
3. Compile to `.mo` file
4. Upload both files to `/languages` directory
5. Set WordPress language to your language
6. Test translations throughout the plugin

For support, create an issue or contact the plugin maintainers.
