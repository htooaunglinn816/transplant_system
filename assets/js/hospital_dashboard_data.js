// Hospital Dashboard Dummy Data
// This file contains all the sample donors and recipients data

// Person statuses: active, inactive, urgent
// Donor organ statuses: available, not-available, urgent, donated (removed waiting)
// Recipient organ statuses: waiting, urgent, received
// Urgency levels: high, medium, low

const donorsData = [
    {
        id: 1,
        name: 'John Smith',
        age: 35,
        blood: 'O+',
        contact: '+1 (555) 123-4567',
        status: 'active', // Person status
        urgency: 'low', // Overall urgency level for the donor
        organs: [
            {
                organ: 'Kidney',
                status: 'available', // Organ status
                urgency: 'low', // Urgency level for this organ
                lastUpdated: '2024-02-15',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 85,
                    creatinine: 0.9,
                    proteinuria: 0.15,
                    bp: '118/75',
                    diabetes: 'no',
                    issues: 'none',
                    notes: 'Healthy donor, excellent kidney function'
                }
            },
            {
                organ: 'Cornea',
                status: 'available',
                urgency: 'low',
                lastUpdated: '2024-02-10',
                verifiedBy: 'Dr. Michael Chen',
                medicalRecord: {
                    thickness: 540,
                    acuity: '20/20',
                    curvature: 42.5,
                    cellcount: 2800,
                    diseases: 'none',
                    lenses: 'no',
                    history: 'No corneal issues, excellent candidate'
                }
            }
        ]
    },
    {
        id: 2,
        name: 'Sarah Johnson',
        age: 28,
        blood: 'A-',
        contact: '+1 (555) 234-5678',
        status: 'active',
        urgency: 'medium',
        organs: [
            {
                organ: 'Liver',
                status: 'available',
                urgency: 'medium',
                lastUpdated: '2024-02-14',
                verifiedBy: 'Dr. Robert Wilson',
                medicalRecord: {
                    alt: 25,
                    ast: 28,
                    bilirubin: 0.8,
                    albumin: 4.2,
                    alcohol: 'occasional',
                    hepatitis: 'none',
                    notes: 'Healthy liver, normal enzyme levels'
                }
            }
        ]
    },
    {
        id: 3,
        name: 'Michael Chen',
        age: 42,
        blood: 'B+',
        contact: '+1 (555) 345-6789',
        status: 'active',
        urgency: 'medium',
        organs: [
            {
                organ: 'Kidney',
                status: 'available',
                urgency: 'medium',
                lastUpdated: '2024-02-16',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 78,
                    creatinine: 1.1,
                    proteinuria: 0.2,
                    bp: '128/82',
                    diabetes: 'no',
                    issues: 'none',
                    notes: 'Good kidney function, available for matching recipient'
                }
            },
            {
                organ: 'Liver',
                status: 'available',
                urgency: 'medium',
                lastUpdated: '2024-02-16',
                verifiedBy: 'Dr. Robert Wilson',
                medicalRecord: {
                    alt: 28,
                    ast: 32,
                    bilirubin: 0.9,
                    albumin: 4.1,
                    alcohol: 'never',
                    hepatitis: 'none',
                    notes: 'Liver is healthy and available'
                }
            }
        ]
    },
    {
        id: 4,
        name: 'Emma Wilson',
        age: 31,
        blood: 'AB+',
        contact: '+1 (555) 456-7890',
        status: 'active',
        urgency: 'low',
        organs: [
            {
                organ: 'Kidney',
                status: 'available',
                urgency: 'low',
                lastUpdated: '2024-02-13',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 92,
                    creatinine: 0.8,
                    proteinuria: 0.1,
                    bp: '112/70',
                    diabetes: 'no',
                    issues: 'none',
                    notes: 'Excellent kidney function, ideal donor'
                }
            },
            {
                organ: 'Liver',
                status: 'available',
                urgency: 'low',
                lastUpdated: '2024-02-12',
                verifiedBy: 'Dr. Michael Chen',
                medicalRecord: {
                    alt: 32,
                    ast: 30,
                    bilirubin: 0.9,
                    albumin: 4.0,
                    alcohol: 'never',
                    hepatitis: 'none',
                    notes: 'Normal liver enzymes, available for transplant'
                }
            }
        ]
    },
    {
        id: 5,
        name: 'David Brown',
        age: 45,
        blood: 'O-',
        contact: '+1 (555) 567-8901',
        status: 'urgent',
        urgency: 'high',
        organs: [
            {
                organ: 'Liver',
                status: 'urgent',
                urgency: 'high',
                lastUpdated: '2024-02-11',
                verifiedBy: 'Dr. Robert Wilson',
                medicalRecord: {
                    alt: 22,
                    ast: 24,
                    bilirubin: 0.7,
                    albumin: 4.5,
                    alcohol: 'never',
                    hepatitis: 'none',
                    notes: 'Excellent liver health, urgently needed for matching recipient'
                }
            },
            {
                organ: 'Pancreas',
                status: 'available',
                urgency: 'medium',
                lastUpdated: '2024-02-11',
                verifiedBy: 'Dr. Emily Brown',
                medicalRecord: {
                    glucose: 95,
                    hba1c: 5.2,
                    insulin: 'none',
                    duration: 0,
                    pancreatitis: 'no',
                    cpeptide: 1.2,
                    complications: 'None'
                }
            }
        ]
    },
    {
        id: 6,
        name: 'Lisa Garcia',
        age: 29,
        blood: 'A+',
        contact: '+1 (555) 678-9012',
        status: 'active',
        urgency: 'low',
        organs: [
            {
                organ: 'Cornea',
                status: 'available',
                urgency: 'low',
                lastUpdated: '2024-02-10',
                verifiedBy: 'Dr. James Taylor',
                medicalRecord: {
                    thickness: 535,
                    acuity: '20/20',
                    curvature: 43.0,
                    cellcount: 2950,
                    diseases: 'none',
                    lenses: 'soft',
                    history: 'Soft contact lens user, healthy corneas'
                }
            }
        ]
    },
    {
        id: 7,
        name: 'Robert Kim',
        age: 38,
        blood: 'B-',
        contact: '+1 (555) 789-0123',
        status: 'inactive',
        urgency: 'low',
        organs: [
            {
                organ: 'Kidney',
                status: 'not-available',
                urgency: 'low',
                lastUpdated: '2024-02-15',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 78,
                    creatinine: 1.1,
                    proteinuria: 0.2,
                    bp: '118/76',
                    diabetes: 'no',
                    issues: 'none',
                    notes: 'Good kidney function, temporarily unavailable'
                }
            },
            {
                organ: 'Pancreas',
                status: 'not-available',
                urgency: 'low',
                lastUpdated: '2024-02-15',
                verifiedBy: 'Dr. Emily Brown',
                medicalRecord: {
                    glucose: 88,
                    hba1c: 5.0,
                    insulin: 'none',
                    duration: 0,
                    pancreatitis: 'no',
                    cpeptide: 1.5,
                    complications: 'None'
                }
            }
        ]
    },
    {
        id: 8,
        name: 'Maria Rodriguez',
        age: 33,
        blood: 'O+',
        contact: '+1 (555) 890-1234',
        status: 'active',
        urgency: 'medium',
        organs: [
            {
                organ: 'Heart',
                status: 'available',
                urgency: 'medium',
                lastUpdated: '2024-02-09',
                verifiedBy: 'Dr. David Miller',
                medicalRecord: {
                    ef: 60,
                    bp: '115/75',
                    heart_rate: 72,
                    cholesterol: 180,
                    surgery: 'no',
                    family: 'no',
                    ecg: 'Normal sinus rhythm, healthy heart'
                }
            }
        ]
    },
    {
        id: 9,
        name: 'James Miller',
        age: 50,
        blood: 'A+',
        contact: '+1 (555) 901-2345',
        status: 'inactive',
        urgency: 'low',
        organs: [
            {
                organ: 'Lungs',
                status: 'not-available',
                urgency: 'low',
                lastUpdated: '2024-02-08',
                verifiedBy: 'Dr. Lisa Anderson',
                medicalRecord: {
                    fev1: 2.8,
                    fvc: 3.6,
                    ratio: 78,
                    oxygen: 95,
                    smoking: 'former',
                    packyears: 15,
                    history: 'Mild asthma, not available for transplant'
                }
            }
        ]
    },
    {
        id: 10,
        name: 'Jennifer Lee',
        age: 27,
        blood: 'AB-',
        contact: '+1 (555) 012-3456',
        status: 'active',
        urgency: 'high',
        organs: [
            {
                organ: 'Kidney',
                status: 'urgent',
                urgency: 'high',
                lastUpdated: '2024-02-07',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 88,
                    creatinine: 0.85,
                    proteinuria: 0.12,
                    bp: '110/68',
                    diabetes: 'no',
                    issues: 'none',
                    notes: 'Excellent candidate, urgently needed for matching recipient'
                }
            },
            {
                organ: 'Lungs',
                status: 'available',
                urgency: 'medium',
                lastUpdated: '2024-02-06',
                verifiedBy: 'Dr. Lisa Anderson',
                medicalRecord: {
                    fev1: 3.2,
                    fvc: 4.0,
                    ratio: 80,
                    oxygen: 98,
                    smoking: 'never',
                    packyears: 0,
                    history: 'No respiratory issues'
                }
            }
        ]
    },
    {
        id: 11,
        name: 'Thomas Anderson',
        age: 52,
        blood: 'A+',
        contact: '+1 (555) 456-7892',
        status: 'active',
        urgency: 'low',
        organs: [
            {
                organ: 'Kidney',
                status: 'donated',
                urgency: 'low',
                lastUpdated: '2024-02-19',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 86,
                    creatinine: 0.92,
                    proteinuria: 0.14,
                    bp: '120/78',
                    diabetes: 'no',
                    issues: 'none',
                    notes: 'Kidney successfully donated on 2024-02-19'
                }
            }
        ]
    }
];

