<?php
$pageTitle = 'LifeSync Transplant System';
$currentPage = 'home';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Hero Section - Compact -->
<div class="hero-section py-4 py-md-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="badge bg-primary-soft px-3 py-2 mb-3 rounded-pill">
                    <i class="fas fa-heartbeat me-1"></i> Connecting Lives Since 2015
                </span>
                <h1 class="display-6 fw-bold mb-3 text-gradient">Transplant Management System</h1>
                <p class="mb-4" style="color: var(--gray-700);">Advanced platform connecting <strong>6 partner hospitals</strong> and tracking patient outcomes through data-driven insights.</p>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#signupModal">
                        <i class="fas fa-user-plus me-1"></i> Sign Up
                    </button>
                    <a href="#success-rates" class="btn btn-outline-primary">
                        <i class="fas fa-chart-line me-1"></i> Success Rates
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image-wrapper rounded-4 overflow-hidden shadow-sm">
                    <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Medical Technology" class="img-fluid" style="height: 250px; width: 100%; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section - Compact Grid -->
<div class="bg-white py-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="stat-card-mini p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-mini me-2">
                            <i class="fas fa-hospital-user" style="color: #00bcd4;"></i>
                        </div>
                        <div>
                            <div class="stat-number-mini fw-bold">6</div>
                            <small class="text-muted">Hospitals</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card-mini p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-mini me-2">
                            <i class="fas fa-procedures" style="color: #26c6da;"></i>
                        </div>
                        <div>
                            <div class="stat-number-mini fw-bold">12.4k</div>
                            <small class="text-muted">Transplants</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card-mini p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-mini me-2">
                            <i class="fas fa-user-md" style="color: #4dd0e1;"></i>
                        </div>
                        <div>
                            <div class="stat-number-mini fw-bold">248</div>
                            <small class="text-muted">Specialists</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card-mini p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-mini me-2">
                            <i class="fas fa-chart-line" style="color: var(--icy-blue-600);"></i>
                        </div>
                        <div>
                            <div class="stat-number-mini fw-bold">86.5%</div>
                            <small class="text-muted">Success</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SUCCESS RATES SECTION - With Icons -->
<div id="success-rates" class="py-4" style="background: linear-gradient(135deg, #f8fcff 0%, #f0f9ff 100%);">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="h4 fw-bold text-gradient mb-1">Transplant Success Rates</h2>
                <p class="small text-muted mb-0">5-year patient survival · Updated March 2024</p>
            </div>
            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
                <i class="fas fa-chart-line me-1 text-primary"></i> 86.5% Avg
            </span>
        </div>
        
        <!-- Organ Cards with Icons -->
        <div class="row g-3" id="organCardsContainer"></div>
        
        <div class="mt-4 text-center">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1 text-primary"></i> Based on 12,451 transplants across 6 partner hospitals
            </small>
        </div>
    </div>
</div>

<!-- Partner Hospitals Section - All Hospitals Display (Clickable) -->
<div class="py-4">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="h4 fw-bold text-gradient mb-1">Partner Hospitals</h2>
                <p class="small text-muted mb-0">Click on any hospital to view complete information</p>
            </div>
            <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill">
                <i class="fas fa-building me-1"></i> 6 Verified Centers
            </span>
        </div>
        
        <div class="row g-3" id="hospitalCardsContainer">
            <!-- All 6 hospital cards will be inserted here (clickable) -->
        </div>
    </div>
</div>

<!-- Why Choose Us - Compact -->
<div class="py-4 bg-light">
    <div class="container">
        <h2 class="h4 fw-bold text-gradient mb-3">Why LifeSync</h2>
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="feature-mini p-3 bg-white rounded-3 border h-100">
                    <i class="fas fa-bolt mb-2" style="color: #00bcd4;"></i>
                    <h6 class="fw-bold mb-1">Real-time</h6>
                    <small class="text-muted">Instant matching</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="feature-mini p-3 bg-white rounded-3 border h-100">
                    <i class="fas fa-shield-alt mb-2" style="color: #26c6da;"></i>
                    <h6 class="fw-bold mb-1">Secure</h6>
                    <small class="text-muted">HIPAA compliant</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="feature-mini p-3 bg-white rounded-3 border h-100">
                    <i class="fas fa-chart-pie mb-2" style="color: #4dd0e1;"></i>
                    <h6 class="fw-bold mb-1">Analytics</h6>
                    <small class="text-muted">Outcome insights</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="feature-mini p-3 bg-white rounded-3 border h-100">
                    <i class="fas fa-headset mb-2" style="color: var(--icy-blue-600);"></i>
                    <h6 class="fw-bold mb-1">24/7 Support</h6>
                    <small class="text-muted">Dedicated team</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trusted by Professionals - With DUMMY Doctor Photos -->
