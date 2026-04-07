<?php
// media/index.php
require_once '../config/db.php';
require_once '../auth/session.php';
checkLogin();

$pageTitle = "Media Library";

// Handle Upload
if (isset($_POST['upload'])) {
    $uploaded_by = $_SESSION['user_id'];
    
    if (!empty($_FILES['media_file']['name'])) {
        $file = $_FILES['media_file'];
        $fileName = time() . '_' . $file['name'];
        $fileType = (strpos($file['type'], 'image') !== false) ? 'image' : 'video';
        $uploadDir = ($fileType == 'image') ? '../assets/uploads/images/' : '../assets/uploads/videos/';
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $dbPath = '/vishwakannadanaadi/assets/uploads/' . ($fileType == 'image' ? 'images' : 'videos') . '/' . $fileName;
            
            try {
                $stmt = $pdo->prepare("INSERT INTO media_library (file_name, file_path, file_type, uploaded_by) VALUES (?, ?, ?, ?)");
                $stmt->execute([$fileName, $dbPath, $fileType, $uploaded_by]);
                header("Location: index.php?msg=uploaded");
                exit();
            } catch (PDOException $e) {
                $error = "Database error.";
            }
        } else {
            $error = "Upload failed.";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("SELECT file_path FROM media_library WHERE id = ?");
        $stmt->execute([$id]);
        $media = $stmt->fetch();
        
        if ($media) {
            $delete = $pdo->prepare("DELETE FROM media_library WHERE id = ?");
            $delete->execute([$id]);
            header("Location: index.php?msg=deleted");
            exit();
        }
    } catch (PDOException $e) {
        $error = "Error deleting media.";
    }
}

try {
    $stmt = $pdo->query("SELECT m.*, u.name as uploader_name 
                        FROM media_library m 
                        LEFT JOIN staff_users u ON m.uploaded_by = u.id 
                        ORDER BY m.uploaded_at DESC");
    $mediaFiles = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold">Media Library</h2>
        <p class="text-muted">Manage images and videos</p>
    </div>
    <div class="col-md-6 text-md-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal"><i class="fas fa-upload me-2"></i>Upload Media</button>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <?php 
        if ($_GET['msg'] == 'uploaded') echo "Media uploaded successfully!";
        if ($_GET['msg'] == 'deleted') echo "Media deleted successfully!";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="row">
    <?php foreach ($mediaFiles as $media): ?>
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body p-2">
                <?php if ($media['file_type'] == 'image'): ?>
                    <img src="<?php echo $media['file_path']; ?>" class="img-fluid rounded mb-2" alt="<?php echo $media['file_name']; ?>">
                <?php else: ?>
                    <div class="bg-dark text-white text-center py-5 rounded mb-2">
                        <i class="fas fa-video fa-3x"></i>
                        <p class="mt-2 mb-0 small">Video File</p>
                    </div>
                <?php endif; ?>
                <div class="px-2">
                    <small class="text-muted d-block text-truncate" title="<?php echo $media['file_name']; ?>"><?php echo $media['file_name']; ?></small>
                    <small class="text-muted">By <?php echo $media['uploader_name']; ?></small>
                    <div class="mt-2 d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary flex-fill" onclick="copyPath('<?php echo $media['file_path']; ?>')"><i class="fas fa-copy"></i> Copy URL</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?php echo $media['id']; ?>)"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if (empty($mediaFiles)): ?>
    <div class="col-12">
        <div class="text-center py-5 text-muted">
            <i class="fas fa-images fa-3x mb-3 d-block"></i>
            No media files uploaded yet.
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select File (Image or Video)</label>
                        <input type="file" name="media_file" class="form-control" accept="image/*,video/*" required>
                        <small class="text-muted">Supported: JPG, PNG, WEBP, MP4, WebM</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="upload" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function copyPath(path) {
    navigator.clipboard.writeText(path);
    alert('URL copied to clipboard!');
}

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this media file?')) {
        window.location.href = 'index.php?delete=' + id;
    }
}
</script>

<?php include '../includes/footer.php'; ?>
