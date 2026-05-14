<?php
require_once '../security/auth_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

checkData('admin');

// Handle Add Department
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['department_name'])) {
    $name = trim($_POST['department_name']);
    $desc = trim($_POST['description']);

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO departments (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $desc);
        $stmt->execute();
        $stmt->close();
        echo "<script>window.location.href='departments.php';</script>";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM departments WHERE id=$id");
    echo "<script>window.location.href='departments.php';</script>";
}
?>

<div class="row fade-in">
    <div class="col-md-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold text-white">Manage Departments</h2>
            <button class="btn btn-neon" data-bs-toggle="modal" data-bs-target="#addDeptModal">
                <i class="fas fa-plus me-2"></i>Add Department
            </button>
        </div>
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
                            <th>Department Name</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM departments ORDER BY id DESC");
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td class="fw-bold text-white"><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td class="text-end">
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure? Users associated with this department will also be affected.');">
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
<div class="modal fade" id="addDeptModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title text-white">Add New Department</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-light">Department Name</label>
                        <input type="text" name="department_name" class="form-control form-control-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">Description</label>
                        <textarea name="description" class="form-control form-control-glass" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-neon">Save Department</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>