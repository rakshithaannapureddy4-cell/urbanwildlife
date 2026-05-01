<?php
// includes/config.php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'urban_wildlife_db');

// Site configuration
define('SITE_NAME', 'Urban Wildlife Project');
define('SITE_URL', 'http://localhost/urban-wildlife-project/');
define('SITE_EMAIL', 'info@urbanwildlife.org');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Time zone
date_default_timezone_set('Asia/Kolkata');
?>