// Admin Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize admin dashboard
    initAdminDashboard();
    
    // Set admin name and avatar from session
    updateAdminInfo();
    
    // Show dashboard by default
    showPage('dashboard');
});

// Sidebar toggle for mobile
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
}

// Page navigation
function showPage(page) {
    // Close mobile sidebar
    if (window.innerWidth < 992) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }
    
    // Hide all sections
    const sections = ['dashboard-section', 'profile-section', 'home-section', 
                     'manage-section', 'about-section', 'contact-section'];
    sections.forEach(section => {
        const el = document.getElementById(section);
        if (el) el.style.display = 'none';
    });
    
    // Remove active class from all nav links
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    
    // Add active class to clicked nav link
    const navLink = document.querySelector(`.nav-link[data-page="${page}"]`);
    if (navLink) {
        navLink.classList.add('active');
    }
    
    // Update page title and show section
    const pageTitle = document.getElementById('page-title');
    switch(page) {
        case 'dashboard':
            document.getElementById('dashboard-section').style.display = 'block';
            pageTitle.textContent = 'Dashboard';
            break;
        case 'profile':
            document.getElementById('profile-section').style.display = 'block';
            pageTitle.textContent = 'Profile';
            break;
        case 'home':
            document.getElementById('home-section').style.display = 'block';
            pageTitle.textContent = 'Home Page';
            break;
        case 'manage':
            document.getElementById('manage-section').style.display = 'block';
            pageTitle.textContent = 'Manage Accounts';
            break;
        case 'about':
            document.getElementById('about-section').style.display = 'block';
            pageTitle.textContent = 'About System';
            break;
        case 'contact':
            document.getElementById('contact-section').style.display = 'block';
            pageTitle.textContent = 'Contact Us';
            break;
    }
}

// Logout modal functions
function showLogoutModal() {
    document.getElementById('logout-modal').classList.add('show');
}

function hideLogoutModal() {
    document.getElementById('logout-modal').classList.remove('show');
}

function performLogout() {
    // Redirect to logout.php
    window.location.href = 'logout.php';
}

// Delete hospital modal functions
let pendingDeleteId = null;
let hospitalIdCounter = 4; // Start after the 3 default hospitals

function deleteHospital(id, name) {
    pendingDeleteId = id;
    document.getElementById('delete-message').innerHTML = `Are you sure you want to delete <strong>"${name}"</strong>? This action cannot be undone.`;
    document.getElementById('delete-modal').classList.add('show');
    document.getElementById('confirm-delete-btn').onclick = confirmDelete;
}

function hideDeleteModal() {
    document.getElementById('delete-modal').classList.remove('show');
    pendingDeleteId = null;
}

function confirmDelete() {
    if (pendingDeleteId) {
        const card = document.querySelector(`.hospital-card[data-hospital-id="${pendingDeleteId}"]`);
        if (card) {
            card.remove();
            showToast('Hospital account deleted successfully.', 'danger');
        }
    }
    hideDeleteModal();
}

// Create hospital account
function createHospital() {
    const name = document.getElementById('hospital-name').value;
    const email = document.getElementById('hospital-email').value;
    const code = document.getElementById('hospital-code').value;
    const location = document.getElementById('hospital-location').value;
    
    if (!name || !email || !code || !location) {
        showToast('Please fill in all fields.', 'danger');
        return;
    }
    
    const hospitalList = document.getElementById('hospital-list');
    const newCard = document.createElement('div');
    newCard.className = 'hospital-card mb-3';
    newCard.setAttribute('data-hospital-id', hospitalIdCounter);
    newCard.innerHTML = `
        <div class="d-flex justify-content-between align-items-start">
            <div class="flex-grow-1">
                <h6 class="mb-1 fw-bold">${name}</h6>
                <small class="text-muted d-block">${code} • ${location}</small>
                <small class="text-muted">${email}</small>
            </div>
            <button class="btn btn-danger-custom text-white btn-sm ms-2" onclick="deleteHospital(${hospitalIdCounter}, '${name}')">
                <i class="bi bi-trash-fill me-1"></i>Delete
            </button>
        </div>
    `;
    hospitalList.appendChild(newCard);
    hospitalIdCounter++;
    
    document.getElementById('create-hospital-form').reset();
    showToast('Hospital account created successfully!', 'success');
}

// Save profile
function saveProfile() {
    const firstName = document.getElementById('first-name').value;
    const lastName = document.getElementById('last-name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    
    if (!firstName || !lastName || !email) {
        showToast('Please fill in required fields.', 'danger');
        return;
    }
    
    const fullName = `${firstName} ${lastName}`;
    
    // Update display
    document.getElementById('profile-name').textContent = fullName;
    document.getElementById('admin-name-display').textContent = fullName;
    document.getElementById('admin-avatar').textContent = firstName.charAt(0).toUpperCase();
    document.getElementById('profile-avatar').textContent = firstName.charAt(0).toUpperCase();
    
    // In a real application, you would send this to the server
    showToast('Profile updated successfully!', 'success');
}

// Toast notification
function showToast(message, type) {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toast-message');
    
    if (!toast || !toastMessage) return;
    
    toast.className = 'toast align-items-center text-white border-0 show';
    toast.style.borderRadius = '0.75rem';
    toast.classList.add(type === 'success' ? 'bg-success' : 'bg-danger');
    toastMessage.textContent = message;
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

function hideToast() {
    const toast = document.getElementById('toast');
    if (toast) {
        toast.classList.remove('show');
    }
}

// Update admin info from session
function updateAdminInfo() {
    // These values would come from PHP session
    const adminName = document.getElementById('admin-name-display').textContent;
    const firstName = adminName.split(' ')[0];
    
    // Set avatar initials
    const avatarElements = document.querySelectorAll('#admin-avatar, #profile-avatar');
    avatarElements.forEach(el => {
        el.textContent = firstName.charAt(0).toUpperCase();
    });
}

// Initialize admin dashboard
function initAdminDashboard() {
    // Add sidebar toggle button
    const sidebarToggle = document.getElementById('sidebar-toggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }
    
    // Handle overlay click
    const overlay = document.getElementById('sidebar-overlay');
    if (overlay) {
        overlay.addEventListener('click', toggleSidebar);
    }
    
    // Handle hospital form submission
    const hospitalForm = document.getElementById('create-hospital-form');
    if (hospitalForm) {
        hospitalForm.addEventListener('submit', function(e) {
            e.preventDefault();
            createHospital();
        });
    }
    
    // Handle profile form submission
    const profileForm = document.getElementById('profile-form');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveProfile();
        });
    }
}