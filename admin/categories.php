<?php
require_once '../security/auth_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

checkData('admin');

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_name'])) {
    $name = trim($_POST['category_name']);
    $color = trim($_POST['color_code']);

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name, color_code) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $color);
        $stmt->execute();
        $stmt->close();
        echo "<script>window.location.href='categories.php';</script>";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM categories WHERE id=$id");
    echo "<script>window.location.href='categories.php';</script>";
}
?>

<div class="row fade-in">
    <div class="col-md-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold text-white">Manage Categories</h2>
            <button class="btn btn-neon" data-bs-toggle="modal" data-bs-target="#addCatModal">
                <i class="fas fa-plus me-2"></i>Add Category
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
                            <th>Name</th>
                            <th>Color Label</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td class="fw-bold text-white"><?php echo htmlspecialchars($row['name']); ?></td>
                                <td>
                                    <span class="badge" style="background-color: <?php echo $row['color_code']; ?>">
                                        <?php echo $row['color_code']; ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this category?');">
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
<div class="modal fade" id="addCatModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title text-white">Add New Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-light">Category Name</label>
                        <input type="text" name="category_name" class="form-control form-control-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">Color Code</label>
                        <input type="color" name="color_code" class="form-control form-control-color w-100"
                            value="#3b82f6" title="Choose your color">
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-neon">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>