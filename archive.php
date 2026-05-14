<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// Build Query
$where_clauses = ["status = 'published'"];
$params = [];
$types = "";

// Search
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($search) {
    $where_clauses[] = "(title LIKE ? OR n.description LIKE ?)";
    $like_search = "%$search%";
    $params[] = $like_search;
    $params[] = $like_search;
    $types .= "ss";
}

// Category Filter
$cat_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
if ($cat_id) {
    $where_clauses[] = "category_id = ?";
    $params[] = $cat_id;
    $types .= "i";
}

$where_sql = implode(' AND ', $where_clauses);
$sql = "SELECT n.*, d.name as dept_name, c.name as cat_name, c.color_code 
        FROM notices n 
        LEFT JOIN departments d ON n.department_id = d.id 
        LEFT JOIN categories c ON n.category_id = c.id 
        WHERE $where_sql 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get Cats for sidebar
$cats = $conn->query("SELECT * FROM categories");
?>

<div class="row fade-in">
    <div class="col-md-12 mb-4">
        <h2 class="fw-bold text-white">Notice Archive</h2>
        <p class="text-secondary">Search and view past announcements.</p>
    </div>
</div>

<div class="row fade-in delay-1">
    <!-- Sidebar Filters -->
    <div class="col-md-3 mb-4">
        <div class="glass-card p-4 sticky-top" style="top: 100px;">
            <h5 class="text-white mb-3">Filters</h5>
            <form action="" method="GET">
                <div class="mb-3">
                    <label class="form-label text-secondary small">Keyword</label>
                    <input type="text" name="q" class="form-control form-control-glass bg-transparent"
                        value="<?php echo htmlspecialchars($search); ?>" placeholder="Search...">
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small">Category</label>
                    <select name="cat" class="form-control form-control-glass bg-dark text-light">
                        <option value="0">All Categories</option>
                        <?php
                        $cats->data_seek(0);
                        while ($c = $cats->fetch_assoc()):
                            ?>
                            <option value="<?php echo $c['id']; ?>" <?php if ($cat_id == $c['id'])
                                   echo 'selected'; ?>>
                                <?php echo htmlspecialchars($c['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-neon btn-sm">Apply Filters</button>
                    <?php if ($search || $cat_id): ?>
                        <a href="archive.php" class="btn btn-outline-light btn-sm mt-2">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Results -->
    <div class="col-md-9">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="glass-card p-4 mb-3 position-relative overflow-hidden group-hover-toggle">
                    <!-- Left Border Color -->
                    <div class="position-absolute start-0 top-0 h-100"
                        style="width: 4px; background: <?php echo $row['color_code']; ?>;"></div>

                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="mb-1">
                                <span class="badge border border-secondary text-secondary bg-transparent rounded-pill me-2">
                                    <?php echo htmlspecialchars($row['dept_name']); ?>
                                </span>
                                <span class="text-white small" style="color: <?php echo $row['color_code']; ?>;">
                                    <i class="fas fa-circle small me-1"></i><?php echo htmlspecialchars($row['cat_name']); ?>
                                </span>
                            </div>

                            <h5 class="fw-bold mb-2">
                                <a href="notice_detail.php?id=<?php echo $row['id']; ?>"
                                    class="text-white text-decoration-none">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </a>
                            </h5>

                            <p class="text-secondary small mb-2 text-truncate-2">
                                <?php echo substr(strip_tags($row['description']), 0, 150) . '...'; ?>
                            </p>

                            <div class="small text-secondary opacity-75">
                                <i class="far fa-clock me-1"></i> <?php echo date('d M, Y', strtotime($row['created_at'])); ?>
                            </div>
                        </div>

                        <a href="notice_detail.php?id=<?php echo $row['id']; ?>"
                            class="btn btn-sm btn-outline-light rounded-pill px-3">
                            View
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="glass-card p-5 text-center text-secondary">
                <i class="fas fa-search fa-3x mb-3 opacity-50"></i>
                <h5>No results found</h5>
                <p>Try adjusting your search criteria.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>