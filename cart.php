<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - AgriCommerce</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.html"><span class="fw-bold text-success">AgriCommerce</span></a>
            <div class="d-flex align-items-center">
                <a href="index.html" class="btn btn-outline-success me-3"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=John+Buyer&background=28a745&color=fff" alt="User" class="rounded-circle me-2" width="32" height="32">
                        <span class="d-none d-md-inline">John Buyer</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="dashboard.html">Dashboard</a></li>
                        <li><a class="dropdown-item" href="login.html">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Shopping Cart</h2>
                <!-- Cart Items Container (dynamically rendered by main.js) -->
                <div id="cart-items" class="card p-4 mb-4 shadow-sm"></div>
                <!-- Empty Cart State -->
                <div id="empty-cart" class="card p-5 text-center shadow-sm d-none">
                    <i class="bi bi-cart-x fs-1 text-muted mb-3"></i>
                    <h4>Your cart is empty</h4>
                    <p class="text-muted mb-4">Looks like you haven't added any products yet.</p>
                    <a href="index.html" class="btn btn-success">Start Shopping</a>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card shadow-sm p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span id="subtotal">₹0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Shipping</span>
                        <span id="shipping">₹50.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tax (5%)</span>
                        <span id="tax">₹0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Discount</span>
                        <span id="discount" class="text-success">-₹0.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold fs-5 text-success" id="total">₹0.00</span>
                    </div>

                    <!-- Promo Code -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Promo Code</label>
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" id="promoCode" placeholder="Enter code">
                            <button class="btn btn-success" id="applyPromo">Apply</button>
                        </div>
                        <small class="text-muted">Try "FRESH20" for 20% off</small>
                    </div>

                    <!-- Clear Cart Button -->
                    <button id="clear-cart" class="btn btn-outline-danger w-100 mb-3">Clear Cart</button>
                    
                    <!-- Checkout Button -->
                    <a href="checkout.html" class="btn btn-success btn-lg w-100">Proceed to Checkout</a>
                    <p class="text-muted small text-center mt-3">
                        <i class="bi bi-shield-check"></i> Secure Checkout
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>
    <script>
        // Render cart on page load
        document.addEventListener('DOMContentLoaded', function() {
            renderCartPage();
        });
    </script>
</body>
</html>