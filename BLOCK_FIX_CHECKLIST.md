# Event Block Quick Fix Checklist

## ✅ Changes Made

The following fixes have been applied to resolve the "event block not display" issue:

### 1. **Fixed Block Registration** ✓
- Updated `block.json` to reference the correct build file path
- Added `editorStyle` property to block.json
- Enhanced error logging in `class-block.php`
- Changed block registration priority to `100` for better initialization

### 2. **Created Build Directory** ✓
- Created `/blocks/event-list/build/` directory
- Added compiled JavaScript file at `/blocks/event-list/build/index.js`
- Converted JSX to standard JavaScript for broader compatibility
- Improved editor preview with proper `useBlockProps` usage

### 3. **Fixed Plugin Enqueue** ✓
- Removed incorrect script enqueuing from main plugin file
- Let block.json handle all block assets via `register_block_type()`
- Simplified enqueue logic for better reliability

---

## 🔧 Troubleshooting Steps (In Order)

### Step 1: Clear All Caches
```bash
1. In WordPress admin:
   - Settings → General → (scroll down and resave)
   
2. If using cache plugin:
   - Go to cache plugin settings
   - Click "Clear All Cache"
   
3. Browser cache:
   - Press Ctrl + Shift + Delete
   - Clear browser cache
   - Close and reopen browser

4. Hard refresh in editor:
   - Ctrl + Shift + R (or Cmd + Shift + R on Mac)
```

### Step 2: Reactivate Plugin
```bash
1. Go to Plugins → Installed Plugins
2. Find "JW Events Manager"
3. Click "Deactivate"
4. Wait 5 seconds
5. Click "Activate"
6. Check that no errors appear
```

### Step 3: Check Block Appears
```bash
1. Edit any post or page
2. Click the "+" button to add a block
3. Search for "Event List" or "jw-events"
4. If found → Block is working! Skip to Step 5
5. If NOT found → Continue to Step 4
```

### Step 4: Debug Block Registration
```bash
1. Add to wp-config.php (temporarily):
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   define('WP_DEBUG_DISPLAY', false);

2. Go back to plugin and reactivate (see Step 2)

3. Check error log:
   /wp-content/debug.log
   
4. Look for errors containing "jw" or "block"

5. If you see errors:
   - Note the error message
   - Check the file and line number
   - Fix the issue
   - Clear cache and retry

6. If no errors:
   - Block should be working
   - Check Step 5 below
```

### Step 5: Verify Events Exist
```bash
1. Go to WordPress admin
2. Click "Events" in left menu
3. Check if any events are listed

4. If NO events:
   - Click "Add New"
   - Fill in Title: "Test Event"
   - Click "Publish"
   - Go back to Step 3

5. If events exist:
   - Continue to Step 6
```

### Step 6: Test Block Output
```bash
1. Edit a page or post
2. Add the "Event List" block
3. Configure in right panel if desired
4. Click "Publish" or "Preview"
5. Check if events display

6. If displaying → ✅ Issue resolved!

7. If NOT displaying:
   - Check browser console (F12)
   - Look for JavaScript errors
   - Note any error messages
   - Proceed to advanced debugging
```

---

## 📋 Verification Checklist

Run through this checklist to ensure everything is set up correctly:

- [ ] `/blocks/event-list/block.json` exists and has valid JSON
- [ ] `/blocks/event-list/build/index.js` exists with block registration
- [ ] `/blocks/event-list/editor.css` exists
- [ ] `/includes/class-block.php` includes instantiation: `new JW_Events_Block();`
- [ ] Plugin is activated (appears in Plugins list with "Deactivate" option)
- [ ] No errors in WordPress debug log (`/wp-content/debug.log`)
- [ ] At least one "event" post exists and is published
- [ ] Block appears in block library when adding new block
- [ ] Block can be added to pages/posts
- [ ] Block displays events on frontend

---

## 🚀 If Everything Works

Congratulations! Your event block is working. You can now:

1. **Customize the block display:**
   - Edit `/blocks/event-list/build/index.js` for editor behavior
   - Edit `/includes/class-block.php` for frontend rendering

2. **Add more event data:**
   - Create events in WordPress admin
   - Set event metadata (date, location, time)
   - Assign event types

3. **Style the block:**
   - Edit `/blocks/event-list/editor.css` for editor styles
   - Edit `/assets/css/events.css` for frontend styles

4. **Deploy to production:**
   - All files are ready for production
   - Test thoroughly first
   - Clear caches after deployment

---

## 🐛 Advanced Debugging

### Check Browser Console (F12)
```javascript
// These should NOT be undefined
console.log(wp.blocks); // Should show block utilities
console.log(wp.blockEditor); // Should show block editor utilities
console.log(wp.data); // Should show WordPress data utilities

// Check if block is registered
const registry = wp.blocks.getBlockType('jw-events/event-list');
console.log(registry); // Should show block object, not undefined
```

### Test REST API
```bash
# Open browser and visit:
https://yoursite.com/wp-json/jw-events/v1/events

# Should return JSON like:
[
  {
    "id": 1,
    "title": "My Event",
    "content": "...",
    ...
  }
]

# If empty [], no events exist
# If error, REST API not working
```

### Check File Permissions
```bash
# Files should be readable:
ls -la /wp-content/plugins/jw-events/blocks/event-list/

# Should see something like:
-rw-r--r-- ... block.json
-rw-r--r-- ... editor.css
drwxr-xr-x ... build/
-rw-r--r-- ... build/index.js
```

---

## ✉️ Still Need Help?

1. **Check the troubleshooting guide:**
   - [EVENT_BLOCK_TROUBLESHOOTING.md](EVENT_BLOCK_TROUBLESHOOTING.md)

2. **Use the status check tool:**
   - Copy this code to test.php:
   ```php
   require_once(__DIR__ . '/debug/block-status.php');
   ```
   - Visit yoursite.com/test.php
   - Review the status report

3. **Check error log:**
   - /wp-content/debug.log
   - Look for "JW Events" messages

4. **Verify all files exist:**
   - See files list at top of this document

---

## Files Modified/Created

### Modified
- `jw-events.php` - Fixed block enqueue logic
- `includes/class-block.php` - Added error logging and better priority
- `blocks/event-list/block.json` - Updated paths and added editorStyle

### Created
- `blocks/event-list/build/index.js` - Compiled block JavaScript
- `EVENT_BLOCK_TROUBLESHOOTING.md` - Detailed troubleshooting guide
- `debug/block-status.php` - Block status verification tool
- `BLOCK_FIX_CHECKLIST.md` - This file

---

**Last Updated:** February 10, 2026  
**Status:** Ready for testing
