// Main JavaScript for all pages
document.addEventListener('DOMContentLoaded', function() {
    // Initialize sidebar and navigation
    initNavigation();
    
    // Initialize modals
    initModals();
    
    // Update current date
    updateDate();
    
    // Initialize footer links
    initFooterLinks();
    
    // Initialize any page-specific functionality
    if (typeof initPage !== 'undefined') {
        initPage();
    }
    
    // Show login error message if present
    showLoginError();
});

function initNavigation() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    // Set initial state
    if (window.innerWidth < 992) {
        // Mobile: start with sidebar closed
        sidebar.classList.add('collapsed');
    } else {
        // Desktop: start with sidebar open
        sidebar.classList.remove('collapsed');
        sidebarToggle.style.display = 'none';
    }
    
    // Toggle sidebar with hamburger button
    sidebarToggle.addEventListener('click', function() {
        if (window.innerWidth < 992) {
            if (sidebar.classList.contains('collapsed')) {
                sidebar.classList.remove('collapsed');
                sidebar.classList.add('active');
                sidebarOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            } else {
                sidebar.classList.add('collapsed');
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        } else {
            sidebar.classList.toggle('collapsed');
            if (sidebar.classList.contains('collapsed')) {
                sidebarToggle.style.display = 'flex';
            } else {
                sidebarToggle.style.display = 'none';
            }
        }
    });
    
    // Close sidebar with close button
    sidebarClose.addEventListener('click', function() {
        if (window.innerWidth < 992) {
            sidebar.classList.add('collapsed');
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        } else {
            sidebar.classList.add('collapsed');
            sidebarToggle.style.display = 'flex';
        }
    });
    
    // Close sidebar with overlay click (mobile only)
    sidebarOverlay.addEventListener('click', function() {
        if (window.innerWidth < 992) {
            sidebar.classList.add('collapsed');
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
            
            if (sidebar.classList.contains('collapsed')) {
                sidebarToggle.style.display = 'flex';
            } else {
                sidebarToggle.style.display = 'none';
            }
        } else {
            sidebarToggle.style.display = 'flex';
            
            if (sidebar.classList.contains('active')) {
                sidebarOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }
    });
}

function initFooterLinks() {
    document.querySelectorAll('.footer-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetPage = this.getAttribute('href');
            window.location.href = targetPage;
        });
    });
    
    document.querySelectorAll('.footer a:not(.footer-link)').forEach(link => {
        if (link.getAttribute('href') === '#') {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                alert('This would open the ' + this.textContent + ' page.');
            });
        }
    });
}

function updateDate() {
    const now = new Date();
    const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateElement = document.getElementById('currentDate');
    if (dateElement) {
        dateElement.textContent = now.toLocaleDateString('en-US', dateOptions);
    }
}

function initModals() {
    // Login form submission - Allow form to submit to PHP
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        const newLoginForm = loginForm.cloneNode(true);
        loginForm.parentNode.replaceChild(newLoginForm, loginForm);
        
        newLoginForm.addEventListener('submit', function(e) {
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            if (!email || !password) {
                e.preventDefault();
                alert('Please fill in all fields.');
                return false;
            }
            
            const loginModal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
            if (loginModal) {
                loginModal.hide();
            }
            return true;
        });
    }
    
    // Signup form submission
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Signup functionality will be implemented with PHP backend.');
            const signupModal = bootstrap.Modal.getInstance(document.getElementById('signupModal'));
            signupModal.hide();
        });
    }
    
    // Contact form submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message. We will contact you soon.');
            e.target.reset();
        });
    }
}

function showLoginError() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('login_error')) {
        setTimeout(() => {
            alert('Invalid email or password. Please try again.');
            const newUrl = window.location.pathname;
            window.history.replaceState({}, document.title, newUrl);
        }, 500);
    }
}

// ============== REUSABLE CARD GENERATION FUNCTIONS ==============
// These functions use the centralized data from hospitals_data.js

/**
 * Generate organ cards for any page
 * @param {string} containerId - The ID of the container element
 * @param {number} limit - Optional limit on number of cards to show (0 = all)
 */
function generateOrganCards(containerId, limit = 0) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    if (typeof organDatabase === 'undefined') {
        console.error('organDatabase not loaded. Make sure hospitals_data.js is included.');
        container.innerHTML = '<div class="col-12"><div class="alert alert-warning">Organ data loading...</div></div>';
        return;
    }
    
    container.innerHTML = '';
    
    let organs = organDatabase;
    if (limit > 0) {
        organs = organs.slice(0, limit);
    }
    
    organs.forEach(organ => {
        const card = createOrganCardHTML(organ);
        container.innerHTML += card;
    });
}

/**
 * Create HTML for an organ card
 * @param {Object} organ - Organ data object
 * @returns {string} HTML string
 */
