/* ============================================================
   Bike Rental System - Form Validation (Client-Side)
   ============================================================ */

document.addEventListener('DOMContentLoaded', function() {
    initFormValidation();
});

function initFormValidation() {
    // Login Form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            if (!validateLoginForm()) {
                e.preventDefault();
            }
        });
    }
    
    // Register Form
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            if (!validateRegisterForm()) {
                e.preventDefault();
            }
        });
    }
    
    // Booking Form
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            if (!validateBookingForm()) {
                e.preventDefault();
            }
        });
    }
    
    // Real-time validation on blur
    document.querySelectorAll('.form-control').forEach(function(input) {
        input.addEventListener('blur', function() {
            validateField(input);
        });
        
        input.addEventListener('input', function() {
            if (input.classList.contains('error')) {
                validateField(input);
            }
        });
    });
}

/* ============================================================
   Login Form Validation
   ============================================================ */
function validateLoginForm() {
    let isValid = true;
    
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    
    if (!validateRequired(email, 'Email is required')) {
        isValid = false;
    } else if (!validateEmail(email, 'Please enter a valid email')) {
        isValid = false;
    }
    
    if (!validateRequired(password, 'Password is required')) {
        isValid = false;
    }
    
    return isValid;
}

/* ============================================================
   Register Form Validation
   ============================================================ */
function validateRegisterForm() {
    let isValid = true;
    
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    
    if (!validateRequired(name, 'Name is required')) {
        isValid = false;
    } else if (!validateMinLength(name, 2, 'Name must be at least 2 characters')) {
        isValid = false;
    }
    
    if (!validateRequired(email, 'Email is required')) {
        isValid = false;
    } else if (!validateEmail(email, 'Please enter a valid email')) {
        isValid = false;
    }
    
    if (!validateRequired(password, 'Password is required')) {
        isValid = false;
    } else if (!validateMinLength(password, 6, 'Password must be at least 6 characters')) {
        isValid = false;
    }
    
    if (!validateRequired(confirmPassword, 'Please confirm your password')) {
        isValid = false;
    } else if (password && confirmPassword && password.value !== confirmPassword.value) {
        setError(confirmPassword, 'Passwords do not match');
        isValid = false;
    }
    
    return isValid;
}

/* ============================================================
   Booking Form Validation
   ============================================================ */
function validateBookingForm() {
    let isValid = true;
    
    const customerName = document.getElementById('customerName');
    const customerEmail = document.getElementById('customerEmail');
    const customerPhone = document.getElementById('customerPhone');
    const bookingDate = document.getElementById('bookingDate');
    const returnDate = document.getElementById('returnDate');
    
    if (!validateRequired(customerName, 'Name is required')) {
        isValid = false;
    }
    
    if (!validateRequired(customerEmail, 'Email is required')) {
        isValid = false;
    } else if (!validateEmail(customerEmail, 'Please enter a valid email')) {
        isValid = false;
    }
    
    if (!validateRequired(customerPhone, 'Phone number is required')) {
        isValid = false;
    } else if (!validatePhone(customerPhone, 'Please enter a valid phone number')) {
        isValid = false;
    }
    
    if (!validateRequired(bookingDate, 'Booking date is required')) {
        isValid = false;
    } else {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const selected = new Date(bookingDate.value);
        if (selected < today) {
            setError(bookingDate, 'Booking date cannot be in the past');
            isValid = false;
        }
    }
    
    if (!validateRequired(returnDate, 'Return date is required')) {
        isValid = false;
    } else if (bookingDate.value && returnDate.value) {
        const start = new Date(bookingDate.value);
        const end = new Date(returnDate.value);
        if (end <= start) {
            setError(returnDate, 'Return date must be after booking date');
            isValid = false;
        }
    }
    
    return isValid;
}

/* ============================================================
   Validation Helper Functions
   ============================================================ */

function validateField(input) {
    const type = input.type;
    const name = input.name;
    const value = input.value.trim();
    
    // Check required
    if (input.required && value === '') {
        setError(input, 'This field is required');
        return false;
    }
    
    // Check email
    if (type === 'email' && value !== '') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            setError(input, 'Please enter a valid email');
            return false;
        }
    }
    
    // Check min length
    if (input.minLength && value.length < input.minLength) {
        setError(input, 'Minimum ' + input.minLength + ' characters required');
        return false;
    }
    
    // Check phone
    if (name === 'phone' && value !== '') {
        const phoneRegex = /^[\d\s\+\-\(\)]{7,20}$/;
        if (!phoneRegex.test(value)) {
            setError(input, 'Please enter a valid phone number');
            return false;
        }
    }
    
    clearError(input);
    return true;
}

function validateRequired(input, message) {
    if (!input) return true;
    if (input.value.trim() === '') {
        setError(input, message);
        return false;
    }
    clearError(input);
    return true;
}

function validateEmail(input, message) {
    if (!input) return true;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(input.value.trim())) {
        setError(input, message);
        return false;
    }
    clearError(input);
    return true;
}

function validateMinLength(input, min, message) {
    if (!input) return true;
    if (input.value.trim().length < min) {
        setError(input, message);
        return false;
    }
    clearError(input);
    return true;
}

function validatePhone(input, message) {
    if (!input) return true;
    const phoneRegex = /^[\d\s\+\-\(\)]{7,20}$/;
    if (!phoneRegex.test(input.value.trim())) {
        setError(input, message);
        return false;
    }
    clearError(input);
    return true;
}

function setError(input, message) {
    input.classList.add('error');
    
    // Find or create error message element
    let errorEl = input.parentElement.querySelector('.error-message');
    if (!errorEl) {
        errorEl = document.createElement('span');
        errorEl.className = 'error-message';
        input.parentElement.appendChild(errorEl);
    }
    errorEl.textContent = message;
    errorEl.style.display = 'block';
}

function clearError(input) {
    input.classList.remove('error');
    const errorEl = input.parentElement.querySelector('.error-message');
    if (errorEl) {
        errorEl.style.display = 'none';
    }
}
