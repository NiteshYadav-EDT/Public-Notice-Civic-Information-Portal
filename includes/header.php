<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get current page to set active state
$current_page = basename($_SERVER['PHP_SELF']);
$base_url = 'http://localhost/Mini_PRojct_sem6/';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Notice Portal</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/Mini_PRojct_sem6/assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-glass fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/Mini_PRojct_sem6/">
                <i class="fas fa-university me-2 text-primary"></i>Civic<span class="text-info">Portal</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="/Mini_PRojct_sem6/">Home</a>
                    </li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/Mini_PRojct_sem6/admin/">Dashboard</a>
                            </li>
                        <?php elseif ($_SESSION['role'] === 'officer'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/Mini_PRojct_sem6/officer/">Officer Panel</a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item ms-lg-3">
                            <a href="/Mini_PRojct_sem6/auth/logout.php"
                                class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-3">
                            <a href="/Mini_PRojct_sem6/auth/login.php" class="btn btn-neon btn-sm">
                                <i class="fas fa-lock me-1"></i> Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Spacer for fixed navbar -->
    <div style="height: 80px;"></div>
    <div class="container py-4">