const recipientsData = [
    {
        id: 101,
        name: 'Robert Brown',
        age: 55,
        blood: 'O+',
        contact: '+1 (555) 456-7890',
        status: 'urgent',
        urgency: 'high', // Overall urgency level for the recipient
        organs: [
            {
                organ: 'Kidney',
                status: 'urgent',
                urgency: 'high', // Urgency level for this organ
                lastUpdated: '2024-02-15',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 15,
                    creatinine: 6.5,
                    proteinuria: 2.5,
                    bp: '160/95',
                    diabetes: 'type2',
                    issues: 'stones',
                    notes: 'End stage renal disease, dialysis 3x/week'
                }
            }
        ]
    },
    {
        id: 102,
        name: 'Patricia Davis',
        age: 62,
        blood: 'A+',
        contact: '+1 (555) 567-8901',
        status: 'urgent',
        urgency: 'high',
        organs: [
            {
                organ: 'Heart',
                status: 'urgent',
                urgency: 'high',
                lastUpdated: '2024-02-14',
                verifiedBy: 'Dr. David Miller',
                medicalRecord: {
                    ef: 30,
                    bp: '145/90',
                    heart_rate: 88,
                    cholesterol: 220,
                    surgery: 'bypass',
                    family: 'father',
                    ecg: 'Left ventricular hypertrophy, awaiting transplant'
                }
            }
        ]
    },
    {
        id: 103,
        name: 'Thomas Wilson',
        age: 48,
        blood: 'B+',
        contact: '+1 (555) 678-9012',
        status: 'active',
        urgency: 'medium',
        organs: [
            {
                organ: 'Liver',
                status: 'waiting',
                urgency: 'medium',
                lastUpdated: '2024-02-13',
                verifiedBy: 'Dr. Robert Wilson',
                medicalRecord: {
                    alt: 95,
                    ast: 110,
                    bilirubin: 2.8,
                    albumin: 3.2,
                    alcohol: 'heavy',
                    hepatitis: 'hepatitis_c',
                    notes: 'Cirrhosis, MELD score 24'
                }
            },
            {
                organ: 'Kidney',
                status: 'waiting',
                urgency: 'medium',
                lastUpdated: '2024-02-13',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 35,
                    creatinine: 2.8,
                    proteinuria: 1.2,
                    bp: '150/90',
                    diabetes: 'type2',
                    issues: 'infection',
                    notes: 'Hepatorenal syndrome, stage 3 CKD'
                }
            }
        ]
    },
    {
        id: 104,
        name: 'Susan Martinez',
        age: 59,
        blood: 'O-',
        contact: '+1 (555) 789-0123',
        status: 'urgent',
        urgency: 'high',
        organs: [
            {
                organ: 'Kidney',
                status: 'urgent',
                urgency: 'high',
                lastUpdated: '2024-02-12',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 12,
                    creatinine: 7.2,
                    proteinuria: 3.0,
                    bp: '165/98',
                    diabetes: 'type1',
                    issues: 'other',
                    notes: 'Dialysis dependent, urgent need'
                }
            }
        ]
    },
    {
        id: 105,
        name: 'Charles Taylor',
        age: 65,
        blood: 'AB+',
        contact: '+1 (555) 890-1234',
        status: 'active',
        urgency: 'medium',
        organs: [
            {
                organ: 'Lungs',
                status: 'waiting',
                urgency: 'medium',
                lastUpdated: '2024-02-11',
                verifiedBy: 'Dr. Lisa Anderson',
                medicalRecord: {
                    fev1: 1.2,
                    fvc: 2.1,
                    ratio: 57,
                    oxygen: 88,
                    smoking: 'former',
                    packyears: 40,
                    history: 'COPD, oxygen dependent'
                }
            }
        ]
    },
    {
        id: 106,
        name: 'Karen Anderson',
        age: 52,
        blood: 'A-',
        contact: '+1 (555) 901-2345',
        status: 'urgent',
        urgency: 'high',
        organs: [
            {
                organ: 'Liver',
                status: 'urgent',
                urgency: 'high',
                lastUpdated: '2024-02-10',
                verifiedBy: 'Dr. Robert Wilson',
                medicalRecord: {
                    alt: 210,
                    ast: 185,
                    bilirubin: 4.2,
                    albumin: 2.8,
                    alcohol: 'regular',
                    hepatitis: 'hepatitis_b',
                    notes: 'Acute liver failure, high priority'
                }
            }
        ]
    },
    {
        id: 107,
        name: 'William Thomas',
        age: 47,
        blood: 'B-',
        contact: '+1 (555) 012-3456',
        status: 'active',
        urgency: 'medium',
        organs: [
            {
                organ: 'Kidney',
                status: 'waiting',
                urgency: 'medium',
                lastUpdated: '2024-02-09',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 28,
                    creatinine: 3.2,
                    proteinuria: 1.8,
                    bp: '142/88',
                    diabetes: 'type2',
                    issues: 'none',
                    notes: 'Stage 4 CKD, preparing for transplant'
                }
            },
            {
                organ: 'Pancreas',
                status: 'waiting',
                urgency: 'medium',
                lastUpdated: '2024-02-09',
                verifiedBy: 'Dr. Emily Brown',
                medicalRecord: {
                    glucose: 210,
                    hba1c: 8.5,
                    insulin: 'insulin',
                    duration: 15,
                    pancreatitis: 'no',
                    cpeptide: 0.3,
                    complications: 'Retinopathy, neuropathy'
                }
            }
        ]
    },
    {
        id: 108,
        name: 'Nancy Jackson',
        age: 61,
        blood: 'O+',
        contact: '+1 (555) 123-4567',
        status: 'urgent',
        urgency: 'high',
        organs: [
            {
                organ: 'Heart',
                status: 'urgent',
                urgency: 'high',
                lastUpdated: '2024-02-08',
                verifiedBy: 'Dr. David Miller',
                medicalRecord: {
                    ef: 25,
                    bp: '155/92',
                    heart_rate: 95,
                    cholesterol: 195,
                    surgery: 'no',
                    family: 'both',
                    ecg: 'Atrial fibrillation, class IV heart failure'
                }
            }
        ]
    },
    {
        id: 109,
        name: 'Daniel White',
        age: 54,
        blood: 'A+',
        contact: '+1 (555) 234-5678',
        status: 'inactive',
        urgency: 'low',
        organs: [
            {
                organ: 'Liver',
                status: 'waiting',
                urgency: 'low',
                lastUpdated: '2024-02-07',
                verifiedBy: 'Dr. Robert Wilson',
                medicalRecord: {
                    alt: 75,
                    ast: 82,
                    bilirubin: 2.1,
                    albumin: 3.5,
                    alcohol: 'occasional',
                    hepatitis: 'none',
                    notes: 'NASH cirrhosis, stable condition - temporarily inactive'
                }
            }
        ]
    },
    {
        id: 110,
        name: 'Barbara Harris',
        age: 58,
        blood: 'AB-',
        contact: '+1 (555) 345-6789',
        status: 'urgent',
        urgency: 'high',
        organs: [
            {
                organ: 'Kidney',
                status: 'urgent',
                urgency: 'high',
                lastUpdated: '2024-02-06',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 18,
                    creatinine: 5.8,
                    proteinuria: 2.2,
                    bp: '158/94',
                    diabetes: 'type2',
                    issues: 'none',
                    notes: 'Awaiting transplant, active on list'
                }
            },
            {
                organ: 'Cornea',
                status: 'urgent',
                urgency: 'high',
                lastUpdated: '2024-02-06',
                verifiedBy: 'Dr. James Taylor',
                medicalRecord: {
                    thickness: 480,
                    acuity: '20/200',
                    curvature: 38.5,
                    cellcount: 1800,
                    diseases: 'keratoconus',
                    lenses: 'rigid',
                    history: 'Corneal scarring, urgent need'
                }
            }
        ]
    },
    {
        id: 111,
        name: 'Margaret Thompson',
        age: 63,
        blood: 'A+',
        contact: '+1 (555) 456-7891',
        status: 'active',
        urgency: 'low',
        organs: [
            {
                organ: 'Kidney',
                status: 'received',
                urgency: 'low',
                lastUpdated: '2024-02-18',
                verifiedBy: 'Dr. Sarah Johnson',
                medicalRecord: {
                    eGFR: 65,
                    creatinine: 1.2,
                    proteinuria: 0.3,
                    bp: '128/82',
                    diabetes: 'type2',
                    issues: 'none',
                    notes: 'Successful kidney transplant on 2024-02-18, recovering well'
                }
            }
        ]
    },
    {
        id: 112,
        name: 'Richard Martinez',
        age: 57,
        blood: 'O+',
        contact: '+1 (555) 567-8922',
        status: 'active',
        urgency: 'low',
        organs: [
            {
                organ: 'Liver',
                status: 'received',
                urgency: 'low',
                lastUpdated: '2024-02-17',
                verifiedBy: 'Dr. Robert Wilson',
                medicalRecord: {
                    alt: 45,
                    ast: 38,
                    bilirubin: 1.2,
                    albumin: 3.8,
                    alcohol: 'former',
                    hepatitis: 'none',
                    notes: 'Liver transplant completed 2024-02-17, good graft function'
                }
            }
        ]
    }
];