<div class="py-4">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="h4 fw-bold text-gradient mb-1">Trusted by Professionals</h2>
                <p class="small text-muted mb-0">From leading transplant centers</p>
            </div>
            <div class="d-flex">
                <div class="me-2 px-2 py-1 bg-light rounded">
                    <i class="fas fa-star text-warning small"></i>
                    <i class="fas fa-star text-warning small"></i>
                    <i class="fas fa-star text-warning small"></i>
                    <i class="fas fa-star text-warning small"></i>
                    <i class="fas fa-star text-warning small"></i>
                    <span class="ms-1 small fw-bold">4.9</span>
                </div>
            </div>
        </div>
        
        <div class="row g-3" id="testimonialsContainer">
            <!-- Testimonials with dummy doctor photos will be inserted here -->
        </div>
    </div>
</div>

<!-- CTA - Compact -->
<div class="py-4">
    <div class="container">
        <div class="bg-gradient-primary rounded-4 p-4 text-white">
            <div class="row align-items-center g-3">
                <div class="col-sm-8">
                    <h5 class="fw-bold mb-1">Ready to make a difference?</h5>
                    <p class="small mb-0 opacity-75">Join 2,500+ healthcare professionals using LifeSync.</p>
                </div>
                <div class="col-sm-4 text-sm-end">
                    <button class="btn btn-light px-4" data-bs-toggle="modal" data-bs-target="#signupModal">
                        <i class="fas fa-user-plus me-1"></i> Sign Up Free
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hospital Details Modal -->
<div class="modal fade" id="hospitalDetailsModal" tabindex="-1" aria-labelledby="hospitalDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius: 1.5rem; overflow: hidden; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);">
                <h5 class="modal-title" id="hospitalDetailsModalLabel">
                    <i class="fas fa-hospital me-2"></i> <span id="modalHospitalName">Hospital Details</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="hospitalDetailsContent">
                <!-- Hospital details will be dynamically inserted here -->
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i> Close
                </button>
                <a href="#" id="modalHospitalWebsite" class="btn btn-primary" target="_blank">
                    <i class="fas fa-globe me-2"></i> Visit Website
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Mini Stat Cards */
.stat-card-mini {
    background: white;
    border-radius: 12px;
    border: 1px solid var(--icy-blue-100);
    transition: all 0.2s;
    height: 100%;
}

.stat-card-mini:hover {
    border-color: var(--icy-blue-300);
    background: var(--icy-blue-50);
}

.stat-icon-mini {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.stat-number-mini {
    font-size: 1.25rem;
    line-height: 1.2;
    color: var(--gray-900);
}

/* Organ Cards - With Icons */
.organ-card-icon {
    background: white;
    border-radius: 20px;
    border: none;
    padding: 1.5rem 0.75rem 1.25rem;
    transition: all 0.4s ease;
    height: 100%;
    box-shadow: 0 8px 20px rgba(0,0,0,0.02);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.organ-card-icon::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--organ-color, var(--icy-blue-400)), var(--organ-color-dark, var(--icy-blue-600)));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.organ-card-icon:hover::after {
    opacity: 1;
}

.organ-card-icon:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 32px rgba(2, 132, 199, 0.12);
}

.organ-icon-wrapper {
    width: 80px;
    height: 80px;
    margin: 0 auto 1rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--organ-bg, rgba(2, 132, 199, 0.1));
    color: var(--organ-color, var(--icy-blue-600));
    font-size: 2.5rem;
    transition: all 0.4s ease;
}

.organ-card-icon:hover .organ-icon-wrapper {
    transform: scale(1.1);
    background: var(--organ-color, var(--icy-blue-600));
    color: white;
}

.organ-name-icon {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.25rem;
}

