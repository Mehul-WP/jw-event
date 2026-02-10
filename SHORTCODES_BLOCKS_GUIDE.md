# JW Events - Shortcodes & Blocks Guide

## Overview

The JW Events plugin provides two ways to embed event listings:

1. **Gutenberg Block** - `Event List (JW Events)` - Modern block editor integration
2. **Shortcode** - `[jw_events]` - Classic shortcode for any post/page

---

## Gutenberg Block Usage

### Block Name
`Event List (JW Events)`

### How to Use
1. Open a post or page in the Block Editor (Gutenberg)
2. Click the "+" button to add a new block
3. Search for "Event List" or "JW Events"
4. Click to add the block to your content

### Block Settings (Inspector Panel)

#### Number of Events
- **Default:** 6
- **Range:** 1-50
- Controls how many events are displayed

#### Filter by Event Type
- **Default:** All Types
- Displays dropdown with available event types from the "Event Type" taxonomy
- Select a specific type to filter results

### Block Features
- ✅ Server-side rendering (displays actual event data)
- ✅ Event title with link
- ✅ Event date and time
- ✅ Event location
- ✅ Event excerpt
- ✅ "View Details" button
- ✅ Responsive grid layout
- ✅ Hover effects and smooth transitions

---

## Shortcode Usage

### Basic Shortcode
```
[jw_events]
```

Displays 6 most recent events by default.

### Shortcode Attributes

#### `limit` (number)
Number of events to display.

```
[jw_events limit="10"]
```
- **Default:** 6
- **Example:** `[jw_events limit="20"]`

#### `type` (string)
Filter events by event type (taxonomy slug).

```
[jw_events type="workshop"]
```
- **Default:** (empty - shows all types)
- **Example:** `[jw_events type="conference"]`

#### `order` (string)
Sort order of events.

```
[jw_events order="ASC"]
```
- **Options:** `ASC` (oldest first), `DESC` (newest first)
- **Default:** `DESC`

#### `orderby` (string)
What field to sort by.

```
[jw_events orderby="title"]
```
- **Options:** `date`, `title`, `ID`
- **Default:** `date`

### Shortcode Examples

**Display 5 upcoming workshops:**
```
[jw_events limit="5" type="workshop"]
```

**Display 15 most recent events (any type), sorted by title:**
```
[jw_events limit="15" orderby="title" order="ASC"]
```

**Display all events with default settings:**
```
[jw_events]
```

---

## Event Meta Fields

The plugin captures the following metadata for events:

| Field | Meta Key | Description |
|-------|----------|-------------|
| Event Date | `_event_date` | Date in any format |
| Event Time | `_event_time` | Time in any format |
| Event Location | `_event_location` | Physical location of event |

These fields are displayed automatically in both blocks and shortcodes when available.

---

## Styling & Customization

### CSS Classes for Shortcodes
```css
.jw-events-shortcode          /* Main container */
.jw-events-list               /* UL list wrapper */
.jw-event-item                /* Individual event LI */
.jw-event-header              /* Event header section */
.jw-event-title               /* Event title link */
.jw-event-meta                /* Metadata container (date, location) */
.jw-event-date                /* Event date element */
.jw-event-location            /* Event location element */
.jw-event-excerpt             /* Event excerpt paragraph */
.jw-event-link                /* "View Details" button link */
.jw-no-events                  /* No events found message */
```

### CSS Classes for Blocks
```css
.jw-events-block              /* Main block container */
.jw-events-list               /* UL list wrapper */
.jw-event-item                /* Individual event LI */
.jw-event-header              /* Event header section */
.jw-event-title               /* Event title link */
.jw-event-meta                /* Metadata container (date, location) */
.jw-event-date                /* Event date element */
.jw-event-location            /* Event location element */
.jw-event-excerpt             /* Event excerpt paragraph */
.jw-event-link                /* "View Details" button link */
.jw-no-events                  /* No events found message */
```

### Custom Styles Example

Add this to your theme's `style.css` or custom CSS:

```css
/* Change event card background color */
.jw-event-item {
    background: #f9fafb;
}

/* Make titles larger */
.jw-event-title {
    font-size: 20px;
}

/* Change button color */
.jw-event-link {
    background: #ff6b6b;
}

.jw-event-link:hover {
    background: #ee5a52;
}

/* Adjust grid columns on mobile */
@media (max-width: 480px) {
    .jw-events-list {
        grid-template-columns: 1fr;
    }
}
```

---

## Filter Hooks

### `jw_events_query_args`
Modify event query arguments:

```php
add_filter('jw_events_query_args', function($args, $atts) {
    // Only show events from current month
    $args['meta_query'] = [/* your query */];
    return $args;
}, 10, 2);
```

### `jw_events_event_item_html`
Customize individual event rendering:

```php
add_filter('jw_events_event_item_html', function($html, $post_id) {
    // Modify event HTML
    return $html;
}, 10, 2);
```

---

## Troubleshooting

### Block Not Showing
1. Ensure the plugin is activated
2. Clear browser cache
3. Verify `blocks/event-list/block.json` exists
4. Check browser console for JavaScript errors

### Shortcode Not Working
1. Ensure you're using the exact shortcode: `[jw_events]`
2. Check that the event post type is registered
3. Verify events exist in the database
4. Check `has_shortcode()` in theme functions

### No Events Display
1. Create test events in the Events admin
2. Check that events have a title
3. Verify event status is "Published"
4. Check event type taxonomy is set correctly

### Styling Issues
1. Ensure CSS file is enqueued: `assets/css/events.css`
2. Check browser DevTools for CSS conflicts
3. Use Inspector panel to view applied styles
4. Check theme's `style.css` for conflicting rules

---

## API Reference

### Block Attributes
```javascript
{
  "limit": 6,      // number
  "type": ""       // string (event type slug)
}
```

### Shortcode Parameters
- `limit` - Number (1-50, default: 6)
- `type` - String (event type slug)
- `order` - String (ASC|DESC, default: DESC)
- `orderby` - String (date|title|ID, default: date)

---

## Version History

### v1.0.0
- Initial release
- Gutenberg block implementation
- Shortcode support
- Meta field integration
- Responsive styling
- REST API support
