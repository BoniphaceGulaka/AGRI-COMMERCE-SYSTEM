<?php
// Start session and include necessary files
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/auth.php';

// Get current user info (if logged in)
$currentUser = Auth::user();
$userType = getSession('user_type');
$userName = getSession('user_name') ?? 'Guest';
$cartCount = 0; // Will be fetched from database/cart table later
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>AgriCommerce</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/agri-commerce-system/assets/css/custom.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/agri-commerce-system/public/index.php">
                <span class="fw-bold text-success">AgriCommerce</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="/agri-commerce-system/public/index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Categories</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/agri-commerce-system/public/category.php?slug=vegetables"><i class="bi bi-carrot text-success"></i> Vegetables</a></li>
                            <li><a class="dropdown-item" href="/agri-commerce-system/public/category.php?slug=fruits"><i class="bi bi-apple text-danger"></i> Fruits</a></li>
                            <li><a class="dropdown-item" href="/agri-commerce-system/public/category.php?slug=grains"><i class="bi bi-wheat text-warning"></i> Grains</a></li>
                            <li><a class="dropdown-item" href="/agri-commerce-system/public/category.php?slug=dairy"><i class="bi bi-egg-fried text-info"></i> Dairy & Eggs</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/agri-commerce-system/public/categories.php">All Categories</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'farmers.php' ? 'active' : ''; ?>" href="/agri-commerce-system/public/farmers.php">Farmers</a>
                    </li>
                    <?php if (Auth::check()): ?>
                        <?php if ($userType == 'farmer'): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'farmer-dashboard.php' ? 'active' : ''; ?>" href="/agri-commerce-system/public/farmer-dashboard.php">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'product-management.php' ? 'active' : ''; ?>" href="/agri-commerce-system/public/product-management.php">Products</a>
                            </li>
                        <?php elseif ($userType == 'buyer'): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="/agri-commerce-system/public/dashboard.php">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>" href="/agri-commerce-system/public/orders.php">My Orders</a>
                            </li>
                        <?php elseif ($userType == 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'admin-dashboard.php' ? 'active' : ''; ?>" href="/agri-commerce-system/public/admin-dashboard.php">Admin</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center">
                    <!-- Search (optional) -->
                    <form class="d-none d-lg-flex me-3" action="/agri-commerce-system/public/search.php" method="get">
                        <div class="input-group">
                            <input type="text" class="form-control" name="q" placeholder="Search products...">
                            <button class="btn btn-outline-success" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </form>

                    <!-- Cart -->
                    <a href="/agri-commerce-system/public/cart.php" class="btn btn-outline-success position-relative me-3">
                        <i class="bi bi-cart3"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count">
                            <?php echo $cartCount; ?>
                        </span>
                    </a>

                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($userName); ?>&background=28a745&color=fff" 
                                 alt="User" class="rounded-circle me-2" width="32" height="32">
                            <span class="d-none d-md-inline"><?php echo htmlspecialchars($userName); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if (Auth::check()): ?>
                                <?php if ($userType == 'buyer'): ?>
                                    <li><a class="dropdown-item" href="/agri-commerce-system/public/dashboard.php"><i class="bi bi-person-circle"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item" href="/agri-commerce-system/public/orders.php"><i class="bi bi-box-seam"></i> My Orders</a></li>
                                    <li><a class="dropdown-item" href="/agri-commerce-system/public/wishlist.php"><i class="bi bi-heart"></i> Wishlist</a></li>
                                <?php elseif ($userType == 'farmer'): ?>
                                    <li><a class="dropdown-item" href="/agri-commerce-system/public/farmer-dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item" href="/agri-commerce-system/public/product-management.php"><i class="bi bi-box-seam"></i> Products</a></li>
                                    <li><a class="dropdown-item" href="/agri-commerce-system/public/farmer-orders.php"><i class="bi bi-cart-check"></i> Orders</a></li>
                                <?php elseif ($userType == 'admin'): ?>
                                    <li><a class="dropdown-item" href="/agri-commerce-system/public/admin-dashboard.php"><i class="bi bi-speedometer2"></i> Admin</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/agri-commerce-system/public/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="/agri-commerce-system/public/login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                                <li><a class="dropdown-item" href="/agri-commerce-system/public/register.php"><i class="bi bi-person-plus"></i> Register</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Optional: Breadcrumb or Alerts -->
    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="container mt-3">
            <div class="alert alert-<?php echo $_SESSION['flash_type'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
                <?php 
                echo htmlspecialchars($_SESSION['flash_message']);
                unset($_SESSION['flash_message'], $_SESSION['flash_type']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>