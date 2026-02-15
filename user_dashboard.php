<?php
session_start();
require_once 'includes/session.php';
requireTransplantUser();

$pageTitle = 'Dashboard | Transplant User';
$currentPage = 'user_dashboard';

// Get user info from session
$userName = $_SESSION['user_full_name'] ?? 'User One';
$userEmail = $_SESSION['user_email'] ?? 'testUser@gmail.com';

// Check registration status from PHP session
$isDonor = $_SESSION['is_donor'] ?? false;
$isRecipient = $_SESSION['is_recipient'] ?? false;

// Donor specific data
$donorStatus = $_SESSION['donor_status'] ?? $_SESSION['registration_status'] ?? 'not_registered';
$donorVerified = $_SESSION['donor_verified'] ?? $_SESSION['is_verified'] ?? false;
$donorMatched = $_SESSION['donor_matched'] ?? $_SESSION['is_matched'] ?? false;
$donorOrgans = $_SESSION['donor_organs'] ?? [];
$donorHospital = $_SESSION['donor_hospital'] ?? 'Not assigned';
$donorDate = $_SESSION['donor_registration_date'] ?? '2024-02-20';
$donorId = $_SESSION['donor_id'] ?? 'DNR-'.date('Y').'-'.rand(10000, 99999);

// Recipient specific data
$recipientStatus = $_SESSION['recipient_status'] ?? $_SESSION['registration_status'] ?? 'not_registered';
$recipientVerified = $_SESSION['recipient_verified'] ?? $_SESSION['is_verified'] ?? false;
$recipientMatched = $_SESSION['recipient_matched'] ?? $_SESSION['is_matched'] ?? false;
$recipientOrgans = $_SESSION['recipient_organs'] ?? [];
$recipientHospital = $_SESSION['recipient_hospital'] ?? 'Not assigned';
$recipientDate = $_SESSION['recipient_registration_date'] ?? '2024-02-20';
$recipientId = $_SESSION['recipient_id'] ?? 'RCP-'.date('Y').'-'.rand(10000, 99999);

// Sample medical records (these would come from database in real system)
$medicalRecords = [
    [
        'id' => 1,
        'name' => 'Blood Test Results',
        'type' => 'lab',
        'date' => '2024-02-15',
        'hospital' => 'City General Hospital',
        'verified_by' => 'Dr. Sarah Johnson',
        'description' => 'Complete blood count, liver function, kidney function',
        'status' => 'verified'
    ],
    [
        'id' => 2,
        'name' => 'MRI Scan Report',
        'type' => 'imaging',
        'date' => '2024-01-30',
        'hospital' => 'City General Hospital',
        'verified_by' => 'Dr. Michael Chen',
        'description' => 'Abdominal MRI with contrast',
        'status' => 'verified'
    ],
    [
        'id' => 3,
        'name' => 'Medical History Summary',
        'type' => 'document',
        'date' => '2024-01-15',
        'hospital' => 'City General Hospital',
        'verified_by' => 'Dr. Robert Smith',
        'description' => 'Complete medical history and physical examination',
        'status' => 'verified'
    ]
];

// Sample recent activities
$recentActivities = [
    [
        'id' => 1,
        'type' => 'status_change',
        'title' => 'Application Status Updated',
        'description' => 'Your donor application status changed to Verified',
        'time' => '2 hours ago',
        'icon' => 'fa-check-circle',
        'color' => 'success'
    ],
    [
        'id' => 2,
        'type' => 'medical_record',
        'title' => 'Medical Record Added',
        'description' => 'Blood Test Results added by City General Hospital',
        'time' => '5 hours ago',
        'icon' => 'fa-file-medical',
        'color' => 'info'
    ],
    [
        'id' => 3,
        'type' => 'appointment',
        'title' => 'Appointment Scheduled',
        'description' => 'Medical evaluation scheduled for March 15, 2024 at 10:00 AM',
        'time' => '1 day ago',
        'icon' => 'fa-calendar-check',
        'color' => 'primary'
    ],
    [
        'id' => 4,
        'type' => 'match',
        'title' => 'Match Found',
        'description' => 'A potential match has been found for your recipient application',
        'time' => '3 days ago',
        'icon' => 'fa-heartbeat',
        'color' => 'danger'
    ],
    [
        'id' => 5,
        'type' => 'status_change',
        'title' => 'Registration Submitted',
        'description' => 'Your donor registration has been submitted successfully',
        'time' => '5 days ago',
        'icon' => 'fa-hand-holding-heart',
        'color' => 'success'
    ]
];

