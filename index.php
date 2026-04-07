<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Generate a permanent device tracking cookie for authorization
if (!isset($_COOKIE['device_token'])) {
    $deviceToken = bin2hex(random_bytes(32));
    setcookie('device_token', $deviceToken, time() + (86400 * 365), "/"); // 1 year
    $_COOKIE['device_token'] = $deviceToken; // availability in current request
}
?>
<!DOCTYPE html>
<html lang="kn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Vishva Kannada Naadi CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Kannada:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Noto Sans Kannada', sans-serif;
            color: #fff;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        .login-card h2 {
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            color: #fff;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.8rem;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #4ecca3;
            color: #fff;
            box-shadow: none;
        }
        .btn-primary {
            background: #4ecca3;
            border: none;
            padding: 0.8rem;
            font-weight: 600;
            width: 100%;
            margin-top: 1rem;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #45b393;
            transform: translateY(-2px);
        }
        .brand-logo {
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: #4ecca3;
            margin-bottom: 0.5rem;
        }
        .brand-sub {
            text-align: center;
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-logo">ವಿಶ್ವ ಕನ್ನಡ ನಾಡಿ</div>
    <div class="brand-sub">Staff Editorial CMS</div>
    <h2>Internal Login</h2>
    
    <?php if (isset($_GET['error'])): ?>
        <?php if ($_GET['error'] === 'device_pending'): ?>
            <div class="alert alert-warning py-2 text-center" role="alert" style="font-size: 0.85rem;">
                Login matched, but this new device requires Admin approval.<br><strong>Your request has been sent!</strong>
            </div>
        <?php elseif ($_GET['error'] === 'device_rejected'): ?>
            <div class="alert alert-danger py-2 text-center" role="alert" style="font-size: 0.85rem;">
                Access Denied: This device has been rejected by an Administrator.
            </div>
        <?php else: ?>
            <div class="alert alert-danger py-2 text-center" role="alert" style="font-size: 0.85rem;">
                Invalid email or password.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="auth/login_process.php" method="POST" autocomplete="off">
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required placeholder="name@example.com" autocomplete="off">
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="••••••••">
        </div>
        <button type="submit" name="login" class="btn btn-primary">Login to Dashboard</button>
    </form>
</div>

</body>
</html>
