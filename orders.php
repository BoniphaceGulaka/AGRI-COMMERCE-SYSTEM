<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - AgriCommerce</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
    <!-- Navigation (same as buyer dashboard) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.html"><span class="fw-bold text-success">AgriCommerce</span></a>
            <div class="d-flex align-items-center">
                <a href="dashboard.html" class="btn btn-outline-success me-3"><i class="bi bi-arrow-left"></i> Dashboard</a>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=John+Buyer&background=28a745&color=fff" alt="User" class="rounded-circle me-2" width="32" height="32">
                        <span>John Buyer</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="fw-bold mb-4">My Orders</h2>

        <!-- Order Filters -->
        <div class="d-flex gap-2 mb-4 flex-wrap">
            <button class="btn btn-outline-success active">All Orders</button>
            <button class="btn btn-outline-success">Pending</button>
            <button class="btn btn-outline-success">Processing</button>
            <button class="btn btn-outline-success">Shipped</button>
            <button class="btn btn-outline-success">Delivered</button>
            <button class="btn btn-outline-success">Cancelled</button>
        </div>

        <!-- Order Cards -->
        <div class="row g-4">
            <!-- Order 1 -->
            <div class="col-12">
                <div class="card p-4 shadow-sm">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <h5 class="fw-bold mb-0 me-3">#ORD-2456</h5>
                                <span class="order-status status-shipped">Shipped</span>
                            </div>
                            <p class="text-muted mb-0 mt-2"><i class="bi bi-calendar"></i> 12 Jan 2024 • <i class="bi bi-clock"></i> 2:30 PM</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="fw-bold fs-5 text-success">₹440.00</span>
                            <button class="btn btn-link" data-bs-toggle="collapse" data-bs-target="#order1">View Details</button>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-2">
                                <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999" width="60" height="60" class="rounded me-3">
                                <div>
                                    <h6 class="fw-bold">Organic Tomatoes</h6>
                                    <p class="text-muted small">2kg × ₹80 = ₹160</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="collapse mt-3" id="order1">
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Delivery Address</h6>
                                <p class="text-muted small">123 Main Street, Mumbai - 400001<br>Phone: 9876543210</p>
                                <h6 class="fw-bold">Payment Method</h6>
                                <p class="text-muted small">Cash on Delivery</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold">Tracking</h6>
                                <p class="text-muted small">Tracking ID: TRK-789456123</p>
                                <h6 class="fw-bold">Expected Delivery</h6>
                                <p class="text-muted small">14 Jan 2024</p>
                            </div>
                        </div>
                        <button class="btn btn-outline-success btn-sm me-2">Reorder</button>
                        <button class="btn btn-outline-primary btn-sm">Write Review</button>
                    </div>
                </div>
            </div>
            <!-- Order 2 -->
            <div class="col-12">
                <div class="card p-4 shadow-sm">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <h5 class="fw-bold mb-0 me-3">#ORD-2455</h5>
                                <span class="order-status status-delivered">Delivered</span>
                            </div>
                            <p class="text-muted mb-0 mt-2">11 Jan 2024 • 11:30 AM</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="fw-bold fs-5 text-success">₹300.00</span>
                            <button class="btn btn-link" data-bs-toggle="collapse" data-bs-target="#order2">View Details</button>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c" width="60" height="60" class="rounded me-3">
                                <div>
                                    <h6 class="fw-bold">Organic Milk</h6>
                                    <p class="text-muted small">5L × ₹60 = ₹300</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="collapse mt-3" id="order2">
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Delivery Address</h6>
                                <p class="text-muted small">456 Business Road, Andheri - 400053</p>
                                <h6 class="fw-bold">Payment</h6>
                                <p class="text-muted small">UPI (Paid)</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold">Delivered On</h6>
                                <p class="text-muted small">12 Jan 2024, 4:30 PM</p>
                            </div>
                        </div>
                        <button class="btn btn-outline-success btn-sm me-2">Buy Again</button>
                        <button class="btn btn-outline-primary btn-sm">Write Review</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
        </nav>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>
</body>
</html>