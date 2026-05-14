<?php
require_once '../security/auth_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

checkData('admin');

$msg = '';

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $dept_id = intval($_POST['department_id']);

    // Hash password
    $hashed_pwd = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, department_id) VALUES (?, ?, ?, 'officer', ?)");
    $stmt->bind_param("sssi", $username, $email, $hashed_pwd, $dept_id);

    if ($stmt->execute()) {
        echo "<script>window.location.href='users.php';</script>";
    } else {
        $msg = "Error: " . $conn->error;
    }
    $stmt->close();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Prevent deleting self (though list filters to officers usually)
    if ($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
        echo "<script>window.location.href='users.php';</script>";
    }
}

// Get Departments for Dropdown
$depts = $conn->query("SELECT * FROM departments");
?>

<div class="row fade-in">
    <div class="col-md-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold text-white">Manage Officers</h2>
            <button class="btn btn-neon" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-user-plus me-2"></i>Add Officer
            </button>
        </div>
        <?php if ($msg): ?>
            <div class="alert alert-danger mt-3"><?php echo $msg; ?></div>
        <?php endif; ?>
    </div>
</div>

<div class="row fade-in delay-1">
    <div class="col-md-12">
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table table-glass mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch officers only
                        $query = "SELECT u.*, d.name as dept_name 
                                  FROM users u 
                                  LEFT JOIN departments d ON u.department_id = d.id 
                                  WHERE u.role = 'officer' 
                                  ORDER BY u.id DESC";
                        $result = $conn->query($query);
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td class="fw-bold text-white">
                                    <i class="fas fa-user-circle me-2 text-primary"></i>
                                    <?php echo htmlspecialchars($row['username']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?php echo $row['dept_name'] ?? 'Unassigned'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td class="text-end">
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this officer account?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title text-white">Register New Officer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-light">Username</label>
                        <input type="text" name="username" class="form-control form-control-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">Password</label>
                        <input type="password" name="password" class="form-control form-control-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">Assign Department</label>
                        <select name="department_id" class="form-control form-control-glass text-light" required>
                            <option value="" class="text-dark">Select Department</option>
                            <?php
                            $depts->data_seek(0); // Reset pointer
                            while ($d = $depts->fetch_assoc()):
                                ?>
                                <option value="<?php echo $d['id']; ?>" class="text-dark">
                                    <?php echo htmlspecialchars($d['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-neon">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>