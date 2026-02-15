<?php
$pageTitle = 'Contact Us | LifeSync Transplant System';
$currentPage = 'contact';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Contact Header - Compact -->
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-primary-soft px-3 py-2 mb-3 rounded-pill">
                    <i class="fas fa-envelope me-1"></i> Contact Us
                </span>
                <h1 class="display-6 fw-bold mb-3 text-gradient">Get in Touch</h1>
                <p class="lead mb-0" style="color: var(--gray-700);">Have questions? Our team is here to help you 24/7.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex justify-content-lg-end">
                    <div class="bg-light rounded-3 p-3 d-inline-block">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-headset fa-2x text-primary me-3"></i>
                            <div>
                                <div class="fw-bold" style="color: var(--icy-blue-800);">24/7 Support</div>
                                <small class="text-muted">Always here for you</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Contact Cards -->
<div class="py-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="contact-card p-3 bg-white rounded-3 border h-100" data-bs-toggle="modal" data-bs-target="#phoneModal">
                    <div class="d-flex align-items-center mb-2">
                        <div class="contact-icon-wrapper me-2">
                            <i class="fas fa-phone-alt" style="color: #00bcd4;"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Phone</h6>
                    </div>
                    <p class="mb-1 fw-bold" style="color: var(--icy-blue-700);">(555) 123-4567</p>
                    <small class="text-muted">Mon-Fri, 8am-6pm</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card p-3 bg-white rounded-3 border h-100" data-bs-toggle="modal" data-bs-target="#emailModal">
                    <div class="d-flex align-items-center mb-2">
                        <div class="contact-icon-wrapper me-2">
                            <i class="fas fa-envelope" style="color: #26c6da;"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Email</h6>
                    </div>
                    <p class="mb-1 fw-bold" style="color: var(--icy-blue-700);">info@lifesync.org</p>
                    <small class="text-muted">24h response time</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card p-3 bg-white rounded-3 border h-100" data-bs-toggle="modal" data-bs-target="#officeModal">
                    <div class="d-flex align-items-center mb-2">
                        <div class="contact-icon-wrapper me-2">
                            <i class="fas fa-map-marker-alt" style="color: #4dd0e1;"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Office</h6>
                    </div>
                    <p class="mb-1 fw-bold" style="color: var(--icy-blue-700);">123 Medical Center Dr</p>
                    <small class="text-muted">Health City, HC 12345</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contact Form & Info -->
<div class="py-4 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="bg-white rounded-4 p-4 border">
                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle p-2 me-2" style="background: rgba(2, 132, 199, 0.1);">
                            <i class="fas fa-paper-plane text-primary"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-gradient">Send us a message</h5>
                    </div>
                    
                    <form id="contactForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control form-control-sm" id="name" placeholder="Your name" required style="border: 1px solid var(--icy-blue-200); padding: 0.6rem 1rem;">
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control form-control-sm" id="email" placeholder="Email address" required style="border: 1px solid var(--icy-blue-200); padding: 0.6rem 1rem;">
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control form-control-sm" id="subject" placeholder="Subject" style="border: 1px solid var(--icy-blue-200); padding: 0.6rem 1rem;">
                            </div>
                            <div class="col-12">
                                <textarea class="form-control form-control-sm" id="message" rows="4" placeholder="How can we help you?" required style="border: 1px solid var(--icy-blue-200); padding: 0.6rem 1rem;"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-paper-plane me-2"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                    <p class="small text-muted mt-3 mb-0">
                        <i class="fas fa-info-circle me-1"></i> We'll respond within 24 hours.
                    </p>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-lg-5">
                <div class="bg-white rounded-4 p-4 border h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle p-2 me-2" style="background: rgba(2, 132, 199, 0.1);">
                            <i class="fas fa-info-circle text-primary"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-gradient">Information</h5>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2" style="color: var(--icy-blue-800);"><i class="fas fa-building me-2"></i>Headquarters</h6>
                        <p class="mb-1 small">123 Medical Center Drive</p>
                        <p class="mb-1 small">Health City, HC 12345</p>
                        <p class="mb-0 small">United States</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2" style="color: var(--icy-blue-800);"><i class="fas fa-user-md me-2"></i>Clinical Support</h6>
                        <p class="mb-1 small"><i class="fas fa-phone me-2" style="color: var(--icy-blue-500);"></i> (555) 123-4568</p>
                        <p class="mb-0 small"><i class="fas fa-envelope me-2" style="color: var(--icy-blue-500);"></i> clinical@lifesync.org</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2" style="color: var(--icy-blue-800);"><i class="fas fa-shield-alt me-2"></i>HIPAA Compliance</h6>
                        <p class="mb-1 small"><i class="fas fa-phone me-2" style="color: var(--icy-blue-500);"></i> (555) 123-4569</p>
                        <p class="mb-0 small"><i class="fas fa-envelope me-2" style="color: var(--icy-blue-500);"></i> privacy@lifesync.org</p>
                    </div>
                    
                    <div class="bg-light p-3 rounded-3">
                        <h6 class="fw-bold mb-2 small"><i class="fas fa-clock me-2" style="color: var(--icy-blue-600);"></i>Business Hours</h6>
                        <div class="d-flex justify-content-between small">
                            <span>Monday - Friday</span>
                            <span class="fw-bold">8:00 AM - 6:00 PM</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span>Saturday</span>
                            <span class="fw-bold">9:00 AM - 2:00 PM</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span>Sunday</span>
                            <span class="fw-bold">Closed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Emergency Banner - High Visibility -->
