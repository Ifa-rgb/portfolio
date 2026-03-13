-- Additional tables for new features
-- Run these queries to add new functionality

-- Analytics tracking
CREATE TABLE IF NOT EXISTS `page_views` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `visited_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_page` (`page`),
  KEY `idx_visited_at` (`visited_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Newsletter subscribers
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `verification_token` varchar(64) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `verified_at` timestamp NULL DEFAULT NULL,
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_active_verified` (`is_active`, `is_verified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Newsletter logs
CREATE TABLE IF NOT EXISTS `newsletter_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subscriber_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `subscriber_id` (`subscriber_id`),
  CONSTRAINT `newsletter_logs_ibfk_1` FOREIGN KEY (`subscriber_id`) REFERENCES `newsletter_subscribers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `rating` int(1) DEFAULT 5,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_featured_approved` (`is_featured`, `is_approved`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Project categories (enhanced)
CREATE TABLE IF NOT EXISTS `project_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(7) DEFAULT '#0066cc',
  `icon` varchar(50) DEFAULT NULL,
  `display_order` int(3) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default categories
INSERT IGNORE INTO `project_categories` (`name`, `slug`, `description`, `color`, `icon`, `display_order`) VALUES
('Frontend', 'frontend', 'User interface and client-side development', '#e74c3c', 'fa-palette', 1),
('Backend', 'backend', 'Server-side development and APIs', '#2ecc71', 'fa-server', 2),
('Full Stack', 'fullstack', 'Complete web applications', '#3498db', 'fa-layer-group', 3),
('Mobile', 'mobile', 'Mobile application development', '#9b59b6', 'fa-mobile-alt', 4),
('Desktop', 'desktop', 'Desktop application development', '#f39c12', 'fa-desktop', 5);

-- Blog categories
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(7) DEFAULT '#0066cc',
  `post_count` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default blog categories
INSERT IGNORE INTO `blog_categories` (`name`, `slug`, `description`, `color`) VALUES
('Programming', 'programming', 'Coding tutorials and tips', '#e74c3c'),
('Design', 'design', 'UI/UX and web design', '#9b59b6'),
('Backend', 'backend', 'Server-side development', '#2ecc71'),
('Career', 'career', 'Professional development', '#f39c12'),
('Technology', 'technology', 'Tech news and trends', '#3498db');

-- Comments system
CREATE TABLE IF NOT EXISTS `blog_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `blog_id` (`blog_id`),
  KEY `parent_id` (`parent_id`),
  KEY `idx_approved` (`is_approved`),
  CONSTRAINT `blog_comments_ibfk_1` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `blog_comments_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `blog_comments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact form enhancements
ALTER TABLE `messages` 
ADD COLUMN `phone` varchar(20) DEFAULT NULL AFTER `email`,
ADD COLUMN `company` varchar(100) DEFAULT NULL AFTER `phone`,
ADD COLUMN `budget` varchar(50) DEFAULT NULL AFTER `company`,
ADD COLUMN `timeline` varchar(50) DEFAULT NULL AFTER `budget`,
ADD COLUMN `source` varchar(50) DEFAULT NULL AFTER `timeline`,
ADD COLUMN `priority` enum('low','medium','high') DEFAULT 'medium' AFTER `source`,
ADD COLUMN `replied_at` timestamp NULL DEFAULT NULL AFTER `is_read`;

-- Skills enhancements
ALTER TABLE `skills`
ADD COLUMN `description` text DEFAULT NULL AFTER `name`,
ADD COLUMN `years_experience` int(2) DEFAULT NULL AFTER `proficiency`,
ADD COLUMN `is_featured` tinyint(1) DEFAULT 0 AFTER `years_experience`;

-- Projects enhancements
ALTER TABLE `projects`
ADD COLUMN `client` varchar(100) DEFAULT NULL AFTER `category`,
ADD COLUMN `duration` varchar(50) DEFAULT NULL AFTER `client`,
ADD COLUMN `team_size` int(2) DEFAULT NULL AFTER `duration`,
ADD COLUMN `status` enum('completed','in_progress','planned') DEFAULT 'completed' AFTER `team_size`,
ADD COLUMN `views` int(11) DEFAULT 0 AFTER `status`,
ADD COLUMN `likes` int(11) DEFAULT 0 AFTER `views`;

-- Blog enhancements
ALTER TABLE `blogs`
ADD COLUMN `reading_time` int(3) DEFAULT NULL AFTER `excerpt`,
ADD COLUMN `featured_image_alt` varchar(255) DEFAULT NULL AFTER `image`,
ADD COLUMN `meta_description` varchar(160) DEFAULT NULL AFTER `featured_image_alt`,
ADD COLUMN `tags` text DEFAULT NULL AFTER `meta_description`;

-- Site settings enhancements
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_description', 'Portfolio of IFA Sanbato, a passionate Software Engineering student and Full Stack Developer from Ethiopia.'),
('site_keywords', 'IFA Sanbato, Software Engineer, Full Stack Developer, PHP, JavaScript, Web Development, Ethiopia'),
('google_analytics_id', ''),
('facebook_pixel_id', ''),
('recaptcha_site_key', ''),
('recaptcha_secret_key', ''),
('smtp_host', ''),
('smtp_port', '587'),
('smtp_username', ''),
('smtp_password', ''),
('maintenance_mode', '0'),
('newsletter_enabled', '1');

-- Create indexes for better performance
CREATE INDEX idx_projects_featured ON projects(featured, created_at);
CREATE INDEX idx_blogs_published ON blogs(published, created_at);
CREATE INDEX idx_messages_read ON messages(is_read, created_at);
CREATE INDEX idx_skills_category ON skills(category, display_order);

-- Security tables
CREATE TABLE IF NOT EXISTS `rate_limits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `identifier` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_identifier_time` (`identifier`, `created_at`),
  KEY `idx_ip_time` (`ip_address`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `security_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event` varchar(100) NOT NULL,
  `details` json DEFAULT NULL,
  `severity` enum('info','warning','error','critical') DEFAULT 'info',
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_event_time` (`event`, `created_at`),
  KEY `idx_severity_time` (`severity`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blocked_ips` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `ip_address` (`ip_address`),
  KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Search functionality
CREATE TABLE IF NOT EXISTS `search_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `query` varchar(255) NOT NULL,
  `results_count` int(11) DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_query` (`query`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create cache directory structure
-- Note: These would be created by the PHP scripts, but documenting here
-- cache/
-- ├── performance.log
-- ├── *.cache files
-- └── images/ (for optimized images)