/**
 * Casino Website - Main JavaScript
 * Professional online casino platform
 */

class CasinoApp {
    constructor() {
        this.isLoading = true;
        this.currentUser = null;
        this.notifications = [];
        this.init();
    }

    init() {
        this.hideLoadingScreen();
        this.setupEventListeners();
        this.initializeAnimations();
        this.setupNotifications();
        this.checkUserSession();
    }

    hideLoadingScreen() {
        setTimeout(() => {
            const loadingScreen = document.getElementById('loading-screen');
            if (loadingScreen) {
                loadingScreen.style.opacity = '0';
                setTimeout(() => {
                    loadingScreen.style.display = 'none';
                    this.isLoading = false;
                }, 500);
            }
        }, 2000);
    }

    setupEventListeners() {
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Mobile menu toggle
        const navbarToggler = document.querySelector('.navbar-toggler');
        const navbarCollapse = document.querySelector('.navbar-collapse');
        
        if (navbarToggler && navbarCollapse) {
            navbarToggler.addEventListener('click', () => {
                navbarCollapse.classList.toggle('show');
            });
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.navbar') && navbarCollapse) {
                navbarCollapse.classList.remove('show');
            }
        });

        // Parallax effect for hero section
        window.addEventListener('scroll', () => {
            this.handleParallax();
        });

        // Form validation
        this.setupFormValidation();
        
        // Game click handlers
        this.setupGameClickHandlers();
    }

    initializeAnimations() {
        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.game-card, .feature-card, .card').forEach(el => {
            observer.observe(el);
        });

        // Counter animation for statistics
        this.animateCounters();
    }

    handleParallax() {
        const scrolled = window.pageYOffset;
        const parallaxElements = document.querySelectorAll('.parallax');
        
        parallaxElements.forEach(element => {
            const speed = element.dataset.speed || 0.5;
            const yPos = -(scrolled * speed);
            element.style.transform = `translateY(${yPos}px)`;
        });
    }

    setupFormValidation() {
        // Registration form validation
        const registerForm = document.querySelector('form[action*="register"]');
        if (registerForm) {
            registerForm.addEventListener('submit', (e) => {
                if (!this.validateRegistrationForm(registerForm)) {
                    e.preventDefault();
                }
            });
        }

        // Login form validation
        const loginForm = document.querySelector('form[action*="login"]');
        if (loginForm) {
            loginForm.addEventListener('submit', (e) => {
                if (!this.validateLoginForm(loginForm)) {
                    e.preventDefault();
                }
            });
        }
    }
    
    setupGameClickHandlers() {
        // Add click handlers to all game items
        const gameItems = document.querySelectorAll('.game-item');
        gameItems.forEach(gameItem => {
            gameItem.addEventListener('click', (e) => {
                // Don't trigger if clicking on the play button specifically
                if (e.target.closest('.play-button')) {
                    return;
                }
                
                const gameType = gameItem.getAttribute('data-game');
                if (gameType) {
                    this.enterGame(gameType);
                }
            });
        });
        
        // Add click handlers to play buttons
        const playButtons = document.querySelectorAll('.play-button');
        playButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.stopPropagation(); // Prevent triggering the game item click
                const gameItem = button.closest('.game-item');
                const gameType = gameItem.getAttribute('data-game');
                if (gameType) {
                    this.enterGame(gameType);
                }
            });
        });
    }

    validateRegistrationForm(form) {
        const username = form.querySelector('input[name="username"]');
        const email = form.querySelector('input[name="email"]');
        const password = form.querySelector('input[name="password"]');
        const confirmPassword = form.querySelector('input[name="confirm_password"]');

        let isValid = true;

        // Username validation
        if (username && (username.value.length < 3 || username.value.length > 20)) {
            this.showFieldError(username, 'Username must be 3-20 characters');
            isValid = false;
        } else {
            this.clearFieldError(username);
        }

        // Email validation
        if (email && !this.isValidEmail(email.value)) {
            this.showFieldError(email, 'Please enter a valid email address');
            isValid = false;
        } else {
            this.clearFieldError(email);
        }

        // Password validation
        if (password && password.value.length < 6) {
            this.showFieldError(password, 'Password must be at least 6 characters');
            isValid = false;
        } else {
            this.clearFieldError(password);
        }

        // Confirm password validation
        if (confirmPassword && password && confirmPassword.value !== password.value) {
            this.showFieldError(confirmPassword, 'Passwords do not match');
            isValid = false;
        } else {
            this.clearFieldError(confirmPassword);
        }

        return isValid;
    }

    validateLoginForm(form) {
        const username = form.querySelector('input[name="username"]');
        const password = form.querySelector('input[name="password"]');

        let isValid = true;

        if (username && !username.value.trim()) {
            this.showFieldError(username, 'Username is required');
            isValid = false;
        } else {
            this.clearFieldError(username);
        }

        if (password && !password.value.trim()) {
            this.showFieldError(password, 'Password is required');
            isValid = false;
        } else {
            this.clearFieldError(password);
        }

        return isValid;
    }

    showFieldError(field, message) {
        this.clearFieldError(field);
        
        field.classList.add('is-invalid');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }

    clearFieldError(field) {
        field.classList.remove('is-invalid');
        const errorDiv = field.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    animateCounters() {
        const counters = document.querySelectorAll('.counter');
        
        counters.forEach(counter => {
            const target = parseInt(counter.dataset.target);
            const duration = 2000; // 2 seconds
            const step = target / (duration / 16); // 60fps
            let current = 0;

            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };

            updateCounter();
        });
    }

    setupNotifications() {
        // Create notification container
        const notificationContainer = document.createElement('div');
        notificationContainer.id = 'notification-container';
        notificationContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        `;
        document.body.appendChild(notificationContainer);
    }

    showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} notification`;
        notification.style.cssText = `
            margin-bottom: 10px;
            animation: slideInRight 0.3s ease;
            backdrop-filter: blur(10px);
        `;
        
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${this.getNotificationIcon(type)} me-2"></i>
                <span>${message}</span>
                <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        const container = document.getElementById('notification-container');
        container.appendChild(notification);

        // Auto remove after duration
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }
        }, duration);
    }

    getNotificationIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-triangle',
            warning: 'exclamation-circle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    checkUserSession() {
        // Check if user is logged in by making an AJAX request
        fetch('api/check-session.php')
            .then(response => response.json())
            .then(data => {
                if (data.logged_in) {
                    this.currentUser = data.user;
                    this.updateUserInterface();
                }
            })
            .catch(error => {
                console.log('Session check failed:', error);
            });
    }

    updateUserInterface() {
        if (this.currentUser) {
            // Update balance display
            const balanceElements = document.querySelectorAll('.user-balance');
            balanceElements.forEach(element => {
                element.textContent = parseFloat(this.currentUser.balance).toFixed(8) + ' BTC';
            });

            // Update username display
            const usernameElements = document.querySelectorAll('.user-username');
            usernameElements.forEach(element => {
                element.textContent = this.currentUser.username;
            });
        }
    }

    // Game-related methods
    enterGame(gameType) {
        // Check if user is logged in by looking for session data
        const isLoggedIn = document.querySelector('.user-menu') !== null;
        
        if (!isLoggedIn) {
            this.showNotification('Please log in to play games', 'warning');
            // Redirect to login page
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 1500);
            return;
        }

        // Show loading
        this.showNotification('Loading game...', 'info');

        // Redirect to game
        setTimeout(() => {
            window.location.href = `games/${gameType}.php`;
        }, 1000);
    }

    // Wallet methods
    async deposit(amount, cryptoType) {
        try {
            const response = await fetch('api/deposit.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    amount: amount,
                    crypto_type: cryptoType
                })
            });

            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Deposit request created successfully', 'success');
                return data;
            } else {
                this.showNotification(data.message, 'error');
                return null;
            }
        } catch (error) {
            this.showNotification('Deposit failed. Please try again.', 'error');
            return null;
        }
    }

    async withdraw(amount, address) {
        try {
            const response = await fetch('api/withdraw.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    amount: amount,
                    address: address
                })
            });

            const data = await response.json();
            
            if (data.success) {
                this.showNotification('Withdrawal request submitted', 'success');
                return data;
            } else {
                this.showNotification(data.message, 'error');
                return null;
            }
        } catch (error) {
            this.showNotification('Withdrawal failed. Please try again.', 'error');
            return null;
        }
    }
}

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.casinoApp = new CasinoApp();
});

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .notification {
        border: none;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
    }

    .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
`;
document.head.appendChild(style);

// Global utility functions
window.showNotification = (message, type, duration) => {
    if (window.casinoApp) {
        window.casinoApp.showNotification(message, type, duration);
    }
};

window.enterGame = (gameType) => {
    if (window.casinoApp) {
        window.casinoApp.enterGame(gameType);
    }
}; 