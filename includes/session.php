<?php
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Check if user is hospital admin
function isHospitalAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'hospital_admin';
}

// Check if user is transplant user
function isTransplantUser() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'transplant_user';
}

// Login function with registration status
function loginUser($email, $role = 'user', $isDonor = false, $isRecipient = false, $registrationStatus = 'not_registered', $isVerified = false, $isMatched = false) {
    $_SESSION['user_id'] = uniqid();
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role'] = $role;
    $_SESSION['login_time'] = time();
    $_SESSION['is_donor'] = $isDonor;
    $_SESSION['is_recipient'] = $isRecipient;
    $_SESSION['registration_status'] = $registrationStatus;
    $_SESSION['is_verified'] = $isVerified;
    $_SESSION['is_matched'] = $isMatched;
    $_SESSION['user_full_name'] = $email; // Default
}

// Logout function
function logoutUser() {
    session_destroy();
    session_start(); // Start new session for guest
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: home.php');
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: home.php');
        exit();
    }
}

// Redirect if not hospital admin
function requireHospitalAdmin() {
    if (!isHospitalAdmin()) {
        header('Location: home.php');
        exit();
    }
}

// Redirect if not transplant user
function requireTransplantUser() {
    if (!isTransplantUser()) {
        header('Location: home.php');
        exit();
    }
}

// Update user registration status
function updateUserRegistration($isDonor = false, $isRecipient = false, $status = 'pending') {
    if ($isDonor || $isRecipient) {
        $_SESSION['is_donor'] = $isDonor;
        $_SESSION['is_recipient'] = $isRecipient;
        $_SESSION['registration_status'] = $status;
    }
}

// Cancel user registration
function cancelUserRegistration() {
    $_SESSION['is_donor'] = false;
    $_SESSION['is_recipient'] = false;
    $_SESSION['registration_status'] = 'not_registered';
    $_SESSION['is_verified'] = false;
    $_SESSION['is_matched'] = false;
}

// Verify user (by hospital admin)
function verifyUser() {
    $_SESSION['is_verified'] = true;
}

// Match user (by system)
function matchUser() {
    $_SESSION['is_matched'] = true;
}

// Get user registration info
function getUserRegistrationInfo() {
    return [
        'is_donor' => $_SESSION['is_donor'] ?? false,
        'is_recipient' => $_SESSION['is_recipient'] ?? false,
        'status' => $_SESSION['registration_status'] ?? 'not_registered',
        'is_verified' => $_SESSION['is_verified'] ?? false,
        'is_matched' => $_SESSION['is_matched'] ?? false
    ];
}
?>