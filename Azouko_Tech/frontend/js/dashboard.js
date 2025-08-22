// Dashboard Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functionality
    initializeLoadingScreen();
    initializeUserMenu();
    initializeLanguageToggle();
    initializeBackToTop();
    initializeAnimations();
    initializeNotifications();
    initializeQuickActions();
    initializeOrderItems();
});

// Loading Screen
function initializeLoadingScreen() {
    const loadingScreen = document.getElementById('loadingScreen');
    
    if (loadingScreen) {
        // Simulate loading time
        setTimeout(() => {
            loadingScreen.style.opacity = '0';
            loadingScreen.style.transition = 'opacity 0.5s ease-out';
            
            setTimeout(() => {
                loadingScreen.style.display = 'none';
            }, 500);
        }, 1500);
    }
}

// User Menu Dropdown
function initializeUserMenu() {
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    
    if (userMenuBtn && userDropdown) {
        // Toggle dropdown on click
        userMenuBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                userDropdown.classList.remove('show');
            }
        });
        
        // Close dropdown on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                userDropdown.classList.remove('show');
            }
        });
    }
}

// Language Toggle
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
                
                // Update user menu text
                updateUserMenuLanguage('fr');
            } else {
                // Switch to English
                this.textContent = 'EN';
                enTexts.forEach(text => text.classList.remove('hidden'));
                frTexts.forEach(text => text.classList.add('hidden'));
                
                // Update user menu text
                updateUserMenuLanguage('en');
            }
        });
    }
}

// Update user menu language
function updateUserMenuLanguage(lang) {
    const userMenuItems = document.querySelectorAll('#userDropdown a span');
    
    if (lang === 'fr') {
        // Update to French
        userMenuItems[0].textContent = 'Paramètres';
        userMenuItems[1].textContent = 'Modifier le profil';
        userMenuItems[2].textContent = 'Déconnexion';
    } else {
        // Update to English
        userMenuItems[0].textContent = 'Settings';
        userMenuItems[1].textContent = 'Edit Profile';
        userMenuItems[2].textContent = 'Logout';
    }
}

// Back to Top Button
function initializeBackToTop() {
    const backToTop = document.getElementById('backToTop');
    
    if (backToTop) {
        // Show/hide button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });
        
        // Smooth scroll to top on click
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

// Initialize Animations
function initializeAnimations() {
    // Add entrance animations to dashboard elements
    const dashboardElements = document.querySelectorAll('.bg-white, .support-section');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 100);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    dashboardElements.forEach((element) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'all 0.6s ease-out';
        observer.observe(element);
    });
}

// Notifications
function initializeNotifications() {
    const notificationItems = document.querySelectorAll('.bg-blue-50, .bg-green-50, .bg-yellow-50');
    
    notificationItems.forEach((item, index) => {
        // Add hover effect class
        item.classList.add('notification-item');
        
        // Add click event to mark as read
        item.addEventListener('click', function() {
            markNotificationAsRead(this, index);
        });
    });
}

// Mark notification as read
function markNotificationAsRead(notificationElement, index) {
    // Add read state styling
    notificationElement.style.opacity = '0.6';
    notificationElement.style.transform = 'scale(0.98)';
    
    // Update notification count
    const notificationCount = document.querySelector('.bg-red-500');
    if (notificationCount) {
        const currentCount = parseInt(notificationCount.textContent);
        if (currentCount > 0) {
            notificationCount.textContent = currentCount - 1;
        }
    }
    
    // Show success message
    showNotification('Notification marked as read', 'success');
    
    // Remove notification after delay
    setTimeout(() => {
        notificationElement.style.display = 'none';
    }, 1000);
}

// Quick Actions
function initializeQuickActions() {
    const quickActionBtns = document.querySelectorAll('.quick-action-btn');
    
    quickActionBtns.forEach((btn, index) => {
        // Add click event
        btn.addEventListener('click', function() {
            handleQuickAction(this, index);
        });
        
        // Add ripple effect
        btn.addEventListener('click', function(e) {
            createRippleEffect(e, this);
        });
    });
}

// Handle quick action clicks
function handleQuickAction(button, index) {
    const buttonText = button.querySelector('span').textContent;
    
    switch (index) {
        case 0: // Place New Order
            showNotification('Redirecting to order form...', 'info');
            setTimeout(() => {
                window.location.href = 'products.html';
            }, 1500);
            break;
            
        case 1: // Support Our Vision
            showNotification('Opening support form...', 'info');
            // Here you would typically open a modal or redirect to support page
            break;
            
        case 2: // Contact Support
            showNotification('Opening contact form...', 'info');
            setTimeout(() => {
                window.location.href = '../index.html#contact';
            }, 1500);
            break;
    }
}

// Create ripple effect
function createRippleEffect(event, element) {
    const ripple = document.createElement('span');
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    ripple.classList.add('ripple');
    
    element.appendChild(ripple);
    
    setTimeout(() => {
        ripple.remove();
    }, 600);
}

// Order Items
function initializeOrderItems() {
    const orderItems = document.querySelectorAll('.border.border-gray-200.rounded-lg.p-4');
    
    orderItems.forEach((item) => {
        // Add hover effect class
        item.classList.add('order-item');
        
        // Add click event to view order details
        item.addEventListener('click', function() {
            viewOrderDetails(this);
        });
    });
}

// View order details
function viewOrderDetails(orderElement) {
    const orderTitle = orderElement.querySelector('h4').textContent;
    const orderNumber = orderElement.querySelector('p').textContent;
    
    showNotification(`Viewing details for ${orderTitle}`, 'info');
    
    // Here you would typically open a modal with order details
    // For now, we'll just show a notification
    setTimeout(() => {
        showNotification(`Order ${orderNumber} details loaded`, 'success');
    }, 1000);
}

// Support Section
function initializeSupportSection() {
    const supportBtn = document.querySelector('.support-section button');
    
    if (supportBtn) {
        supportBtn.addEventListener('click', function() {
            showNotification('Opening support form...', 'info');
            
            // Here you would typically open a support/donation modal
            // For now, we'll simulate the process
            setTimeout(() => {
                showNotification('Support form opened successfully!', 'success');
            }, 1000);
        });
    }
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotification = document.querySelector('.dashboard-notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `dashboard-notification fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300`;
    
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

// Add CSS for ripple effect
const style = document.createElement('style');
style.textContent = `
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    .dashboard-notification {
        font-family: inherit;
    }
    
    .notification-item {
        cursor: pointer;
    }
    
    .order-item {
        cursor: pointer;
    }
    
    .quick-action-btn {
        position: relative;
        overflow: hidden;
    }
`;
document.head.appendChild(style);

// Initialize support section
document.addEventListener('DOMContentLoaded', function() {
    initializeSupportSection();
});

// Handle window resize
window.addEventListener('resize', function() {
    // Refresh animations on resize
    initializeAnimations();
});

// Add smooth scrolling for anchor links
document.addEventListener('DOMContentLoaded', function() {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}); 