# Email Notifications & RSVP Guide

## Overview

The JW Events Manager plugin includes comprehensive email notification and RSVP management features. This guide covers both user-facing functionality and developer integration.

---

## Features

### Email Notifications
- ✅ Event published/updated notifications
- ✅ RSVP confirmation emails
- ✅ Admin notifications for new RSVPs
- ✅ Event reminder emails (customizable days before)
- ✅ Update notifications for RSVPed attendees
- ✅ Customizable email templates
- ✅ HTML email formatting with branding

### RSVP Management
- ✅ Guest attendance tracking
- ✅ REST API endpoints for programmatic access
- ✅ AJAX form submission
- ✅ Multiple attendance statuses (Attending, Not Attending, Maybe)
- ✅ Group attendance (multiple attendees)
- ✅ RSVP summary statistics
- ✅ CSV export capability
- ✅ User-friendly frontend forms

---

## Installation & Setup

### 1. Activation

The plugin automatically:
- Creates `wp_jw_events_rsvp` database table
- Sets up email notification defaults
- Schedules daily reminder checks

### 2. Email Configuration

#### Admin Settings

Go to **Settings → JW Events** (if you've added admin page) or access via:

```php
// Check email settings
$settings = JW_Events_Email_Notifications::get_email_settings();

// Update settings
JW_Events_Email_Notifications::update_email_settings([
    'enabled' => true,
    'from_name' => 'Your Site Name',
    'from_email' => 'noreply@example.com',
    'notify_admin' => true,
    'notify_users' => true,
    'send_reminders' => true,
    'reminder_days' => 1,
]);
```

#### Settings Available

| Setting | Type | Default | Description |
|---------|------|---------|-------------|
| `enabled` | bool | `true` | Master switch for all email notifications |
| `from_name` | string | Blog name | Sender name in emails |
| `from_email` | string | Admin email | Sender email address |
| `notify_admin` | bool | `true` | Send admin notifications |
| `notify_users` | bool | `true` | Send user notifications |
| `send_reminders` | bool | `true` | Enable event reminders |
| `reminder_days` | int | `1` | Days before event to send reminder |

---

## RSVP Frontend

### Display RSVP Form

#### Shortcode

```php
[jw_events_rsvp event_id="123"]
```

Parameters:
- `event_id` (required) - The event post ID
- `show_summary` (bool, default: true) - Show RSVP counts
- `title` (string) - Form title

#### Manual Template Code

```php
<?php
if (is_singular('event')) {
    $event_id = get_the_ID();
    ?>
    <div class="jw-rsvp-section">
        <h3><?php _e('Confirm Your Attendance', 'jw-events'); ?></h3>
        
        <!-- RSVP Summary -->
        <div class="jw-rsvp-summary">
            <div class="jw-rsvp-summary-item attending">
                <div class="jw-rsvp-summary-count jw-rsvp-count-attending">0</div>
                <div class="jw-rsvp-summary-label"><?php _e('Attending', 'jw-events'); ?></div>
            </div>
            <div class="jw-rsvp-summary-item not-attending">
                <div class="jw-rsvp-summary-count jw-rsvp-count-not-attending">0</div>
                <div class="jw-rsvp-summary-label"><?php _e('Not Attending', 'jw-events'); ?></div>
            </div>
            <div class="jw-rsvp-summary-item maybe">
                <div class="jw-rsvp-summary-count jw-rsvp-count-maybe">0</div>
                <div class="jw-rsvp-summary-label"><?php _e('Maybe', 'jw-events'); ?></div>
            </div>
        </div>

        <!-- RSVP Form -->
        <form class="jw-rsvp-form" data-event-id="<?php echo $event_id; ?>">
            <div class="jw-rsvp-form-group">
                <label for="rsvp-name">
                    <?php _e('Your Name', 'jw-events'); ?>
                    <span class="required">*</span>
                </label>
                <input type="text" id="rsvp-name" name="name" required>
            </div>

            <div class="jw-rsvp-form-group">
                <label for="rsvp-email">
                    <?php _e('Your Email', 'jw-events'); ?>
                    <span class="required">*</span>
                </label>
                <input type="email" id="rsvp-email" name="email" required>
            </div>

            <div class="jw-rsvp-form-group">
                <label for="rsvp-status">
                    <?php _e('Will you attend?', 'jw-events'); ?>
                    <span class="required">*</span>
                </label>
                <select id="rsvp-status" name="status" class="jw-rsvp-status" required>
                    <option value="">-- <?php _e('Select', 'jw-events'); ?> --</option>
                    <option value="attending"><?php _e('Yes, I\'m attending', 'jw-events'); ?></option>
                    <option value="not_attending"><?php _e('No, I\'m not attending', 'jw-events'); ?></option>
                    <option value="maybe"><?php _e('Maybe', 'jw-events'); ?></option>
                </select>
            </div>

            <div class="jw-rsvp-form-group jw-rsvp-attendees-field hidden">
                <label for="rsvp-attendees">
                    <?php _e('Number of Attendees', 'jw-events'); ?>
                </label>
                <input type="number" id="rsvp-attendees" name="attendees" value="1" min="1" max="10">
                <p class="jw-rsvp-attendees-info"><?php _e('How many people will you bring?', 'jw-events'); ?></p>
            </div>

            <button type="submit"><?php _e('Submit RSVP', 'jw-events'); ?></button>
            <div class="jw-rsvp-current-status"></div>
        </form>
    </div>
    <?php
}
?>
```

### Frontend Styling

The plugin includes default CSS at `assets/css/rsvp.css`. Customize by:

```css
/* Your custom RSVP styles */
.jw-rsvp-section {
    background: #f0f0f0;
}

.jw-rsvp-form button[type="submit"] {
    background: #your-color;
}
```

---

## REST API

### Get Event RSVPs

```http
GET /wp-json/jw-events/v1/events/123/rsvps
GET /wp-json/jw-events/v1/events/123/rsvps?status=attending
```

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "event_id": 123,
            "user_id": 0,
            "name": "John Doe",
            "email": "john@example.com",
            "status": "attending",
            "attendees": 2,
            "created_at": "2026-02-10 10:30:00",
            "updated_at": "2026-02-10 10:30:00"
        }
    ],
    "total": 1
}
```

### Submit RSVP

```http
POST /wp-json/jw-events/v1/events/123/rsvp
Content-Type: application/json