function createOrganCardHTML(organ) {
    return `
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card organ-card h-100">
            <div class="card-body text-center p-4">
                <div class="organ-icon mb-3">
                    <i class="${organ.icon} fa-3x" style="color: ${organ.color};"></i>
                </div>
                <h4 class="card-title mb-3 fw-bold" style="color: var(--gray-900);">${organ.name}</h4>
                <div class="success-rate mb-3">${organ.rate}%</div>
                <div class="progress mb-3" style="height: 10px; background-color: var(--icy-blue-100);">
                    <div class="progress-bar" role="progressbar" style="width: ${organ.rate}%; background: linear-gradient(90deg, ${organ.color}, ${organ.color}dd); border-radius: 1rem;"></div>
                </div>
                <p class="card-text small" style="color: var(--gray-600);">${organ.description || '5-year patient survival rate'}</p>
                <div class="mt-3 pt-3 border-top" style="border-color: var(--icy-blue-100) !important;">
                    <span class="badge" style="background: rgba(2, 132, 199, 0.1); color: var(--icy-blue-700); padding: 0.5rem 1rem; border-radius: 50px;">
                        <i class="fas fa-procedures me-1"></i> ${organ.transplantCount.toLocaleString()} transplants
                    </span>
                </div>
            </div>
        </div>
    </div>`;
}

/**
 * Generate hospital cards for any page
 * @param {string} containerId - The ID of the container element
 * @param {number} limit - Optional limit on number of cards to show (0 = all)
 */
function generateHospitalCards(containerId, limit = 0) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    if (typeof hospitalDatabase === 'undefined') {
        console.error('hospitalDatabase not loaded. Make sure hospitals_data.js is included.');
        container.innerHTML = '<div class="col-12"><div class="alert alert-warning">Hospital data loading...</div></div>';
        return;
    }
    
    container.innerHTML = '';
    
    let hospitals = hospitalDatabase;
    if (limit > 0) {
        hospitals = hospitals.slice(0, limit);
    }
    
    hospitals.forEach(hospital => {
        const card = createHospitalCardHTML(hospital);
        container.innerHTML += card;
    });
}

/**
 * Create HTML for a hospital card
 * @param {Object} hospital - Hospital data object
 * @returns {string} HTML string
 */
function createHospitalCardHTML(hospital) {
    return `
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card hospital-card h-100">
            <div class="card-header border-0 bg-transparent pt-4 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="hospital-icon-wrapper">
                        <i class="fas fa-hospital fa-2x" style="color: var(--icy-blue-600);"></i>
                    </div>
                    <h5 class="mb-0 fw-bold" style="color: var(--icy-blue-800);">${hospital.name}</h5>
                </div>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="hospital-contact-info">
                    <div class="d-flex mb-3">
                        <i class="fas fa-map-marker-alt mt-1 me-3" style="color: var(--icy-blue-500); width: 16px;"></i>
                        <span style="color: var(--gray-700); font-size: 0.95rem;">${hospital.address}</span>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="fas fa-phone mt-1 me-3" style="color: var(--icy-blue-500); width: 16px;"></i>
                        <span style="color: var(--gray-700); font-size: 0.95rem;">${hospital.phone}</span>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="fas fa-envelope mt-1 me-3" style="color: var(--icy-blue-500); width: 16px;"></i>
                        <span style="color: var(--gray-700); font-size: 0.95rem;">${hospital.email}</span>
                    </div>
                    <div class="d-flex">
                        <i class="fas fa-stethoscope mt-1 me-3" style="color: var(--icy-blue-500); width: 16px;"></i>
                        <div>
                            <span style="color: var(--gray-700); font-size: 0.95rem;">${hospital.specialties}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pb-4 px-4 pt-0">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small" style="color: var(--gray-600);">
                        <i class="fas fa-check-circle me-1" style="color: var(--success-green);"></i> Verified
                    </span>
                    <span class="badge" style="background: rgba(2, 132, 199, 0.1); color: var(--icy-blue-700); padding: 0.5rem 1rem; border-radius: 50px;">
                        <i class="fas fa-calendar-alt me-1"></i> Est. ${hospital.established}
                    </span>
                </div>
            </div>
        </div>
    </div>`;
}

/**
 * Animate stat numbers
 * @param {string} selector - CSS selector for stat number elements
 */
function animateStatNumbers(selector = '.stat-number-modern, .stat-number') {
    const statNumbers = document.querySelectorAll(selector);
    statNumbers.forEach(stat => {
        const finalValue = stat.textContent;
        if (!isNaN(parseFloat(finalValue))) {
            let start = 0;
            const end = parseFloat(finalValue);
            const duration = 2000;
            const increment = end / (duration / 16);
            
            const timer = setInterval(() => {
                start += increment;
                if (start >= end) {
                    stat.textContent = finalValue;
                    clearInterval(timer);
                } else {
                    if (finalValue.includes('%')) {
                        stat.textContent = Math.floor(start) + '%';
                    } else {
                        stat.textContent = Math.floor(start).toLocaleString();
                    }
                }
            }, 16);
        }
    });
}