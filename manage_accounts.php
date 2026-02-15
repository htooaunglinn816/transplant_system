<?php
require_once 'includes/session.php';

// Check if admin
if (!isAdmin()) {
    header('Location: home.php');
    exit();
}

$pageTitle = 'Manage Accounts | LifeSync Transplant System';
$currentPage = 'manage_accounts';

// Get admin info
$adminName = $_SESSION['admin_name'] ?? $_SESSION['user_email'] ?? 'Admin User';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Manage Accounts Page Content -->
<div class="section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="text-center mb-3 text-gradient">Manage Hospital Accounts</h2>
                <p class="text-center mb-5" style="font-size: 1.1rem; color: var(--gray-600);">Create and manage hospital partner accounts</p>
            </div>
        </div>
        
        <div class="row">
            <!-- Create Hospital Account -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-lg h-100" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
                    <div class="card-header" style="background: linear-gradient(135deg, #f8fbfc 0%, #f1f8f9 100%); border-bottom: 2px solid var(--icy-blue-200);">
                        <h5 class="mb-0">Create Hospital Account</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="create-form-container">
                            <form id="createHospitalForm">
                                <div class="form-section">
                                    <h6 class="section-title">Hospital Information</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Hospital Name *</label>
                                        <input type="text" class="form-control" placeholder="Enter hospital name" id="hospitalName" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Hospital Email *</label>
                                        <input type="email" class="form-control" placeholder="hospital@example.com" id="hospitalEmail" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Location *</label>
                                        <input type="text" class="form-control" placeholder="City, State" id="hospitalLocation" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control" placeholder="Full address" id="hospitalAddress" rows="2"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" placeholder="(555) 123-4567" id="hospitalPhone">
                                    </div>
                                </div>
                                
                                <div class="form-section">
                                    <h6 class="section-title">Transplant Specialties *</h6>
                                    <div class="mb-3">
                                        <div class="organ-selector">
                                            <div class="organ-options">
                                                <button type="button" class="organ-option" data-organ="Liver" onclick="toggleOrgan(this)">Liver</button>
                                                <button type="button" class="organ-option" data-organ="Pancreas" onclick="toggleOrgan(this)">Pancreas</button>
                                                <button type="button" class="organ-option" data-organ="Heart" onclick="toggleOrgan(this)">Heart</button>
                                                <button type="button" class="organ-option" data-organ="Cornea" onclick="toggleOrgan(this)">Cornea</button>
                                                <button type="button" class="organ-option" data-organ="Lungs" onclick="toggleOrgan(this)">Lungs</button>
                                                <button type="button" class="organ-option" data-organ="Kidney" onclick="toggleOrgan(this)">Kidney</button>
                                            </div>
                                            <input type="hidden" id="selectedOrgans" value="">
                                            <div class="selected-organs" id="selectedOrgansDisplay">
                                                <span class="selected-organs-empty">No organs selected</span>
                                            </div>
                                            <small class="text-muted">Click organs to select/deselect. At least one required.</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-section">
                                    <h6 class="section-title">Hospital Administrator</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Admin Name *</label>
                                        <input type="text" class="form-control" placeholder="Enter administrator name" id="adminName" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Admin Email *</label>
                                        <input type="email" class="form-control" placeholder="admin@hospital.org" id="adminEmail" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Admin Phone</label>
                                        <input type="tel" class="form-control" placeholder="(555) 123-4567" id="adminPhone">
                                    </div>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary w-100">
                                        Create Hospital Account
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary w-100 mt-2" onclick="resetForm()">
                                        Reset Form
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Hospital Accounts List -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-lg h-100" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f8fbfc 0%, #f1f8f9 100%); border-bottom: 2px solid var(--icy-blue-200);">
                        <div>
                            <h5 class="mb-0">Hospital Accounts</h5>
                            <small class="text-muted" id="hospitalStats">Loading...</small>
                        </div>
                        <div>
                            <span class="badge bg-primary" id="hospitalCount">0</span>
                        </div>
                    </div>
                    <div class="card-body p-4" style="height: 500px; overflow: hidden;">
                        <div class="mb-3">
                            <input type="text" class="form-control search-input" placeholder="Search hospitals by name or location..." id="hospitalSearch">
                        </div>
                        <div id="hospitalList" class="hospital-list-container">
                            <!-- Hospital cards will be loaded dynamically -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hospital Details Modal -->
