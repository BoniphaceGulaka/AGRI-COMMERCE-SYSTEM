/**
 * AgriCommerce Main JavaScript
 * Handles global functionality: cart, notifications, form validation, etc.
 */

// =========== Global Variables ===========
const AgriCommerce = {
    cart: [],
    wishlist: [],
    user: null,
    config: {
        currency: '₹',
        taxRate: 0.05,
        shippingFee: 50,
        freeShippingThreshold: 500
    }
};

// =========== Initialize on DOM Load ===========
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
    loadWishlist();
    updateCartCount();
    initQuantityControls();
    initAddToCart();
    initRemoveFromCart();
    initClearCart();
    initPromoCode();
    initCheckout();
    initPasswordToggle();
    initFormValidation();
    initNotifications();
});

// =========== Cart Management ===========
function loadCart() {
    const savedCart = localStorage.getItem('agriCommerceCart');
    AgriCommerce.cart = savedCart ? JSON.parse(savedCart) : [];
}

function saveCart() {
    localStorage.setItem('agriCommerceCart', JSON.stringify(AgriCommerce.cart));
    updateCartCount();
}

function updateCartCount() {
    const count = AgriCommerce.cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll('.cart-count').forEach(el => {
        el.textContent = count;
        el.classList.toggle('d-none', count === 0);
    });
}

function addToCart(productId, productName, price, quantity = 1, image = '') {
    const existing = AgriCommerce.cart.find(item => item.id === productId);
    if (existing) {
        existing.quantity += quantity;
    } else {
        AgriCommerce.cart.push({
            id: productId,
            name: productName,
            price: price,
            quantity: quantity,
            image: image
        });
    }
    saveCart();
    showNotification(`${productName} added to cart!`, 'success');
    renderCartPage(); // if on cart page
}

function removeFromCart(productId) {
    AgriCommerce.cart = AgriCommerce.cart.filter(item => item.id !== productId);
    saveCart();
    showNotification('Item removed from cart', 'info');
    renderCartPage();
}

function updateCartQuantity(productId, quantity) {
    const item = AgriCommerce.cart.find(item => item.id === productId);
    if (item) {
        if (quantity < 1) {
            removeFromCart(productId);
        } else {
            item.quantity = quantity;
            saveCart();
            renderCartPage();
        }
    }
}

function clearCart() {
    AgriCommerce.cart = [];
    saveCart();
    showNotification('Cart cleared', 'info');
    renderCartPage();
}

function getCartSubtotal() {
    return AgriCommerce.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
}

// =========== Wishlist ===========
function loadWishlist() {
    const saved = localStorage.getItem('agriCommerceWishlist');
    AgriCommerce.wishlist = saved ? JSON.parse(saved) : [];
}

function toggleWishlist(productId, button) {
    const index = AgriCommerce.wishlist.indexOf(productId);
    if (index === -1) {
        AgriCommerce.wishlist.push(productId);
        button.classList.add('active');
        button.innerHTML = button.innerHTML.replace('bi-heart', 'bi-heart-fill');
        showNotification('Added to wishlist', 'success');
    } else {
        AgriCommerce.wishlist.splice(index, 1);
        button.classList.remove('active');
        button.innerHTML = button.innerHTML.replace('bi-heart-fill', 'bi-heart');
        showNotification('Removed from wishlist', 'info');
    }
    localStorage.setItem('agriCommerceWishlist', JSON.stringify(AgriCommerce.wishlist));
}

