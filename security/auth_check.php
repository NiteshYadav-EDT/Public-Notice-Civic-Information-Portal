<?php
// security/auth_check.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkData($role_required = null)
{
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit;
    }

    // Check role if specified
    if ($role_required && $_SESSION['role'] !== $role_required) {
        // Redirect to appropriate dashboard if role mismatch
        if ($_SESSION['role'] === 'admin') {
            header("Location: ../admin/index.php");
        } else {
            header("Location: ../officer/index.php");
        }
        exit;
    }
}
?>