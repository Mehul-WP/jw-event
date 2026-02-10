# JW Events Block - Complete Testing Instructions

## 🎯 Goal
Verify that the Event List (JW Events) block now displays in the WordPress block editor and functions correctly.

---

## ✅ Step 1: Verify Plugin Files (5 minutes)

### 1.1 Check Debug Info Page
1. Go to **WordPress Admin** → **Events** → **Debug Info**
2. Verify:
   - ✓ block.json exists ✅
   - ✓ build/index.js exists ✅
   - ✓ editor.css exists ✅
   - ✓ jw-events/event-list is **REGISTERED** ✅

**If any show ✗:**
- Deactivate and reactivate the plugin
- Clear all browser caches
- Try again

---

## ✅ Step 2: Clear All Caches (3 minutes)

### 2.1 Browser Cache
1. Press `Ctrl+Shift+Delete` (Windows) or `Cmd+Shift+Delete` (Mac)
2. Select:
   - ✓ Cookies and cached files
   - ✓ All time period
3. Click **Clear data**

### 2.2 WordPress Cache (if using cache plugin)
1. Find your cache plugin in admin
2. Click **Clear Cache** or **Purge Cache**

### 2.3 Reload Page
- Press `F5` or `Ctrl+R` to reload

---

## ✅ Step 3: Reactivate Plugin (2 minutes)

### 3.1 Deactivate
1. Go to **Plugins**
2. Find **JW Events Manager**
3. Click **Deactivate**
4. Wait 2 seconds

### 3.2 Activate
1. Click **Activate**
2. Wait for page to reload

### 3.3 Verify
- No error messages appear ✓

---

## ✅ Step 4: Test Block in Editor (10 minutes)

### 4.1 Create New Page
1. Go to **Pages** → **Add New**
2. Enter title: **Test Event Display**
3. Click **Add block** (+ button)

### 4.2 Search for Block
1. Type **"Event List"** in block search
2. Look for block titled: **"Event List (JW Events)"**
3. With calendar icon ✓

**If block doesn't appear:**
- Try searching for just **"event"**
- Reload page and try again
- Check browser console (F12) for errors

### 4.3 Add Block
1. Click on **Event List (JW Events)** block
2. Block should insert into page ✓

### 4.4 Verify Settings
1. Block should show settings panel on right side
2. Look for:
   - **Number of Events to Display** (slider 1-50) ✓
   - **Filter by Event Type** (dropdown) ✓

### 4.5 Adjust Settings
1. Change **Number of Events** to 10
2. Choose an **Event Type** from dropdown
3. Settings should update ✓

### 4.6 Save Page
1. Click **Publish** button
2. Page should save without errors ✓

---

## ✅ Step 5: View on Frontend (10 minutes)

### 5.1 View Published Page
1. Click **View Page** (after publishing)
2. Page should load ✓

### 5.2 Check Events Display
1. Look for event list on page
2. Should show events with:
   - Event title ✓
   - Event date ✓
   - Event location ✓
   - Event type ✓

### 5.3 Check Styling
1. Events should be properly styled ✓
2. List should be readable ✓
3. Mobile friendly (view on phone) ✓

**If events don't show:**
- Create a test event (if none exist)
- Verify event has date, location set
- Check browser console (F12)

---

## ✅ Step 6: Test RSVP Form (10 minutes)

### 6.1 Create Test Event (if needed)
1. Go to **Events** → **Add New Event**
2. Enter:
   - Title: **Test Event**
   - Date: **Any future date**
   - Time: **Any time**
   - Location: **Test Location**
3. Publish ✓

### 6.2 Add RSVP Block to Event
1. Edit event or create new page with event block
2. Should see **RSVP section** below event
3. Form should show:
   - Name field ✓
   - Email field ✓
   - RSVP status options (Attending, Not Attending, Maybe) ✓
   - Submit button ✓

### 6.3 Submit Test RSVP
1. Fill in form:
   - Name: **Test User**
   - Email: **test@example.com**
   - Status: **Attending**
2. Click **Submit**
3. Should see success message ✓

### 6.4 Verify RSVP
1. Check RSVP counts updated
2. Should show:
   - **1 Attending** ✓
   - **0 Not Attending** ✓
   - **0 Maybe** ✓

**If RSVP doesn't work:**
- Check browser console (F12) for JavaScript errors
- Check WordPress debug.log for PHP errors
- Verify form HTML is present on page

---

## ✅ Step 7: Test Email Notifications (15 minutes)

### 7.1 Configure Email Settings
1. Go to **Events** → **Email Settings** (if available)
2. Set:
   - From Email: Your test email
   - From Name: Test Company
   - Enable notifications: ✓

### 7.2 Check RSVP Confirmation Email
1. Check email inbox for confirmation
2. Should arrive at email from RSVP form
3. Email should contain:
   - Event title ✓
   - RSVP status ✓
   - Event details ✓