{
    "status": "attending",
    "name": "John Doe",
    "email": "john@example.com",
    "attendees": 2
}
```

**Response:**

```json
{
    "success": true,
    "message": "RSVP received! Thank you for confirming your attendance.",
    "data": {
        "id": 1,
        "status": "attending"
    }
}
```

### Get RSVP Summary

```http
GET /wp-json/jw-events/v1/events/123/rsvp-summary
```

**Response:**

```json
{
    "success": true,
    "data": {
        "event_id": 123,
        "attending": 45,
        "not_attending": 12,
        "maybe": 8,
        "total_attendees": 52
    }
}
```

---

## Email Templates

### Customizing Email Templates

Add to your theme's `functions.php`:

```php
// Custom RSVP confirmation template
add_filter('jw_events_rsvp_confirmation_template', function($template, $data) {
    ob_start();
    ?>
    <html>
    <body>
        <h2>Thanks for RSVPing, <?php echo $data['name']; ?>!</h2>
        <p>You're marked as: <strong><?php echo $data['status']; ?></strong></p>
        <p>Event: <strong><?php echo $data['event_title']; ?></strong></p>
        <p><?php echo $data['event_date']; ?> @ <?php echo $data['event_time']; ?></p>
        <p><a href="<?php echo $data['event_url']; ?>">View Event Details</a></p>
    </body>
    </html>
    <?php
    return ob_get_clean();
}, 10, 2);
```

### Available Filters

```php
// RSVP confirmation email
apply_filters('jw_events_rsvp_confirmation_template', $template, $data)

// Event notification
apply_filters('jw_events_notification_template', $template, $data)

