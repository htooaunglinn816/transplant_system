// Centralized hospital data for the entire system
const hospitalDatabase = [
    {
        id: 1,
        code: "HOSP-001",
        name: "City General Hospital",
        address: "123 Medical Blvd, Cityville, ST 12345",
        phone: "(555) 123-4567",
        email: "transplant@citygeneral.org",
        specialties: "Heart, Kidney, Liver",
        location: "New York, NY",
        transplants: 48,
        donors: 127,
        recipients: 89,
        successRate: 94,
        status: "Active",
        established: "2015",
        beds: 450,
        transplantTeam: 28,
        contactPerson: "Dr. Sarah Johnson",
        contactEmail: "s.johnson@citygeneral.org",
        contactPhone: "(555) 123-4568",
        website: "https://www.citygeneral.org",
        adminName: "Michael Thompson",
        adminEmail: "m.thompson@citygeneral.org",
        adminPhone: "(555) 123-4569"
    },
    {
        id: 2,
        code: "HOSP-002",
        name: "University Medical Center",
        address: "456 Health Sciences Dr, University Town, ST 67890",
        phone: "(555) 234-5678",
        email: "organ.transplant@umc.edu",
        specialties: "Kidney, Pancreas, Cornea",
        location: "Los Angeles, CA",
        transplants: 62,
        donors: 156,
        recipients: 112,
        successRate: 97,
        status: "Active",
        established: "2010",
        beds: 620,
        transplantTeam: 35,
        contactPerson: "Dr. Michael Chen",
        contactEmail: "m.chen@umc.edu",
        contactPhone: "(555) 234-5679",
        website: "https://www.umc.edu",
        adminName: "Jennifer Rodriguez",
        adminEmail: "j.rodriguez@umc.edu",
        adminPhone: "(555) 234-5680"
    },
    {
        id: 3,
        code: "HOSP-003",
        name: "Hope Regional Hospital",
        address: "789 Hope Ave, Regional City, ST 11223",
        phone: "(555) 345-6789",
        email: "transplant@hoperegional.org",
        specialties: "Heart, Lungs, Liver",
        location: "Chicago, IL",
        transplants: 32,
        donors: 89,
        recipients: 45,
        successRate: 91,
        status: "Active",
        established: "2018",
        beds: 320,
        transplantTeam: 22,
        contactPerson: "Dr. Emily Rodriguez",
        contactEmail: "e.rodriguez@hoperegional.org",
        contactPhone: "(555) 345-6790",
        website: "https://www.hoperegional.org",
        adminName: "Robert Wilson",
        adminEmail: "r.wilson@hoperegional.org",
        adminPhone: "(555) 345-6791"
    },
    {
        id: 4,
        code: "HOSP-004",
        name: "LifeCare Transplant Institute",
        address: "101 Transplant Way, Med City, ST 44556",
        phone: "(555) 456-7890",
        email: "info@lifecare-transplant.org",
        specialties: "All Organs",
        location: "Houston, TX",
        transplants: 87,
        donors: 234,
        recipients: 156,
        successRate: 96,
        status: "Active",
        established: "2008",
        beds: 550,
        transplantTeam: 42,
        contactPerson: "Dr. Robert Williams",
        contactEmail: "r.williams@lifecare.org",
        contactPhone: "(555) 456-7891",
        website: "https://www.lifecare-transplant.org",
        adminName: "Sarah Chen",
        adminEmail: "s.chen@lifecare.org",
        adminPhone: "(555) 456-7892"
    },
    {
        id: 5,
        code: "HOSP-005",
        name: "Community Health Center",
        address: "202 Wellness St, Community Ville, ST 77889",
        phone: "(555) 567-8901",
        email: "transplant.department@communityhealth.org",
        specialties: "Kidney, Cornea",
        location: "Miami, FL",
        transplants: 25,
        donors: 67,
        recipients: 42,
        successRate: 89,
        status: "Active",
        established: "2020",
        beds: 280,
        transplantTeam: 18,
        contactPerson: "Dr. Amanda Garcia",
        contactEmail: "a.garcia@communityhealth.org",
        contactPhone: "(555) 567-8902",
        website: "https://www.communityhealth.org",
        adminName: "David Martinez",
        adminEmail: "d.martinez@communityhealth.org",
        adminPhone: "(555) 567-8903"
    },
    {
        id: 6,
        code: "HOSP-006",
        name: "Advanced Surgical Hospital",
        address: "303 Innovation Dr, Tech City, ST 99001",
        phone: "(555) 678-9012",
        email: "surgery.transplant@advancedsurgical.org",
        specialties: "Liver, Pancreas, Lungs",
        location: "San Francisco, CA",
        transplants: 41,
        donors: 112,
        recipients: 78,
        successRate: 93,
        status: "Active",
        established: "2016",
        beds: 380,
        transplantTeam: 26,
        contactPerson: "Dr. David Kim",
        contactEmail: "d.kim@advancedsurgical.org",
        contactPhone: "(555) 678-9013",
        website: "https://www.advancedsurgical.org",
        adminName: "Lisa Anderson",
        adminEmail: "l.anderson@advancedsurgical.org",
        adminPhone: "(555) 678-9014"
    }
];