.organ-rate-large {
    font-size: 2.2rem;
    font-weight: 800;
    line-height: 1;
    margin: 0.25rem 0 0.5rem;
    background: linear-gradient(135deg, var(--organ-color, var(--icy-blue-600)), var(--organ-color-dark, var(--icy-blue-800)));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.organ-transplant-count {
    font-size: 0.8rem;
    color: var(--gray-600);
    background: var(--icy-blue-50);
    padding: 0.35rem 1rem;
    border-radius: 50px;
    font-weight: 500;
    display: inline-block;
}

/* Progress bar */
.progress-organ {
    width: 100%;
    height: 8px;
    background-color: var(--icy-blue-100);
    border-radius: 4px;
    margin: 0.75rem 0 0.25rem;
    overflow: hidden;
}

.progress-bar-organ {
    height: 8px;
    border-radius: 4px;
    background: linear-gradient(90deg, var(--organ-color, var(--icy-blue-500)), var(--organ-color-dark, var(--icy-blue-700)));
    width: 0%;
    transition: width 1s ease;
}

/* Hospital Cards - Compact & Clickable */
.hospital-card-mini {
    background: white;
    border-radius: 16px;
    border: 1px solid var(--icy-blue-100);
    padding: 1.25rem;
    transition: all 0.3s ease;
    height: 100%;
    cursor: pointer;
    position: relative;
}

.hospital-card-mini:hover {
    border-color: var(--icy-blue-400);
    box-shadow: 0 12px 28px rgba(2, 132, 199, 0.15);
    transform: translateY(-4px);
}

.hospital-card-mini::after {
    content: '\f05a';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    top: 1rem;
    right: 1rem;
    color: var(--icy-blue-400);
    font-size: 0.9rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.hospital-card-mini:hover::after {
    opacity: 1;
}

.hospital-icon-mini {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--icy-blue-50);
    border-radius: 12px;
    color: var(--icy-blue-600);
    font-size: 1.5rem;
    transition: all 0.3s ease;
}

.hospital-card-mini:hover .hospital-icon-mini {
    background: var(--icy-blue-100);
    color: var(--icy-blue-700);
}

.hospital-name {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 0.1rem;
    color: var(--icy-blue-800);
}

.hospital-detail {
    font-size: 0.8rem;
    color: var(--gray-600);
}

.specialty-badge {
    background: var(--icy-blue-50);
    color: var(--icy-blue-700);
    padding: 0.25rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 500;
    display: inline-block;
}

/* Testimonial Cards - With Doctor Photos */
.testimonial-card-image {
    background: white;
    border-radius: 20px;
    border: 1px solid var(--icy-blue-100);
    padding: 1.5rem;
    transition: all 0.3s ease;
    height: 100%;
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
}

.testimonial-card-image:hover {
    border-color: var(--icy-blue-300);
    box-shadow: 0 12px 24px rgba(2, 132, 199, 0.08);
    transform: translateY(-4px);
}

.doctor-image-wrapper {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid white;
    box-shadow: 0 6px 12px rgba(0,0,0,0.08);
}

.doctor-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.testimonial-text {
    font-size: 0.9rem;
    line-height: 1.5;
    color: var(--gray-700);
    margin-bottom: 1rem;
    font-style: italic;
}

.doctor-name {
    font-size: 1rem;
    font-weight: 700;
    color: var(--icy-blue-800);
    margin-bottom: 0.1rem;
}

.doctor-title {
    font-size: 0.75rem;
    color: var(--icy-blue-600);
    font-weight: 600;
}

.hospital-name-small {
    font-size: 0.7rem;
    color: var(--gray-600);
}

/* Feature Mini */
.feature-mini {
    text-align: center;
    padding: 1.25rem 1rem;
    transition: all 0.3s ease;
}

.feature-mini:hover {
    border-color: var(--icy-blue-300) !important;
    background: white !important;
    transform: translateY(-3px);
}

.feature-mini i {
    font-size: 1.75rem;
}

/* Hospital Details Modal */
.hospital-detail-section {
    background: var(--icy-blue-50);
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
}

.hospital-detail-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border-radius: 10px;
    color: var(--icy-blue-600);
    font-size: 1.2rem;
}

.stat-badge {
    background: white;
    padding: 0.75rem;
    border-radius: 12px;
    border: 1px solid var(--icy-blue-100);
    text-align: center;
}

.stat-badge .stat-value {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--icy-blue-700);
    line-height: 1.2;
}