**If email doesn't arrive:**
1. Check **Spam/Junk** folder
2. Verify email settings are correct
3. Check WordPress debug.log
4. Check hosting email logs

### 7.3 Test Admin Notification (Optional)
1. Publish a new event
2. Check admin email for notification
3. Should receive event published notification ✓

---

## ✅ Step 8: Check for Errors (5 minutes)

### 8.1 Browser Console
1. Press `F12` to open Developer Tools
2. Go to **Console** tab
3. Look for red error messages
4. Note any errors and contact support

### 8.2 WordPress Debug Log
1. Open `wp-content/debug.log`
2. Search for errors with "JW Events"
3. Check for any PHP errors
4. File should be mostly clean ✓

### 8.3 Check Admin Notices
1. Return to WordPress admin
2. Look for any error notices
3. No error messages should appear ✓

---

## 📋 Complete Testing Checklist

```
VERIFICATION (5 min)
[ ] Debug Info page shows block is REGISTERED
[ ] All required files exist

CACHE CLEARING (3 min)
[ ] Browser cache cleared
[ ] WordPress cache cleared
[ ] Page reloaded

PLUGIN (2 min)
[ ] Plugin deactivated
[ ] Plugin reactivated
[ ] No errors appeared

BLOCK EDITOR (10 min)
[ ] Created new page
[ ] Found "Event List" block
[ ] Added block to page
[ ] Settings panel visible
[ ] Slider and dropdown work
[ ] Page publishes successfully

FRONTEND (10 min)
[ ] Page displays without errors
[ ] Events show on page
[ ] Styling is correct
[ ] Mobile view works
[ ] No layout issues

RSVP (10 min)
[ ] RSVP form visible
[ ] Form submits successfully
[ ] Success message appears
[ ] RSVP counts update
[ ] Form clears after submit

EMAIL (15 min)
[ ] Email settings configured
[ ] RSVP confirmation email arrives
[ ] Email contains correct info
[ ] Check spam folder if missing
[ ] Admin notification (optional)

ERRORS (5 min)
[ ] Browser console clean (F12)
[ ] No red error messages
[ ] WordPress debug.log clean
[ ] No admin error notices

TOTAL: 60 MINUTES
```

---

## 🎉 Success Criteria

**Block is working if:**
- ✅ Block appears in block inserter
- ✅ Block can be added to pages
- ✅ Settings panel functions
- ✅ Block displays on frontend
- ✅ Events render correctly
- ✅ No console errors
- ✅ RSVP form works
- ✅ Emails send successfully

---

## 🐛 Troubleshooting

### Block Doesn't Appear in Editor

**Try in order:**
1. ✓ Clear browser cache (Ctrl+Shift+Delete)
2. ✓ Reload page (F5)
3. ✓ Deactivate/Reactivate plugin
4. ✓ Search for just "event" instead of full name
5. ✓ Open browser console (F12) and check for errors
6. ✓ Check WordPress debug.log for errors
7. ✓ Try in incognito/private browser window

### RSVP Form Not Working

**Check:**
1. ✓ Form HTML present on page (view page source)
2. ✓ Browser console (F12) for JavaScript errors
3. ✓ WordPress debug.log for PHP errors
4. ✓ Email is valid format
5. ✓ POST request is being sent (Network tab in F12)

### Emails Not Sending

**Check:**
1. ✓ Spam/Junk folder first
2. ✓ Email settings configured correctly
3. ✓ WordPress cron is running
4. ✓ Hosting SMTP settings correct
5. ✓ WordPress debug.log for email errors

### Still Having Issues?

**Gather Information:**
1. Screenshot of error message
2. Contents of WordPress debug.log
3. Browser console errors (F12)
4. Page URL
5. Steps to reproduce

**Then:**
- Check [BLOCK_DISPLAY_FIX_GUIDE.md](BLOCK_DISPLAY_FIX_GUIDE.md) for detailed help
- Review [EMAIL_NOTIFICATIONS_RSVP_GUIDE.md](EMAIL_NOTIFICATIONS_RSVP_GUIDE.md) for email setup

---

## ✨ Next Steps (After Successful Testing)

1. **Go Live**
   - Create real events
   - Promote to users
   - Monitor feedback

2. **Monitor**
   - Check error logs daily
   - Monitor email delivery
   - Track RSVP responses

3. **Optimize** (if needed)
   - Customize email templates
   - Adjust event display settings
   - Fine-tune RSVP form

4. **Maintain**
   - Keep WordPress updated
   - Update plugin regularly
   - Monitor performance

---

**Total Testing Time:** ~60 minutes  
**Status:** Ready to test! 🚀

Good luck! If you encounter any issues, refer to the troubleshooting section above or check the comprehensive guides in the plugin documentation.
