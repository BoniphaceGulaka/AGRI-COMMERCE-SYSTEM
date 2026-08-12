<?php
/**
 * Application Constants
 * 
 * Central location for all application-wide constants.
 * Do not store sensitive credentials here.
 */

// ============================================
// Paths & URLs
// ============================================
define('BASE_PATH', dirname(__DIR__));                      // Root directory (agri-commerce-system/)
define('PUBLIC_PATH', BASE_PATH . '/public');              // Public web root
define('UPLOAD_PATH', BASE_PATH . '/uploads');            // File uploads
define('ASSETS_PATH', BASE_PATH . '/assets');             // CSS, JS, images
define('INCLUDES_PATH', BASE_PATH . '/includes');         // PHP includes
define('ADMIN_PATH', BASE_PATH . '/admin');               // Admin panel

// Base URL (modify according to your deployment)
define('BASE_URL', 'http://localhost/agri-commerce-system');
define('PUBLIC_URL', BASE_URL . '/public');
define('ASSETS_URL', BASE_URL . '/assets');
define('ADMIN_URL', BASE_URL . '/admin');

// ============================================
// Application Settings
// ============================================
define('APP_NAME', 'AgriCommerce');
define('APP_VERSION', '1.0.0');
define('CURRENCY_SYMBOL', '₹');
define('CURRENCY_CODE', 'INR');
define('TAX_RATE', 0.05);                                  // 5% GST
define('SHIPPING_FEE', 50.00);                             // Default shipping fee
define('FREE_SHIPPING_THRESHOLD', 500.00);                 // Free shipping above ₹500
define('ITEMS_PER_PAGE', 12);                              // Pagination limit
define('MAX_FILE_SIZE', 2097152);                          // 2MB
define('ALLOWED_IMAGE_TYPES', 'jpeg,png,jpg,gif');        // Comma-separated

// ============================================
// Order & Payment Statuses
// ============================================
define('ORDER_STATUS_PENDING', 'pending');
define('ORDER_STATUS_CONFIRMED', 'confirmed');
define('ORDER_STATUS_PROCESSING', 'processing');
define('ORDER_STATUS_SHIPPED', 'shipped');
define('ORDER_STATUS_DELIVERED', 'delivered');
define('ORDER_STATUS_CANCELLED', 'cancelled');

define('PAYMENT_STATUS_PENDING', 'pending');
define('PAYMENT_STATUS_PAID', 'paid');
define('PAYMENT_STATUS_FAILED', 'failed');
define('PAYMENT_STATUS_REFUNDED', 'refunded');

define('PAYMENT_METHOD_COD', 'cod');
define('PAYMENT_METHOD_ONLINE', 'online');
define('PAYMENT_METHOD_UPI', 'upi');
define('PAYMENT_METHOD_CARD', 'card');

// ============================================
// User Roles
// ============================================
define('ROLE_BUYER', 'buyer');
define('ROLE_FARMER', 'farmer');
define('ROLE_ADMIN', 'admin');

// ============================================
// Farmer Verification Status
// ============================================
define('FARMER_STATUS_PENDING', 'pending');
define('FARMER_STATUS_VERIFIED', 'verified');
define('FARMER_STATUS_REJECTED', 'rejected');

// ============================================
// Session & Cookie Settings
// ============================================
define('SESSION_NAME', 'agri_session');
define('SESSION_LIFETIME', 7200);                          // 2 hours
define('COOKIE_DOMAIN', '');
define('COOKIE_SECURE', false);                           // Set true if HTTPS
define('COOKIE_HTTPONLY', true);
define('COOKIE_SAMESITE', 'Strict');

// ============================================
// Date & Time Formats
// ============================================
define('DATE_FORMAT', 'd M Y');
define('DATETIME_FORMAT', 'd M Y H:i');
define('TIMEZONE', 'Asia/Kolkata');

// Set default timezone
date_default_timezone_set(TIMEZONE);