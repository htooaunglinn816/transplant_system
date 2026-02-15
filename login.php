<?php
require_once 'includes/session.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Admin credentials (keep for demo)
    $admin_email = 'admin@gmail.com';
    $admin_password = '#1234';
    
    // Hospital Admin credentials
    $hospital_admin_email = 'oscAdmin@gmail.com';
    $hospital_admin_password = '#1235';
    
    // Transplant User credentials
    $transplant_user_email = 'testUser@gmail.com';
    $transplant_user_password = '#1236';
    
    // Check credentials
    if ($email === $admin_email && $password === $admin_password) {
        // Successful login as admin
        loginUser($email, 'admin');
        
        // Set admin name in session
        $firstName = explode('@', $email)[0];
        $_SESSION['admin_name'] = $firstName . ' Admin';
        
        // Redirect to admin dashboard
        header('Location: admin_dashboard.php');
        exit();
    } elseif ($email === $hospital_admin_email && $password === $hospital_admin_password) {
        // Successful login as hospital admin
        loginUser($email, 'hospital_admin');
        
        // Set hospital admin name in session
        $firstName = explode('@', $email)[0];
        $_SESSION['hospital_admin_name'] = $firstName . ' Hospital Admin';
        
        // Redirect to hospital admin dashboard
        header('Location: hospital_dashboard.php');
        exit();
    } elseif ($email === $transplant_user_email && $password === $transplant_user_password) {
        // Successful login as transplant user
        loginUser($email, 'transplant_user');
        
        // Set user name in session
        $_SESSION['user_name'] = 'Transplant User';
        $_SESSION['user_full_name'] = 'User One';
        
        // Redirect to user dashboard
        header('Location: user_dashboard.php');
        exit();
    } else {
        // Failed login
        $_SESSION['login_error'] = 'Invalid email or password';
        header('Location: home.php?login_error=1');
        exit();
    }
} else {
    // If not POST request, redirect to home
    header('Location: home.php');
    exit();
}
?>