<div class="modal fade" id="hospitalDetailsModal" tabindex="-1" aria-labelledby="hospitalDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 1rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-gradient" id="hospitalDetailsModalLabel">Hospital Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="hospital-details-container" id="hospitalDetailsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 1rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">Delete Hospital</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p id="deleteMessage">Are you sure you want to delete this hospital account?</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/hospitals_data.js"></script>
<script>
let hospitalToDelete = null;
let selectedOrgans = new Set();

document.addEventListener('DOMContentLoaded', function() {
    // Load existing hospitals
    loadHospitalAccounts();
    
    // Setup form submission
    const createHospitalForm = document.getElementById('createHospitalForm');
    if (createHospitalForm) {
        createHospitalForm.addEventListener('submit', function(e) {
            e.preventDefault();
            createHospitalAccount();
        });
    }
    
    // Setup search functionality
    const hospitalSearch = document.getElementById('hospitalSearch');
    if (hospitalSearch) {
        hospitalSearch.addEventListener('input', function() {
            filterHospitals(this.value);
        });
    }
    
    // Delete confirmation
    const confirmDeleteBtn = document.getElementById('confirmDelete');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            if (hospitalToDelete) {
                const deletedHospital = deleteHospital(hospitalToDelete.id);
                if (deletedHospital) {
                    loadHospitalAccounts();
                    showToast(`Hospital "${deletedHospital.name}" deleted successfully.`, 'danger');
                }
                hospitalToDelete = null;
            }
            $('#deleteModal').modal('hide');
        });
    }
});

function toggleOrgan(button) {
    const organ = button.getAttribute('data-organ');
    
    if (selectedOrgans.has(organ)) {
        selectedOrgans.delete(organ);
        button.classList.remove('selected');
    } else {
        selectedOrgans.add(organ);
        button.classList.add('selected');
    }
    
    updateSelectedOrgansDisplay();
}

function updateSelectedOrgansDisplay() {
    const display = document.getElementById('selectedOrgansDisplay');
    const hiddenInput = document.getElementById('selectedOrgans');
    
    if (selectedOrgans.size === 0) {
        display.innerHTML = '<span class="selected-organs-empty">No organs selected</span>';
        hiddenInput.value = '';
    } else {
        const organsArray = Array.from(selectedOrgans);
        display.innerHTML = organsArray.map(organ => 
            `<span class="organ-tag">${organ}</span>`
        ).join('');
        hiddenInput.value = organsArray.join(', ');
    }
}

function resetForm() {
    document.getElementById('createHospitalForm').reset();
    selectedOrgans.clear();
    updateSelectedOrgansDisplay();
    document.querySelectorAll('.organ-option').forEach(btn => {
        btn.classList.remove('selected');
    });
    showToast('Form has been reset.', 'info');
}

