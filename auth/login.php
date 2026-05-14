<?php
session_start();
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, username, password, role, department_id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Set Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['department_id'] = $user['department_id'];

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header("Location: ../admin/index.php");
                } else {
                    header("Location: ../officer/index.php");
                }
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found.";
        }
        $stmt->close();
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Public Notice Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="glass-card p-5 fade-in">
                    <div class="text-center mb-4">
                        <i class="fas fa-university fa-3x text-primary mb-3"></i>
                        <h3 class="fw-bold">Civic<span class="text-info">Portal</span></h3>
                        <p class="text-secondary">Authorized Personnel Only</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger bg-transparent text-danger border-danger">
                            <i class="fas fa-exclamation-circle me-1"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-light">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-secondary"
                                    style="border-color: rgba(255,255,255,0.1);">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" name="username"
                                    class="form-control form-control-glass border-start-0" placeholder="Enter username"
                                    required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-light">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-secondary"
                                    style="border-color: rgba(255,255,255,0.1);">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="password"
                                    class="form-control form-control-glass border-start-0" placeholder="Enter password"
                                    required>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-neon">Login Access</button>
                            <a href="signup.php" class="btn btn-outline-light">
                                <i class="fas fa-user-plus me-1"></i> Create New Account
                            </a>
                        </div>
                        <div class="text-center mt-3">
                            <a href="../index.php" class="text-decoration-none text-secondary small">
                                <i class="fas fa-arrow-left me-1"></i> Back to Public Portal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>