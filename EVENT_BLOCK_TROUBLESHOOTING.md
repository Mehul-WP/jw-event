# Event Block Troubleshooting Guide

## Issue: Event Block Not Displaying

### Quick Diagnosis

**Step 1: Check Browser Console**
1. Open the post editor in WordPress
2. Press `F12` to open Developer Tools
3. Click the **Console** tab
4. Look for JavaScript errors (red text)
5. Note any errors related to `jw-events` or blocks

**Step 2: Check WordPress Debug Log**
1. Open `/wp-content/debug.log` in your server
2. Look for messages containing "JW Events"
3. Check for registration errors

**Step 3: Verify Block is Registered**
In WordPress admin:
1. Go to **Post/Page Editor**
2. Click the **+** button to add a block
3. Search for **"Event List"** or **"jw-events"**
4. If not found, the block isn't registering properly

---

## Common Issues & Solutions

### Issue 1: Block Not Appearing in Block Library

**Cause:** Block registration failed

**Solution:**
```bash
# 1. Check that block files exist:
- /blocks/event-list/block.json ✓
- /blocks/event-list/build/index.js ✓
- /includes/class-block.php ✓

# 2. Verify in WordPress admin dashboard:
- Go to Tools → Site Health
- Check for plugin errors

# 3. Enable WordPress debug:
# In wp-config.php, set:
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

# 4. Check error log at:
# /wp-content/debug.log

# 5. Clear WordPress cache:
# - Deactivate cache plugins temporarily
# - Clear browser cache (Ctrl+Shift+Delete)
```

### Issue 2: Block Appears but Shows No Content

**Cause:** Render function not being called or events not found

**Solution:**
```php
// Add this to debug render issues
// In /includes/class-block.php render_block() method:

public function render_block($attributes, $content) {
    error_log('JW Events Block rendering with attributes: ' . json_encode($attributes));
    
    $args = [
        'post_type' => 'event',
        'posts_per_page' => isset($attributes['limit']) ? (int)$attributes['limit'] : 6,
        'orderby' => 'date',
        'order' => 'DESC',
    ];
    
    // ... rest of code
}

// Then check /wp-content/debug.log for output
```

**Check that:**
1. At least one event exists (post type: `event`)
2. Events are published (post status: `publish`)
3. No limiting access controls prevent viewing

### Issue 3: Block JavaScript Errors

**Common errors in browser console:**

```
"wp is undefined"
→ Solution: Block editor assets not loading. Check file permissions.

"registerBlockType is not a function"
→ Solution: wp-blocks dependency missing. Verify block.json editorScript path.

"TypeError: eventTypes is not iterable"
→ Solution: useSelect not returning data correctly. Check REST API.
```

### Issue 4: Block CSS Not Applied

**Cause:** Editor CSS not loading

**Solution:**
```json
// Verify in block.json:
{
  "editorScript": "file:./build/index.js",
  "editorStyle": "file:./editor.css"  // ← Add this line
}

// Check that /blocks/event-list/editor.css exists
```

---

## Verification Checklist

- [ ] Block class is instantiated in `jw-events.php`
- [ ] `block.json` exists at correct path
- [ ] `block.json` has valid JSON syntax (no trailing commas)
- [ ] `editorScript` path in `block.json` points to `build/index.js`
- [ ] `/blocks/event-list/build/index.js` file exists
- [ ] At least one "event" post exists
- [ ] Plugin is activated
- [ ] No fatal PHP errors in debug log
- [ ] No JavaScript errors in browser console
- [ ] Cache is cleared (all cache plugins)
- [ ] Browser cache cleared (Ctrl+Shift+Delete)

---

## Testing the Block

### Manual Test (If Block Appears)

1. **Create a test event:**
   - Go to WordPress admin
   - Click "Events" → "Add New"
   - Fill in title and details
   - Click "Publish"

2. **Add block to page/post:**
   - Edit a page or post
   - Click "+" to add block
   - Search for "Event List"
   - Click to insert
   - Configure settings in right panel

3. **Verify output:**
   - View the page/post on frontend
   - Should see list of events
   - Check dates, locations, titles display correctly

### REST API Test (Verify Events Exist)

```bash
# Test via command line:
curl https://yoursite.com/wp-json/jw-events/v1/events

# Should return JSON like:
# [
#   {
#     "id": 1,
#     "title": "My Event",
#     "date": "2026-02-15",
#     ...
#   }
# ]

# If empty array [], no events exist
```

---

## Debug Helpers

### Enable Debug Mode in WordPress

Add to `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);
```

### Check Block Registration

Add temporary code to `jw-events.php`:
```php
add_action('init', function() {
    if (is_user_logged_in() && current_user_can('edit_posts')) {
        $blocks = \WP_Block_Type_Registry::get_instance()->get_registered();
        error_log('Registered blocks: ' . print_r(array_keys($blocks), true));
    }
}, 999);
```

### Clear All Caches

```php
// Add to jw-events.php temporarily:
add_action('admin_init', function() {
    if (isset($_GET['jw_clear_cache'])) {
        wp_cache_flush();
        WP_CLI::runcommand('cache flush');
        wp_die('Cache cleared!');
    }
});

// Then visit: http://yoursite.com/wp-admin/?jw_clear_cache=1
```

---

## Support Resources

**Check These Files First:**
1. `/blocks/event-list/block.json` - Block configuration
2. `/blocks/event-list/build/index.js` - Block JavaScript
3. `/includes/class-block.php` - Block render class
4. `/wp-content/debug.log` - Error messages

**Verify These WordPress Features:**
1. Block editor (Gutenberg) installed
2. Post type "event" exists and has posts
3. REST API accessible
4. User has `edit_posts` capability
5. JavaScript enabled in browser

---

## Need More Help?

1. **Check debug log:** `wp-content/debug.log`
2. **Browser console:** F12 → Console tab
3. **Review code:** Open files listed above
4. **Test REST API:** `https://yoursite.com/wp-json/jw-events/v1/events`
5. **Verify database:** Check `wp_posts` table for `post_type = 'event'`
