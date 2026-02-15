<?php
require_once 'includes/session.php';

// Check if admin
if (!isAdmin()) {
    header('Location: home.php');
    exit();
}

$pageTitle = 'Admin Dashboard | LifeSync Transplant System';
$currentPage = 'admin_dashboard';

// Get admin info
$adminName = $_SESSION['admin_name'] ?? $_SESSION['user_email'] ?? 'Admin User';
$firstName = explode('@', $_SESSION['user_email'] ?? 'admin')[0];
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Admin Dashboard Content -->
<div class="section">
    <div class="container">
        <!-- Welcome Message -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, var(--icy-blue-500) 0%, var(--icy-blue-700) 100%); color: white; border-radius: 1.25rem;">
                    <div class="card-body p-5">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-3">Welcome, <?php echo htmlspecialchars($firstName); ?>!</h2>
                                <p class="mb-0">You are logged in as System Administrator. Manage transplant operations, hospital accounts, and system settings from this dashboard.</p>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="user-avatar-large mx-auto">
                                    <?php echo strtoupper(substr($firstName, 0, 1)); ?>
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
                <h3 class="mb-4 text-gradient">System Overview</h3>
            </div>
            
            <div class="col-md-2 col-sm-4 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);">
                        <i class="fas fa-link"></i>
                    </div>
                    <div class="stat-number" id="recentMatchesCount">0</div>
                    <div class="stat-label">Recent Matches</div>
                    <div class="stat-change positive">+12%</div>
                </div>
            </div>
            
            <div class="col-md-2 col-sm-4 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #26c6da 0%, #00acc1 100%);">
                        <i class="fas fa-procedures"></i>
                    </div>
                    <div class="stat-number" id="totalTransplants">0</div>
                    <div class="stat-label">Monthly Transplants</div>
                    <div class="stat-change positive">+8%</div>
                </div>
            </div>
            
            <div class="col-md-2 col-sm-4 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #4dd0e1 0%, #00bcd4 100%);">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="stat-number" id="monthlyRecipients">0</div>
                    <div class="stat-label">Monthly Recipients</div>
                    <div class="stat-change positive">+15%</div>
                </div>
            </div>
            
            <div class="col-md-2 col-sm-4 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #00acc1 0%, #0097a7 100%);">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="stat-number" id="monthlyDonors">0</div>
                    <div class="stat-label">Monthly Donors</div>
                    <div class="stat-change positive">+22%</div>
                </div>
            </div>
            
            <div class="col-md-2 col-sm-4 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #26c6da 0%, #00b0c8 100%);">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <div class="stat-number" id="totalHospitals">0</div>
                    <div class="stat-label">Active Hospitals</div>
                    <div class="stat-change positive">+3%</div>
                </div>
            </div>
            
            <div class="col-md-2 col-sm-4 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #80deea 0%, #4dd0e1 100%);">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="stat-number" id="activeDoctors">0</div>
                    <div class="stat-label">Active Doctors</div>
                    <div class="stat-change positive">+5%</div>
                </div>
            </div>
        </div>

        <!-- Refresh Button -->
        <div class="row mb-4">
            <div class="col-12 text-end">
                <button class="btn btn-outline-primary btn-refresh" onclick="refreshAllStatistics()">
                    <i class="fas fa-sync-alt me-2"></i>Refresh All Statistics
                </button>
            </div>
        </div>

        <!-- Recent Activity and Hospital Stats -->
        <div class="row">
            <!-- Hospital Statistics -->
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header" style="background: linear-gradient(135deg, #f8fbfc 0%, #f1f8f9 100%); border-bottom: 2px solid var(--icy-blue-200);">
                        <h5 class="mb-0">Hospital Statistics</h5>
                    </div>
                    <div class="card-body" style="height: 400px; overflow: hidden;">
                        <div class="table-responsive" style="height: 100%;">
                            <table class="table table-hover" id="hospitalStatsTable">
                                <thead>
                                    <tr>
                                        <th>Hospital Name</th>
                                        <th>Location</th>
                                        <th>Transplants</th>
                                        <th>Success Rate</th>
                                        <th>Status</th>
                                        <th style="width: 100px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="hospitalStatsBody">
                                    <!-- Hospital data will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Matches -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f8fbfc 0%, #f1f8f9 100%); border-bottom: 2px solid var(--icy-blue-200);">
                        <h5 class="mb-0">Recent Matches (Last 30 Days)</h5>
                        <span class="badge bg-primary" id="recentMatchesBadge">0 matches</span>
                    </div>
                    <div class="card-body p-0" style="height: 400px;">
                        <div class="recent-matches-container" id="recentMatchesContainer">
                            <!-- Recent matches will be loaded here -->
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

<script src="assets/js/hospitals_data.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load all statistics
    refreshAllStatistics();
});