// Sample appointments (view-only)
$appointments = [
    [
        'id' => 1,
        'title' => 'Medical Evaluation',
        'hospital' => 'City General Hospital',
        'doctor' => 'Dr. Sarah Johnson',
        'department' => 'Transplant Unit',
        'date' => '2024-03-15',
        'time' => '10:00 AM',
        'duration' => '1 hour',
        'status' => 'confirmed',
        'notes' => 'Please bring all medical records and ID'
    ],
    [
        'id' => 2,
        'title' => 'Pre-transplant Consultation',
        'hospital' => 'City General Hospital',
        'doctor' => 'Dr. Michael Chen',
        'department' => 'Surgery Department',
        'date' => '2024-02-28',
        'time' => '2:30 PM',
        'duration' => '45 minutes',
        'status' => 'confirmed',
        'notes' => 'Discussion about transplant procedure'
    ],
    [
        'id' => 3,
        'title' => 'Blood Work',
        'hospital' => 'City General Hospital',
        'doctor' => 'Lab Services',
        'department' => 'Laboratory',
        'date' => '2024-02-20',
        'time' => '9:00 AM',
        'duration' => '30 minutes',
        'status' => 'completed',
        'notes' => 'Fasting required'
    ]
];

// For JavaScript compatibility
$isDonorJS = $isDonor ? 'true' : 'false';
$isRecipientJS = $isRecipient ? 'true' : 'false';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<style>
:root {
    --donor-color: #10b981;
    --donor-light: #d1fae5;
    --recipient-color: #f59e0b;
    --recipient-light: #fed7aa;
    --pending-color: #f59e0b;
    --verified-color: #10b981;
    --rejected-color: #ef4444;
    --matched-color: #ef4444;
    --activity-info: #3b82f6;
    --activity-success: #10b981;
    --activity-warning: #f59e0b;
    --activity-danger: #ef4444;
}

/* Welcome Banner */
.welcome-banner {
    background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);
    color: white;
    border-radius: 1.5rem;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(2, 132, 199, 0.3);
}

.welcome-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.welcome-subtitle {
    opacity: 0.9;
    margin-bottom: 0;
}

.user-avatar-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: 700;
    border: 3px solid rgba(255,255,255,0.5);
    margin-left: auto;
}

/* Registration Cards Grid */
.registration-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

/* Registration Card Base */
.registration-card {
    background: white;
    border-radius: 1.25rem;
    padding: 1.5rem;
    box-shadow: 0 8px 20px rgba(0,0,0,0.02);
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
}

.registration-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.registration-card.donor {
    border-color: var(--donor-color);
}

.registration-card.recipient {
    border-color: var(--recipient-color);
}

/* Card Header */
.card-header-custom {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #f1f5f9;
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
}

.donor .card-icon {
    background: var(--donor-light);
    color: var(--donor-color);
}

.recipient .card-icon {
    background: var(--recipient-light);
    color: var(--recipient-color);
}

.card-title h3 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.donor .card-title h3 {
    color: var(--donor-color);
}

.recipient .card-title h3 {
    color: var(--recipient-color);
}

.card-title .card-id {
    font-size: 0.8rem;
    color: var(--gray-600);
    font-family: monospace;
}

/* Status Badge */
.status-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.35rem 1rem;
    border-radius: 2rem;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-pending {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
}

.status-verified {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.status-rejected {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.status-matched {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.8; background: #fecaca; }
    100% { opacity: 1; }
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.info-item {
    background: #f8fafc;
    padding: 0.75rem;
    border-radius: 0.75rem;
    border: 1px solid #e2e8f0;
}

.info-label {
    font-size: 0.7rem;
    color: var(--gray-600);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
}

.info-value {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--gray-800);
}

.info-value .badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
    margin-left: 0.5rem;
}

/* Organs List */
.organs-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
}

.organ-tag {
    background: #f1f5f9;
    color: var(--gray-700);
    padding: 0.35rem 1rem;
    border-radius: 2rem;
    font-size: 0.8rem;
    font-weight: 500;
    border: 1px solid #e2e8f0;
}

.donor .organ-tag {
    background: var(--donor-light);
    color: #065f46;
    border-color: #a7f3d0;
}

.recipient .organ-tag {
    background: var(--recipient-light);
    color: #92400e;
    border-color: #fde68a;
}