.stat-badge .stat-label {
    font-size: 0.75rem;
    color: var(--gray-600);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Background Utilities */
.bg-gradient-primary {
    background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);
}

.bg-primary-soft {
    background: rgba(2, 132, 199, 0.1);
    color: var(--icy-blue-700);
}

.text-primary {
    color: var(--icy-blue-600) !important;
}

.border {
    border-color: var(--icy-blue-100) !important;
}

/* Mobile Optimizations */
@media (max-width: 768px) {
    .hero-section .display-6 {
        font-size: 1.5rem;
    }
    
    .stat-number-mini {
        font-size: 1.1rem;
    }
    
    .organ-icon-wrapper {
        width: 70px;
        height: 70px;
        font-size: 2rem;
    }
    
    .organ-rate-large {
        font-size: 1.8rem;
    }
    
    .organ-name-icon {
        font-size: 1rem;
    }
    
    .testimonial-card-image {
        padding: 1.25rem;
    }
    
    .doctor-image-wrapper {
        width: 50px;
        height: 50px;
    }
}

@media (max-width: 576px) {
    .organ-icon-wrapper {
        width: 60px;
        height: 60px;
        font-size: 1.75rem;
    }
    
    .organ-rate-large {
        font-size: 1.6rem;
    }
    
    .feature-mini {
        padding: 1rem 0.75rem;
    }
    
    .feature-mini i {
        font-size: 1.5rem;
    }
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in-up {
    animation: fadeInUp 0.6s ease forwards;
}
</style>

<script>
// Home page specific JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Generate organ cards with icons
    generateOrganCardsWithIcons();
    
    // Generate compact hospital cards (all 6) - CLICKABLE
    if (typeof hospitalDatabase !== 'undefined') {
        generateCompactHospitalCards();
    } else {
        generateDummyHospitalCards();
    }
    
    // Generate testimonials with DUMMY doctor photos
    generateTestimonialsWithPhotos();
    
    // Animate stat numbers
    animateCompactStats();
});

// Generate organ cards with icons
function generateOrganCardsWithIcons() {
    const container = document.getElementById('organCardsContainer');
    if (!container) return;
    
    const organs = [
        { 
            id: 1, 
            name: "Heart", 
            icon: "fas fa-heart", 
            rate: 88, 
            color: "#00bcd4", 
            colorDark: "#0097a7", 
            bgColor: "rgba(0, 188, 212, 0.1)",
            transplantCount: 1245 
        },
        { 
            id: 2, 
            name: "Kidney", 
            icon: "fas fa-filter", 
            rate: 92, 
            color: "#26c6da", 
            colorDark: "#00acc1", 
            bgColor: "rgba(38, 198, 218, 0.1)",
            transplantCount: 5321 
        },
        { 
            id: 3, 
            name: "Liver", 
            icon: "fas fa-leaf", 
            rate: 85, 
            color: "#4dd0e1", 
            colorDark: "#00bcd4", 
            bgColor: "rgba(77, 208, 225, 0.1)",
            transplantCount: 2876 
        },
        { 
            id: 4, 
            name: "Pancreas", 
            icon: "fas fa-seedling", 
            rate: 78, 
            color: "#0ea5e9", 
            colorDark: "#0284c7", 
            bgColor: "rgba(14, 165, 233, 0.1)",
            transplantCount: 843 
        },
        { 
            id: 5, 
            name: "Cornea", 
            icon: "fas fa-eye", 
            rate: 95, 
            color: "#80deea", 
            colorDark: "#4dd0e1", 
            bgColor: "rgba(128, 222, 234, 0.1)",
            transplantCount: 6210 
        },
        { 
            id: 6, 
            name: "Lungs", 
            icon: "fas fa-lungs", 
            rate: 82, 
            color: "#b2ebf2", 
            colorDark: "#80deea", 
            bgColor: "rgba(178, 235, 242, 0.1)",
            transplantCount: 956 
        }
    ];
    
    container.innerHTML = '';
    
    organs.forEach((organ, index) => {
        const card = `
        <div class="col-6 col-lg-2 col-md-4">
            <div class="organ-card-icon fade-in-up" 
                 style="--organ-color: ${organ.color}; --organ-color-dark: ${organ.colorDark}; --organ-bg: ${organ.bgColor}; animation-delay: ${index * 0.1}s;">
                <div class="organ-icon-wrapper">
                    <i class="${organ.icon}"></i>
                </div>
                <h5 class="organ-name-icon">${organ.name}</h5>
                <div class="organ-rate-large">${organ.rate}%</div>
                <div class="progress-organ">
                    <div class="progress-bar-organ" style="width: ${organ.rate}%;"></div>
                </div>
                <span class="organ-transplant-count mt-2">
                    <i class="fas fa-procedures me-1"></i> ${organ.transplantCount.toLocaleString()}
                </span>
            </div>
        </div>`;
        container.innerHTML += card;
    });
}

