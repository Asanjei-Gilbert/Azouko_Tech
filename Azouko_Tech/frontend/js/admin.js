// Admin Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functionality
    initializeLoadingScreen();
    initializeAdminMenu();
    initializeLanguageToggle();
    initializeOrderManagement();
    initializeUserManagement();
    initializeAnnouncements();
    initializeSearchAndFilters();
    initializePagination();
    initializeAnimations();
    initializeKeyboardShortcuts();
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

// Admin Menu Dropdown
function initializeAdminMenu() {
    const adminMenuBtn = document.getElementById('adminMenuBtn');
    const adminDropdown = document.getElementById('adminDropdown');
    
    if (adminMenuBtn && adminDropdown) {
        // Toggle dropdown on click
        adminMenuBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            adminDropdown.classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!adminMenuBtn.contains(e.target) && !adminDropdown.contains(e.target)) {
                adminDropdown.classList.add('hidden');
            }
        });
        
        // Close dropdown on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                adminDropdown.classList.add('hidden');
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
                
                // Update admin menu text
                updateAdminMenuLanguage('fr');
            } else {
                // Switch to English
                this.textContent = 'EN';
                enTexts.forEach(text => text.classList.remove('hidden'));
                frTexts.forEach(text => text.classList.add('hidden'));
                
                // Update admin menu text
                updateAdminMenuLanguage('en');
            }
        });
    }
}

// Update admin menu language
function updateAdminMenuLanguage(lang) {
    const adminMenuItems = document.querySelectorAll('#adminDropdown a span');
    
    if (lang === 'fr') {
        // Update to French
        adminMenuItems[0].textContent = 'Paramètres Admin';
        adminMenuItems[1].textContent = 'Analyses';
        adminMenuItems[2].textContent = 'Déconnexion';
    } else {
        // Update to English
        adminMenuItems[0].textContent = 'Admin Settings';
        adminMenuItems[1].textContent = 'Analytics';
        adminMenuItems[2].textContent = 'Logout';
    }
}

// Order Management
function initializeOrderManagement() {
    // Add click events to order status badges
    const statusBadges = document.querySelectorAll('.status-badge');
    
    statusBadges.forEach(badge => {
        badge.addEventListener('click', function() {
            const currentStatus = this.textContent.trim();
            const orderId = this.closest('tr').dataset.orderId;
            showStatusUpdateModal(orderId, currentStatus);
        });
    });
    
    // Add click events to action buttons
    const actionButtons = document.querySelectorAll('.action-btn');
    
    actionButtons.forEach(button => {
        button.addEventListener('click', function() {
            const action = this.dataset.action;
            const orderId = this.closest('tr').dataset.orderId;
            handleOrderAction(action, orderId);
        });
    });
}

// Show status update modal
function showStatusUpdateModal(orderId, currentStatus) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-50 flex items-center justify-center modal-backdrop';
    modal.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4 modal-content">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Update Order Status</h3>
            <p class="text-gray-600 mb-4">Order #${orderId} - Current: ${currentStatus}</p>
            
            <select id="newStatus" class="w-full p-3 border border-gray-300 rounded-lg mb-4 focus:border-[#16d1db] focus:outline-none">
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
            
            <div class="flex space-x-3">
                <button id="updateStatus" class="flex-1 bg-[#16d1db] text-white py-3 px-4 rounded-lg hover:bg-[#667EEA] transition-colors">
                    Update Status
                </button>
                <button id="cancelUpdate" class="flex-1 bg-gray-300 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-400 transition-colors">
                    Cancel
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Set current status as selected
    const statusSelect = modal.querySelector('#newStatus');
    statusSelect.value = currentStatus.toLowerCase();
    
    // Add event listeners
    modal.querySelector('#updateStatus').addEventListener('click', function() {
        const newStatus = statusSelect.value;
        updateOrderStatus(orderId, newStatus);
        modal.remove();
    });
    
    modal.querySelector('#cancelUpdate').addEventListener('click', function() {
        modal.remove();
    });
    
    // Close modal on backdrop click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.remove();
        }
    });
}

// Update order status
function updateOrderStatus(orderId, newStatus) {
    // Find the order row
    const orderRow = document.querySelector(`tr[data-order-id="${orderId}"]`);
    if (!orderRow) return;
    
    // Update the status badge
    const statusBadge = orderRow.querySelector('.status-badge');
    if (statusBadge) {
        statusBadge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
        statusBadge.className = `status-badge px-3 py-1 rounded-full text-xs font-medium status-${newStatus}`;
    }
    
    // Show success notification
    showNotification(`Order #${orderId} status updated to ${newStatus}`, 'success');
    
    // Update stats if needed
    updateOrderStats();
}

