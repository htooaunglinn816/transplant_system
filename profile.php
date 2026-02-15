<?php
require_once 'includes/session.php';

// Check if admin
if (!isAdmin()) {
    header('Location: home.php');
    exit();
}

$pageTitle = 'Profile | LifeSync Transplant System';
$currentPage = 'profile'; // Add this line

// Get admin info
$adminName = $_SESSION['admin_name'] ?? $_SESSION['user_email'] ?? 'Admin User';
$firstName = explode('@', $_SESSION['user_email'] ?? 'admin')[0];
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Profile Page Content -->
<div class="section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="text-center mb-3 text-gradient">Admin Profile</h2>
                <p class="text-center mb-5" style="font-size: 1.1rem; color: var(--gray-600);">Manage your account information and settings</p>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
                    <div class="card-body p-5">
                        <!-- Profile Header -->
                        <div class="text-center mb-5">
                            <div class="user-avatar-large mx-auto mb-3">
                                <?php echo strtoupper(substr($firstName, 0, 1)); ?>
                            </div>
                            <h3 class="mb-2"><?php echo htmlspecialchars($adminName); ?></h3>
                            <p class="text-muted">System Administrator</p>
                        </div>
                        
                        <!-- Profile Form -->
                        <form id="profileForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">First Name</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($firstName); ?>" id="firstName" style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Last Name</label>
                                    <input type="text" class="form-control" value="Admin" id="lastName" style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Email Address</label>
                                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" id="email" style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Phone Number</label>
                                    <input type="tel" class="form-control" value="+1 (555) 123-4567" id="phone" style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Role</label>
                                    <input type="text" class="form-control" value="System Administrator" disabled style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200); background-color: var(--gray-100);">
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-save me-2"></i> Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            
            // Simple validation
            if (!firstName || !lastName || !email) {
                alert('Please fill in all required fields.');
                return;
            }
            
            // Show success message
            alert('Profile updated successfully!');
            
            // In a real application, you would send this data to the server
            console.log('Profile data:', { firstName, lastName, email, phone });
        });
    }
});
</script>

<style>
.user-avatar-large {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--icy-blue-400) 0%, var(--icy-blue-600) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
    font-weight: 700;
    border: 5px solid var(--icy-blue-100);
    box-shadow: 0 8px 24px rgba(2, 132, 199, 0.2);
}
</style>

<?php include 'includes/footer.php'; ?>