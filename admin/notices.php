<?php
require_once '../security/auth_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

checkData('admin');

// Handle Status Change
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    $status = '';

    if ($action === 'publish')
        $status = 'published';
    elseif ($action === 'expire')
        $status = 'expired';
    elseif ($action === 'delete') {
        // Get file path to delete file
        $fileq = $conn->query("SELECT attachment_path FROM notices WHERE id=$id");
        if ($f = $fileq->fetch_assoc()) {
            if ($f['attachment_path'] && file_exists('../' . $f['attachment_path'])) {
                unlink('../' . $f['attachment_path']);
            }
        }
        $conn->query("DELETE FROM notices WHERE id=$id");
        echo "<script>window.location.href='notices.php';</script>";
        exit;
    }

    if ($status) {
        $stmt = $conn->prepare("UPDATE notices SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        echo "<script>window.location.href='notices.php';</script>";
    }
}
?>

<div class="row fade-in">
    <div class="col-md-12 mb-4">
        <h2 class="fw-bold text-white">All Notices & Circulars</h2>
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
                            <th>Department</th>
                            <th>Category</th>
                            <th>Submitted By</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT n.*, d.name as dept_name, c.name as cat_name, c.color_code, u.username 
                                  FROM notices n 
                                  LEFT JOIN departments d ON n.department_id = d.id 
                                  LEFT JOIN categories c ON n.category_id = c.id 
                                  LEFT JOIN users u ON n.created_by = u.id 
                                  ORDER BY n.created_at DESC";
                        $result = $conn->query($query);

                        if ($result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td style="max-width: 200px;">
                                        <div class="fw-bold text-white text-truncate">
                                            <?php echo htmlspecialchars($row['title']); ?></div>
                                        <?php if ($row['attachment_path']): ?>
                                            <small><a href="../<?php echo $row['attachment_path']; ?>" target="_blank"
                                                    class="text-info"><i class="fas fa-paperclip me-1"></i>View File</a></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><small><?php echo htmlspecialchars($row['dept_name']); ?></small></td>
                                    <td>
                                        <span class="badge" style="background-color: <?php echo $row['color_code']; ?>">
                                            <?php echo htmlspecialchars($row['cat_name']); ?>
                                        </span>
                                    </td>
                                    <td><small class="text-secondary">@<?php echo htmlspecialchars($row['username']); ?></small>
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
                                    <td>
                                        <div class="small"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></div>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <?php if ($row['status'] !== 'published'): ?>
                                                <a href="?action=publish&id=<?php echo $row['id']; ?>"
                                                    class="btn btn-sm btn-success" title="Publish">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($row['status'] !== 'expired'): ?>
                                                <a href="?action=expire&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning"
                                                    title="Expire/Archive">
                                                    <i class="fas fa-clock"></i>
                                                </a>
                                            <?php endif; ?>

                                            <a href="?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Permanently delete this notice?');" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">No notices found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>