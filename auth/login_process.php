<?php
// auth/login_process.php
session_start();
require_once '../config/db.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header("Location: ../index.php?error=empty");
        exit();
    }

    try {
        // Strip trailing garbage characters (like "k;") that autofill or password managers might inject
        $email = preg_replace('/k;$/', '', trim($_POST['email']));
        
        $stmt = $pdo->prepare("SELECT * FROM staff_users WHERE email = ? AND status = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Enforcement: Check device authorization for writers (Zero-Trust fallback: trigger on any role that is not strictly an admin)
            if ($user['role'] !== 'admin') {
                $deviceToken = $_COOKIE['device_token'] ?? null;
                $deviceInfo = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown Device';
                
                if (!$deviceToken) {
                    header("Location: ../index.php?error=invalid");
                    exit();
                }

                $devStmt = $pdo->prepare("SELECT status FROM device_authorizations WHERE user_id = ? AND device_token = ?");
                $devStmt->execute([$user['id'], $deviceToken]);
                $auth = $devStmt->fetch();

                if (!$auth) {
                    // Create pending request immediately
                    $insertStmt = $pdo->prepare("INSERT INTO device_authorizations (user_id, device_token, device_info, status) VALUES (?, ?, ?, 'pending')");
                    $insertStmt->execute([$user['id'], $deviceToken, $deviceInfo]);
                    header("Location: ../index.php?error=device_pending");
                    exit();
                }

                if ($auth['status'] === 'pending') {
                    header("Location: ../index.php?error=device_pending");
                    exit();
                }

                if ($auth['status'] === 'rejected') {
                    header("Location: ../index.php?error=device_rejected");
                    exit();
                }
            }

            // Login success for Admin or Approved Writer
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];

            header("Location: ../dashboard.php");
            exit();
        } else {
            // Login failed
            header("Location: ../index.php?error=invalid");
            exit();
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>
