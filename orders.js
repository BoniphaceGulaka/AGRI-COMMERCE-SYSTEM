/**
 * Orders Module
 * Handles order placement, tracking, history, and reviews.
 */

const Orders = {
    init: function() {
        this.bindEvents();
        this.loadOrders();
    },

    bindEvents: function() {
        // Place order button
        const placeOrderBtn = document.getElementById('placeOrderBtn');
        if (placeOrderBtn) {
            placeOrderBtn.addEventListener('click', this.placeOrder.bind(this));
        }

        // Cancel order buttons
        document.querySelectorAll('.cancel-order').forEach(btn => {
            btn.addEventListener('click', this.cancelOrder.bind(this));
        });

        // Review form
        const reviewForm = document.getElementById('reviewForm');
        if (reviewForm) {
            reviewForm.addEventListener('submit', this.submitReview.bind(this));
        }
    },

    placeOrder: function(e) {
        e.preventDefault();
        const btn = e.target;
        const orderData = {
            cart: Cart.items,
            address: document.querySelector('input[name="address"]:checked')?.value,
            payment: document.querySelector('input[name="payment"]:checked')?.value,
            notes: document.getElementById('orderNotes')?.value
        };

        if (!orderData.cart || orderData.cart.length === 0) {
            showNotification('Your cart is empty', 'error');
            return;
        }

        if (!orderData.address) {
            showNotification('Please select a delivery address', 'warning');
            return;
        }

        // Show loading
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
        btn.disabled = true;

        // Simulate API call
        setTimeout(() => {
            // Generate order number
            const orderNumber = 'ORD-' + Date.now();
            
            // Clear cart
            Cart.clearCart();
            
            showNotification(`Order #${orderNumber} placed successfully!`, 'success');
            
            // Redirect to order confirmation
            window.location.href = `order-confirmation.php?order=${orderNumber}`;
        }, 2000);
    },

    cancelOrder: function(e) {
        e.preventDefault();
        const orderId = e.target.dataset.orderId;
        if (confirm('Are you sure you want to cancel this order?')) {
            // API call to cancel order
            showNotification('Order cancelled', 'info');
            e.target.closest('.order-card').remove();
        }
    },

    loadOrders: function() {
        // This would fetch orders from API
        console.log('Orders loaded');
    },

    submitReview: function(e) {
        e.preventDefault();
        const form = e.target;
        const rating = form.querySelector('input[name="rating"]:checked')?.value;
        const title = form.querySelector('[name="review_title"]')?.value;
        const comment = form.querySelector('[name="review_comment"]')?.value;

        if (!rating) {
            showNotification('Please select a rating', 'warning');
            return;
        }

        // Submit review
        showNotification('Thank you for your review!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('reviewModal')).hide();
    },

    trackOrder: function(orderId) {
        // Fetch tracking status
        console.log('Tracking order:', orderId);
    }
};

window.Orders = Orders;