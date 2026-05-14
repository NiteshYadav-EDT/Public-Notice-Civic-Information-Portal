<?php
require_once '../security/auth_check.php';
require_once '../config/db.php';
require_once '../includes/header.php';

checkData('officer');

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $category_id = intval($_POST['category_id']);
    $expiry = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : NULL;
    $dept_id = $_SESSION['department_id'];
    $user_id = $_SESSION['user_id'];

    $file_path = NULL;

    // File Upload Handling
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $filename = $_FILES['attachment']['name'];
        $filetmp = $_FILES['attachment']['tmp_name'];
        $filesize = $_FILES['attachment']['size'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            if ($filesize < 5000000) { // 5MB limit
                $new_name = uniqid('notice_', true) . "." . $ext;
                $upload_dir = '../assets/uploads/';
                if (!is_dir($upload_dir))
                    mkdir($upload_dir, 0777, true);

                if (move_uploaded_file($filetmp, $upload_dir . $new_name)) {
                    $file_path = 'assets/uploads/' . $new_name;
                } else {
                    $error = "Failed to move uploaded file.";
                }
            } else {
                $error = "File is too large (Max 5MB).";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, PDF allowed.";
        }
    }

    // Process links (only if user is admin/officer)
    $links = [];
    if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'officer']) && 
        !empty($_POST['link_titles']) && !empty($_POST['link_urls'])) {
        $titles = $_POST['link_titles'];
        $urls = $_POST['link_urls'];
        
        // Combine titles and URLs into an array of links
        foreach ($titles as $index => $title) {
            if (!empty($title) && !empty($urls[$index])) {
                $links[] = [
                    'title' => trim($title),
                    'url' => trim($urls[$index])
                ];
            }
        }
    }

    if (empty($error)) {
        // Check if we're publishing or saving as draft
        $status = isset($_POST['publish']) ? 'published' : 'draft';
        
        $stmt = $conn->prepare("INSERT INTO notices (title, description, attachment_path, department_id, category_id, created_by, status, expiry_date, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssiisss", $title, $desc, $file_path, $dept_id, $category_id, $user_id, $status, $expiry);

        if ($stmt->execute()) {
            $notice_id = $conn->insert_id;
            
            // Save links if any
            if (!empty($links)) {
                $link_stmt = $conn->prepare("INSERT INTO notice_links (notice_id, title, url) VALUES (?, ?, ?)");
                foreach ($links as $link) {
                    $link_stmt->bind_param("iss", $notice_id, $link['title'], $link['url']);
                    $link_stmt->execute();
                }
                $link_stmt->close();
            }
            
            $msg = $status === 'published' ? 'Notice published successfully!' : 'Notice saved as draft.';
            
            // Redirect to notice list on success
            $_SESSION['success'] = $msg;
            header('Location: index.php');
            exit();
        } else {
            $error = "Database Error: " . $conn->error;
        }
    }
}

// Get Categories
$cats = $conn->query("SELECT * FROM categories");
?>

<div class="row fade-in">
    <div class="col-md-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-white">Create New Notice</h2>
            <a href="index.php" class="btn btn-outline-light"><i class="fas fa-arrow-left me-2"></i>Back</a>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-success glass-card border-success text-success"><?php echo $msg; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger glass-card border-danger text-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="glass-card p-5">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="form-label text-light">Notice Title</label>
                    <input type="text" name="title" class="form-control form-control-glass bg-transparent"
                        placeholder="e.g. Tender for Road Construction" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light">Category</label>
                        <select name="category_id" class="form-control form-control-glass bg-dark text-light" required>
                            <option value="">Select Category</option>
                            <?php while ($c = $cats->fetch_assoc()): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-light">Expiry Date (Optional)</label>
                        <input type="date" name="expiry_date"
                            class="form-control form-control-glass bg-dark text-light">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-light">Description / Details</label>
                    <textarea name="description" class="form-control form-control-glass bg-transparent" rows="6"
                        required></textarea>
                </div>

                <div class="mb-5">
                    <label class="form-label text-light">Attachment (PDF, JPG, PNG)</label>
                    <input type="file" name="attachment" class="form-control form-control-glass bg-transparent">
                    <div class="form-text text-secondary">Max 5MB. Leave empty if just a text notice.</div>
                </div>

                <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'officer'])): ?>
                <!-- Related Links Section - Only for Admins and Officers -->
                <div class="mb-5">
                    <label class="form-label text-light">Related Links (Optional)</label>
                    <div id="links-container" class="glass-card p-4 bg-black bg-opacity-25 mb-3">
                        <!-- Links will be added here dynamically -->
                        <div class="link-entry mb-3">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <input type="text" name="link_titles[]" class="form-control form-control-glass" placeholder="Link Title" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="url" name="link_urls[]" class="form-control form-control-glass" placeholder="https://example.com" required>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-outline-danger btn-remove-link w-100" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="add-link-btn" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-plus me-1"></i> Add Another Link
                    </button>
                </div>
                <?php endif; ?>

                <div class="d-grid gap-3">
                    <div class="d-flex gap-3">
                        <button type="submit" name="save_draft" class="btn btn-outline-light btn-lg flex-grow-1">
                            <i class="fas fa-save me-2"></i>Save as Draft
                        </button>
                        <button type="submit" name="publish" class="btn btn-neon btn-lg flex-grow-1">
                            <i class="fas fa-paper-plane me-2"></i>Publish Now
                        </button>
                    </div>
                    <div class="text-center text-secondary small">
                        Drafts can be published later from "My Notices"
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Link Template (Hidden) -->
<template id="link-template">
    <div class="link-entry mb-3">
        <div class="row g-3">
            <div class="col-md-5">
                <input type="text" name="link_titles[]" class="form-control form-control-glass" placeholder="Link Title" required>
            </div>
            <div class="col-md-6">
                <input type="url" name="link_urls[]" class="form-control form-control-glass" placeholder="https://example.com" required>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-remove-link w-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('links-container');
    const addButton = document.getElementById('add-link-btn');
    const template = document.getElementById('link-template');
    
    // Add new link field
    addButton.addEventListener('click', function() {
        const clone = template.content.cloneNode(true);
        container.appendChild(clone);
        
        // Enable remove buttons when there's more than one link
        updateRemoveButtons();
    });
    
    // Remove link field
    container.addEventListener('click', function(e) {
        if (e.target.closest('.btn-remove-link') && !e.target.closest('.btn-remove-link').disabled) {
            e.target.closest('.link-entry').remove();
            updateRemoveButtons();
        }
    });
    
    function updateRemoveButtons() {
        const removeButtons = container.querySelectorAll('.btn-remove-link');
        removeButtons.forEach(btn => {
            btn.disabled = removeButtons.length <= 1;
        });
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>