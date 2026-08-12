<?php
/**
 * API v1 – Farmers
 * 
 * Endpoints:
 *   GET    /farmers                - List farmers (public)
 *   GET    /farmers/{id}           - Get farmer profile
 *   GET    /farmers/{id}/products  - Get farmer's products
 *   PUT    /farmers/profile        - Update own profile (farmer only)
 *   POST   /farmers/verify         - Submit verification documents (farmer only)
 *   PUT    /farmers/{id}/verify    - Update verification status (admin only)
 */

require_once __DIR__ . '/api_utils.php';

$method = $_SERVER['REQUEST_METHOD'];
$path_segments = explode('/', trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'));
$farmer_id = $path_segments[array_search('farmers', $path_segments) + 1] ?? null;
$sub_action = $path_segments[array_search('farmers', $path_segments) + 2] ?? null;

switch ($method) {
    case 'GET':
        if ($sub_action === 'products') {
            get_farmer_products($farmer_id);
        } elseif ($farmer_id) {
            get_farmer($farmer_id);
        } else {
            list_farmers();
        }
        break;
    case 'PUT':
        if ($sub_action === 'verify' && $farmer_id) {
            update_verification_status($farmer_id);
        } elseif ($sub_action === 'profile' || !$farmer_id) {
            update_profile();
        } else {
            api_error('Invalid endpoint', 404);
        }
        break;
    case 'POST':
        if ($sub_action === 'verify') {
            submit_verification();
        } else {
            api_error('Invalid endpoint', 404);
        }
        break;
    default:
        api_error('Method not allowed', 405);
}

function list_farmers() {
    $verified = $_GET['verified'] ?? null;
    $search = $_GET['search'] ?? null;
    $page = (int)($_GET['page'] ?? 1);
    $limit = (int)($_GET['limit'] ?? 12);
    $offset = ($page - 1) * $limit;

    $sql = "SELECT f.id, f.farm_name, f.farm_city, f.farm_state, f.farm_size, 
                   f.farm_type, f.description, f.rating, f.total_sales, f.total_orders,
                   u.first_name, u.last_name, u.profile_image
            FROM farmers f
            JOIN users u ON f.user_id = u.id
            WHERE f.verification_status = 'verified' AND u.is_active = 1";
    $params = [];

    if ($search) {
        $sql .= " AND (f.farm_name LIKE ? OR f.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $sql .= " ORDER BY f.rating DESC, f.total_sales DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    $farmers = fetchAll($sql, $params);

    // Get total count
    $count_sql = str_replace("SELECT f.id, f.farm_name, f.farm_city, f.farm_state, f.farm_size, 
                               f.farm_type, f.description, f.rating, f.total_sales, f.total_orders,
                               u.first_name, u.last_name, u.profile_image", 
                             "SELECT COUNT(*) as total", $sql);
    $count_sql = substr($count_sql, 0, strpos($count_sql, "ORDER BY"));
    $total = fetchOne($count_sql, array_slice($params, 0, -2))['total'] ?? 0;

    api_success([
        'farmers' => $farmers,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'pages' => ceil($total / $limit)
        ]
    ]);
}

function get_farmer($id) {
    $farmer = fetchOne("
        SELECT f.*, u.email, u.first_name, u.last_name, u.phone, u.profile_image,
               u.created_at as member_since
        FROM farmers f
        JOIN users u ON f.user_id = u.id
        WHERE f.id = ? AND u.is_active = 1
    ", [$id]);

    if (!$farmer) {
        api_error('Farmer not found', 404);
    }

    // Only show verified farmers to public; admin sees all
    $user = null;
    try {
        $user = api_authenticate();
    } catch (Exception $e) {
        // Not authenticated
    }

    if ($farmer['verification_status'] !== 'verified' && 
        (!$user || ($user['user_type'] !== 'admin' && $user['id'] != $farmer['user_id']))) {
        api_error('Farmer profile not available', 403);
    }

    $farmer['certifications'] = json_decode($farmer['certifications'] ?? '[]');
    // Remove sensitive data
    unset($farmer['bank_account'], $farmer['ifsc_code'], $farmer['upi_id'], $farmer['verification_documents']);

    api_success(['farmer' => $farmer]);
}

function get_farmer_products($farmer_id) {
    $products = fetchAll("
        SELECT p.*, c.name as category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.farmer_id = ? AND p.is_active = 1 AND p.stock_quantity > 0
        ORDER BY p.is_featured DESC, p.created_at DESC
    ", [$farmer_id]);

    foreach ($products as &$p) {
        $p['images'] = json_decode($p['images'] ?? '[]');
        $p['price'] = (float)$p['price'];
        $p['discount_price'] = $p['discount_price'] ? (float)$p['discount_price'] : null;
    }

    api_success(['products' => $products]);
}

function update_profile() {
    $user = api_authenticate();
    api_require_role('farmer', $user);

    $farmer = fetchOne("SELECT id FROM farmers WHERE user_id = ?", [$user['id']]);
    if (!$farmer) {
        api_error('Farmer profile not found', 404);
    }

    $input = api_get_json_input();
    $allowed_farmer_fields = ['farm_name', 'farm_address', 'farm_city', 'farm_state', 
                              'farm_pincode', 'farm_size', 'farm_type', 'description', 'certifications'];
    $allowed_user_fields = ['first_name', 'last_name', 'phone', 'profile_image'];

    $farmer_update = array_intersect_key($input, array_flip($allowed_farmer_fields));
    if (!empty($farmer_update)) {
        if (isset($farmer_update['certifications']) && is_array($farmer_update['certifications'])) {
            $farmer_update['certifications'] = json_encode($farmer_update['certifications']);
        }
        update('farmers', $farmer_update, 'user_id = ?', [$user['id']]);
    }

    $user_update = array_intersect_key($input, array_flip($allowed_user_fields));
    if (!empty($user_update)) {
        update('users', $user_update, 'id = ?', [$user['id']]);
    }

    api_success(['message' => 'Profile updated successfully']);
}

function submit_verification() {
    $user = api_authenticate();
    api_require_role('farmer', $user);

    $input = api_get_json_input();
    $documents = $input['documents'] ?? [];

    if (empty($documents)) {
        api_error('Verification documents are required', 400);
    }

    update('farmers', [
        'verification_status' => 'pending',
        'verification_documents' => json_encode($documents)
    ], 'user_id = ?', [$user['id']]);

    api_success(['message' => 'Verification documents submitted successfully']);
}

function update_verification_status($farmer_id) {
    $admin = api_authenticate();
    api_require_role('admin', $admin);

    $input = api_get_json_input();
    $status = $input['status'] ?? '';
    if (!in_array($status, ['verified', 'rejected', 'pending'])) {
        api_error('Invalid status', 400);
    }

    $farmer = fetchOne("SELECT id, user_id FROM farmers WHERE id = ?", [$farmer_id]);
    if (!$farmer) {
        api_error('Farmer not found', 404);
    }

    update('farmers', ['verification_status' => $status], 'id = ?', [$farmer_id]);

    // Create notification for farmer
    $title = $status === 'verified' ? 'Verification Approved' : 'Verification ' . ucfirst($status);
    $message = $status === 'verified' 
        ? 'Congratulations! Your farmer account has been verified. You can now start selling.' 
        : 'Your verification request has been ' . $status . '. Please contact support for more information.';

    insert('notifications', [
        'user_id' => $farmer['user_id'],
        'type' => 'system',
        'title' => $title,
        'message' => $message,
        'link' => '/farmer-dashboard.php'
    ]);

    api_success(['message' => 'Verification status updated']);
}