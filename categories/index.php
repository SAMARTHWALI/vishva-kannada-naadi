<?php
// categories/index.php (Admin Only)
require_once '../config/db.php';
require_once '../auth/session.php';
checkLogin();
restrictToAdmin();

$pageTitle = "Categories";

// Handle Add/Edit/Delete
if (isset($_POST['add_category'])) {
    $name = trim($_POST['category_name']);
    try {
        $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->execute([$name]);
        header("Location: index.php?msg=added");
        exit();
    } catch (PDOException $e) {
        $error = "Error adding category.";
    }
}

if (isset($_POST['edit_category'])) {
    $id = $_POST['id'];
    $name = trim($_POST['category_name']);
    try {
        $stmt = $pdo->prepare("UPDATE categories SET category_name = ? WHERE id = ?");
        $stmt->execute([$name, $id]);
        header("Location: index.php?msg=updated");
        exit();
    } catch (PDOException $e) {
        $error = "Error updating category.";
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?msg=deleted");
        exit();
    } catch (PDOException $e) {
        $error = "Cannot delete category that has articles.";
    }
}

try {
    $stmt = $pdo->query("SELECT c.*, COUNT(a.id) as article_count 
                        FROM categories c 
                        LEFT JOIN articles a ON c.id = a.category_id 
                        GROUP BY c.id 
                        ORDER BY c.category_name ASC");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold">Manage Categories</h2>
        <p class="text-muted">Organize your editorial content</p>
    </div>
    <div class="col-md-6 text-md-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-2"></i>Add Category</button>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <?php 
        if ($_GET['msg'] == 'added') echo "Category added successfully!";
        if ($_GET['msg'] == 'updated') echo "Category updated successfully!";
        if ($_GET['msg'] == 'deleted') echo "Category deleted successfully!";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Category Name</th>
                        <th>Article Count</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?php echo htmlspecialchars($cat['category_name']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo $cat['article_count']; ?> articles</span></td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary" onclick="editCategory(<?php echo $cat['id']; ?>, '<?php echo htmlspecialchars($cat['category_name'], ENT_QUOTES); ?>')"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?php echo $cat['id']; ?>)"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category_name" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category_name" id="edit_name" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_category" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCategory(id, name) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this category?')) {
        window.location.href = 'index.php?delete=' + id;
    }
}
</script>

<?php include '../includes/footer.php'; ?>
