// Authentication Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functionality
    initializeFormSwitching();
    initializeLanguageToggle();
    initializeFormValidation();
    initializePasswordToggles();
    initializeAnimations();
});

// Form switching functionality
function initializeFormSwitching() {
    const signInChoice = document.getElementById('signInChoice');
    const signUpChoice = document.getElementById('signUpChoice');
    const signInForm = document.getElementById('signInForm');
    const signUpForm = document.getElementById('signUpForm');
    const choiceSection = document.getElementById('choiceSection');
    const switchToSignUp = document.getElementById('switchToSignUp');
    const switchToSignIn = document.getElementById('switchToSignIn');

    if (signInChoice && signUpChoice) {
        // Show sign in form by default
        showSignInForm();

        signInChoice.addEventListener('click', showSignInForm);
        signUpChoice.addEventListener('click', showSignUpForm);
    }

    if (switchToSignUp) {
        switchToSignUp.addEventListener('click', showSignUpForm);
    }

    if (switchToSignIn) {
        switchToSignIn.addEventListener('click', showSignInForm);
    }

    function showSignInForm() {
        if (choiceSection) choiceSection.style.display = 'none';
        if (signInForm) signInForm.style.display = 'block';
        if (signUpForm) signUpForm.style.display = 'none';
        
        // Update button states
        if (signInChoice) signInChoice.classList.add('bg-[#667EEA]', 'text-white');
        if (signInChoice) signInChoice.classList.remove('border-[#667EEA]', 'text-[#667EEA]');
        if (signUpChoice) signUpChoice.classList.add('border-[#667EEA]', 'text-[#667EEA]');
        if (signUpChoice) signUpChoice.classList.remove('bg-[#667EEA]', 'text-white');
    }

    function showSignUpForm() {
        if (choiceSection) choiceSection.style.display = 'none';
        if (signInForm) signInForm.style.display = 'none';
        if (signUpForm) signUpForm.style.display = 'block';
        
        // Update button states
        if (signUpChoice) signUpChoice.classList.add('bg-[#667EEA]', 'text-white');
        if (signUpChoice) signUpChoice.classList.remove('border-[#667EEA]', 'text-[#667EEA]');
        if (signInChoice) signInChoice.classList.add('border-[#667EEA]', 'text-[#667EEA]');
        if (signInChoice) signInChoice.classList.remove('bg-[#667EEA]', 'text-white');
    }
}

// Language toggle functionality
function initializeLanguageToggle() {
    const languageToggle = document.getElementById('languageToggle');
    const enTexts = document.querySelectorAll('.en-text');
    const frTexts = document.querySelectorAll('.fr-text');
    
    if (languageToggle) {
        languageToggle.addEventListener('click', function() {
            const currentLang = this.textContent.trim();
            
            if (currentLang === 'EN') {
                // Switch to French
                this.textContent = 'FR';
                enTexts.forEach(text => text.classList.add('hidden'));
                frTexts.forEach(text => text.classList.remove('hidden'));
            } else {
                // Switch to English
                this.textContent = 'EN';
                enTexts.forEach(text => text.classList.remove('hidden'));
                frTexts.forEach(text => text.classList.add('hidden'));
            }
        });
    }
}

// Form validation
function initializeFormValidation() {
    const signInForm = document.getElementById('signInForm');
    const signUpForm = document.getElementById('signUpForm');

    if (signInForm) {
        signInForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleSignIn();
        });
    }

    if (signUpForm) {
        signUpForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleSignUp();
        });
    }
}

// Handle sign in
function handleSignIn() {
    const formData = new FormData(document.getElementById('signInForm'));
    const email = formData.get('email') || document.querySelector('#signInForm input[type="email"]')?.value;
    const password = formData.get('password') || document.querySelector('#signInForm input[type="password"]')?.value;

    if (!email || !password) {
        showNotification('Please fill in all fields', 'error');
        return;
    }

    // Simulate API call
    showNotification('Signing in...', 'info');
    
    setTimeout(() => {
        // For demo purposes, always succeed
        showNotification('Successfully signed in!', 'success');
        
        // Redirect to dashboard or home page
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1500);
    }, 2000);
}