function refreshAllStatistics() {
    // Load hospital statistics
    loadHospitalStatistics();
    
    // Load hospital table data
    loadHospitalTable();
    
    // Load recent matches
    loadRecentMatches();
    
    // Show toast notification
    showToast('All statistics refreshed successfully!', 'success');
}

function loadHospitalStatistics() {
    const stats = getHospitalStatistics();
    const recentMatches = getRecentMatches();
    
    // Update the statistic cards
    document.getElementById('totalHospitals').textContent = stats.totalHospitals;
    document.getElementById('totalTransplants').textContent = stats.monthlyTransplants || Math.floor(stats.totalTransplants * 0.1);
    document.getElementById('monthlyDonors').textContent = stats.monthlyDonors || Math.floor(stats.totalDonors * 0.15);
    document.getElementById('monthlyRecipients').textContent = stats.monthlyRecipients || Math.floor(stats.totalRecipients * 0.12);
    document.getElementById('recentMatchesCount').textContent = recentMatches.length;
    document.getElementById('activeDoctors').textContent = stats.activeDoctors || 312;
    document.getElementById('recentMatchesBadge').textContent = `${recentMatches.length} matches`;
}

function loadHospitalTable() {
    const hospitals = getAllHospitals();
    const tbody = document.getElementById('hospitalStatsBody');
    tbody.innerHTML = '';
    
    hospitals.forEach(hospital => {
        const statusBadge = hospital.status === 'Active' ? 'bg-success' : 'bg-warning';
        
        const row = `
            <tr data-hospital-id="${hospital.id}">
                <td><strong>${hospital.name}</strong></td>
                <td>${hospital.location}</td>
                <td><span class="fw-bold" style="color: var(--icy-blue-600);">${hospital.transplants}</span></td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress" style="height: 8px; width: 60px; border-radius: 1rem; background: var(--icy-blue-100);">
                            <div class="progress-bar" style="width: ${hospital.successRate}%; background: linear-gradient(90deg, var(--icy-blue-400), var(--icy-blue-600));"></div>
                        </div>
                        <span class="fw-semibold">${hospital.successRate}%</span>
                    </div>
                </td>
                <td><span class="badge ${statusBadge}">${hospital.status}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-action btn-view" onclick="showHospitalDetails(${hospital.id})" title="View Details">
                            View
                        </button>
                        <button class="btn btn-action btn-admin" onclick="showHospitalAdmin(${hospital.id})" title="View Admin">
                            Admin
                        </button>
                    </div>
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

function loadRecentMatches() {
    const matches = getRecentMatches();
    const container = document.getElementById('recentMatchesContainer');
    container.innerHTML = '';
    
    if (matches.length === 0) {
        container.innerHTML = `
            <div class="no-matches">
                <div class="no-matches-icon">📊</div>
                <div class="no-matches-text">No recent matches found</div>
                <div class="no-matches-subtext">Matches from the last 30 days will appear here</div>
            </div>
        `;
        return;
    }
    
    matches.forEach(match => {
        let statusClass = '';
        switch(match.status) {
            case 'Confirmed':
                statusClass = 'match-confirmed';
                break;
            case 'Pending':
                statusClass = 'match-pending';
                break;
            case 'Urgent':
                statusClass = 'match-urgent';
                break;
            case 'In Progress':
                statusClass = 'match-progress';
                break;
            case 'Completed':
                statusClass = 'match-completed';
                break;
            default:
                statusClass = 'match-default';
        }
        
        let priorityBadge = '';
        switch(match.priority) {
            case 'Critical':
                priorityBadge = '<span class="priority-badge critical">Critical</span>';
                break;
            case 'High':
                priorityBadge = '<span class="priority-badge high">High</span>';
                break;
            case 'Normal':
                priorityBadge = '<span class="priority-badge normal">Normal</span>';
                break;
        }
        
        const matchItem = `
            <div class="recent-match-item ${statusClass}">
                <div class="match-header">
                    <div class="match-id">${match.id}</div>
                    <div class="match-organ">${match.organ}</div>
                </div>
                <div class="match-body">
                    <div class="match-parties">
                        <div class="donor">
                            <div class="label">Donor</div>
                            <div class="name">${match.donorName}</div>
                        </div>
                        <div class="arrow">→</div>
                        <div class="recipient">
                            <div class="label">Recipient</div>
                            <div class="name">${match.recipientName}</div>
                        </div>
                    </div>
                    <div class="match-details">
                        <div class="match-hospital">${match.hospital}</div>
                        <div class="match-date">${match.matchDate}</div>
                    </div>
                </div>
                <div class="match-footer">
                    <div class="match-status ${statusClass}">${match.status}</div>
                    ${priorityBadge}
                </div>
            </div>
        `;
        container.innerHTML += matchItem;
    });
}

function showHospitalDetails(hospitalId) {
    const hospital = getHospitalById(hospitalId);
    if (!hospital) return;
    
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
                    <h6 class="text-gradient mb-3">Contact Information</h6>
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
                        <p class="mb-1">${hospital.specialties}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Established:</strong>
                        <p class="mb-1">${hospital.established}</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-gradient mb-3">Hospital Capacity</h6>
                    <div class="mb-2">
                        <strong>Total Beds:</strong>
                        <span>${hospital.beds}</span>
                    </div>
                    <div class="mb-2">
                        <strong>Transplant Team:</strong>
                        <span>${hospital.transplantTeam} doctors</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="text-gradient mb-3">Contact Person</h6>
                    <div class="mb-2">
                        <strong>Name:</strong>
                        <span>${hospital.contactPerson}</span>
                    </div>
                    <div class="mb-2">
                        <strong>Email:</strong>
                        <span>${hospital.contactEmail}</span>
                    </div>
                    <div class="mb-2">
                        <strong>Phone:</strong>
                        <span>${hospital.contactPhone}</span>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="hospital-stats-card p-3" style="background: var(--icy-blue-50); border-radius: 0.75rem;">
                        <div class="row text-center">
                            <div class="col-3">
                                <div class="stat-value-large">${hospital.donors}</div>
                                <div class="stat-label">Total Donors</div>
                            </div>
                            <div class="col-3">
                                <div class="stat-value-large">${hospital.recipients}</div>
                                <div class="stat-label">Active Recipients</div>
                            </div>
                            <div class="col-3">
                                <div class="stat-value-large">${hospital.transplantTeam}</div>
                                <div class="stat-label">Transplant Team</div>
                            </div>
                            <div class="col-3">
                                <div class="stat-value-large">${hospital.beds}</div>
                                <div class="stat-label">Total Beds</div>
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

function showHospitalAdmin(hospitalId) {
    const hospital = getHospitalById(hospitalId);
    if (!hospital) return;
    
    const modalContent = `
        <div class="hospital-details-header p-4" style="background: linear-gradient(135deg, #f8fbfc 0%, #f1f8f9 100%);">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-2">${hospital.name} - Admin Information</h4>
                    <p class="text-muted mb-0">Hospital Administrator Details</p>
                </div>
                <div class="col-md-4 text-end">
                    <span class="badge bg-info fs-6">Administrator</span>
                </div>
            </div>
        </div>
        
        <div class="hospital-details-body p-4">
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="admin-profile mb-4">
                        <div class="d-flex align-items-center">
                            <div class="admin-avatar me-3">
                                <div class="avatar-circle">
                                    ${hospital.adminName.split(' ').map(n => n[0]).join('').toUpperCase()}
                                </div>
                            </div>
                            <div>
                                <h5 class="mb-1">${hospital.adminName}</h5>
                                <p class="text-muted mb-0">Hospital Administrator</p>
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="text-gradient mb-3">Contact Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Email:</strong>
                            <p class="mb-1">${hospital.adminEmail}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Phone:</strong>
                            <p class="mb-1">${hospital.adminPhone}</p>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Hospital:</strong>
                        <p class="mb-1">${hospital.name}</p>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Hospital Code:</strong>
                        <p class="mb-1">${hospital.code}</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-0" style="background: var(--icy-blue-50);">
                        <div class="card-body">
                            <h6 class="text-gradient mb-3">Quick Stats</h6>
                            <div class="mb-2">
                                <small>Hospital Status:</small>
                                <div><span class="badge bg-success">${hospital.status}</span></div>
                            </div>
                            <div class="mb-2">
                                <small>Total Transplants:</small>
                                <div class="fw-bold">${hospital.transplants}</div>
                            </div>
                            <div class="mb-2">
                                <small>Success Rate:</small>
                                <div class="fw-bold">${hospital.successRate}%</div>
                            </div>
                            <div class="mb-2">
                                <small>Team Size:</small>
                                <div class="fw-bold">${hospital.transplantTeam} doctors</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-info">
                        This administrator manages all transplant operations and account activities for ${hospital.name}.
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
    // Create toast element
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
    
    // Show toast
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // Remove toast after it hides
    toast.addEventListener('hidden.bs.toast', function() {
        document.body.removeChild(toast);
    });
}
</script>

<style>
.user-avatar-large {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--icy-blue-400) 0%, var(--icy-blue-600) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2.5rem;
    font-weight: 700;
    border: 5px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 24px rgba(2, 132, 199, 0.3);
}

.stat-change {
    font-size: 0.8125rem;
    padding: 0.25rem 0.625rem;
    border-radius: 0.5rem;
    font-weight: 600;
    display: inline-block;
    margin-top: 0.5rem;
}

.stat-change.positive {
    background: #dcfce7;
    color: #166534;
}

.card-header {
    padding: 1.25rem 1.5rem;
    border-radius: 1rem 1rem 0 0 !important;
}

.hospital-stat {
    text-align: center;
    padding: 1rem;
    background: white;
    border-radius: 0.75rem;
    border: 1px solid var(--icy-blue-200);
}

.hospital-stat .stat-number {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--icy-blue-600);
}

