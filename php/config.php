<?php
/**
 * Configuration File
 * IFA Sanbato Portfolio Platform
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'portfolio_db');

// Site configuration
define('SITE_URL', 'http://localhost/portfolio');
define('SITE_NAME', 'IFA Sanbato - Developer Portfolio');
define('ADMIN_EMAIL', 'admin@ifasanbato.dev');

// Upload paths
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/portfolio/images/');
define('PROJECT_IMG_PATH', 'images/projects/');
define('BLOG_IMG_PATH', 'images/blog/');
define('PROFILE_IMG_PATH', 'images/profile/');

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Africa/Addis_Ababa');
?>
