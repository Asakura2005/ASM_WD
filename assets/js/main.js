// Main JavaScript for Hung Ban Do E-commerce
console.log('main.js loaded');

document.addEventListener('DOMContentLoaded', function () {

    // Add to cart functionality
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function () {
            console.log('Add to cart button clicked!');
            const productId = this.getAttribute('data-product-id');
            addToCart(productId);
        });
    });

    // Quantity update buttons
    const quantityButtons = document.querySelectorAll('.quantity-btn');
    quantityButtons.forEach(button => {
        button.addEventListener('click', function () {
            const action = this.getAttribute('data-action');
            const cartItemId = this.getAttribute('data-cart-id');
            const quantityInput = this.parentElement.querySelector('.quantity-input');

            let currentQuantity = parseInt(quantityInput.value);

            if (action === 'increase') {
                currentQuantity++;
            } else if (action === 'decrease' && currentQuantity > 1) {
                currentQuantity--;
            }

            quantityInput.value = currentQuantity;
            updateCartQuantity(cartItemId, currentQuantity);
        });
    });

    const removeCartButtons = document.querySelectorAll('.remove-from-cart');
    removeCartButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const cartItemId = this.getAttribute('data-cart-id');
            if (confirm('Are you sure you want to remove this item?')) {
                removeCartItem(cartItemId);
            }
        });
    });
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const cardDetailsDiv = document.getElementById('card-details');
    const bankTransferDetailsDiv = document.getElementById('bank-transfer-details');
    const bankTransferPaidButton = document.getElementById('bank-transfer-paid-button');
    const paymentStatusMessage = document.getElementById('payment-status-message');
    const checkoutForm = document.querySelector('form[action="checkout.php"]');

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            if (cardDetailsDiv) {
                cardDetailsDiv.style.display = this.value === 'card' ? 'block' : 'none';
            }
            if (bankTransferDetailsDiv) {
                bankTransferDetailsDiv.style.display = this.value === 'bank_transfer' ? 'block' : 'none';
            }
        });
    });

    // Set initial display based on checked radio button
    const initialCheckedRadio = document.querySelector('input[name="payment_method"]:checked');
    if (initialCheckedRadio) {
        if (cardDetailsDiv) {
            cardDetailsDiv.style.display = initialCheckedRadio.value === 'card' ? 'block' : 'none';
        }
        if (bankTransferDetailsDiv) {
            bankTransferDetailsDiv.style.display = initialCheckedRadio.value === 'bank_transfer' ? 'block' : 'none';
        }
    }

    if (bankTransferPaidButton && paymentStatusMessage && checkoutForm) {
        bankTransferPaidButton.addEventListener('click', function () {
            // Show pending message
            paymentStatusMessage.style.display = 'block';
            paymentStatusMessage.className = 'alert alert-info text-center mt-3 payment-overlay';
            paymentStatusMessage.textContent = 'Pending bank transfer confirmation...';

            // Simulate payment confirmation after 5 seconds
            setTimeout(() => {
                paymentStatusMessage.className = 'alert alert-success text-center mt-3 payment-overlay';
                paymentStatusMessage.textContent = 'Payment confirmed successfully.';

                // Automatically submit the form after another short delay
                setTimeout(() => {
                    checkoutForm.submit();
                }, 1000); // Short delay to allow user to see success message

            }, 5000); // 5 seconds for pending confirmation
        });
    }

    // Search functionality
    const searchForm = document.querySelector('form[action="products.php"]');
    if (searchForm) {
        searchForm.addEventListener('submit', function (e) {
            const searchInput = this.querySelector('input[name="search"]');
            if (searchInput.value.trim() === '') {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Form validation
    const forms = document.querySelectorAll('form[data-validate="true"]');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Smooth scrolling for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Image lazy loading
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.getAttribute('data-src');
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
});

// Add to cart function
async function addToCart(productId, quantity = 1) {
    try {
        const response = await fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'add',
                product_id: productId,
                quantity: quantity
            })
        });

        const result = await response.json();

        if (result.success) {
            showToast(result.message, 'success');
            updateCartBadge(result.cart_count);
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        console.error('Error adding to cart:', error);
        showToast('An error occurred. Please try again.', 'error');
    }
}

// Update cart quantity
async function updateCartQuantity(cartItemId, quantity) {
    try {
        const response = await fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'update',
                cart_item_id: cartItemId,
                quantity: quantity
            })
        });

        const result = await response.json();

        if (result.success) {
            location.reload(); // Refresh page to show updated totals
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        console.error('Error updating cart:', error);
        showToast('An error occurred. Please try again.', 'error');
    }
}

async function removeCartItem(cartItemId) {
    try {
        const response = await fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'remove',
                cart_item_id: cartItemId
            })
        });

        const result = await response.json();

        if (result.success) {
            showToast(result.message, 'success');
            updateCartBadge(result.cart_count);
            // Optionally, remove the item from the DOM
            const itemRow = document.querySelector(`[data-cart-id="${cartItemId}"]`).closest('tr');
            if (itemRow) {
                itemRow.remove();
            }
            location.reload(); // Or reload the page
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        console.error('Error removing item:', error);
        showToast('An error occurred. Please try again.', 'error');
    }
}
function updateCartBadge(count) {
    const cartBadges = document.querySelectorAll('.cart-badge');
    cartBadges.forEach(badge => {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'inline-block' : 'none';
    });
}

// Show toast notification
function showToast(message, type = 'info') {
    // Create toast element
    const toastContainer = getToastContainer();
    const toastId = 'toast-' + Date.now();

    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    toastContainer.insertAdjacentHTML('beforeend', toastHTML);

    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: 3000
    });

    toast.show();

    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function () {
        this.remove();
    });
}

// Get or create toast container
function getToastContainer() {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '1055';
        document.body.appendChild(container);
    }
    return container;
}

// Price formatting
function formatPrice(price) {
    return '$' + parseFloat(price).toFixed(2);
}

// Form utilities
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validatePhone(phone) {
    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
    return phoneRegex.test(phone.replace(/\s/g, ''));
}

// Local storage utilities
function saveToLocalStorage(key, data) {
    try {
        localStorage.setItem(key, JSON.stringify(data));
    } catch (error) {
        console.error('Error saving to localStorage:', error);
    }
}

function getFromLocalStorage(key) {
    try {
        const data = localStorage.getItem(key);
        return data ? JSON.parse(data) : null;
    } catch (error) {
        console.error('Error reading from localStorage:', error);
        return null;
    }
}

// Utility functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function increaseQuantity(button) {
    var input = button.parentNode.querySelector('.quantity-input');
    var value = parseInt(input.value, 10);
    if (isNaN(value)) {
        value = 1;
    }
    value++;
    input.value = value;
    input.form.submit(); // Submit the form
}

function decreaseQuantity(button) {
    var input = button.parentNode.querySelector('.quantity-input');
    var value = parseInt(input.value, 10);
    if (isNaN(value)) {
        value = 1;
    }
    if (value > 1) {
        value--;
    }
    input.value = value;
    input.form.submit(); // Submit the form
}

// Page loading indicator
function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'page-loader';
    loader.className = 'position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center';
    loader.style.backgroundColor = 'rgba(255, 255, 255, 0.8)';
    loader.style.zIndex = '9999';
    loader.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
    document.body.appendChild(loader);
}

function hideLoading() {
    const loader = document.getElementById('page-loader');
    if (loader) {
        loader.remove();
    }
}

// Initialize tooltips and popovers
document.addEventListener('DOMContentLoaded', function () {
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize Bootstrap popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
}
);

