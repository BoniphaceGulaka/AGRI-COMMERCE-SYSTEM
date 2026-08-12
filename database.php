<?php
/**
 * Database Configuration
 * 
 * This file contains the database connection settings.
 * For security, never commit sensitive credentials to version control.
 * Use environment variables or a separate .env file in production.
 */

// Define database constants (option 1)
define('DB_HOST', 'localhost');
define('DB_NAME', 'agri_commerce');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Option 2: Return an array (useful for dependency injection)
return [
    'host'     => 'localhost',
    'database' => 'agri_commerce',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix'   => '',
];