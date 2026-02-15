<?php
require_once 'includes/session.php';

// Check if hospital admin
if (!isHospitalAdmin()) {
    header('Location: home.php');
    exit();
}

$pageTitle = 'Hospital Dashboard | LifeSync Transplant System';
$currentPage = 'hospital_dashboard';

// Get hospital admin info
$hospitalAdminName = $_SESSION['hospital_admin_name'] ?? $_SESSION['user_email'] ?? 'Hospital Admin User';
$firstName = explode('@', $_SESSION['user_email'] ?? 'admin')[0];

$content = '
<!-- Include Hospital Dashboard CSS -->
<link rel="stylesheet" href="assets/css/hospital_dashboard.css?v=' . time() . '">

<!-- Welcome Message -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-700) 100%); color: white; border-radius: 1.25rem;">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-3">Welcome, ' . htmlspecialchars($firstName) . '!</h2>
                        <p class="mb-0">You are logged in as Hospital Administrator. Click the <i class="fas fa-eye"></i> icon or anywhere on the card to view medical records.</p>
                        <p class="mt-3 mb-0"><i class="fas fa-info-circle me-1"></i> All buttons now match original cancel button size (80px).</p>
                        <p class="mt-2 mb-0"><i class="fas fa-check-circle me-1"></i> <strong>Person Status:</strong> Active, Inactive, Urgent | <strong>Donor Organs:</strong> Available, Not Available, Urgent, Donated | <strong>Recipient Organs:</strong> Waiting, Urgent, Received</p>
                        <p class="mt-2 mb-0"><i class="fas fa-exclamation-triangle me-1"></i> <strong>Urgency Levels:</strong> High, Medium, Low</p>
                        <p class="mt-2 mb-0"><i class="fas fa-edit me-1"></i> <strong>Edit button:</strong> Click to edit medical records (includes urgency level)</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="user-avatar-large mx-auto">
                            <i class="fas fa-hospital"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-5">
    <div class="col-12">
        <h3 class="mb-4 text-gradient">Hospital Overview</h3>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-600) 100%);">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number">23</div>
            <div class="stat-label">Total Applicants</div>
            <div class="stat-change positive">+12%</div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-600) 100%);">
                <i class="fas fa-heart"></i>
            </div>
            <div class="stat-number">11</div>
            <div class="stat-label">Active Donors</div>
            <div class="stat-change positive">+8%</div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-600) 100%);">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="stat-number">12</div>
            <div class="stat-label">Active Recipients</div>
            <div class="stat-change neutral">-2%</div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-600) 100%);">
                <i class="fas fa-procedures"></i>
            </div>
            <div class="stat-number">26</div>
            <div class="stat-label">Active Transplants</div>
            <div class="stat-change positive">+15%</div>
        </div>
    </div>
</div>

