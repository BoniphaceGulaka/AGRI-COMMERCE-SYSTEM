/**
 * Products Module
 * Handles product listing, search, filtering, and product detail page.
 */

const Products = {
    init: function() {
        this.bindEvents();
        this.loadFeaturedProducts();
    },

    bindEvents: function() {
        // Search form
        const searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', this.handleSearch.bind(this));
        }

        // Category filter
        const categoryFilter = document.getElementById('categoryFilter');
        if (categoryFilter) {
            categoryFilter.addEventListener('change', this.filterProducts.bind(this));
        }

        // Price range
        const priceRange = document.getElementById('priceRange');
        if (priceRange) {
            priceRange.addEventListener('input', this.updatePriceLabel.bind(this));
            priceRange.addEventListener('change', this.filterProducts.bind(this));
        }

        // Wishlist buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('.wishlist-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.wishlist-btn');
                this.toggleWishlist(btn.dataset.productId, btn);
            }
        });
    },

    handleSearch: function(e) {
        e.preventDefault();
        const query = e.target.querySelector('input[name="q"]').value;
        window.location.href = `search.php?q=${encodeURIComponent(query)}`;
    },

    filterProducts: function() {
        // Collect filter values
        const category = document.getElementById('categoryFilter')?.value;
        const minPrice = document.getElementById('minPrice')?.value || 0;
        const maxPrice = document.getElementById('maxPrice')?.value || 1000;
        const organic = document.getElementById('organicOnly')?.checked;

        // Build URL and redirect or AJAX
        let url = 'products.php?';
        if (category) url += `category=${category}&`;
        if (minPrice) url += `min=${minPrice}&`;
        if (maxPrice) url += `max=${maxPrice}&`;
        if (organic) url += `organic=1&`;
        window.location.href = url.slice(0, -1);
    },

    updatePriceLabel: function(e) {
        const label = document.getElementById('priceLabel');
        if (label) {
            label.textContent = `₹${e.target.value}`;
        }
    },

    loadFeaturedProducts: function() {
        // This would normally fetch from API
        console.log('Featured products loaded');
    },

    toggleWishlist: function(productId, btn) {
        let wishlist = JSON.parse(localStorage.getItem('agriCommerceWishlist') || '[]');
        const index = wishlist.indexOf(productId);
        if (index === -1) {
            wishlist.push(productId);
            btn.classList.add('active');
            btn.innerHTML = '<i class="bi bi-heart-fill"></i>';
            showNotification('Added to wishlist', 'success');
        } else {
            wishlist.splice(index, 1);
            btn.classList.remove('active');
            btn.innerHTML = '<i class="bi bi-heart"></i>';
            showNotification('Removed from wishlist', 'info');
        }
        localStorage.setItem('agriCommerceWishlist', JSON.stringify(wishlist));
    }
};

window.Products = Products;