// Event update notification
apply_filters('jw_events_update_template', $template, $data)

// Event reminder
apply_filters('jw_events_reminder_template', $template, $data)

// Admin event notification
apply_filters('jw_events_admin_event_template', $template, $data)

// Admin RSVP notification
apply_filters('jw_events_admin_rsvp_template', $template, $data)
```

---

## Hooks & Actions

### RSVP Hooks

```php
// When RSVP is submitted
do_action('jw_events_rsvp_submitted', [
    'event_id' => 123,
    'rsvp_id' => 1,
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'status' => 'attending',
    'attendees' => 2,
    'is_new' => true,
]);

// Example usage:
add_action('jw_events_rsvp_submitted', function($data) {
    // Custom logic when RSVP is submitted
    error_log('New RSVP: ' . $data['email'] . ' for event ' . $data['event_id']);
});
```

### Email Notification Hooks

```php
// When event is published
do_action('publish_event', $post_id, $post)

// When event is updated
do_action('post_updated', $post_id, $post_after, $post_before)

// Daily reminder check
do_action('jw_events_send_reminders')
```

---

## Developer Functions

### Get RSVP Status

```php
$status = JW_Events_RSVP::get_user_rsvp_status($event_id, $email);
// Returns: 'attending', 'not_attending', 'maybe', or false
```

### Get RSVP Count

```php
// All statuses
$total = JW_Events_RSVP::get_rsvp_count($event_id);

// Specific status
$attending = JW_Events_RSVP::get_rsvp_count($event_id, 'attending');
```

### Export RSVPs

```php
$rsvps = JW_Events_RSVP::export_rsvps($event_id);
// Returns: array of RSVP records as associative arrays
```

### Delete RSVP

```php
$deleted = JW_Events_RSVP::delete_rsvp($rsvp_id);
// Returns: bool
```

### Send Email

```php
$sent = wp_mail(
    'user@example.com',
    'Event Reminder',
    'This is your event reminder',
    ['Content-Type: text/html; charset=UTF-8']
);
```

---

## Email Notification Workflow

### Event Published

1. User publishes event in WordPress admin
2. `publish_event` hook fires
3. System checks email settings
4. Admin notification sent (if enabled)
5. Subscriber notifications queued (if enabled)

### RSVP Submitted

1. User submits RSVP form
2. `jw_events_rsvp_submitted` action fires
3. Confirmation email sent to user
4. Admin notification sent (if enabled)
5. RSVP count updated

### Event Updated

1. User updates event details
2. System detects important changes
3. RSVPed attendees notified (if enabled)
4. Admin notified (if enabled)

### Event Reminder

1. Daily cron runs `jw_events_send_reminders`
2. System finds events happening in N days
3. Reminder emails sent to attendees
4. Meta flag set to prevent duplicates

---

## Testing Email Notifications

### Manual Test

```php
// Add to functions.php temporarily
add_action('wp_footer', function() {
    if (is_user_logged_in() && current_user_can('edit_posts') && isset($_GET['test_email'])) {
        $email = new JW_Events_Email_Notifications();
        $email->send_rsvp_confirmation(123, 'test@example.com', 'Test User', 'attending');
        wp_die('Email sent');
    }
});

