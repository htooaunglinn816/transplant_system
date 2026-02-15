<nav id="sidebar" class="d-flex flex-column">
    <div class="sidebar-header">
        <a href="home.php" class="logo">
            <i class="bi bi-heart-pulse-fill logo-icon"></i>
            <div>
                <div class="logo-text">Life<span>Sync</span></div>
                <small style="color: var(--gray-600); font-size: 0.85rem;">Transplant Management</small>
            </div>
        </a>
        <button id="sidebarClose" title="Close sidebar">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="sidebar-nav flex-grow-1">
        <?php if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
                <!-- Admin Sidebar Menu -->
                <div class="nav-item">
                    <a href="admin_dashboard.php" class="nav-link <?php echo ($currentPage == 'admin_dashboard') ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="profile.php" class="nav-link <?php echo ($currentPage == 'profile') ? 'active' : ''; ?>">
                        <i class="fas fa-user nav-icon"></i>
                        <span>Profile</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="manage_accounts.php" class="nav-link <?php echo ($currentPage == 'manage_accounts') ? 'active' : ''; ?>">
                        <i class="fas fa-users-cog nav-icon"></i>
                        <span>Manage Accounts</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="about.php" class="nav-link <?php echo ($currentPage == 'about') ? 'active' : ''; ?>">
                        <i class="fas fa-info-circle nav-icon"></i>
                        <span>About System</span>
                    </a>
                </div>
                <!-- Removed Contact Us for Admin -->
                
            <?php elseif (isHospitalAdmin()): ?>
                <!-- Hospital Admin Sidebar Menu -->
                <div class="nav-item">
                    <a href="hospital_dashboard.php" class="nav-link <?php echo ($currentPage == 'hospital_dashboard') ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="hospital_profile.php" class="nav-link <?php echo ($currentPage == 'hospital_profile') ? 'active' : ''; ?>">
                        <i class="fas fa-user nav-icon"></i>
                        <span>Profile</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="manage_applicants.php" class="nav-link <?php echo ($currentPage == 'manage_applicants') ? 'active' : ''; ?>">
                        <i class="fas fa-users nav-icon"></i>
                        <span>Manage Applicants</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="hospital_notification.php" class="nav-link <?php echo ($currentPage == 'hospital_notifications') ? 'active' : ''; ?>">
                        <i class="fas fa-bell nav-icon"></i>
                        <span>Notifications</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="about.php" class="nav-link <?php echo ($currentPage == 'about') ? 'active' : ''; ?>">
                        <i class="fas fa-info-circle nav-icon"></i>
                        <span>About System</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="contact.php" class="nav-link <?php echo ($currentPage == 'contact') ? 'active' : ''; ?>">
                        <i class="fas fa-envelope nav-icon"></i>
                        <span>Contact Us</span>
                    </a>
                </div>
                
            <?php elseif (isTransplantUser()): ?>
                <!-- Transplant User Sidebar Menu (From Transplant_User.html) -->
                <div class="nav-item">
                    <a href="user_dashboard.php" class="nav-link <?php echo ($currentPage == 'user_dashboard') ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="user_profile.php" class="nav-link <?php echo ($currentPage == 'user_profile') ? 'active' : ''; ?>">
                        <i class="fas fa-user nav-icon"></i>
                        <span>Profile</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="user_notification.php" class="nav-link <?php echo ($currentPage == 'user_notification') ? 'active' : ''; ?>">
                        <i class="fas fa-bell nav-icon"></i>
                        <span>Notification</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="about.php" class="nav-link <?php echo ($currentPage == 'about') ? 'active' : ''; ?>">
                        <i class="fas fa-info-circle nav-icon"></i>
                        <span>About System</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="contact.php" class="nav-link <?php echo ($currentPage == 'contact') ? 'active' : ''; ?>">
                        <i class="fas fa-envelope nav-icon"></i>
                        <span>Contact Us</span>
                    </a>
                </div>
                
            <?php else: ?>
                <!-- Regular User Sidebar Menu -->
                <div class="nav-item">
                    <a href="dashboard.php" class="nav-link <?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="profile.php" class="nav-link <?php echo ($currentPage == 'profile') ? 'active' : ''; ?>">
                        <i class="fas fa-user nav-icon"></i>
                        <span>Profile</span>
                    </a>
                </div>
                <!-- REMOVED: Success Rates link -->
                <!-- REMOVED: Hospitals link -->
                <div class="nav-item">
                    <a href="about.php" class="nav-link <?php echo ($currentPage == 'about') ? 'active' : ''; ?>">
                        <i class="fas fa-info-circle nav-icon"></i>
                        <span>About System</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="contact.php" class="nav-link <?php echo ($currentPage == 'contact') ? 'active' : ''; ?>">
                        <i class="fas fa-envelope nav-icon"></i>
                        <span>Contact Us</span>
                    </a>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <!-- Guest Sidebar Menu -->
            <div class="nav-item">
                <a href="home.php" class="nav-link <?php echo ($currentPage == 'home') ? 'active' : ''; ?>">
                    <i class="fas fa-home nav-icon"></i>
                    <span>Home Page</span>
                </a>
            </div>
            <!-- REMOVED: Success Rates link for guests -->
            <!-- REMOVED: Hospitals link for guests -->
            <div class="nav-item">
                <a href="about.php" class="nav-link <?php echo ($currentPage == 'about') ? 'active' : ''; ?>">
                    <i class="fas fa-info-circle nav-icon"></i>
                    <span>About System</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="contact.php" class="nav-link <?php echo ($currentPage == 'contact') ? 'active' : ''; ?>">
                    <i class="fas fa-envelope nav-icon"></i>
                    <span>Contact Us</span>
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="sidebar-buttons">
        <?php if (isLoggedIn()): ?>
            <!-- Logout button for logged in users -->
            <a href="logout.php" class="btn btn-danger w-100">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
            <?php if (isAdmin()): ?>
                <div class="mt-2 text-center">
                    <small class="text-success">
                        <i class="fas fa-user-shield me-1"></i> Admin Mode
                    </small>
                </div>
            <?php elseif (isHospitalAdmin()): ?>
                <div class="mt-2 text-center">
                    <small class="text-primary">
                        <i class="fas fa-hospital me-1"></i> Hospital Admin Mode
                    </small>
                </div>
            <?php elseif (isTransplantUser()): ?>
                <div class="mt-2 text-center">
                    <small class="text-warning">
                        <i class="fas fa-user-md me-1"></i> Transplant User Mode
                    </small>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Login/Signup buttons for guests -->
            <a href="#login" class="btn btn-outline-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                <i class="fas fa-sign-in-alt me-2"></i> Login
            </a>
            <a href="#signup" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#signupModal">
                <i class="fas fa-user-plus me-2"></i> Sign Up
            </a>
        <?php endif; ?>
    </div>
