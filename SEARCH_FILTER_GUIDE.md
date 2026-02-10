# JW Events - Search & Filter Guide

## Overview

The JW Events plugin now includes a powerful search and filtering system that allows users to find events by:
- **Text Search** - Search event titles and content
- **Event Type** - Filter by event category/type
- **Location** - Filter by event location
- **Date Range** - Filter events within a specific date range

---

## Features

### ✨ Search Features
- **Full-text search** on event titles and content
- **Real-time search results** with AJAX
- **Smart matching** and relevance

### 🏷️ Filter Options
- **Event Type Filter** - Browse by event category
- **Location Filter** - Find events in specific locations
- **Date Range Filter** - Search events between two dates
- **Combined Filters** - Use multiple filters together

### 🎯 User Experience
- **Intuitive form interface** with clear labels
- **Auto-submit** search button
- **Reset filters** option to start over
- **Loading animation** while searching
- **Mobile responsive** design
- **AJAX-based results** (no page reload)

---

## Usage

### Shortcode with Filters

#### Basic Shortcode (with filters enabled by default)
```
[jw_events]
```
Displays filter form with all options enabled.

#### Disable Specific Filters
```
[jw_events show_filter="no"]
```
Display events without filter form.

```
[jw_events show_search="no"]
```
Hide search box, show other filters.

```
[jw_events show_date_range="no"]
```
Hide date range filters.

```
[jw_events show_location="no"]
```
Hide location filter.

#### Customize Display
```
[jw_events limit="12" orderby="title" show_filter="yes"]
```

### Shortcode Parameters

| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| `limit` | number | 6 | Events per page |
| `type` | string | (empty) | Default event type filter |
| `orderby` | string | date | Sort field (date/title/ID) |
| `order` | string | DESC | Sort direction (ASC/DESC) |
| `show_filter` | yes/no | yes | Show filter form |
| `show_search` | yes/no | yes | Show search box |
| `show_date_range` | yes/no | yes | Show date range filters |
| `show_location` | yes/no | yes | Show location filter |

### Examples

**Show all events with full filter options:**
```
[jw_events]
```

**Show 20 events, only type and location filters:**
```
[jw_events limit="20" show_search="no" show_date_range="no"]
```

**Show events without any filters:**
```
[jw_events show_filter="no"]
```

**Show upcoming events with date and type filters only:**
```
[jw_events limit="10" show_search="no" show_location="no"]
```

---

## Filter Options

### Search Box
- **Type:** Text input
- **Searches:** Event titles and content
- **Behavior:** Auto-search on submit
- **Example:** Type "Conference" to find all events with that word

### Event Type Filter
- **Type:** Dropdown select
- **Options:** All registered event types
- **Default:** "All Types"
- **Behavior:** Single selection

### Location Filter
- **Type:** Dropdown select
- **Options:** All unique locations from events
- **Default:** "All Locations"
- **Behavior:** Single selection
- **Data Source:** Event Location meta field

### Date Range Filter
- **Type:** Two date inputs (From/To)
- **Format:** YYYY-MM-DD
- **Behavior:** Events between dates (inclusive)
- **Example:** From 2026-01-01 to 2026-12-31

---

## Programmatic Usage

### Get Event Types
```php
$search_filter = new JW_Events_Search_Filter();
$types = $search_filter->get_event_types();

foreach ($types as $type) {
    echo $type->name; // Event Type Name
    echo $type->slug; // event-type-slug
}
```

### Get Locations
```php
$locations = $search_filter->get_locations();
// Returns array of location strings
foreach ($locations as $location) {
    echo $location;
}
```

### Build Query Args
```php
$params = [
    'search' => 'workshop',
    'type' => 'conference',
    'location' => 'New York',
    'date_from' => '2026-01-01',
    'date_to' => '2026-12-31',
    'limit' => 10,
];

$search_filter = new JW_Events_Search_Filter();
$args = $search_filter->build_query_args($params);

$query = new WP_Query($args);
```

### Render Filter Form
```php
$search_filter = new JW_Events_Search_Filter();
$search_filter->render_filter_form([
    'show_search' => true,
    'show_type' => true,
    'show_date_range' => true,
    'show_location' => true,
]);
```

---

## CSS Classes for Styling

