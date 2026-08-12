<?php
/**
 * Environment Configuration
 * 
 * Detects the application environment and sets appropriate PHP settings.
 * Supports development, staging, and production environments.
 */

// ============================================
// Environment Detection
// ============================================
// Define environment constant (can be overridden by server variable)
if (!defined('ENVIRONMENT')) {
    // Check if .env file exists or use server-specific detection
    if (file_exists(__DIR__ . '/.env')) {
        // Production-like environment with .env file
        define('ENVIRONMENT', 'production');
    } elseif (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false ||
              $_SERVER['SERVER_ADDR'] ?? '' === '127.0.0.1') {
        // Local development
        define('ENVIRONMENT', 'development');
    } elseif (strpos($_SERVER['HTTP_HOST'] ?? '', 'staging.') !== false) {
        // Staging server
        define('ENVIRONMENT', 'staging');
    } else {
        // Default to production
        define('ENVIRONMENT', 'production');
    }
}

// ============================================
// Environment-Specific Settings
// ============================================
switch (ENVIRONMENT) {
    case 'development':
        // Show all errors
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        ini_set('log_errors', 1);
        ini_set('error_log', __DIR__ . '/../logs/development.log');
        
        // Disable opcache for easier development
        ini_set('opcache.enable', 0);
        
        // Set cookie secure to false (no HTTPS locally)
        define('COOKIE_SECURE', false);
        break;

    case 'staging':
        // Log errors but don't display
        error_reporting(E_ALL);
        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        ini_set('log_errors', 1);
        ini_set('error_log', __DIR__ . '/../logs/staging.log');
        
        // Enable opcache
        ini_set('opcache.enable', 1);
        ini_set('opcache.memory_consumption', 128);
        ini_set('opcache.max_accelerated_files', 10000);
        
        // Secure cookies
        define('COOKIE_SECURE', true);
        break;

    case 'production':
    default:
        // Suppress all error display, log only
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        ini_set('log_errors', 1);
        ini_set('error_log', __DIR__ . '/../logs/production.log');
        
        // Aggressive opcache
        ini_set('opcache.enable', 1);
        ini_set('opcache.memory_consumption', 256);
        ini_set('opcache.max_accelerated_files', 20000);
        ini_set('opcache.revalidate_freq', 300);
        
        // Force HTTPS in production (recommended)
        define('COOKIE_SECURE', true);
        
        // Additional production hardening
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', 1);
        break;
}

// ============================================
// Load Environment Variables (if .env exists)
// ============================================
if (file_exists(__DIR__ . '/.env')) {
    $dotenv = parse_ini_file(__DIR__ . '/.env');
    foreach ($dotenv as $key => $value) {
        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

// ============================================
// Helper Functions
// ============================================
function is_development() {
    return ENVIRONMENT === 'development';
}

function is_staging() {
    return ENVIRONMENT === 'staging';
}

function is_production() {
    return ENVIRONMENT === 'production';
}

// Set memory limit based on environment
if (is_production()) {
    ini_set('memory_limit', '256M');
} else {
    ini_set('memory_limit', '512M');
}