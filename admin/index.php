<?php
require_once '../security/auth_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

checkData('admin'); // Middleware: Ensure user is admin

// Fetch Stats
$dept_count = $conn->query("SELECT COUNT(*) as count FROM departments")->fetch_assoc()['count'];
$user_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='officer'")->fetch_assoc()['count'];
$notice_count = $conn->query("SELECT COUNT(*) as count FROM notices")->fetch_assoc()['count'];
$pending_count = $conn->query("SELECT COUNT(*) as count FROM notices WHERE status='draft'")->fetch_assoc()['count'];
?>

<div class="row fade-in">
    <div class="col-md-12 mb-4">
        <h2 class="fw-bold text-white">Admin Dashboard</h2>
        <p class="text-secondary">Welcome back, Administrator.</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-5 fade-in delay-1">
    <div class="col-md-3">
        <div class="glass-card p-4 stat-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">Total Departments</h6>
                    <h2 class="display-6 fw-bold text-white mb-0"><?php echo $dept_count; ?></h2>
                </div>
                <div class="fs-1 text-primary opacity-50">
                    <i class="fas fa-building"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card p-4 stat-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">Active Officers</h6>
                    <h2 class="display-6 fw-bold text-white mb-0"><?php echo $user_count; ?></h2>
                </div>
                <div class="fs-1 text-success opacity-50">
                    <i class="fas fa-user-tie"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card p-4 stat-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">Total Notices</h6>
                    <h2 class="display-6 fw-bold text-white mb-0"><?php echo $notice_count; ?></h2>
                </div>
                <div class="fs-1 text-info opacity-50">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card p-4 stat-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">Pending Drafts</h6>
                    <h2 class="display-6 fw-bold text-white mb-0"><?php echo $pending_count; ?></h2>
                </div>
                <div class="fs-1 text-warning opacity-50">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row fade-in delay-2">
    <div class="col-md-6 mb-4">
        <div class="glass-card p-4 h-100">
            <h5 class="text-white mb-4"><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</h5>
            <div class="d-grid gap-3">
                <a href="departments.php"
                    class="btn btn-outline-light d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-building me-2"></i>Manage Departments</span>
                    <i class="fas fa-chevron-right small"></i>
                </a>
                <a href="categories.php"
                    class="btn btn-outline-light d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-tags me-2"></i>Manage Categories</span>
                    <i class="fas fa-chevron-right small"></i>
                </a>
                <a href="users.php" class="btn btn-outline-light d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-users-cog me-2"></i>Manage Officers</span>
                    <i class="fas fa-chevron-right small"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="glass-card p-4 h-100">
            <h5 class="text-white mb-4"><i class="fas fa-bell me-2 text-info"></i>Recent Notices</h5>
            <div class="table-responsive">
                <table class="table table-borderless table-sm text-secondary">
                    <tbody>
                        <?php
                        $recent = $conn->query("SELECT title, created_at FROM notices ORDER BY created_at DESC LIMIT 5");
                        while ($row = $recent->fetch_assoc()):
                            ?>
                            <tr>
                                <td class="text-truncate" style="max-width: 250px;">
                                    <i class="fas fa-circle small me-2 text-primary" style="font-size: 8px;"></i>
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </td>
                                <td class="text-end small"><?php echo date('M d', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div class="text-end mt-3">
                    <a href="notices.php" class="text-decoration-none text-primary small">View All &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>