/* Progress Steps */
.progress-steps {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    padding: 0 0.5rem;
}

.step {
    text-align: center;
    position: relative;
    flex: 1;
}

.step:not(:last-child):before {
    content: '';
    position: absolute;
    top: 15px;
    right: -50%;
    width: 100%;
    height: 2px;
    background: #e2e8f0;
    z-index: 1;
}

.step.completed:not(:last-child):before {
    background: var(--donor-color);
}

.step-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: white;
    border: 2px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    position: relative;
    z-index: 2;
    font-size: 0.8rem;
    color: var(--gray-600);
}

.step.completed .step-icon {
    background: var(--donor-color);
    border-color: var(--donor-color);
    color: white;
}

.step.active .step-icon {
    border-color: var(--donor-color);
    color: var(--donor-color);
    font-weight: 700;
}

.step-label {
    font-size: 0.7rem;
    color: var(--gray-600);
}

.step.completed .step-label {
    color: var(--donor-color);
    font-weight: 600;
}

/* Action Buttons */
.card-actions {
    display: flex;
    gap: 0.75rem;
    margin-top: 1rem;
}

.btn-action {
    flex: 1;
    padding: 0.6rem;
    border: none;
    border-radius: 0.75rem;
    font-size: 0.85rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: all 0.2s ease;
    cursor: pointer;
}

.btn-view {
    background: #f1f5f9;
    color: var(--gray-700);
}

.btn-view:hover {
    background: #e2e8f0;
}

.btn-delete {
    background: #fee2e2;
    color: #991b1b;
}

.btn-delete:hover:not(:disabled) {
    background: #fecaca;
}

.btn-delete:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Recent Activity Section */
.activity-timeline {
    max-height: 400px;
    overflow-y: auto;
    padding-right: 0.5rem;
}

.activity-item {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 1rem;
    margin-bottom: 0.75rem;
    border: 1px solid #e2e8f0;
    transition: all 0.2s ease;
}

