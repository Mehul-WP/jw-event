# JW Events Manager - Installation Guide

Complete step-by-step guide to install and activate the JW Events Manager plugin in your WordPress environment.

---

## Table of Contents

1. [Pre-Installation Requirements](#pre-installation-requirements)
2. [Installation Methods](#installation-methods)
3. [Activation Steps](#activation-steps)
4. [Initial Setup](#initial-setup)
5. [Verification](#verification)
6. [Troubleshooting](#troubleshooting)

---

## Pre-Installation Requirements

### System Requirements

| Requirement | Minimum | Recommended |
|------------|---------|------------|
| WordPress | 5.0 | 6.4+ |
| PHP | 7.4 | 8.0+ |
| MySQL | 5.6 | 5.7+ |
| Memory | 64MB | 128MB+ |

### Required WordPress Features
- Block Editor (Gutenberg) support
- REST API enabled (default)
- WordPress Cron active
- wp_mail() function available

### Check Your Setup
```bash
# Check WordPress version
wp --version

# Check PHP version
php --version

# Check MySQL version
wp db query "SELECT VERSION();"

# Check memory limit
wp eval 'echo WP_MEMORY_LIMIT;'
```

---

## Installation Methods

### Method 1: Git Clone (Recommended for Developers)

**Fastest for development and updates via Git.**

```bash
# Navigate to plugins directory
cd wp-content/plugins

# Clone the repository
git clone https://github.com/yourusername/jw-events.git

# Navigate to plugin
cd jw-events

# Optional: Install Composer dependencies (if applicable)
composer install
```

**Advantages:**
- Easy to update via `git pull`
- Full version control history
- Easy to contribute back

**Disadvantages:**
- Requires Git installed
- Requires GitHub account access

---

### Method 2: Manual ZIP Download

**Best for WordPress.org and standalone installations.**

1. **Download ZIP**
   - Go to GitHub Releases page
   - Download latest `jw-events-v1.0.0.zip`
   - Save to your computer

2. **Upload to Server**
   - FTP/SFTP to your server
   - Navigate to `wp-content/plugins/`
   - Upload the ZIP file

3. **Extract Plugin**
   - Via FTP: Use FTP client's extract function
   - Via SSH: `unzip jw-events-v1.0.0.zip`

4. **Verify Structure**
   ```
   wp-content/plugins/
   └── jw-events/
       ├── includes/
       ├── blocks/
       ├── assets/
       ├── jw-events.php
       └── ...other files
   ```

**Advantages:**
- No Git needed
- Simple upload/extract
- Good for shared hosting

**Disadvantages:**
- Manual updates required
- Need FTP/SSH access

---

### Method 3: WordPress Admin Upload

**Easiest for non-technical users.**

1. **Download ZIP** (as in Method 2)

2. **Login to WordPress Admin**
   - Navigate to `wp-admin/`
   - Enter credentials

3. **Go to Plugins**
   - Click **Plugins** menu
   - Click **Add New** button

4. **Upload File**
   - Click **Upload Plugin** button
   - Click **Choose File**
   - Select `jw-events-vX.X.X.zip`
   - Click **Install Now**

5. **Wait for Installation**
   - WordPress extracts and verifies
   - See success message

**Advantages:**
- No FTP/SSH needed
- GUI-based process
- Automatic extraction

**Disadvantages:**
- Server upload limits may apply
- No Git updates available
- May timeout on slow connections

---

### Method 4: Composer

**For projects using Composer package management.**

```bash
# In your WordPress root
composer require yourusername/jw-events

# Or add to composer.json
{
  "require": {
    "yourusername/jw-events": "^1.0"
  }
}

# Then install
composer install
```

**Requires:** Plugin published to Packagist

---

## Activation Steps

### Via WordPress Admin

1. **Login to Dashboard**
   - Navigate to `your-site.com/wp-admin/`
   - Enter username and password

2. **Navigate to Plugins**
   - Click **Plugins** in left menu
   - Look for **JW Events Manager**

3. **Find the Plugin**
   - Search for "JW Events" if not visible
   - You should see plugin card with:
     - Name: "JW Events Manager"
     - Author: "Mehul L."
     - Version: "1.0.0"

4. **Activate**
   - Click **Activate** button
   - Wait for page to reload

5. **Verify Success**
   - No error messages appear ✓
   - Plugin shows as "Active"
   - New **Events** menu appears in sidebar

### Via WP-CLI

```bash
# Activate plugin
wp plugin activate jw-events

# Verify activation
wp plugin list --status=active | grep jw-events
```

### Via Code

Add to `wp-config.php` (not recommended):
```php
// Only for debugging - use admin interface instead
define('WP_ACTIVATE_PLUGINS', array('jw-events/jw-events.php'));
```

---

## Initial Setup

### Step 1: Create Event Types (Taxonomy)

Event Types help organize your events:

1. **Go to Events Menu**
   - Click **Events** in left sidebar
   - Click **Event Types**

2. **Add Categories**
   - Click **Add New Event Type**
   - Enter name: "Conference"
   - Click **Add New Event Type**
   - Repeat for: "Workshop", "Meetup", "Webinar"

3. **Verify Creation**
   - All types appear in list

### Step 2: Create Sample Event

Test the plugin with a sample event:

1. **Create Event**
   - Click **Events** → **Add New Event**
   - Enter:
     - **Title**: "Welcome to JW Events"
     - **Description**: "This is a sample event to test the plugin"
     - **Event Date**: Today or future date
     - **Event Time**: "10:00 AM"
     - **Event Location**: "Your Location"
     - **Event Type**: "Conference"

2. **Publish**
   - Click **Publish** button
   - Wait for confirmation

3. **View Event**
   - Click **View Event** to see frontend

### Step 3: Configure Email Settings

Enable email notifications:

1. **Go to Email Settings**
   - Click **Events** → **Email Settings**

2. **Configure Sender**
   - **From Email**: Your email address
   - **From Name**: Your organization name

3. **Enable Notifications**
   - Check **Enable Email Notifications**
   - Check **Send Admin Notifications**
   - Check **Send Event Reminders**

4. **Save Settings**
   - Click **Save Settings**

### Step 4: Add Event to Page

Display events using the block:

1. **Create New Page**
   - Click **Pages** → **Add New**
   - Enter title: "Upcoming Events"

2. **Add Block**
   - Click **+** to add block
   - Search for "Event List"
   - Click **"Event List (JW Events)"**

3. **Configure Block**
   - **Number of Events**: 6
   - **Filter by Type**: (leave empty for all)

4. **Publish Page**
   - Click **Publish**
   - Click **View Page**

5. **Verify Display**
   - Your sample event should appear ✓

---

## Verification

### Check Plugin Installation

**Via WordPress Admin:**
1. Go to **Plugins** page
2. Search for "JW Events"
3. Verify status is "Active"

**Via WP-CLI:**
```bash
wp plugin list | grep jw-events
# Should show: jw-events active 1.0.0
```

**Via File System:**
```bash
ls -la wp-content/plugins/jw-events/
# Should show: jw-events.php, includes/, blocks/, etc.
```

### Check Database Tables

The plugin creates a custom RSVP table:

**Via WP-CLI:**
```bash
wp db tables | grep jw_events_rsvp
# Should show: wp_jw_events_rsvp
```

**Via MySQL:**
```sql
SHOW TABLES LIKE '%jw_events%';
-- Should show: wp_jw_events_rsvp
```

### Check Admin Interface

Verify all admin features work:

- ✓ Events menu appears in sidebar
- ✓ Can create new event
- ✓ Event Types taxonomy works
- ✓ Email Settings accessible
- ✓ Debug Info page appears

### Check Frontend

Verify frontend features:

- ✓ Event List block can be added
- ✓ Events display on page
- ✓ RSVP form appears on single event
- ✓ Styling is correct

---

## Post-Installation Configuration

### Email Configuration (Important)

For emails to send properly:

**Option 1: Using SMTP Plugin**
```
Recommended: WP Mail SMTP or Easy WP SMTP
Install and configure with your email provider
Test with the plugin's built-in test button
```

**Option 2: Server Mail Function**
```php
// In wp-config.php, ensure:
define('WP_MAIL_FROM', 'noreply@your-domain.com');
define('WP_MAIL_FROM_NAME', 'Your Site Name');
```

### WordPress Cron Setup

For scheduled email reminders to work:

**Verify Cron is Active:**
```bash
wp cron test
# Should show: "This cron trigger works"
```

**If Disabled, Enable via Crontab:**
```bash
# Add to server crontab (every 5 minutes)
*/5 * * * * cd /path/to/wp && wp cron event run --due-now > /dev/null 2>&1
```

### Debug Mode (Optional)

Enable for troubleshooting:

**In wp-config.php:**
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

**Then check logs:**
```bash
tail -f wp-content/debug.log | grep "JW Events"
```

---

## Troubleshooting

### Plugin Not Activating

**Symptom:** "Plugin failed to activate" error

**Solutions:**
1. Check PHP version: `php --version` (needs 7.4+)
2. Check file permissions: `chmod -R 755 wp-content/plugins/jw-events/`
3. Check debug.log: `tail wp-content/debug.log`
4. Try reactivating
5. Clear cache if using caching plugin

### No Events Menu in Admin

**Symptom:** Events doesn't appear in sidebar

**Solutions:**
1. Clear WordPress cache
2. Hard refresh browser (Ctrl+F5)
3. Logout and login again
4. Check plugin is Active in Plugins page
5. Verify file: `includes/class-cpt.php` exists

### Block Not Appearing

**Symptom:** "Event List" block not in block inserter

**Solutions:**
1. Go to Events → Debug Info
2. Check if block is REGISTERED ✓
3. Clear browser cache (Ctrl+Shift+Delete)
4. Deactivate/Reactivate plugin
5. Check F12 console for JavaScript errors

### Emails Not Sending

**Symptom:** RSVP confirmation emails not arriving

**Solutions:**
1. Check spam/junk folder first
2. Go to Events → Email Settings
3. Verify sender email is set
4. Check WordPress debug.log for errors
5. Test mail function: `wp eval 'wp_mail("test@example.com", "Test", "Test email");'`
6. Enable SMTP plugin if needed

### Database Error on Activation

**Symptom:** "Error creating database table"

**Solutions:**
1. Verify MySQL version (5.6+)
2. Check database user has CREATE TABLE permission
3. Try deactivate/reactivate
4. Check debug.log for detailed error
5. Manually run: `wp jw-events db-create`

### White Screen of Death

**Symptom:** Blank white page after activation

**Solutions:**
1. Increase PHP memory: `memory_limit = 256M` in php.ini
2. Enable debug: `define('WP_DEBUG', true);`
3. Check debug.log for fatal errors
4. Deactivate via CLI: `wp plugin deactivate jw-events`
5. Review error logs

---

## Getting Help

### Documentation
- Check included guide files in plugin folder
- See [COMPLETE_TESTING_GUIDE.md](../COMPLETE_TESTING_GUIDE.md)
- See [BLOCK_DISPLAY_FIX_GUIDE.md](../BLOCK_DISPLAY_FIX_GUIDE.md)

### GitHub
- Report bugs: [GitHub Issues](https://github.com/yourusername/jw-events/issues)
- Ask questions: [GitHub Discussions](https://github.com/yourusername/jw-events/discussions)

### Debug Info
Gather information to help troubleshoot:
1. Go to Events → Debug Info
2. Copy all information shown
3. Include in bug report

---

## Next Steps

1. **Create Events**: Start adding your events
2. **Setup Pages**: Add Event List blocks to pages
3. **Configure Email**: Set up SMTP for notifications
4. **Test RSVP**: Submit test RSVP form
5. **Monitor**: Check debug.log for errors

---

**Installation complete!** 🎉

See [../README.md](../README.md) for feature overview or [../COMPLETE_TESTING_GUIDE.md](../COMPLETE_TESTING_GUIDE.md) for testing instructions.
