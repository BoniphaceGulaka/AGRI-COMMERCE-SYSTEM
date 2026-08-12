<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AgriCommerce</title>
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
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><span class="fw-bold text-success">AgriCommerce</span> <span class="text-white-50">Admin Panel</span></a>
            <div class="d-flex">
                <button class="btn btn-outline-light me-3"><i class="bi bi-bell"></i> <span class="badge bg-danger">5</span></button>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=Admin+User&background=28a745&color=fff" alt="Admin" class="rounded-circle me-2" width="32" height="32">
                        <span>Admin</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><a class="dropdown-item" href="#">Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="login.html">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 col-md-3 bg-dark text-white min-vh-100 p-3">
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="admin-dashboard.html" class="nav-link text-white bg-success rounded-3"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link text-white-50"><i class="bi bi-people me-2"></i> Users</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link text-white-50"><i class="bi bi-person-badge me-2"></i> Farmers</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link text-white-50"><i class="bi bi-box-seam me-2"></i> Products</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link text-white-50"><i class="bi bi-cart-check me-2"></i> Orders</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link text-white-50"><i class="bi bi-tags me-2"></i> Categories</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link text-white-50"><i class="bi bi-bar-chart me-2"></i> Reports</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link text-white-50"><i class="bi bi-gear me-2"></i> Settings</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-lg-10 col-md-9 p-4">
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="dashboard-card d-flex align-items-center">
                            <div class="stat-icon sales me-3"><i class="bi bi-currency-rupee"></i></div>
                            <div>
                                <p class="text-muted mb-0">Total Revenue</p>
                                <h3 class="fw-bold">₹2,45,850</h3>
                                <span class="text-success">+18%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="dashboard-card d-flex align-items-center">
                            <div class="stat-icon orders me-3"><i class="bi bi-cart-check"></i></div>
                            <div>
                                <p class="text-muted mb-0">Total Orders</p>
                                <h3 class="fw-bold">1,245</h3>
                                <span class="text-success">+24</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="dashboard-card d-flex align-items-center">
                            <div class="stat-icon products me-3"><i class="bi bi-person-badge"></i></div>
                            <div>
                                <p class="text-muted mb-0">Farmers</p>
                                <h3 class="fw-bold">156</h3>
                                <span class="text-warning">8 pending</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="dashboard-card d-flex align-items-center">
                            <div class="stat-icon rating me-3"><i class="bi bi-people"></i></div>
                            <div>
                                <p class="text-muted mb-0">Customers</p>
                                <h3 class="fw-bold">2,489</h3>
                                <span class="text-success">+156</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-8">
                        <div class="dashboard-card">
                            <h5 class="fw-bold mb-3">Revenue Overview</h5>
                            <canvas id="revenueChart" height="200"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="dashboard-card">
                            <h5 class="fw-bold mb-3">Top Categories</h5>
                            <canvas id="categoryChart" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Pending Farmer Verifications -->
                <div class="dashboard-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold">Farmer Verification Requests</h5>
                        <a href="#" class="btn btn-sm btn-outline-success">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Farmer</th>
                                    <th>Farm Name</th>
                                    <th>Applied On</th>
                                    <th>Documents</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <img src="https://ui-avatars.com/api/?name=Raj+Kumar&background=28a745&color=fff" width="32" height="32" class="rounded-circle me-2">
                                        Raj Kumar
                                    </td>
                                    <td>Green Valley Farm</td>
                                    <td>12 Jan 2024</td>
                                    <td><i class="bi bi-file-pdf text-danger"></i> ID Proof</td>
                                    <td>
                                        <button class="btn btn-sm btn-success me-1"><i class="bi bi-check"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-x"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <img src="https://ui-avatars.com/api/?name=Singh+Farms&background=fd7e14&color=fff" width="32" height="32" class="rounded-circle me-2">
                                        Singh Farms
                                    </td>
                                    <td>Punjab Agro</td>
                                    <td>11 Jan 2024</td>
                                    <td><i class="bi bi-file-pdf text-danger"></i> License</td>
                                    <td>
                                        <button class="btn btn-sm btn-success me-1"><i class="bi bi-check"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-x"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold">Recent Orders</h5>
                        <a href="#" class="btn btn-sm btn-outline-success">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Farmer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#ORD-2456</td>
                                    <td>John Doe</td>
                                    <td>Green Valley</td>
                                    <td>₹440</td>
                                    <td><span class="order-status status-shipped">Shipped</span></td>
                                    <td>12 Jan</td>
                                </tr>
                                <tr>
                                    <td>#ORD-2455</td>
                                    <td>Jane Smith</td>
                                    <td>Gupta Dairy</td>
                                    <td>₹300</td>
                                    <td><span class="order-status status-delivered">Delivered</span></td>
                                    <td>11 Jan</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Revenue Chart
        document.addEventListener('DOMContentLoaded', function() {
            const revCtx = document.getElementById('revenueChart').getContext('2d');
            new Chart(revCtx, {
                type: 'bar',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Revenue (₹)',
                        data: [12000, 19000, 15000, 25000, 22000, 30000, 28000],
                        backgroundColor: '#28a745',
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });

            // Category Chart
            const catCtx = document.getElementById('categoryChart').getContext('2d');
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Vegetables', 'Fruits', 'Dairy', 'Grains'],
                    datasets: [{
                        data: [35, 25, 20, 20],
                        backgroundColor: ['#28a745', '#20c997', '#0dcaf0', '#ffc107'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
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