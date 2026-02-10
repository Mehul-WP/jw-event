# Search & Filter - Quick Reference

## Shortcode Usage

### Basic (All filters enabled)
```
[jw_events]
```

### Without Filters
```
[jw_events show_filter="no"]
```

### Custom Configuration
```
[jw_events limit="12" show_search="yes" show_date_range="yes" show_location="yes"]
```

---

## Parameters

| Parameter | Values | Default | Purpose |
|-----------|--------|---------|---------|
| `limit` | 1-50 | 6 | Events per page |
| `type` | slug | (empty) | Default type filter |
| `show_filter` | yes/no | yes | Show filter form |
| `show_search` | yes/no | yes | Show search box |
| `show_date_range` | yes/no | yes | Show date picker |
| `show_location` | yes/no | yes | Show location filter |
| `orderby` | date/title/ID | date | Sort by field |
| `order` | ASC/DESC | DESC | Sort direction |

---

## Filter Form HTML Structure

```html
<form class="jw-events-filter-form">
  <div class="jw-filter-fields">
    <!-- Search Input -->
    <div class="jw-filter-field jw-filter-search">
      <label>Search Events</label>
      <input type="text" name="jw_search" placeholder="...">
    </div>
    
    <!-- Type Filter -->
    <div class="jw-filter-field jw-filter-type">
      <label>Event Type</label>
      <select name="jw_type">...</select>
    </div>
    
    <!-- Location Filter -->
    <div class="jw-filter-field jw-filter-location">
      <label>Location</label>
      <select name="jw_location">...</select>
    </div>
    
    <!-- Date Range -->
    <div class="jw-filter-field jw-filter-date-range">
      <input type="date" name="jw_date_from">
      <input type="date" name="jw_date_to">
    </div>
    
    <!-- Buttons -->
    <div class="jw-filter-actions">
      <button class="jw-filter-button">Search Events</button>
      <a class="jw-filter-reset">Reset Filters</a>
    </div>
  </div>
</form>
```

---

## CSS Classes

### Form Elements
```
.jw-events-filter-form       Form wrapper
.jw-filter-fields            Fields container
.jw-filter-field             Individual field
.jw-filter-search            Search box
.jw-filter-type              Type dropdown
.jw-filter-location          Location dropdown
.jw-filter-date-range        Date range container
.jw-filter-button            Search button
.jw-filter-reset             Reset link
```

### States
```
.jw-events-loading           Loading animation
.jw-error                    Error message
```

---

## Styling Examples

### Custom Button Color
```css
.jw-filter-button {
    background: #ff6b6b;
}
.jw-filter-button:hover {
    background: #ee5a52;
}
```

### Hide Search
```css
.jw-filter-search {
    display: none;
}
```

### Full Width Form
```css
.jw-filter-fields {
    grid-template-columns: repeat(4, 1fr);
}
```

### Stack on Mobile
```css
@media (max-width: 768px) {
    .jw-filter-fields {
        grid-template-columns: 1fr;
    }
}
```

---

## JavaScript API

### Global Object
```javascript
window.JWEventsFilter  // Main filter object
```

### Initialize Filtering
```javascript
JWEventsFilter.filterEvents(jQuery('.jw-events-filter-form'));
```

### Listen for Results
```javascript
jQuery(document).on('jw_events_filtered', function(event, data) {
    console.log('Count:', data.count);
    console.log('Pages:', data.pages);
    console.log('HTML:', data.html);
});
```

### AJAX Configuration
```javascript
{
    action: 'jw_events_filter',
    nonce: jwEventsFilter.nonce,
    search: 'keyword',
    type: 'conference',
    location: 'New York',
    date_from: '2026-01-01',
    date_to: '2026-12-31',
    limit: 6,
    orderby: 'date',
    order: 'DESC'
}
```

---

## PHP API

### Create Instance
```php
$search_filter = new JW_Events_Search_Filter();
```

