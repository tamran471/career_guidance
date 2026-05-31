<?php
// auth_check.php - Enhanced session security

// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enhanced session security
if (!isset($_SESSION['created'])) {
    session_regenerate_id(true);
    $_SESSION['created'] = time();
    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
}

function validate_session() {
    // Check if session is hijacked
    if ($_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR'] || 
        $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
        session_unset();
        session_destroy();
        header("Location: login.php?error=session_invalid");
        exit();
    }
    
    // Check session age (30 minutes)
    if (isset($_SESSION['created']) && (time() - $_SESSION['created'] > 1800)) {
        session_unset();
        session_destroy();
        header("Location: login.php?error=session_expired");
        exit();
    }
    
    // Update session creation time on activity
    $_SESSION['created'] = time();
}

function check_auth() {
    validate_session();
    
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header("Location: login.php");
        exit();
    }
}

function check_admin() {
    check_auth();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: unauthorized.php");
        exit();
    }
}

function check_student() {
    check_auth();
    if ($_SESSION['role'] !== 'student') {
        header("Location: unauthorized.php");
        exit();
    }
}
?>