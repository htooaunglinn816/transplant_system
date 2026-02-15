// Manage Applicants JavaScript
// Hospital Admin - Applicant Verification and Management
// Consistent with Hospital Dashboard form structure

// ==================== DATA LAYER ====================

let applicants = [
    { 
        id: 1, 
        name: "John Doe", 
        username: "johndoe", 
        bloodType: "O+", 
        organs: ["Kidney", "Cornea"], 
        status: "pending", 
        type: "donor",
        urgency: null, // PENDING - NO URGENCY
        createdAt: "2026-02-10" 
    },
    { 
        id: 2, 
        name: "Jane Smith", 
        username: "janesmith", 
        bloodType: "A-", 
        organs: ["Liver"], 
        status: "verified", 
        type: "recipient",
        urgency: "high", // VERIFIED - HAS URGENCY
        createdAt: "2026-02-09",
        verifiedDate: "2026-02-10",
        organsData: [
            {
                organ: "Liver",
                status: "waiting",
                urgency: "high",
                lastUpdated: "2026-02-10",
                verifiedBy: "Dr. Robert Wilson",
                medicalRecord: {
                    alt: "25",
                    ast: "28",
                    bilirubin: "0.8",
                    albumin: "4.2",
                    alcohol: "occasional",
                    hepatitis: "none",
                    notes: "Healthy liver, normal enzyme levels"
                }
            }
        ]
    },
    { 
        id: 3, 
        name: "Michael Chen", 
        username: "michaelc", 
        bloodType: "B+", 
        organs: ["Heart"], 
        status: "pending", 
        type: "donor",
        urgency: null, // PENDING - NO URGENCY
        createdAt: "2026-02-11" 
    },
    { 
        id: 4, 
        name: "Sarah Johnson", 
        username: "sarahj", 
        bloodType: "AB+", 
        organs: ["Lungs", "Heart"], 
        status: "pending", 
        type: "recipient",
        urgency: null, // PENDING - NO URGENCY
        createdAt: "2026-02-08" 
    },
    { 
        id: 5, 
        name: "Robert Kim", 
        username: "robertk", 
        bloodType: "O-", 
        organs: ["Pancreas"], 
        status: "pending", 
        type: "donor",
        urgency: null, // PENDING - NO URGENCY
        createdAt: "2026-02-07" 
    },
    { 
        id: 6, 
        name: "Emma Wilson", 
        username: "emmaw", 
        bloodType: "A+", 
        organs: ["Cornea"], 
        status: "pending", 
        type: "recipient",
        urgency: null, // PENDING - NO URGENCY
        createdAt: "2026-02-06" 
    },
    { 
        id: 7, 
        name: "David Brown", 
        username: "davidb", 
        bloodType: "O+", 
        organs: ["Kidney", "Liver"], 
        status: "rejected", 
        type: "donor",
        urgency: null, // REJECTED - NO URGENCY
        createdAt: "2026-02-05",
        rejectedDate: "2026-02-06"
    },
    { 
        id: 8, 
        name: "Lisa Garcia", 
        username: "lisag", 
        bloodType: "AB-", 
        organs: ["Cornea"], 
        status: "verified", 
        type: "recipient",
        urgency: "medium", // VERIFIED - HAS URGENCY
        createdAt: "2026-02-04",
        verifiedDate: "2026-02-05",
        organsData: [
            {
                organ: "Cornea",
                status: "waiting",
                urgency: "medium",
                lastUpdated: "2026-02-05",
                verifiedBy: "Dr. James Taylor",
                medicalRecord: {
                    thickness: "480",
                    acuity: "20/200",
                    curvature: "38.5",
                    cellcount: "1800",
                    diseases: "keratoconus",
                    lenses: "rigid",
                    history: "Corneal scarring, urgent need"
                }
            }
        ]
    }
];

let currentApplicantId = null;
let currentApplicantOrgans = [];

// Available organs list
const availableOrgans = ['Kidney', 'Liver', 'Heart', 'Lungs', 'Pancreas', 'Cornea'];

// Track expanded/collapsed state for accordions
let expandedState = {};

// ==================== TOGGLE ACCORDION - FIXED ====================

function toggleAccordion(collapseId, recordId) {
    event.stopPropagation();
    event.preventDefault();
    
    console.log('Toggling accordion:', collapseId, recordId);
    
    const collapseElement = document.getElementById(collapseId);
    const recordElement = document.getElementById('record_' + recordId);
    const expandBtn = recordElement ? recordElement.querySelector('.expand-collapse-btn i') : null;
    
    if (collapseElement) {
        // Toggle Bootstrap collapse
        const bsCollapse = new bootstrap.Collapse(collapseElement, {
            toggle: true
        });
        
        // Update icon and expanded state
        if (expandBtn) {
            if (collapseElement.classList.contains('show')) {
                expandBtn.className = 'fas fa-chevron-circle-right';
                expandBtn.style.color = 'var(--hospital-blue-600)';
                if (recordElement) {
                    recordElement.querySelector('.expand-collapse-btn').title = 'Expand';
                }
                expandedState[recordId] = false;
            } else {
                expandBtn.className = 'fas fa-chevron-circle-down';
                expandBtn.style.color = 'var(--hospital-blue-600)';
                if (recordElement) {
                    recordElement.querySelector('.expand-collapse-btn').title = 'Collapse';
                }
                expandedState[recordId] = true;
            }
        }
    }
}

// Listen for collapse events to update icons
document.addEventListener('shown.bs.collapse', function(event) {
    const collapseId = event.target.id;
    const recordElement = event.target.closest('[id^="record_"]');
    if (recordElement) {
        const expandBtn = recordElement.querySelector('.expand-collapse-btn i');
        if (expandBtn) {
            expandBtn.className = 'fas fa-chevron-circle-down';
            recordElement.querySelector('.expand-collapse-btn').title = 'Collapse';
        }
    }
});

document.addEventListener('hidden.bs.collapse', function(event) {
    const collapseId = event.target.id;
    const recordElement = event.target.closest('[id^="record_"]');
    if (recordElement) {
        const expandBtn = recordElement.querySelector('.expand-collapse-btn i');
        if (expandBtn) {
            expandBtn.className = 'fas fa-chevron-circle-right';
            recordElement.querySelector('.expand-collapse-btn').title = 'Expand';
        }
    }
});

