-- JW Events Manager - Sample Data for Testing
-- Import this file to populate test data
-- Usage: wp db import sample-data.sql

-- Create sample event types (taxonomy terms)
INSERT INTO wp_terms (name, slug, term_group) VALUES
('Conference', 'conference', 0),
('Workshop', 'workshop', 0),
('Meetup', 'meetup', 0),
('Webinar', 'webinar', 0),
('Training', 'training', 0);

-- Get the inserted term IDs for use below (you may need to adjust these)
-- Typically: Conference=1, Workshop=2, Meetup=3, Webinar=4, Training=5

-- Create sample events
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES
(1, NOW(), NOW(), 'Join us for our annual technology conference featuring keynote speakers, workshops, and networking opportunities.', 'Tech Conference 2026', 'Annual technology conference with keynotes and workshops', 'publish', 'open', 'closed', '', 'tech-conference-2026', '', '', NOW(), NOW(), '', 0, '', 0, 'event', '', 0),
(1, NOW(), NOW(), 'Learn advanced WordPress development techniques in this hands-on workshop. Perfect for intermediate developers looking to level up their skills.', 'Advanced WordPress Workshop', 'Hands-on workshop for WordPress developers', 'publish', 'open', 'closed', '', 'advanced-wordpress-workshop', '', '', NOW(), NOW(), '', 0, '', 0, 'event', '', 0),
(1, NOW(), NOW(), 'Monthly meetup for local web developers. Come network, share ideas, and collaborate on projects.', 'Developer Meetup March', 'Monthly meetup for web developers', 'publish', 'open', 'closed', '', 'developer-meetup-march', '', '', NOW(), NOW(), '', 0, '', 0, 'event', '', 0),
(1, NOW(), NOW(), 'Free webinar on the latest trends in web design and UX. Register now to attend online.', 'Web Design Trends Webinar', 'Free webinar on web design trends', 'publish', 'open', 'closed', '', 'web-design-trends-webinar', '', '', NOW(), NOW(), '', 0, '', 0, 'event', '', 0),
(1, NOW(), NOW(), 'Comprehensive training program covering WordPress fundamentals, best practices, and optimization techniques.', 'WordPress Fundamentals Training', 'Complete WordPress training course', 'publish', 'open', 'closed', '', 'wordpress-fundamentals-training', '', '', NOW(), NOW(), '', 0, '', 0, 'event', '', 0);

-- Add event meta data (Date, Time, Location)
-- Event 1: Tech Conference
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
(1, '_event_date', '2026-04-15'),
(1, '_event_time', '09:00 AM'),
(1, '_event_location', 'Convention Center, City, State'),
(1, '_event_description', 'Join us for our annual technology conference featuring keynote speakers, workshops, and networking opportunities.');

-- Event 2: WordPress Workshop
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
(2, '_event_date', '2026-03-22'),
(2, '_event_time', '02:00 PM'),
(2, '_event_location', 'Tech Hub, Downtown Building A'),
(2, '_event_description', 'Learn advanced WordPress development techniques in this hands-on workshop.');

-- Event 3: Developer Meetup
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
(3, '_event_date', '2026-03-18'),
(3, '_event_time', '06:00 PM'),
(3, '_event_location', 'Local Coffee House, Main Street'),
(3, '_event_description', 'Monthly meetup for local web developers. Come network and collaborate.');

-- Event 4: Web Design Webinar
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
(4, '_event_date', '2026-03-25'),
(4, '_event_time', '11:00 AM'),
(4, '_event_location', 'Online - Zoom Meeting'),
(4, '_event_description', 'Free webinar on the latest trends in web design and UX.');

-- Event 5: WordPress Training
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
(5, '_event_date', '2026-04-01'),
(5, '_event_time', '10:00 AM'),
(5, '_event_location', 'Training Center, Room 201'),
(5, '_event_description', 'Comprehensive WordPress fundamentals course for beginners and intermediate users.');

