<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Dashboard - AgriCommerce</title>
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
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <span class="fw-bold text-success">AgriCommerce</span>
                <span class="text-muted ms-2 small">Farmer Panel</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="farmer-dashboard.html">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="product-management.html">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="#orders">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="#analytics">Analytics</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <div class="dropdown me-3">
                        <a href="#" class="text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-bell fs-5 text-muted"></i>
                            <span class="badge bg-danger rounded-pill notification-count" style="font-size: 0.6rem;">3</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-cart-check text-success"></i> New order received</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-star text-warning"></i> New product review</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-exclamation-triangle text-danger"></i> Low stock alert</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">View all</a></li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=Rajesh+Farmer&background=28a745&color=fff" alt="Farmer" class="rounded-circle me-2" width="32" height="32">
                            <span class="d-none d-md-inline">Green Valley Farm</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">Rajesh Kumar</h6></li>
                            <li><a class="dropdown-item" href="farmer-dashboard.html"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="product-management.html"><i class="bi bi-box-seam"></i> Products</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="login.html"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 col-md-3 d-none d-md-block">
                <div class="bg-white rounded-4 shadow-sm p-3">
                    <div class="text-center mb-4">
                        <img src="https://ui-avatars.com/api/?name=Green+Valley&background=28a745&color=fff&size=80" alt="Farm" class="rounded-circle mb-2" width="80" height="80">
                        <h5 class="fw-bold">Green Valley Farm</h5>
                        <p class="text-success small mb-1"><i class="bi bi-patch-check-fill"></i> Verified Farmer</p>
                        <div class="rating-stars small">
                            <i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-fill text-warning"></i><i class="bi bi-star-half text-warning"></i> 4.5
                        </div>
                    </div>
                    <hr>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2"><a href="farmer-dashboard.html" class="nav-link active bg-success text-white rounded-3"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                        <li class="nav-item mb-2"><a href="product-management.html" class="nav-link text-dark"><i class="bi bi-box-seam me-2"></i> Products</a></li>
                        <li class="nav-item mb-2"><a href="#orders" class="nav-link text-dark"><i class="bi bi-cart-check me-2"></i> Orders</a></li>
                        <li class="nav-item mb-2"><a href="#analytics" class="nav-link text-dark"><i class="bi bi-bar-chart me-2"></i> Analytics</a></li>
                        <li class="nav-item mb-2"><a href="#earnings" class="nav-link text-dark"><i class="bi bi-currency-rupee me-2"></i> Earnings</a></li>
                        <li class="nav-item mb-2"><a href="#settings" class="nav-link text-dark"><i class="bi bi-gear me-2"></i> Settings</a></li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-10 col-md-9">
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Sales</p>
                                    <h3 class="fw-bold">₹1,24,850</h3>
                                    <span class="text-success"><i class="bi bi-arrow-up"></i> +12%</span>
                                </div>
                                <div class="stat-icon sales">
                                    <i class="bi bi-currency-rupee"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Orders</p>
                                    <h3 class="fw-bold">156</h3>
                                    <span class="text-success">+8 this week</span>
                                </div>
                                <div class="stat-icon orders">
                                    <i class="bi bi-cart-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Active Products</p>
                                    <h3 class="fw-bold">24</h3>
                                    <span class="text-warning">3 low stock</span>
                                </div>
                                <div class="stat-icon products">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Avg. Rating</p>
                                    <h3 class="fw-bold">4.5</h3>
                                    <span class="text-muted">89 reviews</span>
                                </div>
                                <div class="stat-icon rating">
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-8">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold">Sales Overview</h5>
                                <select class="form-select form-select-sm w-auto">
                                    <option>Last 7 days</option>
                                    <option>Last 30 days</option>
                                    <option>Last 3 months</option>
                                </select>
                            </div>
                            <canvas id="salesChart" height="200"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="dashboard-card h-100">
                            <h5 class="fw-bold mb-3">Top Products</h5>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999" alt="Tomatoes" width="40" height="40" class="rounded me-2">
                                        <div>
                                            <h6 class="mb-0">Organic Tomatoes</h6>
                                            <small class="text-muted">245 kg sold</small>
                                        </div>
                                    </div>
                                    <span class="fw-bold text-success">₹19,600</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1568702846914-96b305d2aaeb" alt="Apples" width="40" height="40" class="rounded me-2">
                                        <div>
                                            <h6 class="mb-0">Kashmir Apples</h6>
                                            <small class="text-muted">180 kg sold</small>
                                        </div>
                                    </div>
                                    <span class="fw-bold text-success">₹21,600</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c" alt="Milk" width="40" height="40" class="rounded me-2">
                                        <div>
                                            <h6 class="mb-0">Organic Milk</h6>
                                            <small class="text-muted">320 L sold</small>
                                        </div>
                                    </div>
                                    <span class="fw-bold text-success">₹19,200</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="dashboard-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold">Recent Orders</h5>
                        <a href="#" class="btn btn-sm btn-outline-success">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Products</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#ORD-2456</td>
                                    <td>John Doe</td>
                                    <td>Tomatoes (2kg)</td>
                                    <td>₹160</td>
                                    <td><span class="order-status status-shipped">Shipped</span></td>
                                    <td><button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button></td>
                                </tr>
                                <tr>
                                    <td>#ORD-2455</td>
                                    <td>Jane Smith</td>
                                    <td>Milk (5L)</td>
                                    <td>₹300</td>
                                    <td><span class="order-status status-delivered">Delivered</span></td>
                                    <td><button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button></td>
                                </tr>
                                <tr>
                                    <td>#ORD-2454</td>
                                    <td>Robert Johnson</td>
                                    <td>Mixed Veg (3kg)</td>
                                    <td>₹360</td>
                                    <td><span class="order-status status-processing">Processing</span></td>
                                    <td><button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="dashboard-card text-center">
                            <i class="bi bi-plus-circle fs-1 text-success mb-3"></i>
                            <h6 class="fw-bold">Add New Product</h6>
                            <p class="text-muted small">List your fresh harvest</p>
                            <a href="product-management.html?action=add" class="btn btn-success btn-sm">Add Product</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="dashboard-card text-center">
                            <i class="bi bi-bar-chart fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold">View Analytics</h6>
                            <p class="text-muted small">Check sales reports</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">View Reports</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="dashboard-card text-center">
                            <i class="bi bi-wallet2 fs-1 text-warning mb-3"></i>
                            <h6 class="fw-bold">Withdraw Earnings</h6>
                            <p class="text-muted small">Available: ₹12,500</p>
                            <a href="#" class="btn btn-outline-warning btn-sm">Withdraw</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sales Chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    datasets: [{
                        label: 'Sales (₹)',
                        data: [12000, 19000, 15000, 25000, 22000, 30000, 28000],
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40,167,69,0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        });
    </script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>
</body>
</html>