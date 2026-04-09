<?php
// articles/edit.php
require_once '../config/db.php';
require_once '../auth/session.php';
checkLogin();

$pageTitle = "Edit Article";
$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();

    if (!$article) {
        die("Article not found.");
    }

    // Permission check
    if ($role !== 'admin' && $article['author_id'] != $user_id) {
        die("Unauthorized: You can only edit your own articles.");
    }

    $catStmt = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC");
    $categories = $catStmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

$extraStyles = '';
$extraScripts = '
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script src="/assets/js/kannada-ime.js?v=' . time() . '"></script>
<script>
  tinymce.init({
    selector: "#editor",
    plugins: "anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount",
    toolbar: "undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat",
    height: 500,
    branding: false,
    directionality: "ltr",
    setup: function (editor) {
        editor.on("init", function () {
            if (typeof hookTinyMCE === "function") {
                hookTinyMCE(editor, "kannada_toggle_edit");
            }
        });
    }
  });

  document.addEventListener("DOMContentLoaded", function() {
      if (typeof hookKannadaIME === "function") {
          hookKannadaIME("title", "kannada_toggle_edit");
      }
  });
</script>';

include '../includes/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Edit Article</h2>
        <p class="text-muted">Update your article content.</p>
    </div>
</div>

<form action="/articles/update.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
    <input type="hidden" name="existing_image" value="<?php echo $article['featured_image']; ?>">
    <input type="hidden" name="existing_video" value="<?php echo $article['video_url']; ?>">
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">Article Title</label>
                            <div class="form-check form-switch p-0 m-0 d-flex align-items-center">
                                <label class="form-check-label me-5 small fw-bold text-primary" for="kannada_toggle_edit">ಕನ್ನಡ ಟೈಪಿಂಗ್ (Kannada Mode)</label>
                                <input class="form-check-input ms-2" type="checkbox" role="switch" id="kannada_toggle_edit" checked>
                            </div>
                        </div>
                        <input type="text" name="title" id="title" class="form-control form-control-lg" required value="<?php echo htmlspecialchars($article['title']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">URL Slug</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light">vishwakkannada.com/</span>
                            <input type="text" name="slug" id="slug" class="form-control" required value="<?php echo htmlspecialchars($article['slug']); ?>">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Content</label>
                        <textarea name="content" id="editor" style="width: 100%; min-height: 450px; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px;"><?php echo htmlspecialchars($article['content']); ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Publishing</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $article['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?php echo $article['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo $article['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="submit" class="btn btn-primary">Update Article</button>
                        <a href="index.php" class="btn btn-light border">Cancel</a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Media Support</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <?php if ($article['featured_image']): ?>
                            <div class="mb-2">
                                <img src="<?php echo $article['featured_image']; ?>" class="img-fluid rounded border" alt="Current">
                                <small class="text-muted d-block mt-1">Current image</small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label">Video Type</label>
                        <select name="video_type" id="video_type" class="form-select" onchange="toggleVideoInputs()">
                            <option value="none" <?php echo $article['video_type'] == 'none' ? 'selected' : ''; ?>>None</option>
                            <option value="youtube" <?php echo $article['video_type'] == 'youtube' ? 'selected' : ''; ?>>YouTube Embed URL</option>
                            <option value="upload" <?php echo $article['video_type'] == 'upload' ? 'selected' : ''; ?>>Direct Video Upload</option>
                        </select>
                    </div>

                    <div id="youtube_input" class="mb-3 <?php echo $article['video_type'] != 'youtube' ? 'd-none' : ''; ?>">
                        <label class="form-label">YouTube URL</label>
                        <input type="url" name="youtube_url" class="form-control" value="<?php echo $article['video_type'] == 'youtube' ? htmlspecialchars($article['video_url']) : ''; ?>">
                    </div>

                    <div id="video_upload_input" class="mb-3 <?php echo $article['video_type'] != 'upload' ? 'd-none' : ''; ?>">
                        <label class="form-label">Upload Video (MP4/WebM)</label>
                        <?php if ($article['video_type'] == 'upload' && $article['video_url']): ?>
                            <div class="mb-2">
                                <small class="text-muted">Current: <?php echo basename($article['video_url']); ?></small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function toggleVideoInputs() {
    const type = document.getElementById("video_type").value;
    document.getElementById("youtube_input").classList.toggle("d-none", type !== "youtube");
    document.getElementById("video_upload_input").classList.toggle("d-none", type !== "upload");
}
</script>

<?php include '../includes/footer.php'; ?>