### Filter Form Structure
```css
.jw-events-container              /* Main container */
.jw-events-filter-wrapper         /* Filter form wrapper */
.jw-events-filter-form            /* Form element */
.jw-filter-fields                 /* Fields container */

.jw-filter-field                  /* Individual field */
.jw-filter-search                 /* Search input field */
.jw-filter-type                   /* Event type select */
.jw-filter-location               /* Location select */
.jw-filter-date-range             /* Date range container */
.jw-filter-date-from              /* "From" date input */
.jw-filter-date-to                /* "To" date input */

.jw-filter-select                 /* Select element */
.jw-filter-actions                /* Buttons container */
.jw-filter-button                 /* Search button */
.jw-filter-reset                  /* Reset link */

.jw-events-shortcode              /* Events list wrapper */
.jw-events-loading                /* Loading state */
```

### States
```css
.jw-events-loading                /* Loading animation active */
.jw-error                         /* Error message */
```

---

## Customization Examples

### Change Search Button Color
```css
.jw-filter-button {
    background: #ff6b6b;
}

.jw-filter-button:hover {
    background: #ee5a52;
}
```

### Make Filter Form Full Width
```css
.jw-events-filter-form {
    width: 100%;
}

.jw-filter-fields {
    grid-template-columns: repeat(4, 1fr);
}
```

### Hide Search Box
```css
.jw-filter-search {
    display: none;
}
```

### Stack Filters Vertically on Mobile
```css
@media (max-width: 480px) {
    .jw-filter-fields {
        grid-template-columns: 1fr;
    }
}
```

### Modify Loading Animation
```css
@keyframes custom-spin {
    from { transform: translate(-50%, -50%) rotate(0deg); }
    to { transform: translate(-50%, -50%) rotate(360deg); }
}

.jw-events-shortcode.jw-events-loading::after {
    animation: custom-spin 1s linear infinite;
    border-top-color: #ff6b6b;
}
```

---

## AJAX Functionality

### JavaScript Events
The plugin triggers a custom jQuery event after filtering:

```javascript
$(document).on('jw_events_filtered', function(event, data) {
    console.log('Events filtered!');
    console.log('Found: ' + data.count + ' events');
    console.log('Pages: ' + data.pages);
});
```

### Manual Filtering via JavaScript
```javascript
var form = document.querySelector('.jw-events-filter-form');
JWEventsFilter.filterEvents(jQuery(form));
```

### AJAX Request Example
```javascript
jQuery.ajax({
    type: 'POST',
    url: jwEventsFilter.ajaxurl,
    data: {
        action: 'jw_events_filter',
        nonce: jwEventsFilter.nonce,
        search: 'workshop',
        type: 'conference',
        location: 'New York',
        date_from: '2026-01-01',
        date_to: '2026-12-31',
        limit: 6,
        orderby: 'date',
        order: 'DESC'
    },
    success: function(response) {
        if (response.success) {
            console.log(response.data);
        }
    }
});
```

---

## Hooks & Filters

### PHP Filters

#### `jw_events_query_args`
Modify the WP_Query arguments before querying:

```php
add_filter('jw_events_query_args', function($args, $params) {
    // Add custom post__not_in to exclude specific events
    $args['post__not_in'] = [1, 2, 3];
    return $args;
}, 10, 2);
```

### JavaScript Hooks

#### Custom event after filtering
```javascript
jQuery(document).on('jw_events_filtered', function(event, data) {
    // Do something after events are filtered
    console.log('Filtered events:', data);
});
```

---

## Database Queries

### Events Table
Events are stored in `wp_posts` with type `event`:
```sql
SELECT * FROM wp_posts 
WHERE post_type = 'event' 
AND post_status = 'publish'
ORDER BY post_date DESC;
```

### Event Type Terms
Event types are stored in `wp_terms` and linked via `wp_term_relationships`:
```sql
SELECT t.*, tt.* 
FROM wp_terms t
INNER JOIN wp_term_taxonomy tt ON t.term_id = tt.term_id
WHERE tt.taxonomy = 'event_type'
ORDER BY t.name ASC;
```

### Location Meta
Event locations are stored in `wp_postmeta`:
```sql
SELECT DISTINCT meta_value 
FROM wp_postmeta
WHERE meta_key = '_event_location'
AND meta_value != ''
ORDER BY meta_value ASC;
```

### Date Meta
Event dates are stored in `wp_postmeta`:
```sql
SELECT * FROM wp_postmeta
WHERE meta_key = '_event_date'
ORDER BY meta_value DESC;
```

---

## Performance Optimization