// ============== ORGAN TRANSPLANT DATA ==============
// Centralized organ data for the entire system
const organDatabase = [
    { 
        id: 1,
        name: "Heart", 
        icon: "fas fa-heart", 
        rate: 88, 
        color: "#00bcd4", 
        transplantCount: 1245,
        description: "5-year patient survival rate",
        waitingList: 342
    },
    { 
        id: 2,
        name: "Kidney", 
        icon: "fas fa-filter", 
        rate: 92, 
        color: "#26c6da", 
        transplantCount: 5321,
        description: "5-year patient survival rate",
        waitingList: 1256
    },
    { 
        id: 3,
        name: "Liver", 
        icon: "fas fa-leaf", 
        rate: 85, 
        color: "#4dd0e1", 
        transplantCount: 2876,
        description: "5-year patient survival rate",
        waitingList: 567
    },
    { 
        id: 4,
        name: "Pancreas", 
        icon: "fas fa-seedling", 
        rate: 78, 
        color: "#0ea5e9", 
        transplantCount: 843,
        description: "5-year patient survival rate",
        waitingList: 123
    },
    { 
        id: 5,
        name: "Cornea", 
        icon: "fas fa-eye", 
        rate: 95, 
        color: "#80deea", 
        transplantCount: 6210,
        description: "5-year patient survival rate",
        waitingList: 789
    },
    { 
        id: 6,
        name: "Lungs", 
        icon: "fas fa-lungs", 
        rate: 82, 
        color: "#b2ebf2", 
        transplantCount: 956,
        description: "5-year patient survival rate",
        waitingList: 234
    }
];

// Organ types for transplant specialties
const organTypes = ["Liver", "Pancreas", "Heart", "Cornea", "Lungs", "Kidney"];

// Recent matches data (last 30 days)
const recentMatchesData = [
    {
        id: "M-2024-015",
        donorName: "John Davis",
        recipientName: "Sarah Miller",
        organ: "Kidney",
        status: "Confirmed",
        matchDate: "2024-01-15",
        hospital: "City General Hospital",
        priority: "Normal"
    },
    {
        id: "M-2024-014",
        donorName: "Emily Roberts",
        recipientName: "Michael Thompson",
        organ: "Liver",
        status: "Pending",
        matchDate: "2024-01-14",
        hospital: "University Medical Center",
        priority: "Normal"
    },
    {
        id: "M-2024-013",
        donorName: "Robert King",
        recipientName: "Anna Lewis",
        organ: "Heart",
        status: "Urgent",
        matchDate: "2024-01-13",
        hospital: "LifeCare Transplant Institute",
        priority: "High"
    },
    {
        id: "M-2024-012",
        donorName: "Maria Garcia",
        recipientName: "James Wilson",
        organ: "Lungs",
        status: "In Progress",
        matchDate: "2024-01-12",
        hospital: "Hope Regional Hospital",
        priority: "High"
    },
    {
        id: "M-2024-011",
        donorName: "Thomas Chen",
        recipientName: "Patricia Brown",
        organ: "Pancreas",
        status: "Confirmed",
        matchDate: "2024-01-11",
        hospital: "Advanced Surgical Hospital",
        priority: "Normal"
    },
    {
        id: "M-2024-010",
        donorName: "Jennifer Lee",
        recipientName: "Richard Taylor",
        organ: "Cornea",
        status: "Completed",
        matchDate: "2024-01-10",
        hospital: "Community Health Center",
        priority: "Normal"
    }
];

