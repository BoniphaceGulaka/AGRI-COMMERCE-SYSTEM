<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - AgriCommerce</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <span class="fw-bold text-success">AgriCommerce</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#products">Products</a></li>
                    <li class="nav-item"><a class="nav-link active" href="dashboard.html">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.html">My Orders</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="cart.html" class="btn btn-outline-success position-relative me-3">
                        <i class="bi bi-cart3"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count">0</span>
                    </a>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=John+Buyer&background=28a745&color=fff" alt="User" class="rounded-circle me-2" width="32" height="32">
                            <span class="d-none d-md-inline">John Buyer</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="dashboard.html"><i class="bi bi-person-circle"></i> My Account</a></li>
                            <li><a class="dropdown-item" href="orders.html"><i class="bi bi-box-seam"></i> My Orders</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-heart"></i> Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="login.html"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <!-- Welcome Banner -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="bg-success text-white p-4 rounded-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h2 class="fw-bold">Welcome back, John!</h2>
                            <p class="mb-0">Here's what's happening with your orders and recommendations.</p>
                        </div>
                        <a href="index.html#products" class="btn btn-light">
                            <i class="bi bi-cart-check me-2"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="dashboard-card d-flex align-items-center">
                    <div class="stat-icon sales me-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">12</h3>
                        <p class="text-muted mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card d-flex align-items-center">
                    <div class="stat-icon orders me-3" style="background: linear-gradient(135deg,#17a2b8,#6610f2);">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">3</h3>
                        <p class="text-muted mb-0">Pending</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card d-flex align-items-center">
                    <div class="stat-icon products me-3" style="background: linear-gradient(135deg,#ffc107,#fd7e14);">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">8</h3>
                        <p class="text-muted mb-0">Delivered</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card d-flex align-items-center">
                    <div class="stat-icon rating me-3" style="background: linear-gradient(135deg,#ffc107,#fd7e14);">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">₹8,560</h3>
                        <p class="text-muted mb-0">Total Spent</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Profile & Quick Actions -->
            <div class="col-lg-4 mb-4">
                <div class="dashboard-card h-100">
                    <div class="text-center mb-4">
                        <img src="https://ui-avatars.com/api/?name=John+Buyer&background=28a745&color=fff&size=100" alt="Profile" class="rounded-circle mb-3" width="100" height="100">
                        <h4 class="fw-bold">John Buyer</h4>
                        <p class="text-muted">Member since Jan 2023</p>
                        <a href="#" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-pencil me-1"></i> Edit Profile
                        </a>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <h6 class="fw-bold">Account Information</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-envelope text-success me-2"></i> john.buyer@example.com</li>
                            <li class="mb-2"><i class="bi bi-telephone text-success me-2"></i> +91 98765 43210</li>
                            <li class="mb-2"><i class="bi bi-geo-alt text-success me-2"></i> 123 Main Street, Mumbai</li>
                        </ul>
                    </div>
                    <h6 class="fw-bold mb-3">Quick Actions</h6>
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="cart.html" class="btn btn-outline-success w-100">
                                <i class="bi bi-cart-check"></i> Cart
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="orders.html" class="btn btn-outline-success w-100">
                                <i class="bi bi-box-seam"></i> Orders
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" class="btn btn-outline-success w-100">
                                <i class="bi bi-heart"></i> Wishlist
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" class="btn btn-outline-success w-100">
                                <i class="bi bi-gear"></i> Settings
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="col-lg-8 mb-4">
                <div class="dashboard-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold">Recent Orders</h5>
                        <a href="orders.html" class="btn btn-sm btn-outline-success">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#ORD-2456</td>
                                    <td>12 Jan 2024</td>
                                    <td>2 Products</td>
                                    <td>₹440</td>
                                    <td><span class="order-status status-shipped">Shipped</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                                </tr>
                                <tr>
                                    <td>#ORD-2455</td>
                                    <td>11 Jan 2024</td>
                                    <td>1 Product</td>
                                    <td>₹300</td>
                                    <td><span class="order-status status-delivered">Delivered</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                                </tr>
                                <tr>
                                    <td>#ORD-2454</td>
                                    <td>10 Jan 2024</td>
                                    <td>3 Products</td>
                                    <td>₹560</td>
                                    <td><span class="order-status status-processing">Processing</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recommended Products -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="dashboard-card">
                    <h5 class="fw-bold mb-4">Recommended for You</h5>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999" class="card-img-top" style="height: 150px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="fw-bold">Organic Tomatoes</h6>
                                    <p class="text-muted small">Green Valley Farm</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-success">₹80/kg</span>
                                        <button class="btn btn-sm btn-outline-success add-to-cart" 
                                            data-product-id="1" data-product-name="Organic Tomatoes" data-price="80">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <img src="https://images.unsplash.com/photo-1568702846914-96b305d2aaeb" class="card-img-top" style="height: 150px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="fw-bold">Kashmir Apples</h6>
                                    <p class="text-muted small">Singh Farms</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-success">₹120/kg</span>
                                        <button class="btn btn-sm btn-outline-success add-to-cart" 
                                            data-product-id="2" data-product-name="Kashmir Apples" data-price="120">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c" class="card-img-top" style="height: 150px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="fw-bold">Organic Milk</h6>
                                    <p class="text-muted small">Gupta Dairy</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-success">₹60/liter</span>
                                        <button class="btn btn-sm btn-outline-success add-to-cart" 
                                            data-product-id="3" data-product-name="Organic Milk" data-price="60">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer (same as index) -->
    <!-- ... (copy footer from index.html) ... -->

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>
</body>
</html>