<!-- Donors Section with Filter -->
<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="section-card">
            <div class="filter-bar">
                <div class="filter-group">
                    <span class="filter-label"><i class="fas fa-search me-1"></i>Search:</span>
                    <input type="text" id="donorSearch" class="filter-search" placeholder="Name or contact..." onkeyup="applyDonorFilter()">
                </div>
                <div class="filter-group">
                    <span class="filter-label"><i class="fas fa-tag me-1"></i>Status:</span>
                    <select id="donorStatusFilter" class="filter-select" onchange="applyDonorFilter()">
                        <option value="all">All Statuses</option>
                        <option value="available">Available</option>
                        <option value="not-available">Not Available</option>
                        <option value="urgent">Urgent</option>
                        <option value="donated">Donated</option>
                    </select>
                </div>
                <div class="filter-group">
                    <span class="filter-label"><i class="fas fa-heart me-1"></i>Organ:</span>
                    <select id="donorOrganFilter" class="filter-select" onchange="applyDonorFilter()">
                        <option value="all">All Organs</option>
                        <option value="Kidney">Kidney</option>
                        <option value="Liver">Liver</option>
                        <option value="Heart">Heart</option>
                        <option value="Lungs">Lungs</option>
                        <option value="Pancreas">Pancreas</option>
                        <option value="Cornea">Cornea</option>
                    </select>
                </div>
                <div class="filter-group">
                    <span class="filter-label"><i class="fas fa-exclamation-triangle me-1"></i>Urgency:</span>
                    <select id="donorUrgencyFilter" class="filter-select" onchange="applyDonorFilter()">
                        <option value="all">All Urgencies</option>
                        <option value="high">High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn-filter-clear" onclick="clearDonorFilter()">
                        <i class="fas fa-times me-1"></i>Clear
                    </button>
                </div>
            </div>
            <div class="section-header">
                <h5 class="mb-0"><i class="fas fa-heart me-2"></i> Hospital Donors</h5>
                <span class="badge bg-primary" id="donorCount">0</span>
            </div>
            <div class="p-3">
                <div class="scrollable-container" id="donorsContainer" style="max-height: 450px; overflow-y: auto; padding-right: 0.5rem;">
                    <!-- Donors will be loaded dynamically by JavaScript -->
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading donor data...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recipients Section with Filter -->
    <div class="col-12 col-lg-6">
        <div class="section-card">
            <div class="filter-bar">
                <div class="filter-group">
                    <span class="filter-label"><i class="fas fa-search me-1"></i>Search:</span>
                    <input type="text" id="recipientSearch" class="filter-search" placeholder="Name or contact..." onkeyup="applyRecipientFilter()">
                </div>
                <div class="filter-group">
                    <span class="filter-label"><i class="fas fa-tag me-1"></i>Status:</span>
                    <select id="recipientStatusFilter" class="filter-select" onchange="applyRecipientFilter()">
                        <option value="all">All Statuses</option>
                        <option value="waiting">Waiting</option>
                        <option value="urgent">Urgent</option>
                        <option value="received">Received</option>
                    </select>
                </div>
                <div class="filter-group">
                    <span class="filter-label"><i class="fas fa-user-plus me-1"></i>Organ:</span>
                    <select id="recipientOrganFilter" class="filter-select" onchange="applyRecipientFilter()">
                        <option value="all">All Organs</option>
                        <option value="Kidney">Kidney</option>
                        <option value="Liver">Liver</option>
                        <option value="Heart">Heart</option>
                        <option value="Lungs">Lungs</option>
                        <option value="Pancreas">Pancreas</option>
                        <option value="Cornea">Cornea</option>
                    </select>
                </div>
                <div class="filter-group">
                    <span class="filter-label"><i class="fas fa-exclamation-triangle me-1"></i>Urgency:</span>
                    <select id="recipientUrgencyFilter" class="filter-select" onchange="applyRecipientFilter()">
                        <option value="all">All Urgencies</option>
                        <option value="high">High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn-filter-clear" onclick="clearRecipientFilter()">
                        <i class="fas fa-times me-1"></i>Clear
                    </button>
                </div>
            </div>
            <div class="section-header">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i> Hospital Recipients</h5>
                <span class="badge bg-primary" id="recipientCount">0</span>
            </div>
            <div class="p-3">
                <div class="scrollable-container" id="recipientsContainer" style="max-height: 450px; overflow-y: auto; padding-right: 0.5rem;">
                    <!-- Recipients will be loaded dynamically by JavaScript -->
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading recipient data...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Medical Records Modal - EMPTY container that will be filled by JavaScript -->
<div class="modal fade" id="medicalRecordsModal" tabindex="-1" aria-labelledby="medicalRecordsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="medicalRecordsModalLabel">
                    <i class="fas fa-file-medical me-2"></i>
                    <span id="modalPersonName"></span> - <span id="modalPersonType"></span> Medical Records
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="medicalRecordsContainer">
                    <!-- Medical records will be loaded dynamically by JavaScript -->
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Loading medical records...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary btn-fixed-width" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Include Hospital Dashboard Data -->
<script src="assets/js/hospital_dashboard_data.js?v=' . time() . '"></script>

<!-- Include Hospital Dashboard JavaScript (loaded before inline script) -->
<script src="assets/js/hospital_dashboard.js?v=' . time() . '"></script>

<script>
// Helper function to escape HTML
function escapeHtml(text) {
    if (!text) return "";
    var div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

// Initialize when page loads
document.addEventListener("DOMContentLoaded", function() {
    console.log("DOM loaded, initializing dashboard...");
    
    // Small delay to ensure scripts are loaded
    setTimeout(function() {
        // Initial render with all data
        renderFilteredDonorCards();
        renderFilteredRecipientCards();
        console.log("Hospital Dashboard - Edit buttons with urgency levels");
    }, 100);
});
</script>
';

require_once 'hospital_admin_template.php';
?>