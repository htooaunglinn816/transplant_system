<?php
require_once 'includes/session.php';

// Check if hospital admin
if (!isHospitalAdmin()) {
    header('Location: home.php');
    exit();
}

$pageTitle = 'Notifications | LifeSync Transplant System';
$currentPage = 'hospital_notifications';

// Get hospital admin info
$hospitalAdminName = $_SESSION['hospital_admin_name'] ?? $_SESSION['user_email'] ?? 'Hospital Admin User';
$firstName = explode('@', $_SESSION['user_email'] ?? 'admin')[0];

// Get current hospital name
$currentHospital = "City General Hospital"; // This should be dynamic

// Load notifications from file if exists, otherwise use sample data
$notificationsFile = 'data/notifications.json';
$allNotifications = [];

if (file_exists($notificationsFile)) {
    $allNotifications = json_decode(file_get_contents($notificationsFile), true) ?: [];
} else {
    // Sample notifications data with all types
    $allNotifications = [
        // ============= MATCH NOTIFICATIONS =============
        [
            'id' => 1, 
            'type' => 'match', 
            'title' => 'Cross-Hospital Match Found: Kidney', 
            'message' => 'A kidney donor from your hospital has been matched with a recipient at Metro Medical Center.',
            'time' => '10 minutes ago', 
            'read' => false, 
            'priority' => 'high',
            'target_hospitals' => ['City General Hospital', 'Metro Medical Center'],
            'match_details' => [
                'donor_hospital' => 'City General Hospital',
                'recipient_hospital' => 'Metro Medical Center',
                'organ' => 'Kidney',
                'blood_type' => 'O+',
                'match_score' => '94%',
                'donor_id' => 'DNR-2024-10234',
                'recipient_id' => 'RCP-2024-10567',
                'donor_name' => 'John Smith',
                'recipient_name' => 'Sarah Johnson',
                'donor_medical' => 'eGFR: 85 mL/min, Creatinine: 0.9 mg/dL, Proteinuria: 0.15 g/24h, Blood Pressure: 118/75, Diabetes: No, Kidney Issues: None, Notes: Healthy donor, excellent kidney function',
                'recipient_medical' => 'eGFR: 15 mL/min, Creatinine: 6.5 mg/dL, Proteinuria: 2.5 g/24h, Blood Pressure: 160/95, Diabetes: Type 2, Kidney Issues: Stones, Notes: End stage renal disease, dialysis 3x/week, Waiting since: 45 days, Urgency: High, Tissue type: Compatible',
                'match_id' => 'MCH-2024-10001',
                'donor_contact' => '+1 (555) 123-4567',
                'recipient_contact' => '+1 (555) 234-5678',
                'donor_hospital_contact' => '+1 (555) 987-6543',
                'recipient_hospital_contact' => '+1 (555) 876-5432',
                'donor_hospital_email' => 'transplant@citygeneral.org',
                'recipient_hospital_email' => 'organcoord@metromedical.org'
            ]
        ],
        [
            'id' => 2, 
            'type' => 'match', 
            'title' => 'Cross-Hospital Match Found: Liver', 
            'message' => 'A liver recipient from your hospital has been matched with a donor at University Medical Center.',
            'time' => '1 hour ago', 
            'read' => false, 
            'priority' => 'high',
            'target_hospitals' => ['City General Hospital', 'University Medical Center'],
            'match_details' => [
                'donor_hospital' => 'University Medical Center',
                'recipient_hospital' => 'City General Hospital',
                'organ' => 'Liver',
                'blood_type' => 'B+',
                'match_score' => '89%',
                'donor_id' => 'DNR-2024-10789',
                'recipient_id' => 'RCP-2024-10123',
                'donor_name' => 'Michael Chen',
                'recipient_name' => 'David Wilson',
                'donor_medical' => 'ALT: 25 U/L, AST: 28 U/L, Bilirubin: 0.8 mg/dL, Albumin: 4.2 g/dL, Alcohol: Occasional, Hepatitis: None, Notes: Healthy liver, normal enzyme levels, Age: 32, No contraindications',
                'recipient_medical' => 'ALT: 95 U/L, AST: 110 U/L, Bilirubin: 2.8 mg/dL, Albumin: 3.2 g/dL, Alcohol: Heavy, Hepatitis: Hepatitis C, Notes: Cirrhosis, MELD Score: 28, Waiting time: 120 days, Compatible',
                'match_id' => 'MCH-2024-10002',
                'donor_contact' => '+1 (555) 345-6789',
                'recipient_contact' => '+1 (555) 456-7890',
                'donor_hospital_contact' => '+1 (555) 765-4321',
                'recipient_hospital_contact' => '+1 (555) 654-3210',
                'donor_hospital_email' => 'donorcoord@universitymed.org',
                'recipient_hospital_email' => 'transplant@citygeneral.org'
            ]
        ],
        
        // ============= REJECTION NOTIFICATIONS =============
        [
            'id' => 3,
            'type' => 'rejection',
            'title' => 'Match Rejected: Kidney Donation',
            'message' => 'Metro Medical Center has rejected the kidney match for your donor John Smith. Reason: Medical incompatibility detected.',
            'time' => '2 hours ago',
            'read' => false,
            'priority' => 'high',
            'target_hospitals' => ['City General Hospital'],
            'rejection_details' => [
                'match_id' => 'MCH-2024-10001',
                'donor_name' => 'John Smith',
                'donor_id' => 'DNR-2024-10234',
                'recipient_hospital' => 'Metro Medical Center',
                'recipient_hospital_contact' => '+1 (555) 876-5432',
                'recipient_hospital_email' => 'transplant@metromedical.org',
                'organ' => 'Kidney',
                'rejection_reason' => 'Medical Incompatibility',
                'rejection_details' => 'Additional testing revealed HLA incompatibility that was not detected in initial screening.',
                'rejection_date' => '2024-02-20 14:30'
            ]
        ],
        [
            'id' => 4,
            'type' => 'rejection',
            'title' => 'Match Rejected: Liver Transplant',
            'message' => 'University Medical Center has rejected the liver match for your recipient David Wilson. Reason: Recipient condition changed.',
            'time' => '5 hours ago',
            'read' => true,
            'priority' => 'medium',
            'target_hospitals' => ['City General Hospital'],
            'rejection_details' => [
                'match_id' => 'MCH-2024-10002',
                'recipient_name' => 'David Wilson',
                'recipient_id' => 'RCP-2024-10123',
                'recipient_hospital' => 'University Medical Center',
                'recipient_hospital_contact' => '+1 (555) 654-3210',
                'recipient_hospital_email' => 'transplant@universitymed.org',
                'organ' => 'Liver',
                'rejection_reason' => 'Recipient Condition Changed',
                'rejection_details' => 'Recipient developed acute infection, temporarily ineligible for transplant.',
                'rejection_date' => '2024-02-20 09:15'
            ]
        ],
        
        // ============= APPOINTMENT NOTIFICATIONS =============
        // Appointment for DONOR from City General Hospital going to Metro Medical Center
        [
            'id' => 5,
            'type' => 'appointment',
            'title' => 'Appointment Scheduled: Kidney Transplant',
            'message' => 'Transplant appointment scheduled for your donor John Smith (ID: DNR-2024-10234) at Metro Medical Center.',
            'time' => '1 day ago',
            'read' => false,
            'priority' => 'high',
            'target_hospitals' => ['City General Hospital'], // Sent to donor's hospital
            'appointment_details' => [
                'match_id' => 'MCH-2024-10001',
                'our_patient_type' => 'donor', // This is our patient type
                'our_patient_id' => 'DNR-2024-10234',
                'our_patient_name' => 'John Smith',
                'organ' => 'Kidney',
                'other_hospital' => 'Metro Medical Center',
                'other_hospital_contact' => '+1 (555) 876-5432',
                'other_hospital_email' => 'transplant@metromedical.org',
                'other_hospital_department' => 'Transplant Unit, 4th Floor',
                'appointment_date' => '2024-03-15',
                'appointment_time' => '09:00 AM',
                'appointment_location' => 'Metro Medical Center - Transplant Unit, 4th Floor',
                'surgeon' => 'Dr. Robert Williams',
                'coordinator' => 'Nurse Patricia Martinez',
                'preparation_notes' => 'Patient must arrive 2 hours early for final blood work. No food after midnight. Bring all medications and ID.',
                'contact_phone' => '+1 (555) 876-5432',
                'contact_email' => 'transplant@metromedical.org',
                'status' => 'confirmed'
            ]
        ],
        // Appointment for RECIPIENT from City General Hospital receiving from University Medical Center
        [
            'id' => 6,
            'type' => 'appointment',
            'title' => 'Pre-Transplant Evaluation Scheduled',
            'message' => 'Pre-transplant evaluation scheduled for your recipient David Wilson (ID: RCP-2024-10123) at University Medical Center.',
            'time' => '2 days ago',
            'read' => true,
            'priority' => 'medium',
            'target_hospitals' => ['City General Hospital'], // Sent to recipient's hospital
            'appointment_details' => [
                'match_id' => 'MCH-2024-10002',
                'our_patient_type' => 'recipient',
                'our_patient_id' => 'RCP-2024-10123',
                'our_patient_name' => 'David Wilson',
                'organ' => 'Liver',
                'other_hospital' => 'University Medical Center',
                'other_hospital_contact' => '+1 (555) 765-4321',
                'other_hospital_email' => 'livertransplant@universitymed.org',
                'other_hospital_department' => 'Liver Transplant Clinic',
                'appointment_date' => '2024-03-10',
                'appointment_time' => '10:30 AM',
                'appointment_location' => 'University Medical Center - Liver Transplant Clinic',
                'surgeon' => 'Dr. Michael Chen',
                'coordinator' => 'Nurse Sarah Thompson',
                'preparation_notes' => 'Bring all medical records, insurance information, and list of current medications. Blood work will be done on site.',
                'contact_phone' => '+1 (555) 765-4321',
                'contact_email' => 'livertransplant@universitymed.org',
                'status' => 'confirmed'
            ]
        ],
        
        // ============= APPLICATION NOTIFICATIONS =============
        [
            'id' => 7,
            'type' => 'application',
            'title' => 'New Liver Donor Application', 
            'message' => 'Michael Chen submitted a liver donor application to your hospital. Blood type: B+, Age: 42.',
            'time' => '1 hour ago', 
            'read' => false, 
            'priority' => 'medium',
            'target_hospitals' => ['City General Hospital'],
            'applicant_id' => 'DNR-2024-10023',
            'applicant_name' => 'Michael Chen',
            'applicant_type' => 'donor',
            'applicant_email' => 'michael.chen@email.com',
            'applicant_phone' => '+1 (555) 123-4567',
            'applicant_organs' => 'Liver',
            'applicant_blood' => 'B+'
        ],
        [
            'id' => 8,
            'type' => 'application',
            'title' => 'New Recipient Registration', 
            'message' => 'David Wilson registered as kidney recipient at your hospital. Blood type: AB-, Urgency: High.',
            'time' => '5 hours ago', 
            'read' => true, 
            'priority' => 'high',
            'target_hospitals' => ['City General Hospital'],
            'applicant_id' => 'RCP-2024-10045',
            'applicant_name' => 'David Wilson',
            'applicant_type' => 'recipient',
            'applicant_email' => 'david.wilson@email.com',
            'applicant_phone' => '+1 (555) 234-5678',
            'applicant_organs' => 'Kidney',
            'applicant_blood' => 'AB-'
        ]
    ];
}