// Handle order actions
function handleOrderAction(action, orderId) {
    switch (action) {
        case 'view':
            viewOrderDetails(orderId);
            break;
        case 'edit':
            editOrder(orderId);
            break;
        case 'delete':
            deleteOrder(orderId);
            break;
        default:
            console.log(`Unknown action: ${action}`);
    }
}

// View order details
function viewOrderDetails(orderId) {
    showNotification(`Loading details for Order #${orderId}...`, 'info');
    
    // Simulate API call
    setTimeout(() => {
        showNotification(`Order #${orderId} details loaded`, 'success');
        // Here you would typically open a modal with order details
    }, 1000);
}

// Edit order
function editOrder(orderId) {
    showNotification(`Opening edit form for Order #${orderId}...`, 'info');
    
    // Simulate API call
    setTimeout(() => {
        showNotification(`Edit form opened for Order #${orderId}`, 'success');
        // Here you would typically open an edit modal
    }, 1000);
}

// Delete order
function deleteOrder(orderId) {
    if (confirm(`Are you sure you want to delete Order #${orderId}?`)) {
        showNotification(`Deleting Order #${orderId}...`, 'warning');
        
        // Simulate API call
        setTimeout(() => {
            // Remove the order row from the table
            const orderRow = document.querySelector(`tr[data-order-id="${orderId}"]`);
            if (orderRow) {
                orderRow.remove();
                showNotification(`Order #${orderId} deleted successfully`, 'success');
                updateOrderStats();
            }
        }, 1000);
    }
}

// User Management
function initializeUserManagement() {
    // Add click events to user action buttons
    const userActionButtons = document.querySelectorAll('.user-action-btn');
    
    userActionButtons.forEach(button => {
        button.addEventListener('click', function() {
            const action = this.dataset.action;
            const userId = this.closest('tr').dataset.userId;
            handleUserAction(action, userId);
        });
    });
}

// Handle user actions
function handleUserAction(action, userId) {
    switch (action) {
        case 'view':
            viewUserDetails(userId);
            break;
        case 'edit':
            editUser(userId);
            break;
        case 'suspend':
            suspendUser(userId);
            break;
        case 'delete':
            deleteUser(userId);
            break;
        default:
            console.log(`Unknown action: ${action}`);
    }
}

// View user details
function viewUserDetails(userId) {
    showNotification(`Loading details for User #${userId}...`, 'info');
    
    // Simulate API call
    setTimeout(() => {
        showNotification(`User #${userId} details loaded`, 'success');
        // Here you would typically open a modal with user details
    }, 1000);
}

// Edit user
function editUser(userId) {
    showNotification(`Opening edit form for User #${userId}...`, 'info');
    
    // Simulate API call
    setTimeout(() => {
        showNotification(`Edit form opened for User #${userId}`, 'success');
        // Here you would typically open an edit modal
    }, 1000);
}

// Suspend user
function suspendUser(userId) {
    const userRow = document.querySelector(`tr[data-user-id="${userId}"]`);
    if (!userRow) return;
    
    const statusCell = userRow.querySelector('.user-status');
    if (statusCell) {
        const currentStatus = statusCell.textContent.trim();
        const newStatus = currentStatus === 'Active' ? 'Suspended' : 'Active';
        
        statusCell.textContent = newStatus;
        statusCell.className = `user-status px-3 py-1 rounded-full text-xs font-medium ${
            newStatus === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
        }`;
        
        showNotification(`User #${userId} ${newStatus.toLowerCase()}`, 'success');
    }
}

// Delete user
function deleteUser(userId) {
    if (confirm(`Are you sure you want to delete User #${userId}?`)) {
        showNotification(`Deleting User #${userId}...`, 'warning');
        
        // Simulate API call
        setTimeout(() => {
            // Remove the user row from the table
            const userRow = document.querySelector(`tr[data-user-id="${userId}"]`);
            if (userRow) {
                userRow.remove();
                showNotification(`User #${userId} deleted successfully`, 'success');
                updateUserStats();
            }
        }, 1000);
    }
}

// Announcements
function initializeAnnouncements() {
    // Add click events to announcement delete buttons
    const deleteButtons = document.querySelectorAll('.announcement-delete');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const announcementItem = this.closest('li');
            if (announcementItem) {
                announcementItem.remove();
                showNotification('Announcement deleted', 'success');
            }
        });
    });
}

// Search and Filters
function initializeSearchAndFilters() {
    const searchInput = document.querySelector('#searchInput');
    const statusFilter = document.querySelector('#statusFilter');
    const dateFilter = document.querySelector('#dateFilter');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            filterOrders(searchTerm, 'search');
        });
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const status = this.value;
            filterOrders(status, 'status');
        });
    }
    
    if (dateFilter) {
        dateFilter.addEventListener('change', function() {
            const date = this.value;
            filterOrders(date, 'date');
        });
    }
}