<div class="py-4">
    <div class="container">
        <div class="emergency-banner rounded-4 p-3" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); box-shadow: 0 8px 20px rgba(220, 38, 38, 0.2); cursor: pointer;" data-bs-toggle="modal" data-bs-target="#emergencyModal">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    <div class="bg-white rounded-circle p-2" style="color: #dc2626;">
                        <i class="fas fa-phone-alt fa-fw"></i>
                    </div>
                </div>
                <div class="col">
                    <h6 class="fw-bold mb-0 text-white">🚨 Emergency Transplant Coordination</h6>
                    <small class="text-white opacity-90">24/7 hotline for urgent transplant cases</small>
                </div>
                <div class="col-auto">
                    <span class="fw-bold fs-5 text-white">(800) 555-ORGAN</span>
                </div>
                <div class="col-auto">
                    <span class="badge bg-white text-danger px-3 py-2 rounded-pill">
                        <i class="fas fa-arrow-right me-1"></i> Click for details
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Preview - Beautiful Modals -->
<div class="py-4 bg-light">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h2 class="h5 fw-bold text-gradient mb-0">Frequently Asked Questions</h2>
                <p class="small text-muted">Click on any question to see the answer</p>
            </div>
            <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill">
                <i class="fas fa-question-circle me-1"></i> 6 FAQs
            </span>
        </div>
        
        <div class="row g-3">
            <div class="col-md-4">
                <div class="faq-card p-3 bg-white rounded-3 border h-100" data-bs-toggle="modal" data-bs-target="#faq1Modal">
                    <div class="d-flex align-items-center mb-2">
                        <div class="faq-icon me-2">
                            <i class="fas fa-user-plus text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0 small">How do I register?</h6>
                    </div>
                    <p class="small text-muted mb-0">Click to learn about the registration process →</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="faq-card p-3 bg-white rounded-3 border h-100" data-bs-toggle="modal" data-bs-target="#faq2Modal">
                    <div class="d-flex align-items-center mb-2">
                        <div class="faq-icon me-2">
                            <i class="fas fa-shield-alt text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0 small">Is my data secure?</h6>
                    </div>
                    <p class="small text-muted mb-0">Click to see our security measures →</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="faq-card p-3 bg-white rounded-3 border h-100" data-bs-toggle="modal" data-bs-target="#faq3Modal">
                    <div class="d-flex align-items-center mb-2">
                        <div class="faq-icon me-2">
                            <i class="fas fa-handshake text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0 small">How do I partner?</h6>
                    </div>
                    <p class="small text-muted mb-0">Click for partnership information →</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="faq-card p-3 bg-white rounded-3 border h-100" data-bs-toggle="modal" data-bs-target="#faq4Modal">
                    <div class="d-flex align-items-center mb-2">
                        <div class="faq-icon me-2">
                            <i class="fas fa-tag text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0 small">What does it cost?</h6>
                    </div>
                    <p class="small text-muted mb-0">Click for pricing information →</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="faq-card p-3 bg-white rounded-3 border h-100" data-bs-toggle="modal" data-bs-target="#faq5Modal">
                    <div class="d-flex align-items-center mb-2">
                        <div class="faq-icon me-2">
                            <i class="fas fa-mobile-alt text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0 small">Mobile access?</h6>
                    </div>
                    <p class="small text-muted mb-0">Click for mobile information →</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="faq-card p-3 bg-white rounded-3 border h-100" data-bs-toggle="modal" data-bs-target="#faq6Modal">
                    <div class="d-flex align-items-center mb-2">
                        <div class="faq-icon me-2">
                            <i class="fas fa-headset text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-0 small">Need technical support?</h6>
                    </div>
                    <p class="small text-muted mb-0">Click for support options →</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Phone Modal -->