// Filter notifications for current hospital
$filteredNotifications = array_filter($allNotifications, function($notification) use ($currentHospital) {
    return in_array($currentHospital, $notification['target_hospitals']);
});

$notifications = array_values($filteredNotifications);

// Count unread notifications
$unreadCount = 0;
foreach ($notifications as $notification) {
    if (!$notification['read']) {
        $unreadCount++;
    }
}

// Start output buffering
ob_start();
?>

<!-- Include Hospital Notification CSS with correct path and cache busting -->
<link rel="stylesheet" href="assets/css/hospital_notification.css?v=<?php echo time(); ?>">

<!-- Set current hospital for JavaScript -->
<script>
    document.body.setAttribute('data-current-hospital', '<?php echo htmlspecialchars($currentHospital); ?>');
</script>

<!-- Welcome Header -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-700) 100%); color: white; border-radius: 1.25rem;">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-3">Transplant Notifications</h2>
                        <p class="mb-0">Showing notifications relevant to <strong><?php echo htmlspecialchars($currentHospital); ?></strong></p>
                        <p class="mt-2 mb-0"><i class="fas fa-info-circle me-1"></i> Click on any notification to view details.</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="notification-bell mx-auto">
                            <i class="fas fa-bell" style="font-size: 2.5rem;"></i>
                            <?php if ($unreadCount > 0): ?>
                                <span class="notification-badge"><?php echo $unreadCount; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notification Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h4 class="mb-0">Transplant Operations</h4>
            <div class="d-flex gap-2">
                <button class="btn btn-hospital" id="markAllReadBtn">
                    <i class="fas fa-check-double me-2"></i>
                    Mark All as Read
                </button>
                <button class="btn btn-outline-hospital" onclick="clearAllNotifications()">
                    <i class="fas fa-trash me-1"></i> Clear All
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Notification Filters -->
<!-- Notification Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="filter-container">
            <div class="filter-group">
                <i class="fas fa-filter me-2"></i>
                <select class="filter-select" id="filterSelect" onchange="applyFilter(this.value)">
                    <option value="all">All Notifications</option>
                    <option value="match">Cross-Hospital Matches</option>
                    <option value="rejection">Rejections</option>
                    <option value="appointment">Appointments</option>
                    <option value="application">Applications</option>
                    <option value="unread">Unread</option>
                    <option value="high"> High Priority</option>
                </select>
            </div>
            
        </div>
    </div>