.activity-item:hover {
    background: white;
    border-color: var(--icy-blue-200);
    transform: translateX(5px);
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.activity-icon.success { background: #d1fae5; color: #065f46; }
.activity-icon.info { background: #dbeafe; color: #1e40af; }
.activity-icon.primary { background: #dbeafe; color: #1e40af; }
.activity-icon.danger { background: #fee2e2; color: #991b1b; }
.activity-icon.warning { background: #fed7aa; color: #92400e; }

.activity-content {
    flex: 1;
}

.activity-title {
    font-weight: 600;
    color: var(--gray-800);
    margin-bottom: 0.25rem;
}

.activity-description {
    font-size: 0.85rem;
    color: var(--gray-600);
    margin-bottom: 0.25rem;
}

.activity-time {
    font-size: 0.7rem;
    color: var(--gray-500);
}

/* Appointments Section */
.appointments-list {
    max-height: 400px;
    overflow-y: auto;
    padding-right: 0.5rem;
}

.appointment-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: 1rem;
    margin-bottom: 0.75rem;
    transition: all 0.2s ease;
}

.appointment-card:hover {
    border-color: var(--icy-blue-300);
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.1);
}

.appointment-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 0.75rem;
}

.appointment-title {
    font-weight: 600;
    color: var(--gray-800);
}

.appointment-status {
    padding: 0.25rem 0.75rem;
    border-radius: 2rem;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-confirmed {
    background: #d1fae5;
    color: #065f46;
}

.status-completed {
    background: #e2e8f0;
    color: #475569;
}

.appointment-details {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.appointment-detail {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: var(--gray-700);
}

.appointment-detail i {
    width: 16px;
    color: var(--icy-blue-500);
}

.appointment-notes {
    font-size: 0.8rem;
    color: var(--gray-600);
    background: #f8fafc;
    padding: 0.5rem;
    border-radius: 0.5rem;
    margin-top: 0.5rem;
}

/* Medical Records Section */
.medical-records-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
}

.medical-record-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: 1.25rem;
    transition: all 0.2s ease;
}

.medical-record-card:hover {
    border-color: var(--icy-blue-300);
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.1);
}

.record-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.record-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.record-icon.lab { background: #dbeafe; color: #1e40af; }
.record-icon.imaging { background: #d1fae5; color: #065f46; }
.record-icon.document { background: #fed7aa; color: #92400e; }

.record-title {
    font-weight: 600;
    color: var(--gray-800);
    margin-bottom: 0.25rem;
}

.record-meta {
    font-size: 0.75rem;
    color: var(--gray-600);
}

.record-description {
    font-size: 0.85rem;
    color: var(--gray-700);
    margin-bottom: 1rem;
    padding: 0.5rem;
    background: #f8fafc;
    border-radius: 0.5rem;
}

.record-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.75rem;
    color: var(--gray-600);
    padding-top: 0.75rem;
    border-top: 1px solid #e2e8f0;
}

.record-verified {
    color: var(--verified-color);
    font-weight: 600;
}

.record-verified i {
    margin-right: 0.25rem;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 1.25rem;
    border: 2px dashed var(--icy-blue-200);
}

.empty-state-icon {
    font-size: 4rem;
    color: var(--icy-blue-300);
    margin-bottom: 1.5rem;
}

.empty-state-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
}

.empty-state-text {
    color: var(--gray-600);
    margin-bottom: 2rem;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

.registration-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-register {
    padding: 0.75rem 2rem;
    border-radius: 3rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-register.donor {
    background: var(--donor-color);
    color: white;
}

.btn-register.donor:hover {
    background: #0d9488;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
}

.btn-register.recipient {
    background: var(--recipient-color);
    color: white;
}

.btn-register.recipient:hover {
    background: #d97706;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
}

/* Modal Styles */
.modal-custom .modal-content {
    border: 2px solid var(--icy-blue-200);
    border-radius: 1.25rem;
}

.modal-header-custom {
    background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);
    color: white;
    border-radius: 1.25rem 1.25rem 0 0;
}

.modal-header-custom.recipient {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.detail-section {
    background: #f8fafc;
    border-radius: 1rem;
    padding: 1rem;
    margin-bottom: 1rem;
}

.detail-label {
    font-size: 0.8rem;
    color: var(--gray-600);
    margin-bottom: 0.25rem;
}

.detail-value {
    font-weight: 600;
    color: var(--gray-800);
}

/* Scrollbar */
.activity-timeline::-webkit-scrollbar,
.appointments-list::-webkit-scrollbar {
    width: 6px;
}

.activity-timeline::-webkit-scrollbar-track,
.appointments-list::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.activity-timeline::-webkit-scrollbar-thumb,
.appointments-list::-webkit-scrollbar-thumb {
    background: var(--icy-blue-300);
    border-radius: 3px;
}

.activity-timeline::-webkit-scrollbar-thumb:hover,
.appointments-list::-webkit-scrollbar-thumb:hover {
    background: var(--icy-blue-400);
}

/* Responsive */
@media (max-width: 768px) {
    .welcome-title {
        font-size: 1.5rem;
    }
    
    .user-avatar-large {
        margin-left: 0;
        margin-top: 1rem;
    }
    
    .registration-grid {
        grid-template-columns: 1fr;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .card-actions {
        flex-direction: column;
    }
    
    .appointment-details {
        grid-template-columns: 1fr;
    }
    
    .medical-records-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="section">
    <div class="container">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="welcome-title">
                        Welcome back, <?php echo htmlspecialchars($userName); ?>!
                    </h1>
                    <p class="welcome-subtitle">
                        Track your transplant journey from your personalized dashboard
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="user-avatar-large">
                        <?php echo strtoupper(substr($userName, 0, 1)); ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!$isDonor && !$isRecipient): ?>
            <!-- No Registrations - Show Register Options -->
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <h2 class="empty-state-title">Start Your Transplant Journey</h2>
                <p class="empty-state-text">
                    You are not registered as a donor or recipient yet. 
                    Choose an option below to get started.
                </p>
                <div class="registration-buttons">
                    <a href="donor_registration.php" class="btn-register donor">
                        <i class="fas fa-hand-holding-heart me-2"></i>
                        Register as Donor
                    </a>
                    <a href="recipient_registration.php" class="btn-register recipient">
                        <i class="fas fa-user-injured me-2"></i>
                        Register as Recipient
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Registration Cards Grid - Shows BOTH if registered for both -->
            <div class="registration-grid">
                
                <?php if ($isDonor): ?>
                <!-- DONOR REGISTRATION CARD -->
                <div class="registration-card donor">
                    <?php
                    // Determine donor status
                    $donorStatusClass = 'status-pending';
                    $donorStatusText = 'Pending';
                    $donorStatusBadge = '🟡 Pending';
                    
                    if ($donorMatched) {
                        $donorStatusClass = 'status-matched';
                        $donorStatusText = 'Matched';
                        $donorStatusBadge = '🔴 MATCHED';
                    } elseif ($donorVerified) {
                        $donorStatusClass = 'status-verified';
                        $donorStatusText = 'Verified';
                        $donorStatusBadge = '🟢 Verified';
                    } elseif ($donorStatus === 'rejected') {
                        $donorStatusClass = 'status-rejected';
                        $donorStatusText = 'Rejected';
                        $donorStatusBadge = '🔴 Rejected';
                    }
                    ?>
                    
                    <span class="status-badge <?php echo $donorStatusClass; ?>">
                        <?php echo $donorStatusBadge; ?>
                    </span>
                    
                    <div class="card-header-custom">
                        <div class="card-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <div class="card-title">
                            <h3>Donor Registration</h3>
                            <div class="card-id">ID: <?php echo $donorId; ?></div>
                        </div>
                    </div>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Registration Date</div>
                            <div class="info-value"><?php echo date('M d, Y', strtotime($donorDate)); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Hospital</div>
                            <div class="info-value"><?php echo htmlspecialchars($donorHospital); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Blood Type</div>
                            <div class="info-value">A+</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <span class="badge <?php echo $donorStatusClass; ?>">
                                    <?php echo $donorStatusText; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="organs-list">
                        <?php 
                        $organs = is_array($donorOrgans) && !empty($donorOrgans) ? $donorOrgans : ['Kidney', 'Liver'];
                        foreach ($organs as $organ): 
                        ?>
                        <span class="organ-tag">
                            <i class="fas fa-heartbeat me-1"></i>
                            <?php echo $organ; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Progress Steps -->
                    <div class="progress-steps">
                        <div class="step <?php echo ($donorStatus !== 'not_registered') ? 'completed' : ''; ?>">
                            <div class="step-icon">1</div>
                            <div class="step-label">Registered</div>
                        </div>
                        <div class="step <?php echo ($donorVerified) ? 'completed' : (($donorStatus === 'pending') ? 'active' : ''); ?>">
                            <div class="step-icon">2</div>
                            <div class="step-label">Verified</div>
                        </div>
                        <div class="step <?php echo ($donorMatched) ? 'completed' : (($donorVerified) ? 'active' : ''); ?>">
                            <div class="step-icon">3</div>
                            <div class="step-label">Matched</div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="card-actions">
                        <button class="btn-action btn-view" onclick="viewDonorDetails()">
                            <i class="fas fa-eye"></i>
                            View Details
                        </button>
                        
                        <?php if (!$donorMatched): ?>
                        <button class="btn-action btn-delete" onclick="cancelDonorRegistration()">
                            <i class="fas fa-times"></i>
                            Cancel
                        </button>
                        <?php else: ?>
                        <button class="btn-action btn-delete" disabled>
                            <i class="fas fa-ban"></i>
                            Matched
                        </button>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($donorMatched): ?>
                    <div class="mt-3 text-center">
                        <span class="badge bg-danger">⚠️ Match Found - Hospital will contact you</span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if ($isRecipient): ?>
                <!-- RECIPIENT REGISTRATION CARD -->
                <div class="registration-card recipient">
                    <?php
                    // Determine recipient status
                    $recipientStatusClass = 'status-pending';
                    $recipientStatusText = 'Pending';
                    $recipientStatusBadge = '🟡 Pending';
                    
                    if ($recipientMatched) {
                        $recipientStatusClass = 'status-matched';
                        $recipientStatusText = 'Matched';
                        $recipientStatusBadge = '🔴 MATCHED';
                    } elseif ($recipientVerified) {
                        $recipientStatusClass = 'status-verified';
                        $recipientStatusText = 'Verified';
                        $recipientStatusBadge = '🟢 Verified';
                    } elseif ($recipientStatus === 'rejected') {
                        $recipientStatusClass = 'status-rejected';
                        $recipientStatusText = 'Rejected';
                        $recipientStatusBadge = '🔴 Rejected';
                    }
                    ?>
                    
                    <span class="status-badge <?php echo $recipientStatusClass; ?>">
                        <?php echo $recipientStatusBadge; ?>
                    </span>
                    
                    <div class="card-header-custom">
                        <div class="card-icon">
                            <i class="fas fa-user-injured"></i>
                        </div>
                        <div class="card-title">
                            <h3>Recipient Registration</h3>
                            <div class="card-id">ID: <?php echo $recipientId; ?></div>
                        </div>
                    </div>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Registration Date</div>
                            <div class="info-value"><?php echo date('M d, Y', strtotime($recipientDate)); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Hospital</div>
                            <div class="info-value"><?php echo htmlspecialchars($recipientHospital); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Blood Type</div>
                            <div class="info-value">A+</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <span class="badge <?php echo $recipientStatusClass; ?>">
                                    <?php echo $recipientStatusText; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="organs-list">
                        <?php 
                        $organs = is_array($recipientOrgans) && !empty($recipientOrgans) ? $recipientOrgans : ['Kidney', 'Liver'];
                        foreach ($organs as $organ): 
                        ?>
                        <span class="organ-tag">
                            <i class="fas fa-heartbeat me-1"></i>
                            <?php echo $organ; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Waitlist Position -->
                    <div class="info-item mb-3">
                        <div class="info-label">Waitlist Position</div>
                        <div class="info-value">
                            <span class="badge bg-warning text-dark fs-6 p-2">#12 of 45</span>
                            <small class="text-muted ms-2">Est. wait: 3-6 months</small>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="card-actions">
                        <button class="btn-action btn-view" onclick="viewRecipientDetails()">
                            <i class="fas fa-eye"></i>
                            View Details
                        </button>
                        
                        <?php if (!$recipientMatched): ?>
                        <button class="btn-action btn-delete" onclick="cancelRecipientRegistration()">
                            <i class="fas fa-times"></i>
                            Cancel
                        </button>
                        <?php else: ?>
                        <button class="btn-action btn-delete" disabled>
                            <i class="fas fa-ban"></i>
                            Matched
                        </button>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($recipientMatched): ?>
                    <div class="mt-3 text-center">
                        <span class="badge bg-danger">⚠️ Match Found - Hospital will contact you</span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>
        <?php endif; ?>

        <!-- Dashboard Sections -->
        <div class="row mt-5">
            <!-- Recent Activity (instead of notifications) -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h4 class="mb-0">
                            <i class="fas fa-history me-2" style="color: var(--icy-blue-600);"></i>
                            Recent Activity
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="activity-timeline">
                            <?php foreach ($recentActivities as $activity): ?>
                            <div class="activity-item">
                                <div class="activity-icon <?php echo $activity['color']; ?>">
                                    <i class="fas <?php echo $activity['icon']; ?>"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title"><?php echo $activity['title']; ?></div>
                                    <div class="activity-description"><?php echo $activity['description']; ?></div>
                                    <div class="activity-time">
                                        <i class="far fa-clock me-1"></i><?php echo $activity['time']; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Appointments (view-only) -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h4 class="mb-0">
                            <i class="fas fa-calendar-alt me-2" style="color: var(--icy-blue-600);"></i>
                            My Appointments
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="appointments-list">
                            <?php if ($isDonor || $isRecipient): ?>
                                <?php foreach ($appointments as $appointment): ?>
                                <div class="appointment-card">
                                    <div class="appointment-header">
                                        <span class="appointment-title"><?php echo $appointment['title']; ?></span>
                                        <span class="appointment-status status-<?php echo $appointment['status']; ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </div>
                                    <div class="appointment-details">
                                        <div class="appointment-detail">
                                            <i class="fas fa-hospital"></i>
                                            <span><?php echo $appointment['hospital']; ?></span>
                                        </div>
                                        <div class="appointment-detail">
                                            <i class="fas fa-user-md"></i>
                                            <span><?php echo $appointment['doctor']; ?></span>
                                        </div>
                                        <div class="appointment-detail">
                                            <i class="fas fa-calendar-day"></i>
                                            <span><?php echo date('M d, Y', strtotime($appointment['date'])); ?></span>
                                        </div>
                                        <div class="appointment-detail">
                                            <i class="fas fa-clock"></i>
                                            <span><?php echo $appointment['time']; ?> (<?php echo $appointment['duration']; ?>)</span>
                                        </div>
                                    </div>
                                    <?php if ($appointment['notes']): ?>
                                    <div class="appointment-notes">
                                        <i class="fas fa-info-circle me-1" style="color: var(--icy-blue-500);"></i>
                                        <?php echo $appointment['notes']; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-calendar-times mb-3" style="font-size: 3rem; color: var(--gray-400);"></i>
                                    <p class="text-muted">No appointments scheduled.</p>
                                    <p class="text-muted small">Register as donor or recipient to see appointments.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Medical Records (from hospital admin) -->
            <?php if ($isDonor || $isRecipient): ?>
            <div class="col-12 mt-4">
                <div class="card border-0 shadow-sm" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h4 class="mb-0">
                            <i class="fas fa-file-medical me-2" style="color: var(--icy-blue-600);"></i>
                            My Medical Records
                        </h4>
                        <p class="text-muted small mb-0">Records added by your hospital</p>
                    </div>
                    <div class="card-body">
                        <div class="medical-records-grid">
                            <?php foreach ($medicalRecords as $record): ?>
                            <div class="medical-record-card">
                                <div class="record-header">
                                    <div class="record-icon <?php echo $record['type']; ?>">
                                        <i class="fas <?php 
                                            echo $record['type'] == 'lab' ? 'fa-flask' : 
                                                ($record['type'] == 'imaging' ? 'fa-x-ray' : 'fa-file-alt'); 
                                        ?>"></i>
                                    </div>
                                    <div>
                                        <div class="record-title"><?php echo $record['name']; ?></div>
                                        <div class="record-meta">
                                            <?php echo $record['hospital']; ?> • <?php echo date('M d, Y', strtotime($record['date'])); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="record-description">
                                    <?php echo $record['description']; ?>
                                </div>
                                <div class="record-footer">
                                    <span>
                                        <i class="fas fa-user-check me-1" style="color: var(--verified-color);"></i>
                                        Verified by <?php echo $record['verified_by']; ?>
                                    </span>
                                    <span class="record-verified">
                                        <i class="fas fa-check-circle"></i>
                                        Verified
                                    </span>
                                </div>
                                <button class="btn btn-outline-primary btn-sm w-100 mt-2" onclick="viewMedicalRecord(<?php echo $record['id']; ?>)">
                                    <i class="fas fa-eye me-1"></i> View Record
                                </button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Donor Details Modal -->
<div class="modal fade modal-custom" id="donorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title">
                    <i class="fas fa-hand-holding-heart me-2"></i>
                    Donor Registration Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="detail-section">
                    <h6 class="mb-3">Personal Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Full Name</div>
                            <div class="detail-value mb-3"><?php echo htmlspecialchars($userName); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Email</div>
                            <div class="detail-value mb-3"><?php echo htmlspecialchars($userEmail); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Blood Type</div>
                            <div class="detail-value mb-3">A+</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Age</div>
                            <div class="detail-value mb-3">35</div>
                        </div>
                    </div>
                </div>

                <div class="detail-section">
                    <h6 class="mb-3">Donor Registration Details</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Donor ID</div>
                            <div class="detail-value mb-3"><?php echo $donorId; ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Registration Date</div>
                            <div class="detail-value mb-3"><?php echo date('F d, Y', strtotime($donorDate)); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Hospital</div>
                            <div class="detail-value mb-3"><?php echo htmlspecialchars($donorHospital); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Status</div>
                            <div class="detail-value mb-3">
                                <span class="badge <?php echo $donorStatusClass; ?>"><?php echo $donorStatusText; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="detail-section">
                    <h6 class="mb-3">Organs Registered for Donation</h6>
                    <div class="organs-list">
                        <?php 
                        $organs = is_array($donorOrgans) && !empty($donorOrgans) ? $donorOrgans : ['Kidney', 'Liver'];
                        foreach ($organs as $organ): 
                        ?>
                        <span class="organ-tag">
                            <i class="fas fa-heartbeat me-1"></i>
                            <?php echo $organ; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="detail-section">
                    <h6 class="mb-3">Medical Records</h6>
                    <?php foreach ($medicalRecords as $record): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-white rounded-3 border">
                        <div>
                            <i class="fas fa-file-medical me-2" style="color: var(--icy-blue-600);"></i>
                            <strong><?php echo $record['name']; ?></strong>
                            <small class="text-muted d-block"><?php echo $record['description']; ?></small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="viewMedicalRecord(<?php echo $record['id']; ?>)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <?php if (!$donorMatched): ?>
                <button type="button" class="btn btn-danger" onclick="cancelDonorRegistration()">
                    <i class="fas fa-times me-2"></i>Cancel Registration
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recipient Details Modal -->
<div class="modal fade modal-custom" id="recipientModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-header-custom recipient">
                <h5 class="modal-title">
                    <i class="fas fa-user-injured me-2"></i>
                    Recipient Registration Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="detail-section">
                    <h6 class="mb-3">Personal Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Full Name</div>
                            <div class="detail-value mb-3"><?php echo htmlspecialchars($userName); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Email</div>
                            <div class="detail-value mb-3"><?php echo htmlspecialchars($userEmail); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Blood Type</div>
                            <div class="detail-value mb-3">A+</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Age</div>
                            <div class="detail-value mb-3">35</div>
                        </div>
                    </div>
                </div>

                <div class="detail-section">
                    <h6 class="mb-3">Recipient Registration Details</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Recipient ID</div>
                            <div class="detail-value mb-3"><?php echo $recipientId; ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Registration Date</div>
                            <div class="detail-value mb-3"><?php echo date('F d, Y', strtotime($recipientDate)); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Hospital</div>
                            <div class="detail-value mb-3"><?php echo htmlspecialchars($recipientHospital); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Status</div>
                            <div class="detail-value mb-3">
                                <span class="badge <?php echo $recipientStatusClass; ?>"><?php echo $recipientStatusText; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="detail-section">
                    <h6 class="mb-3">Organs Needed</h6>
                    <div class="organs-list">
                        <?php 
                        $organs = is_array($recipientOrgans) && !empty($recipientOrgans) ? $recipientOrgans : ['Kidney', 'Liver'];
                        foreach ($organs as $organ): 
                        ?>
                        <span class="organ-tag">
                            <i class="fas fa-heartbeat me-1"></i>
                            <?php echo $organ; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="detail-section">
                    <h6 class="mb-3">Waitlist Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Current Position</div>
                            <div class="detail-value mb-3">
                                <span class="badge bg-warning text-dark fs-6">#12 of 45</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Estimated Wait Time</div>
                            <div class="detail-value mb-3">3-6 months</div>
                        </div>
                    </div>
                </div>

                <div class="detail-section">
                    <h6 class="mb-3">Medical Records</h6>
                    <?php foreach ($medicalRecords as $record): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-white rounded-3 border">
                        <div>
                            <i class="fas fa-file-medical me-2" style="color: var(--icy-blue-600);"></i>
                            <strong><?php echo $record['name']; ?></strong>
                            <small class="text-muted d-block"><?php echo $record['description']; ?></small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="viewMedicalRecord(<?php echo $record['id']; ?>)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <?php if (!$recipientMatched): ?>
                <button type="button" class="btn btn-danger" onclick="cancelRecipientRegistration()">
                    <i class="fas fa-times me-2"></i>Cancel Registration
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// View Donor Details
function viewDonorDetails() {
    const modal = new bootstrap.Modal(document.getElementById('donorModal'));
    modal.show();
}

// View Recipient Details
function viewRecipientDetails() {
    const modal = new bootstrap.Modal(document.getElementById('recipientModal'));
    modal.show();
}

// View Medical Record
function viewMedicalRecord(recordId) {
    // Find the record
    const records = <?php echo json_encode($medicalRecords); ?>;
    const record = records.find(r => r.id === recordId);
    
    if (record) {
        alert(`Viewing: ${record.name}\n\n${record.description}\n\nAdded by: ${record.hospital}\nVerified by: ${record.verified_by}\nDate: ${record.date}`);
    }
}

// Cancel Donor Registration
function cancelDonorRegistration() {
    const isMatched = <?php echo $donorMatched ? 'true' : 'false'; ?>;
    
    if (isMatched) {
        alert('Cannot cancel registration! You have been matched with a recipient. Please contact the hospital.');
        return;
    }
    
    if (confirm('Are you sure you want to cancel your DONOR registration? This action cannot be undone.')) {
        // Here you would call your cancellation API
        alert('Donor registration cancelled. Redirecting...');
        window.location.href = 'user_dashboard.php';
    }
}

// Cancel Recipient Registration
function cancelRecipientRegistration() {
    const isMatched = <?php echo $recipientMatched ? 'true' : 'false'; ?>;
    
    if (isMatched) {
        alert('Cannot cancel registration! A donor has been matched with you. Please contact the hospital.');
        return;
    }
    
    if (confirm('Are you sure you want to cancel your RECIPIENT registration? This action cannot be undone.')) {
        // Here you would call your cancellation API
        alert('Recipient registration cancelled. Redirecting...');
        window.location.href = 'user_dashboard.php';
    }
}
</script>

<?php include 'includes/footer.php'; ?>