### Get Event Types
```php
$types = $search_filter->get_event_types();
foreach ($types as $type) {
    echo $type->name;  // Display name
    echo $type->slug;  // URL slug
}
```

### Get Locations
```php
$locations = $search_filter->get_locations();
// Returns: ['New York', 'Los Angeles', 'Chicago', ...]
```

### Build Query
```php
$args = $search_filter->build_query_args([
    'search' => 'workshop',
    'type' => 'conference',
    'location' => 'NYC',
    'date_from' => '2026-01-01',
    'date_to' => '2026-12-31',
    'limit' => 10,
    'orderby' => 'date',
    'order' => 'DESC',
]);

$query = new WP_Query($args);
```

### Render Filter Form
```php
$search_filter->render_filter_form([
    'show_search' => true,
    'show_type' => true,
    'show_date_range' => true,
    'show_location' => true,
    'class' => 'custom-class',
]);
```

### Render Event Item
```php
while ($query->have_posts()) {
    $query->the_post();
    $search_filter->render_event_item();
}
```

---

## Query Parameters (URL)

Filter results are passed via URL GET parameters:

```
?jw_search=keyword
?jw_type=conference
?jw_location=New York
?jw_date_from=2026-01-01
?jw_date_to=2026-12-31
```

Complete example:
```
example.com/events/?jw_search=workshop&jw_type=conference&jw_location=NYC&jw_date_from=2026-01-01&jw_date_to=2026-12-31
```

---

## Filter Hooks

### PHP Filter
```php
apply_filters('jw_events_query_args', $args, $params);
```

Modify query before execution:
```php
add_filter('jw_events_query_args', function($args, $params) {
    $args['post__not_in'] = [1, 2, 3];
    return $args;
}, 10, 2);
```

---

## Common Tasks

### Show Only Upcoming Events
```php
$current_date = date('Y-m-d');
// Use date filter on form or programmatically:
$args = $search_filter->build_query_args([
    'date_from' => $current_date,
]);
```

### Exclude Events from List
```php
add_filter('jw_events_query_args', function($args) {
    $args['post__not_in'] = [1, 5, 10];
    return $args;
}, 10, 1);
```

### Custom Sort Order
```
[jw_events orderby="title" order="ASC"]
```

### Limit Events
```
[jw_events limit="20"]
```

---

## Troubleshooting

### AJAX Not Working
- Check browser console (F12)
- Verify `ajaxurl` is defined
- Check nonce in Network tab
- Ensure jQuery is loaded

### No Results Found
- Check event status (must be Published)
- Verify meta fields are saved
- Check database for events
- Try different search terms

### Form Not Showing
- Check `show_filter="yes"` parameter
- Verify JavaScript is loaded
- Clear browser cache
- Check CSS doesn't hide elements

### Styling Issues
- Check CSS file is loaded
- Verify class names match
- Check z-index conflicts
- Use browser DevTools to inspect

---

## Performance Tips

1. **Index Queries** - Add DB indexes on meta fields
2. **Cache Results** - Use object caching
3. **Limit Results** - Use reasonable limits (6-12)
4. **Optimize Images** - Compress featured images
5. **Lazy Load** - Load images on scroll

---

## Browser Compatibility

- ✅ Chrome/Edge (all versions)
- ✅ Firefox (all versions)
- ✅ Safari 10+
- ✅ Mobile browsers
- ⚠️ IE11 (may need polyfills)

---

## Examples

```
<!-- Simple filter form -->
[jw_events show_filter="yes"]

<!-- No search, only type/location -->
[jw_events show_search="no" show_date_range="no"]

<!-- Custom limit with all filters -->
[jw_events limit="20" show_filter="yes"]

<!-- No filters, just list -->
[jw_events show_filter="no"]
```

---

## Files

- **Class:** `/includes/class-search-filter.php`
- **JavaScript:** `/assets/js/search-filter.js`
- **Styles:** `/assets/css/events.css` (filter section)
- **Guide:** `/SEARCH_FILTER_GUIDE.md`
