<?php
require_once '../security/auth_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

checkData('officer');
$user_id = $_SESSION['user_id'];

// Handle Delete (Only if Draft)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Verify ownership and status
    $check = $conn->query("SELECT status, attachment_path FROM notices WHERE id=$id AND created_by=$user_id");
    if ($row = $check->fetch_assoc()) {
        if ($row['status'] === 'draft') {
            if ($row['attachment_path'] && file_exists('../' . $row['attachment_path'])) {
                unlink('../' . $row['attachment_path']);
            }
            $conn->query("DELETE FROM notices WHERE id=$id");
            echo "<script>window.location.href='my_notices.php';</script>";
        } else {
            echo "<script>alert('Cannot delete published notices. Contact Admin.');</script>";
        }
    }
}
?>

<div class="row fade-in">
    <div class="col-md-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold text-white">My Notices</h2>
            <a href="create_notice.php" class="btn btn-neon">
                <i class="fas fa-plus me-2"></i>New Notice
            </a>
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
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT n.*, c.name as cat_name, c.color_code 
                                  FROM notices n 
                                  LEFT JOIN categories c ON n.category_id = c.id 
                                  WHERE n.created_by = $user_id 
                                  ORDER BY n.created_at DESC";
                        $result = $conn->query($query);

                        if ($result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td class="fw-bold text-white"><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td>
                                        <span class="badge" style="background-color: <?php echo $row['color_code']; ?>">
                                            <?php echo htmlspecialchars($row['cat_name']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $sClass = 'bg-secondary';
                                        if ($row['status'] == 'published')
                                            $sClass = 'bg-success';
                                        if ($row['status'] == 'draft')
                                            $sClass = 'bg-warning text-dark';
                                        if ($row['status'] == 'expired')
                                            $sClass = 'bg-danger';
                                        ?>
                                        <span class="badge <?php echo $sClass; ?>"><?php echo ucfirst($row['status']); ?></span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td class="text-end">
                                        <?php if ($row['status'] === 'draft'): ?>
                                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Delete this draft?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-secondary small"><i class="fas fa-lock me-1"></i>Locked</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-secondary">You haven't posted any notices yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>