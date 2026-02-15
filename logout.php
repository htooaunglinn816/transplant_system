<?php
require_once 'includes/session.php';

// Logout user
logoutUser();

// Redirect to home page
header('Location: home.php');
exit();
?>