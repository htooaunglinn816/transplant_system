<?php
require_once 'includes/session.php';

// Check if hospital admin
if (!isHospitalAdmin()) {
    header('Location: home.php');
    exit();
}

// Base template for all hospital admin pages
?>
<!doctype html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Admin - Transplant Management System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    
    <style>
        <?php include 'assets/css/styles.css'; ?>
        
        /* Hospital Admin Specific Styles */
        :root {
            --hospital-blue-50: #f0f9ff;
            --hospital-blue-100: #e0f2fe;
            --hospital-blue-200: #bae6fd;
            --hospital-blue-300: #7dd3fc;
            --hospital-blue-400: #38bdf8;
            --hospital-blue-500: #0ea5e9;
            --hospital-blue-600: #0284c7;
            --hospital-blue-700: #0369a1;
            --hospital-blue-800: #075985;
            --hospital-blue-900: #0c4a6e;
            --success-green: #10b981;
            --warning-orange: #f59e0b;
            --error-red: #ef4444;
        }

        /* Hospital-specific styling */
        .hospital-info {
            background: var(--hospital-blue-50);
            padding: 1rem;
            border-radius: 0.75rem;
            border: 2px solid var(--hospital-blue-200);
            margin-bottom: 1rem;
        }

        .hospital-name {
            color: var(--hospital-blue-800);
            font-weight: 600;
            margin: 0;
        }

        .hospital-code {
            color: var(--hospital-blue-600);
            font-size: 0.85rem;
            margin: 0;
        }

        .stat-card {
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(2, 132, 199, 0.12);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            white-space: nowrap;
        }

        .status-active { 
            background: rgba(16, 185, 129, 0.1); 
            color: var(--success-green); 
        }
        .status-pending { 
            background: rgba(245, 158, 11, 0.1); 
            color: var(--warning-orange); 
        }
        .status-urgent { 
            background: rgba(239, 68, 68, 0.1); 
            color: var(--error-red); 
        }
        .status-verified { 
            background: rgba(16, 185, 129, 0.1); 
            color: var(--success-green); 
        }
        .status-rejected { 
            background: rgba(239, 68, 68, 0.1); 
            color: var(--error-red); 
        }
        .status-waiting {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .btn-hospital {
            background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-600) 100%);
            border: none;
            color: white;
            transition: all 0.3s;
        }

        .btn-hospital:hover {
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
            transform: translateY(-2px);
            color: white;
        }

        .emergency-profile {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border: 2px solid var(--warning-orange);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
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
        }

        .notification-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1rem;
            border-left: 4px solid var(--hospital-blue-500);
            margin-bottom: 0.75rem;
            transition: all 0.3s;
        }

        .notification-card.unread {
            background: var(--hospital-blue-50);
            border-left-color: var(--hospital-blue-600);
        }

        .notification-card:hover {
            background: var(--hospital-blue-50);
        }

        .donor-recipient-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1rem;
            border: 2px solid var(--hospital-blue-200);
            margin-bottom: 0.5rem;
        }

        /* Modal styles */
        .modal-hospital {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
        }

        .modal-hospital .modal-content {
            border: 2px solid var(--hospital-blue-200);
            border-radius: 1rem;
        }
    </style>
</head>
<body>
    <?php 
    // Include your existing header and sidebar
    include 'includes/header.php'; 
    include 'includes/sidebar.php'; 
    ?>

    <!-- Main Content Area -->
    <div class="section">
        <div class="container">
            <!-- Hospital Info Banner -->
            <div class="hospital-info">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="hospital-name">City General Hospital</h4>
                        <p class="hospital-code">Hospital Code: HOSP-001 | Administrator: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-primary">
                            <i class="fas fa-hospital me-1"></i> Hospital Admin Mode
                        </span>
                    </div>
                </div>
            </div>

            <!-- Page-specific content will go here -->
            <?php 
            // This will be filled by individual pages
            if (!empty($content)) {
                echo $content;
            }
            ?>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast align-items-center text-white border-0" id="hospitalToast" role="alert" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; display: none; background: var(--hospital-blue-600); border-radius: 0.75rem;">
        <div class="d-flex">
            <div class="toast-body" id="hospitalToastMessage">
                <!-- Message will go here -->
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Hospital Admin JavaScript Functions
        function showToast(message, type = 'info') {
            const toast = document.getElementById('hospitalToast');
            const toastMessage = document.getElementById('hospitalToastMessage');
            
            toastMessage.textContent = message;
            
            // Set color based on type
            const colors = {
                success: 'var(--success-green)',
                error: 'var(--error-red)',
                info: 'var(--hospital-blue-600)',
                warning: 'var(--warning-orange)'
            };
            
            toast.style.background = colors[type] || colors.info;
            
            // Show toast
            toast.style.display = 'block';
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
            
            // Auto hide
            setTimeout(() => {
                bsToast.hide();
            }, 3000);
        }

        // Common functions for hospital admin
        function verifyApplicant(applicantId, applicantName) {
            if (confirm(`Are you sure you want to verify ${applicantName}?`)) {
                // In real application, make AJAX call here
                showToast(`${applicantName} verified successfully!`, 'success');
            }
        }

        function rejectApplicant(applicantId, applicantName) {
            if (confirm(`Are you sure you want to reject ${applicantName}?`)) {
                // In real application, make AJAX call here
                showToast(`${applicantName} rejected.`, 'info');
            }
        }

        function markNotificationAsRead(notificationId) {
            // In real application, make AJAX call here
            const notificationCard = document.querySelector(`.notification-card[data-id="${notificationId}"]`);
            if (notificationCard) {
                notificationCard.classList.remove('unread');
                showToast('Notification marked as read.', 'info');
            }
        }

        function markAllNotificationsAsRead() {
            const unreadCards = document.querySelectorAll('.notification-card.unread');
            unreadCards.forEach(card => {
                card.classList.remove('unread');
            });
            showToast('All notifications marked as read.', 'info');
        }

        function clearAllNotifications() {
            if (confirm('Are you sure you want to clear all notifications?')) {
                // In real application, make AJAX call here
                showToast('All notifications cleared.', 'info');
            }
        }
    </script>
</body>
</html>