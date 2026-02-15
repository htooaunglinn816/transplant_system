
<?php
require_once 'includes/session.php';

// If user is admin, redirect to admin dashboard
if (isAdmin()) {
    header('Location: admin_dashboard.php');
    exit();
}

// If user is hospital admin, redirect to hospital dashboard
if (isHospitalAdmin()) {
    header('Location: hospital_dashboard.php');
    exit();
}

// If user is transplant user, redirect to user dashboard
if (isTransplantUser()) {
    header('Location: user_dashboard.php');
    exit();
}

// If not admin/hospital/transplant but logged in, show regular user dashboard
if (isLoggedIn()) {
    $pageTitle = 'Dashboard | LifeSync Transplant System';
    $currentPage = 'dashboard';
    
    include 'includes/header.php';
    include 'includes/sidebar.php';
    ?>
    
    <!-- Regular User Dashboard Content -->
    <div class="section">
        <div class="container">
            <h2 class="mb-4 text-gradient">Welcome to Your Dashboard</h2>
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 shadow-lg" style="border-radius: 1.25rem;">
                        <div class="card-body p-5 text-center">
                            <i class="fas fa-user-circle mb-4" style="font-size: 4rem; color: var(--primary-blue);"></i>
                            <h4 class="mb-3">Regular User Dashboard</h4>
                            <p class="mb-4">This is the dashboard for regular users. You can view your profile and access system features.</p>
                            <a href="profile.php" class="btn btn-primary">View Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php
    include 'includes/footer.php';
    exit();
}

// If not logged in, redirect to home
header('Location: home.php');
exit();
?>