</nav>

<!-- Main Content -->
<div id="main-content">
    <!-- Top Bar -->
    <div class="top-bar">
        <button id="sidebarToggle" title="Open sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <h4 class="page-title mb-0"><?php echo $pageTitle; ?></h4>
        <div class="ms-auto">
            <div class="d-flex align-items-center">
                <?php if (isLoggedIn()): ?>
                    <div class="me-3" style="color: <?php 
                        echo isAdmin() ? 'var(--success-green)' : 
                              (isHospitalAdmin() ? 'var(--primary-blue)' : 
                              (isTransplantUser() ? 'var(--warning-orange)' : 'var(--gray-600)')); 
                    ?>;">
                        <i class="fas <?php 
                            echo isAdmin() ? 'fa-user-shield' : 
                                  (isHospitalAdmin() ? 'fa-hospital' : 
                                  (isTransplantUser() ? 'fa-user-md' : 'fa-user-circle')); 
                        ?> me-2"></i>
                        <small><?php echo htmlspecialchars($_SESSION['user_email']); ?></small>
                    </div>
                <?php endif; ?>
                <div class="me-3" style="color: var(--gray-600);">
                    <i class="fas fa-calendar-alt me-2"></i>
                    <span id="currentDate"></span>
                </div>
            </div>
        </div>
    </div>
    