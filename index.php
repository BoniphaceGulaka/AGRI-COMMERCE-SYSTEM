<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriCommerce - Fresh Farm to Table</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span class="fw-bold text-success">AgriCommerce</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Categories</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-carrot text-success"></i> Vegetables</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-apple text-danger"></i> Fruits</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-wheat text-warning"></i> Grains</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-egg-fried text-info"></i> Dairy & Eggs</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">All Categories</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#farmers">Farmers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how-it-works">How It Works</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="cart.html" class="btn btn-outline-success position-relative me-3">
                        <i class="bi bi-cart3"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count">0</span>
                    </a>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=Guest&background=28a745&color=fff" alt="User" class="rounded-circle me-2" width="32" height="32">
                            <span class="d-none d-md-inline">Guest</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                            <li><a class="dropdown-item" href="register.php"><i class="bi bi-person-plus"></i> Register</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-success text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Fresh From Farm to Your Table</h1>
                    <p class="lead mb-4">Buy directly from verified farmers. Get fresh, organic, and affordable agricultural products with just a few clicks.</p>
                    <div class="d-flex gap-3">
                        <a href="products.php" class="btn btn-light btn-lg px-4">Shop Now</a>
                        <a href="register.php?type=farmer" class="btn btn-outline-light btn-lg px-4">Become a Farmer</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0" alt="Fresh vegetables" class="img-fluid rounded-4 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3 col-6">
                    <div class="bg-white p-4 rounded-4 shadow-sm">
                        <h3 class="display-6 fw-bold text-success">500+</h3>
                        <p class="text-muted mb-0">Verified Farmers</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="bg-white p-4 rounded-4 shadow-sm">
                        <h3 class="display-6 fw-bold text-success">2000+</h3>
                        <p class="text-muted mb-0">Products</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="bg-white p-4 rounded-4 shadow-sm">
                        <h3 class="display-6 fw-bold text-success">50K+</h3>
                        <p class="text-muted mb-0">Happy Customers</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="bg-white p-4 rounded-4 shadow-sm">
                        <h3 class="display-6 fw-bold text-success">100%</h3>
                        <p class="text-muted mb-0">Fresh & Organic</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-5">
        <div class="container">
            <h2 class="fw-bold text-center mb-5">Shop by Category</h2>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card text-center p-4 h-100">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-carrot fs-1 text-success"></i>
                        </div>
                        <h5 class="fw-bold">Vegetables</h5>
                        <p class="text-muted">Fresh seasonal vegetables</p>
                        <a href="#" class="btn btn-outline-success mt-3">Shop Now</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card text-center p-4 h-100">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-apple fs-1 text-success"></i>
                        </div>
                        <h5 class="fw-bold">Fruits</h5>
                        <p class="text-muted">Organic & seasonal fruits</p>
                        <a href="#" class="btn btn-outline-success mt-3">Shop Now</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card text-center p-4 h-100">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-wheat fs-1 text-success"></i>
                        </div>
                        <h5 class="fw-bold">Grains & Cereals</h5>
                        <p class="text-muted">Whole grains & cereals</p>
                        <a href="#" class="btn btn-outline-success mt-3">Shop Now</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card text-center p-4 h-100">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-egg-fried fs-1 text-success"></i>
                        </div>
                        <h5 class="fw-bold">Dairy & Eggs</h5>
                        <p class="text-muted">Milk products & eggs</p>
                        <a href="#" class="btn btn-outline-success mt-3">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="products" class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Featured Products</h2>
                <a href="#" class="btn btn-success">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                <!-- Product Card 1 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card product-card h-100">
                        <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999" class="card-img-top" alt="Organic Tomatoes">
                        <div class="card-body">
                            <span class="badge badge-organic mb-2">Organic</span>
                            <h6 class="fw-bold">Organic Tomatoes</h6>
                            <p class="text-muted small mb-2">Green Valley Farm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-success">₹80/kg</span>
                                <button class="btn btn-sm btn-outline-success add-to-cart" 
                                    data-product-id="1" 
                                    data-product-name="Organic Tomatoes" 
                                    data-price="80"
                                    data-image="https://images.unsplash.com/photo-1540420773420-3366772f4999">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 2 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card product-card h-100">
                        <img src="https://images.unsplash.com/photo-1568702846914-96b305d2aaeb" class="card-img-top" alt="Kashmir Apples">
                        <div class="card-body">
                            <span class="badge bg-info text-white mb-2">Seasonal</span>
                            <h6 class="fw-bold">Kashmir Apples</h6>
                            <p class="text-muted small mb-2">Singh Farms</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-success">₹120/kg</span>
                                <button class="btn btn-sm btn-outline-success add-to-cart" 
                                    data-product-id="2" 
                                    data-product-name="Kashmir Apples" 
                                    data-price="120"
                                    data-image="https://images.unsplash.com/photo-1568702846914-96b305d2aaeb">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 3 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card product-card h-100">
                        <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c" class="card-img-top" alt="Organic Milk">
                        <div class="card-body">
                            <span class="badge badge-organic mb-2">Organic</span>
                            <h6 class="fw-bold">Organic Cow Milk</h6>
                            <p class="text-muted small mb-2">Gupta Dairy Farm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-success">₹60/liter</span>
                                <button class="btn btn-sm btn-outline-success add-to-cart" 
                                    data-product-id="3" 
                                    data-product-name="Organic Cow Milk" 
                                    data-price="60"
                                    data-image="https://images.unsplash.com/photo-1586201375761-83865001e31c">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Card 4 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card product-card h-100">
                        <img src="https://images.unsplash.com/photo-1518834103327-0d0b5c8b7d5c" class="card-img-top" alt="Basmati Rice">
                        <div class="card-body">
                            <span class="badge bg-primary text-white mb-2">Premium</span>
                            <h6 class="fw-bold">Basmati Rice</h6>
                            <p class="text-muted small mb-2">Punjab Agro</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-success">₹150/kg</span>
                                <button class="btn btn-sm btn-outline-success add-to-cart" 
                                    data-product-id="4" 
                                    data-product-name="Basmati Rice" 
                                    data-price="150"
                                    data-image="https://images.unsplash.com/photo-1518834103327-0d0b5c8b7d5c">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-5">
        <div class="container">
            <h2 class="fw-bold text-center mb-5">How AgriCommerce Works</h2>
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <div class="bg-success bg-opacity-10 p-4 rounded-circle mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-search fs-1 text-success"></i>
                    </div>
                    <h5 class="fw-bold">Browse Products</h5>
                    <p class="text-muted">Explore fresh products from verified farmers</p>
                </div>
                <div class="col-md-3">
                    <div class="bg-success bg-opacity-10 p-4 rounded-circle mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-cart-check fs-1 text-success"></i>
                    </div>
                    <h5 class="fw-bold">Add to Cart</h5>
                    <p class="text-muted">Select products and add to your shopping cart</p>
                </div>
                <div class="col-md-3">
                    <div class="bg-success bg-opacity-10 p-4 rounded-circle mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-credit-card fs-1 text-success"></i>
                    </div>
                    <h5 class="fw-bold">Secure Checkout</h5>
                    <p class="text-muted">Pay securely using multiple payment options</p>
                </div>
                <div class="col-md-3">
                    <div class="bg-success bg-opacity-10 p-4 rounded-circle mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-truck fs-1 text-success"></i>
                    </div>
                    <h5 class="fw-bold">Fast Delivery</h5>
                    <p class="text-muted">Get fresh products delivered to your doorstep</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Farmers -->
    <section id="farmers" class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Our Featured Farmers</h2>
                <a href="#" class="btn btn-outline-success">View All Farmers <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 text-center p-4">
                        <img src="https://ui-avatars.com/api/?name=Rajesh+Kumar&background=28a745&color=fff&size=80" alt="Rajesh Kumar" class="rounded-circle mx-auto mb-3" width="80" height="80">
                        <h5 class="fw-bold">Rajesh Kumar</h5>
                        <p class="text-success">Green Valley Farm</p>
                        <p class="text-muted small">Specializes in organic vegetables and seasonal fruits. Certified organic farmer since 2018.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <span class="badge bg-success">Vegetables</span>
                            <span class="badge bg-success">Fruits</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 text-center p-4">
                        <img src="https://ui-avatars.com/api/?name=Singh+Farms&background=fd7e14&color=fff&size=80" alt="Singh Farms" class="rounded-circle mx-auto mb-3" width="80" height="80">
                        <h5 class="fw-bold">Singh Farms</h5>
                        <p class="text-success">Punjab Agro</p>
                        <p class="text-muted small">Leading producer of basmati rice and wheat. Family-owned farm for 3 generations.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <span class="badge bg-success">Grains</span>
                            <span class="badge bg-success">Rice</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 text-center p-4">
                        <img src="https://ui-avatars.com/api/?name=Gupta+Dairy&background=0dcaf0&color=fff&size=80" alt="Gupta Dairy" class="rounded-circle mx-auto mb-3" width="80" height="80">
                        <h5 class="fw-bold">Gupta Dairy Farm</h5>
                        <p class="text-success">Happy Cow Farm</p>
                        <p class="text-muted small">Specializes in organic dairy products. Happy cows, happy milk!</p>
                        <div class="d-flex justify-content-center gap-2">
                            <span class="badge bg-success">Dairy</span>
                            <span class="badge bg-success">Organic</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-4">Stay Updated with Fresh Offers</h2>
                    <p class="text-muted mb-4">Subscribe to our newsletter and get the latest updates on new products and special offers.</p>
                    <div class="input-group mb-3 mx-auto" style="max-width: 500px;">
                        <input type="email" class="form-control" placeholder="Enter your email">
                        <button class="btn btn-success" type="button">Subscribe</button>
                    </div>
                    <p class="text-muted small">By subscribing, you agree to our Privacy Policy.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3">AgriCommerce</h5>
                    <p class="text-white-50">Connecting farmers directly with consumers for fresh, organic, and affordable agricultural products.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5 class="fw-bold mb-4">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.html" class="text-white-50 text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Products</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Farmers</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5 class="fw-bold mb-4">Categories</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Vegetables</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Fruits</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Grains</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Dairy</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Organic</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4 mb-4">
                    <h5 class="fw-bold mb-4">Contact Us</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-3"><i class="bi bi-geo-alt text-success me-2"></i>123 Farm Street, Agriculture City, IN 400001</li>
                        <li class="mb-3"><i class="bi bi-telephone text-success me-2"></i>+91 98765 43210</li>
                        <li class="mb-3"><i class="bi bi-envelope text-success me-2"></i>info@agricommerce.com</li>
                        <li><i class="bi bi-clock text-success me-2"></i>Mon-Sat: 9:00 AM - 8:00 PM</li>
                    </ul>
                </div>
            </div>
            <hr class="text-white-50 my-4">
            <div class="row">
                <div class="col-md-6">
                    <p class="text-white-50 mb-0">© 2024 AgriCommerce. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white-50 text-decoration-none me-3">Terms of Service</a>
                    <a href="#" class="text-white-50 text-decoration-none">Refund Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>
    <script>
        // Update cart count on load
        document.addEventListener('DOMContentLoaded', function() {
            const cartCount = localStorage.getItem('agriCommerceCart') ? JSON.parse(localStorage.getItem('agriCommerceCart')).reduce((a,b)=>a+b.quantity,0) : 0;
            document.querySelectorAll('.cart-count').forEach(el => el.textContent = cartCount);
        });
    </script>
</body>
</html>