// Log to confirm data is loaded
console.log("Hospital dashboard data loaded:", donorsData.length, "donors,", recipientsData.length, "recipients");
console.log("Person statuses: active, inactive, urgent");
console.log("Donor organ statuses: available, not-available, urgent, donated");
console.log("Recipient organ statuses: waiting, urgent, received");
console.log("Urgency levels: high, medium, low");
// Example for donor card generation
function generateDonorCard(donor) {
    return `
        <div class="donor-card" data-user-id="${donor.id}">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h6>${donor.name}</h6>
                    <span class="badge ${donor.status === 'Available' ? 'bg-success' : 'bg-warning'}">${donor.status}</span>
                </div>
                <p class="mb-1">ID: ${donor.id}</p>
                <p class="mb-1">Blood: ${donor.blood_type}</p>
                <p class="mb-1">Organ: ${donor.organ}</p>
                <button class="btn btn-sm btn-view mt-2" onclick="viewMedicalRecords('${donor.id}')">
                    <i class="fas fa-eye"></i> View Records
                </button>
            </div>
        </div>
    `;
}

// Example for recipient card generation
function generateRecipientCard(recipient) {
    return `
        <div class="recipient-card" data-user-id="${recipient.id}">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h6>${recipient.name}</h6>
                    <span class="badge ${recipient.status === 'Waiting' ? 'bg-warning' : 'bg-danger'}">${recipient.status}</span>
                </div>
                <p class="mb-1">ID: ${recipient.id}</p>
                <p class="mb-1">Blood: ${recipient.blood_type}</p>
                <p class="mb-1">Organ: ${recipient.organ}</p>
                <button class="btn btn-sm btn-view mt-2" onclick="viewMedicalRecords('${recipient.id}')">
                    <i class="fas fa-eye"></i> View Records
                </button>
            </div>
        </div>
    `;
}