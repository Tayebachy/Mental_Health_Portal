CREATE DATABASE IF NOT EXISTS mental_health_db;
USE mental_health_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    section_target VARCHAR(255) NOT NULL DEFAULT '#resources',
    card_color VARCHAR(50) NOT NULL DEFAULT 'bg-sky-50',
    icon_class VARCHAR(100) NOT NULL DEFAULT 'fa-solid fa-book-open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS homepage_sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_key VARCHAR(50) NOT NULL UNIQUE,
    nav_label VARCHAR(100) DEFAULT NULL,
    title VARCHAR(255) NOT NULL,
    subtitle TEXT DEFAULT NULL,
    content_text TEXT DEFAULT NULL,
    button1_text VARCHAR(120) DEFAULT NULL,
    button1_link VARCHAR(255) DEFAULT NULL,
    button2_text VARCHAR(120) DEFAULT NULL,
    button2_link VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS homepage_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_key VARCHAR(50) NOT NULL,
    item_title VARCHAR(150) NOT NULL,
    item_description TEXT NOT NULL,
    item_link VARCHAR(255) DEFAULT NULL,
    bg_class VARCHAR(50) NOT NULL DEFAULT 'bg-sky-50',
    icon_class VARCHAR(100) NOT NULL DEFAULT 'fa-solid fa-star',
    badge_text VARCHAR(120) DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (full_name, email, password)
SELECT 'Portal Admin', 'admin@serenity.com', '$2y$12$yo6VGo11ECOeiMT6BYLhmu5qa/kKNen5bKkd9shaMCqYCskxrX.zi'
WHERE NOT EXISTS (SELECT 1 FROM admins WHERE email = 'admin@serenity.com');

INSERT INTO homepage_sections (section_key, nav_label, title, subtitle, content_text, button1_text, button1_link, button2_text, button2_link, is_active, sort_order)
SELECT 'home', 'Home', 'A safe mental health portal for students', 'Track how you feel, learn calming habits, and access emergency and counseling support from one simple portal.', 'This hero text, buttons, and highlight cards are now editable from the admin panel.', 'Get Started', '#auth', 'Take Wellness Check', '#assessment', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM homepage_sections WHERE section_key = 'home');
INSERT INTO homepage_sections (section_key, nav_label, title, subtitle, content_text, button1_text, button1_link, button2_text, button2_link, is_active, sort_order)
SELECT 'features', 'Features', 'Portal Features', 'Everything on the home page is now manageable from the admin panel.', '', '', '', '', '', 1, 2
WHERE NOT EXISTS (SELECT 1 FROM homepage_sections WHERE section_key = 'features');
INSERT INTO homepage_sections (section_key, nav_label, title, subtitle, content_text, button1_text, button1_link, button2_text, button2_link, is_active, sort_order)
SELECT 'assessment', 'Assessment', 'Quick Mental Wellness Check', 'This is only a simple self-check and not a medical diagnosis.', '', '', '', '', '', 1, 3
WHERE NOT EXISTS (SELECT 1 FROM homepage_sections WHERE section_key = 'assessment');
INSERT INTO homepage_sections (section_key, nav_label, title, subtitle, content_text, button1_text, button1_link, button2_text, button2_link, is_active, sort_order)
SELECT 'support', 'Support', 'Support & Motivation', 'Keep your quotes, contacts, and emergency information updated from the admin panel.', '', '', '', '', '', 1, 4
WHERE NOT EXISTS (SELECT 1 FROM homepage_sections WHERE section_key = 'support');
INSERT INTO homepage_sections (section_key, nav_label, title, subtitle, content_text, button1_text, button1_link, button2_text, button2_link, is_active, sort_order)
SELECT 'resources', 'Resources', 'Helpful Resources', 'These cards are manageable from the admin panel with full CRUD.', '', '', '', '', '', 1, 5
WHERE NOT EXISTS (SELECT 1 FROM homepage_sections WHERE section_key = 'resources');
INSERT INTO homepage_sections (section_key, nav_label, title, subtitle, content_text, button1_text, button1_link, button2_text, button2_link, is_active, sort_order)
SELECT 'auth', 'Login / Register', 'Join Serenity Portal', 'Create an account or log in to continue.', '', '', '', '', '', 1, 6
WHERE NOT EXISTS (SELECT 1 FROM homepage_sections WHERE section_key = 'auth');

INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order)
SELECT 'home', 'Mood Check', 'Quick self-check for daily stress and anxiety.', '', 'bg-sky-50', 'fa-solid fa-brain', '', 1
WHERE NOT EXISTS (SELECT 1 FROM homepage_items WHERE section_key='home' AND item_title='Mood Check');
INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order)
SELECT 'home', 'Counseling', 'Book time with trained support staff.', '', 'bg-emerald-50', 'fa-solid fa-user-doctor', '', 2
WHERE NOT EXISTS (SELECT 1 FROM homepage_items WHERE section_key='home' AND item_title='Counseling');
INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order)
SELECT 'home', 'Quotes', 'Positive reminders for difficult days.', '', 'bg-indigo-50', 'fa-solid fa-quote-left', '', 3
WHERE NOT EXISTS (SELECT 1 FROM homepage_items WHERE section_key='home' AND item_title='Quotes');
INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order)
SELECT 'home', 'Emergency Help', 'Access crisis contacts instantly.', '', 'bg-rose-50', 'fa-solid fa-phone', '', 4
WHERE NOT EXISTS (SELECT 1 FROM homepage_items WHERE section_key='home' AND item_title='Emergency Help');

INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order)
SELECT 'features', 'Wellness Tracking', 'Students can take a short mental wellness self-assessment.', '', 'bg-white', 'fa-solid fa-heart-pulse', '', 1
WHERE NOT EXISTS (SELECT 1 FROM homepage_items WHERE section_key='features' AND item_title='Wellness Tracking');
INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order)
SELECT 'features', 'Helpful Resources', 'See breathing tips, motivational quotes, and student-friendly advice.', '', 'bg-white', 'fa-solid fa-book-open', '', 2
WHERE NOT EXISTS (SELECT 1 FROM homepage_items WHERE section_key='features' AND item_title='Helpful Resources');
INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order)
SELECT 'features', 'Protected Login', 'Registered users can log in securely with hashed passwords.', '', 'bg-white', 'fa-solid fa-shield-heart', '', 3
WHERE NOT EXISTS (SELECT 1 FROM homepage_items WHERE section_key='features' AND item_title='Protected Login');

INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order)
SELECT 'support', 'Motivational Quotes', 'You do not have to control your thoughts. You only have to stop letting them control you.\nRest is not a waste of time. It is part of healing.\nSmall progress is still progress.', '', 'bg-indigo-50', 'fa-solid fa-quote-left', 'Quotes', 1
WHERE NOT EXISTS (SELECT 1 FROM homepage_items WHERE section_key='support' AND item_title='Motivational Quotes');
INSERT INTO homepage_items (section_key, item_title, item_description, item_link, bg_class, icon_class, badge_text, sort_order)
SELECT 'support', 'Emergency Support', 'Campus Counselor: +880 1700-000000\nEmergency Hotline: 999\nEmail Support: help@serenity-portal.local', '', 'bg-rose-50', 'fa-solid fa-phone-volume', 'Emergency', 2
WHERE NOT EXISTS (SELECT 1 FROM homepage_items WHERE section_key='support' AND item_title='Emergency Support');

INSERT INTO resources (title, description, section_target, card_color, icon_class)
SELECT 'Breathing Exercise', 'Try the 4-4-6 breathing routine to reduce immediate stress and calm your body.', '#support', 'bg-emerald-50', 'fa-solid fa-wind'
WHERE NOT EXISTS (SELECT 1 FROM resources WHERE title = 'Breathing Exercise');
INSERT INTO resources (title, description, section_target, card_color, icon_class)
SELECT 'Counselor Booking', 'Reach out to a counselor or support desk when you need guidance beyond self-help resources.', '#support', 'bg-sky-50', 'fa-solid fa-user-doctor'
WHERE NOT EXISTS (SELECT 1 FROM resources WHERE title = 'Counselor Booking');
INSERT INTO resources (title, description, section_target, card_color, icon_class)
SELECT 'Positive Journal', 'Write three wins from your day and one thing you are grateful for before sleeping.', '#resources', 'bg-indigo-50', 'fa-solid fa-book-open-reader'
WHERE NOT EXISTS (SELECT 1 FROM resources WHERE title = 'Positive Journal');
