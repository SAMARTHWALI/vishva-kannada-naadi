<?php
// includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['user_role'];
?>
<nav id="sidebar">
    <div class="sidebar-header">
        <h3>ವಿಶ್ವ ಕನ್ನಡ ನಾಡಿ</h3>
        <small class="text-muted">Editorial CMS</small>
    </div>

    <ul class="list-unstyled components">
        <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="/vishwakannadanaadi/dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
        </li>
        <li class="<?php echo $current_page == 'create.php' ? 'active' : ''; ?>">
            <a href="/vishwakannadanaadi/articles/create.php"><i class="fas fa-pen-nib"></i> Write Article</a>
        </li>
        <li class="<?php echo ($current_page == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'articles') !== false) ? 'active' : ''; ?>">
            <a href="/vishwakannadanaadi/articles/index.php"><i class="fas fa-file-alt"></i> My Articles</a>
        </li>

        <?php if ($role == 'admin'): ?>
        <li class="<?php echo $current_page == 'all_articles.php' ? 'active' : ''; ?>">
            <a href="/vishwakannadanaadi/articles/all_articles.php"><i class="fas fa-newspaper"></i> All Articles</a>
        </li>
        <li class="<?php echo $current_page == 'categories.php' ? 'active' : ''; ?>">
            <a href="/vishwakannadanaadi/categories/index.php"><i class="fas fa-tags"></i> Categories</a>
        </li>
        <li class="<?php echo $current_page == 'staff.php' ? 'active' : ''; ?>">
            <a href="/vishwakannadanaadi/admin/staff.php"><i class="fas fa-users-cog"></i> Staff Management</a>
        </li>
        <li class="<?php echo $current_page == 'devices.php' ? 'active' : ''; ?>">
            <a href="/vishwakannadanaadi/admin/devices.php"><i class="fas fa-laptop-house"></i> Device Approvals</a>
        </li>
        <?php endif; ?>

        <li class="<?php echo $current_page == 'media.php' ? 'active' : ''; ?>">
            <a href="/vishwakannadanaadi/media/index.php"><i class="fas fa-images"></i> Media Library</a>
        </li>
        
        <li class="mt-4">
            <a href="/vishwakannadanaadi/auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </li>
    </ul>
</nav>