// Generate testimonials with DUMMY doctor photos
function generateTestimonialsWithPhotos() {
    const container = document.getElementById('testimonialsContainer');
    if (!container) return;
    
    const testimonials = [
        {
            text: "LifeSync has revolutionized how we manage our transplant waitlist. The matching algorithm is incredibly accurate and has helped us reduce waiting times significantly.",
            doctor: "Dr. Sarah Chen",
            title: "Director of Transplant Surgery",
            hospital: "City General Hospital",
            image: "https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
            rating: 5
        },
        {
            text: "The analytics dashboard gives us unprecedented visibility into our transplant outcomes. We've been able to identify areas for improvement and increase our success rates by 12%.",
            doctor: "Dr. Michael Rodriguez",
            title: "Chief of Transplantation",
            hospital: "University Medical Center",
            image: "https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
            rating: 5
        },
        {
            text: "The coordination between hospitals has never been smoother. LifeSync's platform makes inter-hospital organ sharing seamless and efficient across our entire network.",
            doctor: "Dr. Emily Thompson",
            title: "Medical Director",
            hospital: "LifeCare Transplant Institute",
            image: "https://images.unsplash.com/photo-1622253692010-333f2da6031d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
            rating: 5
        }
    ];
    
    container.innerHTML = '';
    
    testimonials.forEach((testimonial, index) => {
        const card = `
        <div class="col-md-4">
            <div class="testimonial-card-image fade-in-up" style="animation-delay: ${index * 0.15}s;">
                <div class="d-flex align-items-center mb-3">
                    <div class="doctor-image-wrapper me-3">
                        <img src="${testimonial.image}" alt="${testimonial.doctor}" class="doctor-image" loading="lazy">
                    </div>
                    <div>
                        <div class="doctor-name">${testimonial.doctor}</div>
                        <div class="doctor-title">${testimonial.title}</div>
                        <div class="hospital-name-small">
                            <i class="fas fa-hospital me-1" style="color: var(--icy-blue-500);"></i> ${testimonial.hospital}
                        </div>
                    </div>
                </div>
                <div class="text-warning small mb-2">
                    ${'<i class="fas fa-star"></i>'.repeat(testimonial.rating)}
                </div>
                <p class="testimonial-text">"${testimonial.text}"</p>
                <div class="mt-2">
                    <span class="badge bg-primary-soft rounded-pill px-3 py-1">
                        <i class="fas fa-check-circle me-1" style="font-size: 0.7rem;"></i> Verified
                    </span>
                </div>
            </div>
        </div>`;
        container.innerHTML += card;
    });
}