<div class="modal fade" id="phoneModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);">
                <h5 class="modal-title"><i class="fas fa-phone-alt me-2"></i> Phone Contact</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="display-1 text-primary mb-3" style="color: #00bcd4 !important;">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h4 class="fw-bold mb-2" style="color: var(--icy-blue-800);">(555) 123-4567</h4>
                <p class="mb-3" style="color: var(--gray-700);">Monday - Friday: 8:00 AM - 6:00 PM</p>
                <div class="bg-light p-3 rounded-3">
                    <p class="small mb-1"><i class="fas fa-clock me-2 text-primary"></i> Saturday: 9:00 AM - 2:00 PM</p>
                    <p class="small mb-0"><i class="fas fa-clock me-2 text-primary"></i> Sunday: Closed</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Email Modal -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #26c6da 0%, #00acc1 100%);">
                <h5 class="modal-title"><i class="fas fa-envelope me-2"></i> Email Contact</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="display-1 text-primary mb-3" style="color: #26c6da !important;">
                    <i class="fas fa-envelope"></i>
                </div>
                <h4 class="fw-bold mb-2" style="color: var(--icy-blue-800);">info@lifesync.org</h4>
                <p class="mb-3" style="color: var(--gray-700);">We respond within 24 hours</p>
                <div class="bg-light p-3 rounded-3">
                    <p class="small mb-1"><i class="fas fa-check-circle me-2 text-success"></i> General inquiries</p>
                    <p class="small mb-1"><i class="fas fa-check-circle me-2 text-success"></i> Partnership questions</p>
                    <p class="small mb-0"><i class="fas fa-check-circle me-2 text-success"></i> Technical support</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Office Modal -->
<div class="modal fade" id="officeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #4dd0e1 0%, #00bcd4 100%);">
                <h5 class="modal-title"><i class="fas fa-map-marker-alt me-2"></i> Office Location</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <div class="display-1 text-primary mb-3" style="color: #4dd0e1 !important;">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
                <h5 class="fw-bold text-center mb-3" style="color: var(--icy-blue-800);">Headquarters</h5>
                <div class="bg-light p-3 rounded-3">
                    <p class="mb-1 fw-bold">123 Medical Center Drive</p>
                    <p class="mb-1 fw-bold">Health City, HC 12345</p>
                    <p class="mb-0 fw-bold">United States</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Emergency Modal -->