// Filter orders
function filterOrders(value, type) {
    const orderRows = document.querySelectorAll('tbody tr[data-order-id]');
    
    orderRows.forEach(row => {
        let show = true;
        
        switch (type) {
            case 'search':
                const orderText = row.textContent.toLowerCase();
                show = orderText.includes(value);
                break;
            case 'status':
                const statusBadge = row.querySelector('.status-badge');
                if (statusBadge) {
                    show = value === 'all' || statusBadge.textContent.toLowerCase().includes(value);
                }
                break;
            case 'date':
                // Implement date filtering logic
                break;
        }
        
        row.style.display = show ? '' : 'none';
    });
}

// Pagination
function initializePagination() {
    const paginationButtons = document.querySelectorAll('.pagination button');
    
    paginationButtons.forEach(button => {
        button.addEventListener('click', function() {
            const page = this.dataset.page;
            if (page) {
                goToPage(parseInt(page));
            }
        });
    });
}

// Go to specific page
function goToPage(page) {
    // Remove active class from all buttons
    document.querySelectorAll('.pagination button').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Add active class to current page button
    const currentButton = document.querySelector(`[data-page="${page}"]`);
    if (currentButton) {
        currentButton.classList.add('active');
    }
    
    showNotification(`Navigated to page ${page}`, 'info');
    
    // Here you would typically load data for the specific page
}

// Update order stats
function updateOrderStats() {
    const totalOrders = document.querySelectorAll('tbody tr[data-order-id]').length;
    const pendingOrders = document.querySelectorAll('.status-badge:contains("Pending")').length;
    
    // Update stats display
    const totalOrdersElement = document.querySelector('.stats-card:first-child .text-3xl');
    if (totalOrdersElement) {
        totalOrdersElement.textContent = totalOrders;
    }
    
    const pendingOrdersElement = document.querySelector('.stats-card:nth-child(2) .text-3xl');
    if (pendingOrdersElement) {
        pendingOrdersElement.textContent = pendingOrders;
    }
}

// Update user stats
function updateUserStats() {
    const totalUsers = document.querySelectorAll('tbody tr[data-user-id]').length;
    
    // Update stats display
    const totalUsersElement = document.querySelector('.stats-card:nth-child(3) .text-3xl');
    if (totalUsersElement) {
        totalUsersElement.textContent = totalUsers;
    }
}

// Initialize animations
function initializeAnimations() {
    // Add entrance animations to dashboard elements
    const dashboardElements = document.querySelectorAll('.bg-white, .stats-card');
    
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

// Keyboard shortcuts
function initializeKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        // Ignore if typing in an input or textarea
        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) return;
        
        switch (e.key.toLowerCase()) {
            case 'l':
                // Toggle language
                const languageToggle = document.getElementById('languageToggle');
                if (languageToggle) {
                    languageToggle.click();
                }
                break;
            case 's':
                // Focus search input
                const searchInput = document.querySelector('#searchInput');
                if (searchInput) {
                    searchInput.focus();
                }
                break;
            case 'n':
                // Open new announcement modal
                const newAnnouncementBtn = document.querySelector('#newAnnouncementBtn');
                if (newAnnouncementBtn) {
                    newAnnouncementBtn.click();
                }
                break;
            case 'escape':
                // Close any open modals
                const modals = document.querySelectorAll('.modal:not(.hidden)');
                modals.forEach(modal => modal.classList.add('hidden'));
                break;
        }
    });
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotification = document.querySelector('.admin-notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `admin-notification fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300`;
    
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

// Add CSS for enhanced functionality
const style = document.createElement('style');
style.textContent = `
    .admin-notification {
        font-family: inherit;
    }
    
    .status-badge {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .status-badge:hover {
        transform: scale(1.05);
    }
    
    .action-btn {
        position: relative;
        overflow: hidden;
    }
    
    .announcement-item {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .announcement-item:hover {
        background-color: #f8fafc;
        transform: translateX(4px);
    }
    
    .stats-card {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .modal-backdrop {
        backdrop-filter: blur(4px);
    }
    
    .form-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(22, 209, 219, 0.1);
    }
`;
document.head.appendChild(style);

// Handle window resize
window.addEventListener('resize', function() {
    // Refresh animations on resize
    initializeAnimations();
});

// Export functions for global access
window.AdminDashboard = {
    updateOrderStatus,
    deleteOrder,
    deleteUser,
    showNotification,
    filterOrders,
    goToPage
}; 