// Generate compact hospital cards (ALL 6) - CLICKABLE
function generateCompactHospitalCards() {
    const container = document.getElementById('hospitalCardsContainer');
    if (!container) return;
    
    const hospitals = typeof hospitalDatabase !== 'undefined' ? hospitalDatabase : [
        {
            id: 1,
            name: "City General Hospital",
            address: "123 Medical Blvd, Cityville, ST 12345",
            phone: "(555) 123-4567",
            email: "transplant@citygeneral.org",
            specialties: "Heart, Kidney, Liver",
            established: "2015",
            code: "HOSP-001",
            location: "New York, NY",
            transplants: 48,
            donors: 127,
            recipients: 89,
            successRate: 94,
            status: "Active",
            beds: 450,
            transplantTeam: 28,
            contactPerson: "Dr. Sarah Johnson",
            contactEmail: "s.johnson@citygeneral.org",
            contactPhone: "(555) 123-4568",
            website: "https://www.citygeneral.org",
            adminName: "Michael Thompson",
            adminEmail: "m.thompson@citygeneral.org",
            adminPhone: "(555) 123-4569"
        },
        {
            id: 2,
            name: "University Medical Center",
            address: "456 Health Sciences Dr, University Town, ST 67890",
            phone: "(555) 234-5678",
            email: "organ.transplant@umc.edu",
            specialties: "Kidney, Pancreas, Cornea",
            established: "2010",
            code: "HOSP-002",
            location: "Los Angeles, CA",
            transplants: 62,
            donors: 156,
            recipients: 112,
            successRate: 97,
            status: "Active",
            beds: 620,
            transplantTeam: 35,
            contactPerson: "Dr. Michael Chen",
            contactEmail: "m.chen@umc.edu",
            contactPhone: "(555) 234-5679",
            website: "https://www.umc.edu",
            adminName: "Jennifer Rodriguez",
            adminEmail: "j.rodriguez@umc.edu",
            adminPhone: "(555) 234-5680"
        },
        {
            id: 3,
            name: "Hope Regional Hospital",
            address: "789 Hope Ave, Regional City, ST 11223",
            phone: "(555) 345-6789",
            email: "transplant@hoperegional.org",
            specialties: "Heart, Lungs, Liver",
            established: "2018",
            code: "HOSP-003",
            location: "Chicago, IL",
            transplants: 32,
            donors: 89,
            recipients: 45,
            successRate: 91,
            status: "Active",
            beds: 320,
            transplantTeam: 22,
            contactPerson: "Dr. Emily Rodriguez",
            contactEmail: "e.rodriguez@hoperegional.org",
            contactPhone: "(555) 345-6790",
            website: "https://www.hoperegional.org",
            adminName: "Robert Wilson",
            adminEmail: "r.wilson@hoperegional.org",
            adminPhone: "(555) 345-6791"
        },
        {
            id: 4,
            name: "LifeCare Transplant Institute",
            address: "101 Transplant Way, Med City, ST 44556",
            phone: "(555) 456-7890",
            email: "info@lifecare-transplant.org",
            specialties: "All Organs",
            established: "2008",
            code: "HOSP-004",
            location: "Houston, TX",
            transplants: 87,
            donors: 234,
            recipients: 156,
            successRate: 96,
            status: "Active",
            beds: 550,
            transplantTeam: 42,
            contactPerson: "Dr. Robert Williams",
            contactEmail: "r.williams@lifecare.org",
            contactPhone: "(555) 456-7891",
            website: "https://www.lifecare-transplant.org",
            adminName: "Sarah Chen",
            adminEmail: "s.chen@lifecare.org",
            adminPhone: "(555) 456-7892"
        },
        {
            id: 5,
            name: "Community Health Center",
            address: "202 Wellness St, Community Ville, ST 77889",
            phone: "(555) 567-8901",
            email: "transplant.department@communityhealth.org",
            specialties: "Kidney, Cornea",
            established: "2020",
            code: "HOSP-005",
            location: "Miami, FL",
            transplants: 25,
            donors: 67,
            recipients: 42,
            successRate: 89,
            status: "Active",
            beds: 280,
            transplantTeam: 18,
            contactPerson: "Dr. Amanda Garcia",
            contactEmail: "a.garcia@communityhealth.org",
            contactPhone: "(555) 567-8902",
            website: "https://www.communityhealth.org",
            adminName: "David Martinez",
            adminEmail: "d.martinez@communityhealth.org",
            adminPhone: "(555) 567-8903"
        },
        {
            id: 6,
            name: "Advanced Surgical Hospital",
            address: "303 Innovation Dr, Tech City, ST 99001",
            phone: "(555) 678-9012",
            email: "surgery.transplant@advancedsurgical.org",
            specialties: "Liver, Pancreas, Lungs",
            established: "2016",
            code: "HOSP-006",
            location: "San Francisco, CA",
            transplants: 41,
            donors: 112,
            recipients: 78,
            successRate: 93,
            status: "Active",
            beds: 380,
            transplantTeam: 26,
            contactPerson: "Dr. David Kim",
            contactEmail: "d.kim@advancedsurgical.org",
            contactPhone: "(555) 678-9013",
            website: "https://www.advancedsurgical.org",
            adminName: "Lisa Anderson",
            adminEmail: "l.anderson@advancedsurgical.org",
            adminPhone: "(555) 678-9014"
        }
    ];
    
    container.innerHTML = '';
    
    hospitals.forEach((hospital, index) => {
        const specialties = hospital.specialties.split(',').slice(0, 2);
        const specialtyDisplay = specialties.map(s => s.trim()).join(', ');
        const hasMore = hospital.specialties.split(',').length > 2;
        
        const card = `
        <div class="col-md-6 col-lg-4">
            <div class="hospital-card-mini fade-in-up" 
                 style="animation-delay: ${index * 0.1}s;"
                 onclick='showHospitalDetails(${JSON.stringify(hospital).replace(/'/g, "&#39;")})'
                 data-bs-toggle="modal"
                 data-bs-target="#hospitalDetailsModal">
                <div class="d-flex mb-2">
                    <div class="hospital-icon-mini me-2">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <h6 class="hospital-name">${hospital.name}</h6>
                            <span class="badge bg-success-soft text-success" style="font-size: 0.65rem; background: rgba(16, 185, 129, 0.1); padding: 0.25rem 0.5rem; border-radius: 50px;">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                        </div>
                        <div class="hospital-detail">
                            <i class="fas fa-map-marker-alt me-1" style="color: var(--icy-blue-500);"></i> 
                            ${hospital.address.split(',')[0]}
                        </div>
                    </div>
                </div>
                
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="specialty-badge">
                        <i class="fas fa-stethoscope me-1"></i>${specialtyDisplay}${hasMore ? ' +' + (hospital.specialties.split(',').length - 2) : ''}
                    </span>
                    <span class="specialty-badge">
                        <i class="fas fa-phone me-1"></i>${hospital.phone}
                    </span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top" style="border-color: var(--icy-blue-50) !important;">
                    <small class="text-muted">
                        <i class="fas fa-envelope me-1"></i>${hospital.email}
                    </small>
                    <small class="text-muted">
                        <i class="fas fa-calendar me-1"></i>Est. ${hospital.established}
                    </small>
                </div>
            </div>
        </div>`;
        container.innerHTML += card;
    });
}

