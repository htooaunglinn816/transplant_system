<?php
require_once 'includes/session.php';
requireTransplantUser();

$pageTitle = 'Donor Registration | Transplant User';
$currentPage = 'donor_registration';

// Check if already registered
$isDonor = $_SESSION['is_donor'] ?? false;
$isRecipient = $_SESSION['is_recipient'] ?? false;
$registrationStatus = $_SESSION['registration_status'] ?? 'not_registered';
$isVerified = $_SESSION['is_verified'] ?? false;
$isMatched = $_SESSION['is_matched'] ?? false;

// If user is already a recipient, redirect
if ($isRecipient) {
    header('Location: user_dashboard.php');
    exit();
}

$viewMode = isset($_GET['view']) && $_GET['view'] == 'status';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="section">
    <div class="container">
        <!-- <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-3 text-gradient">
                    <i class="fas fa-hand-holding-heart me-2"></i>
                    <?php echo $viewMode ? 'Donor Registration Status' : 'Organ Donor Registration'; ?>
                </h2>
                <p class="text-muted">
                    <?php echo $viewMode 
                        ? 'View your donor registration status and details' 
                        : 'Register as an organ donor to save lives'; 
                    ?>
                </p>
            </div>
        </div> -->
        
        <?php if ($viewMode && $isDonor): ?>
            <!-- View Registration Status -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg" style="border-radius: 1.25rem;">
                        <div class="card-header bg-success text-white py-3" style="border-radius: 1.25rem 1.25rem 0 0;">
                            <h4 class="mb-0">
                                <i class="fas fa-clipboard-check me-2"></i>
                                Donor Registration Details
                            </h4>
                        </div>
                        <div class="card-body p-4">
                            <!-- Registration Status -->
                            <div class="alert <?php 
                                echo ($registrationStatus == 'approved') ? 'alert-success' : 
                                     (($registrationStatus == 'pending') ? 'alert-warning' : 'alert-danger'); 
                            ?> mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas <?php 
                                        echo ($registrationStatus == 'approved') ? 'fa-check-circle' : 
                                             (($registrationStatus == 'pending') ? 'fa-clock' : 'fa-times-circle'); 
                                    ?> fa-2x me-3"></i>
                                    <div>
                                        <h5 class="mb-1">
                                            Registration Status: <?php echo ucfirst($registrationStatus); ?>
                                            <?php if ($isMatched): ?>
                                                <span class="badge bg-danger ms-2">MATCHED</span>
                                            <?php endif; ?>
                                        </h5>
                                        <p class="mb-0">
                                            <?php if ($registrationStatus == 'pending'): ?>
                                                Your application is under review by the hospital.
                                            <?php elseif ($registrationStatus == 'approved'): ?>
                                                You are an approved organ donor in our system.
                                                <?php if ($isVerified): ?>
                                                    <br><span class="badge bg-info mt-1">MEDICAL RECORDS VERIFIED</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                Your registration has been rejected.
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Donor Details -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-info-circle me-2 text-primary"></i>Registration Information</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>Registration Date:</span>
                                            <strong>Feb 15, 2024</strong>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>Donor ID:</span>
                                            <strong>DNR-<?php echo date('Y'); ?>-<?php echo rand(10000, 99999); ?></strong>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>Assigned Hospital:</span>
                                            <strong>City General Hospital</strong>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>Priority Level:</span>
                                            <span class="badge <?php 
                                                echo ($isMatched) ? 'bg-danger' : 
                                                     (($isVerified) ? 'bg-success' : 'bg-warning'); 
                                            ?>">
                                                <?php echo ($isMatched) ? 'High' : (($isVerified) ? 'Medium' : 'Low'); ?>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5><i class="fas fa-heartbeat me-2 text-primary"></i>Donation Details</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Organs Registered:</strong><br>
                                            <?php
                                            $selectedOrgans = ['Kidney', 'Liver', 'Cornea']; // Simulated selected organs
                                            foreach ($selectedOrgans as $organ): ?>
                                                <span class="badge bg-success me-1 mb-1"><?php echo $organ; ?></span>
                                            <?php endforeach; ?>
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Donation Type:</strong> Living Donation
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Medical Status:</strong>
                                            <?php if ($isVerified): ?>
                                                <span class="badge bg-success">Verified</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Pending Verification</span>
                                            <?php endif; ?>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            
                            <?php if ($isVerified): ?>
                                <!-- Medical Records Section -->
                                <div class="mb-4">
                                    <h5 class="mb-3" style="color: var(--primary-blue);">
                                        <i class="fas fa-file-medical me-2"></i>Hospital Medical Records
                                    </h5>
                                    <div class="card" style="border: 2px solid var(--icy-blue-200);">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Verified Medical Records (Added by Hospital)</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="list-group">
                                                <div class="list-group-item">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <i class="fas fa-file-pdf text-danger me-2"></i>
                                                            <strong>Blood Test Results</strong>
                                                            <small class="d-block text-muted">Added: Feb 15, 2024 | Verified by: Dr. Sarah Johnson</small>
                                                        </div>
                                                        <button class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="list-group-item">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <i class="fas fa-file-image text-success me-2"></i>
                                                            <strong>MRI Scan Report</strong>
                                                            <small class="d-block text-muted">Added: Jan 30, 2024 | Verified by: Dr. Michael Chen</small>
                                                        </div>
                                                        <button class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($isMatched): ?>
                                <!-- Match Information -->
                                <div class="mb-4">
                                    <div class="alert alert-danger">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-heartbeat fa-2x me-3"></i>
                                            <div>
                                                <h5 class="mb-1"><i class="fas fa-exclamation-triangle me-2"></i>Match Found!</h5>
                                                <p class="mb-0">You have been matched with a compatible recipient. The hospital will contact you shortly.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Delete Registration Section -->
                            <div class="mt-4 pt-3 border-top">
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Delete Registration</h6>
                                    <p class="mb-2">
                                        <?php if ($isMatched): ?>
                                            <span class="text-danger">
                                                <i class="fas fa-ban me-1"></i>
                                                Cannot delete registration - You have been matched with a recipient!
                                            </span>
                                            <small class="d-block text-muted mt-1">
                                                Contact the hospital if you need assistance.
                                            </small>
                                        <?php else: ?>
                                            You can delete your donor registration. This will remove:
                                            <ul class="mb-2 mt-2">
                                                <li>Your donor registration</li>
                                                <li>All medical records</li>
                                                <li>Hospital verification status</li>
                                            </ul>
                                            After deletion, you can register again as donor or recipient.
                                        <?php endif; ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="user_dashboard.php" class="btn btn-outline-primary">
                                            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                                        </a>
                                        <?php if (!$isMatched): ?>
                                            <button type="button" class="btn btn-danger" onclick="deleteDonorRegistration()">
                                                <i class="fas fa-trash me-1"></i> Delete Registration
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php elseif ($isDonor): ?>
            <!-- Already Registered - Redirect to Status View -->
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg text-center" style="border-radius: 1.25rem;">
                        <div class="card-body p-5">
                            <i class="fas fa-hand-holding-heart mb-4" style="font-size: 4rem; color: var(--success-green);"></i>
                            <h3 class="mb-3">Already Registered as Donor</h3>
                            <p class="text-muted mb-4">
                                You are already registered as an organ donor in our system.
                                You cannot register as a recipient while being a donor.
                            </p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="donor_registration.php?view=status" class="btn btn-success">
                                    <i class="fas fa-eye me-2"></i> View Registration Status
                                </a>
                                <a href="user_dashboard.php" class="btn btn-outline-primary">
                                    <i class="fas fa-tachometer-alt me-2"></i> Go to Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Donor Registration Form -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg" style="border-radius: 1.25rem;">
                        <div class="card-header bg-success text-white py-3" style="border-radius: 1.25rem 1.25rem 0 0;">
                            <h4 class="mb-0">
                                <i class="fas fa-hand-holding-heart me-2"></i>
                                Organ Donor Registration
                            </h4>
                        </div>
                        <div class="card-body p-4">
                            <div class="alert alert-info mb-4">
                                <i class="fas fa-info-circle me-2"></i>
                                By registering as an organ donor, you agree to donate your organs to save lives. 
                                You can only register as either a donor OR a recipient.
                            </div>
                            
                            <!-- User Information (Read-only) -->
                            <div class="card mb-4" style="border: 2px solid var(--icy-blue-200);">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-user me-2"></i>Your Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['user_full_name'] ?? 'User One'); ?></p>
                                            <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email'] ?? 'test@gmail.com'); ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Blood Type:</strong> A+</p>
                                            <p class="mb-0"><strong>Date of Birth:</strong> 1990-01-01</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <form id="donorRegistrationForm">
                                <!-- Organs to Donate -->
                                <div class="mb-4">
                                    <h5 class="mb-3" style="color: var(--primary-blue);">
                                        <i class="fas fa-heartbeat me-2"></i>Select Organs to Donate
                                    </h5>
                                    <p class="text-muted mb-3">Select one or more organs you are willing to donate:</p>
                                    <div class="row">
                                        <?php
                                        $organs = [
                                            'Kidney' => ['icon' => 'fas fa-kidneys', 'desc' => 'One or both kidneys'],
                                            'Liver' => ['icon' => 'fas fa-liver', 'desc' => 'Liver lobe'], 
                                            'Heart' => ['icon' => 'fas fa-heart', 'desc' => 'Heart'],
                                            'Lungs' => ['icon' => 'fas fa-lungs', 'desc' => 'One or both lungs'],
                                            'Pancreas' => ['icon' => 'fas fa-bacon', 'desc' => 'Pancreas'],
                                            'Cornea' => ['icon' => 'fas fa-eye', 'desc' => 'Corneas']
                                        ];
                                        ?>
                                        <?php foreach ($organs as $organ => $details): ?>
                                            <div class="col-md-4 mb-3">
                                                <div class="form-check card-organ">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="organs[]" value="<?php echo strtolower($organ); ?>" 
                                                           id="organ_<?php echo strtolower($organ); ?>">
                                                    <label class="form-check-label w-100" for="organ_<?php echo strtolower($organ); ?>">
                                                        <div class="card text-center h-100">
                                                            <div class="card-body">
                                                                <i class="<?php echo $details['icon']; ?> mb-2" style="font-size: 2rem; color: var(--success-green);"></i>
                                                                <h6 class="mb-1"><?php echo $organ; ?></h6>
                                                                <small class="text-muted"><?php echo $details['desc']; ?></small>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                
                                <!-- Hospital Selection -->
                                <div class="mb-4">
                                    <h5 class="mb-3" style="color: var(--primary-blue);">
                                        <i class="fas fa-hospital me-2"></i>Select Hospital
                                    </h5>
                                    <p class="text-muted mb-3">Select the hospital where you have medical records:</p>
                                    <div class="mb-3">
                                        <select class="form-control" id="hospitalSelect" required 
                                                style="border-radius: 0.75rem; border: 2px solid var(--icy-blue-200);">
                                            <option value="">Select a hospital</option>
                                            <option value="1">City General Hospital</option>
                                            <option value="2">Metro Medical Center</option>
                                            <option value="3">Grand Hantha Hospital</option>
                                        </select>
                                    </div>
                                    <div id="hospitalInfo" class="mt-3" style="display: none;">
                                        <div class="card" style="border: 2px solid var(--icy-blue-200);">
                                            <div class="card-body">
                                                <h6 id="hospitalName"></h6>
                                                <p class="text-muted mb-1" id="hospitalAddress"></p>
                                                <small class="text-muted" id="hospitalContact"></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Consent -->
                                <div class="mb-4">
                                    <h5 class="mb-3" style="color: var(--primary-blue);">
                                        <i class="fas fa-file-signature me-2"></i>Consent & Agreement
                                    </h5>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="consent_donation" required>
                                        <label class="form-check-label" for="consent_donation">
                                            I voluntarily consent to donate my organs for transplantation
                                        </label>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="consent_medical" required>
                                        <label class="form-check-label" for="consent_medical">
                                            I authorize the selected hospital to access my medical records
                                        </label>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="consent_hospital" required>
                                        <label class="form-check-label" for="consent_hospital">
                                            I agree that the hospital will add my medical records to the system
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Submit Button -->
                                <div class="text-center">
                                    <button type="submit" class="btn btn-success btn-lg px-5">
                                        <i class="fas fa-paper-plane me-2"></i> Submit Registration
                                    </button>
                                    <p class="text-muted mt-2 small">
                                        After submission, you cannot register as a recipient. 
                                        The hospital will review your application and add your medical records.
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Hospital data
    const hospitals = {
        1: {
            name: "City General Hospital",
            address: "123 Medical Center Drive, City, State 12345",
            contact: "(123) 456-7890",
            transplantSpecialty: "Kidney, Liver, Heart Transplants"
        },
        2: {
            name: "Metro Medical Center",
            address: "456 Health Avenue, Metro City, State 67890",
            contact: "(234) 567-8901",
            transplantSpecialty: "Multi-Organ Transplants"
        },
        3: {
            name: "Grand Hantha Hospital",
            address: "789 Care Boulevard, Hantha City, State 11223",
            contact: "(345) 678-9012",
            transplantSpecialty: "Cornea, Pancreas Transplants"
        }
    };
    
    // Show hospital info when selected
    document.getElementById('hospitalSelect').addEventListener('change', function() {
        const hospitalId = this.value;
        const infoDiv = document.getElementById('hospitalInfo');
        
        if (hospitalId && hospitals[hospitalId]) {
            const hospital = hospitals[hospitalId];
            document.getElementById('hospitalName').innerHTML = `
                ${hospital.name}<br>
                <small class="text-muted">Specializes in: ${hospital.transplantSpecialty}</small>
            `;
            document.getElementById('hospitalAddress').textContent = hospital.address;
            document.getElementById('hospitalContact').textContent = `Contact: ${hospital.contact}`;
            infoDiv.style.display = 'block';
        } else {
            infoDiv.style.display = 'none';
        }
    });
    
    // Card selection styling
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.card-organ').forEach(card => {
            card.addEventListener('click', function() {
                const checkbox = this.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                    this.classList.toggle('selected-organ', checkbox.checked);
                }
            });
        });
    });
    
    // Form submission
    document.getElementById('donorRegistrationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate at least one organ selected
        const organCheckboxes = document.querySelectorAll('input[name="organs[]"]:checked');
        if (organCheckboxes.length === 0) {
            alert('Please select at least one organ to donate.');
            return;
        }
        
        // Get hospital
        const hospitalSelect = document.getElementById('hospitalSelect');
        if (!hospitalSelect.value) {
            alert('Please select a hospital.');
            return;
        }
        
        const selectedOrgans = Array.from(organCheckboxes).map(cb => {
            const label = cb.parentElement.querySelector('.card-body h6').textContent;
            return label;
        });
        
        const hospitalName = hospitals[hospitalSelect.value].name;
        
        // Show confirmation
        if (confirm(`Submit your donor registration?\n\nOrgans: ${selectedOrgans.join(', ')}\nHospital: ${hospitalName}\n\nAfter submission:\n• You cannot register as a recipient\n• Hospital will review and add medical records\n• You can delete registration if not matched`)) {
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
            submitBtn.disabled = true;
            
            // Submit to PHP handler
            const formData = new FormData();
            formData.append('action', 'register_donor');
            formData.append('organs', JSON.stringify(selectedOrgans));
            formData.append('hospital', hospitalName);
            
            fetch('register_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Also update session storage for demo
                    sessionStorage.setItem('user_is_donor', 'true');
                    sessionStorage.setItem('user_is_recipient', 'false');
                    sessionStorage.setItem('donor_organs', selectedOrgans.join(', '));
                    sessionStorage.setItem('donor_hospital', hospitalName);
                    sessionStorage.setItem('registration_status', 'pending');
                    sessionStorage.setItem('is_verified', 'false');
                    sessionStorage.setItem('is_matched', 'false');
                    
                    alert('Registration submitted successfully! The hospital will review your application and add your medical records.');
                    window.location.href = data.redirect;
                }
            })
            .catch(error => {
                alert('Error submitting registration. Please try again.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        }
    });
    
    // Delete donor registration
    function deleteDonorRegistration() {
        const isMatched = <?php echo ($_SESSION['is_matched'] ?? false) ? 'true' : 'false'; ?>;
        
        if (isMatched) {
            alert('Cannot delete registration! You have been matched with a recipient. Please contact the hospital for assistance.');
            return;
        }
        
        if (confirm('Are you sure you want to delete your donor registration? This will:\n\n• Remove your donor registration\n• Delete all medical records\n• Remove hospital verification\n• Allow you to register again\n\nThis action cannot be undone.')) {
            // Show loading
            const btn = event.target;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Deleting...';
            btn.disabled = true;
            
            // Submit to PHP handler
            const formData = new FormData();
            formData.append('action', 'delete_registration');
            
            fetch('register_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Also clear session storage
                    sessionStorage.removeItem('user_is_donor');
                    sessionStorage.removeItem('user_is_recipient');
                    sessionStorage.removeItem('donor_organs');
                    sessionStorage.removeItem('recipient_organs');
                    sessionStorage.removeItem('donor_hospital');
                    sessionStorage.removeItem('recipient_hospital');
                    sessionStorage.removeItem('registration_status');
                    sessionStorage.removeItem('is_verified');
                    sessionStorage.removeItem('is_matched');
                    sessionStorage.removeItem('medical_records');
                    
                    alert('Donor registration deleted successfully! You can now register as donor or recipient again.');
                    window.location.href = data.redirect;
                }
            })
            .catch(error => {
                alert('Error deleting registration. Please try again.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        }
    }
</script>

<style>
    .card-organ .card {
        transition: all 0.3s ease;
        border: 2px solid var(--icy-blue-200);
        cursor: pointer;
        height: 100%;
    }
    
    .selected-organ .card {
        border-color: var(--success-green);
        background-color: rgba(25, 135, 84, 0.05);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.1);
    }
    
    .form-check-input {
        cursor: pointer;
    }
    
    .badge {
        font-weight: 600;
        padding: 0.5em 0.8em;
    }
</style>

<?php include 'includes/footer.php'; ?>