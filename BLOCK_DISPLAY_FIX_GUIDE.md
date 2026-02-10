# JW Events Block Display - Complete Fix Guide

## ✅ What Was Fixed

The Event List (JW Events) block JavaScript file has been completely rewritten to ensure compatibility with WordPress block registration. The previous file had syntax issues that prevented proper block loading.

## 📝 Files Modified

1. **blocks/event-list/build/index.js** - Complete rewrite with proper WordPress patterns
2. **jw-events.php** - Added debug info page
3. **DEBUG_BLOCK_INFO.php** - New debug utility for verification

## 🔧 How to Test the Fix

### Step 1: Clear All Caches
Open your browser console and do the following:
1. **Hard Refresh**: `Ctrl+Shift+Delete` (Windows) or `Cmd+Shift+Delete` (Mac)
2. **Clear Browser Cache**: 
   - Chrome: Settings → Clear browsing data → Cookies and cached files
   - Firefox: Preferences → Privacy → Clear History
3. **Clear WordPress Cache** (if using a caching plugin):
   - Go to WordPress Admin → Any caching plugin settings
   - Click "Clear Cache" or "Purge Cache"

### Step 2: Reactivate Plugin
1. Go to WordPress Admin → Plugins
2. **Deactivate** "JW Events Manager"
3. Wait 2 seconds
4. **Activate** "JW Events Manager"
5. Check for any error messages

### Step 3: Verify Block Registration
1. Go to WordPress Admin → Events → Debug Info
2. Check if:
   - ✓ block.json file is found
   - ✓ build/index.js file is found
   - ✓ editor.css file is found
   - ✓ jw-events/event-list is REGISTERED

If any items show ✗, the block has not been registered properly.

### Step 4: Insert Block
1. Create or edit a **Page** (not a Post)
2. Click the **+** button to add a block
3. Search for **"Event List"** or **"event"**
4. Click on **"Event List (JW Events)"** block
5. You should see a preview with settings

### Step 5: Configure Settings
1. In the right sidebar, you should see:
   - "Event List Settings"
   - "Number of Events to Display" slider (1-50)
   - "Filter by Event Type" dropdown
2. Adjust these settings
3. Save/Publish the page
4. View the page on the frontend - events should display

## 📋 What Was Changed in the JavaScript

### Before (❌ Problematic)
```javascript
registerBlockType('jw-events/event-list', {
	edit: EditComponent,  // Function reference
	save: SaveComponent,
});

function EditComponent(props) {
	// Complex JSX-style rendering
	return el('div', null, ...);
}

save: function() { return null; }  // ❌ SYNTAX ERROR
```

### After (✅ Fixed)
```javascript
(function() {
	'use strict';
	
	// All WordPress dependencies properly destructured
	const { registerBlockType } = wp.blocks;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	// ... etc
	
	function EditComponent(props) {
		// Simplified rendering with proper error handling
		const blockProps = useBlockProps({ ... });
		return el(wp.element.Fragment, null, ...);
	}
	
	function SaveComponent() {
		return null; // Server-side rendering via PHP
	}
	
	// Register AFTER functions are defined
	registerBlockType('jw-events/event-list', {
		edit: EditComponent,
		save: SaveComponent,
	});
})();
```

## 🐛 Common Issues & Solutions

### Issue 1: Block Still Not Appearing
**Solution:**
1. Check browser console for JavaScript errors:
   - Press `F12` to open Developer Tools
   - Go to **Console** tab
   - Look for red error messages
   - Screenshot and send errors if stuck

2. Check WordPress debug log:
   - Open `wp-config.php`
   - Ensure `define('WP_DEBUG', true);`
   - Check `/wp-content/debug.log` for errors

### Issue 2: Block Appears but Settings Don't Work
**Solution:**
1. Ensure WordPress version is 5.0 or higher
2. Check that `wp.blockEditor` is available
3. Try adding just one event first and then test

### Issue 3: Events Not Showing on Frontend
**Solution:**
1. Ensure you have events created with post type `event`
2. Check that the `single-event.php` template exists
3. Verify the RSVP form is displaying (check by viewing page source)

## 📚 Additional Resources

### Block Testing Checklist
- [ ] Block appears in block inserter
- [ ] Block can be added to page
- [ ] Settings panel shows on right sidebar
- [ ] Limit slider works (1-50)
- [ ] Event type filter works
- [ ] Block can be published
- [ ] Events display on frontend
- [ ] No console errors (F12)
- [ ] No debug.log errors

### Files to Verify Exist
- ✓ `blocks/event-list/block.json`
- ✓ `blocks/event-list/build/index.js`
- ✓ `blocks/event-list/editor.css`
- ✓ `includes/class-block.php`
- ✓ `includes/class-rsvp.php`
- ✓ `includes/class-email-notifications.php`

### Key Block Configuration
```json
{
	"apiVersion": 2,
	"name": "jw-events/event-list",
	"title": "Event List (JW Events)",
	"editorScript": "file:./build/index.js",
	"editorStyle": "file:./editor.css",
	"attributes": {
		"limit": { "type": "number", "default": 6 },
		"type": { "type": "string", "default": "" }
	}
}
```

## 🎯 Next Steps After Block Works

Once the block is displaying:

1. **Test RSVP Form**
   - Create an event
   - Add RSVP form to event
   - Submit test RSVP
   - Check confirmation email is sent

2. **Test Email Notifications**
   - Publish a new event
   - Check admin receives notification
   - Check email templates render correctly

3. **Test Email Settings**
   - Go to Events → Email Settings
   - Configure sender email and name
   - Test sending a reminder email

## 💡 Pro Tips

- Always use **Pages** for testing blocks, not Posts
- Use the Debug Info page to verify block registration
- Clear cache after ANY plugin file changes
- Check browser console (F12) for JavaScript errors
- Check WordPress debug.log for PHP errors

## 🆘 If Still Having Issues

1. **Generate Debug Report:**
   ```
   Go to Events → Debug Info
   Copy all information shown
   ```

2. **Check Event Logs:**
   ```
   File: wp-content/debug.log
   Search for: "JW Events"
   Look for error messages
   ```

3. **Verify File Structure:**
   ```
   wp-content/plugins/jw-events/
   ├── blocks/
   │   └── event-list/
   │       ├── block.json ✓
   │       ├── build/
   │       │   └── index.js ✓
   │       ├── editor.css ✓
   │       └── index.js (source)
   ├── includes/
   │   ├── class-block.php ✓
   │   ├── class-rsvp.php ✓
   │   ├── class-email-notifications.php ✓
   │   └── ... other files
   ├── jw-events.php ✓
   └── DEBUG_BLOCK_INFO.php ✓
   ```

---

**Last Updated:** After complete JavaScript rewrite for block compatibility
**Status:** Ready for testing
