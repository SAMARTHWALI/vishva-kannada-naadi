<?php
// articles/store.php
require_once '../config/db.php';
require_once '../auth/session.php';
require_once '../includes/push_notification.php';
checkLogin();

if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']);
    $content = $_POST['content'];
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];
    $video_type = $_POST['video_type'];
    $author_id = $_SESSION['user_id'];
    
    $featured_image = null;
    $video_url = null;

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
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO articles (title, slug, content, featured_image, video_url, video_type, category_id, author_id, status) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $slug, $content, $featured_image, $video_url, $video_type, $category_id, $author_id, $status]);
        $articleId = $pdo->lastInsertId();

        // Send Push Notification if published
        if ($status === 'published') {
            sendFCMNotification($title, $content, $articleId);
        }
        
        header("Location: index.php?msg=added");
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate slug
            die("Error: The slug '$slug' already exists. Please choose a different title.");
        }
        die("Error: " . $e->getMessage());
    }
}
?>
" . $e->getMessage());
    }
}
?>
