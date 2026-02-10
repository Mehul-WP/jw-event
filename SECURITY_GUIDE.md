# Security Best Practices & Implementation Guide

## Overview

The JW Events Manager plugin implements comprehensive security measures to protect against common WordPress vulnerabilities. This document outlines the security measures implemented and best practices for maintaining security.

## Security Measures Implemented

### 1. Data Sanitization

All user inputs are properly sanitized before processing.

#### Sanitization Functions Used

| Function | Use Case | Example |
|----------|----------|---------|
| `sanitize_text_field()` | Text inputs, search terms | Event name, location |
| `wp_kses_post()` | Rich text/HTML content | Event description |
| `sanitize_key()` | Lowercase option names | Meta field keys |
| `absint()` | Integer values | Page numbers, IDs |
| `wp_parse_args()` | Array merging | Shortcode attributes |

#### Code Examples

```php
// Text input
$event_name = sanitize_text_field($_POST['event_name']);

// HTML content
$description = wp_kses_post($_POST['description']);

// Integer
$post_id = absint($_POST['post_id']);

// URL
$url = esc_url($_POST['url']);

// Dropdown/select
$type = sanitize_key($_POST['event_type']);
```

### 2. Data Validation

Validation ensures data is in the expected format and within acceptable ranges.

#### Validation Examples

```php
// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    return new WP_Error('invalid_date', __('Invalid date format', 'jw-events'));
}

// Validate email
if (!is_email($email)) {
    return new WP_Error('invalid_email', __('Invalid email address', 'jw-events'));
}

// Validate integer range
$limit = absint($request->get_param('per_page'));
if ($limit > 100) {
    $limit = 100; // Cap maximum
}

// Validate choice against whitelist
$allowed_types = ['conference', 'workshop', 'webinar'];
if (!in_array($type, $allowed_types, true)) {
    return new WP_Error('invalid_type', __('Invalid event type', 'jw-events'));
}
```

### 3. Output Escaping

All user-generated content displayed to the browser is properly escaped to prevent XSS attacks.

#### Escaping Functions

| Function | Context | Example |
|----------|---------|---------|
| `esc_html()` | Text content | Event title display |
| `esc_attr()` | HTML attributes | data- attributes |
| `esc_url()` | URLs/links | Permalinks, external URLs |
| `wp_kses_post()` | HTML post content | Event descriptions |
| `esc_js()` | JavaScript strings | JS variables |

#### Code Examples

```php
// HTML text output
echo esc_html($event->post_title);

// HTML attribute output
echo '<div class="' . esc_attr($class_name) . '">';

// URL output
echo '<a href="' . esc_url($link) . '">Link</a>';

// Rich text with allowed HTML
echo wp_kses_post($event->post_content);

// In localized JavaScript
wp_localize_script('script', 'data', [
    'title' => esc_js($event->post_title),
]);
```

### 4. CSRF Protection with Nonces

All state-changing actions (POST requests, AJAX) use WordPress nonce verification to prevent CSRF attacks.

#### Implementation

**Creating Nonces:**
```php
// In form
wp_nonce_field('jw_event_nonce', 'jw_event_nonce');

// In AJAX
wp_localize_script('handle', 'object', [
    'nonce' => wp_create_nonce('jw_events_filter'),
]);
```

**Verifying Nonces:**
```php
// In POST handler
if (!isset($_POST['jw_event_nonce']) || 
    !wp_verify_nonce($_POST['jw_event_nonce'], 'jw_event_nonce')) {
    wp_die('Security check failed');
}

// In AJAX
check_ajax_referer('jw_events_filter', 'nonce');
```

### 5. Capability Checking

User actions are restricted based on WordPress capabilities.

#### Current Capability Checks

| Action | Capability | Function |
|--------|------------|----------|
| Create event | `publish_posts` | `current_user_can()` |
| Edit event | `edit_posts` | `current_user_can()` |
| Update post meta | `edit_post` | `current_user_can()` |
| View REST data | None (public) | — |
| Create via REST | `publish_posts` | — |

#### Code Examples

```php
// Check if user can create posts
if (!current_user_can('publish_posts')) {
    return new WP_Error('forbidden', __('Permission denied', 'jw-events'));
}

// Check if user can edit specific post
if (!current_user_can('edit_post', $post_id)) {
    wp_die(__('You do not have permission', 'jw-events'));
}

// Custom capability check
if (!current_user_can('manage_events')) {
    return false;
}
```

### 6. SQL Injection Protection

The plugin uses WordPress APIs that use prepared statements, avoiding direct SQL injection.

#### Safe Practices