.hospital-stat .stat-label {
    font-size: 0.875rem;
    color: var(--gray-600);
}

.stat-value-large {
    font-size: 2rem;
    font-weight: 700;
    color: var(--icy-blue-600);
}

.hospital-stats-card .stat-label {
    font-size: 0.875rem;
    color: var(--gray-600);
    margin-top: 0.5rem;
}

.avatar-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4dd0e1 0%, #00acc1 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    font-weight: 700;
}

.admin-profile {
    padding: 1.5rem;
    background: white;
    border-radius: 1rem;
    border: 2px solid var(--icy-blue-200);
}

/* Action buttons styling */
.action-buttons {
    display: flex;
    gap: 5px;
}

.btn-action {
    padding: 4px 8px;
    font-size: 12px;
    border-radius: 4px;
    border: none;
    font-weight: 500;
    transition: all 0.2s ease;
    cursor: pointer;
}

.btn-action:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.btn-view {
    background: #e3f2fd;
    color: #1976d2;
    border: 1px solid #bbdefb;
}

.btn-view:hover {
    background: #bbdefb;
    color: #1565c0;
}

.btn-admin {
    background: #f3e5f5;
    color: #7b1fa2;
    border: 1px solid #e1bee7;
}

.btn-admin:hover {
    background: #e1bee7;
    color: #6a1b9a;
}

