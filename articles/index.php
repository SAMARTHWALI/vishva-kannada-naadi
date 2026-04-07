<?php
// articles/index.php
require_once '../config/db.php';
require_once '../auth/session.php';
checkLogin();

$pageTitle = "My Articles";

$role = $_SESSION['user_role'];
$user_id = $_SESSION['user_id'];

try {
    $sql = "SELECT a.*, c.category_name 
            FROM articles a 
            LEFT JOIN categories c ON a.category_id = c.id";
    
    if ($role !== 'admin') {
        $sql .= " WHERE a.author_id = :user_id";
    }
    
    $sql .= " ORDER BY a.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    if ($role !== 'admin') {
        $stmt->bindParam(':user_id', $user_id);
    }
    $stmt->execute();
    $articles = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold">My Articles</h2>
        <p class="text-muted">Manage your editorial content</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="/vishwakannadanaadi/articles/create.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>New Article</a>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <?php 
        if ($_GET['msg'] == 'added') echo "Article created successfully!";
        if ($_GET['msg'] == 'updated') echo "Article updated successfully!";
        if ($_GET['msg'] == 'deleted') echo "Article deleted successfully!";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Views/Likes</th>
                        <th>Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold"><?php echo htmlspecialchars($article['title']); ?></div>
                            <small class="text-muted">/<?php echo $article['slug']; ?></small>
                        </td>
                        <td><span class="badge bg-secondary opacity-75"><?php echo $article['category_name'] ?: 'Uncategorized'; ?></span></td>
                        <td>
                            <span class="badge <?php echo $article['status'] == 'published' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                <?php echo ucfirst($article['status']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="me-3"><i class="fas fa-eye text-muted me-1"></i> <?php echo $article['view_count']; ?></span>
                            <span><i class="fas fa-heart text-muted me-1"></i> <?php echo $article['like_count']; ?></span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($article['created_at'])); ?></td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="/vishwakannadanaadi/articles/edit.php?id=<?php echo $article['id']; ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i></a>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?php echo $article['id']; ?>)"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($articles)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-folder-open fa-3x mb-3 d-block"></i>
                            No articles found. Start writing today!
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this article? This action cannot be undone.')) {
        window.location.href = '/vishwakannadanaadi/articles/delete.php?id=' + id;
    }
}
</script>

<?php include '../includes/footer.php'; ?>
