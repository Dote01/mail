<?php
function checkAuth() {
    // Only start session if one isn't already active
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check if user is logged in
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        // Clear any existing session data
        session_unset();
        session_destroy();
        
        // Redirect to login
        header('Location: login.php');
        exit;
    }
    
    // Validate session data
    if (!isset($_SESSION['role']) || !isset($_SESSION['email'])) {
        // Session is incomplete, force re-login
        session_unset();
        session_destroy();
        header('Location: login.php?error=invalid_session');
        exit;
    }
}

function checkLeaderAuth() {
    checkAuth();
    if (!isset($_SESSION['role'])) {
        header('Location: login.php?error=no_role');
        exit;
    }
    if ($_SESSION['role'] !== 'leader') {
        header('Location: view-mails.php?error=not_authorized');
        exit;
    }
}

function checkAdminAuth() {
    checkAuth();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: view-mails.php');
        exit;
    }
}
