<!-- Profile Section -->
<section class="content-area profile-section" id="profile-section">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="profile-card">
                <div class="profile-avatar-large" id="profile-avatar">
                    <?php echo $avatarInitial; ?>
                </div>
                <h3 class="text-center mb-1 fw-bold" id="profile-name">
                    <?php echo htmlspecialchars($firstName); ?> Admin
                </h3>
                <p class="text-center text-muted mb-4">System Administrator</p>
                <form id="profile-form" onsubmit="event.preventDefault(); saveProfile();">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($firstName); ?>" id="first-name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" value="Admin" id="last-name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" id="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" value="+1 (555) 123-4567" id="phone">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="System Administrator" disabled>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary-custom text-white">
                                <i class="bi bi-check-lg me-2"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Home Page Section -->
<section class="content-area profile-section" id="home-section">
    <div class="text-center py-5">
        <div class="mb-4" style="position: relative; display: inline-block;">
            <div style="position: absolute; width: 150px; height: 150px; background: radial-gradient(circle, rgba(0, 172, 193, 0.2) 0%, transparent 70%); border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%);"></div>
            <i class="bi bi-house-heart-fill" style="font-size: 6rem; color: #00acc1; filter: drop-shadow(0 4px 8px rgba(0, 172, 193, 0.3)); position: relative;"></i>
        </div>
        <h2 class="mb-3 fw-bold" style="color: #004d61;">Home Page</h2>
        <p class="text-muted mb-4" style="font-size: 1.0625rem;">This is the main landing page of the system.</p>
        <a href="home.php" class="btn btn-primary-custom text-white">
            <i class="bi bi-box-arrow-up-right me-2"></i>Go to Home Page
        </a>
    </div>
</section>

<!-- Manage Accounts Section -->
<section class="content-area manage-section" id="manage-section">
    <div class="row g-4">
        <!-- Create Hospital Account -->
        <div class="col-12 col-lg-6">
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-plus-circle-fill me-2" style="color: #0284c7;"></i>Create Hospital Account</h3>
                </div>
                <div class="p-4">
                    <form id="create-hospital-form">
                        <div class="mb-3">
                            <label class="form-label">Hospital Name</label>
                            <input type="text" class="form-control" placeholder="Enter hospital name" id="hospital-name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hospital Email</label>
                            <input type="email" class="form-control" placeholder="hospital@example.com" id="hospital-email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hospital Code</label>
                            <input type="text" class="form-control" placeholder="e.g., HOSP-001" id="hospital-code" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" placeholder="City, State" id="hospital-location" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom text-white w-100">
                            <i class="bi bi-plus-lg me-2"></i>Create Account
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Hospital Accounts List -->
        <div class="col-12 col-lg-6">
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-building-fill me-2" style="color: #0284c7;"></i>Hospital Accounts</h3>
                </div>
                <div class="p-4" id="hospital-list">
                    <div class="hospital-card mb-3" data-hospital-id="1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">City General Hospital</h6>
                                <small class="text-muted d-block">HOSP-001 • New York, NY</small>
                                <small class="text-muted">citygeneral@hospital.org</small>
                            </div>
                            <button class="btn btn-danger-custom text-white btn-sm ms-2" onclick="deleteHospital(1, 'City General Hospital')">
                                <i class="bi bi-trash-fill me-1"></i>Delete
                            </button>
                        </div>
                    </div>
                    <!-- More hospital cards... -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About System Section -->
<section class="content-area profile-section" id="about-section">
    <div class="text-center py-5">
        <div class="mb-4" style="position: relative; display: inline-block;">
            <div style="position: absolute; width: 150px; height: 150px; background: radial-gradient(circle, rgba(0, 172, 193, 0.2) 0%, transparent 70%); border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%);"></div>
            <i class="bi bi-info-circle-fill" style="font-size: 6rem; color: #00acc1; filter: drop-shadow(0 4px 8px rgba(0, 172, 193, 0.3)); position: relative;"></i>
        </div>
        <h2 class="mb-3 fw-bold" style="color: #004d61;">About System</h2>
        <p class="text-muted mb-4" style="font-size: 1.0625rem;">Information about the Transplant Management System.</p>
        <a href="about.php" class="btn btn-primary-custom text-white">
            <i class="bi bi-box-arrow-up-right me-2"></i>Go to About Page
        </a>
    </div>
</section>

<!-- Contact Us Section -->
<section class="content-area profile-section" id="contact-section">
    <div class="text-center py-5">
        <div class="mb-4" style="position: relative; display: inline-block;">
            <div style="position: absolute; width: 150px; height: 150px; background: radial-gradient(circle, rgba(0, 172, 193, 0.2) 0%, transparent 70%); border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%);"></div>
            <i class="bi bi-envelope-fill" style="font-size: 6rem; color: #00acc1; filter: drop-shadow(0 4px 8px rgba(0, 172, 193, 0.3)); position: relative;"></i>
        </div>
        <h2 class="mb-3 fw-bold" style="color: #004d61;">Contact Us</h2>
        <p class="text-muted mb-4" style="font-size: 1.0625rem;">Get in touch with the system administrators.</p>
        <a href="contact.php" class="btn btn-primary-custom text-white">
            <i class="bi bi-box-arrow-up-right me-2"></i>Go to Contact Page
        </a>
    </div>
</section>