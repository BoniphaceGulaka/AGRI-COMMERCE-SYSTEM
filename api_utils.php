<?php
/**
 * API v1 – Common Utilities
 * 
 * Handles JSON responses, authentication, request parsing, and CORS.
 */

// Allow CORS for development (adjust in production)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Load core includes (adjust paths as needed)
require_once dirname(__DIR__, 2) . '/config/environment.php';
require_once dirname(__DIR__, 2) . '/config/constants.php';
require_once dirname(__DIR__, 2) . '/includes/database.php';
require_once dirname(__DIR__, 2) . '/includes/session.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';

/**
 * Send JSON response and exit.
 *
 * @param mixed $data   Response data
 * @param int   $status HTTP status code
 */
function api_response($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Send error response.
 *
 * @param string $message Error message
 * @param int    $status  HTTP status code
 * @param array  $errors  Optional detailed errors
 */
function api_error($message, $status = 400, $errors = []) {
    $response = [
        'success' => false,
        'message' => $message
    ];
    if (!empty($errors)) {
        $response['errors'] = $errors;
    }
    api_response($response, $status);
}

/**
 * Send success response.
 *
 * @param mixed $data Response data
 * @param int   $status HTTP status code
 */
function api_success($data = null, $status = 200) {
    $response = [
        'success' => true
    ];
    if ($data !== null) {
        $response['data'] = $data;
    }
    api_response($response, $status);
}

/**
 * Parse JSON input from request body.
 *
 * @return array Parsed JSON data
 */
function api_get_json_input() {
    $input = file_get_contents('php://input');
    return json_decode($input, true) ?? [];
}

/**
 * Authenticate API request using session or Bearer token.
 *
 * @return array User data if authenticated
 */
function api_authenticate() {
    // First try session (for web AJAX)
    if (Auth::check()) {
        return Auth::user();
    }

    // Fallback to Bearer token (for mobile apps)
    $headers = apache_request_headers();
    $authHeader = $headers['Authorization'] ?? '';
    if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
        $token = $matches[1];
        // TODO: Validate JWT token and return user
        // For now, we assume session is used; this is a placeholder for future JWT implementation.
    }

    api_error('Unauthorized', 401);
}

/**
 * Require specific user role.
 *
 * @param string|array $roles Allowed roles
 * @param array        $user  Current user
 */
function api_require_role($roles, $user) {
    $roles = is_array($roles) ? $roles : [$roles];
    if (!in_array($user['user_type'], $roles)) {
        api_error('Forbidden', 403);
    }
}