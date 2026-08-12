<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AgriCommerce</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
    <style>
        .user-type-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        .user-type-card:hover, .user-type-card.active {
            border-color: #28a745;
            background: rgba(40,167,69,0.05);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-success">Create Account</h2>
                            <p class="text-muted">Join AgriCommerce and start buying/selling fresh farm products.</p>
                        </div>

                        <!-- User Type Selection -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">I want to join as:</label>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="user-type-card active" data-type="buyer">
                                        <i class="bi bi-cart-check fs-1 text-success mb-2"></i>
                                        <h6 class="fw-bold">Buyer</h6>
                                        <p class="small text-muted mb-0">Buy fresh farm products</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="user-type-card" data-type="farmer">
                                        <i class="bi bi-person-badge fs-1 text-success mb-2"></i>
                                        <h6 class="fw-bold">Farmer</h6>
                                        <p class="small text-muted mb-0">Sell your farm products</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Registration Form -->
                        <form data-validate id="registerForm">
                            <input type="hidden" name="user_type" id="userType" value="buyer">
                            
                            <!-- Common Fields -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name *</label>
                                    <input type="text" class="form-control" name="first_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" name="last_name" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" name="phone" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password *</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button class="btn btn-outline-secondary password-toggle" type="button">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">Minimum 6 characters</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password *</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="confirmPassword" required>
                                    <button class="btn btn-outline-secondary password-toggle" type="button">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Buyer Specific Fields -->
                            <div id="buyerFields">
                                <div class="mb-3">
                                    <label class="form-label">Delivery Address</label>
                                    <textarea class="form-control" rows="3" placeholder="Enter your delivery address"></textarea>
                                </div>
                            </div>

                            <!-- Farmer Specific Fields (hidden by default) -->
                            <div id="farmerFields" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label">Farm Name *</label>
                                    <input type="text" class="form-control" name="farm_name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Farm Address *</label>
                                    <textarea class="form-control" rows="3" name="farm_address"></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Farm Size (acres)</label>
                                        <input type="number" class="form-control" name="farm_size">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Farm Type</label>
                                        <select class="form-select" name="farm_type">
                                            <option>Organic Farm</option>
                                            <option>Dairy Farm</option>
                                            <option>Poultry Farm</option>
                                            <option>Mixed Farming</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" class="text-success">Terms & Conditions</a> and <a href="#" class="text-success">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2">Create Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle between buyer/farmer fields
        document.querySelectorAll('.user-type-card').forEach(card => {
            card.addEventListener('click', function() {
                document.querySelectorAll('.user-type-card').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                const type = this.dataset.type;
                document.getElementById('userType').value = type;
                if (type === 'farmer') {
                    document.getElementById('buyerFields').style.display = 'none';
                    document.getElementById('farmerFields').style.display = 'block';
                    // Set required for farmer fields
                    document.querySelectorAll('#farmerFields [required]').forEach(f => f.required = true);
                    document.querySelectorAll('#buyerFields [required]').forEach(f => f.required = false);
                } else {
                    document.getElementById('buyerFields').style.display = 'block';
                    document.getElementById('farmerFields').style.display = 'none';
                    // Set required for buyer fields
                    document.querySelectorAll('#buyerFields [required]').forEach(f => f.required = true);
                    document.querySelectorAll('#farmerFields [required]').forEach(f => f.required = false);
                }
            });
        });

        // Form submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // Simulate registration
            const btn = this.querySelector('button[type="submit"]');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Creating Account...';
            btn.disabled = true;
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 2000);
        });
    </script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>
</body>
</html>