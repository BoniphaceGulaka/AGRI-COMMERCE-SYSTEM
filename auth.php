<?php
/**
 * API v1 – Authentication
 * 
 * Endpoints:
 *   POST   /auth/login    - User login
 *   POST   /auth/register - User registration
 *   POST   /auth/logout   - Logout (destroy session)
 *   GET    /auth/me       - Get current authenticated user
 */

require_once __DIR__ . '/api_utils.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? ''; // or parse from path

switch ($method) {
    case 'POST':
        $input = api_get_json_input();
        if (strpos($_SERVER['REQUEST_URI'], '/login') !== false) {
            handle_login($input);
        } elseif (strpos($_SERVER['REQUEST_URI'], '/register') !== false) {
            handle_register($input);
        } elseif (strpos($_SERVER['REQUEST_URI'], '/logout') !== false) {
            handle_logout();
        } else {
            api_error('Invalid endpoint', 404);
        }
        break;
    case 'GET':
        if (strpos($_SERVER['REQUEST_URI'], '/me') !== false) {
            handle_me();
        } else {
            api_error('Invalid endpoint', 404);
        }
        break;
    default:
        api_error('Method not allowed', 405);
}

function handle_login($input) {
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';

    if (empty($email) || empty($password)) {
        api_error('Email and password are required', 400);
    }

    $result = Auth::login($email, $password);
    if ($result['success']) {
        $user = $result['user'];
        unset($user['password']); // remove password hash
        api_success([
            'user' => $user,
            'session_id' => session_id()
        ]);
    } else {
        api_error($result['error'] ?? 'Login failed', 401);
    }
}

function handle_register($input) {
    $result = Auth::register($input);
    if ($result['success']) {
        $user = fetchOne("SELECT id, email, first_name, last_name, user_type FROM users WHERE id = ?", [$result['user_id']]);
        api_success(['user' => $user], 201);
    } else {
        api_error('Registration failed', 400, $result['errors'] ?? []);
    }
}

function handle_logout() {
    Auth::logout();
    api_success(['message' => 'Logged out successfully']);
}

function handle_me() {
    $user = api_authenticate();
    unset($user['password']);
    api_success(['user' => $user]);
}