// Show hospital details in modal
function showHospitalDetails(hospital) {
    // Set modal title
    document.getElementById('modalHospitalName').textContent = hospital.name;
    
    // Set website link
    const websiteLink = document.getElementById('modalHospitalWebsite');
    if (hospital.website) {
        websiteLink.href = hospital.website;
        websiteLink.style.display = 'inline-block';
    } else {
        websiteLink.href = '#';
        websiteLink.style.display = 'none';
    }
    
    // Generate detailed HTML content
    const detailsHTML = `
        <div class="row">
            <div class="col-md-8">
                <div class="d-flex align-items-center mb-4">
                    <div class="hospital-icon-mini me-3" style="width: 64px; height: 64px; font-size: 2rem;">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1" style="color: var(--icy-blue-800);">${hospital.name}</h4>
                        <span class="badge ${hospital.status === 'Active' ? 'bg-success' : 'bg-secondary'} me-2 px-3 py-2 rounded-pill">
                            <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i> ${hospital.status}
                        </span>
                        <span class="badge bg-primary-soft px-3 py-2 rounded-pill">
                            <i class="fas fa-qrcode me-1"></i> ${hospital.code || 'N/A'}
                        </span>
                    </div>
                </div>
                
                <div class="hospital-detail-section">
                    <h6 class="fw-bold mb-3" style="color: var(--icy-blue-800);">
                        <i class="fas fa-info-circle me-2"></i>Contact Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex">
                                <div class="hospital-detail-icon me-3">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Address</small>
                                    <span style="color: var(--gray-800);">${hospital.address}</span><br>
                                    <span style="color: var(--gray-700); font-size: 0.9rem;">${hospital.location || ''}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex">
                                <div class="hospital-detail-icon me-3">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Phone</small>
                                    <span style="color: var(--gray-800);">${hospital.phone}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex">
                                <div class="hospital-detail-icon me-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Email</small>
                                    <span style="color: var(--gray-800);">${hospital.email}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="hospital-detail-section">
                    <h6 class="fw-bold mb-3" style="color: var(--icy-blue-800);">
                        <i class="fas fa-stethoscope me-2"></i>Transplant Services
                    </h6>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Specialties</small>
                        <div class="d-flex flex-wrap gap-2">
                            ${hospital.specialties.split(',').map(s => 
                                `<span class="specialty-badge" style="background: var(--icy-blue-100); padding: 0.35rem 0.8rem; font-size: 0.8rem;">
                                    <i class="fas fa-check-circle me-1" style="color: var(--icy-blue-600);"></i>${s.trim()}
                                </span>`
                            ).join('')}
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-4">
                            <div class="stat-badge">
                                <div class="stat-value">${hospital.transplants || 0}</div>
                                <div class="stat-label">Transplants</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-badge">
                                <div class="stat-value">${hospital.donors || 0}</div>
                                <div class="stat-label">Donors</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-badge">
                                <div class="stat-value">${hospital.recipients || 0}</div>
                                <div class="stat-label">Recipients</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="bg-light p-3 rounded-3">
                    <h6 class="fw-bold mb-3" style="color: var(--icy-blue-800);">
                        <i class="fas fa-building me-2"></i>Hospital Details
                    </h6>
                    <div class="mb-3">
                        <small class="text-muted d-block">Established</small>
                        <span class="fw-bold">${hospital.established}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Total Beds</small>
                        <span class="fw-bold">${hospital.beds || 'N/A'}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Transplant Team</small>
                        <span class="fw-bold">${hospital.transplantTeam || 'N/A'} specialists</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Success Rate</small>
                        <span class="fw-bold" style="color: var(--success-green);">${hospital.successRate || 0}%</span>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: ${hospital.successRate || 0}%;"></div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6 class="fw-bold mb-3" style="color: var(--icy-blue-800);">
                        <i class="fas fa-user-tie me-2"></i>Contact Person
                    </h6>
                    <div class="mb-2">
                        <small class="text-muted d-block">Name</small>
                        <span>${hospital.contactPerson || 'N/A'}</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Email</small>
                        <span style="font-size: 0.8rem;">${hospital.contactEmail || 'N/A'}</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Phone</small>
                        <span>${hospital.contactPhone || 'N/A'}</span>
                    </div>
                    
                    <hr>
                    
                    <h6 class="fw-bold mb-3" style="color: var(--icy-blue-800);">
                        <i class="fas fa-user-cog me-2"></i>Administrator
                    </h6>
                    <div class="mb-2">
                        <small class="text-muted d-block">Name</small>
                        <span>${hospital.adminName || 'N/A'}</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Email</small>
                        <span style="font-size: 0.8rem;">${hospital.adminEmail || 'N/A'}</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Phone</small>
                        <span>${hospital.adminPhone || 'N/A'}</span>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('hospitalDetailsContent').innerHTML = detailsHTML;
}

// Fallback function for dummy hospital cards
function generateDummyHospitalCards() {
    generateCompactHospitalCards();
}

// Animate stat numbers
function animateCompactStats() {
    const statNumbers = document.querySelectorAll('.stat-number-mini');
    statNumbers.forEach(stat => {
        const finalValue = stat.textContent;
        if (finalValue.includes('k')) {
            const num = parseFloat(finalValue) * 1000;
            let start = 0;
            const timer = setInterval(() => {
                start += Math.ceil(num / 30);
                if (start >= num) {
                    stat.textContent = finalValue;
                    clearInterval(timer);
                } else {
                    stat.textContent = Math.floor(start / 1000) + '.' + Math.floor((start % 1000) / 100) + 'k';
                }
            }, 30);
        } else if (finalValue.includes('%')) {
            const num = parseFloat(finalValue);
            let start = 0;
            const timer = setInterval(() => {
                start += Math.ceil(num / 30);
                if (start >= num) {
                    stat.textContent = finalValue;
                    clearInterval(timer);
                } else {
                    stat.textContent = start + '%';
                }
            }, 30);
        } else {
            const num = parseInt(finalValue);
            let start = 0;
            const timer = setInterval(() => {
                start += Math.ceil(num / 30);
                if (start >= num) {
                    stat.textContent = finalValue;
                    clearInterval(timer);
                } else {
                    stat.textContent = start;
                }
            }, 30);
        }
    });
}

// Add bg-success-soft style if not exists
const style = document.createElement('style');
style.textContent = `
.bg-success-soft {
    background: rgba(16, 185, 129, 0.1) !important;
    color: #10b981 !important;
}
`;
document.head.appendChild(style);
</script>

<?php include 'includes/footer.php'; ?>