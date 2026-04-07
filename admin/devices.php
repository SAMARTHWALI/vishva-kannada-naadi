<?php
session_start();
require_once '../config/db.php';
require_once '../auth/session.php';
restrictToAdmin();

// Fetch all devices
$stmt = $pdo->prepare("
    SELECT d.*, u.name as user_name, u.email as user_email 
    FROM device_authorizations d
    JOIN staff_users u ON d.user_id = u.id
    ORDER BY CASE WHEN d.status = 'pending' THEN 1 ELSE 2 END, d.created_at DESC
");
$stmt->execute();
$devices = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="kn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device Approvals | Admin CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Kannada:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content flex-grow-1">
        <?php include '../includes/header.php'; ?>

        <div class="container-fluid py-4">
            <h2 class="mb-4">Writer Device Approvals</h2>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Device status updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead>
                                <tr>
                                    <th>Writer</th>
                                    <th>Email</th>
                                    <th>Browser / OS</th>
                                    <th>Requested At</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($devices) > 0): ?>
                                    <?php foreach ($devices as $d): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($d['user_name']) ?></strong></td>
                                        <td><?= htmlspecialchars($d['user_email']) ?></td>
                                        <td style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= htmlspecialchars($d['device_info']) ?>">
                                            <span class="badge bg-secondary"><?= htmlspecialchars(substr($d['device_info'], 0, 50)) ?>...</span>
                                        </td>
                                        <td><?= date('d M Y H:i', strtotime($d['created_at'])) ?></td>
                                        <td>
                                            <?php if ($d['status'] == 'pending'): ?>
                                                <span class="badge bg-warning text-dark"><i class="material-icons" style="font-size:12px">pending_actions</i> Pending</span>
                                            <?php elseif ($d['status'] == 'approved'): ?>
                                                <span class="badge bg-success"><i class="material-icons" style="font-size:12px">check_circle</i> Approved</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><i class="material-icons" style="font-size:12px">block</i> Rejected</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if ($d['status'] !== 'approved'): ?>
                                                <a href="device_action.php?id=<?= $d['id'] ?>&action=approve" class="btn btn-sm btn-success">Approve</a>
                                            <?php endif; ?>
                                            <?php if ($d['status'] !== 'rejected'): ?>
                                                <a href="device_action.php?id=<?= $d['id'] ?>&action=reject" class="btn btn-sm btn-danger ms-1">Reject</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No device authorization requests found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
