<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management - AgriCommerce</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
    <!-- Same navigation as farmer-dashboard.html (simplified) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.html"><span class="fw-bold text-success">AgriCommerce</span> <span class="text-muted small">Farmer Panel</span></a>
            <div class="d-flex align-items-center">
                <a href="farmer-dashboard.html" class="btn btn-outline-success btn-sm me-3"><i class="bi bi-arrow-left"></i> Dashboard</a>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=Rajesh+Farmer&background=28a745&color=fff" alt="Farmer" class="rounded-circle me-2" width="32" height="32">
                        <span class="d-none d-md-inline">Green Valley</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="farmer-dashboard.html">Dashboard</a></li>
                        <li><a class="dropdown-item" href="login.html">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Product Management</h2>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="bi bi-plus-circle"></i> Add New Product
            </button>
        </div>

        <!-- Filters -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="Search products...">
            </div>
            <div class="col-md-3">
                <select class="form-select">
                    <option>All Categories</option>
                    <option>Vegetables</option>
                    <option>Fruits</option>
                    <option>Dairy</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select">
                    <option>All Status</option>
                    <option>Active</option>
                    <option>Low Stock</option>
                    <option>Out of Stock</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row g-4">
            <!-- Product Card 1 -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card product-card h-100">
                    <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999" class="card-img-top" style="height: 160px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold">Organic Tomatoes</h6>
                            <span class="badge bg-success">Active</span>
                        </div>
                        <p class="text-muted small mb-1">Price: ₹80/kg</p>
                        <p class="text-muted small mb-1">Stock: 45 kg</p>
                        <p class="text-muted small">Sold: 245 kg</p>
                        <div class="d-flex justify-content-between mt-2">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProductModal"><i class="bi bi-pencil"></i> Edit</button>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Product Card 2 -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card product-card h-100">
                    <img src="https://images.unsplash.com/photo-1568702846914-96b305d2aaeb" class="card-img-top" style="height: 160px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold">Kashmir Apples</h6>
                            <span class="badge bg-success">Active</span>
                        </div>
                        <p class="text-muted small mb-1">Price: ₹120/kg</p>
                        <p class="text-muted small mb-1">Stock: 85 kg</p>
                        <p class="text-muted small">Sold: 180 kg</p>
                        <div class="d-flex justify-content-between mt-2">
                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</button>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Product Card 3 (Low Stock) -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card product-card h-100">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c" class="card-img-top" style="height: 160px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold">Organic Milk</h6>
                            <span class="badge bg-warning text-dark">Low Stock</span>
                        </div>
                        <p class="text-muted small mb-1">Price: ₹60/liter</p>
                        <p class="text-muted small mb-1">Stock: 12 L</p>
                        <p class="text-muted small">Sold: 320 L</p>
                        <div class="d-flex justify-content-between mt-2">
                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</button>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold">Add New Product</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Product Name *</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Category *</label>
                                <select class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option>Vegetables</option>
                                    <option>Fruits</option>
                                    <option>Dairy</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Price (₹) *</label>
                                <input type="number" class="form-control" placeholder="80" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Unit *</label>
                                <select class="form-select" required>
                                    <option>kg</option>
                                    <option>liter</option>
                                    <option>piece</option>
                                    <option>dozen</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Stock Quantity *</label>
                                <input type="number" class="form-control" placeholder="100" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Min Order</label>
                                <input type="number" class="form-control" value="1">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea class="form-control" rows="3" placeholder="Describe your product..."></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-semibold">Product Images</label>
                                <input class="form-control" type="file" multiple accept="image/*">
                                <div class="form-text">Upload up to 5 images (JPEG, PNG)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="organicCheck">
                                    <label class="form-check-label" for="organicCheck">Organic Product</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="featuredCheck">
                                    <label class="form-check-label" for="featuredCheck">Featured</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success">Save Product</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>
</body>
</html>