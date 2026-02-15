<?php
require_once 'includes/session.php';
requireTransplantUser();

$pageTitle = 'Profile | Transplant User';
$currentPage = 'user_profile';

// Get user info from session
$userName = $_SESSION['user_full_name'] ?? 'User One';
$userEmail = $_SESSION['user_email'] ?? 'testUser@gmail.com';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="text-center mb-3 text-gradient">Transplant User Profile</h2>
                <p class="text-center mb-5" style="font-size: 1.1rem; color: var(--gray-600);">Manage your contact information</p>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
                    <div class="card-body p-5">
                        <!-- Profile Header -->
                        <div class="text-center mb-5">
                            <div class="user-avatar-large mx-auto mb-3">
                                <?php echo strtoupper(substr($userName, 0, 1)); ?>
                            </div>
                            <h3 class="mb-2"><?php echo htmlspecialchars($userName); ?></h3>
                            <p class="text-muted">Transplant User</p>
                        </div>
                        
                        <!-- Profile Form -->
                        <form id="profileForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Full Name</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($userName); ?>" 
                                           style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Email Address</label>
                                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($userEmail); ?>" 
                                           style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Phone Number</label>
                                    <div class="input-group">
                                        <select class="form-select" style="max-width: 120px; border-radius: 0.75rem 0 0 0.75rem; border: 2px solid var(--icy-blue-200);">
                                            <option value="+95" selected>🇲🇲 +95</option>
                                            <option value="+1">🇺🇸 +1</option>
                                            <option value="+44">🇬🇧 +44</option>
                                        </select>
                                        <input type="tel" class="form-control" value="1234567890" id="phoneNumber"
                                               style="border-radius: 0 0.75rem 0.75rem 0; border: 2px solid var(--icy-blue-200);">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Date of Birth</label>
                                    <input type="date" class="form-control" value="1990-01-01" id="dob"
                                           style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Blood Type</label>
                                    <select class="form-control" id="bloodType" style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);">
                                        <option value="">Select blood type</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">National ID</label>
                                    <input type="text" class="form-control" id="nationalId"
                                           style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Address</label>
                                    <textarea class="form-control" rows="3" id="address" placeholder="Enter your full address"
                                              style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);"></textarea>
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label class="form-label" style="color: var(--gray-700); font-weight: 600;">Role</label>
                                    <input type="text" class="form-control" value="Transplant User" disabled 
                                           style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200); background-color: var(--gray-100);">
                                </div>
                                
                                <div class="col-12 mt-4">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i> Save Changes
                                        </button>
                                        <button type="button" onclick="resetPassword()" class="btn btn-outline-warning btn-lg">
                                            <i class="fas fa-key me-2"></i> Change Password
                                        </button>
                                    </div>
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
                
                const phoneNumber = document.getElementById('phoneNumber').value;
                const address = document.getElementById('address').value;
                
                if (!phoneNumber) {
                    alert('Please enter your phone number.');
                    return;
                }
                
                if (!address) {
                    alert('Please enter your address.');
                    return;
                }
                
                // Show success message
                showToast('Profile updated successfully!', 'success');
                
                // In a real application, you would send this data to the server
                console.log('Profile contact info updated');
            });
        }
        
        // Load saved data (simulated)
        const savedData = JSON.parse(localStorage.getItem('userProfileData') || '{}');
        if (savedData.phone) document.getElementById('phoneNumber').value = savedData.phone;
        if (savedData.dob) document.getElementById('dob').value = savedData.dob;
        if (savedData.bloodType) document.getElementById('bloodType').value = savedData.bloodType;
        if (savedData.nationalId) document.getElementById('nationalId').value = savedData.nationalId;
        if (savedData.address) document.getElementById('address').value = savedData.address;
    });
    
    function resetPassword() {
        const newPassword = prompt('Enter new password (min. 8 characters):');
        if (newPassword) {
            if (newPassword.length < 8) {
                alert('Password must be at least 8 characters long.');
                return;
            }
            
            const confirmPassword = prompt('Confirm new password:');
            if (confirmPassword === newPassword) {
                showToast('Password changed successfully!', 'success');
            } else {
                alert('Passwords do not match. Please try again.');
            }
        }
    }
    
    function showToast(message, type = 'info') {
        // Create toast element
        const toastId = 'toast-' + Date.now();
        const toastHtml = `
            <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0 position-fixed" 
                 style="z-index: 9999; bottom: 20px; right: 20px;" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;
        
        // Add to body
        document.body.insertAdjacentHTML('beforeend', toastHtml);
        
        // Show toast
        const toastEl = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
        
        // Remove after hide
        toastEl.addEventListener('hidden.bs.toast', function () {
            this.remove();
        });
    }
    
    // Save form data before submit
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        const formData = {
            phone: document.getElementById('phoneNumber').value,
            dob: document.getElementById('dob').value,
            bloodType: document.getElementById('bloodType').value,
            nationalId: document.getElementById('nationalId').value,
            address: document.getElementById('address').value
        };
        localStorage.setItem('userProfileData', JSON.stringify(formData));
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
    
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-blue) !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    .toast {
        min-width: 300px;
    }
    
    input[readonly] {
        background-color: var(--gray-100);
        cursor: not-allowed;
    }
</style>

<?php include 'includes/footer.php'; ?>