    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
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
                        <li class="mb-2"><a href="/agri-commerce-system/public/index.php" class="text-white-50 text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="/agri-commerce-system/public/products.php" class="text-white-50 text-decoration-none">Products</a></li>
                        <li class="mb-2"><a href="/agri-commerce-system/public/farmers.php" class="text-white-50 text-decoration-none">Farmers</a></li>
                        <li class="mb-2"><a href="/agri-commerce-system/public/about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="/agri-commerce-system/public/contact.php" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5 class="fw-bold mb-4">Categories</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/agri-commerce-system/public/category.php?slug=vegetables" class="text-white-50 text-decoration-none">Vegetables</a></li>
                        <li class="mb-2"><a href="/agri-commerce-system/public/category.php?slug=fruits" class="text-white-50 text-decoration-none">Fruits</a></li>
                        <li class="mb-2"><a href="/agri-commerce-system/public/category.php?slug=grains" class="text-white-50 text-decoration-none">Grains</a></li>
                        <li class="mb-2"><a href="/agri-commerce-system/public/category.php?slug=dairy" class="text-white-50 text-decoration-none">Dairy</a></li>
                        <li class="mb-2"><a href="/agri-commerce-system/public/category.php?slug=organic" class="text-white-50 text-decoration-none">Organic</a></li>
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
                    <p class="text-white-50 mb-0">© <?php echo date('Y'); ?> AgriCommerce. All rights reserved.</p>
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
    <script src="/agri-commerce-system/assets/js/main.js"></script>
    <!-- Page-specific JS -->
    <?php if (isset($pageScripts)): ?>
        <?php foreach ($pageScripts as $script): ?>
            <script src="<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>