/**
 * Cart Module
 * Manages shopping cart using localStorage.
 */

const Cart = {
    items: [],

    init: function() {
        this.loadCart();
        this.bindEvents();
        this.updateCartCount();
        if (document.getElementById('cart-items')) {
            this.renderCartPage();
        }
    },

    loadCart: function() {
        const saved = localStorage.getItem('agriCommerceCart');
        this.items = saved ? JSON.parse(saved) : [];
    },

    saveCart: function() {
        localStorage.setItem('agriCommerceCart', JSON.stringify(this.items));
        this.updateCartCount();
    },

    addItem: function(product) {
        const existing = this.items.find(item => item.id === product.id);
        if (existing) {
            existing.quantity += product.quantity || 1;
        } else {
            this.items.push({
                id: product.id,
                name: product.name,
                price: product.price,
                quantity: product.quantity || 1,
                image: product.image || '',
                farmer: product.farmer || ''
            });
        }
        this.saveCart();
        showNotification(`${product.name} added to cart`, 'success');
    },

    removeItem: function(productId) {
        this.items = this.items.filter(item => item.id !== productId);
        this.saveCart();
        showNotification('Item removed from cart', 'info');
        this.renderCartPage();
    },

    updateQuantity: function(productId, quantity) {
        const item = this.items.find(item => item.id === productId);
        if (item) {
            if (quantity < 1) {
                this.removeItem(productId);
            } else {
                item.quantity = quantity;
                this.saveCart();
                this.renderCartPage();
            }
        }
    },

    clearCart: function() {
        this.items = [];
        this.saveCart();
        showNotification('Cart cleared', 'info');
        this.renderCartPage();
    },

    getSubtotal: function() {
        return this.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    },

    getItemCount: function() {
        return this.items.reduce((sum, item) => sum + item.quantity, 0);
    },

    updateCartCount: function() {
        const count = this.getItemCount();
        document.querySelectorAll('.cart-count').forEach(el => {
            el.textContent = count;
            el.classList.toggle('d-none', count === 0);
        });
    },

    renderCartPage: function() {
        const container = document.getElementById('cart-items');
        const emptyEl = document.getElementById('empty-cart');
        if (!container) return;

        if (this.items.length === 0) {
            if (emptyEl) emptyEl.classList.remove('d-none');
            container.classList.add('d-none');
            this.updateSummary(0, 0, 0, 0);
            return;
        }

        if (emptyEl) emptyEl.classList.add('d-none');
        container.classList.remove('d-none');
        
        let html = '';
        this.items.forEach(item => {
            html += `
                <div class="cart-item" data-id="${item.id}">
                    <div class="row align-items-center">
                        <div class="col-md-2 col-4">
                            <img src="${item.image || 'https://via.placeholder.com/100'}" alt="${item.name}" class="product-img-sm">
                        </div>
                        <div class="col-md-4 col-8">
                            <h6 class="fw-bold mb-1">${item.name}</h6>
                            <p class="text-muted small mb-2">${item.farmer || ''}</p>
                            <span class="fw-bold text-success">${formatCurrency(item.price)}</span>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="input-group">
                                <button class="btn btn-outline-secondary quantity-minus">-</button>
                                <input type="number" class="form-control quantity-input" value="${item.quantity}" min="1" max="10">
                                <button class="btn btn-outline-secondary quantity-plus">+</button>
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
            `;
        });
        container.innerHTML = html;

        this.bindCartEvents();
        this.updateSummary();
    },

    bindEvents: function() {
        document.addEventListener('click', (e) => {
            // Add to cart buttons
            if (e.target.closest('.add-to-cart')) {
                const btn = e.target.closest('.add-to-cart');
                this.addItem({
                    id: btn.dataset.productId,
                    name: btn.dataset.productName,
                    price: parseFloat(btn.dataset.price),
                    image: btn.dataset.image,
                    farmer: btn.dataset.farmer
                });
            }
        });

        // Clear cart button
        const clearBtn = document.getElementById('clear-cart');
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                if (confirm('Clear your cart?')) {
                    this.clearCart();
                }
            });
        }

        // Promo code
        const applyPromo = document.getElementById('applyPromo');
        if (applyPromo) {
            applyPromo.addEventListener('click', this.applyPromo.bind(this));
        }
    },

    bindCartEvents: function() {
        // Quantity minus
        document.querySelectorAll('.quantity-minus').forEach(btn => {
            btn.removeEventListener('click', this.handleQuantityMinus);
            btn.addEventListener('click', this.handleQuantityMinus.bind(this));
        });
        // Quantity plus
        document.querySelectorAll('.quantity-plus').forEach(btn => {
            btn.removeEventListener('click', this.handleQuantityPlus);
            btn.addEventListener('click', this.handleQuantityPlus.bind(this));
        });
        // Quantity input change
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.removeEventListener('change', this.handleQuantityChange);
            input.addEventListener('change', this.handleQuantityChange.bind(this));
        });
        // Remove buttons
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.removeEventListener('click', this.handleRemove);
            btn.addEventListener('click', this.handleRemove.bind(this));
        });
    },

    handleQuantityMinus: function(e) {
        const input = e.target.closest('.cart-item').querySelector('.quantity-input');
        let val = parseInt(input.value);
        if (val > 1) {
            input.value = val - 1;
            this.updateQuantity(e.target.closest('.cart-item').dataset.id, input.value);
        }
    },

    handleQuantityPlus: function(e) {
        const input = e.target.closest('.cart-item').querySelector('.quantity-input');
        let val = parseInt(input.value);
        if (val < 10) {
            input.value = val + 1;
            this.updateQuantity(e.target.closest('.cart-item').dataset.id, input.value);
        }
    },

    handleQuantityChange: function(e) {
        const input = e.target;
        let val = parseInt(input.value);
        if (val < 1) input.value = 1;
        if (val > 10) input.value = 10;
        this.updateQuantity(e.target.closest('.cart-item').dataset.id, parseInt(input.value));
    },

    handleRemove: function(e) {
        const id = e.target.closest('.cart-item').dataset.id;
        this.removeItem(id);
    },

    applyPromo: function() {
        const code = document.getElementById('promoCode').value;
        if (code === 'FRESH20') {
            showNotification('Promo applied! 20% discount', 'success');
            // Apply discount logic
        } else if (code === 'FARMER10') {
            showNotification('Promo applied! 10% discount', 'success');
        } else {
            showNotification('Invalid promo code', 'error');
        }
    },

    updateSummary: function() {
        const subtotal = this.getSubtotal();
        const shipping = subtotal > 500 ? 0 : 50;
        const tax = subtotal * 0.05;
        const discount = 0; // from promo
        const total = subtotal + shipping + tax - discount;

        const subtotalEl = document.getElementById('subtotal');
        const shippingEl = document.getElementById('shipping');
        const taxEl = document.getElementById('tax');
        const discountEl = document.getElementById('discount');
        const totalEl = document.getElementById('total');

        if (subtotalEl) subtotalEl.textContent = formatCurrency(subtotal);
        if (shippingEl) shippingEl.textContent = formatCurrency(shipping);
        if (taxEl) taxEl.textContent = formatCurrency(tax);
        if (discountEl) discountEl.textContent = `-${formatCurrency(discount)}`;
        if (totalEl) totalEl.textContent = formatCurrency(total);
    }
};

window.Cart = Cart;