// Calculate statistics
function calculateStatistics() {
    const totalHospitals = hospitalDatabase.length;
    const totalTransplants = hospitalDatabase.reduce((sum, h) => sum + h.transplants, 0);
    const totalDonors = hospitalDatabase.reduce((sum, h) => sum + h.donors, 0);
    const totalRecipients = hospitalDatabase.reduce((sum, h) => sum + h.recipients, 0);
    const averageSuccessRate = Math.round(hospitalDatabase.reduce((sum, h) => sum + h.successRate, 0) / hospitalDatabase.length);
    
    // Calculate organ statistics
    const totalOrganTransplants = organDatabase.reduce((sum, o) => sum + o.transplantCount, 0);
    const averageOrganSuccessRate = Math.round(organDatabase.reduce((sum, o) => sum + o.rate, 0) / organDatabase.length);
    
    // Calculate monthly statistics (approximately 10-15% of total)
    const monthlyTransplants = Math.floor(totalTransplants * 0.12);
    const monthlyDonors = Math.floor(totalDonors * 0.15);
    const monthlyRecipients = Math.floor(totalRecipients * 0.13);
    const activeDoctors = hospitalDatabase.reduce((sum, h) => sum + h.transplantTeam, 0);
    
    return {
        totalHospitals,
        totalTransplants,
        totalDonors,
        totalRecipients,
        averageSuccessRate,
        monthlyTransplants,
        monthlyDonors,
        monthlyRecipients,
        activeDoctors,
        totalOrganTransplants,
        averageOrganSuccessRate
    };
}

// Hospital statistics for dashboard
const hospitalStatistics = calculateStatistics();

// Function to get hospital by ID
function getHospitalById(id) {
    return hospitalDatabase.find(hospital => hospital.id === id);
}

// Function to get all hospitals
function getAllHospitals() {
    return hospitalDatabase;
}

// ============== ORGAN FUNCTIONS ==============
// Function to get all organs
function getAllOrgans() {
    return organDatabase;
}

// Function to get organ by ID
function getOrganById(id) {
    return organDatabase.find(organ => organ.id === id);
}

// Function to get organ types
function getOrganTypes() {
    return organTypes;
}

// Function to get organ statistics
function getOrganStatistics() {
    return {
        totalTransplants: organDatabase.reduce((sum, o) => sum + o.transplantCount, 0),
        averageSuccessRate: Math.round(organDatabase.reduce((sum, o) => sum + o.rate, 0) / organDatabase.length),
        totalWaiting: organDatabase.reduce((sum, o) => sum + o.waitingList, 0),
        organCount: organDatabase.length
    };
}

// Function to get recent matches (last 30 days)
function getRecentMatches(limit = 8) {
    return recentMatchesData.slice(0, limit);
}

// Function to add new hospital
function addHospital(hospitalData) {
    const newId = hospitalDatabase.length > 0 ? Math.max(...hospitalDatabase.map(h => h.id)) + 1 : 1;
    const newHospital = {
        id: newId,
        code: `HOSP-${String(newId).padStart(3, '0')}`,
        ...hospitalData,
        transplants: Math.floor(Math.random() * 50),
        donors: Math.floor(Math.random() * 150),
        recipients: Math.floor(Math.random() * 100),
        successRate: 85 + Math.floor(Math.random() * 15),
        status: "Active",
        established: new Date().getFullYear().toString(),
        beds: 200 + Math.floor(Math.random() * 500),
        transplantTeam: 10 + Math.floor(Math.random() * 40),
        contactPerson: hospitalData.contactPerson || `Dr. ${hospitalData.name.split(' ')[0]} Director`,
        contactEmail: hospitalData.contactEmail || `director@${hospitalData.email.split('@')[1]}`,
        contactPhone: hospitalData.contactPhone || hospitalData.phone || '(555) 000-0000',
        website: hospitalData.website || `https://www.${hospitalData.name.toLowerCase().replace(/ /g, '')}.org`,
        adminName: hospitalData.adminName || `Admin ${newId}`,
        adminEmail: hospitalData.adminEmail || `admin${newId}@hospital.org`,
        adminPhone: hospitalData.adminPhone || '(555) 000-0000'
    };
    hospitalDatabase.push(newHospital);
    
    // Update statistics
    Object.assign(hospitalStatistics, calculateStatistics());
    return newHospital;
}

// Function to delete hospital
function deleteHospital(id) {
    const index = hospitalDatabase.findIndex(hospital => hospital.id === id);
    if (index !== -1) {
        const deleted = hospitalDatabase.splice(index, 1)[0];
        // Update statistics
        Object.assign(hospitalStatistics, calculateStatistics());
        return deleted;
    }
    return null;
}

// Function to get hospital statistics for dashboard
function getHospitalStatistics() {
    return hospitalStatistics;
}

// Function to add a recent match (for testing)
function addRecentMatch(matchData) {
    const newMatch = {
        ...matchData,
        id: `M-2024-${String(recentMatchesData.length + 1).padStart(3, '0')}`,
        matchDate: new Date().toISOString().split('T')[0]
    };
    recentMatchesData.unshift(newMatch);
    return newMatch;
}