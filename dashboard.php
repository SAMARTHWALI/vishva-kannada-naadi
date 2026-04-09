<?php
// dashboard.php
require_once 'auth/session.php';
checkLogin();
require_once 'config/db.php';
$pageTitle = "Dashboard";

$userId = (int)$_SESSION['user_id'];
$role = $_SESSION['user_role'];

// Fetch Analytics
try {
    if ($role === 'admin') {
        // Total Articles
        $stmt = $pdo->query("SELECT COUNT(*) FROM articles");
        $totalArticles = $stmt->fetchColumn();

        // Drafts
        $stmt = $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'draft'");
        $draftCount = $stmt->fetchColumn();

        // Published
        $stmt = $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'published'");
        $publishedCount = $stmt->fetchColumn();

        // Total Views
        $stmt = $pdo->query("SELECT SUM(view_count) FROM articles");
        $totalViews = $stmt->fetchColumn() ?: 0;

        // Total Likes
        $stmt = $pdo->query("SELECT SUM(like_count) FROM articles");
        $totalLikes = $stmt->fetchColumn() ?: 0;

        // Recent Articles
        $stmt = $pdo->query("SELECT a.*, c.category_name, u.name as author_name 
                            FROM articles a 
                            LEFT JOIN categories c ON a.category_id = c.id 
                            LEFT JOIN staff_users u ON a.author_id = u.id 
                            ORDER BY a.created_at DESC LIMIT 5");
        $recentArticles = $stmt->fetchAll();
    } else {
        // Writer Stats
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE author_id = ?");
        $stmt->execute([$userId]);
        $totalArticles = $stmt->fetchColumn();

        // Drafts
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE status = 'draft' AND author_id = ?");
        $stmt->execute([$userId]);
        $draftCount = $stmt->fetchColumn();

        // Published
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE status = 'published' AND author_id = ?");
        $stmt->execute([$userId]);
        $publishedCount = $stmt->fetchColumn();

        // Total Views
        $stmt = $pdo->prepare("SELECT SUM(view_count) FROM articles WHERE author_id = ?");
        $stmt->execute([$userId]);
        $totalViews = $stmt->fetchColumn() ?: 0;

        // Total Likes
        $stmt = $pdo->prepare("SELECT SUM(like_count) FROM articles WHERE author_id = ?");
        $stmt->execute([$userId]);
        $totalLikes = $stmt->fetchColumn() ?: 0;

        // Recent Articles
        $stmt = $pdo->prepare("SELECT a.*, c.category_name, u.name as author_name 
                            FROM articles a 
                            LEFT JOIN categories c ON a.category_id = c.id 
                            LEFT JOIN staff_users u ON a.author_id = u.id 
                            WHERE a.author_id = ? 
                            ORDER BY a.created_at DESC LIMIT 5");
        $stmt->execute([$userId]);
        $recentArticles = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Dashboard Overview</h2>
        <p class="text-muted">Welcome to Vishva Kannada Naadi staff portal.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-xl-2.4 mb-4">
        <div class="stat-widget shadow-sm">
            <div class="label">Total Articles</div>
            <div class="count"><?php echo $totalArticles; ?></div>
            <i class="fas fa-newspaper text-primary"></i>
        </div>
    </div>
    <div class="col-md-4 col-xl-2.4 mb-4">
        <div class="stat-widget shadow-sm">
            <div class="label">Published</div>
            <div class="count"><?php echo $publishedCount; ?></div>
            <i class="fas fa-check-circle text-success"></i>
        </div>
    </div>
    <div class="col-md-4 col-xl-2.4 mb-4">
        <div class="stat-widget shadow-sm">
            <div class="label">Drafts</div>
            <div class="count"><?php echo $draftCount; ?></div>
            <i class="fas fa-file-edit text-warning"></i>
        </div>
    </div>
    <div class="col-md-6 col-xl-2.4 mb-4">
        <div class="stat-widget shadow-sm">
            <div class="label">Total Views</div>
            <div class="count"><?php echo $totalViews; ?></div>
            <i class="fas fa-eye text-info"></i>
        </div>
    </div>
    <div class="col-md-6 col-xl-2.4 mb-4">
        <div class="stat-widget shadow-sm">
            <div class="label">Total Likes</div>
            <div class="count"><?php echo $totalLikes; ?></div>
            <i class="fas fa-heart text-danger"></i>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex align-items-center">
                <h5 class="card-title mb-0 fw-bold">Recent Articles</h5>
                <a href="/articles/index.php" class="ms-auto btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentArticles as $article): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo htmlspecialchars($article['title']); ?></div>
                                    <small class="text-muted">/<?php echo $article['slug']; ?></small>
                                </td>
                                <td><span class="badge bg-secondary opacity-75"><?php echo $article['category_name'] ?: 'Uncategorized'; ?></span></td>
                                <td><?php echo htmlspecialchars($article['author_name']); ?></td>
                                <td>
                                    <span class="badge <?php echo $article['status'] == 'published' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                        <?php echo ucfirst($article['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($article['created_at'])); ?></td>
                                <td class="text-end pe-4">
                                    <a href="/articles/edit.php?id=<?php echo $article['id']; ?>" class="btn btn-sm btn-light border"><i class="fas fa-edit"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentArticles)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No articles found yet. <a href="/articles/create.php">Create your first article!</a></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
div>
</div>

<?php include 'includes/footer.php'; ?>