-- Sample RSVP data
-- Note: Adjust user_id and event_id based on your WordPress installation
INSERT INTO wp_jw_events_rsvp (event_id, user_id, name, email, status, attendees, ip_address, created_at, updated_at)
VALUES
-- Event 1 RSVPs (Tech Conference)
(1, 1, 'John Smith', 'john.smith@example.com', 'attending', 1, '192.168.1.100', DATE_SUB(NOW(), INTERVAL 3 DAY), NOW()),
(1, 2, 'Jane Doe', 'jane.doe@example.com', 'attending', 2, '192.168.1.101', DATE_SUB(NOW(), INTERVAL 2 DAY), NOW()),
(1, 3, 'Bob Johnson', 'bob.j@example.com', 'maybe', 1, '192.168.1.102', DATE_SUB(NOW(), INTERVAL 1 DAY), NOW()),
(1, 0, 'Alice Williams', 'alice.w@example.com', 'not_attending', 0, '192.168.1.103', NOW(), NOW()),

-- Event 2 RSVPs (WordPress Workshop)
(2, 1, 'John Smith', 'john.smith@example.com', 'attending', 1, '192.168.1.100', DATE_SUB(NOW(), INTERVAL 2 DAY), NOW()),
(2, 0, 'Michael Brown', 'michael.b@example.com', 'attending', 1, '192.168.1.104', DATE_SUB(NOW(), INTERVAL 1 DAY), NOW()),
(2, 2, 'Jane Doe', 'jane.doe@example.com', 'maybe', 1, '192.168.1.101', NOW(), NOW()),

-- Event 3 RSVPs (Developer Meetup)
(3, 0, 'Sarah Miller', 'sarah.m@example.com', 'attending', 1, '192.168.1.105', DATE_SUB(NOW(), INTERVAL 1 DAY), NOW()),
(3, 1, 'John Smith', 'john.smith@example.com', 'attending', 1, '192.168.1.100', NOW(), NOW()),
(3, 3, 'Tom Davis', 'tom.d@example.com', 'attending', 1, '192.168.1.106', NOW(), NOW()),

-- Event 4 RSVPs (Web Design Webinar)
(4, 0, 'Emma Wilson', 'emma.w@example.com', 'attending', 1, '192.168.1.107', NOW(), NOW()),
(4, 2, 'Jane Doe', 'jane.doe@example.com', 'attending', 1, '192.168.1.101', NOW(), NOW());

-- Create a few more events for variety
INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count)
VALUES
(1, NOW(), NOW(), 'API development workshop covering REST API design and best practices.', 'REST API Workshop', 'Learn REST API development', 'publish', 'open', 'closed', '', 'rest-api-workshop', '', '', NOW(), NOW(), '', 0, '', 0, 'event', '', 0),
(1, NOW(), NOW(), 'Professional development conference for tech leaders and managers.', 'Tech Leadership Conference', 'Conference for tech leaders', 'publish', 'open', 'closed', '', 'tech-leadership-conference', '', '', NOW(), NOW(), '', 0, '', 0, 'event', '', 0);

-- Add meta for new events
-- Event 6: REST API Workshop
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
(6, '_event_date', '2026-05-10'),
(6, '_event_time', '01:00 PM'),
(6, '_event_location', 'Tech Hub, Downtown Building A'),
(6, '_event_description', 'API development workshop covering REST API design and best practices.');

-- Event 7: Tech Leadership Conference
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
(7, '_event_date', '2026-05-20'),
(7, '_event_time', '09:00 AM'),
(7, '_event_location', 'Executive Conference Center'),
(7, '_event_description', 'Professional development conference for tech leaders and managers.');

-- Sample test user data (optional)
-- Uncomment to add test users if needed
-- INSERT INTO wp_users (user_login, user_email, user_registered, user_status) VALUES
-- ('testuser1', 'testuser1@example.com', NOW(), 0),
-- ('testuser2', 'testuser2@example.com', NOW(), 0),
-- ('testuser3', 'testuser3@example.com', NOW(), 0);

-- END OF SAMPLE DATA
