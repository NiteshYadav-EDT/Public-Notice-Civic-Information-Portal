<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// Fetch Categories for Filter
$cats = $conn->query("SELECT * FROM categories");

// Fetch Latest 6 Published Notices
$query = "SELECT n.*, d.name as dept_name, c.name as cat_name, c.color_code 
          FROM notices n 
          LEFT JOIN departments d ON n.department_id = d.id 
          LEFT JOIN categories c ON n.category_id = c.id 
          WHERE n.status = 'published' 
          ORDER BY n.created_at DESC LIMIT 6";
$latest = $conn->query($query);
?>

<!-- Hero Section -->
<div class="row align-items-center mb-5 fade-in">
    <div class="col-md-8 mx-auto text-center">
        <h1 class="display-3 fw-bold text-white mb-3" style="text-shadow: 0 0 20px rgba(59, 130, 246, 0.5);">
            Public Notice & <span class="text-neon-gradient"
                style="background: -webkit-linear-gradient(45deg, #3b82f6, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Civic
                Information</span>
        </h1>
        <p class="lead text-secondary mb-5">
            The official centralized platform for government announcements, tenders, and circulars.
            Transparent, accessible, and up-to-date.
        </p>

        <!-- Search Bar -->
        <div class="glass-card p-2 rounded-pill d-flex shadow-lg" style="background: rgba(255, 255, 255, 0.1);">
            <form action="archive.php" method="GET" class="w-100 d-flex">
                <input type="text" name="q" class="form-control bg-transparent border-0 text-white shadow-none ms-3"
                    placeholder="Search notices, tenders, or circulars..." style="height: 50px;">
                <button type="submit" class="btn btn-neon rounded-pill px-5">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        <!-- Quick Filters -->
        <div class="mt-4 d-flex justify-content-center flex-wrap gap-2">
            <?php while ($c = $cats->fetch_assoc()): ?>
                <a href="archive.php?cat=<?php echo $c['id']; ?>"
                    class="badge rounded-pill text-decoration-none px-3 py-2 border border-secondary text-light hover-glow"
                    style="background: rgba(0,0,0,0.3); transition: 0.3s;">
                    <i class="fas fa-tag me-1" style="color: <?php echo $c['color_code']; ?>"></i>
                    <?php echo htmlspecialchars($c['name']); ?>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<!-- Latest Notices Section -->
<div class="row mb-4 fade-in delay-1">
    <div class="col-12 d-flex justify-content-between align-items-end">
        <h3 class="text-white border-start border-4 border-primary ps-3 mb-0">Latest Updates</h3>
        <a href="archive.php" class="text-neon-blue text-decoration-none fw-bold">View All <i
                class="fas fa-arrow-right ms-1"></i></a>
    </div>
</div>

<div class="row g-4 fade-in delay-2">
    <?php if ($latest->num_rows > 0): ?>
        <?php while ($row = $latest->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="glass-card h-100 d-flex flex-column position-relative overflow-hidden group-hover-action">
                    <!-- Color Strip -->
                    <div class="position-absolute top-0 start-0 w-100"
                        style="height: 4px; background: <?php echo $row['color_code']; ?>;"></div>

                    <div class="p-4 flex-grow-1">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="badge border border-secondary text-secondary bg-transparent rounded-pill">
                                <i class="fas fa-building me-1"></i> <?php echo htmlspecialchars($row['dept_name']); ?>
                            </span>
                            <small class="text-secondary"><?php echo date('M d', strtotime($row['created_at'])); ?></small>
                        </div>

                        <h5 class="fw-bold mb-3">
                            <a href="notice_detail.php?id=<?php echo $row['id']; ?>"
                                class="text-white text-decoration-none stretched-link">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </a>
                        </h5>

                        <p class="text-secondary small mb-0 text-truncate-2"
                            style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            <?php echo substr(strip_tags($row['description']), 0, 120) . '...'; ?>
                        </p>
                    </div>

                    <div
                        class="p-3 border-top border-secondary bg-black bg-opacity-25 d-flex justify-content-between align-items-center">
                        <span class="badg text-white small" style="color: <?php echo $row['color_code']; ?>">
                            <?php echo htmlspecialchars($row['cat_name']); ?>
                        </span>
                        <span class="btn btn-sm btn-outline-light rounded-pill" style="font-size: 0.75rem;">Read More</span>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <h4 class="text-secondary">No notices published yet.</h4>
        </div>
    <?php endif; ?>
</div>

<!-- Info Section -->
<div class="row mt-5 pt-5 border-top border-secondary fade-in delay-3">
    <div class="col-md-4 text-center mb-4">
        <div class="p-4">
            <i class="fas fa-cloud-download-alt fa-3x text-info mb-3"></i>
            <h5 class="text-white">Digital Access</h5>
            <p class="text-secondary small">Download tenders and circulars instantly in PDF/Image formats.</p>
        </div>
    </div>
    <div class="col-md-4 text-center mb-4">
        <div class="p-4">
            <i class="fas fa-search-location fa-3x text-warning mb-3"></i>
            <h5 class="text-white">Transparent</h5>
            <p class="text-secondary small">Real-time updates from all government departments.</p>
        </div>
    </div>
    <div class="col-md-4 text-center mb-4">
        <div class="p-4">
            <i class="fas fa-mobile-alt fa-3x text-success mb-3"></i>
            <h5 class="text-white">Accessible</h5>
            <p class="text-secondary small">Optimized for mobile and desktop viewing.</p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>