<?php
// admin/staff.php (Admin Only)
require_once '../config/db.php';
require_once '../auth/session.php';
checkLogin();
restrictToAdmin();

$pageTitle = "Staff Management";

// Handle Add Staff
if (isset($_POST['add_staff'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];
    
    try {
        // The DB requires a 'username' which is UNIQUE and NOT NULL. Generate one from the email.
        $username = substr(explode('@', $email)[0], 0, 40) . '_' . rand(1000, 9999);
        
        $stmt = $pdo->prepare("INSERT INTO staff_users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $username, $email, $password, $role]);
        header("Location: staff.php?msg=added");
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "Email already exists.";
        } else {
            $error = "Error adding staff member.";
        }
    }
}

// Handle Status Toggle
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    try {
        $stmt = $pdo->prepare("UPDATE staff_users SET status = NOT status WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: staff.php?msg=updated");
        exit();
    } catch (PDOException $e) {
        $error = "Error updating status.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($id == $_SESSION['user_id']) {
        $error = "You cannot delete your own account.";
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM staff_users WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: staff.php?msg=deleted");
            exit();
        } catch (PDOException $e) {
            $error = "Error deleting staff member.";
        }
    }
}

try {
    $stmt = $pdo->query("SELECT s.*, COUNT(a.id) as article_count 
                        FROM staff_users s 
                        LEFT JOIN articles a ON s.id = a.author_id 
                        GROUP BY s.id 
                        ORDER BY s.created_at DESC");
    $staffMembers = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold">Staff Management</h2>
        <p class="text-muted">Manage editorial team members</p>
    </div>
    <div class="col-md-6 text-md-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-user-plus me-2"></i>Add Staff</button>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <?php 
        if ($_GET['msg'] == 'added') echo "Staff member added successfully!";
        if ($_GET['msg'] == 'updated') echo "Staff status updated!";
        if ($_GET['msg'] == 'deleted') echo "Staff member deleted!";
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
                        <th class="ps-4">Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Articles</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staffMembers as $staff): ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?php echo htmlspecialchars($staff['name']); ?></td>
                        <td><?php echo htmlspecialchars($staff['email']); ?></td>
                        <td>
                            <span class="badge <?php echo $staff['role'] == 'admin' ? 'bg-danger' : 'bg-info'; ?>">
                                <?php echo ucfirst($staff['role']); ?>
                            </span>
                        </td>
                        <td><?php echo $staff['article_count']; ?> articles</td>
                        <td>
                            <span class="badge <?php echo $staff['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                                <?php echo $staff['status'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($staff['created_at'])); ?></td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-warning" onclick="confirmToggle(<?php echo $staff['id']; ?>)" title="Toggle Status"><i class="fas fa-power-off"></i></button>
                                <?php if ($staff['id'] != $_SESSION['user_id']): ?>
                                <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?php echo $staff['id']; ?>)"><i class="fas fa-trash"></i></button>
                                <?php endif; ?>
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
                    <h5 class="modal-title">Add New Staff Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="writer">Writer</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_staff" class="btn btn-primary">Add Staff</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function confirmToggle(id) {
    if (confirm('Toggle active status for this staff member?')) {
        window.location.href = 'staff.php?toggle=' + id;
    }
}

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this staff member? All their articles will also be deleted.')) {
        window.location.href = 'staff.php?delete=' + id;
    }
}
</script>

<?php include '../includes/footer.php'; ?>