### Tips for Best Performance
1. **Index Meta Fields** - Add database indexes on `_event_date` and `_event_location`
2. **Limit Results** - Don't show too many events per page (6-12 recommended)
3. **Use Object Caching** - Enable Redis/Memcached for faster queries
4. **Optimize Images** - Use optimized featured images
5. **Lazy Load** - Consider lazy loading images

### Database Optimization
```sql
-- Add index for date searching
ALTER TABLE wp_postmeta 
ADD INDEX meta_key_value (meta_key, meta_value(50)) 
WHERE meta_key = '_event_date';

-- Add index for location searching
ALTER TABLE wp_postmeta 
ADD INDEX meta_location (meta_key, meta_value(100)) 
WHERE meta_key = '_event_location';
```

---

## Troubleshooting

### Filters Not Working
1. Check browser console (F12) for JavaScript errors
2. Verify AJAX URL is correct in Network tab
3. Ensure nonce is valid (check WP debug.log)
4. Clear WordPress cache

### No Locations Showing
1. Create events with location meta fields
2. Verify locations are saved in wp_postmeta
3. Check location field name is `_event_location`

### Search Not Finding Events
1. Ensure events have content/description
2. Check event status is "Published"
3. Try clearing search cache
4. Verify search is enabled (show_search="yes")

### Date Filter Not Working
1. Verify date format is YYYY-MM-DD
2. Check dates are saved in `_event_date` meta field
3. Ensure dates are in searchable format
4. Try different date range

---

## Browser Support

- ✅ Chrome/Chromium (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)
- ✅ Mobile browsers (iOS Safari, Chrome Mobile)
- ✅ IE11 (with polyfills)

---

## REST API Integration

The search functionality is accessible via REST API:

**Endpoint:** `/wp-json/wp/v2/event?search=keyword&_event_type=type`

**Parameters:**
- `search` - Search keyword
- `_event_type` - Event type slug
- `per_page` - Results per page
- `orderby` - Sort field
- `order` - Sort direction

**Example:**
```
/wp-json/wp/v2/event?search=workshop&_event_type=conference&per_page=10
```

---

## Mobile Responsiveness

### Responsive Breakpoints
- **Large (1200px+)** - 4 columns, full form row
- **Tablet (768px - 1199px)** - 2 columns, 2-row form
- **Mobile (480px - 767px)** - 1 column, stacked form
- **Small Mobile (< 480px)** - 1 column, full-width buttons

### Touch-Friendly Sizing
- Input height: 40px (for comfortable tapping)
- Button padding: 10px 20px (easy to tap)
- Select height: 40px (touch-friendly)

---

## Accessibility

### ARIA Labels
All form inputs include proper labels for screen readers.

### Keyboard Navigation
- Tab through inputs
- Enter to submit form
- Esc to clear search

### Color Contrast
All colors meet WCAG AA standards (4.5:1 minimum).

---

## Security

### Input Sanitization
- All user inputs are sanitized using WordPress functions
- `sanitize_text_field()` - Text inputs
- `sanitize_key()` - Select values
- `esc_attr()` - HTML output

### AJAX Security
- Nonce verification on all AJAX requests
- Check user permissions
- Validate POST data

### SQL Security
- Uses WP_Query (prepared statements)
- No direct SQL queries
- Protection against SQL injection

---

## Examples

### Complete Implementation
```
<!-- In your WordPress post/page -->
[jw_events limit="10" show_filter="yes" show_search="yes" show_date_range="yes" show_location="yes"]
```

### Advanced Customization
```php
// In functions.php or custom plugin
add_filter('jw_events_query_args', function($args, $params) {
    // Only show events from current year
    $current_year = date('Y');
    $args['meta_query'][] = [
        'key' => '_event_date',
        'value' => $current_year,
        'compare' => 'LIKE',
    ];
    return $args;
}, 10, 2);
```

---

## FAQs

**Q: Can I customize the filter form order?**
A: Yes, modify the `render_filter_form()` method parameters in `class-search-filter.php`

**Q: Can I add more filters?**
A: Yes, extend `build_query_args()` in `class-search-filter.php` with additional filters

**Q: How do I make filters persistent?**
A: The form preserves GET parameters automatically in the filter form

**Q: Can I search by multiple criteria at once?**
A: Yes, the form supports multiple simultaneous filters

**Q: Is search real-time or on-submit?**
A: Currently on-submit. Add `this.debounceSearch()` to auto-search on type

---

For more information, see:
- [QUICK_REFERENCE.md](../QUICK_REFERENCE.md)
- [SHORTCODES_BLOCKS_GUIDE.md](../SHORTCODES_BLOCKS_GUIDE.md)