function loadHospitalAccounts() {
    const hospitals = getAllHospitals();
    const hospitalList = document.getElementById('hospitalList');
    const hospitalCount = document.getElementById('hospitalCount');
    const hospitalStats = document.getElementById('hospitalStats');
    
    hospitalList.innerHTML = '';
    hospitalCount.textContent = hospitals.length;
    
    // Calculate statistics
    const totalTransplants = hospitals.reduce((sum, h) => sum + h.transplants, 0);
    const avgSuccessRate = Math.round(hospitals.reduce((sum, h) => sum + h.successRate, 0) / hospitals.length);
    
    hospitalStats.textContent = `${totalTransplants} total transplants • ${avgSuccessRate}% avg success`;
    
    if (hospitals.length === 0) {
        hospitalList.innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">🏥</div>
                <div class="empty-state-title">No Hospitals Yet</div>
                <div class="empty-state-text">Create your first hospital account to get started</div>
            </div>
        `;
        return;
    }
    
    hospitals.forEach(hospital => {
        const specialties = hospital.specialties.split(', ').map(s => s.trim());
        
        const hospitalCard = `
        <div class="hospital-list-item" data-id="${hospital.id}" data-name="${hospital.name.toLowerCase()}" data-location="${hospital.location.toLowerCase()}">
            <div class="hospital-item-header">
                <div class="hospital-avatar">
                    <div class="avatar-initials">${hospital.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase()}</div>
                </div>
                <div class="hospital-info">
                    <div class="hospital-name-row">
                        <h6 class="hospital-name">${hospital.name}</h6>
                        <span class="hospital-code">${hospital.code}</span>
                    </div>
                    <div class="hospital-meta">
                        <span class="hospital-location">📍 ${hospital.location}</span>
                        <span class="hospital-email">📧 ${hospital.email}</span>
                    </div>
                </div>
                <div class="hospital-status">
                    <span class="status-badge ${hospital.status.toLowerCase()}">${hospital.status}</span>
                </div>
            </div>
            
            <div class="hospital-item-specialties">
                ${specialties.map(s => `<span class="specialty-tag">${s}</span>`).join('')}
            </div>
            
            <div class="hospital-item-stats">
                <div class="stat">
                    <span class="stat-value">${hospital.transplants}</span>
                    <span class="stat-label">Transplants</span>
                </div>
                <div class="stat">
                    <span class="stat-value">${hospital.successRate}%</span>
                    <span class="stat-label">Success Rate</span>
                </div>
                <div class="stat">
                    <span class="stat-value">${hospital.donors}</span>
                    <span class="stat-label">Donors</span>
                </div>
                <div class="stat">
                    <span class="stat-value">${hospital.adminName.split(' ')[0]}</span>
                    <span class="stat-label">Admin</span>
                </div>
            </div>
            
            <div class="hospital-item-actions">
                <button class="btn btn-view" onclick="showHospitalDetails(${hospital.id})">
                    <span class="btn-text">View Details</span>
                </button>
                <button class="btn btn-delete" onclick="confirmDeleteHospital(${hospital.id}, '${hospital.name.replace(/'/g, "\\'")}')">
                    <span class="btn-text">Delete</span>
                </button>
            </div>
        </div>`;
        
        hospitalList.innerHTML += hospitalCard;
    });
}

function filterHospitals(searchTerm) {
    const items = document.querySelectorAll('.hospital-list-item');
    const term = searchTerm.toLowerCase().trim();
    
    if (term === '') {
        items.forEach(item => item.style.display = 'flex');
        return;
    }
    
    items.forEach(item => {
        const name = item.getAttribute('data-name');
        const location = item.getAttribute('data-location');
        
        if (name.includes(term) || location.includes(term)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}

function createHospitalAccount() {
    const name = document.getElementById('hospitalName').value;
    const email = document.getElementById('hospitalEmail').value;
    const location = document.getElementById('hospitalLocation').value;
    const address = document.getElementById('hospitalAddress').value || `${location} Address`;
    const phone = document.getElementById('hospitalPhone').value || '(555) 000-0000';
    
    // Get selected specialties
    const selectedOrgansInput = document.getElementById('selectedOrgans').value;
    const specialties = selectedOrgansInput || 'Kidney, Liver';
    
    // Admin information
    const adminName = document.getElementById('adminName').value;
    const adminEmail = document.getElementById('adminEmail').value;
    const adminPhone = document.getElementById('adminPhone').value || '(555) 000-0000';
    
    if (!name || !email || !location || !adminName || !adminEmail) {
        alert('Please fill in all required fields.');
        return;
    }
    
    if (selectedOrgans.size === 0) {
        alert('Please select at least one transplant specialty.');
        return;
    }
    
    const hospitalData = {
        name: name,
        email: email,
        location: location,
        address: address,
        phone: phone,
        specialties: specialties,
        contactPerson: `Dr. ${name.split(' ')[0]} Director`,
        contactEmail: `director@${email.split('@')[1]}`,
        contactPhone: phone,
        website: `https://www.${name.toLowerCase().replace(/ /g, '')}.org`,
        adminName: adminName,
        adminEmail: adminEmail,
        adminPhone: adminPhone
    };
    
    const newHospital = addHospital(hospitalData);
    loadHospitalAccounts();
    
    // Show success message
    showToast(`Hospital "${newHospital.name}" created successfully!`, 'success');
    
    // Reset form
    resetForm();
    
    // Show details of the newly created hospital
    setTimeout(() => {
        showHospitalDetails(newHospital.id);
    }, 500);
}