</div>

<!-- Notifications List -->
<div class="section-card">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-bell me-2"></i> Recent Activity</h5>
        <span class="badge bg-primary"><?php echo count($notifications); ?> total</span>
    </div>
    <div class="p-3">
        <div id="notifications-list">

<?php
// Generate notifications HTML
if (count($notifications) > 0) {
    foreach ($notifications as $notification) {
        $priorityClass = 'priority-' . $notification['priority'];
        $readClass = $notification['read'] ? '' : 'unread';
        $typeClass = 'type-' . $notification['type'];
        $icon = '';
        $typeLabel = '';
        $actionButton = '';
        $clickHandler = '';
        
        switch($notification['type']) {
            case 'match':
                $icon = 'fas fa-link';
                $typeLabel = 'Cross-Hospital Match';
                $matchDetails = json_encode($notification['match_details']);
                $clickHandler = 'onclick="showMatchDetails(' . htmlspecialchars($matchDetails, ENT_QUOTES, 'UTF-8') . ', ' . $notification['id'] . ')"';
                break;
                
            case 'rejection':
                $icon = 'fas fa-times-circle';
                $typeLabel = 'Match Rejected';
                $rejectionDetails = json_encode($notification['rejection_details']);
                $clickHandler = 'onclick="showRejectionDetails(' . htmlspecialchars($rejectionDetails, ENT_QUOTES, 'UTF-8') . ', ' . $notification['id'] . ')"';
                break;
                
            case 'appointment':
                $icon = 'fas fa-calendar-check';
                $typeLabel = 'Appointment';
                $appointmentDetails = json_encode($notification['appointment_details']);
                $clickHandler = 'onclick="showAppointmentDetails(' . htmlspecialchars($appointmentDetails, ENT_QUOTES, 'UTF-8') . ', ' . $notification['id'] . ')"';
                break;
                
            case 'application':
                $icon = 'fas fa-user-plus';
                $typeLabel = (strpos($notification['title'], 'Recipient') !== false) ? 'Recipient Registration' : 'Donor Application';
                $applicantData = json_encode([
                    'id' => $notification['applicant_id'],
                    'name' => $notification['applicant_name'],
                    'type' => $notification['applicant_type'],
                    'email' => $notification['applicant_email'] ?? '',
                    'phone' => $notification['applicant_phone'] ?? '',
                    'organs' => $notification['applicant_organs'] ?? '',
                    'blood' => $notification['applicant_blood'] ?? ''
                ]);
                $clickHandler = 'onclick="goToApplicant(' . htmlspecialchars($applicantData, ENT_QUOTES, 'UTF-8') . ', ' . $notification['id'] . ')"';
                break;
        }
        
        // Add mark as read button for all types
        $actionButton = '<button class="btn btn-sm btn-success mark-read-btn" data-id="' . $notification['id'] . '" ' . ($notification['read'] ? 'disabled' : '') . ' title="Mark as Read">
                            <i class="fas fa-check"></i>
                        </button>';
        
        ?>
                <div class="notification-card <?php echo $readClass . ' ' . $priorityClass . ' ' . $typeClass; ?>" 
                     data-id="<?php echo $notification['id']; ?>" 
                     data-type="<?php echo $notification['type']; ?>" 
                     data-priority="<?php echo $notification['priority']; ?>" 
                     data-read="<?php echo $notification['read'] ? 'true' : 'false'; ?>"
                     <?php echo $clickHandler; ?>>
                    <div class="d-flex align-items-start">
                        <div class="notification-icon">
                            <i class="<?php echo $icon; ?>"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <h6 class="mb-1"><?php echo $notification['title']; ?></h6>
                                <small class="text-muted"><?php echo $notification['time']; ?></small>
                            </div>
                            <p class="mb-2"><?php echo $notification['message']; ?></p>
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <span class="badge bg-<?php 
                                    echo $notification['priority'] === 'high' ? 'danger' : 
                                        ($notification['priority'] === 'medium' ? 'warning' : 'info'); 
                                ?>">
                                    <?php echo ucfirst($notification['priority']); ?> Priority
                                </span>
                                <span class="badge bg-<?php 
                                    echo $notification['type'] === 'match' ? 'success' : 
                                        ($notification['type'] === 'rejection' ? 'danger' : 
                                        ($notification['type'] === 'appointment' ? 'info' : 'secondary')); 
                                ?>">
                                    <?php echo $typeLabel; ?>
                                </span>
                            </div>
                        </div>
                        <div class="ms-3 d-flex align-items-center">
                            <?php echo $actionButton; ?>
                        </div>
                    </div>
                </div>
        <?php
    }
} else {
    ?>
            <div class="text-center py-5">
                <i class="fas fa-bell-slash" style="font-size: 3rem; color: var(--hospital-blue-300); margin-bottom: 1rem;"></i>
                <h5 class="text-muted">No notifications for your hospital</h5>
                <p class="text-muted">New notifications will appear here when they involve your hospital.</p>
            </div>
    <?php
}
?>

        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row mt-4">
    <div class="col-md-3 col-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-bell"></i>
            </div>
            <div class="stat-number"><?php echo count($notifications); ?></div>
            <div class="stat-label">Total</div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <i class="fas fa-link"></i>
            </div>
            <?php 
            $matchCount = count(array_filter($notifications, function($n) { 
                return $n['type'] === 'match'; 
            })); 
            ?>
            <div class="stat-number"><?php echo $matchCount; ?></div>
            <div class="stat-label">Matches</div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                <i class="fas fa-times-circle"></i>
            </div>
            <?php 
            $rejectionCount = count(array_filter($notifications, function($n) { 
                return $n['type'] === 'rejection'; 
            })); 
            ?>
            <div class="stat-number"><?php echo $rejectionCount; ?></div>
            <div class="stat-label">Rejections</div>
        </div>
    </div>
    
    <div class="col-md-3 col-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                <i class="fas fa-calendar-check"></i>
            </div>
            <?php 
            $appointmentCount = count(array_filter($notifications, function($n) { 
                return $n['type'] === 'appointment'; 
            })); 
            ?>
            <div class="stat-number"><?php echo $appointmentCount; ?></div>
            <div class="stat-label">Appointments</div>
        </div>
    </div>
