<?php
require_once 'includes/session.php';

// Check if hospital admin
if (!isHospitalAdmin()) {
    header('Location: home.php');
    exit();
}

$pageTitle = 'Hospital Profile | LifeSync Transplant System';
$currentPage = 'hospital_profile';

// Get hospital admin info
$hospitalAdminName = $_SESSION['hospital_admin_name'] ?? $_SESSION['user_email'] ?? 'Hospital Admin User';
$firstName = explode('@', $_SESSION['user_email'] ?? 'admin')[0];

// Create profile content
$content = '
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <!-- Hospital Information -->
        <div class="section-card mb-4">
            <div class="section-header">
                <h5 class="mb-0"><i class="fas fa-hospital me-2"></i> Hospital Information</h5>
            </div>
            <div class="p-4">
                <form id="hospitalProfileForm" onsubmit="event.preventDefault(); saveHospitalProfile();">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Hospital Name</label>
                            <input type="text" class="form-control" value="City General Hospital" id="hospitalName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hospital Code</label>
                            <input type="text" class="form-control" value="HOSP-001" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Admin Name</label>
                            <input type="text" class="form-control" value="' . htmlspecialchars($hospitalAdminName) . '" id="adminName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="' . htmlspecialchars($_SESSION['user_email']) . '" id="adminEmail" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" value="+1 (555) 123-4567" id="adminPhone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" value="New York, NY" id="hospitalLocation">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Change Password</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Current Password</label>
                                <input type="password" class="form-control" placeholder="Enter current password" id="currentPassword">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" placeholder="Enter new password" id="newPassword">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" placeholder="Confirm new password" id="confirmPassword">
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-hospital">
                            <i class="fas fa-save me-2"></i>
                            Save Changes
                        </button>
                        <button type="button" class="btn btn-outline-hospital" onclick="resetProfileForm()">
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Admin Profile Card -->
        <div class="section-card">
            <div class="section-header">
                <h5 class="mb-0"><i class="fas fa-user-md me-2"></i> Admin Profile</h5>
            </div>
            <div class="p-4">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        <div class="avatar-lg mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-600) 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem;">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h5 class="mb-1">' . htmlspecialchars($hospitalAdminName) . '</h5>
                        <p class="text-muted mb-3">Hospital Administrator</p>
                        <div class="badge bg-primary mb-4">
                            <i class="fas fa-hospital me-1"></i> Hospital Admin
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <h6 class="fw-semibold mb-2">Contact Information</h6>
                                <div class="bg-light rounded p-3">
                                    <p class="mb-2"><i class="fas fa-envelope me-2"></i> ' . htmlspecialchars($_SESSION['user_email']) . '</p>
                                    <p class="mb-2"><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</p>
                                    <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i> New York, NY</p>
                                </div>
                            </div>
                            <div class="col-12">
                                <h6 class="fw-semibold mb-2">Account Information</h6>
                                <div class="bg-light rounded p-3">
                                    <p class="mb-2"><i class="fas fa-calendar-alt me-2"></i> Last Login: ' . date('F j, Y, g:i a') . '</p>
                                    <p class="mb-2"><i class="fas fa-user-shield me-2"></i> Role: Hospital Administrator</p>
                                    <p class="mb-0"><i class="fas fa-hospital me-2"></i> Hospital: City General Hospital</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
}

.section-card {
    border: 2px solid var(--hospital-blue-200);
    border-radius: 1rem;
    margin-bottom: 1rem;
}

.section-header {
    background: var(--hospital-blue-50);
    padding: 1rem 1.5rem;
    border-bottom: 2px solid var(--hospital-blue-200);
    border-radius: 1rem 1rem 0 0;
}
</style>

<script>
function saveHospitalProfile() {
    const hospitalName = document.getElementById("hospitalName").value;
    const adminName = document.getElementById("adminName").value;
    const currentPassword = document.getElementById("currentPassword").value;
    const newPassword = document.getElementById("newPassword").value;
    const confirmPassword = document.getElementById("confirmPassword").value;
    
    // Check if changing password
    if (currentPassword || newPassword || confirmPassword) {
        if (!currentPassword) {
            showToast("Please enter current password", "error");
            return;
        }
        
        if (newPassword !== confirmPassword) {
            showToast("New passwords do not match", "error");
            return;
        }
        
        if (newPassword.length < 6) {
            showToast("New password must be at least 6 characters", "error");
            return;
        }
        
        // Clear password fields
        document.getElementById("currentPassword").value = "";
        document.getElementById("newPassword").value = "";
        document.getElementById("confirmPassword").value = "";
        
        showToast("Password changed successfully!", "success");
    }
    
    showToast("Profile updated successfully!", "success");
}

function resetProfileForm() {
    document.getElementById("hospitalProfileForm").reset();
    document.getElementById("hospitalName").value = "City General Hospital";
    document.getElementById("adminName").value = "' . htmlspecialchars($hospitalAdminName) . '";
    document.getElementById("adminEmail").value = "' . htmlspecialchars($_SESSION['user_email']) . '";
    showToast("Form reset to original values.", "info");
}
</script>
';

// Include the template
require_once 'hospital_admin_template.php';