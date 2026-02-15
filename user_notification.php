
<?php
require_once 'includes/session.php';
requireTransplantUser();

$pageTitle = 'Notifications | Transplant User';
$currentPage = 'user_notification';

// Get user info from session
$userName = $_SESSION['user_full_name'] ?? 'User One';
$userEmail = $_SESSION['user_email'] ?? 'testUser@gmail.com';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="section">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-3 text-gradient">Notifications</h2>
                <p class="text-muted">Stay updated with your transplant journey</p>
            </div>
        </div>
        
        <!-- Notification Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center" style="border-radius: 1.25rem; border: 2px solid var(--primary-blue);">
                    <div class="card-body py-3">
                        <h3 class="mb-1" id="total-notifications">7</h3>
                        <p class="text-muted mb-0">Total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center" style="border-radius: 1.25rem; border: 2px solid var(--warning-orange);">
                    <div class="card-body py-3">
                        <h3 class="mb-1" id="unread-notifications">3</h3>
                        <p class="text-muted mb-0">Unread</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center" style="border-radius: 1.25rem; border: 2px solid var(--success-green);">
                    <div class="card-body py-3">
                        <h3 class="mb-1" id="read-notifications">4</h3>
                        <p class="text-muted mb-0">Read</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center" style="border-radius: 1.25rem; border: 2px solid var(--danger-red);">
                    <div class="card-body py-3">
                        <h3 class="mb-1" id="urgent-notifications">1</h3>
                        <p class="text-muted mb-0">Urgent</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Notification Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius: 1.25rem;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Notification Management</h5>
                            <div class="d-flex gap-2">
                                <button class="btn btn-success" onclick="markAllAsRead()">
                                    <i class="fas fa-check-double me-2"></i>Mark All Read
                                </button>
                                <button class="btn btn-danger" onclick="clearAllNotifications()">
                                    <i class="fas fa-trash me-2"></i>Clear All
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Notifications List -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-lg" style="border-radius: 1.25rem;">
                    <div class="card-body">
                        <h4 class="mb-4"><i class="fas fa-bell me-2"></i>Your Notifications</h4>
                        
                        <div class="list-group" id="notifications-list">
                            <!-- Unread Notifications -->
                            <div class="list-group-item list-group-item-action mb-3 border-start border-5 border-warning" onclick="markAsRead(1)">
                                <div class="d-flex w-100 justify-content-between">
                                    <div>
                                        <h5 class="mb-1"><i class="fas fa-user-check me-2 text-success"></i>Registration Complete</h5>
                                        <p class="mb-1">You have been successfully registered as a donor in our system.</p>
                                        <small class="text-muted">Medical Team • 2 minutes ago</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-warning text-dark">Unread</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="list-group-item list-group-item-action mb-3 border-start border-5 border-warning" onclick="markAsRead(2)">
                                <div class="d-flex w-100 justify-content-between">
                                    <div>
                                        <h5 class="mb-1"><i class="fas fa-clock me-2 text-info"></i>Verification Pending</h5>
                                        <p class="mb-1">Your medical documents are under verification by our team.</p>
                                        <small class="text-muted">Verification Team • 10 minutes ago</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-warning text-dark">Unread</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="list-group-item list-group-item-action mb-3 border-start border-5 border-danger" onclick="markAsRead(3)">
                                <div class="d-flex w-100 justify-content-between">
                                    <div>
                                        <h5 class="mb-1"><i class="fas fa-exclamation-triangle me-2 text-danger"></i>Urgent: Test Results</h5>
                                        <p class="mb-1">Your recent test results require immediate attention. Please contact your doctor.</p>
                                        <small class="text-muted">Lab Results • 1 hour ago</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-danger">Urgent</span>
                                        <span class="badge bg-warning text-dark">Unread</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Read Notifications -->
                            <div class="list-group-item list-group-item-action mb-3 border-start border-5 border-success">
                                <div class="d-flex w-100 justify-content-between">
                                    <div>
                                        <h5 class="mb-1"><i class="fas fa-calendar-alt me-2 text-primary"></i>Appointment Updated</h5>
                                        <p class="mb-1">Your appointment date has been changed. Please check your schedule.</p>
                                        <small class="text-muted">City General Hospital • 30 minutes ago</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-success">Read</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="list-group-item list-group-item-action mb-3 border-start border-5 border-success">
                                <div class="d-flex w-100 justify-content-between">
                                    <div>
                                        <h5 class="mb-1"><i class="fas fa-heart me-2 text-danger"></i>Match Found</h5>
                                        <p class="mb-1">A potential donor-recipient match has been found for your case.</p>
                                        <small class="text-muted">Matching System • 15 minutes ago</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-success">Read</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="list-group-item list-group-item-action mb-3 border-start border-5 border-success">
                                <div class="d-flex w-100 justify-content-between">
                                    <div>
                                        <h5 class="mb-1"><i class="fas fa-calendar-day me-2 text-info"></i>Appointment Reminder</h5>
                                        <p class="mb-1">You have an appointment scheduled for today at 2:00 PM.</p>
                                        <small class="text-muted">System Reminder • Today</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-success">Read</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="list-group-item list-group-item-action mb-3 border-start border-5 border-success">
                                <div class="d-flex w-100 justify-content-between">
                                    <div>
                                        <h5 class="mb-1"><i class="fas fa-phone me-2 text-primary"></i>Contact Attempt</h5>
                                        <p class="mb-1">A hospital representative tried to contact you. Please check your messages.</p>
                                        <small class="text-muted">Hospital Support • Just now</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-success">Read</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Notification data
    let notifications = [
        { id: 1, text: "Registration Complete", read: false, urgent: false, time: "2 minutes ago" },
        { id: 2, text: "Verification Pending", read: false, urgent: false, time: "10 minutes ago" },
        { id: 3, text: "Urgent: Test Results", read: false, urgent: true, time: "1 hour ago" },
        { id: 4, text: "Appointment Updated", read: true, urgent: false, time: "30 minutes ago" },
        { id: 5, text: "Match Found", read: true, urgent: false, time: "15 minutes ago" },
        { id: 6, text: "Appointment Reminder", read: true, urgent: false, time: "Today" },
        { id: 7, text: "Contact Attempt", read: true, urgent: false, time: "Just now" }
    ];
    
    function updateStats() {
        const total = notifications.length;
        const unread = notifications.filter(n => !n.read).length;
        const read = notifications.filter(n => n.read).length;
        const urgent = notifications.filter(n => n.urgent && !n.read).length;
        
        document.getElementById('total-notifications').textContent = total;
        document.getElementById('unread-notifications').textContent = unread;
        document.getElementById('read-notifications').textContent = read;
        document.getElementById('urgent-notifications').textContent = urgent;
    }
    
    function markAsRead(notificationId) {
        const notification = notifications.find(n => n.id === notificationId);
        if (notification && !notification.read) {
            notification.read = true;
            
            // Update the UI for this notification
            const notificationElement = document.querySelector(`[onclick="markAsRead(${notificationId})"]`);
            if (notificationElement) {
                notificationElement.classList.remove('border-warning');
                notificationElement.classList.add('border-success');
                
                // Remove the onclick attribute
                notificationElement.removeAttribute('onclick');
                
                // Update badges
                const badgesDiv = notificationElement.querySelector('.d-flex.w-100.justify-content-between > div:last-child');
                if (badgesDiv) {
                    badgesDiv.innerHTML = '<span class="badge bg-success">Read</span>';
                }
            }
            
            updateStats();
        }
    }
    
    function markAllAsRead() {
        if (confirm('Mark all notifications as read?')) {
            notifications.forEach(n => n.read = true);
            
            // Update all notifications in UI
            const unreadNotifications = document.querySelectorAll('.list-group-item.border-warning');
            unreadNotifications.forEach(item => {
                item.classList.remove('border-warning');
                item.classList.add('border-success');
                item.removeAttribute('onclick');
                
                const badgesDiv = item.querySelector('.d-flex.w-100.justify-content-between > div:last-child');
                if (badgesDiv) {
                    badgesDiv.innerHTML = '<span class="badge bg-success">Read</span>';
                }
            });
            
            updateStats();
            alert('All notifications marked as read.');
        }
    }
    
    function clearAllNotifications() {
        if (confirm('Are you sure you want to clear all notifications? This action cannot be undone.')) {
            notifications = [];
            document.getElementById('notifications-list').innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-bell-slash mb-3" style="font-size: 3rem; color: var(--gray-400);"></i>
                    <h5 class="text-muted">No notifications</h5>
                    <p class="text-muted">All notifications have been cleared.</p>
                </div>
            `;
            updateStats();
            alert('All notifications cleared.');
        }
    }
    
    // Initialize stats on page load
    document.addEventListener('DOMContentLoaded', updateStats);
</script>

<style>
    .list-group-item {
        border-radius: 0.75rem !important;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .list-group-item:hover {
        transform: translateX(5px);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .border-start {
        border-left-width: 5px !important;
    }
</style>

<?php include 'includes/footer.php'; ?>