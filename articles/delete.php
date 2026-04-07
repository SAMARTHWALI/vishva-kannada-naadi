<?php
// articles/delete.php
require_once '../config/db.php';
require_once '../auth/session.php';
checkLogin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['user_role'];

    try {
        // Fetch article to check ownership
        $stmt = $pdo->prepare("SELECT author_id FROM articles WHERE id = ?");
        $stmt->execute([$id]);
        $article = $stmt->fetch();

        if ($article) {
            if ($role == 'admin' || $article['author_id'] == $user_id) {
                $delete = $pdo->prepare("DELETE FROM articles WHERE id = ?");
                $delete->execute([$id]);
                header("Location: index.php?msg=deleted");
            } else {
                die("Unauthorized: You can only delete your own articles.");
            }
        } else {
            die("Article not found.");
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
}
?>
