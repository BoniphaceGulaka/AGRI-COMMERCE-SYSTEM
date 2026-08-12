<?php
/**
 * API v1 – Products
 * 
 * Endpoints:
 *   GET    /products                - List products (with filters)
 *   GET    /products/{id}           - Get single product
 *   POST   /products                - Create product (farmer only)
 *   PUT    /products/{id}           - Update product (owner only)
 *   DELETE /products/{id}           - Delete product (owner or admin)
 *   GET    /products/categories     - List categories
 */

require_once __DIR__ . '/api_utils.php';

$method = $_SERVER['REQUEST_METHOD'];
$path_segments = explode('/', trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'));
$product_id = $path_segments[array_search('products', $path_segments) + 1] ?? null;

switch ($method) {
    case 'GET':
        if ($product_id) {
            get_product($product_id);
        } elseif (strpos($_SERVER['REQUEST_URI'], '/categories') !== false) {
            get_categories();
        } else {
            list_products();
        }
        break;
    case 'POST':
        create_product();
        break;
    case 'PUT':
        if (!$product_id) api_error('Product ID required', 400);
        update_product($product_id);
        break;
    case 'DELETE':
        if (!$product_id) api_error('Product ID required', 400);
        delete_product($product_id);
        break;
    default:
        api_error('Method not allowed', 405);
}

function list_products() {
    $category = $_GET['category'] ?? null;
    $search = $_GET['search'] ?? null;
    $farmer_id = $_GET['farmer_id'] ?? null;
    $organic = isset($_GET['organic']) ? (int)$_GET['organic'] : null;
    $min_price = $_GET['min_price'] ?? null;
    $max_price = $_GET['max_price'] ?? null;
    $page = (int)($_GET['page'] ?? 1);
    $limit = (int)($_GET['limit'] ?? 12);
    $offset = ($page - 1) * $limit;

    $sql = "SELECT p.*, f.farm_name, c.name as category_name, c.slug as category_slug
            FROM products p
            LEFT JOIN farmers f ON p.farmer_id = f.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.is_active = 1 AND p.stock_quantity > 0";
    $params = [];

    if ($category) {
        $sql .= " AND (c.id = ? OR c.slug = ?)";
        $params[] = $category;
        $params[] = $category;
    }
    if ($search) {
        $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    if ($farmer_id) {
        $sql .= " AND p.farmer_id = ?";
        $params[] = $farmer_id;
    }
    if ($organic !== null) {
        $sql .= " AND p.organic = ?";
        $params[] = $organic;
    }
    if ($min_price !== null) {
        $sql .= " AND p.price >= ?";
        $params[] = $min_price;
    }
    if ($max_price !== null) {
        $sql .= " AND p.price <= ?";
        $params[] = $max_price;
    }

    $sql .= " ORDER BY p.is_featured DESC, p.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    $products = fetchAll($sql, $params);
    foreach ($products as &$p) {
        $p['images'] = json_decode($p['images'] ?? '[]');
        $p['price'] = (float)$p['price'];
        $p['discount_price'] = $p['discount_price'] ? (float)$p['discount_price'] : null;
    }

    // Get total count for pagination
    $count_sql = str_replace("SELECT p.*, f.farm_name, c.name as category_name, c.slug as category_slug", "SELECT COUNT(*) as total", $sql);
    $count_sql = substr($count_sql, 0, strpos($count_sql, "ORDER BY"));
    $total = fetchOne($count_sql, array_slice($params, 0, -2))['total'] ?? 0;

    api_success([
        'products' => $products,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'pages' => ceil($total / $limit)
        ]
    ]);
}

function get_product($id) {
    $product = fetchOne("
        SELECT p.*, f.farm_name, f.farm_address, f.farm_city, f.farm_state, f.rating as farmer_rating,
               c.name as category_name, c.slug as category_slug
        FROM products p
        LEFT JOIN farmers f ON p.farmer_id = f.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = ? AND p.is_active = 1
    ", [$id]);

    if (!$product) {
        api_error('Product not found', 404);
    }

    $product['images'] = json_decode($product['images'] ?? '[]');
    $product['price'] = (float)$product['price'];
    $product['discount_price'] = $product['discount_price'] ? (float)$product['discount_price'] : null;

    // Increment view count
    query("UPDATE products SET views = views + 1 WHERE id = ?", [$id]);

    api_success(['product' => $product]);
}

function create_product() {
    $user = api_authenticate();
    api_require_role('farmer', $user);

    $input = api_get_json_input();
    $farmer = fetchOne("SELECT id FROM farmers WHERE user_id = ?", [$user['id']]);
    if (!$farmer) {
        api_error('Farmer profile not found', 404);
    }

    $required = ['name', 'price', 'stock_quantity', 'unit'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            api_error("Missing required field: $field", 400);
        }
    }

    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($input['name'])) . '-' . uniqid();

    $data = [
        'farmer_id' => $farmer['id'],
        'category_id' => $input['category_id'] ?? null,
        'name' => $input['name'],
        'slug' => $slug,
        'description' => $input['description'] ?? null,
        'price' => $input['price'],
        'discount_price' => $input['discount_price'] ?? null,
        'unit' => $input['unit'],
        'min_order' => $input['min_order'] ?? 1,
        'max_order' => $input['max_order'] ?? 100,
        'stock_quantity' => $input['stock_quantity'],
        'organic' => $input['organic'] ?? 0,
        'seasonal' => $input['seasonal'] ?? 0,
        'harvest_date' => $input['harvest_date'] ?? null,
        'expiry_date' => $input['expiry_date'] ?? null,
        'images' => json_encode($input['images'] ?? []),
        'is_active' => 1
    ];

    $product_id = insert('products', $data);
    $new_product = fetchOne("SELECT * FROM products WHERE id = ?", [$product_id]);

    api_success(['product' => $new_product], 201);
}

