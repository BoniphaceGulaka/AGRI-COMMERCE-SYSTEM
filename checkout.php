<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AgriCommerce</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.html"><span class="fw-bold text-success">AgriCommerce</span> <span class="text-muted small">Checkout</span></a>
            <a href="cart.html" class="btn btn-outline-success"><i class="bi bi-arrow-left"></i> Back to Cart</a>
        </div>
    </nav>

    <div class="container py-5">
        <!-- Checkout Steps -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <div class="checkout-step active">
                        <span class="step-number me-2">1</span>
                        <span class="fw-bold">Delivery</span>
                    </div>
                    <div class="checkout-step active">
                        <span class="step-number me-2">2</span>
                        <span class="fw-bold">Payment</span>
                    </div>
                    <div class="checkout-step">
                        <span class="step-number me-2">3</span>
                        <span class="fw-bold">Confirmation</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Delivery Address -->
                <div class="card shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-truck text-success me-2"></i> Delivery Details</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="border rounded-3 p-3 bg-light">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="address" id="address1" checked>
                                    <label class="form-check-label w-100" for="address1">
                                        <strong>Home</strong><br>
                                        <span class="text-muted">123 Main Street, Mumbai - 400001</span><br>
                                        <span class="text-muted small">Phone: 9876543210</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded-3 p-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="address" id="address2">
                                    <label class="form-check-label w-100" for="address2">
                                        <strong>Office</strong><br>
                                        <span class="text-muted">456 Business Road, Andheri - 400053</span><br>
                                        <span class="text-muted small">Phone: 9876543211</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-link text-success p-0 mt-2"><i class="bi bi-plus-circle"></i> Add New Address</button>
                </div>

                <!-- Payment Method -->
                <div class="card shadow-sm p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-credit-card text-success me-2"></i> Payment Method</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3 payment-method" data-method="cod">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment" id="cod" checked>
                                    <label class="form-check-label w-100" for="cod">
                                        <i class="bi bi-cash-coin text-success me-2"></i> Cash on Delivery
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3 payment-method" data-method="card">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment" id="card">
                                    <label class="form-check-label w-100" for="card">
                                        <i class="bi bi-credit-card text-primary me-2"></i> Credit/Debit Card
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3 payment-method" data-method="upi">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment" id="upi">
                                    <label class="form-check-label w-100" for="upi">
                                        <i class="bi bi-phone text-info me-2"></i> UPI
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Card details (hidden) -->
                    <div id="card-details" class="mt-3 d-none">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <input type="text" class="form-control" placeholder="Card Number">
                            </div>
                            <div class="col-6 mb-3">
                                <input type="text" class="form-control" placeholder="MM/YY">
                            </div>
                            <div class="col-6 mb-3">
                                <input type="text" class="form-control" placeholder="CVV">
                            </div>
                        </div>
                    </div>
                    <!-- UPI details (hidden) -->
                    <div id="upi-details" class="mt-3 d-none">
                        <input type="text" class="form-control" placeholder="Enter UPI ID (e.g., name@okhdfcbank)">
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card shadow-sm p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span id="checkout-subtotal">₹460.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span id="checkout-shipping">₹50.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (5%)</span>
                            <span id="checkout-tax">₹23.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Discount</span>
                            <span class="text-success" id="checkout-discount">-₹40.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold fs-5 text-success" id="checkout-total">₹493.00</span>
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="termsCheck">
                        <label class="form-check-label small" for="termsCheck">
                            I agree to the <a href="#" class="text-success">Terms & Conditions</a>
                        </label>
                    </div>
                    <button id="placeOrderBtn" class="btn btn-success btn-lg w-100">Place Order</button>
                    <p class="text-muted small text-center mt-3">
                        <i class="bi bi-lock-fill"></i> Your payment is secure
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
        // Toggle payment method details
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
                this.classList.add('active');
                const methodType = this.dataset.method;
                document.getElementById('card-details').classList.add('d-none');
                document.getElementById('upi-details').classList.add('d-none');
                if (methodType === 'card') {
                    document.getElementById('card-details').classList.remove('d-none');
                } else if (methodType === 'upi') {
                    document.getElementById('upi-details').classList.remove('d-none');
                }
            });
        });
    </script>
</body>
</html>