<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$query = "SELECT n.*, d.name as dept_name, c.name as cat_name, c.color_code, u.username 
          FROM notices n 
          LEFT JOIN departments d ON n.department_id = d.id 
          LEFT JOIN categories c ON n.category_id = c.id 
          LEFT JOIN users u ON n.created_by = u.id 
          WHERE n.id = $id AND n.status = 'published'";

$result = $conn->query($query);

if ($result->num_rows === 0) {
    echo "<div class='text-center py-5 text-white'><h3>Notice not found or expired.</h3><a href='index.php' class='btn btn-outline-light mt-3'>Back Home</a></div>";
    require_once 'includes/footer.php';
    exit;
}

$notice = $result->fetch_assoc();

// Initialize all permission variables with default values
$is_admin = false;
$is_creator = false;
$can_manage_links = false;

// Update permissions if user is logged in
if (isset($_SESSION['user_id'])) {
    $is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    $is_creator = $notice['created_by'] == $_SESSION['user_id'];
    $can_manage_links = $is_admin || $is_creator;
}

?>

<div class="row fade-in">
    <div class="col-md-10 mx-auto">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-secondary text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item"><a href="archive.php"
                        class="text-secondary text-decoration-none">Archive</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Notice #<?php echo $notice['id']; ?>
                </li>
            </ol>
        </nav>

        <div class="glass-card p-5 mt-3 position-relative overflow-hidden">
            <!-- Color Strip -->
            <div class="position-absolute top-0 start-0 w-100"
                style="height: 6px; background: <?php echo $notice['color_code']; ?>;"></div>

            <div class="mb-4">
                <span class="badge border border-secondary text-secondary bg-transparent rounded-pill mb-2">
                    <i class="fas fa-building me-1"></i> <?php echo htmlspecialchars($notice['dept_name']); ?>
                </span>
                <span class="badge rounded-pill mb-2 ms-2 text-white"
                    style="background-color: <?php echo $notice['color_code']; ?>">
                    <?php echo htmlspecialchars($notice['cat_name']); ?>
                </span>

                <h1 class="fw-bold text-white mt-3 mb-2"><?php echo htmlspecialchars($notice['title']); ?></h1>

                <div class="d-flex align-items-center text-secondary small mt-3">
                    <div class="me-4"><i class="far fa-calendar-alt me-2"></i>Published:
                        <?php echo date('d M, Y', strtotime($notice['created_at'])); ?></div>
                    <div class="me-4"><i class="fas fa-user-edit me-2"></i>Issued by:
                        <?php echo htmlspecialchars($notice['dept_name']); ?></div>
                    <?php if ($notice['expiry_date']): ?>
                        <div class="text-warning"><i class="fas fa-exclamation-circle me-2"></i>Valid Till:
                            <?php echo date('d M, Y', strtotime($notice['expiry_date'])); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="notice-content text-light mb-5" style="white-space: pre-wrap; line-height: 1.8;">
                <?php echo htmlspecialchars($notice['description']); ?>
            </div>

            <?php
            // Fetch links for this notice
            $links_query = "SELECT * FROM notice_links WHERE notice_id = ?";
            $stmt = $conn->prepare($links_query);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $links_result = $stmt->get_result();
            $links = $links_result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            if (count($links) > 0): ?>
                <div class="mt-5">
                    <h5 class="text-white mb-3"><i class="fas fa-link me-2"></i>Related Links</h5>
                    <div class="glass-card p-4 bg-black bg-opacity-25">
                        <div class="list-group list-group-flush">
                            <?php foreach ($links as $link): ?>
                                <a href="<?php echo htmlspecialchars($link['url']); ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="list-group-item list-group-item-action bg-transparent text-white border-secondary">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($link['title']); ?></h6>
                                        <i class="fas fa-external-link-alt text-info"></i>
                                    </div>
                                    <small class="text-muted"><?php echo parse_url($link['url'], PHP_URL_HOST); ?></small>
                                    <?php if ($can_manage_links): ?>
                                        <form method="POST" action="" class="mt-2">
                                            <input type="hidden" name="delete_link" value="<?php echo $link['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this link?')">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php 
            // Handle form submission for adding links
            if ($can_manage_links && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_link'])) {
                $title = trim($_POST['link_title']);
                $url = trim($_POST['link_url']);
                
                if (!empty($title) && !empty($url)) {
                    // Add http:// if not present
                    if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
                        $url = "http://" . $url;
                    }
                    
                    $stmt = $conn->prepare("INSERT INTO notice_links (notice_id, title, url) VALUES (?, ?, ?)");
                    $stmt->bind_param("iss", $id, $title, $url);
                    
                    if ($stmt->execute()) {
                        // Refresh the page to show the new link
                        header("Location: notice_detail.php?id=" . $id);
                        exit();
                    }
                    $stmt->close();
                }
            }
            
            // Show add link form for admins or the notice creator
            if ($can_manage_links): ?>
                <div class="mt-5">
                    <h5 class="text-white mb-3"><i class="fas fa-plus-circle me-2"></i>Add Related Link</h5>
                    <div class="glass-card p-4 bg-black bg-opacity-25">
                        <form method="POST" action="" class="row g-3">
                            <div class="col-md-5">
                                <label for="link_title" class="form-label text-light">Link Title</label>
                                <input type="text" class="form-control form-control-glass" id="link_title" name="link_title" required>
                            </div>
                            <div class="col-md-5">
                                <label for="link_url" class="form-label text-light">Link URL</label>
                                <input type="url" class="form-control form-control-glass" id="link_url" name="link_url" placeholder="https://example.com" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" name="add_link" class="btn btn-primary w-100">
                                    <i class="fas fa-plus me-1"></i> Add Link
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($notice['attachment_path']): 
                $file_path = $notice['attachment_path'];
                $file_ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                $file_name = basename($file_path);
                $file_size = file_exists($file_path) ? filesize($file_path) : 0;
                $file_size_formatted = $file_size ? round($file_size / 1024, 1) . ' KB' : 'N/A';
                
                // Define file type icons and preview availability
                $file_icons = [
                    'pdf' => ['icon' => 'file-pdf', 'color' => 'danger', 'preview' => true],
                    'jpg' => ['icon' => 'file-image', 'color' => 'success', 'preview' => true],
                    'jpeg' => ['icon' => 'file-image', 'color' => 'success', 'preview' => true],
                    'png' => ['icon' => 'file-image', 'color' => 'primary', 'preview' => true],
                    'gif' => ['icon' => 'file-image', 'color' => 'info', 'preview' => true],
                    'doc' => ['icon' => 'file-word', 'color' => 'primary', 'preview' => false],
                    'docx' => ['icon' => 'file-word', 'color' => 'primary', 'preview' => false],
                    'xls' => ['icon' => 'file-excel', 'color' => 'success', 'preview' => false],
                    'xlsx' => ['icon' => 'file-excel', 'color' => 'success', 'preview' => false],
                    'txt' => ['icon' => 'file-alt', 'color' => 'secondary', 'preview' => false],
                    'default' => ['icon' => 'file', 'color' => 'secondary', 'preview' => false]
                ];
                
                $file_type = isset($file_icons[$file_ext]) ? $file_ext : 'default';
                $icon = $file_icons[$file_type]['icon'];
                $color = $file_icons[$file_type]['color'];
                $can_preview = $file_icons[$file_type]['preview'] && in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'pdf']);
            ?>
                <div class="mt-5">
                    <h5 class="text-white mb-3"><i class="fas fa-paperclip me-2"></i>Attachments</h5>
                    
                    <div class="glass-card p-4 bg-black bg-opacity-25">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-<?php echo $icon; ?> fa-2x text-<?php echo $color; ?>"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="text-white mb-1"><?php echo htmlspecialchars($file_name); ?></h6>
                                <div class="d-flex flex-wrap gap-3 text-muted small">
                                    <span><i class="fas fa-file me-1"></i> <?php echo strtoupper($file_ext); ?> File</span>
                                    <span><i class="fas fa-database me-1"></i> <?php echo $file_size_formatted; ?></span>
                                    <span><i class="far fa-calendar-alt me-1"></i> <?php echo date('d M, Y H:i', filemtime($file_path)); ?></span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <?php if ($can_preview && in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                    <button type="button" class="btn btn-outline-info rounded-pill" data-bs-toggle="modal" data-bs-target="#imagePreviewModal">
                                        <i class="fas fa-eye me-1"></i> Preview
                                    </button>
                                <?php elseif ($can_preview && $file_ext === 'pdf'): ?>
                                    <a href="<?php echo htmlspecialchars($file_path); ?>" target="_blank" class="btn btn-outline-primary rounded-pill">
                                        <i class="fas fa-external-link-alt me-1"></i> View
                                    </a>
                                <?php endif; ?>
                                <a href="<?php echo htmlspecialchars($file_path); ?>" download class="btn btn-outline-light rounded-pill">
                                    <i class="fas fa-download me-1"></i> Download
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($can_preview && in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                    <!-- Image Preview Modal -->
                    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content bg-dark text-white">
                                <div class="modal-header border-secondary">
                                    <h5 class="modal-title"><?php echo htmlspecialchars($file_name); ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center p-0">
                                    <img src="<?php echo htmlspecialchars($file_path); ?>" alt="Notice Attachment" class="img-fluid" style="max-height: 70vh;">
                                </div>
                                <div class="modal-footer border-secondary">
                                    <a href="<?php echo htmlspecialchars($file_path); ?>" download class="btn btn-primary">
                                        <i class="fas fa-download me-2"></i>Download
                                    </a>
                                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">
                                        <i class="fas fa-times me-2"></i>Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const modal = document.getElementById('imagePreviewModal');
                        if (modal) {
                            const bsModal = new bootstrap.Modal(modal);
                            
                            // Close when clicking the close button
                            const closeButtons = modal.querySelectorAll('[data-bs-dismiss="modal"]');
                            closeButtons.forEach(button => {
                                button.addEventListener('click', function() {
                                    bsModal.hide();
                                });
                            });
                            
                            // Close when clicking outside the modal
                            modal.addEventListener('click', function(e) {
                                if (e.target === modal) {
                                    bsModal.hide();
                                }
                            });
                            
                            // Close with Escape key
                            document.addEventListener('keydown', function(e) {
                                if (e.key === 'Escape') {
                                    bsModal.hide();
                                }
                            });
                        }
                    });
                    </script>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>