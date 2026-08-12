/**
 * Authentication Module
 * Handles login, registration, logout, and session checks.
 */

const Auth = {
    init: function() {
        this.bindEvents();
        this.checkAuthStatus();
    },

    bindEvents: function() {
        // Login form
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', this.handleLogin.bind(this));
        }

        // Register form
        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', this.handleRegister.bind(this));
        }

        // Logout button
        document.querySelectorAll('.logout-btn').forEach(btn => {
            btn.addEventListener('click', this.handleLogout.bind(this));
        });
    },

    handleLogin: async function(e) {
        e.preventDefault();
        const form = e.target;
        const email = form.querySelector('[name="email"]').value;
        const password = form.querySelector('[name="password"]').value;

        // Client-side validation
        if (!email || !password) {
            showNotification('Please fill all fields', 'warning');
            return;
        }

        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Logging in...';
        submitBtn.disabled = true;

        // Simulate API call – replace with actual fetch
        setTimeout(() => {
            // Mock success
            localStorage.setItem('auth_token', 'mock_jwt_token');
            localStorage.setItem('user', JSON.stringify({ name: 'John Buyer', email, role: 'buyer' }));
            showNotification('Login successful! Redirecting...', 'success');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            window.location.href = 'dashboard.php';
        }, 1500);
    },

    handleRegister: async function(e) {
        e.preventDefault();
        const form = e.target;
        // ... similar implementation
    },

    handleLogout: function(e) {
        e.preventDefault();
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user');
        showNotification('Logged out successfully', 'info');
        window.location.href = 'login.php';
    },

    checkAuthStatus: function() {
        // Check if user is logged in and update UI
        const token = localStorage.getItem('auth_token');
        const user = JSON.parse(localStorage.getItem('user') || 'null');
        
        // Update navbar user display
        const userMenu = document.querySelector('.user-menu');
        if (userMenu && token && user) {
            const avatar = userMenu.querySelector('img');
            if (avatar) avatar.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=28a745&color=fff`;
            const nameSpan = userMenu.querySelector('.user-name');
            if (nameSpan) nameSpan.textContent = user.name;
        }
    },

    getUser: function() {
        return JSON.parse(localStorage.getItem('user') || 'null');
    },

    isAuthenticated: function() {
        return !!localStorage.getItem('auth_token');
    }
};

window.Auth = Auth;