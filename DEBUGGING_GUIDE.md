# JW Events - Debugging & Troubleshooting Guide

## 🔍 Debugging Tools

### 1. Browser Developer Tools (F12)
**Console Tab:**
- Check for JavaScript errors
- Look for 404 errors for missing files
- Search for error messages

**Network Tab:**
- Verify CSS file is loading: `events.css`
- Verify JavaScript is loaded: `index.js`
- Check response status codes (should be 200)

**Elements Tab:**
- Inspect event list HTML
- Check CSS classes applied
- Verify inline styles

### 2. WordPress Debug Mode
Edit `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Check debug log: `/wp-content/debug.log`

### 3. WordPress Admin
- **Tools > Site Health** - Check for issues
- **Plugins > Plugin File Editor** - View source code
- **Settings > Permalinks** - Verify rewrite rules

---

## 🐛 Common Issues & Solutions

### Issue 1: Block Not Appearing in Block Editor

**Symptoms:**
- Can't find "Event List" block
- Block doesn't show up in search

**Solutions:**
1. **Clear cache:**
   ```
   Clear browser cache (Ctrl+Shift+R)
   Or use incognito/private mode
   ```

2. **Check PHP errors:**
   ```
   Check /wp-content/debug.log
   Look for "Fatal error" or "Parse error"
   ```

3. **Verify file exists:**
   ```
   Confirm blocks/event-list/block.json exists
   Confirm blocks/event-list/index.js exists
   ```

4. **Deactivate/Reactivate:**
   - Go to Plugins
   - Deactivate JW Events
   - Reactivate JW Events
   - Refresh page (Ctrl+Shift+R)

5. **Check browser console:**
   - Press F12
   - Go to Console tab
   - Look for errors
   - Search for "jw-events"

### Issue 2: Events Not Showing in Block/Shortcode

**Symptoms:**
- Block/shortcode shows "No events found"
- Blank space where events should be

**Solutions:**
1. **Create test event:**
   - Go to WordPress Admin
   - Click Events
   - Click Add New
   - Fill in title: "Test Event 2026"
   - Click Publish
   - Go back to post with block/shortcode
   - Refresh page (Ctrl+F5)

2. **Check event status:**
   ```
   Must be Status: Published
   Not Draft, Pending, or Scheduled
   ```

3. **Check event type:**
   ```
   Ensure Event Type taxonomy has values
   Assign event to an event type
   ```

4. **Verify database:**
   ```sql
   -- In phpMyAdmin or WordPress database tool
   SELECT * FROM wp_posts WHERE post_type = 'event';
   -- Should show your events
   ```

5. **Check WP_Query:**
   Add debug code to `class-shortcodes.php`:
   ```php
   // After $query = new WP_Query($query_args);
   error_log('Query args: ' . print_r($query_args, true));
   error_log('Query results: ' . $query->post_count);
   ```

### Issue 3: Styles Not Applied / Block Looks Broken

**Symptoms:**
- Block displays but styling is missing
- Events show as plain text
- Layout looks wrong

**Solutions:**
1. **Check CSS loading:**
   - Press F12
   - Go to Network tab
   - Filter: CSS
   - Look for `events.css`
   - Should have Status: 200 (not 404)

2. **Clear WordPress cache:**
   - If using WP Super Cache, WP Total Cache, etc.
   - Go to plugin settings
   - Click "Clear Cache" or "Purge Cache"

3. **Hard refresh browser:**
   ```
   Windows: Ctrl+Shift+Delete (clear cache) then F5
   Mac: Cmd+Shift+Delete then F5
   ```

4. **Check CSS file exists:**
   ```
   Confirm assets/css/events.css exists
   File should be ~3KB
   ```

5. **Check CSS conflicts:**
   - Press F12
   - Right-click event title
   - Click "Inspect"
   - Look at "Styles" panel
   - Check if CSS is being overridden
   - Look for red strikethrough text

6. **Disable conflicting plugins:**
   - Go to Plugins
   - Deactivate all except JW Events
   - Test block/shortcode
   - If fixed, reactivate one by one to find conflict

### Issue 4: Block Settings Not Working

**Symptoms:**
- Can't change Number of Events
- Event Type dropdown doesn't work
- Settings don't affect output

**Solutions:**
1. **Check JavaScript:**
   - Press F12
   - Go to Console tab
   - Should be no errors
   - Look for "jw-events" in console

2. **Verify block.json:**
   ```json
   Should have:
   "attributes": {
     "limit": {"type": "number", "default": 6},
     "type": {"type": "string", "default": ""}
   }
   ```

3. **Refresh block:**
   - Click block to select it
   - Press Ctrl+A (select all)
   - Press Delete
   - Add block again

4. **Check editor script:**
   - Press F12
   - Network tab
   - Look for `index.js`
   - Should load with Status: 200

### Issue 5: Meta Fields Not Displaying (Date, Time, Location)

**Symptoms:**
- Event title shows but no date/time/location
- Calendar icon appears but no data

**Solutions:**
1. **Check meta data saved:**
   - Go to Events
   - Edit an event
   - Scroll down to meta boxes
   - Verify fields have values
   - Verify fields are saved (no red X)

2. **Check meta field keys:**
   ```
   Should be exactly:
   _event_date
   _event_time
   _event_location
   (with underscore prefix)
   ```

3. **Verify in database:**
   ```sql
   -- In phpMyAdmin
   SELECT * FROM wp_postmeta 
   WHERE post_id = [EVENT_ID]
   AND meta_key LIKE 'event%';
   ```

4. **Check meta box registration:**
   - Look at `class-meta-boxes.php`
   - Verify meta boxes are registered
   - Verify correct meta keys used

5. **Debug rendering:**
   Add to `class-block.php` after `get_post_meta()`:
   ```php
   error_log('Event date: ' . $event_date);
   error_log('Event time: ' . $event_time);
   error_log('Event location: ' . $event_location);
   ```

### Issue 6: Shortcode Not Working

**Symptoms:**
- `[jw_events]` displays as text
- No shortcode output

**Solutions:**
1. **Check syntax:**
   ```
   Must be: [jw_events]
   NOT: [ jw_events ]  (spaces)
   NOT: {jw_events}    (braces)
   ```

2. **Check shortcode registered:**
   Add to `wp-config.php`:
   ```php
   error_log('Checking shortcode...');
   if (has_shortcode(get_post()->post_content, 'jw_events')) {
       error_log('Shortcode found!');
   } else {
       error_log('Shortcode NOT found!');
   }
   ```

3. **Check in post content:**
   - Edit post
   - Check source code (not visual editor)
   - Verify `[jw_events]` is there
   - Not inside another shortcode

4. **Verify class instantiation:**
   - Check `jw-events.php`
   - Should have: `require_once ... class-shortcodes.php`
   - Class should be instantiated at bottom

---

## 🧪 Testing Checklist

### Pre-Launch Testing
- [ ] Create 5+ test events
- [ ] Set event dates, times, locations
- [ ] Assign event types to events
- [ ] Test `[jw_events]` shortcode
- [ ] Test Gutenberg block
- [ ] Test block settings (limit, type)
- [ ] Test on mobile device
- [ ] Test in different browsers
- [ ] Check all links work
- [ ] Verify CSS displays correctly

### Post-Launch Monitoring
- [ ] Check /wp-content/debug.log daily
- [ ] Monitor for JavaScript errors (F12)
- [ ] Test block/shortcode regularly
- [ ] Check performance (Network tab)
- [ ] Monitor server error logs
- [ ] Gather user feedback
- [ ] Monitor WordPress.org reviews

---

## 🔧 Advanced Debugging

### Enable All Logging
Edit `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);

