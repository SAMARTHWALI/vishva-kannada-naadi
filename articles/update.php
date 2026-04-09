<?php
// articles/update.php
require_once '../config/db.php';
require_once '../auth/session.php';
require_once '../includes/push_notification.php';
checkLogin();

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']);
    $content = $_POST['content'];
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];
    $video_type = $_POST['video_type'];
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['user_role'];
    
    $featured_image = $_POST['existing_image'];
    $video_url = $_POST['existing_video'];

    // Permission check
    try {
        $stmt = $pdo->prepare("SELECT author_id FROM articles WHERE id = ?");
        $stmt->execute([$id]);
        $article = $stmt->fetch();
        
        if (!$article) {
            die("Article not found.");
        }
        
        if ($role !== 'admin' && $article['author_id'] != $user_id) {
            die("Unauthorized: You can only edit your own articles.");
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }

    // Handle Image Upload
    if (!empty($_FILES['featured_image']['name'])) {
        $imgName = time() . '_' . $_FILES['featured_image']['name'];
        $imgPath = '../assets/uploads/images/' . $imgName;
        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $imgPath)) {
            $featured_image = '/assets/uploads/images/' . $imgName;
        }
    }

    // Handle Video
    if ($video_type == 'youtube') {
        $video_url = $_POST['youtube_url'];
    } elseif ($video_type == 'upload' && !empty($_FILES['video_file']['name'])) {
        $vidName = time() . '_' . $_FILES['video_file']['name'];
        $vidPath = '../assets/uploads/videos/' . $vidName;
        if (move_uploaded_file($_FILES['video_file']['tmp_name'], $vidPath)) {
            $video_url = '/assets/uploads/videos/' . $vidName;
        }
    } elseif ($video_type == 'none') {
        $video_url = null;
    }

    try {
        $stmt = $pdo->prepare("UPDATE articles SET title = ?, slug = ?, content = ?, featured_image = ?, video_url = ?, video_type = ?, category_id = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $slug, $content, $featured_image, $video_url, $video_type, $category_id, $status, $id]);
        
        // Send Push Notification if status is published
        if ($status === 'published') {
            sendFCMNotification($title, $content, $id);
        }

        header("Location: index.php?msg=updated");
        exit();
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>
" . $e->getMessage());
    }
}
?>
