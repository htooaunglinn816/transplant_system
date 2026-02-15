// Hospital Notification JavaScript
// Complete file with all functionality

// ============= GLOBAL VARIABLES =============
var currentFilter = "all";
var currentMatchDetails = null;
var currentMatchId = null;

// ============= INITIALIZATION =============
document.addEventListener("DOMContentLoaded", function() {
    console.log("Hospital Notification JS initialized");
    
    // Initialize mark as read buttons
    initMarkReadButtons();
    
    // Initialize main action buttons
    initActionButtons();
    
    // Apply initial filter
    applyFilter("all");
});

// ============= FILTER FUNCTIONS =============
function applyFilter(filterType) {
    currentFilter = filterType;
    const cards = document.querySelectorAll(".notification-card");
    let visibleCount = 0;
    
    cards.forEach(card => {
        const type = card.getAttribute("data-type");
        const priority = card.getAttribute("data-priority");
        const isRead = card.getAttribute("data-read") === "true";
        
        let shouldShow = true;
        
        switch(filterType) {
            case "all":
                shouldShow = true;
                break;
            case "match":
                shouldShow = type === "match";
                break;
            case "rejection":
                shouldShow = type === "rejection";
                break;
            case "appointment":
                shouldShow = type === "appointment";
                break;
            case "application":
                shouldShow = type === "application";
                break;
            case "unread":
                shouldShow = !isRead;
                break;
            case "high":
                shouldShow = priority === "high";
                break;
        }
        
        if (shouldShow) {
            card.style.display = "block";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });
    
    // Update select box
    document.getElementById('filterSelect').value = filterType;
}

// ============= MARK AS READ FUNCTIONS =============
function initMarkReadButtons() {
    document.querySelectorAll(".mark-read-btn").forEach(btn => {
        btn.removeEventListener("click", handleMarkReadClick);
        btn.addEventListener("click", handleMarkReadClick);
    });
}

function handleMarkReadClick(e) {
    e.stopPropagation();
    const id = this.getAttribute("data-id");
    markAsRead(id);
}

function markAsRead(id) {
    const card = document.querySelector(`.notification-card[data-id="${id}"]`);
    if (card) {
        card.classList.remove("unread");
        card.setAttribute("data-read", "true");
        const btn = card.querySelector(`.mark-read-btn[data-id="${id}"]`);
        if (btn) btn.disabled = true;
        
        updateUnreadCount();
        
        // Re-apply filter if needed
        if (currentFilter === "unread") {
            card.style.display = "none";
        }
        
        showToast("Notification marked as read", "success");
    }
}

function markAllAsRead() {
    document.querySelectorAll(".notification-card.unread").forEach(card => {
        card.classList.remove("unread");
        card.setAttribute("data-read", "true");
        const btn = card.querySelector(".mark-read-btn");
        if (btn) btn.disabled = true;
    });
    
    updateUnreadCount();
    
    // Re-apply filter if needed
    if (currentFilter === "unread") {
        document.querySelectorAll(".notification-card").forEach(card => {
            card.style.display = "none";
        });
    }
    
    showToast("All notifications marked as read", "success");
}

function clearAllNotifications() {
    if (confirm("Are you sure you want to clear all notifications?")) {
        document.getElementById("notifications-list").innerHTML = "";
        updateUnreadCount();
        showToast("All notifications cleared", "info");
    }
}

function updateUnreadCount() {
    const unreadCards = document.querySelectorAll(".notification-card[data-read=\"false\"]");
    const unreadCount = unreadCards.length;
    const badge = document.querySelector(".notification-badge");
    
    if (unreadCount > 0) {
        if (badge) {
            badge.textContent = unreadCount;
        }
    } else {
        if (badge) badge.remove();
    }
}

// ============= ACTION BUTTONS =============
function initActionButtons() {
    const markAllBtn = document.getElementById("markAllReadBtn");
    if (markAllBtn) {
        markAllBtn.removeEventListener("click", handleMarkAllClick);
        markAllBtn.addEventListener("click", handleMarkAllClick);
    }
}

function handleMarkAllClick(e) {
    e.stopPropagation();
    markAllAsRead();
}

// ============= TOAST NOTIFICATION =============
function showToast(message, type = "info") {
    let toast = document.getElementById("hospitalToast");
    if (!toast) {
        toast = document.createElement("div");
        toast.id = "hospitalToast";
        toast.className = "toast align-items-center text-white border-0";
        toast.style.cssText = "position: fixed; bottom: 20px; right: 20px; z-index: 9999; min-width: 300px; background: var(--hospital-blue-600); border-radius: 0.75rem;";
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body" id="hospitalToastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        document.body.appendChild(toast);
    }
    
    const toastMessage = document.getElementById("hospitalToastMessage") || toast.querySelector(".toast-body");
    toastMessage.textContent = message;
    
    const colors = {
        success: "#10b981",
        error: "#ef4444",
        info: "#0284c7",
        warning: "#f59e0b"
    };
    
    toast.style.background = colors[type] || colors.info;
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    setTimeout(() => {
        bsToast.hide();
    }, 3000);
}

// ============= MATCH NOTIFICATION HANDLING =============
function showMatchDetails(matchDetails, notificationId) {
    // Mark as read when clicked
    markAsRead(notificationId);
    
    // Store current match details
    currentMatchDetails = matchDetails;
    currentMatchId = matchDetails.match_id;
    
    // Get current hospital
    const currentHospital = document.body.getAttribute('data-current-hospital') || "City General Hospital";
    
    // Determine if donor or recipient is from current hospital
    const isDonorFromCurrent = matchDetails.donor_hospital === currentHospital;
    const isRecipientFromCurrent = matchDetails.recipient_hospital === currentHospital;
    
    let content = '';
    
    if (isDonorFromCurrent) {
        content = generateMatchHTML(matchDetails, 'donor');
    } else if (isRecipientFromCurrent) {
        content = generateMatchHTML(matchDetails, 'recipient');
    }
    
    document.getElementById("matchDetailsContent").innerHTML = content;
    
    const modal = new bootstrap.Modal(document.getElementById("matchDetailsModal"));
    modal.show();
}

// Unified HTML generator for match details (NO EXPAND/COLLAPSE)
function generateMatchHTML(matchDetails, viewType) {
    const isDonorView = viewType === 'donor';
    const currentHospital = document.body.getAttribute('data-current-hospital') || "City General Hospital";
    
    // Set variables based on view type
    const myPerson = isDonorView ? {
        type: 'Donor',
        typeIcon: 'fas fa-hand-holding-heart',
        typeColor: '#10b981',
        name: matchDetails.donor_name,
        id: matchDetails.donor_id,
        contact: matchDetails.donor_contact,
        organ: matchDetails.organ,
        blood: matchDetails.blood_type,
        hospital: matchDetails.donor_hospital,
        medical: matchDetails.donor_medical
    } : {
        type: 'Recipient',
        typeIcon: 'fas fa-user-injured',
        typeColor: '#f59e0b',
        name: matchDetails.recipient_name,
        id: matchDetails.recipient_id,
        contact: matchDetails.recipient_contact,
        organ: matchDetails.organ,
        blood: matchDetails.blood_type,
        hospital: matchDetails.recipient_hospital,
        medical: matchDetails.recipient_medical
    };
    
    const otherPerson = isDonorView ? {
        type: 'Recipient',
        typeIcon: 'fas fa-user-injured',
        typeColor: '#f59e0b',
        hospital: matchDetails.recipient_hospital,
        medical: matchDetails.recipient_medical,
        hospitalContact: matchDetails.recipient_hospital_contact,
        hospitalEmail: matchDetails.recipient_hospital_email,
        personContact: matchDetails.recipient_contact
    } : {
        type: 'Donor',
        typeIcon: 'fas fa-hand-holding-heart',
        typeColor: '#10b981',
        hospital: matchDetails.donor_hospital,
        medical: matchDetails.donor_medical,
        hospitalContact: matchDetails.donor_hospital_contact,
        hospitalEmail: matchDetails.donor_hospital_email,
        personContact: matchDetails.donor_contact
    };
    
    // Parse medical records
    const myMedicalFields = parseMedicalText(myPerson.medical);
    const otherMedicalFields = parseMedicalText(otherPerson.medical);
    
    return `
        <div class="match-container">
            <!-- Header -->
            <div class="match-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon" style="background: rgba(16, 185, 129, 0.1);">
                        <i class="fas fa-link" style="color: #10b981;"></i>
                    </div>
                    <div>
                        <h4 class="mb-1">Cross-Hospital Match - ${myPerson.type} View</h4>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="match-badge match-score-badge">
                                <i class="fas fa-star me-1"></i> Match: ${matchDetails.match_score}
                            </span>
                            <span class="match-badge bg-info-soft">
                                <i class="fas fa-hashtag me-1"></i> ID: ${matchDetails.match_id || 'N/A'}
                            </span>
                        </div>
                    </div>
                </div>
                <span class="hospital-badge your-hospital">
                    <i class="fas fa-check-circle me-1"></i> Your Hospital
                </span>
            </div>

            <!-- My Person Full Details -->
            <div class="details-card mb-4">
                <div class="card-header-with-icon" style="border-left-color: ${myPerson.typeColor};">
                    <i class="${myPerson.typeIcon}" style="color: ${myPerson.typeColor};"></i>
                    <h6 class="mb-0 fw-bold">YOUR ${myPerson.type.toUpperCase()} - Full Details</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Full Name</span>
                                <span class="info-value">${escapeHtml(myPerson.name)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">ID</span>
                                <span class="info-value">${myPerson.id}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Blood Type</span>
                                <span class="badge bg-danger">${myPerson.blood}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Contact</span>
                                <span class="info-value"><i class="fas fa-phone me-1"></i> ${myPerson.contact || 'Not provided'}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Organ ${isDonorView ? 'Donating' : 'Required'}</span>
                                <span class="info-value">${myPerson.organ}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Medical Records - Two Column Layout (NO EXPAND/COLLAPSE) -->
            <div class="row g-4 mb-4">
                <!-- My Person Medical Records -->
                <div class="col-md-6">
                    <div class="medical-card">
                        <div class="medical-card-header">
                            <div class="d-flex align-items-center gap-2">
                                <i class="${myPerson.typeIcon}" style="color: ${myPerson.typeColor};"></i>
                                <h6 class="mb-0 fw-bold">${myPerson.type} Medical Records</h6>
                            </div>
                        </div>
                        <div class="medical-card-body">
                            ${formatMedicalFields(myMedicalFields)}
                        </div>
                    </div>
                </div>

                <!-- Other Person Medical Records -->
                <div class="col-md-6">
                    <div class="medical-card">
                        <div class="medical-card-header">
                            <div class="d-flex align-items-center gap-2">
                                <i class="${otherPerson.typeIcon}" style="color: ${otherPerson.typeColor};"></i>
                                <h6 class="mb-0 fw-bold">${otherPerson.type} Medical Records</h6>
                            </div>
                            <span class="privacy-badge-small">
                                <i class="fas fa-user-secret"></i> Private
                            </span>
                        </div>
                        <div class="medical-card-body">
                            ${formatMedicalFields(otherMedicalFields)}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Hospital Contact Card -->
            <div class="contact-card mb-4">
                <div class="contact-card-header">
                    <i class="fas fa-hospital me-2"></i>
                    <h6 class="mb-0 fw-bold">${otherPerson.type}'s Hospital: ${otherPerson.hospital}</h6>
                </div>
                <div class="contact-card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="contact-info-grid">
                                <div><i class="fas fa-phone"></i> ${otherPerson.hospitalContact || 'Contact hospital directly'}</div>
                                <div><i class="fas fa-envelope"></i> ${otherPerson.hospitalEmail || 'Not available'}</div>
                                <div><i class="fas fa-user-md"></i> ${otherPerson.type} Contact: ${otherPerson.personContact || 'Not available'}</div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <button class="btn-copy" onclick="copyHospitalContact('${otherPerson.hospital}', '${otherPerson.hospitalContact || ''}', '${otherPerson.hospitalEmail || ''}')">
                                <i class="fas fa-copy me-1"></i> Copy Contact
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            ${viewType === 'recipient' ? `
            <div class="action-bar">
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <button class="btn-action btn-accept" onclick="acceptMatch('${matchDetails.match_id}')">
                        <i class="fas fa-check-circle me-2"></i> Accept
                    </button>
                    <button class="btn-action btn-reject" onclick="rejectMatch('${matchDetails.match_id}')">
                        <i class="fas fa-times-circle me-2"></i> Reject
                    </button>
                </div>
                <p class="action-note">
                    <i class="fas fa-info-circle me-1"></i>
                    Accepting schedules an appointment. Rejecting searches for another match.
                </p>
            </div>
            ` : `
            <div class="action-bar">
                <div class="text-center text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    This donor is from your hospital. The recipient's hospital will handle acceptance/rejection.
                </div>
            </div>
            `}
        </div>
    `;
}

// Parse medical text into structured fields
function parseMedicalText(medicalText) {
    if (!medicalText) return [];
    
    const fields = [];
    
    if (typeof medicalText === 'string') {
        const parts = medicalText.split(', ');
        parts.forEach(part => {
            const colonIndex = part.indexOf(':');
            if (colonIndex > 0) {
                const label = part.substring(0, colonIndex).trim();
                const value = part.substring(colonIndex + 1).trim();
                fields.push({ label, value, isFullWidth: false });
            } else {
                fields.push({ label: '', value: part, isFullWidth: true });
            }
        });
    }
    
    return fields;
}

// Format medical fields
function formatMedicalFields(fields) {
    if (!fields || fields.length === 0) {
        return '<p class="text-muted">No medical records available</p>';
    }
    
    let html = '<div class="medical-fields">';
    fields.forEach(field => {
        if (field.isFullWidth) {
            html += `<div class="field-full">${escapeHtml(field.value)}</div>`;
        } else if (field.label) {
            html += `
                <div class="field-row">
                    <span class="field-label">${escapeHtml(field.label)}:</span>
                    <span class="field-value">${escapeHtml(field.value)}</span>
                </div>
            `;
        }
    });
    html += '</div>';
    return html;
}

// ============= REJECTION NOTIFICATION HANDLING =============
function showRejectionDetails(rejectionDetails, notificationId) {
    // Mark as read when clicked
    markAsRead(notificationId);
    
    // Get current hospital
    const currentHospital = document.body.getAttribute('data-current-hospital') || "City General Hospital";
    
    // Determine which hospital is the recipient hospital
    const recipientHospital = rejectionDetails.recipient_hospital || "Metro Medical Center";
    const recipientHospitalContact = rejectionDetails.recipient_hospital_contact || "+1 (555) 876-5432";
    const recipientHospitalEmail = rejectionDetails.recipient_hospital_email || "transplant@metromedical.org";
    
    const content = `
        <div class="match-container">
            <!-- Header -->
            <div class="match-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon" style="background: rgba(239, 68, 68, 0.1);">
                        <i class="fas fa-times-circle" style="color: #ef4444; font-size: 1.8rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-1">Match Rejection Notice</h4>
                        <span class="match-badge" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                            <i class="fas fa-hashtag me-1"></i> Match ID: ${rejectionDetails.match_id || 'N/A'}
                        </span>
                    </div>
                </div>
                <span class="hospital-badge" style="background: #fee2e2; color: #991b1b; border-color: #fecaca;">
                    <i class="fas fa-exclamation-circle me-1"></i> Rejected
                </span>
            </div>

            <!-- Rejection Details -->
            <div class="details-card mb-4">
                <div class="card-header-with-icon" style="border-left-color: #ef4444;">
                    <i class="fas fa-info-circle" style="color: #ef4444;"></i>
                    <h6 class="mb-0 fw-bold">Rejection Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Reason</span>
                                <span class="info-value"><span class="badge bg-danger">${rejectionDetails.rejection_reason}</span></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Date</span>
                                <span class="info-value">${rejectionDetails.rejection_date}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Organ</span>
                                <span class="info-value">${rejectionDetails.organ}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">${rejectionDetails.donor_name ? 'Donor' : 'Recipient'}</span>
                                <span class="info-value">${rejectionDetails.donor_name || rejectionDetails.recipient_name}</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 p-3" style="background: #fff5f5; border-radius: 0.5rem; border-left: 4px solid #ef4444;">
                        <strong>Details:</strong> ${rejectionDetails.rejection_details}
                    </div>
                </div>
            </div>

            <!-- Recipient Hospital Contact Information -->
            <div class="contact-card">
                <div class="contact-card-header">
                    <i class="fas fa-hospital me-2"></i>
                    <h6 class="mb-0 fw-bold">Recipient Hospital: ${recipientHospital}</h6>
                </div>
                <div class="contact-card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="contact-info-grid">
                                <div><i class="fas fa-phone"></i> ${recipientHospitalContact}</div>
                                <div><i class="fas fa-envelope"></i> ${recipientHospitalEmail}</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Contact the recipient hospital for more information about this rejection.
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById("rejectionDetailsContent").innerHTML = content;
    const modal = new bootstrap.Modal(document.getElementById("rejectionDetailsModal"));
    modal.show();
}

// ============= APPOINTMENT NOTIFICATION HANDLING =============
function showAppointmentDetails(appointmentDetails, notificationId) {
    // Mark as read when clicked
    markAsRead(notificationId);
    
    const statusColor = appointmentDetails.status === 'confirmed' ? '#10b981' : '#3b82f6';
    const statusBg = appointmentDetails.status === 'confirmed' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(59, 130, 246, 0.1)';
    
    // Determine if this is for a donor or recipient from our hospital
    const isDonorFromOurHospital = appointmentDetails.our_patient_type === 'donor';
    const ourPatientType = isDonorFromOurHospital ? 'Donor' : 'Recipient';
    const ourPatientId = appointmentDetails.our_patient_id;
    const ourPatientName = appointmentDetails.our_patient_name;
    const organ = appointmentDetails.organ;
    const otherHospital = appointmentDetails.other_hospital;
    const otherHospitalContact = appointmentDetails.other_hospital_contact;
    const otherHospitalEmail = appointmentDetails.other_hospital_email;
    const otherHospitalDepartment = appointmentDetails.other_hospital_department || '';
    
    const content = `
        <div class="match-container">
            <!-- Header -->
            <div class="match-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon" style="background: ${statusBg};">
                        <i class="fas fa-calendar-check" style="color: ${statusColor}; font-size: 1.8rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-1">Transplant Appointment</h4>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            ${appointmentDetails.match_id ? 
                                `<span class="match-badge bg-info-soft">
                                    <i class="fas fa-hashtag me-1"></i> Match: ${appointmentDetails.match_id}
                                </span>` : ''
                            }
                            <span class="match-badge" style="background: ${statusBg}; color: ${statusColor};">
                                <i class="fas fa-circle me-1"></i> ${appointmentDetails.status}
                            </span>
                        </div>
                    </div>
                </div>
                <span class="hospital-badge your-hospital">
                    <i class="fas fa-check-circle me-1"></i> Your Hospital
                </span>
            </div>

            <!-- Our Patient Information -->
            <div class="details-card mb-4">
                <div class="card-header-with-icon" style="border-left-color: ${statusColor};">
                    <i class="fas fa-user" style="color: ${statusColor};"></i>
                    <h6 class="mb-0 fw-bold">YOUR ${ourPatientType.toUpperCase()} - Appointment Details</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">${ourPatientType} ID</span>
                                <span class="info-value"><strong>${ourPatientId}</strong></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">${ourPatientType} Name</span>
                                <span class="info-value">${escapeHtml(ourPatientName)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Organ Type</span>
                                <span class="info-value"><span class="badge bg-info">${organ}</span></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Appointment Date</span>
                                <span class="info-value"><i class="fas fa-calendar me-2"></i>${appointmentDetails.appointment_date}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Appointment Time</span>
                                <span class="info-value"><i class="fas fa-clock me-2"></i>${appointmentDetails.appointment_time}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Location</span>
                                <span class="info-value"><i class="fas fa-map-marker-alt me-2"></i>${appointmentDetails.appointment_location}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Hospital Contact Information -->
            <div class="contact-card mb-4">
                <div class="contact-card-header">
                    <i class="fas fa-hospital me-2"></i>
                    <h6 class="mb-0 fw-bold">${isDonorFromOurHospital ? 'Recipient' : 'Donor'} Hospital: ${otherHospital}</h6>
                </div>
                <div class="contact-card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Contact Phone</span>
                                <span class="info-value"><i class="fas fa-phone me-2"></i>${otherHospitalContact}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Contact Email</span>
                                <span class="info-value"><i class="fas fa-envelope me-2"></i>${otherHospitalEmail}</span>
                            </div>
                        </div>
                        ${otherHospitalDepartment ? `
                        <div class="col-md-12 mt-2">
                            <div class="info-item">
                                <span class="info-label">Department</span>
                                <span class="info-value">${otherHospitalDepartment}</span>
                            </div>
                        </div>
                        ` : ''}
                    </div>
                    <div class="mt-3">
                        <button class="btn-copy" onclick="copyHospitalContact('${otherHospital}', '${otherHospitalContact}', '${otherHospitalEmail}')">
                            <i class="fas fa-copy me-1"></i> Copy Hospital Contact
                        </button>
                    </div>
                </div>
            </div>

            <!-- Appointment Team -->
            <div class="medical-card mb-4">
                <div class="medical-card-header">
                    <i class="fas fa-user-md" style="color: ${statusColor};"></i>
                    <h6 class="mb-0 fw-bold">Medical Team</h6>
                </div>
                <div class="medical-card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Surgeon</span>
                                <span class="info-value">${appointmentDetails.surgeon}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Coordinator</span>
                                <span class="info-value">${appointmentDetails.coordinator}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preparation Instructions -->
            <div class="medical-card mb-4">
                <div class="medical-card-header">
                    <i class="fas fa-clipboard-list" style="color: ${statusColor};"></i>
                    <h6 class="mb-0 fw-bold">Preparation Instructions</h6>
                </div>
                <div class="medical-card-body">
                    <p class="mb-0">${appointmentDetails.preparation_notes}</p>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="contact-card">
                <div class="contact-card-header">
                    <i class="fas fa-phone-alt me-2"></i>
                    <h6 class="mb-0 fw-bold">If you need assistance</h6>
                </div>
                <div class="contact-card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Contact Phone</span>
                                <span class="info-value"><i class="fas fa-phone me-2"></i>${appointmentDetails.contact_phone}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Contact Email</span>
                                <span class="info-value"><i class="fas fa-envelope me-2"></i>${appointmentDetails.contact_email}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById("appointmentDetailsContent").innerHTML = content;
    const modal = new bootstrap.Modal(document.getElementById("appointmentDetailsModal"));
    modal.show();
}

// ============= APPLICANT FUNCTIONS =============
function goToApplicant(applicantData, notificationId) {
    markAsRead(notificationId);
    showToast(`Opening applicant: ${applicantData.name}...`, "info");
    
    setTimeout(function() {
        window.location.href = `manage_applicants.php?highlight=${encodeURIComponent(applicantData.id)}&type=${applicantData.type}&name=${encodeURIComponent(applicantData.name)}&email=${encodeURIComponent(applicantData.email)}&phone=${encodeURIComponent(applicantData.phone)}&organs=${encodeURIComponent(applicantData.organs)}&blood=${encodeURIComponent(applicantData.blood)}`;
    }, 500);
}

// ============= ACCEPT/REJECT FUNCTIONS =============
function acceptMatch(matchId) {
    if (!matchId && currentMatchDetails) {
        matchId = currentMatchDetails.match_id;
    }
    
    const matchModal = bootstrap.Modal.getInstance(document.getElementById('matchDetailsModal'));
    if (matchModal) matchModal.hide();
    
    showAppointmentModal(matchId);
}

function showAppointmentModal(matchId) {
    let appointmentModal = document.getElementById('appointmentModal');
    
    if (!appointmentModal) {
        appointmentModal = document.createElement('div');
        appointmentModal.id = 'appointmentModal';
        appointmentModal.className = 'modal fade appointment-modal';
        appointmentModal.setAttribute('tabindex', '-1');
        document.body.appendChild(appointmentModal);
    }
    
    const donorHospital = currentMatchDetails ? currentMatchDetails.donor_hospital : '';
    const recipientHospital = currentMatchDetails ? currentMatchDetails.recipient_hospital : '';
    const donorName = currentMatchDetails ? currentMatchDetails.donor_name : '';
    const recipientName = currentMatchDetails ? currentMatchDetails.recipient_name : '';
    const organ = currentMatchDetails ? currentMatchDetails.organ : '';
    
    appointmentModal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--hospital-blue-500) 0%, var(--hospital-blue-700) 100%); color: white;">
                    <h5 class="modal-title">
                        <i class="fas fa-calendar-check me-2"></i> Schedule Transplant Appointment
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="appointment-form-card">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Match ID</label>
                            <input type="text" class="form-control" value="${matchId || 'N/A'}" readonly>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Donor Hospital</label>
                                <input type="text" class="form-control" value="${donorHospital}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Recipient Hospital</label>
                                <input type="text" class="form-control" value="${recipientHospital}" readonly>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Donor Name</label>
                                <input type="text" class="form-control" value="${escapeHtml(donorName)}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Recipient Name</label>
                                <input type="text" class="form-control" value="${escapeHtml(recipientName)}" readonly>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Organ</label>
                            <input type="text" class="form-control" value="${organ}" readonly>
                        </div>
                        
                        <hr>
                        
                        <h6 class="fw-bold mb-3" style="color: var(--hospital-blue-600);">
                            <i class="fas fa-clock me-2"></i> Appointment Details
                        </h6>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Date *</label>
                                <input type="date" class="form-control" id="appointmentDate" min="${new Date().toISOString().split('T')[0]}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Time *</label>
                                <input type="time" class="form-control" id="appointmentTime" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Location *</label>
                            <input type="text" class="form-control" id="appointmentLocation" placeholder="e.g., Transplant Center, 3rd Floor" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Surgeon/Coordinator</label>
                            <input type="text" class="form-control" id="appointmentSurgeon" placeholder="e.g., Dr. Sarah Johnson">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Additional Notes</label>
                            <textarea class="form-control" id="appointmentNotes" rows="3" placeholder="Any special instructions..."></textarea>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            An appointment notification will be sent to both hospitals and the patient.
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="scheduleAppointment('${matchId}')">Schedule Appointment</button>
                </div>
            </div>
        </div>
    `;
    
    const modal = new bootstrap.Modal(appointmentModal);
    modal.show();
}

function scheduleAppointment(matchId) {
    const date = document.getElementById('appointmentDate')?.value;
    const time = document.getElementById('appointmentTime')?.value;
    const location = document.getElementById('appointmentLocation')?.value;
    
    if (!date || !time || !location) {
        showToast('Please fill in all required fields', 'error');
        return;
    }
    
    const appointmentModal = bootstrap.Modal.getInstance(document.getElementById('appointmentModal'));
    if (appointmentModal) appointmentModal.hide();
    
    showToast('Appointment scheduled successfully! Notifications sent.', 'success');
}

function rejectMatch(matchId) {
    if (!matchId && currentMatchDetails) {
        matchId = currentMatchDetails.match_id;
    }
    
    if (confirm('Reject this match? The system will search for another match.')) {
        const matchModal = bootstrap.Modal.getInstance(document.getElementById('matchDetailsModal'));
        if (matchModal) matchModal.hide();
        showRejectionReasonModal(matchId);
    }
}

function showRejectionReasonModal(matchId) {
    let rejectionModal = document.getElementById('rejectionReasonModal');
    
    if (!rejectionModal) {
        rejectionModal = document.createElement('div');
        rejectionModal.id = 'rejectionReasonModal';
        rejectionModal.className = 'modal fade';
        document.body.appendChild(rejectionModal);
    }
    
    rejectionModal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
                    <h5 class="modal-title">
                        <i class="fas fa-times-circle me-2"></i> Reject Match
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-3">Reason for rejection:</p>
                    <select class="form-select mb-3" id="rejectionReason">
                        <option value="medical_incompatibility">Medical Incompatibility</option>
                        <option value="logistical_issues">Logistical Issues</option>
                        <option value="recipient_unavailable">Recipient Unavailable</option>
                        <option value="donor_unavailable">Donor Unavailable</option>
                        <option value="other">Other</option>
                    </select>
                    <div id="otherReasonContainer" style="display: none;">
                        <textarea class="form-control" id="otherReasonText" placeholder="Please specify..." rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="confirmRejection('${matchId}')">Confirm Reject</button>
                </div>
            </div>
        </div>
    `;
    
    const reasonSelect = rejectionModal.querySelector('#rejectionReason');
    const otherContainer = rejectionModal.querySelector('#otherReasonContainer');
    
    reasonSelect.addEventListener('change', function() {
        otherContainer.style.display = this.value === 'other' ? 'block' : 'none';
    });
    
    const modal = new bootstrap.Modal(rejectionModal);
    modal.show();
}

function confirmRejection(matchId) {
    const reason = document.getElementById('rejectionReason')?.value;
    let otherReason = '';
    
    if (reason === 'other') {
        otherReason = document.getElementById('otherReasonText')?.value;
        if (!otherReason) {
            showToast('Please specify the reason', 'error');
            return;
        }
    }
    
    const rejectionModal = bootstrap.Modal.getInstance(document.getElementById('rejectionReasonModal'));
    if (rejectionModal) rejectionModal.hide();
    
    showToast('Match rejected. Searching for new match...', 'info');
}

// ============= HELPER FUNCTIONS =============
function copyHospitalContact(hospitalName, phone, email) {
    const text = `Hospital: ${hospitalName}\nContact: ${phone}\nEmail: ${email}`;
    navigator.clipboard.writeText(text).then(() => {
        showToast("Hospital contact copied to clipboard", "success");
    });
}

function escapeHtml(text) {
    if (!text) return "";
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

// ============= MODAL CLEANUP =============
document.addEventListener('hidden.bs.modal', function(event) {
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
    
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
        backdrop.remove();
    });
});