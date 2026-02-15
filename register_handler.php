<?php
session_start();

// Handle registration submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'register_donor') {
        // Set donor registration in session
        $_SESSION['is_donor'] = true;
        $_SESSION['is_recipient'] = false;
        $_SESSION['registration_status'] = 'pending';
        $_SESSION['is_verified'] = false;
        $_SESSION['is_matched'] = false;
        
        // Store organs and hospital
        $_SESSION['donor_organs'] = $_POST['organs'] ?? [];
        $_SESSION['donor_hospital'] = $_POST['hospital'] ?? '';
        
        echo json_encode(['success' => true, 'redirect' => 'user_dashboard.php']);
    } 
    elseif ($action === 'register_recipient') {
        // Set recipient registration in session
        $_SESSION['is_donor'] = false;
        $_SESSION['is_recipient'] = true;
        $_SESSION['registration_status'] = 'pending';
        $_SESSION['is_verified'] = false;
        $_SESSION['is_matched'] = false;
        
        // Store organs and hospital
        $_SESSION['recipient_organs'] = $_POST['organs'] ?? [];
        $_SESSION['recipient_hospital'] = $_POST['hospital'] ?? '';
        
        echo json_encode(['success' => true, 'redirect' => 'user_dashboard.php']);
    }
    elseif ($action === 'delete_registration') {
        // Delete registration
        $_SESSION['is_donor'] = false;
        $_SESSION['is_recipient'] = false;
        $_SESSION['registration_status'] = 'not_registered';
        $_SESSION['is_verified'] = false;
        $_SESSION['is_matched'] = false;
        
        // Clear stored data
        unset($_SESSION['donor_organs'], $_SESSION['donor_hospital'], 
               $_SESSION['recipient_organs'], $_SESSION['recipient_hospital']);
        
        echo json_encode(['success' => true, 'redirect' => 'user_dashboard.php']);
    }
    exit();
}
?>