// Hospital Dashboard JavaScript

// Global variables for filtering
var currentDonorFilter = {
    search: "",
    status: "all",
    organ: "all"
};

var currentRecipientFilter = {
    search: "",
    status: "all",
    organ: "all"
};

// Track expanded/collapsed state for organ records
var expandedRecords = {};

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    console.log('Hospital Dashboard initialized');
    console.log('Donors:', typeof donorsData !== 'undefined' ? donorsData.length : 0);
    console.log('Recipients:', typeof recipientsData !== 'undefined' ? recipientsData.length : 0);
    
    // Small delay to ensure DOM is ready
    setTimeout(function() {
        initClickableCards();
    }, 100);
});

// Initialize click handlers for all clickable cards
function initClickableCards() {
    var cards = document.querySelectorAll('.clickable-card');
    
    cards.forEach(function(card) {
        // Remove existing listeners by cloning
        var newCard = card.cloneNode(true);
        card.parentNode.replaceChild(newCard, card);
    });
    
    document.querySelectorAll('.clickable-card').forEach(function(card) {
        card.addEventListener('click', function(e) {
            // Check if the click target is a button or inside a button
            var isButton = e.target.tagName === 'BUTTON' || 
                          e.target.closest('button') !== null ||
                          e.target.classList.contains('view-btn') ||
                          e.target.classList.contains('expand-collapse-btn') ||
                          e.target.closest('.view-btn') ||
                          e.target.closest('.expand-collapse-btn');
            
            // Don't trigger if clicking on any button
            if (isButton) {
                e.stopPropagation();
                return;
            }
            
            var id = this.dataset.id;
            var type = this.dataset.type;
            console.log('Card clicked:', type, id);
            showMedicalRecords(id, type);
        });
    });
    
    // Re-attach view button listeners
    document.querySelectorAll('.view-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var card = this.closest('.clickable-card');
            if (card) {
                var id = card.dataset.id;
                var type = card.dataset.type;
                showMedicalRecords(id, type);
            }
        });
    });
}

// Show medical records modal
function showMedicalRecords(id, type) {
    var person;
    if (type === 'donor') {
        person = donorsData.find(function(d) { return d.id == id; });
    } else {
        person = recipientsData.find(function(r) { return r.id == id; });
    }
    
    if (!person) {
        console.error('Person not found:', type, id);
        showToast('Person not found', 'error');
        return;
    }
    
    console.log('Showing medical records for:', person.name, 'Type:', type);
    
    document.getElementById('modalPersonName').textContent = person.name;
    document.getElementById('modalPersonType').textContent = type === 'donor' ? 'Donor' : 'Recipient';
    
    var container = document.getElementById('medicalRecordsContainer');
    container.innerHTML = generateMedicalRecordsHTML(person, type);
    
    var modalElement = document.getElementById('medicalRecordsModal');
    
    // Clean up any existing modals
    document.querySelectorAll('.modal-backdrop').forEach(function(backdrop) {
        backdrop.remove();
    });
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
    
    var modal = new bootstrap.Modal(modalElement, {
        backdrop: 'static',
        keyboard: true
    });
    
    modal.show();
    
    modalElement._modal = modal;
}

// Generate HTML for medical records
// Generate HTML for medical records
function generateMedicalRecordsHTML(person, type) {
    var html = '';
    
    // Person info summary
    html += generatePersonInfoHTML(person, type);
    
    // Available organs for adding
    var availableOrgans = getAvailableOrgans(person);
    
    // Medical records per organ section
    html += '<div class="d-flex justify-content-between align-items-center mb-3">' +
                '<h5 style="color: var(--hospital-blue-600);">' +
                    '<i class="fas fa-file-medical me-2"></i>Organ-Specific Medical Records' +
                '</h5>';
    
    // Only show add button if there are available organs
    if (availableOrgans.length > 0) {
        html += '<button class="btn btn-sm btn-hospital btn-fixed-width" onclick="showAddOrganPanel(\'' + type + '\', ' + person.id + ')">' +
                    '<i class="fas fa-plus-circle me-1"></i> Add' +
                '</button>';
    }
    
    html += '</div>';
    
    // Add Organ Panel (hidden by default)
    html += '<div id="addOrganPanel" class="add-organ-panel" style="display: none;">' +
                '<div class="add-organ-panel-header">' +
                    '<h6><i class="fas fa-plus-circle me-2"></i>Add New Organ Medical Record</h6>' +
                    '<button type="button" class="btn-close" onclick="hideAddOrganPanel()"></button>' +
                '</div>' +
                '<div class="add-organ-panel-body">' +
                    '<div class="row">' +
                        '<div class="col-md-6">' +
                            '<label class="form-label fw-bold">Select Organ</label>' +
                            '<select class="form-select" id="newOrganSelect" onchange="onOrganSelectChange(\'' + type + '\', ' + person.id + ')">' +
                                '<option value="">-- Choose an organ --</option>';
    
    availableOrgans.forEach(function(organ) {
        html += '<option value="' + organ + '">' + organ + '</option>';
    });
    
    html +=                     '</select>' +
                        '</div>' +
                    '</div>' +
                    '<div id="newOrganFormContainer" class="mt-3">' +
                        '<div class="alert alert-info mb-0">' +
                            '<i class="fas fa-info-circle me-2"></i> Please select an organ to add medical records.' +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="add-organ-panel-footer">' +
                    '<button type="button" class="btn btn-outline-secondary btn-fixed-width" onclick="hideAddOrganPanel()">' +
                        '<i class="fas fa-times me-1"></i> Cancel' +
                    '</button>' +
                    '<button type="button" class="btn btn-hospital btn-fixed-width" onclick="saveNewOrganRecord(\'' + type + '\', ' + person.id + ')" id="saveNewOrganBtn" disabled>' +
                        '<i class="fas fa-save me-1"></i> Save' +
                    '</button>' +
                '</div>' +
            '</div>';
    
    if (!person.organs || person.organs.length === 0) {
        html += '<div class="alert alert-info">' +
                    '<i class="fas fa-info-circle me-2"></i>' +
                    'No medical records available for this ' + type + '.' +
                '</div>';
    } else {
        person.organs.forEach(function(organData) {
            var organ = organData.organ;
            var medicalRecord = organData.medicalRecord || {};
            var organStatus = organData.status || (type === 'donor' ? 'available' : 'waiting');
            var urgency = organData.urgency || 'low';
            var recordId = type + '_' + person.id + '_' + organ.replace(/\s+/g, '');
            var organClass = 'organ-' + organ.toLowerCase().replace(/\s+/g, '-');
            
            // Initialize expanded state if not set
            if (expandedRecords[recordId] === undefined) {
                expandedRecords[recordId] = true; // Default expanded
            }
            
            var isExpanded = expandedRecords[recordId];
            var expandIcon = isExpanded ? 'fa-chevron-circle-down' : 'fa-chevron-circle-right';
            var bodyDisplay = isExpanded ? 'block' : 'none';
            
            html += '<div class="medical-record-card ' + organClass + '" id="record_' + recordId + '">' +
                        '<div class="medical-record-header">' +
                            '<div class="d-flex align-items-center">' +
                                '<button class="btn btn-sm btn-link p-0 me-2 expand-collapse-btn" onclick="event.stopPropagation(); toggleExpandCollapse(\'' + recordId + '\')" title="' + (isExpanded ? 'Collapse' : 'Expand') + '">' +
                                    '<i class="fas ' + expandIcon + '" style="font-size: 1.1rem; color: var(--hospital-blue-600);"></i>' +
                                '</button>' +
                                '<div>' +
                                    '<h6 class="fw-bold mb-1" style="color: var(--hospital-blue-600);">' +
                                        '<i class="fas fa-' + getOrganIcon(organ) + ' me-2"></i> ' + organ +
                                    '</h6>' +
                                    '<div class="d-flex align-items-center flex-wrap">' +
                                        '<span class="status-badge status-' + organStatus + ' me-2">' + organStatus + '</span>' +
                                        '<span class="urgency-badge urgency-' + urgency + '">' + 
                                            urgency + 
                                        '</span>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                            '<div class="action-buttons" id="actions_' + recordId + '">' +
                                '<button class="btn btn-sm btn-outline-primary edit-btn btn-fixed-width" onclick="event.stopPropagation(); editMedicalRecord(\'' + type + '\', ' + person.id + ', \'' + organ + '\', \'' + recordId + '\')">' +
                                    '<i class="fas fa-edit me-1"></i> Edit' +
                                '</button>' +
                            '</div>' +
                        '</div>' +
                        '<div id="body_' + recordId + '" style="display: ' + bodyDisplay + ';">' +
                            '<div class="view-mode" id="view_' + recordId + '">';
            
            if (Object.keys(medicalRecord).length > 0) {
                html += generateMedicalRecordFields(organ, medicalRecord);
            } else {
                html += '<div class="alert alert-warning mb-0">' +
                            '<i class="fas fa-exclamation-triangle me-2"></i>' +
                            'No medical records have been added for this organ yet.' +
                        '</div>';
            }
            
            html +=         '</div>' + // Close view-mode
                        '<div class="edit-mode" id="form_' + recordId + '" style="display: none;">' +
                            getOrganSpecificForm(organ, recordId, medicalRecord, organData, type) +
                        '</div>' +
                    '</div>' + // Close body
                    '<div class="medical-record-footer">' +
                        '<div class="footer-left">' +
                            '<i class="fas fa-clock me-1"></i> Last updated: ' + (organData.lastUpdated || 'Not specified') +
                        '</div>' +
                        '<div class="footer-right">' +
                            'Verified by: <strong>' + (organData.verifiedBy || 'Not verified') + '</strong>' +
                        '</div>' +
                    '</div>' +
                '</div>';
        });
    }
    
    return html;
}