```php
// ✅ SAFE - Uses WP_Query with escaping
$query = new WP_Query([
    's' => sanitize_text_field($search),
    'meta_key' => '_event_date',
    'meta_value' => $date,
]);

// ✅ SAFE - Uses $wpdb->prepare()
$results = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM {$wpdb->posts} WHERE post_title = %s",
        $title
    )
);

// ❌ UNSAFE - Direct query (NEVER DO THIS)
$results = $wpdb->get_results(
    "SELECT * FROM $wpdb->posts WHERE post_title = '$title'"
);
```

### 7. File Inclusion Protection

The plugin prevents insecure file inclusion and follows WordPress structure.

```php
// ✅ SAFE - Defined constant check
defined('ABSPATH') || exit;

// ✅ SAFE - Use require_once with defined constants
require_once JW_EVENTS_PATH . 'includes/helpers.php';

// ❌ UNSAFE - Using user input in includes
require_once $_GET['page'];
```

### 8. Security Headers

Important security headers are implemented where applicable.

```php
// REST API responses include proper headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
```

## Security Audit Checklist

### Input Handling ✅
- [x] All user inputs sanitized
- [x] Whitelist validation where applicable
- [x] Integer/numeric casting where needed
- [x] Email validation for email fields
- [x] Date validation for date fields
- [x] File upload validation (if applicable)

### Output Security ✅
- [x] All displayed text escaped
- [x] All HTML attributes escaped
- [x] All URLs properly escaped
- [x] JSON data properly encoded
- [x] No user data in JavaScript without escaping

### Authentication & Authorization ✅
- [x] Nonce verification on state-changing requests
- [x] Capability checks on restricted actions
- [x] Login requirement where needed
- [x] User permission validation in REST API
- [x] No direct user ID reliance

### Database Security ✅
- [x] Uses WP_Query (not direct SQL where possible)
- [x] Prepared statements in custom queries
- [x] Proper escaping in get_posts/wp_query
- [x] Meta field keys properly sanitized
- [x] No direct user input in queries

### Code Security ✅
- [x] No eval() or create_function() usage
- [x] No use of $_FILES without validation
- [x] Proper error handling and logging
- [x] No hardcoded credentials
- [x] Constants for configuration

### API Security ✅
- [x] REST endpoints properly registered
- [x] Permission callbacks implemented
- [x] Input validation on all endpoints
- [x] Rate limiting considered
- [x] CORS headers properly set

## Vulnerable Code Patterns (To Avoid)

### ❌ Pattern 1: Direct SQL
```php
// UNSAFE
$results = $wpdb->get_results("SELECT * FROM {$wpdb->postmeta} WHERE meta_value = '$location'");
```

**Safe Alternative:**
```php
// SAFE
$results = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM {$wpdb->postmeta} WHERE meta_value = %s",
        $location
    )
);
```

### ❌ Pattern 2: Unescaped Output
```php
// UNSAFE
echo $event->post_title;
echo '<div class="' . $_GET['class'] . '">';
```

**Safe Alternative:**
```php
// SAFE
echo esc_html($event->post_title);
echo '<div class="' . esc_attr($_GET['class']) . '">';
```

### ❌ Pattern 3: Missing Nonce
```php
// UNSAFE
if (isset($_POST['action'])) {
    process_form();
}
```

**Safe Alternative:**
```php
// SAFE
if (isset($_POST['nonce']) && wp_verify_nonce($_POST['nonce'], 'action')) {
    process_form();
}
```

### ❌ Pattern 4: No Capability Check
```php
// UNSAFE
function delete_event($id) {
    wp_delete_post($id);
}
```

**Safe Alternative:**
```php
// SAFE
function delete_event($id) {
    if (!current_user_can('delete_posts')) {
        return new WP_Error('forbidden', __('Permission denied', 'jw-events'));
    }
    wp_delete_post($id);
}
```

### ❌ Pattern 5: Unsanitized Input
```php
// UNSAFE
$name = $_POST['name'];
update_post_meta($id, '_event_name', $name);
```

**Safe Alternative:**
```php
// SAFE
$name = sanitize_text_field($_POST['name']);
update_post_meta($id, '_event_name', $name);
```

## Security Testing Recommendations

### Manual Testing

1. **XSS Testing**
   - Try entering `<script>alert('xss')</script>` in text fields
   - Verify script doesn't execute in output
   - Check console for JavaScript errors

2. **CSRF Testing**
   - Modify form by removing nonce field
   - Attempt to submit form
   - Verify submission is rejected

3. **SQL Injection Testing**
   - Try searching for `' OR '1'='1`
   - Verify SQL injection doesn't work
   - Check database for unexpected data

