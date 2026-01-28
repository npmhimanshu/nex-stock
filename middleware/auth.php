<?php
/**
 * Authentication Middleware
 * Protects routes that require authentication
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (empty($_SESSION['user'])) {
    // User is not logged in, redirect to login page
    header('Location: /login.php');
    exit;
}

// User is authenticated, continue with the request
