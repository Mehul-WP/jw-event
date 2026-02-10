# JW Events - Quick Reference

## 🚀 Quick Start

### Shortcode Usage
```
[jw_events]                          # Display 6 recent events
[jw_events limit="10"]               # Display 10 events
[jw_events type="workshop"]          # Filter by event type
[jw_events limit="5" orderby="title"] # Custom ordering
```

### Gutenberg Block
1. Edit a post/page in Block Editor
2. Click `+` to add block
3. Search `Event List (JW Events)`
4. Configure in Inspector Panel (right sidebar)

---

## 📋 Full Parameter Reference

### Shortcode Attributes

| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| `limit` | number | 6 | Number of events to display (1-50) |
| `type` | string | (empty) | Filter by event type slug |
| `order` | string | DESC | Sort direction (ASC/DESC) |
| `orderby` | string | date | Sort field (date/title/ID) |

**Examples:**
```
[jw_events limit="20"]
[jw_events type="conference" limit="5"]
[jw_events orderby="title" order="ASC"]
[jw_events limit="15" type="workshop" orderby="title"]
```

### Block Attributes (JSON)
```javascript
{
  "limit": 6,      // 1-50
  "type": ""       // Event type slug
}
```

---

## 🎨 CSS Classes Reference

### List Container
```css
.jw-events-shortcode    /* Shortcode wrapper */
.jw-events-block        /* Block wrapper */
.jw-events-list         /* UL element */
```

### Event Item
```css
.jw-event-item          /* List item (LI) */
.jw-event-header        /* Title wrapper */
.jw-event-title         /* Title link */
.jw-event-meta          /* Meta information wrapper */
.jw-event-date          /* Date span with icon */
.jw-event-location      /* Location span with icon */
.jw-event-excerpt       /* Excerpt paragraph */
.jw-event-link          /* "View Details" button */
```

### States
```css
.jw-no-events           /* No events found message */
```

---

## 🔧 Customization Examples

### Change Button Color
```css
.jw-event-link {
    background: #ff6b6b !important;
}

.jw-event-link:hover {
    background: #ee5a52 !important;
}
```

### Hide Location Icon
```css
.jw-event-location::before {
    display: none;
}
```

### Make Title Smaller
```css
.jw-event-title {
    font-size: 16px;
}
```

### Change Grid Layout
```css
.jw-events-list {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}
```

### Full-width Single Column
```css
.jw-events-list {
    grid-template-columns: 1fr;
}
```

---

## 📊 Event Meta Fields

Events can have these meta fields (automatically displayed):

| Meta Key | Display | Example |
|----------|---------|---------|
| `_event_date` | Date | 2026-02-15 |
| `_event_time` | Time | 2:30 PM |
| `_event_location` | Location | Conference Room A |

---

## 🐛 Common Issues & Fixes

### Block not appearing
```
✓ Clear browser cache (Ctrl+Shift+R)
✓ Verify plugin is active
✓ Check console (F12) for JS errors
```

### Styles not applying
```
✓ Check network tab (F12)
✓ Verify events.css is loading
✓ Check CSS specificity in DevTools
```

### No events showing
```
✓ Create test events first
✓ Publish events (status = publish)
✓ Check browser console (F12)
```

### Meta fields not displayed
```
✓ Add meta fields via meta boxes
✓ Save event post
✓ Verify meta data in wp_postmeta table
```

---

## 📁 File Structure

```
includes/
├── class-block.php          ← Block registration & rendering
├── class-shortcodes.php     ← Shortcode implementation
├── class-cpt.php            ← Event post type
├── class-taxonomy.php       ← Event types taxonomy
├── class-meta-boxes.php     ← Meta field inputs
└── ...

blocks/event-list/
├── block.json               ← Block configuration
├── index.js                 ← Block editor script
└── editor.css               ← Editor preview styles

assets/css/
└── events.css               ← Frontend styles
```

---

## 🔗 WordPress Hooks

### Filters Available
- `jw_events_query_args` - Modify WP_Query arguments
- `jw_events_event_item_html` - Modify event HTML
- `the_content` - Add events to post content

### Actions Available
- `init` - Plugin initialization (registered here)
- `wp_enqueue_scripts` - CSS enqueued here
- `enqueue_block_editor_assets` - Editor script loaded here

---

## 💾 Database Query

Events are stored as posts with type `event`:

```sql
SELECT * FROM wp_posts WHERE post_type = 'event' AND post_status = 'publish';
```

Meta fields stored in `wp_postmeta`:
```sql
SELECT * FROM wp_postmeta WHERE meta_key IN ('_event_date', '_event_time', '_event_location');
```

---

## ✅ Implementation Summary

### What's Included
✅ Shortcode implementation with full parameters
✅ Gutenberg block with editor controls
✅ Server-side rendering (dynamic data)
✅ Meta field integration (date, time, location)
✅ Responsive CSS grid layout
✅ Proper security (escaping, sanitization)
✅ Mobile-friendly design
✅ Editor styles and preview
✅ Comprehensive documentation

### Security Features
✅ HTML escaping: `esc_html()`, `esc_url()`, `esc_attr()`
✅ Input validation: `isset()`, `empty()`, `(int)` casting
✅ SQL injection protection: Via WP_Query
✅ XSS protection: Via escaping functions
✅ Nonce handling: Where applicable

---

## 📞 Support

For issues or questions:
1. Check SHORTCODES_BLOCKS_GUIDE.md (detailed guide)
2. Review IMPLEMENTATION_CHECKLIST.md (testing guide)
3. Check browser console (F12) for JS errors
4. Check WordPress debug.log for PHP errors