/* Recent Matches Styling */
.recent-matches-container {
    height: 100%;
    overflow-y: auto;
    padding: 1rem;
}

.recent-match-item {
    background: white;
    border-radius: 0.75rem;
    border: 1px solid var(--icy-blue-200);
    padding: 1rem;
    margin-bottom: 0.75rem;
    transition: all 0.2s ease;
}

.recent-match-item:hover {
    border-color: var(--icy-blue-300);
    box-shadow: 0 2px 8px rgba(2, 132, 199, 0.1);
    transform: translateY(-2px);
}

.match-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--icy-blue-100);
}

.match-id {
    font-weight: 600;
    color: var(--gray-800);
    font-size: 0.875rem;
}

.match-organ {
    font-weight: 700;
    color: var(--icy-blue-600);
    font-size: 0.875rem;
}

.match-body {
    margin-bottom: 0.75rem;
}

.match-parties {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.donor, .recipient {
    flex: 1;
}

.donor .label, .recipient .label {
    font-size: 0.75rem;
    color: var(--gray-600);
    margin-bottom: 0.25rem;
}

.donor .name, .recipient .name {
    font-weight: 500;
    font-size: 0.875rem;
    color: var(--gray-800);
}

.arrow {
    color: var(--gray-500);
    padding: 0 1rem;
    font-weight: 700;
}

.match-details {
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: var(--gray-600);
}

.match-hospital {
    font-weight: 500;
}

.match-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 0.5rem;
    border-top: 1px solid var(--icy-blue-100);
}

