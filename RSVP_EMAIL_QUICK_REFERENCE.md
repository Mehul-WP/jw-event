# RSVP & Email Notifications - Quick Reference

## Quick Setup

### 1. Activation (Automatic)
- ✅ Database table created
- ✅ Email notifications enabled by default
- ✅ Daily reminders scheduled

### 2. Enable Features
```php
// Check if enabled
$enabled = get_option('jw_events_email_enabled'); // true/false

// Disable all emails
update_option('jw_events_email_enabled', false);
```

### 3. Configure Sender
```php
// Set custom sender
update_option('jw_events_email_from_name', 'Your Site');
update_option('jw_events_email_from_email', 'events@yoursite.com');
```

---

## Frontend Display

### Add RSVP Form to Single Event

```php
<?php if (is_singular('event')) { ?>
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
        </div>

        <!-- RSVP Form -->
        <form class="jw-rsvp-form" data-event-id="<?php echo get_the_ID(); ?>">
            <div class="jw-rsvp-form-group">
                <label><?php _e('Your Name *', 'jw-events'); ?></label>
                <input type="text" name="name" required>
            </div>

            <div class="jw-rsvp-form-group">
                <label><?php _e('Your Email *', 'jw-events'); ?></label>
                <input type="email" name="email" required>
            </div>

            <div class="jw-rsvp-form-group">
                <label><?php _e('Status *', 'jw-events'); ?></label>
                <select name="status" class="jw-rsvp-status" required>
                    <option value="">-- Select --</option>
                    <option value="attending"><?php _e('Attending', 'jw-events'); ?></option>
                    <option value="not_attending"><?php _e('Not Attending', 'jw-events'); ?></option>
                    <option value="maybe"><?php _e('Maybe', 'jw-events'); ?></option>
                </select>
            </div>

            <div class="jw-rsvp-form-group jw-rsvp-attendees-field" style="display:none;">
                <label><?php _e('Number of Attendees', 'jw-events'); ?></label>
                <input type="number" name="attendees" value="1" min="1" max="10">
            </div>

            <button type="submit"><?php _e('Submit RSVP', 'jw-events'); ?></button>
        </form>
    </div>
<?php } ?>
```

---

## REST API Endpoints

### Get RSVPs
```bash
GET /wp-json/jw-events/v1/events/123/rsvps
GET /wp-json/jw-events/v1/events/123/rsvps?status=attending
```

### Submit RSVP
```bash
POST /wp-json/jw-events/v1/events/123/rsvp

{
    "status": "attending",
    "name": "John Doe",
    "email": "john@example.com",
    "attendees": 1
}
```

### Get Summary
```bash
GET /wp-json/jw-events/v1/events/123/rsvp-summary

Response:
{
    "attending": 45,
    "not_attending": 12,
    "maybe": 8,
    "total_attendees": 52
}
```

---

## Code Examples

### Get RSVP Status
```php
$status = JW_Events_RSVP::get_user_rsvp_status(123, 'user@example.com');
// Returns: 'attending', 'not_attending', 'maybe', or false
```

### Count RSVPs
```php
$attending = JW_Events_RSVP::get_rsvp_count(123, 'attending');
// Returns: int
```

### Export RSVPs
```php
$rsvps = JW_Events_RSVP::export_rsvps(123);
// Returns: array of RSVP records
```

### Delete RSVP
```php
JW_Events_RSVP::delete_rsvp($rsvp_id);
```

---

## Email Settings

### Get Settings
```php
$settings = JW_Events_Email_Notifications::get_email_settings();

// Returns:
[
    'enabled' => true,
    'from_email' => 'admin@example.com',
    'from_name' => 'Site Name',
    'notify_admin' => true,
    'notify_users' => true,
    'send_reminders' => true,
    'reminder_days' => 1,
]
```

### Update Settings
```php
JW_Events_Email_Notifications::update_email_settings([
    'enabled' => true,
    'from_name' => 'My Events',
    'from_email' => 'events@example.com',
    'notify_admin' => true,
    'notify_users' => true,
    'send_reminders' => true,
    'reminder_days' => 1,
]);
```

---

## Email Types

### 1. RSVP Confirmation
- **Trigger:** User submits RSVP
- **To:** User email
- **Contains:** Event details, RSVP status
- **Customizable:** Yes (filter: `jw_events_rsvp_confirmation_template`)

### 2. Admin RSVP Notification
- **Trigger:** New RSVP submitted
- **To:** Admin email
- **Contains:** User details, RSVP status, link to manage
- **Setting:** `jw_events_email_notify_admin`