// Toggle expand/collapse for organ record
function toggleExpandCollapse(recordId) {
    event.stopPropagation();
    event.preventDefault();
    
    var body = document.getElementById('body_' + recordId);
    var record = document.getElementById('record_' + recordId);
    var expandBtn = record.querySelector('.expand-collapse-btn i');
    
    if (body) {
        if (body.style.display === 'none') {
            body.style.display = 'block';
            expandBtn.className = 'fas fa-chevron-circle-down';
            expandBtn.style.color = 'var(--hospital-blue-600)';
            record.querySelector('.expand-collapse-btn').title = 'Collapse';
            expandedRecords[recordId] = true;
        } else {
            body.style.display = 'none';
            expandBtn.className = 'fas fa-chevron-circle-right';
            expandBtn.style.color = 'var(--hospital-blue-600)';
            record.querySelector('.expand-collapse-btn').title = 'Expand';
            expandedRecords[recordId] = false;
        }
    }
}

// Edit medical record - shows form with existing data for editing
function editMedicalRecord(type, personId, organ, recordId) {
    event.stopPropagation();
    event.preventDefault();
    
    console.log('Editing medical record for:', recordId);
    
    // Get the person (donor or recipient)
    var person;
    if (type === 'donor') {
        person = donorsData.find(function(d) { return d.id == personId; });
    } else {
        person = recipientsData.find(function(r) { return r.id == personId; });
    }
    
    if (!person) {
        showToast('Person not found', 'error');
        return;
    }
    
    // Find the specific organ record
    var organData = person.organs.find(function(o) { return o.organ === organ; });
    if (!organData) {
        showToast('Organ record not found', 'error');
        return;
    }
    
    // Hide view mode and show edit mode
    var viewMode = document.getElementById('view_' + recordId);
    var editMode = document.getElementById('form_' + recordId);
    var actionButtons = document.getElementById('actions_' + recordId);
    
    if (viewMode) viewMode.style.display = 'none';
    if (editMode) {
        editMode.style.display = 'block';
        
        // Add Save and Cancel buttons to action buttons
        if (actionButtons) {
            actionButtons.innerHTML = 
                '<button class="btn btn-sm btn-success btn-fixed-width me-2" onclick="saveMedicalRecord(\'' + type + '\', ' + personId + ', \'' + organ + '\', \'' + recordId + '\')">' +
                    '<i class="fas fa-save me-1"></i> Save' +
                '</button>' +
                '<button class="btn btn-sm btn-outline-secondary btn-fixed-width" onclick="cancelEditMedicalRecord(\'' + recordId + '\', \'' + type + '\', ' + personId + ', \'' + organ + '\')">' +
                    '<i class="fas fa-times me-1"></i> Cancel' +
                '</button>';
        }
    }
}

// Save medical record after editing
// Save medical record after editing
function saveMedicalRecord(type, personId, organ, recordId) {
    event.stopPropagation();
    event.preventDefault();
    
    console.log('Saving medical record for:', recordId);
    
    // Get the person
    var person;
    if (type === 'donor') {
        person = donorsData.find(function(d) { return d.id == personId; });
    } else {
        person = recipientsData.find(function(r) { return r.id == personId; });
    }
    
    if (!person) {
        showToast('Person not found', 'error');
        return;
    }
    
    // Find the organ record to update
    var organData = person.organs.find(function(o) { return o.organ === organ; });
    if (!organData) {
        showToast('Organ record not found', 'error');
        return;
    }
    
    // Get all form inputs
    var form = document.getElementById('form_' + recordId);
    if (!form) {
        showToast('Form not found', 'error');
        return;
    }
    
    // Update medical record fields
    var inputs = form.querySelectorAll('[id^="input_' + recordId + '_"]');
    inputs.forEach(function(input) {
        var inputId = input.id;
        var fieldName = inputId.replace('input_' + recordId + '_', '');
        
        if (input.tagName === 'SELECT' || input.tagName === 'INPUT' || input.tagName === 'TEXTAREA') {
            if (fieldName === 'verifiedBy') {
                organData.verifiedBy = input.value || '';
            } else if (fieldName === 'lastUpdated') {
                organData.lastUpdated = input.value || new Date().toISOString().split('T')[0];
            } else if (fieldName === 'status') {
                organData.status = input.value || (type === 'donor' ? 'available' : 'waiting');
            } else if (fieldName === 'urgency') {
                organData.urgency = input.value || 'low';
            } else {
                if (!organData.medicalRecord) {
                    organData.medicalRecord = {};
                }
                organData.medicalRecord[fieldName] = input.value;
            }
        }
    });
    
    // Update the last updated date
    organData.lastUpdated = new Date().toISOString().split('T')[0];
    
    // Update overall person urgency based on highest organ urgency
    updatePersonUrgency(person);
    
    // Show success message
    showToast(organ + ' medical record updated successfully!', 'success');
    
    // Refresh the modal with updated data
    setTimeout(function() {
        showMedicalRecords(personId, type);
    }, 500);
}
// Cancel editing and revert to view mode
function cancelEditMedicalRecord(recordId, type, personId, organ) {
    event.stopPropagation();
    event.preventDefault();
    
    console.log('Canceling edit for:', recordId);
    
    // Hide edit mode and show view mode
    var viewMode = document.getElementById('view_' + recordId);
    var editMode = document.getElementById('form_' + recordId);
    var actionButtons = document.getElementById('actions_' + recordId);
    
    if (viewMode) viewMode.style.display = 'block';
    if (editMode) editMode.style.display = 'none';
    
    // Restore original Edit button
    if (actionButtons) {
        actionButtons.innerHTML = 
            '<button class="btn btn-sm btn-outline-primary edit-btn btn-fixed-width" onclick="event.stopPropagation(); editMedicalRecord(\'' + type + '\', ' + personId + ', \'' + organ + '\', \'' + recordId + '\')">' +
                '<i class="fas fa-edit me-1"></i> Edit' +
            '</button>';
    }
}