4. **Authentication Testing**
   - Try accessing admin functions while logged out
   - Verify proper error messages
   - Check REST API permission checks

### Automated Testing

```php
// Unit test for sanitization
public function test_sanitization() {
    $input = '<script>alert("xss")</script>';
    $sanitized = sanitize_text_field($input);
    $this->assertNotContains('<script>', $sanitized);
}

// Unit test for nonce verification
public function test_nonce_verification() {
    $_POST['nonce'] = 'invalid';
    $this->assertFalse(wp_verify_nonce($_POST['nonce'], 'action'));
}
```

## Security Best Practices Going Forward

### 1. Stay Updated
- Keep WordPress core updated
- Keep plugins updated
- Monitor security advisories
- Update dependencies regularly

### 2. Code Review
- Review all new code for security
- Use security scanning tools
- Follow WordPress Coding Standards
- Document security decisions

### 3. Testing
- Test all new features for vulnerabilities
- Perform security audits periodically
- Test with both valid and invalid input
- Check error handling

### 4. Monitoring
- Monitor error logs for suspicious activity
- Track failed login attempts
- Monitor file modifications
- Audit database changes

### 5. Documentation
- Document all security measures
- Keep security policies updated
- Document vulnerability handling
- Maintain changelog

## Common Vulnerabilities & Prevention

### Cross-Site Scripting (XSS)
**Risk:** Attackers inject malicious scripts into the site
**Prevention:**
- Escape all output with appropriate function
- Sanitize all input
- Use Content Security Policy (CSP) headers
- Validate and filter user content

### Cross-Site Request Forgery (CSRF)
**Risk:** Attackers trick users into performing actions
**Prevention:**
- Use WordPress nonces on forms
- Use nonce verification before processing
- Check HTTP referer (additional check)
- Use POST instead of GET for state changes

### SQL Injection
**Risk:** Attackers manipulate database queries
**Prevention:**
- Use WP_Query instead of direct SQL
- Use prepared statements
- Sanitize input properly
- Never concatenate user input into queries

### Insecure Deserialization
**Risk:** Attackers exploit serialized object vulnerabilities
**Prevention:**
- Avoid unserialize() with untrusted data
- Use json_decode() instead when possible
- Validate serialized data format
- Use strict typing

### Broken Access Control
**Risk:** Unauthorized access to protected functionality
**Prevention:**
- Check user capabilities before actions
- Verify nonces on requests
- Validate user input
- Log security events

## Security Configuration

### WordPress Configuration (wp-config.php)

```php
// Enable debug logging
define('WP_DEBUG', false);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

// Use secure connection for admin
define('FORCE_SSL_ADMIN', true);

// Increase security
define('DISALLOW_FILE_EDIT', true);
define('DISALLOW_FILE_MODS', true);
```

### Server Configuration

```apache
# .htaccess security
<Files wp-config.php>
    Deny from all
</Files>

<FilesMatch "\.pot?$">
    Deny from all
</FilesMatch>

# Disable directory listing
Options -Indexes
```

### Plugin Security Headers

```php
// In REST API responses
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
```

## Reporting Security Issues

If you discover a security vulnerability:

1. **DO NOT** post publicly
2. Email security@example.com with:
   - Description of vulnerability
   - Steps to reproduce
   - Potential impact
   - Your contact information
3. Allow 30 days for patch before disclosure
4. Include any proof-of-concept safely

## Resources

### WordPress Security
- [WordPress Plugin Security](https://developer.wordpress.org/plugins/security/)
- [Plugin Security Handbook](https://developer.wordpress.org/plugins/security/)
- [Data Validation](https://developer.wordpress.org/plugins/security/data-validation/)
- [Sanitizing Output](https://developer.wordpress.org/plugins/security/sanitizing-output/)

### Tools
- [WP-CLI security scan](https://wp-cli.org/)
- [Wordfence Security](https://www.wordfence.com/)
- [iThemes Security](https://www.ithemes.com/security/)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)

## Security Summary

The JW Events Manager plugin implements comprehensive security measures:

✅ **Input Sanitization** - All user inputs are sanitized
✅ **Output Escaping** - All output is properly escaped
✅ **CSRF Protection** - Nonces verify all state-changing requests
✅ **Capability Checking** - User permissions are validated
✅ **SQL Injection Prevention** - Uses WP_Query and prepared statements
✅ **XSS Prevention** - Output escaping and input validation
✅ **File Inclusion Protection** - Proper file structure and requires
✅ **Data Validation** - Whitelist validation and type checking

For security concerns or to report vulnerabilities, contact the development team.