### 3. Event Published
- **Trigger:** Event published
- **To:** Subscribers
- **Contains:** Event details, link to view
- **Setting:** `jw_events_email_notify_users`

### 4. Event Updated
- **Trigger:** Event details changed
- **To:** RSVPed attendees
- **Contains:** Updated details, warning icon
- **Setting:** `jw_events_email_notify_users`

### 5. Event Reminder
- **Trigger:** Scheduled (daily)
- **To:** Attendees
- **Contains:** Event happening tomorrow notice
- **Setting:** `jw_events_email_send_reminders`

---

## Customization

### Override Email Template
```php
add_filter('jw_events_rsvp_confirmation_template', function($template, $data) {
    return '<html><body>Custom email</body></html>';
}, 10, 2);
```

### Hook on RSVP Submit
```php
add_action('jw_events_rsvp_submitted', function($data) {
    // $data contains: event_id, rsvp_id, name, email, status, attendees, is_new
    error_log('RSVP: ' . $data['email']);
});
```

### Disable Email Notifications
```php
// Disable all
update_option('jw_events_email_enabled', false);

// Disable admin notifications only
update_option('jw_events_email_notify_admin', false);

// Disable user notifications
update_option('jw_events_email_notify_users', false);

// Disable reminders
update_option('jw_events_email_send_reminders', false);
```

---

## Database

### RSVP Table Structure
```sql
wp_jw_events_rsvp
├── id (Primary Key)
├── event_id
├── user_id (nullable)
├── name
├── email (unique per event)
├── status (attending|not_attending|maybe)
├── attendees
├── ip_address
├── created_at
└── updated_at
```

### Query Examples
```php
// Get all RSVPs for event
global $wpdb;
$rsvps = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}jw_events_rsvp WHERE event_id = %d",
    $event_id
));

// Get count by status
$counts = $wpdb->get_results($wpdb->prepare(
    "SELECT status, COUNT(*) as count FROM {$wpdb->prefix}jw_events_rsvp 
     WHERE event_id = %d GROUP BY status",
    $event_id
));

// Check if user already RSVP'd
$existing = $wpdb->get_row($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}jw_events_rsvp WHERE event_id = %d AND email = %s",
    $event_id,
    $email
));
```

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| Emails not sending | Check `jw_events_email_enabled` is true; use WP Mail SMTP plugin |
| RSVP form not appearing | Ensure jQuery loaded; check `jwEventsRSVP` object in console |
| Reminders not working | Check WordPress cron: `wp_scheduled_events()` |
| Database errors | Run `JW_Events_DB::create_tables()` to recreate table |
| High email volume | Consider WP Job Queue plugin for async sending |

---

## Files

- **Core Class:** `includes/class-rsvp.php`
- **Email Class:** `includes/class-email-notifications.php`
- **Database:** `includes/class-db.php`
- **JavaScript:** `assets/js/rsvp.js`
- **Styles:** `assets/css/rsvp.css`
- **Documentation:** `EMAIL_NOTIFICATIONS_RSVP_GUIDE.md`

---

## Configuration Constants

```php
// Database table name
$table = $wpdb->prefix . 'jw_events_rsvp';

// RSVP statuses
JW_Events_RSVP::RSVP_ATTENDING       // 'attending'
JW_Events_RSVP::RSVP_NOT_ATTENDING   // 'not_attending'
JW_Events_RSVP::RSVP_MAYBE           // 'maybe'

// Email settings keys
JW_Events_Email_Notifications::SETTING_ENABLED
JW_Events_Email_Notifications::SETTING_FROM_EMAIL
JW_Events_Email_Notifications::SETTING_FROM_NAME
JW_Events_Email_Notifications::SETTING_NOTIFY_ADMIN
JW_Events_Email_Notifications::SETTING_NOTIFY_USERS
JW_Events_Email_Notifications::SETTING_SEND_REMINDERS
JW_Events_Email_Notifications::SETTING_REMINDER_DAYS
```

---

## Testing

```php
// Test RSVP submission
$request = new WP_REST_Request('POST', '/jw-events/v1/events/123/rsvp');
$request->set_param('name', 'Test User');
$request->set_param('email', 'test@example.com');
$request->set_param('status', 'attending');
$response = rest_do_request($request);

// Test email sending
wp_mail('test@example.com', 'Test', 'Test message');

// Check if emails working
error_log(print_r(get_option('jw_events_email_enabled'), true));
```

---

**Last Updated:** February 10, 2026  
**Plugin Version:** 1.0.0