// Visit: ?test_email=1
```

### Check Email Logs

Install and use **Email Log** plugin to track:
- Sent emails
- Recipients
- Subject lines
- Send times

### SMTP Configuration

For reliable delivery, use **WP Mail SMTP**:

1. Install **WP Mail SMTP by WPForms** plugin
2. Configure with your email provider (Gmail, SendGrid, etc.)
3. Test connection
4. Verify emails are delivering

---

## Database Schema

### RSVP Table

```sql
CREATE TABLE wp_jw_events_rsvp (
    id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    event_id BIGINT(20) UNSIGNED NOT NULL,
    user_id BIGINT(20) UNSIGNED DEFAULT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'attending',
    attendees INT(11) DEFAULT 1,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY event_id (event_id),
    KEY user_id (user_id),
    KEY email (email),
    KEY status (status),
    UNIQUE KEY event_email (event_id, email)
);
```

---

## Troubleshooting

### Emails Not Sending

1. **Check if enabled:**
   ```php
   echo get_option('jw_events_email_enabled'); // Should be 1
   ```

2. **Check WordPress mail function:**
   ```php
   // Test WordPress can send email
   wp_mail('admin@example.com', 'Test', 'Test message');
   ```

3. **Check SMTP:**
   - Install **WP Mail SMTP**
   - Configure with your email provider
   - Run connection test

4. **Check logs:**
   - Enable `WP_DEBUG_LOG` in wp-config.php
   - Check `/wp-content/debug.log`

### RSVP Form Not Appearing

1. Ensure jQuery is enqueued
2. Check browser console for JavaScript errors
3. Verify `ajaxUrl` is correct
4. Check nonce is being generated

### Database Errors

1. Verify table was created on activation
2. Check permissions on database
3. Manually create table if needed:
   ```php
   JW_Events_DB::create_tables();
   ```

---

## Performance Considerations

### Email Sending

- Emails sent synchronously (blocking)
- Consider using queuing plugin for high volume
- Recommended plugins:
  - **WP Job Queue**
  - **Async Tasks**

### Database Queries

- RSVP table has indexes on common queries
- Queries automatically use prepared statements
- No N+1 query problems

### Caching

- RSVP summary is not cached (real-time accuracy)
- Can be cached via plugin filters if needed:

```php
add_filter('jw_events_rsvp_summary', function($summary, $event_id) {
    // Cache for 1 hour
    return wp_cache_get("rsvp_summary_$event_id") ?: $summary;
}, 10, 2);
```

---

## Security

### Input Validation

- ✅ Email format validation
- ✅ Event ID verification
- ✅ Nonce verification for AJAX
- ✅ User capability checking

### Data Protection

- ✅ All database queries use prepared statements
- ✅ Output is properly escaped
- ✅ CSRF tokens on forms
- ✅ Rate limiting via nonce checks

### Privacy

- RSVP data is stored in database
- Consider GDPR compliance
- Provide export/delete options for users

---

## Examples

### Complete RSVP Form Example

```php
<?php
do_action('jw_events_before_rsvp_form', get_the_ID());
?>

<div class="jw-rsvp-section">
    <h3><?php _e('Confirm Attendance', 'jw-events'); ?></h3>
    
    <form class="jw-rsvp-form" data-event-id="<?php echo get_the_ID(); ?>">
        <div class="jw-rsvp-form-group">
            <label for="name"><?php _e('Name *', 'jw-events'); ?></label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="jw-rsvp-form-group">
            <label for="email"><?php _e('Email *', 'jw-events'); ?></label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="jw-rsvp-form-group">
            <label for="status"><?php _e('Status *', 'jw-events'); ?></label>
            <select id="status" name="status" class="jw-rsvp-status" required>
                <option><?php _e('Select...', 'jw-events'); ?></option>
                <option value="attending"><?php _e('Attending', 'jw-events'); ?></option>
                <option value="not_attending"><?php _e('Not Attending', 'jw-events'); ?></option>
                <option value="maybe"><?php _e('Maybe', 'jw-events'); ?></option>
            </select>
        </div>
        
        <button type="submit"><?php _e('Submit', 'jw-events'); ?></button>
    </form>
</div>

<?php
do_action('jw_events_after_rsvp_form', get_the_ID());
?>
```

### Programmatic RSVP Submission

```php
// Submit RSVP via code
$request = new WP_REST_Request('POST', '/jw-events/v1/events/123/rsvp');
$request->set_param('name', 'John Doe');
$request->set_param('email', 'john@example.com');
$request->set_param('status', 'attending');
$request->set_param('attendees', 1);

$response = rest_do_request($request);

if (!is_wp_error($response)) {
    $data = $response->get_data();
    echo $data['message'];
}
```

---

**Last Updated:** February 10, 2026  
**Plugin Version:** 1.0.0  
**Status:** ✅ Production Ready