<div class="modal fade" id="emergencyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid #dc2626;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i> Emergency Hotline</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="display-1 text-danger mb-3" style="color: #dc2626 !important;">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3 class="fw-bold mb-2" style="color: #b91c1c;">(800) 555-ORGAN</h3>
                <p class="mb-3 fw-bold">Available 24/7 · 365 days a year</p>
                <div class="bg-light p-3 rounded-3 text-start">
                    <p class="small mb-2"><i class="fas fa-check-circle me-2 text-danger"></i> Urgent transplant coordination</p>
                    <p class="small mb-2"><i class="fas fa-check-circle me-2 text-danger"></i> Donor organ transport</p>
                    <p class="small mb-2"><i class="fas fa-check-circle me-2 text-danger"></i> Emergency recipient matching</p>
                    <p class="small mb-0"><i class="fas fa-check-circle me-2 text-danger"></i> Critical patient support</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Modals -->
<div class="modal fade" id="faq1Modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i> Registration Process</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-primary-soft p-3 me-3">
                        <i class="fas fa-user-plus fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">How do I register?</h6>
                        <span class="badge bg-success-soft text-success">Free for healthcare providers</span>
                    </div>
                </div>
                <div class="bg-light p-3 rounded-3">
                    <h6 class="fw-bold mb-2 small">Steps to register:</h6>
                    <ol class="small mb-0" style="color: var(--gray-700);">
                        <li class="mb-1">Click the "Sign Up" button on the homepage</li>
                        <li class="mb-1">Fill in your full name and email address</li>
                        <li class="mb-1">Enter your phone number and address</li>
                        <li class="mb-1">Create a secure password</li>
                        <li class="mb-1">Accept our Terms of Service and Privacy Policy</li>
                        <li>Click "Create Account" to complete registration</li>
                    </ol>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="faq2Modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);">
                <h5 class="modal-title"><i class="fas fa-shield-alt me-2"></i> Security & Compliance</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-primary-soft p-3 me-3">
                        <i class="fas fa-shield-alt fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Is my data secure?</h6>
                        <span class="badge bg-success-soft text-success">HIPAA Compliant</span>
                    </div>
                </div>
                <div class="bg-light p-3 rounded-3">
                    <h6 class="fw-bold mb-2 small">Our security measures:</h6>
                    <ul class="small mb-0" style="color: var(--gray-700);">
                        <li class="mb-1"><span class="fw-bold">✓ 256-bit AES encryption</span> for data at rest</li>
                        <li class="mb-1"><span class="fw-bold">✓ TLS 1.3</span> for data in transit</li>
                        <li class="mb-1"><span class="fw-bold">✓ Multi-factor authentication</span> available</li>
                        <li class="mb-1"><span class="fw-bold">✓ Regular security audits</span> and penetration testing</li>
                        <li class="mb-1"><span class="fw-bold">✓ Business Associate Agreements</span> (BAAs)</li>
                        <li><span class="fw-bold">✓ Access controls</span> and activity logging</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="faq3Modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);">
                <h5 class="modal-title"><i class="fas fa-handshake me-2"></i> Hospital Partnership</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-primary-soft p-3 me-3">
                        <i class="fas fa-handshake fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">How do I become a partner?</h6>
                        <span class="badge bg-primary-soft text-primary">6+ Active Partners</span>
                    </div>
                </div>
                <div class="bg-light p-3 rounded-3">
                    <h6 class="fw-bold mb-2 small">Contact our Hospital Relations team:</h6>
                    <p class="mb-2 small"><i class="fas fa-envelope me-2 text-primary"></i> <span class="fw-bold">partnerships@lifesync.org</span></p>
                    <p class="mb-3 small"><i class="fas fa-phone me-2 text-primary"></i> <span class="fw-bold">(555) 123-4570</span></p>
                    <hr class="my-2">
                    <p class="small text-muted mb-0">We offer customized solutions for hospitals of all sizes, from community centers to large academic medical institutions.</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="faq4Modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);">
                <h5 class="modal-title"><i class="fas fa-tag me-2"></i> Pricing</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-primary-soft p-3 me-3">
                        <i class="fas fa-tag fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">What does it cost?</h6>
                        <span class="badge bg-success-soft text-success">Free for individuals</span>
                    </div>
                </div>
                <div class="bg-light p-3 rounded-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold">Individual Professionals:</span>
                        <span class="text-success fw-bold">FREE</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold">Small Hospitals:</span>
                        <span>Custom quote</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold">Large Medical Centers:</span>
                        <span>Enterprise pricing</span>
                    </div>
                    <hr class="my-2">
                    <p class="small text-muted mb-0">Contact our sales team for a personalized quote based on your organization's size and needs.</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="faq5Modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);">
                <h5 class="modal-title"><i class="fas fa-mobile-alt me-2"></i> Mobile Access</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-primary-soft p-3 me-3">
                        <i class="fas fa-mobile-alt fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Can I access on mobile?</h6>
                        <span class="badge bg-success-soft text-success">Fully Responsive</span>
                    </div>
                </div>
                <div class="bg-light p-3 rounded-3">
                    <h6 class="fw-bold mb-2 small">Supported devices:</h6>
                    <ul class="small mb-0" style="color: var(--gray-700);">
                        <li class="mb-1"><i class="fas fa-check-circle text-success me-2"></i> Smartphones (iOS & Android)</li>
                        <li class="mb-1"><i class="fas fa-check-circle text-success me-2"></i> Tablets & iPads</li>
                        <li class="mb-1"><i class="fas fa-check-circle text-success me-2"></i> Laptops & Desktops</li>
                    </ul>
                    <hr class="my-2">
                    <p class="small text-muted mb-0">Native iOS and Android apps are currently in development and coming soon!</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="faq6Modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);">
                <h5 class="modal-title"><i class="fas fa-headset me-2"></i> Technical Support</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-primary-soft p-3 me-3">
                        <i class="fas fa-headset fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Need technical support?</h6>
                        <span class="badge bg-success-soft text-success">24/7 Available</span>
                    </div>
                </div>
                <div class="bg-light p-3 rounded-3">
                    <h6 class="fw-bold mb-2 small">Contact our support team:</h6>
                    <p class="mb-2 small"><i class="fas fa-envelope me-2 text-primary"></i> <span class="fw-bold">support@lifesync.org</span></p>
                    <p class="mb-2 small"><i class="fas fa-phone me-2 text-primary"></i> <span class="fw-bold">(555) 123-4571</span></p>
                    <hr class="my-2">
                    <p class="small mb-0"><span class="fw-bold">Emergency hotline:</span> (800) 555-ORGAN (24/7)</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.contact-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.contact-card:hover {
    border-color: var(--icy-blue-400) !important;
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(2, 132, 199, 0.12);
    background: white;
}

