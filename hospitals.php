<?php
$pageTitle = 'Hospitals | LifeSync Transplant System';
$currentPage = 'hospitals';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Hospitals Page -->
<section class="section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="text-center mb-3 text-gradient">Partner Hospitals</h2>
                <p class="text-center mb-5" style="font-size: 1.1rem; color: var(--gray-600);">Our network of leading transplant centers across the region</p>
            </div>
        </div>
        
        <div class="row" id="hospitalsContainer">
            <!-- Hospital cards will be dynamically inserted here -->
        </div>
    </div>
</section>

<script>
// Hospital data from original code
const hospitalData = [
    {
        name: "City General Hospital",
        address: "123 Medical Blvd, Cityville, ST 12345",
        phone: "(555) 123-4567",
        email: "transplant@citygeneral.org",
        specialties: "Heart, Kidney, Liver"
    },
    {
        name: "University Medical Center",
        address: "456 Health Sciences Dr, University Town, ST 67890",
        phone: "(555) 234-5678",
        email: "organ.transplant@umc.edu",
        specialties: "Kidney, Pancreas, Cornea"
    },
    {
        name: "Hope Regional Hospital",
        address: "789 Hope Ave, Regional City, ST 11223",
        phone: "(555) 345-6789",
        email: "transplant@hoperegional.org",
        specialties: "Heart, Lungs, Liver"
    },
    {
        name: "LifeCare Transplant Institute",
        address: "101 Transplant Way, Med City, ST 44556",
        phone: "(555) 456-7890",
        email: "info@lifecare-transplant.org",
        specialties: "All Organs"
    },
    {
        name: "Community Health Center",
        address: "202 Wellness St, Community Ville, ST 77889",
        phone: "(555) 567-8901",
        email: "transplant.department@communityhealth.org",
        specialties: "Kidney, Cornea"
    },
    {
        name: "Advanced Surgical Hospital",
        address: "303 Innovation Dr, Tech City, ST 99001",
        phone: "(555) 678-9012",
        email: "surgery.transplant@advancedsurgical.org",
        specialties: "Liver, Pancreas, Lungs"
    }
];

// Hospitals page specific JavaScript
document.addEventListener('DOMContentLoaded', function() {
    generateHospitalCards();
});

function generateHospitalCards() {
    const container = document.getElementById('hospitalsContainer');
    container.innerHTML = '';
    
    hospitalData.forEach(hospital => {
        const card = `
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card hospital-card h-100">
                <div class="card-header">
                    <div class="hospital-header">
                        <i class="fas fa-hospital hospital-icon"></i>
                        <h5 class="mb-0 fw-bold" style="color: var(--gray-900);">${hospital.name}</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="hospital-contact-info">
                        <div class="contact-item d-flex mb-3">
                            <i class="fas fa-map-marker-alt mt-1"></i>
                            <div>
                                <strong style="color: var(--gray-800);">Address:</strong><br>
                                <span style="color: var(--gray-700);">${hospital.address}</span>
                            </div>
                        </div>
                        <div class="contact-item d-flex mb-3">
                            <i class="fas fa-phone mt-1"></i>
                            <div>
                                <strong style="color: var(--gray-800);">Phone:</strong><br>
                                <span style="color: var(--gray-700);">${hospital.phone}</span>
                            </div>
                        </div>
                        <div class="contact-item d-flex mb-3">
                            <i class="fas fa-envelope mt-1"></i>
                            <div>
                                <strong style="color: var(--gray-800);">Email:</strong><br>
                                <span style="color: var(--gray-700);">${hospital.email}</span>
                            </div>
                        </div>
                        <div class="contact-item d-flex mb-3">
                            <i class="fas fa-stethoscope mt-1"></i>
                            <div>
                                <strong style="color: var(--gray-800);">Transplant Specialties:</strong><br>
                                <span style="color: var(--gray-700);">${hospital.specialties}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;
        
        container.innerHTML += card;
    });
}
</script>

<?php include 'includes/footer.php'; ?>