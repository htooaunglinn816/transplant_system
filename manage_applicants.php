<?php
require_once 'includes/session.php';

// Check if hospital admin
if (!isHospitalAdmin()) {
    header('Location: home.php');
    exit();
}

$pageTitle = 'Manage Applicants | LifeSync Transplant System';
$currentPage = 'manage_applicants';

// Get hospital admin info
$hospitalAdminName = $_SESSION['hospital_admin_name'] ?? $_SESSION['user_email'] ?? 'Hospital Admin User';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Manage Applicants Specific CSS -->
<link rel="stylesheet" href="assets/css/manage_applicants.css?v=<?php echo time(); ?>">

<style>
    /* Additional styles to match hospital dashboard */
    .btn-fixed-width {
        min-width: 80px !important;
        width: auto !important;
        text-align: center !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0.25rem 0.75rem !important;
    }
    
    .urgency-badge {
        padding: 0.2rem 0.6rem;
        border-radius: 2rem;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
        margin-left: 0.5rem;
    }
    
    .urgency-high {
        background: rgba(239, 68, 68, 0.2);
        color: #b91c1c;
        border: 1px solid rgba(239, 68, 68, 0.4);
    }
    
    .urgency-medium {
        background: rgba(245, 158, 11, 0.2);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.4);
    }
    
    .urgency-low {
        background: rgba(16, 185, 129, 0.2);
        color: #065f46;
        border: 1px solid rgba(16, 185, 129, 0.4);
    }
    
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
    }
    
    .status-pending {
        background: rgba(245, 158, 11, 0.15);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    
    .status-verified {
        background: rgba(16, 185, 129, 0.15);
        color: #065f46;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    
    .status-rejected {
        background: rgba(239, 68, 68, 0.15);
        color: #b91c1c;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .medical-record-card {
        border: 2px solid var(--hospital-blue-200);
        border-radius: 0.75rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
        background: white;
    }
    
    .medical-record-card:hover {
        border-color: var(--hospital-blue-400);
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.1);
    }
    
    .medical-record-header {
        background: var(--hospital-blue-50);
        padding: 1rem 1.25rem;
        border-bottom: 2px solid var(--hospital-blue-200);
        border-radius: 0.75rem 0.75rem 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .organ-kidney .medical-record-header { border-left: 4px solid #ef4444; }
    .organ-liver .medical-record-header { border-left: 4px solid #8b5cf6; }
    .organ-heart .medical-record-header { border-left: 4px solid #f59e0b; }
    .organ-lungs .medical-record-header { border-left: 4px solid #3b82f6; }
    .organ-pancreas .medical-record-header { border-left: 4px solid #10b981; }
    .organ-cornea .medical-record-header { border-left: 4px solid #6b7280; }
    
    .organ-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        margin: 0.25rem;
        border: 2px solid var(--hospital-blue-200);
        border-radius: 2rem;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
        font-weight: 500;
    }
    
    .organ-chip:hover {
        border-color: var(--hospital-blue-500);
        background: var(--hospital-blue-50);
        transform: translateY(-2px);
    }
    
    .organ-chip.selected {
        background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-600) 100%);
        color: white;
        border-color: var(--hospital-blue-600);
    }
    
    .organ-chip i {
        margin-right: 0.5rem;
        color: var(--hospital-blue-600);
    }
    
    .organ-chip.selected i {
        color: white;
    }
    
    .applicant-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1.5rem;
        border: 2px solid var(--hospital-blue-200);
        transition: all 0.3s;
        margin-bottom: 1rem;
        height: 100%;
    }
    
    .applicant-card:hover {
        border-color: var(--hospital-blue-300);
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.1);
        transform: translateY(-2px);
    }
    
    .btn-emergency {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        color: white;
        transition: all 0.3s;
    }
    
    .btn-emergency:hover {
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        transform: translateY(-2px);
        color: white;
    }
    
    .filter-section {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .filter-select {
        border: 2px solid var(--hospital-blue-200);
        border-radius: 0.5rem;
        padding: 0.375rem 2rem 0.375rem 0.75rem;
        font-size: 0.85rem;
        min-width: 140px;
    }
    
    .search-input {
        border: 2px solid var(--hospital-blue-200);
        border-radius: 0.5rem;
        padding: 0.375rem 0.75rem;
        font-size: 0.85rem;
        min-width: 200px;
    }
    
    .filter-select:focus,
    .search-input:focus {
        border-color: var(--hospital-blue-500);
        outline: none;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
    }
</style>

<!-- Manage Applicants Content -->
<div class="section">
    <div class="container">
        <!-- Page Header -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-700) 100%); color: white; border-radius: 1.25rem;">
                    <div class="card-body p-5">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-3">Manage Applicants</h2>
                                <p class="mb-0">Review, verify, and manage donor and recipient applicants.</p>
                                <p class="mt-2 mb-0"><i class="fas fa-info-circle me-1"></i> Click on any applicant card to view details. Use the emergency profile button for urgent cases.</p>
                                <p class="mt-2 mb-0"><i class="fas fa-check-circle me-1"></i> <strong>Status:</strong> Pending, Verified, Rejected | <strong>Urgency:</strong> High, Medium, Low</p>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="user-avatar-large mx-auto">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency Profile Section -->
        <div class="emergency-profile mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Emergency Profile Creation</h5>
                    <p class="mb-0 text-muted">Create emergency donor or recipient profile for urgent cases with complete medical records</p>
                </div>
                <button class="btn btn-emergency btn-fixed-width" onclick="createEmergencyProfile()">
                    <i class="fas fa-plus-circle me-2"></i>
                    Create Emergency
                </button>
            </div>
        </div>

        <!-- Applicants List -->
        <div class="section-card">
            <div class="section-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i> Donor & Recipient Applicants</h5>
                <div class="filter-section">
                    <select class="filter-select" id="filter-type" onchange="filterApplicants()">
                        <option value="all">All Applicants</option>
                        <option value="donor">Donors Only</option>
                        <option value="recipient">Recipients Only</option>
                        <option value="pending">Pending Only</option>
                        <option value="verified">Verified Only</option>
                        <option value="rejected">Rejected Only</option>
                    </select>
                    <input type="text" class="search-input" 
                           placeholder="Search by name or contact..." id="search-applicants" onkeyup="filterApplicants()">
                    <button class="btn btn-hospital btn-sm btn-fixed-width" onclick="refreshApplicants()">
                        <i class="fas fa-sync-alt me-1"></i> Refresh
                    </button>
                </div>
            </div>
            <div class="p-4">
                <div class="row g-4" id="applicants-list">
                    <!-- Applicants will be loaded dynamically via JavaScript -->
                    <div class="col-12 text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Loading applicant data...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Verify Applicant Modal - For multiple organs with medical records -->
<div class="modal fade" id="verifyModal" tabindex="-1" aria-labelledby="verifyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-600) 100%); color: white;">
                <h5 class="modal-title" id="verifyModalLabel">
                    <i class="fas fa-user-check me-2"></i> Verify Applicant & Complete Medical Records
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="applicantDetails"></div>
                
                <div class="mt-4">
                    <h5 style="color: var(--hospital-blue-600);">
                        <i class="fas fa-file-medical me-2"></i>Organ-Specific Medical Records
                    </h5>
                    <p class="text-muted small mb-3">Complete the medical records for each organ the applicant is donating/requiring.</p>
                    <div id="multiOrganMedicalRecords"></div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary btn-fixed-width" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-success btn-fixed-width" onclick="submitAllMedicalRecords()">
                    <i class="fas fa-check me-1"></i> Verify
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Emergency Profile Modal - Organ selection with medical record forms -->
<div class="modal fade" id="emergencyModal" tabindex="-1" aria-labelledby="emergencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                <h5 class="modal-title" id="emergencyModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i> Create Emergency Profile with Medical Records
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="emergencyForm">
                    <!-- Personal Information Section -->
                    <div class="card mb-4" style="border: 2px solid var(--hospital-blue-200); border-radius: 0.75rem;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3" style="color: var(--hospital-blue-600);">
                                <i class="fas fa-user-circle me-2"></i> Personal Information
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Profile Type</label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="profileType" id="donorType" value="donor" checked>
                                            <label class="form-check-label" for="donorType">
                                                <i class="fas fa-heart me-1" style="color: #ef4444;"></i> Donor
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="profileType" id="recipientType" value="recipient">
                                            <label class="form-check-label" for="recipientType">
                                                <i class="fas fa-user-plus me-1" style="color: #3b82f6;"></i> Recipient
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Full Name</label>
                                    <input type="text" class="form-control" placeholder="Enter full name" id="emergencyName" required style="border: 2px solid var(--hospital-blue-200);">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Age</label>
                                    <input type="number" class="form-control" placeholder="Enter age" id="emergencyAge" required min="18" max="100" style="border: 2px solid var(--hospital-blue-200);">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Blood Type</label>
                                    <select class="form-control" id="emergencyBlood" required style="border: 2px solid var(--hospital-blue-200);">
                                        <option value="">Select Blood Type</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Emergency Contact</label>
                                    <input type="text" class="form-control" placeholder="Emergency contact number" id="emergencyContact" required style="border: 2px solid var(--hospital-blue-200);">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Overall Urgency Level</label>
                                    <select class="form-control" id="emergencyUrgency" required style="border: 2px solid var(--hospital-blue-200);">
                                        <option value="high">High - Immediate need</option>
                                        <option value="medium">Medium - Within 24 hours</option>
                                        <option value="low">Low - Within 72 hours</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Status</label>
                                    <select class="form-control" id="emergencyStatus" style="border: 2px solid var(--hospital-blue-200);">
                                        <option value="active">Active</option>
                                        <option value="urgent">Urgent</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Organ Selection Section -->
                    <div class="card mb-4" style="border: 2px solid var(--hospital-blue-200); border-radius: 0.75rem;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3" style="color: var(--hospital-blue-600);">
                                <i class="fas fa-heartbeat me-2"></i> Organ Selection
                            </h6>
                            <label class="form-label fw-bold mb-2">Select Organs (Click to add medical record forms)</label>
                            <div class="organ-chips-container" id="emergencyOrganChips">
                                <!-- Organ chips will be loaded dynamically via JavaScript -->
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i> 
                                Click on an organ to add a medical record form. Click again to remove.
                                Each organ can have its own urgency level and verifying doctor.
                            </small>
                        </div>
                    </div>
                    
                    <!-- Organ Forms Container -->
                    <div id="emergencyOrganFormsContainer">
                        <!-- Medical record forms will be added dynamically -->
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary btn-fixed-width" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-emergency btn-fixed-width" onclick="submitEmergencyProfile()">
                    <i class="fas fa-plus-circle me-1"></i> Create
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast align-items-center text-white border-0" id="manageApplicantsToast" role="alert" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; background: var(--hospital-blue-600); border-radius: 0.75rem;">
    <div class="d-flex">
        <div class="toast-body" id="toastMessage"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
</div>

<!-- Manage Applicants JavaScript -->
<script src="assets/js/manage_applicants_data.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/manage_applicants.js?v=<?php echo time(); ?>"></script>

<script>
    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Manage Applicants page loaded');
        
        // Load organ chips for emergency modal
        if (typeof loadOrganChips === 'function') {
            loadOrganChips();
        }
        
        // Load applicants
        setTimeout(function() {
            if (typeof loadApplicants === 'function') {
                loadApplicants();
            }
        }, 100);
    });
    
    // Toast notification function
    function showToast(message, type = 'info') {
        const toast = document.getElementById('manageApplicantsToast');
        const toastMessage = document.getElementById('toastMessage');
        
        toastMessage.textContent = message;
        
        const colors = {
            success: '#10b981',
            error: '#ef4444',
            info: '#0284c7',
            warning: '#f59e0b'
        };
        
        toast.style.background = colors[type] || colors.info;
        
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        setTimeout(() => {
            bsToast.hide();
        }, 3000);
    }
    
    // Helper function to escape HTML
    function escapeHtml(text) {
        if (!text) return "";
        var div = document.createElement("div");
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Get icon for organ
    function getOrganIcon(organ) {
        var icons = {
            'Kidney': 'kidneys',
            'Liver': 'liver',
            'Heart': 'heart',
            'Lungs': 'lungs',
            'Pancreas': 'bacon',
            'Cornea': 'eye'
        };
        return icons[organ] || 'file-medical';
    }
</script>


<?php include 'includes/footer.php'; ?>