// ==================== HELPER FUNCTIONS ====================

function escapeHtml(text) {
    if (!text) return "";
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

function getOrganIcon(organ) {
    const icons = {
        'Kidney': 'kidneys',
        'Liver': 'liver',
        'Heart': 'heart',
        'Lungs': 'lungs',
        'Pancreas': 'bacon',
        'Cornea': 'eye'
    };
    return icons[organ] || 'file-medical';
}

function getOrganColor(organ) {
    const colors = {
        'Kidney': 'kidney',
        'Liver': 'liver',
        'Heart': 'heart',
        'Lungs': 'lungs',
        'Pancreas': 'pancreas',
        'Cornea': 'cornea'
    };
    return colors[organ] || 'primary';
}

function getOrganChipClass(organ) {
    return `organ-chip-${getOrganColor(organ)}`;
}

function formatDate(dateString) {
    if (!dateString) return 'Not specified';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

// ==================== ORGAN MEDICAL FORMS - WITH DONOR/RECIPIENT STATUS OPTIONS ====================

function getOrganSpecificForm(organ, recordId, record = {}, organData = null, personType = 'donor') {
    let html = '<div class="p-3">';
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
    
    // Verifier, Status and Urgency fields - WITH DONOR/RECIPIENT SPECIFIC STATUS OPTIONS
    html += '<hr class="my-3">' +
            '<div class="row g-3">' +
                '<div class="col-md-6">' +
                    '<label class="form-label fw-bold">Verified By (Doctor\'s Name)</label>' +
                    '<input type="text" class="form-control" id="input_' + recordId + '_verifiedBy" placeholder="e.g., Dr. John Doe" value="' + ((organData && organData.verifiedBy) || record.verifiedBy || '') + '">' +
                    '<small class="text-muted">Enter the name of the doctor who verified this record</small>' +
                '</div>' +
                '<div class="col-md-6">' +
                    '<label class="form-label fw-bold">Last Updated</label>' +
                    '<input type="date" class="form-control" id="input_' + recordId + '_lastUpdated" value="' + ((organData && organData.lastUpdated) || record.lastUpdated || new Date().toISOString().split('T')[0]) + '">' +
                '</div>' +
                '<div class="col-md-6">' +
                    '<label class="form-label fw-bold">Organ Status</label>' +
                    '<select class="form-select" id="input_' + recordId + '_status">';
    
    // DONOR/RECIPIENT SPECIFIC STATUS OPTIONS - FIXED ORDER FOR RECIPIENTS
    if (personType === 'recipient') {
        html += '<option value="urgent"' + (((organData && organData.status === 'urgent') || record.status === 'urgent') ? ' selected' : '') + '>Urgent</option>' +
                '<option value="waiting"' + (((organData && organData.status === 'waiting') || record.status === 'waiting' || record.status === undefined) ? ' selected' : '') + '>Waiting</option>' +
                '<option value="received"' + (((organData && organData.status === 'received') || record.status === 'received') ? ' selected' : '') + '>Received</option>';
    } else {
        html += '<option value="available"' + (((organData && organData.status === 'available') || record.status === 'available' || record.status === undefined) ? ' selected' : '') + '>Available</option>' +
                '<option value="not-available"' + (((organData && organData.status === 'not-available') || record.status === 'not-available') ? ' selected' : '') + '>Not Available</option>' +
                '<option value="urgent"' + (((organData && organData.status === 'urgent') || record.status === 'urgent') ? ' selected' : '') + '>Urgent</option>' +
                '<option value="donated"' + (((organData && organData.status === 'donated') || record.status === 'donated') ? ' selected' : '') + '>Donated</option>';
    }
    
    html +=         '</select>' +
                '</div>' +
                '<div class="col-md-6">' +
                    '<label class="form-label fw-bold">Urgency Level</label>' +
                    '<select class="form-select" id="input_' + recordId + '_urgency">' +
                        '<option value="low"' + (((organData && organData.urgency === 'low') || record.urgency === 'low') ? ' selected' : '') + '>Low</option>' +
                        '<option value="medium"' + (((organData && organData.urgency === 'medium') || record.urgency === 'medium' || record.urgency === undefined) ? ' selected' : '') + '>Medium</option>' +
                        '<option value="high"' + (((organData && organData.urgency === 'high') || record.urgency === 'high') ? ' selected' : '') + '>High</option>' +
                    '</select>' +
                    '<small class="text-muted">Set the urgency level for this organ</small>' +
                '</div>' +
            '</div>' +
        '</div>';
    
    return html;
}

// ==================== VERIFICATION MODAL - WITH FORM FILLING FOR PENDING APPLICANTS ====================

function showVerifyModal(applicantId) {
    const applicant = applicants.find(a => a.id === applicantId);
    if (!applicant) {
        showToast('Applicant not found', 'error');
        return;
    }
    
    // Don't show modal for rejected applicants
    if (applicant.status === 'rejected') {
        showToast('Rejected applicants cannot be verified', 'warning');
        return;
    }
    
    currentApplicantId = applicantId;
    currentApplicantOrgans = applicant.organs;
    
    // Store current applicant ID
    document.getElementById('verifyModal').dataset.applicantId = applicantId;
    
    // Render applicant details
    renderApplicantDetails(applicant);
    
    // Render medical record forms for each organ
    renderMedicalRecordForms(applicant);
    
    // Show modal
    const modalElement = document.getElementById('verifyModal');
    
    // Clean up any existing modals
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
    
    const modal = new bootstrap.Modal(modalElement, {
        backdrop: 'static',
        keyboard: true
    });
    
    modal.show();
    modalElement._modal = modal;
}

function renderApplicantDetails(applicant) {
    const container = document.getElementById('applicantDetails');
    const typeIcon = applicant.type === 'donor' ? 'fa-heart' : 'fa-user-plus';
    const typeColor = applicant.type === 'donor' ? '#ef4444' : '#3b82f6';
    const organsList = applicant.organs ? applicant.organs.join(', ') : 'Not specified';
    
    let html = '<div class="card" style="border: 2px solid var(--hospital-blue-200); border-radius: 0.75rem;">' +
                    '<div class="card-body">' +
                        '<div class="row">' +
                            '<div class="col-md-6">' +
                                '<h6 class="fw-bold mb-3" style="color: var(--hospital-blue-600);">' +
                                    '<i class="fas fa-user-circle me-2"></i> Applicant Information' +
                                '</h6>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Full Name</small>' +
                                    '<strong>' + escapeHtml(applicant.name) + '</strong>' +
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Age</small>' +
                                    '<strong>' + (applicant.age || 'N/A') + ' years</strong>' +
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Blood Type</small>' +
                                    '<strong><span class="badge bg-danger">' + escapeHtml(applicant.bloodType) + '</span></strong>' +
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Contact</small>' +
                                    '<strong><i class="fas fa-phone me-1"></i> ' + escapeHtml(applicant.contact || 'Not provided') + '</strong>' +
                                '</div>' +
                            '</div>' +
                            '<div class="col-md-6">' +
                                '<h6 class="fw-bold mb-3" style="color: var(--hospital-blue-600);">' +
                                    '<i class="fas fa-file-signature me-2"></i> Application Details' +
                                '</h6>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Applicant Type</small>' +
                                    '<strong><i class="fas ' + typeIcon + ' me-1" style="color: ' + typeColor + ';"></i> ' + 
                                    (applicant.type === 'donor' ? 'Organ Donor' : 'Transplant Recipient') + '</strong>' +
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Applied Date</small>' +
                                    '<strong>' + formatDate(applicant.createdAt) + '</strong>' +
                                '</div>' +
                                '<div class="mb-2">' +
                                    '<small class="text-muted d-block">Current Status</small>' +
                                    '<span class="status-badge status-' + applicant.status + '">' + applicant.status + '</span>' +
                                '</div>';
    
    // ONLY show urgency for verified applicants - NOT for pending or rejected
    if (applicant.status === 'verified' && applicant.urgency) {
        const urgencyClass = `urgency-badge urgency-${applicant.urgency}`;
        html += '<div class="mb-2">' +
                    '<small class="text-muted d-block">Overall Urgency</small>' +
                    '<span class="' + urgencyClass + '">' + applicant.urgency + '</span>' +
                '</div>';
    }
    
    html += '<div class="mb-2">' +
                '<small class="text-muted d-block">' + (applicant.type === 'donor' ? 'Organs to Donate' : 'Organs Required') + '</small>' +
                '<div class="mt-1">';
    
    applicant.organs.forEach(organ => {
        html += '<span class="badge bg-primary me-1">' + organ + '</span>';
    });
    
    html +=                         '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>';
    
    container.innerHTML = html;
}

function renderMedicalRecordForms(applicant) {
    const container = document.getElementById('multiOrganMedicalRecords');
    let html = '';
    
    html += '<div class="d-flex justify-content-between align-items-center mb-3">';
    
    // Show "Verify All" button for pending applicants
    if (applicant.status === 'pending') {
        html += '<button class="btn btn-success btn-fixed-width" onclick="submitAllMedicalRecords()">' +
                    '<i class="fas fa-check me-1"></i> Verify & Submit' +
                '</button>';
    }
    
    html += '</div>';
    
    if (!applicant.organs || applicant.organs.length === 0) {
        html += '<div class="alert alert-info">' +
                    '<i class="fas fa-info-circle me-2"></i>' +
                    'No organs specified for this applicant.' +
                '</div>';
    } else {
        applicant.organs.forEach((organ, index) => {
            const recordId = 'verify_' + applicant.id + '_' + organ.replace(/\s+/g, '') + '_' + index;
            const organClass = 'organ-' + organ.toLowerCase().replace(/\s+/g, '-');
            const collapseId = 'collapse_' + recordId;
            const headingId = 'heading_' + recordId;
            
            // Find existing organ data if applicant is verified
            const organData = applicant.organsData ? applicant.organsData.find(o => o.organ === organ) : null;
            const medicalRecord = organData ? organData.medicalRecord || {} : {};
            
            // FOR PENDING APPLICANTS: Set default values
            let organStatus, urgency, verifiedBy, lastUpdated;
            
            if (applicant.status === 'pending') {
                // Pending applicants - no data yet, use defaults
                organStatus = applicant.type === 'donor' ? 'available' : 'waiting';
                urgency = 'medium';
                verifiedBy = '';
                lastUpdated = new Date().toISOString().split('T')[0];
            } else {
                // Verified applicants - use existing data
                organStatus = organData ? organData.status : (applicant.type === 'donor' ? 'available' : 'waiting');
                urgency = organData ? organData.urgency : 'medium';
                verifiedBy = organData ? organData.verifiedBy : '';
                lastUpdated = organData ? organData.lastUpdated : new Date().toISOString().split('T')[0];
            }
            
            // Initialize expanded state
            if (expandedState[recordId] === undefined) {
                expandedState[recordId] = index === 0; // First expanded by default
            }
            
            const isExpanded = expandedState[recordId];
            const showClass = isExpanded ? 'show' : '';
            const expandIcon = isExpanded ? 'fa-chevron-circle-down' : 'fa-chevron-circle-right';
            
            html += '<div class="medical-record-card ' + organClass + ' mb-3" id="record_' + recordId + '">' +
                        '<div class="medical-record-header">' +
                            '<div class="d-flex align-items-center">' +
                                '<button class="btn btn-sm btn-link p-0 me-2 expand-collapse-btn" type="button" ' +
                                        'onclick="toggleAccordion(\'' + collapseId + '\', \'' + recordId + '\')" ' +
                                        'title="' + (isExpanded ? 'Collapse' : 'Expand') + '">' +
                                    '<i class="fas ' + expandIcon + '" ' +
                                       'style="font-size: 1.1rem; color: var(--hospital-blue-600);"></i>' +
                                '</button>' +
                                '<div>' +
                                    '<h6 class="fw-bold mb-1" style="color: var(--hospital-blue-600);">' +
                                        organ + // NO ICON - just text
                                    '</h6>' +
                                    '<div class="d-flex align-items-center flex-wrap">' +
                                        '<span class="status-badge status-' + organStatus + ' me-2">' + organStatus + '</span>';
            
            // ONLY show urgency badge for verified applicants
            if (applicant.status === 'verified') {
                html += '<span class="urgency-badge urgency-' + urgency + '">' + urgency + '</span>';
            }
            
            html +=                     '</div>' +
                                '</div>' +
                            '</div>' +
                            '<div class="action-buttons" id="actions_' + recordId + '">';
            
            // Show edit button for verified applicants
            if (applicant.status === 'verified' && organData) {
                html += '<button class="btn btn-sm btn-outline-primary edit-btn btn-fixed-width" onclick="event.stopPropagation(); editMedicalRecord(' + applicant.id + ', \'' + organ + '\', \'' + recordId + '\')">' +
                            '<i class="fas fa-edit me-1"></i> Edit' +
                        '</button>';
            }
            
            html +=     '</div>' +
                        '</div>' +
                        '<div id="' + collapseId + '" class="accordion-collapse collapse ' + showClass + '">' +
                            '<div id="view_' + recordId + '" class="view-mode" style="display: block;">';
            
            // Show medical record fields if they exist (for verified) or empty form (for pending)
            if (applicant.status === 'verified' && organData && Object.keys(medicalRecord).length > 0) {
                html += generateMedicalRecordFields(organ, medicalRecord);
            } else {
                html += '<div class="alert alert-info mb-0">' +
                            '<i class="fas fa-info-circle me-2"></i>' +
                            'Please fill out the medical record form below for ' + organ + '.' +
                        '</div>';
            }
            
            html +=         '</div>' +
                            '<div id="form_' + recordId + '" class="edit-mode" style="display: ' + (applicant.status === 'pending' ? 'block' : 'none') + ';">' +
                                getOrganSpecificForm(organ, recordId, medicalRecord, { 
                                    status: organStatus, 
                                    urgency: urgency, 
                                    verifiedBy: verifiedBy, 
                                    lastUpdated: lastUpdated 
                                }, applicant.type) +
                            '</div>' +
                        '</div>' +
                        '<div class="medical-record-footer">' +
                            '<div class="footer-left">' +
                                '<i class="fas fa-clock me-1"></i> Last updated: ' + lastUpdated +
                            '</div>' +
                            '<div class="footer-right">' +
                                'Verified by: <strong>' + (verifiedBy || 'Not verified') + '</strong>' +
                            '</div>' +
                        '</div>' +
                    '</div>';
        });
    }
    
    container.innerHTML = html;
    
    // Initialize Bootstrap collapse components
    setTimeout(function() {
        applicant.organs.forEach((organ, index) => {
            const recordId = 'verify_' + applicant.id + '_' + organ.replace(/\s+/g, '') + '_' + index;
            const collapseId = 'collapse_' + recordId;
            const collapseElement = document.getElementById(collapseId);
            if (collapseElement) {
                if (expandedState[recordId]) {
                    collapseElement.classList.add('show');
                } else {
                    collapseElement.classList.remove('show');
                }
            }
        });
    }, 50);
}

// Generate medical record fields for view mode
function generateMedicalRecordFields(organ, record) {
    let html = '<div class="p-3">';
    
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
    
    html += '</div>';
    return html;
}

// ==================== EDIT MEDICAL RECORD FUNCTIONALITY ====================

function editMedicalRecord(applicantId, organ, recordId) {
    event.stopPropagation();
    event.preventDefault();
    
    console.log('Editing medical record for:', recordId);
    
    const applicant = applicants.find(a => a.id == applicantId);
    if (!applicant) {
        showToast('Applicant not found', 'error');
        return;
    }
    
    // Find the organ record to update
    const organData = applicant.organsData.find(o => o.organ === organ);
    if (!organData) {
        showToast('Organ record not found', 'error');
        return;
    }
    
    // Hide view mode and show edit mode
    const viewMode = document.getElementById('view_' + recordId);
    const editMode = document.getElementById('form_' + recordId);
    const actionButtons = document.getElementById('actions_' + recordId);
    
    if (viewMode) viewMode.style.display = 'none';
    if (editMode) {
        editMode.style.display = 'block';
        
        // Add Save and Cancel buttons to action buttons
        if (actionButtons) {
            actionButtons.innerHTML = 
                '<button class="btn btn-sm btn-success btn-fixed-width me-2" onclick="saveMedicalRecord(' + applicantId + ', \'' + organ + '\', \'' + recordId + '\')">' +
                    '<i class="fas fa-save me-1"></i> Save' +
                '</button>' +
                '<button class="btn btn-sm btn-outline-secondary btn-fixed-width" onclick="cancelEditMedicalRecord(\'' + recordId + '\', ' + applicantId + ', \'' + organ + '\')">' +
                    '<i class="fas fa-times me-1"></i> Cancel' +
                '</button>';
        }
    }
}

function saveMedicalRecord(applicantId, organ, recordId) {
    event.stopPropagation();
    event.preventDefault();
    
    console.log('Saving medical record for:', recordId);
    
    const applicant = applicants.find(a => a.id == applicantId);
    if (!applicant) {
        showToast('Applicant not found', 'error');
        return;
    }
    
    // Find the organ record to update
    const organData = applicant.organsData.find(o => o.organ === organ);
    if (!organData) {
        showToast('Organ record not found', 'error');
        return;
    }
    
    // Get all form inputs
    const form = document.getElementById('form_' + recordId);
    if (!form) {
        showToast('Form not found', 'error');
        return;
    }
    
    // Update medical record fields
    const inputs = form.querySelectorAll('[id^="input_' + recordId + '_"]');
    inputs.forEach(input => {
        const inputId = input.id;
        const fieldName = inputId.replace('input_' + recordId + '_', '');
        
        if (input.tagName === 'SELECT' || input.tagName === 'INPUT' || input.tagName === 'TEXTAREA') {
            if (fieldName === 'verifiedBy') {
                organData.verifiedBy = input.value || '';
            } else if (fieldName === 'lastUpdated') {
                organData.lastUpdated = input.value || new Date().toISOString().split('T')[0];
            } else if (fieldName === 'status') {
                organData.status = input.value || (applicant.type === 'donor' ? 'available' : 'waiting');
            } else if (fieldName === 'urgency') {
                organData.urgency = input.value || 'medium';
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
    
    // Update overall applicant urgency
    updateApplicantUrgency(applicant);
    
    showToast(organ + ' medical record updated successfully!', 'success');
    
    // Refresh the modal with updated data
    setTimeout(() => {
        showVerifyModal(applicantId);
    }, 500);
}

function cancelEditMedicalRecord(recordId, applicantId, organ) {
    event.stopPropagation();
    event.preventDefault();
    
    console.log('Canceling edit for:', recordId);
    
    // Hide edit mode and show view mode
    const viewMode = document.getElementById('view_' + recordId);
    const editMode = document.getElementById('form_' + recordId);
    const actionButtons = document.getElementById('actions_' + recordId);
    
    if (viewMode) viewMode.style.display = 'block';
    if (editMode) editMode.style.display = 'none';
    
    // Restore original Edit button
    if (actionButtons) {
        actionButtons.innerHTML = 
            '<button class="btn btn-sm btn-outline-primary edit-btn btn-fixed-width" onclick="event.stopPropagation(); editMedicalRecord(' + applicantId + ', \'' + organ + '\', \'' + recordId + '\')">' +
                '<i class="fas fa-edit me-1"></i> Edit' +
            '</button>';
    }
}

// ==================== VERIFICATION SUBMISSION ====================

function submitAllMedicalRecords() {
    const applicantId = document.getElementById('verifyModal').dataset.applicantId;
    const applicant = applicants.find(a => a.id == applicantId);
    
    if (!applicant) {
        showToast('Applicant not found', 'error');
        return;
    }
    
    // Update applicant status
    applicant.status = 'verified';
    applicant.verifiedDate = new Date().toISOString().split('T')[0];
    
    // Initialize organsData array if not exists
    if (!applicant.organsData) {
        applicant.organsData = [];
    } else {
        // Clear existing data for pending applicants
        applicant.organsData = [];
    }
    
    // Collect medical record data for each organ
    applicant.organs.forEach((organ, index) => {
        const recordId = 'verify_' + applicant.id + '_' + organ.replace(/\s+/g, '') + '_' + index;
        const form = document.getElementById('form_' + recordId);
        
        const organData = {
            organ: organ,
            status: applicant.type === 'donor' ? 'available' : 'waiting',
            urgency: 'medium',
            lastUpdated: new Date().toISOString().split('T')[0],
            verifiedBy: '',
            medicalRecord: {}
        };
        
        if (form) {
            const inputs = form.querySelectorAll('[id^="input_' + recordId + '_"]');
            inputs.forEach(input => {
                const inputId = input.id;
                const fieldName = inputId.replace('input_' + recordId + '_', '');
                
                if (input.tagName === 'SELECT' || input.tagName === 'INPUT' || input.tagName === 'TEXTAREA') {
                    if (fieldName === 'verifiedBy') {
                        organData.verifiedBy = input.value || '';
                    } else if (fieldName === 'lastUpdated') {
                        organData.lastUpdated = input.value || new Date().toISOString().split('T')[0];
                    } else if (fieldName === 'status') {
                        organData.status = input.value || (applicant.type === 'donor' ? 'available' : 'waiting');
                    } else if (fieldName === 'urgency') {
                        organData.urgency = input.value || 'medium';
                    } else {
                        organData.medicalRecord[fieldName] = input.value;
                    }
                }
            });
        }
        
        applicant.organsData.push(organData);
    });
    
    // Update overall urgency based on highest organ urgency
    updateApplicantUrgency(applicant);
    
    // Close modal
    const modalElement = document.getElementById('verifyModal');
    if (modalElement._modal) {
        modalElement._modal.hide();
    }
    
    showToast(`${applicant.name} verified successfully with medical records for ${applicant.organs.length} organ(s)!`, 'success');
    
    // Refresh applicant list
    setTimeout(() => {
        refreshApplicantsList();
    }, 500);
}

function updateApplicantUrgency(applicant) {
    if (!applicant.organsData || applicant.organsData.length === 0) return;
    
    const urgencyLevels = { 'high': 3, 'medium': 2, 'low': 1 };
    let highestUrgency = 'low';
    let highestScore = 1;
    
    applicant.organsData.forEach(organ => {
        const urgency = organ.urgency || 'low';
        const score = urgencyLevels[urgency] || 1;
        
        if (score > highestScore) {
            highestScore = score;
            highestUrgency = urgency;
        }
    });
    
    applicant.urgency = highestUrgency;
}

// ==================== FORMATTING FUNCTIONS ====================

function formatDiabetes(value) {
    const formats = {
        'no': 'No Diabetes',
        'type1': 'Type 1 Diabetes',
        'type2': 'Type 2 Diabetes'
    };
    return formats[value] || value || 'N/A';
}

function formatKidneyIssues(value) {
    const formats = {
        'none': 'None',
        'stones': 'Kidney Stones',
        'infection': 'Kidney Infection',
        'other': 'Other'
    };
    return formats[value] || value || 'N/A';
}

function formatAlcohol(value) {
    const formats = {
        'never': 'Never',
        'occasional': 'Occasional',
        'regular': 'Regular',
        'heavy': 'Heavy'
    };
    return formats[value] || value || 'N/A';
}

function formatHepatitis(value) {
    const formats = {
        'none': 'Negative',
        'hepatitis_a': 'Hepatitis A',
        'hepatitis_b': 'Hepatitis B',
        'hepatitis_c': 'Hepatitis C'
    };
    return formats[value] || value || 'N/A';
}

function formatSurgery(value) {
    const formats = {
        'no': 'No',
        'bypass': 'Bypass Surgery',
        'valve': 'Valve Replacement',
        'other': 'Other'
    };
    return formats[value] || value || 'N/A';
}

function formatFamilyHistory(value) {
    const formats = {
        'no': 'No Family History',
        'father': 'Father',
        'mother': 'Mother',
        'both': 'Both Parents'
    };
    return formats[value] || value || 'N/A';
}

function formatSmoking(value) {
    const formats = {
        'never': 'Never Smoked',
        'former': 'Former Smoker',
        'current': 'Current Smoker'
    };
    return formats[value] || value || 'N/A';
}

function formatInsulin(value) {
    const formats = {
        'none': 'No Insulin',
        'oral': 'Oral Only',
        'insulin': 'Insulin Dependent'
    };
    return formats[value] || value || 'N/A';
}

function formatPancreatitis(value) {
    const formats = {
        'no': 'No History',
        'acute': 'Acute Pancreatitis',
        'chronic': 'Chronic Pancreatitis'
    };
    return formats[value] || value || 'N/A';
}

function formatEyeDiseases(value) {
    const formats = {
        'none': 'No Eye Diseases',
        'glaucoma': 'Glaucoma',
        'cataract': 'Cataract',
        'keratoconus': 'Keratoconus',
        'other': 'Other'
    };
    return formats[value] || value || 'N/A';
}

function formatContactLens(value) {
    const formats = {
        'no': 'Never',
        'soft': 'Soft Lenses',
        'rigid': 'Rigid Gas Permeable',
        'former': 'Former User'
    };
    return formats[value] || value || 'N/A';
}

// ==================== EMERGENCY PROFILE - NO ICONS ON ORGAN CHIPS, DONOR/RECIPIENT STATUS OPTIONS ====================

function createEmergencyProfile() {
    showEmergencyModal();
}

function showEmergencyModal() {
    // Reset selected organs
    window.selectedEmergencyOrgans = [];
    
    // Reset form
    document.getElementById('emergencyForm').reset();
    document.getElementById('emergencyOrganFormsContainer').innerHTML = '';
    
    // Set default date
    const today = new Date().toISOString().split('T')[0];
    
    // Load organ chips - NO ICONS
    loadOrganChips();
    
    // Show modal
    const modalElement = document.getElementById('emergencyModal');
    
    // Clean up any existing modals
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
    
    const modal = new bootstrap.Modal(modalElement, {
        backdrop: 'static',
        keyboard: true
    });
    
    modal.show();
    modalElement._modal = modal;
}

function loadOrganChips() {
    const container = document.getElementById('emergencyOrganChips');
    if (!container) return;
    
    let html = '';
    
    availableOrgans.forEach(organ => {
        const isSelected = window.selectedEmergencyOrgans && window.selectedEmergencyOrgans.includes(organ);
        const selectedClass = isSelected ? 'selected' : '';
        const chipClass = getOrganChipClass(organ);
        
        // NO ICON - just text (REMOVED <i class="fas...">)
        html += '<div class="organ-chip ' + chipClass + ' ' + selectedClass + '" onclick="toggleEmergencyOrgan(\'' + organ + '\')">' +
                    '<span>' + organ + '</span>' +
                '</div>';
    });
    
    container.innerHTML = html;
}

function toggleEmergencyOrgan(organ) {
    if (!window.selectedEmergencyOrgans) {
        window.selectedEmergencyOrgans = [];
    }
    
    const index = window.selectedEmergencyOrgans.indexOf(organ);
    
    if (index === -1) {
        window.selectedEmergencyOrgans.push(organ);
        addEmergencyOrganForm(organ);
    } else {
        window.selectedEmergencyOrgans.splice(index, 1);
        removeEmergencyOrganForm(organ);
    }
    
    // Update chips
    loadOrganChips();
    updateEmergencyFormsCount();
}

function addEmergencyOrganForm(organ) {
    const container = document.getElementById('emergencyOrganFormsContainer');
    const profileType = document.querySelector('input[name="profileType"]:checked')?.value || 'donor';
    const recordId = 'emergency_' + organ.replace(/\s+/g, '') + '_' + Date.now();
    const organClass = 'organ-' + organ.toLowerCase().replace(/\s+/g, '-');
    const collapseId = 'collapse_' + recordId;
    const headingId = 'heading_' + recordId;
    
    let html = '<div class="medical-record-card ' + organClass + ' mb-3" id="form_' + recordId + '_container">' +
                    '<div class="medical-record-header">' +
                        '<div class="d-flex align-items-center">' +
                            '<button class="btn btn-sm btn-link p-0 me-2 expand-collapse-btn" type="button" ' +
                                    'onclick="toggleAccordion(\'' + collapseId + '\', \'' + recordId + '\')">' +
                                '<i class="fas fa-chevron-circle-down" style="font-size: 1.1rem; color: var(--hospital-blue-600);"></i>' +
                            '</button>' +
                            '<div>' +
                                '<h6 class="fw-bold mb-1" style="color: var(--hospital-blue-600);">' +
                                    organ + ' Medical Record' + // NO ICON - just text
                                '</h6>' +
                                '<span class="badge bg-warning">Emergency</span>' +
                            '</div>' +
                        '</div>' +
                        '<button class="btn btn-sm btn-outline-danger" onclick="removeEmergencyOrganForm(\'' + organ + '\')">' +
                            '<i class="fas fa-times"></i>' +
                        '</button>' +
                    '</div>' +
                    '<div id="' + collapseId + '" class="accordion-collapse collapse show">' +
                        '<div class="p-3">' +
                            getOrganSpecificForm(organ, recordId, {}, null, profileType) +
                        '</div>' +
                    '</div>' +
                '</div>';
    
    container.insertAdjacentHTML('beforeend', html);
    
    // Initialize collapse
    setTimeout(() => {
        const collapseElement = document.getElementById(collapseId);
        if (collapseElement) {
            collapseElement.classList.add('show');
        }
    }, 50);
}

function removeEmergencyOrganForm(organ) {
    const container = document.getElementById('emergencyOrganFormsContainer');
    const forms = container.querySelectorAll('.medical-record-card');
    
    forms.forEach(form => {
        if (form.querySelector('h6') && form.querySelector('h6').innerText.includes(organ)) {
            form.remove();
        }
    });
}

function updateEmergencyFormsCount() {
    const count = window.selectedEmergencyOrgans ? window.selectedEmergencyOrgans.length : 0;
    const container = document.getElementById('emergencyOrganFormsContainer');
    
    let header = document.getElementById('emergencyFormsHeader');
    if (!header) {
        header = document.createElement('div');
        header.id = 'emergencyFormsHeader';
        header.className = 'mb-3';
        container.parentNode.insertBefore(header, container);
    }
    
    if (count > 0) {
        header.innerHTML = '<h5 style="color: var(--hospital-blue-600);">' +
                                '<i class="fas fa-file-medical me-2"></i>Medical Records (' + count + ' organ' + (count > 1 ? 's' : '') + ')' +
                           '</h5>';
    } else {
        header.innerHTML = '<div class="alert alert-info w-100 mb-0">' +
                                '<i class="fas fa-info-circle me-2"></i>' +
                                'Click on organ chips above to add medical records.' +
                           '</div>';
    }
}

function submitEmergencyProfile() {
    // Validate form
    const name = document.getElementById('emergencyName').value;
    const age = document.getElementById('emergencyAge').value;
    const bloodType = document.getElementById('emergencyBlood').value;
    const contact = document.getElementById('emergencyContact').value;
    const urgency = document.getElementById('emergencyUrgency').value;
    const status = document.getElementById('emergencyStatus')?.value || 'active';
    const profileType = document.querySelector('input[name="profileType"]:checked')?.value || 'donor';
    
    if (!name || !age || !bloodType || !contact) {
        showToast('Please fill in all required fields', 'error');
        return;
    }
    
    if (!window.selectedEmergencyOrgans || window.selectedEmergencyOrgans.length === 0) {
        showToast('Please select at least one organ', 'error');
        return;
    }
    
    // Create new applicant - PENDING status, NO URGENCY YET
    const newId = applicants.length > 0 ? Math.max(...applicants.map(a => a.id)) + 1 : 1;
    const today = new Date().toISOString().split('T')[0];
    
    const newApplicant = {
        id: newId,
        name: name,
        age: parseInt(age),
        bloodType: bloodType,
        contact: contact,
        type: profileType,
        status: 'pending', // ALWAYS PENDING - NO URGENCY
        urgency: null, // NO URGENCY FOR PENDING
        createdAt: today,
        emergency: true,
        organs: [...window.selectedEmergencyOrgans],
        organsData: [] // Will be filled when verified
    };
    
    // Emergency profiles are created as PENDING - they do NOT get verified automatically
    // The medical records are saved but not verified until admin clicks Verify
    
    // Add to applicants array
    applicants.unshift(newApplicant);
    
    // Close modal
    const modalElement = document.getElementById('emergencyModal');
    if (modalElement._modal) {
        modalElement._modal.hide();
    }
    
    showToast('Emergency profile created successfully. Please verify the applicant and complete medical records.', 'success');
    
    // Refresh applicant list
    setTimeout(() => {
        refreshApplicantsList();
    }, 500);
}

// ==================== APPLICANT CARD MANAGEMENT ====================

function refreshApplicantsList() {
    const applicantsList = document.getElementById('applicants-list');
    if (!applicantsList) return;
    
    applicantsList.innerHTML = '';
    
    applicants.forEach(applicant => {
        addApplicantCard(applicant);
    });
}

function addApplicantCard(applicant) {
    const applicantsList = document.getElementById('applicants-list');
    if (!applicantsList) return;
    
    const typeIcon = applicant.type === 'donor' ? 'fa-heart' : 'fa-user-plus';
    const typeColor = applicant.type === 'donor' ? '#ef4444' : '#3b82f6';
    const statusClass = 'status-' + applicant.status;
    const organsDisplay = applicant.organs ? applicant.organs.join(', ') : 'None';
    const emergencyBadge = applicant.emergency ? '<span class="badge bg-danger ms-2">Emergency</span>' : '';
    
    // Create organ badges
    let organBadges = '';
    if (applicant.organs) {
        applicant.organs.forEach(organ => {
            organBadges += '<span class="badge bg-primary me-1">' + organ + '</span>';
        });
    }
    
    // Determine if card should be clickable (not clickable for rejected)
    const isClickable = applicant.status !== 'rejected';
    const clickableClass = isClickable ? 'applicant-card clickable-card' : 'applicant-card';
    const clickableAttr = isClickable ? `onclick="showVerifyModal(${applicant.id})"` : '';
    
    const col = document.createElement('div');
    col.className = 'col-md-6 col-lg-4 mb-4';
    
    let urgencyHtml = '';
    // ONLY show urgency badge for verified applicants
    if (applicant.status === 'verified' && applicant.urgency) {
        urgencyHtml = `<span class="urgency-badge urgency-${applicant.urgency}">${applicant.urgency}</span>`;
    }
    
    col.innerHTML = `
        <div class="${clickableClass}" ${clickableAttr}>
            <div class="card-click-indicator"></div>
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="d-flex align-items-center flex-wrap">
                        <h6 class="fw-bold mb-1 me-2">${escapeHtml(applicant.name)}</h6>
                        ${urgencyHtml}
                        ${emergencyBadge}
                    </div>
                    <small class="text-muted">
                        <i class="fas ${typeIcon} me-1" style="color: ${typeColor};"></i> 
                        ${applicant.type === 'donor' ? 'Donor' : 'Recipient'}
                    </small>
                </div>
                <span class="status-badge ${statusClass}">${applicant.status}</span>
            </div>
            
            <div class="mb-2">
                <small class="text-muted d-block">
                    <i class="fas fa-calendar me-1"></i> Age: ${applicant.age || 'N/A'} | 
                    <span class="badge bg-danger" style="font-size: 0.7rem;">${escapeHtml(applicant.bloodType)}</span>
                </small>
            </div>
            
            <div class="mb-2">
                <small class="text-muted d-block">
                    <i class="fas fa-phone me-1"></i> ${escapeHtml(applicant.contact || 'Contact not provided')}
                </small>
            </div>
            
            <div class="mb-2">
                <small class="text-muted d-block">
                    <i class="fas fa-clock me-1"></i> Applied: ${formatDate(applicant.createdAt)}
                </small>
            </div>
            
            <div class="mt-2">
                <small class="text-muted d-block">
                    <i class="fas ${applicant.type === 'donor' ? 'fa-heart' : 'fa-hand-holding-heart'} me-1"></i>
                    ${applicant.type === 'donor' ? 'Donating: ' : 'Requiring: '}
                    <strong>${escapeHtml(organsDisplay)}</strong>
                </small>
                <div class="mt-1">
                    ${organBadges}
                </div>
            </div>
            
            <div class="mt-3 d-flex justify-content-end gap-2">
                ${applicant.status === 'pending' ? `
                    <button class="btn btn-sm btn-verify btn-fixed-width" onclick="event.stopPropagation(); showVerifyModal(${applicant.id})">
                        <i class="fas fa-check-circle me-1"></i> Verify
                    </button>
                    <button class="btn btn-sm btn-reject btn-fixed-width" onclick="event.stopPropagation(); rejectApplicant(${applicant.id})">
                        <i class="fas fa-times-circle me-1"></i> Reject
                    </button>
                ` : applicant.status === 'verified' ? `
                    <button class="btn btn-sm btn-outline-success btn-fixed-width" disabled>
                        <i class="fas fa-check me-1"></i> Verified
                    </button>
                ` : `
                    <button class="btn btn-sm btn-outline-danger btn-fixed-width" disabled>
                        <i class="fas fa-times me-1"></i> Rejected
                    </button>
                `}
            </div>
        </div>
    `;
    
    applicantsList.appendChild(col);
}

function rejectApplicant(applicantId) {
    event.stopPropagation();
    
    const applicant = applicants.find(a => a.id === applicantId);
    if (!applicant) {
        showToast('Applicant not found', 'error');
        return;
    }
    
    if (confirm(`Are you sure you want to reject ${applicant.name}?`)) {
        applicant.status = 'rejected';
        applicant.rejectedDate = new Date().toISOString().split('T')[0];
        applicant.urgency = null; // NO URGENCY FOR REJECTED
        
        showToast(`${applicant.name} rejected.`, 'info');
        
        // Refresh applicant list
        setTimeout(() => {
            refreshApplicantsList();
        }, 500);
    }
}

// ==================== FILTER AND SEARCH ====================

function filterApplicants() {
    const filterType = document.getElementById('filter-type').value;
    const searchTerm = document.getElementById('search-applicants').value.toLowerCase();
    const cards = document.querySelectorAll('.applicant-card');
    
    cards.forEach(card => {
        const cardParent = card.closest('.col-md-6');
        let showCard = true;
        
        // Filter by status/type
        if (filterType !== 'all') {
            const statusBadge = card.querySelector('.status-badge');
            const status = statusBadge ? statusBadge.textContent.toLowerCase() : '';
            const cardHtml = card.innerHTML;
            
            if (filterType === 'pending' || filterType === 'verified' || filterType === 'rejected') {
                if (!status.includes(filterType)) showCard = false;
            } else if (filterType === 'donor') {
                if (!cardHtml.includes('Donor')) showCard = false;
            } else if (filterType === 'recipient') {
                if (!cardHtml.includes('Recipient')) showCard = false;
            }
        }
        
        // Search
        if (showCard && searchTerm) {
            const text = card.textContent.toLowerCase();
            if (!text.includes(searchTerm)) showCard = false;
        }
        
        if (cardParent) {
            cardParent.style.display = showCard ? 'block' : 'none';
        }
    });
}

function refreshApplicants() {
    showToast('Refreshing applicant list...', 'info');
    setTimeout(() => {
        refreshApplicantsList();
        showToast('Applicant list refreshed', 'success');
    }, 500);
}

// ==================== TOAST NOTIFICATION ====================

function showToast(message, type = 'info') {
    const toast = document.getElementById('manageApplicantsToast');
    const toastMessage = document.getElementById('toastMessage');
    
    if (!toast || !toastMessage) return;
    
    toastMessage.textContent = message;
    
    // Remove existing toast classes
    toast.classList.remove('toast-success', 'toast-error', 'toast-warning', 'toast-info');
    
    // Add appropriate class
    toast.classList.add(`toast-${type}`);
    
    // Show toast
    toast.style.display = 'block';
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // Auto hide
    setTimeout(() => {
        bsToast.hide();
    }, 3000);
}
// Add this function to ensure applicant cards have data attributes
function generateApplicantCardWithId(applicant) {
    const card = document.createElement('div');
    card.className = 'col-md-6 col-lg-4 applicant-card';
    card.setAttribute('data-id', applicant.id);
    card.setAttribute('data-type', applicant.type);
    card.setAttribute('data-name', applicant.name.toLowerCase());
    
    // ... rest of your card generation code
    
    return card;
}
// In your manage_applicants_data.js file, make sure each applicant card has proper data attributes
// Look for where applicant cards are generated and add these attributes:

function generateApplicantCard(applicant) {
    const card = document.createElement('div');
    card.className = 'col-md-6 col-lg-4 mb-3';
    
    const cardInner = document.createElement('div');
    cardInner.className = 'applicant-card';
    cardInner.setAttribute('data-id', applicant.id);
    cardInner.setAttribute('data-type', applicant.type);
    cardInner.setAttribute('data-name', applicant.name.toLowerCase());
    cardInner.setAttribute('data-urgent', applicant.urgent || 'false');
    
    // ... rest of your card content
    
    card.appendChild(cardInner);
    return card;
}

// ==================== INITIALIZATION ====================

document.addEventListener('DOMContentLoaded', function() {
    console.log('Manage Applicants JS loaded - Fixed: No urgency for pending, Recipient status order, Selected chip color');
    
    // Initialize applicants list
    refreshApplicantsList();
    
    // Set up event listeners
    const searchInput = document.getElementById('search-applicants');
    if (searchInput) {
        searchInput.addEventListener('input', filterApplicants);
    }
    
    const filterSelect = document.getElementById('filter-type');
    if (filterSelect) {
        filterSelect.addEventListener('change', filterApplicants);
    }
    
    // Set default date in emergency form
    const today = new Date().toISOString().split('T')[0];
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        if (!input.value) {
            input.value = today;
        }
    });
    
    // Initialize organ chips for emergency modal
    if (document.getElementById('emergencyOrganChips')) {
        window.selectedEmergencyOrgans = [];
        loadOrganChips();
    }
});

// Clean up modal when closed
document.addEventListener('hidden.bs.modal', function(event) {
    if (event.target.id === 'verifyModal' || event.target.id === 'emergencyModal') {
        if (event.target._modal) {
            event.target._modal.dispose();
            event.target._modal = null;
        }
        
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
            backdrop.remove();
        });
    }
});
