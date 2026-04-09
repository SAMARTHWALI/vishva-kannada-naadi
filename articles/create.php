<?php
// articles/create.php
require_once '../config/db.php';
require_once '../auth/session.php';
checkLogin();

$pageTitle = "Write Article";

try {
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
            // Hook the self-contained Kannada IME to TinyMCE
            if (typeof hookTinyMCE === "function") {
                hookTinyMCE(editor, "kannada_toggle");
            }
        });
    }
  });

  document.addEventListener("DOMContentLoaded", function() {
      // Initialize Kannada Typing for Title
      if (typeof hookKannadaIME === "function") {
          hookKannadaIME("title", "kannada_toggle");
      }
  });

  function generateSlug(text) {
    return text.toString().toLowerCase()
      .replace(/\s+/g, "-")           // Replace spaces with -
      .replace(/[^\w\-]+/g, "")       // Remove all non-word chars
      .replace(/\-\-+/g, "-")         // Replace multiple - with single -
      .replace(/^-+/, "")             // Trim - from start
      .replace(/-+$/, "");            // Trim - from end
  }

  document.getElementById("title").addEventListener("input", function() {
    document.getElementById("slug").value = generateSlug(this.value);
  });
</script>';

include '../includes/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Create New Article</h2>
        <p class="text-muted">Compose your next big story with Kannada Unicode support.</p>
    </div>
</div>

<form action="/articles/store.php" method="POST" enctype="multipart/form-data">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">Article Title</label>
                            <div class="form-check form-switch p-0 m-0 d-flex align-items-center">
                                <label class="form-check-label me-5 small fw-bold text-primary" for="kannada_toggle">ಕನ್ನಡ ಟೈಪಿಂಗ್ (Kannada Mode)</label>
                                <input class="form-check-input ms-2" type="checkbox" role="switch" id="kannada_toggle" checked>
                            </div>
                        </div>
                        <input type="text" name="title" id="title" class="form-control form-control-lg" required placeholder="Enter article title...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">URL Slug (Auto-generated)</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light">vishwakkannada.com/</span>
                            <input type="text" name="slug" id="slug" class="form-control" required readonly>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Content</label>
                        <textarea name="content" id="editor" style="width: 100%; min-height: 450px; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px;"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Publishing Actions -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Publishing</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft">Save as Draft</option>
                            <option value="published">Publish Immediately</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="submit" class="btn btn-primary">Save Article</button>
                        <a href="index.php" class="btn btn-light border">Cancel</a>
                    </div>
                </div>
            </div>

            <!-- Media Options -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Media Support</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                        <div id="imagePreview" class="mt-2 d-none">
                            <img src="" class="img-fluid rounded border" alt="Preview">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label">Video Type</label>
                        <select name="video_type" id="video_type" class="form-select" onchange="toggleVideoInputs()">
                            <option value="none">None</option>
                            <option value="youtube">YouTube Embed URL</option>
                            <option value="upload">Direct Video Upload</option>
                        </select>
                    </div>

                    <div id="youtube_input" class="mb-3 d-none">
                        <label class="form-label">YouTube URL</label>
                        <input type="url" name="youtube_url" class="form-control" placeholder="https://youtube.com/watch?v=...">
                    </div>

                    <div id="video_upload_input" class="mb-3 d-none">
                        <label class="form-label">Upload Video (MP4/WebM)</label>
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

document.querySelector('input[name="featured_image"]').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('imagePreview');
            preview.querySelector('img').src = e.target.result;
            preview.classList.remove('d-none');
        }
        reader.readAsDataURL(file);
    }
});
</script>

<?php include '../includes/footer.php'; ?>