function confirmDeleteHospital(id, name) {
    event.stopPropagation(); // Prevent triggering the card click
    hospitalToDelete = { id: id, name: name };
    document.getElementById('deleteMessage').textContent = `Are you sure you want to delete "${name}"? This action cannot be undone.`;
    $('#deleteModal').modal('show');
}

function showHospitalDetails(hospitalId) {
    const hospital = getHospitalById(hospitalId);
    if (!hospital) return;
    
    const specialties = hospital.specialties.split(', ').map(s => `<span class="badge bg-info me-1 mb-1">${s}</span>`).join('');
    
    const modalContent = `
        <div class="hospital-details-header p-4" style="background: linear-gradient(135deg, #f8fbfc 0%, #f1f8f9 100%);">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-2">${hospital.name}</h4>
                    <p class="text-muted mb-0">${hospital.code} • ${hospital.location}</p>
                </div>
                <div class="col-md-4 text-end">
                    <span class="badge bg-success fs-6">${hospital.status}</span>
                </div>
            </div>
        </div>
        
        <div class="hospital-details-body p-4">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-gradient mb-3">Hospital Information</h6>
                    <div class="mb-3">
                        <strong>Address:</strong>
                        <p class="mb-1">${hospital.address}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Phone:</strong>
                        <p class="mb-1">${hospital.phone}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Email:</strong>
                        <p class="mb-1">${hospital.email}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Website:</strong>
                        <p class="mb-1"><a href="${hospital.website}" target="_blank">${hospital.website}</a></p>
                    </div>
                    <div class="mb-3">
                        <strong>Established:</strong>
                        <p class="mb-1">${hospital.established}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="text-gradient mb-3">Transplant Information</h6>
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="hospital-stat">
                                <div class="stat-number">${hospital.transplants}</div>
                                <div class="stat-label">Total Transplants</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hospital-stat">
                                <div class="stat-number">${hospital.successRate}%</div>
                                <div class="stat-label">Success Rate</div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>Specialties:</strong>
                        <div class="mt-1">
                            ${specialties}
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>Contact Person:</strong>
                        <p class="mb-1">${hospital.contactPerson}</p>
                        <small class="text-muted">${hospital.contactEmail} | ${hospital.contactPhone}</small>
                    </div>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-gradient mb-3">Hospital Capacity</h6>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="capacity-stat">
                                <div class="stat-number-large">${hospital.beds}</div>
                                <div class="stat-label">Total Beds</div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="capacity-stat">
                                <div class="stat-number-large">${hospital.transplantTeam}</div>
                                <div class="stat-label">Transplant Team</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h6 class="text-gradient mb-3">Hospital Administrator</h6>
                    <div class="admin-card p-3" style="background: var(--icy-blue-50); border-radius: 0.75rem;">
                        <div class="d-flex align-items-center">
                            <div class="admin-avatar-small me-3">
                                <div class="avatar-circle">
                                    ${hospital.adminName.split(' ').map(n => n[0]).join('').toUpperCase()}
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-1">${hospital.adminName}</h6>
                                <p class="text-muted mb-1">Hospital Administrator</p>
                                <div>
                                    <small>${hospital.adminEmail}</small>
                                </div>
                                <div>
                                    <small>${hospital.adminPhone}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('hospitalDetailsContent').innerHTML = modalContent;
    const modal = new bootstrap.Modal(document.getElementById('hospitalDetailsModal'));
    modal.show();
}

function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
    toast.setAttribute('role', 'alert');
    toast.style.position = 'fixed';
    toast.style.bottom = '20px';
    toast.style.right = '20px';
    toast.style.zIndex = '9999';
    toast.style.borderRadius = '0.75rem';
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    toast.addEventListener('hidden.bs.toast', function() {
        document.body.removeChild(toast);
    });
}
</script>

<style>
/* ===== ORGAN SELECTOR ===== */
.organ-selector {
    margin-bottom: 0.5rem;
}

.organ-options {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.organ-option {
    padding: 0.75rem 0.5rem;
    border: 2px solid var(--icy-blue-200);
    background: white;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--gray-700);
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: center;
}

.organ-option:hover {
    border-color: var(--icy-blue-300);
    background: var(--icy-blue-50);
    transform: translateY(-1px);
}

.organ-option.selected {
    background: var(--icy-blue-600);
    color: white;
    border-color: var(--icy-blue-600);
    box-shadow: 0 2px 8px rgba(2, 132, 199, 0.2);
}

.selected-organs {
    min-height: 40px;
    padding: 0.5rem;
    background: var(--icy-blue-50);
    border-radius: 0.5rem;
    border: 1px dashed var(--icy-blue-300);
    margin-bottom: 0.5rem;
}

.selected-organs-empty {
    color: var(--gray-500);
    font-size: 0.875rem;
    font-style: italic;
    display: block;
    text-align: center;
    padding: 0.25rem;
}

.organ-tag {
    display: inline-block;
    background: var(--icy-blue-600);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.8rem;
    font-weight: 500;
    margin: 0.125rem;
}

/* ===== HOSPITAL LIST DESIGN ===== */
.hospital-list-container {
    height: calc(100% - 50px);
    overflow-y: auto;
}

.hospital-list-item {
    background: white;
    border-radius: 0.75rem;
    border: 1px solid var(--icy-blue-200);
    margin-bottom: 0.75rem;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    transition: all 0.2s ease;
}

.hospital-list-item:hover {
    border-color: var(--icy-blue-300);
    box-shadow: 0 2px 12px rgba(2, 132, 199, 0.1);
    transform: translateY(-2px);
}

.hospital-item-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.hospital-avatar {
    flex-shrink: 0;
}

.avatar-initials {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4dd0e1 0%, #00acc1 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.875rem;
    font-weight: 600;
}

.hospital-info {
    flex: 1;
    min-width: 0;
}

.hospital-name-row {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.25rem;
    flex-wrap: wrap;
}

.hospital-name {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--gray-800);
    margin: 0;
    line-height: 1.3;
}

.hospital-code {
    font-size: 0.7rem;
    color: var(--gray-600);
    background: var(--icy-blue-50);
    padding: 0.125rem 0.375rem;
    border-radius: 0.25rem;
    font-weight: 500;
}

.hospital-meta {
    display: flex;
    flex-direction: column;
    gap: 0.125rem;
}

.hospital-location,
.hospital-email {
    font-size: 0.75rem;
    color: var(--gray-600);
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.hospital-status {
    flex-shrink: 0;
}

.status-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    font-weight: 600;
    display: inline-block;
}

.status-badge.active {
    background: #dcfce7;
    color: #166534;
}

.status-badge.inactive {
    background: #f1f5f9;
    color: #64748b;
}

.hospital-item-specialties {
    display: flex;
    flex-wrap: wrap;
    gap: 0.375rem;
    padding-top: 0.5rem;
    border-top: 1px solid var(--icy-blue-100);
}

.specialty-tag {
    background: var(--icy-blue-100);
    color: var(--icy-blue-700);
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    font-weight: 500;
}

.hospital-item-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.5rem;
    padding: 0.75rem;
    background: var(--icy-blue-50);
    border-radius: 0.5rem;
    border: 1px solid var(--icy-blue-200);
}

.stat {
    text-align: center;
}

.stat-value {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--icy-blue-600);
    margin-bottom: 0.125rem;
}

.stat-label {
    display: block;
    font-size: 0.7rem;
    color: var(--gray-600);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.hospital-item-actions {
    display: flex;
    gap: 0.5rem;
    padding-top: 0.5rem;
    border-top: 1px solid var(--icy-blue-100);
}

.btn {
    flex: 1;
    padding: 0.5rem 0.75rem;
    font-size: 0.8rem;
    border-radius: 0.5rem;
    font-weight: 500;
    border: none;
    transition: all 0.2s ease;
    cursor: pointer;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-view {
    background: #e3f2fd;
    color: #1976d2;
}

.btn-view:hover {
    background: #bbdefb;
    color: #1565c0;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(25, 118, 210, 0.2);
}

.btn-delete {
    background: #fde8e8;
    color: #dc2626;
}

.btn-delete:hover {
    background: #fecaca;
    color: #b91c1c;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(220, 38, 38, 0.2);
}

.btn-text {
    font-weight: 500;
}

/* ===== FORM STYLING ===== */
.create-form-container {
    height: 500px;
    overflow-y: auto;
    padding: 1.5rem;
}

.form-section {
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--icy-blue-200);
}

.form-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.section-title {
    color: var(--gray-800);
    font-weight: 600;
    margin-bottom: 1rem;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-label {
    color: var(--gray-700);
    font-weight: 600;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.form-control {
    border: 2px solid var(--icy-blue-200);
    border-radius: 0.5rem;
    padding: 0.625rem 0.875rem;
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.form-control:focus {
    border-color: var(--icy-blue-400);
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
}

.search-input {
    border-radius: 0.75rem;
    padding: 0.75rem 1rem;
    font-size: 0.875rem;
}

.form-actions {
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--icy-blue-200);
}

/* ===== EMPTY STATE ===== */
.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--gray-500);
}

.empty-state-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state-title {
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--gray-600);
}

.empty-state-text {
    font-size: 0.875rem;
    color: var(--gray-500);
}

/* ===== SCROLLBARS ===== */
.create-form-container::-webkit-scrollbar,
.hospital-list-container::-webkit-scrollbar {
    width: 6px;
}

.create-form-container::-webkit-scrollbar-track,
.hospital-list-container::-webkit-scrollbar-track {
    background: var(--icy-blue-100);
    border-radius: 3px;
}

.create-form-container::-webkit-scrollbar-thumb,
.hospital-list-container::-webkit-scrollbar-thumb {
    background: var(--icy-blue-300);
    border-radius: 3px;
}

.create-form-container::-webkit-scrollbar-thumb:hover,
.hospital-list-container::-webkit-scrollbar-thumb:hover {
    background: var(--icy-blue-400);
}

/* ===== CARD HEADER STATS ===== */
.card-header small.text-muted {
    font-size: 0.75rem;
    color: var(--gray-600) !important;
}

/* ===== MODAL STYLING ===== */
.avatar-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4dd0e1 0%, #00acc1 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    font-weight: 700;
}

.hospital-stat {
    text-align: center;
    padding: 0.75rem;
    background: white;
    border-radius: 0.75rem;
    border: 1px solid var(--icy-blue-200);
}

.hospital-stat .stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--icy-blue-600);
}

.hospital-stat .stat-label {
    font-size: 0.75rem;
    color: var(--gray-600);
}

.capacity-stat {
    text-align: center;
    padding: 0.75rem;
    background: white;
    border-radius: 0.75rem;
    border: 1px solid var(--icy-blue-200);
}

.capacity-stat .stat-number-large {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--icy-blue-600);
}

.capacity-stat .stat-label {
    font-size: 0.75rem;
    color: var(--gray-600);
}

.admin-card {
    border: 1px solid var(--icy-blue-200);
}
</style>

<?php include 'includes/footer.php'; ?>