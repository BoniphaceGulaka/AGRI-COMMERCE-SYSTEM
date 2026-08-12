<?php
/**
 * Session Management
 * Handles secure session initialization and management.
 */

// Start session with secure settings
function initSession() {
    if (session_status() === PHP_SESSION_NONE) {
        // Set secure session parameters
        ini_set('session.use_only_cookies', 1);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1); // Enable if using HTTPS
        ini_set('session.cookie_samesite', 'Strict');

        session_start();
    }

    // Regenerate session ID periodically to prevent fixation
    if (!isset($_SESSION['last_regeneration'])) {
        regenerateSessionId();
    } else {
        $interval = 60 * 30; // 30 minutes
        if (time() - $_SESSION['last_regeneration'] >= $interval) {
            regenerateSessionId();
        }
    }
}

// Regenerate session ID and update timestamp
function regenerateSessionId() {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// Set a session variable
function setSession($key, $value) {
    $_SESSION[$key] = $value;
}

// Get a session variable
function getSession($key, $default = null) {
    return $_SESSION[$key] ?? $default;
}

// Check if session variable exists
function hasSession($key) {
    return isset($_SESSION[$key]);
}

// Delete a session variable
function deleteSession($key) {
    unset($_SESSION[$key]);
}

// Destroy the entire session
function destroySession() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

// Initialize session at the beginning of each page
initSession();
?>