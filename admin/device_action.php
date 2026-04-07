<?php
session_start();
require_once '../config/db.php';
require_once '../auth/session.php';
restrictToAdmin();

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $status = 'approved';
    } elseif ($action === 'reject') {
        $status = 'rejected';
    } else {
        header("Location: devices.php");
        exit();
    }

    try {
        $stmt = $pdo->prepare("UPDATE device_authorizations SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        
        header("Location: devices.php?msg=success");
        exit();
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: devices.php");
    exit();
}
?>