// =========== UI Helpers ===========
function showNotification(message, type = 'info', duration = 3000) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="bi ${getIcon(type)}"></i>
        <span>${message}</span>
        <button type="button" class="btn-close btn-close-white" onclick="this.parentElement.remove()"></button>
    `;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), duration);
}

function getIcon(type) {
    const icons = {
        success: 'bi-check-circle-fill',
        error: 'bi-x-circle-fill',
        warning: 'bi-exclamation-triangle-fill',
        info: 'bi-info-circle-fill'
    };
    return icons[type] || 'bi-info-circle-fill';
}

function formatCurrency(amount) {
    return AgriCommerce.config.currency + amount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

// =========== Cart Page Rendering ===========
function renderCartPage() {
    const cartContainer = document.querySelector('#cart-items');
    const emptyCart = document.querySelector('#empty-cart');
    const subtotalEl = document.querySelector('#subtotal');
    const shippingEl = document.querySelector('#shipping');
    const taxEl = document.querySelector('#tax');
    const totalEl = document.querySelector('#total');
    const discountEl = document.querySelector('#discount');

    if (!cartContainer) return;

    if (AgriCommerce.cart.length === 0) {
        if (emptyCart) emptyCart.classList.remove('d-none');
        if (cartContainer) cartContainer.classList.add('d-none');
        return;
    }

    if (emptyCart) emptyCart.classList.add('d-none');
    if (cartContainer) {
        cartContainer.classList.remove('d-none');
        cartContainer.innerHTML = AgriCommerce.cart.map(item => `
            <div class="cart-item" data-id="${item.id}">
                <div class="row align-items-center">
                    <div class="col-md-2 col-4">
                        <img src="${item.image || 'https://via.placeholder.com/100'}" alt="${item.name}" class="product-img-sm">
                    </div>
                    <div class="col-md-4 col-8">
                        <h6 class="fw-bold mb-1">${item.name}</h6>
                        <p class="text-muted small mb-2">Price: ${formatCurrency(item.price)}</p>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="input-group">
                            <button class="btn btn-outline-secondary quantity-minus" type="button">-</button>
                            <input type="number" class="form-control quantity-input" value="${item.quantity}" min="1" max="10">
                            <button class="btn btn-outline-secondary quantity-plus" type="button">+</button>
                        </div>
                    </div>
                    <div class="col-md-2 col-4 text-center">
                        <span class="fw-bold">${formatCurrency(item.price * item.quantity)}</span>
                    </div>
                    <div class="col-md-1 col-2 text-end">
                        <button class="btn btn-link text-danger remove-item"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    // Update summary
    const subtotal = getCartSubtotal();
    const shipping = subtotal > AgriCommerce.config.freeShippingThreshold ? 0 : AgriCommerce.config.shippingFee;
    const tax = subtotal * AgriCommerce.config.taxRate;
    const discount = 0; // could be from promo
    const total = subtotal + shipping + tax - discount;

    if (subtotalEl) subtotalEl.textContent = formatCurrency(subtotal);
    if (shippingEl) shippingEl.textContent = formatCurrency(shipping);
    if (taxEl) taxEl.textContent = formatCurrency(tax);
    if (discountEl) discountEl.textContent = `-${formatCurrency(discount)}`;
    if (totalEl) totalEl.textContent = formatCurrency(total);

    // Re-attach event listeners
    initQuantityControls();
    initRemoveFromCart();
}

// =========== Event Initializers ===========
function initAddToCart() {
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.productId;
            const name = this.dataset.productName;
            const price = parseFloat(this.dataset.price);
            const image = this.dataset.image || '';
            addToCart(id, name, price, 1, image);
        });
    });
}

function initRemoveFromCart() {
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function() {
            const cartItem = this.closest('.cart-item');
            const id = cartItem.dataset.id;
            removeFromCart(id);
        });
    });
}

function initQuantityControls() {
    document.querySelectorAll('.quantity-minus').forEach(btn => {
        btn.removeEventListener('click', handleQuantityMinus);
        btn.addEventListener('click', handleQuantityMinus);
    });
    document.querySelectorAll('.quantity-plus').forEach(btn => {
        btn.removeEventListener('click', handleQuantityPlus);
        btn.addEventListener('click', handleQuantityPlus);
    });
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.removeEventListener('change', handleQuantityChange);
        input.addEventListener('change', handleQuantityChange);
    });
}

function handleQuantityMinus(e) {
    const input = this.nextElementSibling;
    let val = parseInt(input.value);
    if (val > 1) {
        input.value = val - 1;
        updateCartQuantity(this.closest('.cart-item').dataset.id, input.value);
    }
}