</div>

<!-- Match Details Modal -->
<div class="modal fade" id="matchDetailsModal" tabindex="-1" aria-labelledby="matchDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <h5 class="modal-title" id="matchDetailsModalLabel">
                    <i class="fas fa-link me-2"></i> Cross-Hospital Match Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="matchDetailsContent">
                <!-- Content will be filled dynamically -->
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Rejection Details Modal -->
<div class="modal fade" id="rejectionDetailsModal" tabindex="-1" aria-labelledby="rejectionDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
                <h5 class="modal-title" id="rejectionDetailsModalLabel">
                    <i class="fas fa-times-circle me-2"></i> Match Rejection Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="rejectionDetailsContent">
                <!-- Content will be filled dynamically -->
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Appointment Details Modal -->
<div class="modal fade" id="appointmentDetailsModal" tabindex="-1" aria-labelledby="appointmentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white;">
                <h5 class="modal-title" id="appointmentDetailsModalLabel">
                    <i class="fas fa-calendar-check me-2"></i> Appointment Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="appointmentDetailsContent">
                <!-- Content will be filled dynamically -->
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Include Hospital Notification JavaScript -->
<script src="assets/js/hospital_notification.js?v=<?php echo time(); ?>"></script>

<?php
// Get the content
$content = ob_get_clean();

// Include the template
require_once 'hospital_admin_template.php';
?>