function update_product($id) {
    $user = api_authenticate();
    $product = fetchOne("SELECT * FROM products WHERE id = ?", [$id]);
    if (!$product) {
        api_error('Product not found', 404);
    }

    // Check ownership or admin
    $farmer = fetchOne("SELECT id FROM farmers WHERE user_id = ?", [$user['id']]);
    if ($product['farmer_id'] != ($farmer['id'] ?? null) && $user['user_type'] !== 'admin') {
        api_error('Forbidden', 403);
    }

    $input = api_get_json_input();
    $allowed_fields = ['name', 'description', 'price', 'discount_price', 'unit', 'stock_quantity', 
                       'organic', 'seasonal', 'harvest_date', 'expiry_date', 'images', 'is_active', 
                       'min_order', 'max_order', 'category_id'];
    $update_data = array_intersect_key($input, array_flip($allowed_fields));

    if (isset($update_data['images']) && is_array($update_data['images'])) {
        $update_data['images'] = json_encode($update_data['images']);
    }

    if (!empty($update_data)) {
        update('products', $update_data, 'id = ?', [$id]);
    }

    $updated = fetchOne("SELECT * FROM products WHERE id = ?", [$id]);
    api_success(['product' => $updated]);
}

function delete_product($id) {
    $user = api_authenticate();
    $product = fetchOne("SELECT * FROM products WHERE id = ?", [$id]);
    if (!$product) {
        api_error('Product not found', 404);
    }

    $farmer = fetchOne("SELECT id FROM farmers WHERE user_id = ?", [$user['id']]);
    if ($product['farmer_id'] != ($farmer['id'] ?? null) && $user['user_type'] !== 'admin') {
        api_error('Forbidden', 403);
    }

    delete('products', 'id = ?', [$id]);
    api_success(['message' => 'Product deleted successfully']);
}

function get_categories() {
    $categories = fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order, name");
    api_success(['categories' => $categories]);
}