// Handle sign up
function handleSignUp() {
    const formData = new FormData(document.getElementById('signUpForm'));
    const fullName = formData.get('fullName') || document.querySelector('#signUpForm input[type="text"]')?.value;
    const email = formData.get('email') || document.querySelector('#signUpForm input[type="email"]')?.value;
    const password = formData.get('password') || document.querySelector('#signUpForm input[type="password"]')?.value;
    const confirmPassword = formData.get('confirmPassword') || document.querySelector('#signUpForm input[id="confirmPassword"]')?.value;

    if (!fullName || !email || !password || !confirmPassword) {
        showNotification('Please fill in all fields', 'error');
        return;
    }

    if (password !== confirmPassword) {
        showNotification('Passwords do not match', 'error');
        return;
    }

    if (password.length < 6) {
        showNotification('Password must be at least 6 characters', 'error');
        return;
    }

    // Simulate API call
    showNotification('Creating account...', 'info');
    
    setTimeout(() => {
        // For demo purposes, always succeed
        showNotification('Account created successfully!', 'success');
        
        // Switch to sign in form
        setTimeout(() => {
            showSignInForm();
        }, 1500);
    }, 2000);
}

// Password visibility toggle
function initializePasswordToggles() {
    const passwordToggles = document.querySelectorAll('[id*="toggle"]');
    
    passwordToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const passwordInput = this.previousElementSibling;
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    });
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300`;
    
    // Set notification content and styling based on type
    switch (type) {
        case 'success':
            notification.className += ' bg-green-500 text-white';
            break;
        case 'error':
            notification.className += ' bg-red-500 text-white';
            break;
        case 'warning':
            notification.className += ' bg-yellow-500 text-white';
            break;
        default:
            notification.className += ' bg-blue-500 text-white';
    }
    
    notification.innerHTML = `
        <div class="flex items-center space-x-2">
            <i class="fas ${getNotificationIcon(type)}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 5000);
}

// Get notification icon based on type
function getNotificationIcon(type) {
    switch (type) {
        case 'success':
            return 'fa-check-circle';
        case 'error':
            return 'fa-exclamation-circle';
        case 'warning':
            return 'fa-exclamation-triangle';
        default:
            return 'fa-info-circle';
    }
}

// Initialize animations
function initializeAnimations() {
    // Add entrance animations to form elements
    const formElements = document.querySelectorAll('.form-panel > *');
    
    formElements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            element.style.transition = 'all 0.6s ease-out';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Add floating animation to illustration elements
    const illustrationElements = document.querySelectorAll('.illustration-panel > *');
    
    illustrationElements.forEach((element, index) => {
        element.style.animation = `float ${3 + index * 0.5}s ease-in-out infinite`;
    });
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    .notification {
        font-family: inherit;
    }
    
    .form-panel > * {
        transition: all 0.6s ease-out;
    }
    
    .illustration-panel > * {
        animation: float 3s ease-in-out infinite;
    }
`;
document.head.appendChild(style);

// Handle form submission for the main login form (if no choice buttons)
document.addEventListener('DOMContentLoaded', function() {
    const mainForm = document.querySelector('form:not([id*="Form"])');
    
    if (mainForm) {
        mainForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleMainFormSubmit();
        });
    }
});

// Handle main form submission
function handleMainFormSubmit() {
    const form = document.querySelector('form:not([id*="Form"])');
    const formData = new FormData(form);
    const username = formData.get('username') || document.querySelector('input[type="text"]')?.value;
    const password = formData.get('password') || document.querySelector('input[type="password"]')?.value;

    if (!username || !password) {
        showNotification('Please fill in all fields', 'error');
        return;
    }

    // Simulate API call
    showNotification('Signing in...', 'info');
    
    setTimeout(() => {
        // For demo purposes, always succeed
        showNotification('Successfully signed in!', 'success');
        
        // Redirect to dashboard or home page
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1500);
    }, 2000);
} 