.match-status {
    padding: 0.25rem 0.5rem;
    border-radius: 0.5rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.match-confirmed {
    background: #dcfce7;
    color: #166534;
}

.match-pending {
    background: #fef3c7;
    color: #92400e;
}

.match-urgent {
    background: #fee2e2;
    color: #991b1b;
}

.match-progress {
    background: #dbeafe;
    color: #1e40af;
}

.match-completed {
    background: #f1f5f9;
    color: #475569;
}

.match-default {
    background: #f8fafc;
    color: #64748b;
}

.priority-badge {
    padding: 0.25rem 0.5rem;
    border-radius: 0.5rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.priority-badge.critical {
    background: #fecaca;
    color: #991b1b;
}

.priority-badge.high {
    background: #fed7aa;
    color: #92400e;
}

.priority-badge.normal {
    background: #bbf7d0;
    color: #166534;
}

/* No matches styling */
.no-matches {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--gray-500);
}

.no-matches-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.no-matches-text {
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--gray-600);
}

.no-matches-subtext {
    font-size: 0.875rem;
    color: var(--gray-500);
}

/* Refresh button styling */
.btn-refresh {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    font-weight: 500;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
}

.btn-refresh:hover {
    background: var(--icy-blue-50);
    color: var(--icy-blue-700);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(2, 132, 199, 0.1);
}

/* Custom scrollbar for recent matches */
.recent-matches-container::-webkit-scrollbar {
    width: 6px;
}

.recent-matches-container::-webkit-scrollbar-track {
    background: var(--icy-blue-100);
    border-radius: 3px;
}

.recent-matches-container::-webkit-scrollbar-thumb {
    background: var(--icy-blue-300);
    border-radius: 3px;
}

.recent-matches-container::-webkit-scrollbar-thumb:hover {
    background: var(--icy-blue-400);
}

/* Custom scrollbar for hospital table */
.card-body .table-responsive::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

.card-body .table-responsive::-webkit-scrollbar-track {
    background: var(--icy-blue-100);
    border-radius: 3px;
}

.card-body .table-responsive::-webkit-scrollbar-thumb {
    background: var(--icy-blue-300);
    border-radius: 3px;
}

.card-body .table-responsive::-webkit-scrollbar-thumb:hover {
    background: var(--icy-blue-400);
}
</style>

<?php include 'includes/footer.php'; ?>