.contact-icon-wrapper {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(2, 132, 199, 0.1);
    border-radius: 10px;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.contact-card:hover .contact-icon-wrapper {
    background: var(--icy-blue-600);
    color: white;
}

.contact-card:hover .contact-icon-wrapper i {
    color: white !important;
}

.form-control:focus {
    border-color: var(--icy-blue-400) !important;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15) !important;
}

.faq-card {
    transition: all 0.3s ease;
    cursor: pointer;
    border-left: 4px solid transparent;
}

.faq-card:hover {
    border-color: var(--icy-blue-400) !important;
    border-left: 4px solid var(--icy-blue-600) !important;
    background: white !important;
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(2, 132, 199, 0.12);
}

.faq-icon {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(2, 132, 199, 0.1);
    border-radius: 8px;
    font-size: 0.9rem;
}

.emergency-banner {
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.emergency-banner:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 32px rgba(220, 38, 38, 0.3) !important;
}

.bg-success-soft {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
}

.opacity-90 {
    opacity: 0.9;
}

@media (max-width: 768px) {
    .contact-card p.fw-bold {
        font-size: 0.9rem;
    }
    
    .emergency-banner .fs-5 {
        font-size: 1.1rem !important;
    }
}
</style>

<script>
// Contact page specific JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Contact form submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value || 'No subject';
            const message = document.getElementById('message').value;
            
            // Show success modal (you can create a modal for this or use alert temporarily)
            alert(`Thank you for contacting us, ${name}!\n\nWe have received your message and will respond within 24 hours.`);
            
            // Reset form
            this.reset();
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>