// Log queries too
define('SAVEQUERIES', true);
```

### Debug Query
In `class-shortcodes.php`, after WP_Query:
```php
global $wp_query;
error_log('WP_Query: ' . print_r($wp_query, true));
```

### Debug Block Attributes
In `class-block.php`, at start of render_block:
```php
error_log('Block attributes: ' . print_r($attributes, true));
```

### Test REST API
Visit: `/wp-json/wp/v2/event`
Should return JSON list of events

---

## 📊 Performance Monitoring

### Check Load Time
- Press F12
- Go to Network tab
- Look at time for `events.css`
- Should be < 100ms

### Monitor Queries
Add to bottom of `wp-config.php`:
```php
if (defined('SAVEQUERIES') && SAVEQUERIES) {
    add_action('wp_footer', function() {
        global $wpdb;
        echo '<!-- ' . count($wpdb->queries) . ' queries -->';
    });
}
```

### Check Server Response
- Network tab (F12)
- Check response time for page
- Should be < 1 second

---

## 🚀 Optimization Tips

### Reduce Database Queries
- Use object caching (Redis, Memcached)
- Minimize tax_query usage
- Limit posts_per_page

### Optimize CSS
- Minify events.css
- Remove unused selectors
- Combine with theme CSS

### Lazy Load Images
- Add loading="lazy" to featured images
- Implement native lazy loading
- Use CDN for images

---

## 📝 Error Reporting

If you encounter errors:

1. **Note the error message**
2. **Check /wp-content/debug.log**
3. **Open browser console (F12)**
4. **Check Network tab for 404s**
5. **Try to reproduce consistently**
6. **Test with other plugins disabled**
7. **Test with default theme**

Then provide:
- Error message (exact text)
- WordPress version
- PHP version
- List of active plugins
- Steps to reproduce

---

## 🎯 Performance Benchmarks

Target metrics:

| Metric | Target |
|--------|--------|
| CSS load time | < 100ms |
| Block render time | < 500ms |
| Page load impact | < 200ms |
| Database queries | 1-2 |
| Memory usage | < 5MB |

---

## 💡 Prevention Tips

### Avoid Common Mistakes
❌ Don't mix `[ jw_events ]` (spaces)
❌ Don't use in comments/widgets unsupported by plugin
❌ Don't delete event posts after removing block/shortcode
❌ Don't edit block JSON manually
❌ Don't modify plugin files via WordPress editor

### Best Practices
✅ Always test on staging first
✅ Backup database before major changes
✅ Keep WordPress and plugins updated
✅ Use child theme for CSS customizations
✅ Monitor debug.log regularly
✅ Test in multiple browsers
✅ Clear cache after updates

---

For more help, see:
- [SHORTCODES_BLOCKS_GUIDE.md](SHORTCODES_BLOCKS_GUIDE.md)
- [QUICK_REFERENCE.md](QUICK_REFERENCE.md)
- [IMPLEMENTATION_CHECKLIST.md](IMPLEMENTATION_CHECKLIST.md)