function handleQuantityPlus(e) {
    const input = this.previousElementSibling;
    let val = parseInt(input.value);
    if (val < 10) {
        input.value = val + 1;
        updateCartQuantity(this.closest('.cart-item').dataset.id, input.value);
    }
}

function handleQuantityChange(e) {
    const input = e.target;
    let val = parseInt(input.value);
    if (val < 1) input.value = 1;
    if (val > 10) input.value = 10;
    updateCartQuantity(this.closest('.cart-item').dataset.id, input.value);
}

function initClearCart() {
    const btn = document.querySelector('#clear-cart');
    if (btn) {
        btn.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear your cart?')) {
                clearCart();
            }
        });
    }
}

function initPromoCode() {
    const applyBtn = document.querySelector('#applyPromo');
    if (applyBtn) {
        applyBtn.addEventListener('click', function() {
            const code = document.querySelector('#promoCode').value;
            if (code === 'FRESH20') {
                showNotification('Promo code applied! 20% discount', 'success');
            } else if (code === 'FARMER10') {
                showNotification('Promo code applied! 10% discount', 'success');
            } else {
                showNotification('Invalid promo code', 'error');
            }
        });
    }
}

function initCheckout() {
    const placeOrderBtn = document.querySelector('#placeOrderBtn');
    if (placeOrderBtn) {
        placeOrderBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const terms = document.querySelector('#termsCheck');
            if (!terms || !terms.checked) {
                showNotification('Please agree to the Terms & Conditions', 'error');
                return;
            }
            // Simulate order placement
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
            this.disabled = true;
            setTimeout(() => {
                window.location.href = 'orders.html';
            }, 2000);
        });
    }
}

function initPasswordToggle() {
    document.querySelectorAll('.password-toggle').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.closest('.input-group').querySelector('input');
            const type = input.type === 'password' ? 'text' : 'password';
            const icon = this.querySelector('i');
            input.type = type;
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        });
    });
}

function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                showNotification('Please fill all required fields correctly', 'warning');
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const required = form.querySelectorAll('[required]');
    required.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
            // Email validation
            if (field.type === 'email') {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!re.test(field.value)) {
                    field.classList.add('is-invalid');
                    isValid = false;
                }
            }
            // Password validation
            if (field.type === 'password' && field.id === 'password' && field.value.length < 6) {
                field.classList.add('is-invalid');
                isValid = false;
            }
        }
    });
    // Confirm password
    const pwd = form.querySelector('#password');
    const confirm = form.querySelector('#confirmPassword');
    if (pwd && confirm && pwd.value !== confirm.value) {
        confirm.classList.add('is-invalid');
        isValid = false;
    }
    return isValid;
}

function initNotifications() {
    // Dummy notifications for demo
    if (window.location.pathname.includes('farmer-dashboard')) {
        setTimeout(() => showNotification('New order received!', 'info'), 1000);
    }
}


updates



/**
 * AgriCommerce Main Application
 * Orchestrator for all modules.
 */

// Global namespace
window.AgriCommerce = window.AgriCommerce || {};

// Import modules (assuming they are loaded before main.js)
// In production, bundle these files or use ES6 modules.

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all modules
    if (window.Auth) Auth.init();
    if (window.Cart) Cart.init();
    if (window.Products) Products.init();
    if (window.Orders) Orders.init();
    
    // Global utility functions
    window.showNotification = function(message, type = 'info', duration = 3000) {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <i class="bi ${getIcon(type)}"></i>
            <span>${message}</span>
            <button type="button" class="btn-close btn-close-white" onclick="this.parentElement.remove()"></button>
        `;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), duration);
    };

    function getIcon(type) {
        const icons = {
            success: 'bi-check-circle-fill',
            error: 'bi-x-circle-fill',
            warning: 'bi-exclamation-triangle-fill',
            info: 'bi-info-circle-fill'
        };
        return icons[type] || 'bi-info-circle-fill';
    }

    // Format currency
    window.formatCurrency = function(amount) {
        return '₹' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    };
});