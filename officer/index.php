<?php
require_once '../security/auth_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

checkData('officer');

$user_id = $_SESSION['user_id'];
$dept_id = $_SESSION['department_id'];

// Fetch Stats for this officer
$my_total = $conn->query("SELECT COUNT(*) as count FROM notices WHERE created_by = $user_id")->fetch_assoc()['count'];
$my_published = $conn->query("SELECT COUNT(*) as count FROM notices WHERE created_by = $user_id AND status='published'")->fetch_assoc()['count'];
$my_drafts = $conn->query("SELECT COUNT(*) as count FROM notices WHERE created_by = $user_id AND status='draft'")->fetch_assoc()['count'];

// Get Department Name
$dept_name = $conn->query("SELECT name FROM departments WHERE id = $dept_id")->fetch_assoc()['name'];
?>

<div class="row fade-in">
    <div class="col-md-12 mb-4">
        <h2 class="fw-bold text-white">Officer Dashboard</h2>
        <p class="text-secondary">Department: <span class="text-info"><?php echo $dept_name; ?></span></p>
    </div>
</div>

<div class="row g-4 mb-5 fade-in delay-1">
    <div class="col-md-4">
        <div class="glass-card p-4 stat-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">My Total Notices</h6>
                    <h2 class="display-6 fw-bold text-white mb-0"><?php echo $my_total; ?></h2>
                </div>
                <div class="fs-1 text-primary opacity-50">
                    <i class="fas fa-file-contract"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 stat-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">Published</h6>
                    <h2 class="display-6 fw-bold text-white mb-0"><?php echo $my_published; ?></h2>
                </div>
                <div class="fs-1 text-success opacity-50">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 stat-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">Drafts</h6>
                    <h2 class="display-6 fw-bold text-white mb-0"><?php echo $my_drafts; ?></h2>
                </div>
                <div class="fs-1 text-warning opacity-50">
                    <i class="fas fa-pencil-alt"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row fade-in delay-2">
    <div class="col-md-4">
        <div class="glass-card p-4 h-100 text-center">
            <div class="mb-4">
                <i class="fas fa-plus-circle fa-4x text-neon-blue mb-3" style="color: var(--neon-blue);"></i>
                <h4 class="text-white">Create New Notice</h4>
                <p class="text-secondary">Publish a new circular, tender, or announcement.</p>
            </div>
            <a href="create_notice.php" class="btn btn-neon w-100">Create Notice</a>
        </div>
    </div>

    <div class="col-md-8">
        <div class="glass-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="text-white m-0">My Recent Uploads</h5>
                <a href="my_notices.php" class="btn btn-sm btn-outline-light">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-glass mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent = $conn->query("SELECT title, status, created_at FROM notices WHERE created_by = $user_id ORDER BY created_at DESC LIMIT 5");
                        if ($recent->num_rows > 0):
                            while ($row = $recent->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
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
                                    <td><?php echo date('M d', strtotime($row['created_at'])); ?></td>
                                </tr>
                            <?php endwhile;
                        else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-secondary">No notices created yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>