// Get available organs that haven't been added yet
function getAvailableOrgans(person) {
    var allOrgans = ['Kidney', 'Liver', 'Heart', 'Lungs', 'Pancreas', 'Cornea'];
    var existingOrgans = person.organs.map(function(o) { return o.organ; });
    return allOrgans.filter(function(organ) {
        return !existingOrgans.includes(organ);
    });
}

// Show add organ panel
function showAddOrganPanel(type, personId) {
    var panel = document.getElementById('addOrganPanel');
    if (panel) {
        panel.style.display = 'block';
        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

// Hide add organ panel
function hideAddOrganPanel() {
    var panel = document.getElementById('addOrganPanel');
    if (panel) {
        panel.style.display = 'none';
        // Reset form
        var organSelect = document.getElementById('newOrganSelect');
        if (organSelect) organSelect.value = '';
        var container = document.getElementById('newOrganFormContainer');
        if (container) {
            container.innerHTML = '<div class="alert alert-info mb-0">' +
                                    '<i class="fas fa-info-circle me-2"></i> Please select an organ to add medical records.' +
                                  '</div>';
        }
        var saveBtn = document.getElementById('saveNewOrganBtn');
        if (saveBtn) saveBtn.disabled = true;
    }
}

// Handle organ select change
function onOrganSelectChange(type, personId) {
    var organSelect = document.getElementById('newOrganSelect');
    var organ = organSelect.value;
    var container = document.getElementById('newOrganFormContainer');
    var saveBtn = document.getElementById('saveNewOrganBtn');
    
    if (organ) {
        var recordId = 'new_' + Date.now();
        container.innerHTML = getOrganSpecificForm(organ, recordId, {}, type);
        saveBtn.disabled = false;
    } else {
        container.innerHTML = '<div class="alert alert-info mb-0">' +
                                '<i class="fas fa-info-circle me-2"></i> Please select an organ to add medical records.' +
                              '</div>';
        saveBtn.disabled = true;
    }
}

// Save new organ record
// Save new organ record
function saveNewOrganRecord(type, personId) {
    var organSelect = document.getElementById('newOrganSelect');
    var organ = organSelect.value;
    
    if (!organ) {
        showToast('Please select an organ', 'error');
        return;
    }
    
    var person;
    if (type === 'donor') {
        person = donorsData.find(function(d) { return d.id == personId; });
    } else {
        person = recipientsData.find(function(r) { return r.id == personId; });
    }
    
    if (!person) {
        showToast('Person not found', 'error');
        return;
    }
    
    // Double-check if organ already exists
    if (person.organs.some(function(o) { return o.organ === organ; })) {
        showToast('Medical record for ' + organ + ' already exists', 'warning');
        hideAddOrganPanel();
        return;
    }
    
    var recordId = 'new_' + Date.now();
    var form = document.getElementById('form_' + recordId);
    
    var newOrganData = {
        organ: organ,
        status: type === 'donor' ? 'available' : 'waiting',
        urgency: 'low', // Default urgency
        lastUpdated: new Date().toISOString().split('T')[0],
        verifiedBy: '',
        medicalRecord: {}
    };
    
    if (form) {
        var inputs = form.querySelectorAll('[id^="input_' + recordId + '_"]');
        inputs.forEach(function(input) {
            var inputId = input.id;
            var fieldName = inputId.replace('input_' + recordId + '_', '');
            
            if (input.tagName === 'SELECT' || input.tagName === 'INPUT' || input.tagName === 'TEXTAREA') {
                if (fieldName === 'verifiedBy') {
                    newOrganData.verifiedBy = input.value || '';
                } else if (fieldName === 'lastUpdated') {
                    newOrganData.lastUpdated = input.value || new Date().toISOString().split('T')[0];
                } else if (fieldName === 'status') {
                    newOrganData.status = input.value || (type === 'donor' ? 'available' : 'waiting');
                } else if (fieldName === 'urgency') {
                    newOrganData.urgency = input.value || 'low';
                } else {
                    if (!newOrganData.medicalRecord) {
                        newOrganData.medicalRecord = {};
                    }
                    newOrganData.medicalRecord[fieldName] = input.value;
                }
            }
        });
    }
    
    person.organs.push(newOrganData);
    
    // Update overall person urgency based on highest organ urgency
    updatePersonUrgency(person);
    
    hideAddOrganPanel();
    showToast('New ' + organ + ' medical record added successfully!', 'success');
    
    setTimeout(function() {
        showMedicalRecords(personId, type);
    }, 500);
}

// Helper function to update person's overall urgency based on organ urgencies
function updatePersonUrgency(person) {
    var urgencyLevels = {
        'high': 3,
        'medium': 2,
        'low': 1
    };
    
    var highestUrgency = 'low';
    var highestScore = 1;
    
    person.organs.forEach(function(organ) {
        var urgency = organ.urgency || 'low';
        var score = urgencyLevels[urgency] || 1;
        
        if (score > highestScore) {
            highestScore = score;
            highestUrgency = urgency;
        }
    });
    
    person.urgency = highestUrgency;
}

// Generate person information HTML
// Generate person information HTML
function generatePersonInfoHTML(person, type) {
    var contact = person.contact || 'Not provided';
    var status = person.status || (type === 'donor' ? 'active' : 'active');
    var statusClass = 'person-status-badge status-' + status;
    var urgency = person.urgency || 'low';
    var urgencyClass = 'urgency-badge urgency-' + urgency;
    
    var html = '<div class="row mb-4">' +
            '<div class="col-md-12">' +
                '<div class="card" style="border: 2px solid var(--hospital-blue-200); border-radius: 0.75rem;">' +
                    '<div class="card-body">' +
                        '<div class="d-flex justify-content-between align-items-start mb-3">' +
                            '<h6 class="fw-bold" style="color: var(--hospital-blue-600);">' +
                                '<i class="fas fa-user-circle me-2"></i> Personal Information' +
                            '</h6>' +
                            '<span class="' + urgencyClass + '">Overall Urgency: ' + urgency + '</span>' +
                        '</div>' +
                        '<div class="row">' +
                            '<div class="col-md-6">' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Full Name</small>' +
                                    '<strong>' + person.name + '</strong>' +
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Age</small>' +
                                    '<strong>' + person.age + ' years</strong>' +
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Blood Type</small>' +
                                    '<strong><span class="badge bg-danger">' + person.blood + '</span></strong>' +
                                '</div>' +
                            '</div>' +
                            '<div class="col-md-6">' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Contact Information</small>' +
                                    '<strong><i class="fas fa-phone me-1"></i> ' + contact + '</strong>' +
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Person Type</small>' +
                                    '<strong>' + (type === 'donor' ? 'Organ Donor' : 'Transplant Recipient') + '</strong>' +
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Current Status</small>' +
                                    '<span class="' + statusClass + '">' + status + '</span>' +
                                '</div>' +
                            '</div>' +
                            '<div class="col-12 mt-2">' +
                                '<div class="row">' +
                                    '<div class="col-md-6">' +
                                        '<small class="text-muted d-block">' + (type === 'donor' ? 'Organs Donating' : 'Organs Required') + '</small>' +
                                        '<div class="mt-1">';
    
    person.organs.forEach(function(o) {
        html += '<span class="badge bg-primary me-1">' + o.organ + '</span>';
    });
    
    html +=                         '</div>' +
                                    '</div>' +
                                    '<div class="col-md-6">' +
                                        '<small class="text-muted d-block">Total Organs</small>' +
                                        '<strong><span class="badge bg-secondary">' + person.organs.length + ' organ(s)</span></strong>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</div>';
    
    return html;
}

// Generate medical record fields based on organ type (VIEW MODE ONLY)
function generateMedicalRecordFields(organ, record) {
    var html = '';
    
    switch(organ) {
        case 'Kidney':
            html += '<div class="record-field">' +
                        '<span class="record-label">eGFR (mL/min):</span>' +
                        '<span class="record-value">' + (record.eGFR || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Creatinine (mg/dL):</span>' +
                        '<span class="record-value">' + (record.creatinine || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Proteinuria (g/24h):</span>' +
                        '<span class="record-value">' + (record.proteinuria || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Blood Pressure:</span>' +
                        '<span class="record-value">' + (record.bp || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Diabetes:</span>' +
                        '<span class="record-value">' + formatDiabetes(record.diabetes) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Kidney Issues:</span>' +
                        '<span class="record-value">' + formatKidneyIssues(record.issues) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Notes:</span>' +
                        '<span class="record-value">' + (record.notes || 'N/A') + '</span>' +
                    '</div>';
            break;
            
        case 'Liver':
            html += '<div class="record-field">' +
                        '<span class="record-label">ALT (U/L):</span>' +
                        '<span class="record-value">' + (record.alt || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">AST (U/L):</span>' +
                        '<span class="record-value">' + (record.ast || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Bilirubin (mg/dL):</span>' +
                        '<span class="record-value">' + (record.bilirubin || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Albumin (g/dL):</span>' +
                        '<span class="record-value">' + (record.albumin || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Alcohol:</span>' +
                        '<span class="record-value">' + formatAlcohol(record.alcohol) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Hepatitis:</span>' +
                        '<span class="record-value">' + formatHepatitis(record.hepatitis) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Notes:</span>' +
                        '<span class="record-value">' + (record.notes || 'N/A') + '</span>' +
                    '</div>';
            break;
            
        case 'Heart':
            html += '<div class="record-field">' +
                        '<span class="record-label">Ejection Fraction (%):</span>' +
                        '<span class="record-value">' + (record.ef || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Blood Pressure:</span>' +
                        '<span class="record-value">' + (record.bp || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Heart Rate (bpm):</span>' +
                        '<span class="record-value">' + (record.heart_rate || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Cholesterol (mg/dL):</span>' +
                        '<span class="record-value">' + (record.cholesterol || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Previous Surgery:</span>' +
                        '<span class="record-value">' + formatSurgery(record.surgery) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Family History:</span>' +
                        '<span class="record-value">' + formatFamilyHistory(record.family) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">ECG Results:</span>' +
                        '<span class="record-value">' + (record.ecg || 'N/A') + '</span>' +
                    '</div>';
            break;
            
        case 'Lungs':
            html += '<div class="record-field">' +
                        '<span class="record-label">FEV1 (L):</span>' +
                        '<span class="record-value">' + (record.fev1 || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">FVC (L):</span>' +
                        '<span class="record-value">' + (record.fvc || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">FEV1/FVC Ratio:</span>' +
                        '<span class="record-value">' + (record.ratio || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Oxygen Saturation (%):</span>' +
                        '<span class="record-value">' + (record.oxygen || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Smoking History:</span>' +
                        '<span class="record-value">' + formatSmoking(record.smoking) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Pack Years:</span>' +
                        '<span class="record-value">' + (record.packyears || '0') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Respiratory History:</span>' +
                        '<span class="record-value">' + (record.history || 'N/A') + '</span>' +
                    '</div>';
            break;
            
        case 'Pancreas':
            html += '<div class="record-field">' +
                        '<span class="record-label">Fasting Blood Glucose (mg/dL):</span>' +
                        '<span class="record-value">' + (record.glucose || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">HbA1c (%):</span>' +
                        '<span class="record-value">' + (record.hba1c || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Insulin Usage:</span>' +
                        '<span class="record-value">' + formatInsulin(record.insulin) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Diabetes Duration (years):</span>' +
                        '<span class="record-value">' + (record.duration || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Pancreatitis History:</span>' +
                        '<span class="record-value">' + formatPancreatitis(record.pancreatitis) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">C-Peptide (ng/mL):</span>' +
                        '<span class="record-value">' + (record.cpeptide || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Diabetes Complications:</span>' +
                        '<span class="record-value">' + (record.complications || 'N/A') + '</span>' +
                    '</div>';
            break;
            
        case 'Cornea':
            html += '<div class="record-field">' +
                        '<span class="record-label">Corneal Thickness (μm):</span>' +
                        '<span class="record-value">' + (record.thickness || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Visual Acuity:</span>' +
                        '<span class="record-value">' + (record.acuity || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Corneal Curvature (D):</span>' +
                        '<span class="record-value">' + (record.curvature || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Endothelial Cell Count:</span>' +
                        '<span class="record-value">' + (record.cellcount || 'N/A') + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Eye Diseases:</span>' +
                        '<span class="record-value">' + formatEyeDiseases(record.diseases) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Contact Lens Use:</span>' +
                        '<span class="record-value">' + formatContactLens(record.lenses) + '</span>' +
                    '</div>' +
                    '<div class="record-field">' +
                        '<span class="record-label">Ocular History:</span>' +
                        '<span class="record-value">' + (record.history || 'N/A') + '</span>' +
                    '</div>';
            break;
    }
    
    return html;
}

// Get organ-specific edit form
// Get organ-specific edit form
function getOrganSpecificForm(organ, recordId, record, organData, personType) {
    var html = '<div class="p-3">';
    
    html += '<input type="hidden" id="record_id_' + recordId + '" value="' + recordId + '">';
    
    switch(organ) {
        case 'Kidney':
            html += '<div class="row g-3">' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">eGFR (mL/min)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_eGFR" step="0.1" value="' + (record.eGFR || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Creatinine (mg/dL)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_creatinine" step="0.01" value="' + (record.creatinine || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Proteinuria (g/24h)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_proteinuria" step="0.1" value="' + (record.proteinuria || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Blood Pressure</label>' +
                            '<input type="text" class="form-control" id="input_' + recordId + '_bp" placeholder="e.g., 120/80" value="' + (record.bp || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Diabetes</label>' +
                            '<select class="form-select" id="input_' + recordId + '_diabetes">' +
                                '<option value="no"' + (record.diabetes === 'no' ? ' selected' : '') + '>No Diabetes</option>' +
                                '<option value="type1"' + (record.diabetes === 'type1' ? ' selected' : '') + '>Type 1 Diabetes</option>' +
                                '<option value="type2"' + (record.diabetes === 'type2' ? ' selected' : '') + '>Type 2 Diabetes</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Kidney Issues</label>' +
                            '<select class="form-select" id="input_' + recordId + '_issues">' +
                                '<option value="none"' + (record.issues === 'none' ? ' selected' : '') + '>None</option>' +
                                '<option value="stones"' + (record.issues === 'stones' ? ' selected' : '') + '>Kidney Stones</option>' +
                                '<option value="infection"' + (record.issues === 'infection' ? ' selected' : '') + '>Kidney Infection</option>' +
                                '<option value="other"' + (record.issues === 'other' ? ' selected' : '') + '>Other</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-12">' +
                            '<label class="form-label">Additional Notes</label>' +
                            '<textarea class="form-control" id="input_' + recordId + '_notes" rows="2">' + (record.notes || '') + '</textarea>' +
                        '</div>' +
                    '</div>';
            break;
            
        case 'Liver':
            html += '<div class="row g-3">' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">ALT (U/L)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_alt" value="' + (record.alt || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">AST (U/L)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_ast" value="' + (record.ast || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Bilirubin (mg/dL)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_bilirubin" step="0.1" value="' + (record.bilirubin || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Albumin (g/dL)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_albumin" step="0.1" value="' + (record.albumin || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Alcohol Consumption</label>' +
                            '<select class="form-select" id="input_' + recordId + '_alcohol">' +
                                '<option value="never"' + (record.alcohol === 'never' ? ' selected' : '') + '>Never</option>' +
                                '<option value="occasional"' + (record.alcohol === 'occasional' ? ' selected' : '') + '>Occasional</option>' +
                                '<option value="regular"' + (record.alcohol === 'regular' ? ' selected' : '') + '>Regular</option>' +
                                '<option value="heavy"' + (record.alcohol === 'heavy' ? ' selected' : '') + '>Heavy</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Hepatitis Status</label>' +
                            '<select class="form-select" id="input_' + recordId + '_hepatitis">' +
                                '<option value="none"' + (record.hepatitis === 'none' ? ' selected' : '') + '>Negative</option>' +
                                '<option value="hepatitis_a"' + (record.hepatitis === 'hepatitis_a' ? ' selected' : '') + '>Hepatitis A</option>' +
                                '<option value="hepatitis_b"' + (record.hepatitis === 'hepatitis_b' ? ' selected' : '') + '>Hepatitis B</option>' +
                                '<option value="hepatitis_c"' + (record.hepatitis === 'hepatitis_c' ? ' selected' : '') + '>Hepatitis C</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-12">' +
                            '<label class="form-label">Additional Notes</label>' +
                            '<textarea class="form-control" id="input_' + recordId + '_notes" rows="2">' + (record.notes || '') + '</textarea>' +
                        '</div>' +
                    '</div>';
            break;
            
        case 'Heart':
            html += '<div class="row g-3">' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Ejection Fraction (%)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_ef" min="0" max="100" value="' + (record.ef || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Blood Pressure</label>' +
                            '<input type="text" class="form-control" id="input_' + recordId + '_bp" placeholder="e.g., 120/80" value="' + (record.bp || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Heart Rate (bpm)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_heart_rate" value="' + (record.heart_rate || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Cholesterol (mg/dL)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_cholesterol" value="' + (record.cholesterol || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Previous Heart Surgery</label>' +
                            '<select class="form-select" id="input_' + recordId + '_surgery">' +
                                '<option value="no"' + (record.surgery === 'no' ? ' selected' : '') + '>No</option>' +
                                '<option value="bypass"' + (record.surgery === 'bypass' ? ' selected' : '') + '>Bypass Surgery</option>' +
                                '<option value="valve"' + (record.surgery === 'valve' ? ' selected' : '') + '>Valve Replacement</option>' +
                                '<option value="other"' + (record.surgery === 'other' ? ' selected' : '') + '>Other</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Family Heart History</label>' +
                            '<select class="form-select" id="input_' + recordId + '_family">' +
                                '<option value="no"' + (record.family === 'no' ? ' selected' : '') + '>No Family History</option>' +
                                '<option value="father"' + (record.family === 'father' ? ' selected' : '') + '>Father</option>' +
                                '<option value="mother"' + (record.family === 'mother' ? ' selected' : '') + '>Mother</option>' +
                                '<option value="both"' + (record.family === 'both' ? ' selected' : '') + '>Both Parents</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-12">' +
                            '<label class="form-label">ECG/Stress Test Results</label>' +
                            '<textarea class="form-control" id="input_' + recordId + '_ecg" rows="2">' + (record.ecg || '') + '</textarea>' +
                        '</div>' +
                    '</div>';
            break;
            
        case 'Lungs':
            html += '<div class="row g-3">' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">FEV1 (L)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_fev1" step="0.1" value="' + (record.fev1 || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">FVC (L)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_fvc" step="0.1" value="' + (record.fvc || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">FEV1/FVC Ratio (%)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_ratio" min="0" max="100" value="' + (record.ratio || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Oxygen Saturation (%)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_oxygen" min="0" max="100" value="' + (record.oxygen || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Smoking History</label>' +
                            '<select class="form-select" id="input_' + recordId + '_smoking">' +
                                '<option value="never"' + (record.smoking === 'never' ? ' selected' : '') + '>Never Smoked</option>' +
                                '<option value="former"' + (record.smoking === 'former' ? ' selected' : '') + '>Former Smoker</option>' +
                                '<option value="current"' + (record.smoking === 'current' ? ' selected' : '') + '>Current Smoker</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Pack Years</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_packyears" value="' + (record.packyears || '') + '">' +
                        '</div>' +
                        '<div class="col-12">' +
                            '<label class="form-label">Respiratory History</label>' +
                            '<textarea class="form-control" id="input_' + recordId + '_history" rows="2">' + (record.history || '') + '</textarea>' +
                        '</div>' +
                    '</div>';
            break;
            
        case 'Pancreas':
            html += '<div class="row g-3">' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Fasting Blood Glucose (mg/dL)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_glucose" value="' + (record.glucose || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">HbA1c (%)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_hba1c" step="0.1" value="' + (record.hba1c || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Insulin Usage</label>' +
                            '<select class="form-select" id="input_' + recordId + '_insulin">' +
                                '<option value="none"' + (record.insulin === 'none' ? ' selected' : '') + '>No Insulin</option>' +
                                '<option value="oral"' + (record.insulin === 'oral' ? ' selected' : '') + '>Oral Medication Only</option>' +
                                '<option value="insulin"' + (record.insulin === 'insulin' ? ' selected' : '') + '>Insulin Dependent</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Diabetes Duration (years)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_duration" value="' + (record.duration || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Pancreatitis History</label>' +
                            '<select class="form-select" id="input_' + recordId + '_pancreatitis">' +
                                '<option value="no"' + (record.pancreatitis === 'no' ? ' selected' : '') + '>No History</option>' +
                                '<option value="acute"' + (record.pancreatitis === 'acute' ? ' selected' : '') + '>Acute Pancreatitis</option>' +
                                '<option value="chronic"' + (record.pancreatitis === 'chronic' ? ' selected' : '') + '>Chronic Pancreatitis</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">C-Peptide Level (ng/mL)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_cpeptide" step="0.01" value="' + (record.cpeptide || '') + '">' +
                        '</div>' +
                        '<div class="col-12">' +
                            '<label class="form-label">Diabetes Complications</label>' +
                            '<textarea class="form-control" id="input_' + recordId + '_complications" rows="2">' + (record.complications || '') + '</textarea>' +
                        '</div>' +
                    '</div>';
            break;
            
        case 'Cornea':
            html += '<div class="row g-3">' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Corneal Thickness (μm)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_thickness" value="' + (record.thickness || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Visual Acuity</label>' +
                            '<input type="text" class="form-control" id="input_' + recordId + '_acuity" placeholder="e.g., 20/20" value="' + (record.acuity || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Corneal Curvature (D)</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_curvature" step="0.1" value="' + (record.curvature || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Endothelial Cell Count</label>' +
                            '<input type="number" class="form-control" id="input_' + recordId + '_cellcount" value="' + (record.cellcount || '') + '">' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Eye Diseases</label>' +
                            '<select class="form-select" id="input_' + recordId + '_diseases">' +
                                '<option value="none"' + (record.diseases === 'none' ? ' selected' : '') + '>No Eye Diseases</option>' +
                                '<option value="glaucoma"' + (record.diseases === 'glaucoma' ? ' selected' : '') + '>Glaucoma</option>' +
                                '<option value="cataract"' + (record.diseases === 'cataract' ? ' selected' : '') + '>Cataract</option>' +
                                '<option value="keratoconus"' + (record.diseases === 'keratoconus' ? ' selected' : '') + '>Keratoconus</option>' +
                                '<option value="other"' + (record.diseases === 'other' ? ' selected' : '') + '>Other</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<label class="form-label">Contact Lens Use</label>' +
                            '<select class="form-select" id="input_' + recordId + '_lenses">' +
                                '<option value="no"' + (record.lenses === 'no' ? ' selected' : '') + '>Never</option>' +
                                '<option value="soft"' + (record.lenses === 'soft' ? ' selected' : '') + '>Soft Lenses</option>' +
                                '<option value="rigid"' + (record.lenses === 'rigid' ? ' selected' : '') + '>Rigid Gas Permeable</option>' +
                                '<option value="former"' + (record.lenses === 'former' ? ' selected' : '') + '>Former User</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-12">' +
                            '<label class="form-label">Ocular History</label>' +
                            '<textarea class="form-control" id="input_' + recordId + '_history" rows="2">' + (record.history || '') + '</textarea>' +
                        '</div>' +
                    '</div>';
            break;
    }
    
    // Verifier and Status fields
    html += '<hr class="my-3">' +
            '<div class="row g-3">' +
                '<div class="col-md-6">' +
                    '<label class="form-label fw-bold">Verified By (Doctor\'s Name)</label>' +
                    '<input type="text" class="form-control" id="input_' + recordId + '_verifiedBy" placeholder="e.g., Dr. John Doe" value="' + ((organData && organData.verifiedBy) || '') + '">' +
                    '<small class="text-muted">Enter the name of the doctor who verified this record</small>' +
                '</div>' +
                '<div class="col-md-6">' +
                    '<label class="form-label fw-bold">Last Updated</label>' +
                    '<input type="date" class="form-control" id="input_' + recordId + '_lastUpdated" value="' + ((organData && organData.lastUpdated) || new Date().toISOString().split('T')[0]) + '">' +
                '</div>' +
                '<div class="col-md-6">' +
                    '<label class="form-label fw-bold">Organ Status</label>' +
                    '<select class="form-select" id="input_' + recordId + '_status">';
    
    // Determine if this is a recipient
    var isRecipient = false;
    if (personType === 'recipient') {
        isRecipient = true;
    } else if (recordId) {
        if (recordId.indexOf('recipient_') === 0) {
            isRecipient = true;
        }
    }
    
    if (isRecipient) {
        // Recipient statuses: waiting, urgent, received
        var recipientStatuses = [
            { value: 'waiting', label: 'Waiting' },
            { value: 'urgent', label: 'Urgent' },
            { value: 'received', label: 'Received' }
        ];
        
        recipientStatuses.forEach(function(status) {
            var selected = (organData && organData.status === status.value) ? ' selected' : '';
            html += '<option value="' + status.value + '"' + selected + '>' + status.label + '</option>';
        });
    } else {
        // Donor statuses: available, not-available, urgent, donated
        var donorStatuses = [
            { value: 'available', label: 'Available' },
            { value: 'not-available', label: 'Not Available' },
            { value: 'urgent', label: 'Urgent' },
            { value: 'donated', label: 'Donated' }
        ];
        
        donorStatuses.forEach(function(status) {
            var selected = (organData && organData.status === status.value) ? ' selected' : '';
            html += '<option value="' + status.value + '"' + selected + '>' + status.label + '</option>';
        });
    }
    
    html +=         '</select>' +
                '</div>' +
                '<div class="col-md-6">' +
                    '<label class="form-label fw-bold">Urgency Level</label>' +
                    '<select class="form-select" id="input_' + recordId + '_urgency">' +
                        '<option value="low"' + ((organData && organData.urgency === 'low') || !organData ? ' selected' : '') + '>Low</option>' +
                        '<option value="medium"' + ((organData && organData.urgency === 'medium') ? ' selected' : '') + '>Medium</option>' +
                        '<option value="high"' + ((organData && organData.urgency === 'high') ? ' selected' : '') + '>High</option>' +
                    '</select>' +
                    '<small class="text-muted">Set the urgency level for this organ</small>' +
                '</div>' +
            '</div>' +
        '</div>';
    
    return html;
}

// Helper functions for formatting display values
function formatDiabetes(value) {
    var formats = {
        'no': 'No Diabetes',
        'type1': 'Type 1 Diabetes',
        'type2': 'Type 2 Diabetes'
    };
    return formats[value] || value || 'N/A';
}

function formatKidneyIssues(value) {
    var formats = {
        'none': 'None',
        'stones': 'Kidney Stones',
        'infection': 'Kidney Infection',
        'other': 'Other'
    };
    return formats[value] || value || 'N/A';
}

function formatAlcohol(value) {
    var formats = {
        'never': 'Never',
        'occasional': 'Occasional',
        'regular': 'Regular',
        'heavy': 'Heavy'
    };
    return formats[value] || value || 'N/A';
}

function formatHepatitis(value) {
    var formats = {
        'none': 'Negative',
        'hepatitis_a': 'Hepatitis A',
        'hepatitis_b': 'Hepatitis B',
        'hepatitis_c': 'Hepatitis C'
    };
    return formats[value] || value || 'N/A';
}

function formatSurgery(value) {
    var formats = {
        'no': 'No',
        'bypass': 'Bypass Surgery',
        'valve': 'Valve Replacement',
        'other': 'Other'
    };
    return formats[value] || value || 'N/A';
}

function formatFamilyHistory(value) {
    var formats = {
        'no': 'No Family History',
        'father': 'Father',
        'mother': 'Mother',
        'both': 'Both Parents'
    };
    return formats[value] || value || 'N/A';
}

function formatSmoking(value) {
    var formats = {
        'never': 'Never Smoked',
        'former': 'Former Smoker',
        'current': 'Current Smoker'
    };
    return formats[value] || value || 'N/A';
}

function formatInsulin(value) {
    var formats = {
        'none': 'No Insulin',
        'oral': 'Oral Only',
        'insulin': 'Insulin Dependent'
    };
    return formats[value] || value || 'N/A';
}

function formatPancreatitis(value) {
    var formats = {
        'no': 'No History',
        'acute': 'Acute Pancreatitis',
        'chronic': 'Chronic Pancreatitis'
    };
    return formats[value] || value || 'N/A';
}

function formatEyeDiseases(value) {
    var formats = {
        'none': 'No Eye Diseases',
        'glaucoma': 'Glaucoma',
        'cataract': 'Cataract',
        'keratoconus': 'Keratoconus',
        'other': 'Other'
    };
    return formats[value] || value || 'N/A';
}

function formatContactLens(value) {
    var formats = {
        'no': 'Never',
        'soft': 'Soft Lenses',
        'rigid': 'Rigid Gas Permeable',
        'former': 'Former User'
    };
    return formats[value] || value || 'N/A';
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

currentDonorFilter.urgency = "all";
currentRecipientFilter.urgency = "all";

// Filter functions
function applyDonorFilter() {
    currentDonorFilter.search = document.getElementById('donorSearch') ? document.getElementById('donorSearch').value : "";
    currentDonorFilter.status = document.getElementById('donorStatusFilter') ? document.getElementById('donorStatusFilter').value : "all";
    currentDonorFilter.organ = document.getElementById('donorOrganFilter') ? document.getElementById('donorOrganFilter').value : "all";
    currentDonorFilter.urgency = document.getElementById('donorUrgencyFilter') ? document.getElementById('donorUrgencyFilter').value : "all";
    
    renderFilteredDonorCards();
}

function clearDonorFilter() {
    if (document.getElementById('donorSearch')) document.getElementById('donorSearch').value = "";
    if (document.getElementById('donorStatusFilter')) document.getElementById('donorStatusFilter').value = "all";
    if (document.getElementById('donorOrganFilter')) document.getElementById('donorOrganFilter').value = "all";
    if (document.getElementById('donorUrgencyFilter')) document.getElementById('donorUrgencyFilter').value = "all";
    
    currentDonorFilter = {
        search: "",
        status: "all",
        organ: "all",
        urgency: "all"
    };
    
    renderFilteredDonorCards();
}

function applyRecipientFilter() {
    currentRecipientFilter.search = document.getElementById('recipientSearch') ? document.getElementById('recipientSearch').value : "";
    currentRecipientFilter.status = document.getElementById('recipientStatusFilter') ? document.getElementById('recipientStatusFilter').value : "all";
    currentRecipientFilter.organ = document.getElementById('recipientOrganFilter') ? document.getElementById('recipientOrganFilter').value : "all";
    currentRecipientFilter.urgency = document.getElementById('recipientUrgencyFilter') ? document.getElementById('recipientUrgencyFilter').value : "all";
    
    renderFilteredRecipientCards();
}

function clearRecipientFilter() {
    if (document.getElementById('recipientSearch')) document.getElementById('recipientSearch').value = "";
    if (document.getElementById('recipientStatusFilter')) document.getElementById('recipientStatusFilter').value = "all";
    if (document.getElementById('recipientOrganFilter')) document.getElementById('recipientOrganFilter').value = "all";
    if (document.getElementById('recipientUrgencyFilter')) document.getElementById('recipientUrgencyFilter').value = "all";
    
    currentRecipientFilter = {
        search: "",
        status: "all",
        organ: "all",
        urgency: "all"
    };
    
    renderFilteredRecipientCards();
}

function clearRecipientFilter() {
    if (document.getElementById('recipientSearch')) document.getElementById('recipientSearch').value = "";
    if (document.getElementById('recipientStatusFilter')) document.getElementById('recipientStatusFilter').value = "all";
    if (document.getElementById('recipientOrganFilter')) document.getElementById('recipientOrganFilter').value = "all";
    
    currentRecipientFilter = {
        search: "",
        status: "all",
        organ: "all"
    };
    
    renderFilteredRecipientCards();
}

function renderFilteredDonorCards() {
    var container = document.getElementById("donorsContainer");
    if (!container) return;
    
    if (typeof donorsData === "undefined") {
        console.error("donorsData is not defined!");
        return;
    }
    
    var filteredDonors = donorsData.filter(function(donor) {
        // Search filter
        if (currentDonorFilter.search && !donor.name.toLowerCase().includes(currentDonorFilter.search.toLowerCase()) && 
            !donor.contact.includes(currentDonorFilter.search)) {
            return false;
        }
        
        // Status filter
        if (currentDonorFilter.status !== "all") {
            var hasMatchingStatus = donor.organs.some(function(o) { 
                return o.status === currentDonorFilter.status; 
            });
            if (!hasMatchingStatus) return false;
        }
        
        // Organ filter
        if (currentDonorFilter.organ !== "all") {
            var hasOrgan = donor.organs.some(function(o) { 
                return o.organ === currentDonorFilter.organ; 
            });
            if (!hasOrgan) return false;
        }
        
        // Urgency filter
        if (currentDonorFilter.urgency !== "all") {
            if (donor.urgency !== currentDonorFilter.urgency) {
                return false;
            }
        }
        
        return true;
    });
    
    renderDonorCardsWithData(filteredDonors);
}

function renderFilteredRecipientCards() {
    var container = document.getElementById("recipientsContainer");
    if (!container) return;
    
    if (typeof recipientsData === "undefined") {
        console.error("recipientsData is not defined!");
        return;
    }
    
    var filteredRecipients = recipientsData.filter(function(recipient) {
        // Search filter
        if (currentRecipientFilter.search && !recipient.name.toLowerCase().includes(currentRecipientFilter.search.toLowerCase()) && 
            !recipient.contact.includes(currentRecipientFilter.search)) {
            return false;
        }
        
        // Status filter
        if (currentRecipientFilter.status !== "all") {
            var hasMatchingStatus = recipient.organs.some(function(o) { 
                return o.status === currentRecipientFilter.status; 
            });
            if (!hasMatchingStatus) return false;
        }
        
        // Organ filter
        if (currentRecipientFilter.organ !== "all") {
            var hasOrgan = recipient.organs.some(function(o) { 
                return o.organ === currentRecipientFilter.organ; 
            });
            if (!hasOrgan) return false;
        }
        
        // Urgency filter
        if (currentRecipientFilter.urgency !== "all") {
            if (recipient.urgency !== currentRecipientFilter.urgency) {
                return false;
            }
        }
        
        return true;
    });
    
    renderRecipientCardsWithData(filteredRecipients);
}

function renderDonorCardsWithData(donors) {
    var container = document.getElementById("donorsContainer");
    if (!container) return;
    
    var html = "";
    
    donors.forEach(function(donor) {
        var personStatus = donor.status || 'active';
        var statusClass = "person-status-badge status-" + personStatus;
        var urgency = donor.urgency || 'low';
        var urgencyClass = "urgency-badge urgency-" + urgency;
        var organsCount = donor.organs.length;
        var organsDisplay = donor.organs.map(function(o) { return o.organ; }).join(", ");
        var contactInfo = donor.contact || "Contact not provided";
        
        html += '<div class="clickable-card mb-2" data-id="' + donor.id + '" data-type="donor">' +
                    '<div class="card-click-indicator"></div>' +
                    '<div class="d-flex justify-content-between align-items-start">' +
                        '<div class="flex-grow-1">' +
                            '<div class="d-flex align-items-center flex-wrap">' +
                                '<h6 class="fw-bold mb-1 me-2">' + escapeHtml(donor.name) + '</h6>' +
                                '<span class="' + urgencyClass + '">' + urgency + '</span>' +
                                '<button class="btn btn-sm btn-outline-primary view-btn ms-2" title="View Medical Records">' +
                                    '<i class="fas fa-eye"></i>' +
                                '</button>' +
                            '</div>' +
                            '<small class="text-muted">Age: ' + donor.age + ' | Blood: <span class="badge bg-danger" style="font-size: 0.7rem;">' + donor.blood + '</span></small>' +
                        '</div>' +
                        '<span class="' + statusClass + '">' +
                            personStatus +
                        '</span>' +
                    '</div>' +
                    '<div class="mt-2">' +
                        '<small class="text-muted d-block">' +
                            '<i class="fas fa-heart me-1"></i>' +
                            'Donating: <strong>' + organsDisplay + '</strong>' +
                        '</small>' +
                        '<div class="d-flex justify-content-between align-items-center mt-1">' +
                            '<small class="text-muted">' +
                                '<i class="fas fa-phone me-1"></i> ' + escapeHtml(contactInfo) +
                            '</small>' +
                            '<span class="badge bg-info">' + organsCount + ' organ(s)</span>' +
                        '</div>' +
                    '</div>' +
                '</div>';
    });
    
    if (donors.length === 0) {
        html = '<div class="alert alert-info text-center py-4">' +
                  '<i class="fas fa-filter me-2"></i> No donors match your filters.' +
               '</div>';
    }
    
    container.innerHTML = html;
    document.getElementById("donorCount").textContent = donors.length;
    
    if (typeof initClickableCards === "function") {
        initClickableCards();
    }
}

function renderRecipientCardsWithData(recipients) {
    var container = document.getElementById("recipientsContainer");
    if (!container) return;
    
    var html = "";
    
    recipients.forEach(function(recipient) {
        var personStatus = recipient.status || 'active';
        var statusClass = "person-status-badge status-" + personStatus;
        var urgency = recipient.urgency || 'low';
        var urgencyClass = "urgency-badge urgency-" + urgency;
        var organsCount = recipient.organs.length;
        var organsDisplay = recipient.organs.map(function(o) { return o.organ; }).join(", ");
        var contactInfo = recipient.contact || "Contact not provided";
        
        html += '<div class="clickable-card mb-2" data-id="' + recipient.id + '" data-type="recipient">' +
                    '<div class="card-click-indicator"></div>' +
                    '<div class="d-flex justify-content-between align-items-start">' +
                        '<div class="flex-grow-1">' +
                            '<div class="d-flex align-items-center flex-wrap">' +
                                '<h6 class="fw-bold mb-1 me-2">' + escapeHtml(recipient.name) + '</h6>' +
                                '<span class="' + urgencyClass + '">' + urgency + '</span>' +
                                '<button class="btn btn-sm btn-outline-primary view-btn ms-2" title="View Medical Records">' +
                                    '<i class="fas fa-eye"></i>' +
                                '</button>' +
                            '</div>' +
                            '<small class="text-muted">Age: ' + recipient.age + ' | Blood: <span class="badge bg-danger" style="font-size: 0.7rem;">' + recipient.blood + '</span></small>' +
                        '</div>' +
                        '<span class="' + statusClass + '">' +
                            personStatus +
                        '</span>' +
                    '</div>' +
                    '<div class="mt-2">' +
                        '<small class="text-muted d-block">' +
                            '<i class="fas fa-user-plus me-1"></i>' +
                            'Requiring: <strong>' + organsDisplay + '</strong>' +
                        '</small>' +
                        '<div class="d-flex justify-content-between align-items-center mt-1">' +
                            '<small class="text-muted">' +
                                '<i class="fas fa-phone me-1"></i> ' + escapeHtml(contactInfo) +
                            '</small>' +
                            '<span class="badge bg-warning">' + organsCount + ' organ(s)</span>' +
                        '</div>' +
                    '</div>' +
                '</div>';
    });
    
    if (recipients.length === 0) {
        html = '<div class="alert alert-info text-center py-4">' +
                  '<i class="fas fa-filter me-2"></i> No recipients match your filters.' +
               '</div>';
    }
    
    container.innerHTML = html;
    document.getElementById("recipientCount").textContent = recipients.length;
    
    if (typeof initClickableCards === "function") {
        initClickableCards();
    }
}

// Show toast notification
function showToast(message, type) {
    if (!type) type = 'info';
    
    var toast = document.getElementById('hospitalToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'hospitalToast';
        toast.className = 'toast align-items-center text-white border-0';
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        toast.style.cssText = 'position: fixed; bottom: 20px; right: 20px; z-index: 9999; background: var(--hospital-blue-600); border-radius: 0.75rem;';
        toast.innerHTML = '<div class="d-flex">' +
                            '<div class="toast-body" id="hospitalToastMessage"></div>' +
                            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>' +
                          '</div>';
        document.body.appendChild(toast);
    }
    
    var toastMessage = document.getElementById('hospitalToastMessage') || toast.querySelector('.toast-body');
    toastMessage.textContent = message;
    
    var colors = {
        success: '#10b981',
        error: '#ef4444',
        info: '#0284c7',
        warning: '#f59e0b'
    };
    
    toast.style.background = colors[type] || colors.info;
    
    var bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    setTimeout(function() {
        bsToast.hide();
    }, 3000);
}

// Clean up modal when closed
document.addEventListener('hidden.bs.modal', function(event) {
    if (event.target.id === 'medicalRecordsModal') {
        if (event.target._modal) {
            event.target._modal.dispose();
            event.target._modal = null;
        }
        
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        document.querySelectorAll('.modal-backdrop').forEach(function(backdrop) {
            backdrop.remove();
        });
    }
});

// Refresh activity
function refreshActivity() {
    showToast("Activity refreshed!", "info");
}

// Escape HTML helper
function escapeHtml(text) {
    if (!text) return "";
    var div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}