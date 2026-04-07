<?php
// debug_login.php - Debug login credentials
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Login Debug</title></head><body>";
echo "<h2>Login Credentials Debug</h2>";

require_once 'config/db.php';

echo "<h3>Step 1: Database Connection</h3>";
try {
    $test = $pdo->query("SELECT 1");
    echo "<p style='color: green;'>✓ Database connected successfully</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    echo "</body></html>";
    exit;
}

echo "<h3>Step 2: Check staff_users table</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM staff_users");
    $result = $stmt->fetch();
    echo "<p style='color: green;'>✓ Found {$result['count']} user(s) in database</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Table error: " . $e->getMessage() . "</p>";
    echo "<p><strong>ACTION NEEDED:</strong> Import database.sql in phpMyAdmin</p>";
    echo "</body></html>";
    exit;
}

echo "<h3>Step 3: Find admin user</h3>";
try {
    $stmt = $pdo->query("SELECT * FROM staff_users WHERE role = 'admin'");
    $admins = $stmt->fetchAll();
    
    if (count($admins) > 0) {
        echo "<p style='color: green;'>✓ Found " . count($admins) . " admin user(s)</p>";
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>Password Hash (first 30 chars)</th></tr>";
        foreach ($admins as $admin) {
            $statusColor = $admin['status'] ? 'green' : 'red';
            echo "<tr>";
            echo "<td>{$admin['id']}</td>";
            echo "<td>{$admin['name']}</td>";
            echo "<td><strong>{$admin['email']}</strong></td>";
            echo "<td style='color: $statusColor;'>" . ($admin['status'] ? 'Active' : 'Inactive') . "</td>";
            echo "<td style='font-family: monospace; font-size: 11px;'>" . substr($admin['password'], 0, 30) . "...</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: red;'>✗ No admin users found!</p>";
        echo "<p><strong>ACTION NEEDED:</strong> Import database.sql in phpMyAdmin</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Query error: " . $e->getMessage() . "</p>";
}

echo "<h3>Step 4: Test exact login credentials</h3>";
$testEmail = 'admin@vishwakkannada.com';
$testPassword = 'admin123';

echo "<p>Testing with:</p>";
echo "<ul>";
echo "<li><strong>Email:</strong> <code>$testEmail</code></li>";
echo "<li><strong>Password:</strong> <code>$testPassword</code></li>";
echo "</ul>";

try {
    $stmt = $pdo->prepare("SELECT * FROM staff_users WHERE email = ? AND status = 1");
    $stmt->execute([$testEmail]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p style='color: green;'>✓ User found with email: {$user['email']}</p>";
        echo "<p>User details:</p>";
        echo "<ul>";
        echo "<li>ID: {$user['id']}</li>";
        echo "<li>Name: {$user['name']}</li>";
        echo "<li>Role: {$user['role']}</li>";
        echo "<li>Status: " . ($user['status'] ? 'Active' : 'Inactive') . "</li>";
        echo "</ul>";
        
        // Test password
        if (password_verify($testPassword, $user['password'])) {
            echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✓✓✓ PASSWORD IS CORRECT! ✓✓✓</p>";
            echo "<p style='background: #d4edda; padding: 15px; border: 2px solid green;'>";
            echo "<strong>The credentials ARE working!</strong><br>";
            echo "Email: <code>admin@vishwakkannada.com</code><br>";
            echo "Password: <code>admin123</code><br><br>";
            echo "If you're still getting login errors, the issue might be:<br>";
            echo "1. You're typing the email/password incorrectly<br>";
            echo "2. There's a browser cache issue (try Ctrl+Shift+R)<br>";
            echo "3. The login form is posting to the wrong file<br>";
            echo "</p>";
        } else {
            echo "<p style='color: red; font-size: 18px; font-weight: bold;'>✗ PASSWORD VERIFICATION FAILED!</p>";
            echo "<p>The password hash in database doesn't match 'admin123'</p>";
            echo "<p><strong>FIX:</strong> Run this SQL in phpMyAdmin:</p>";
            echo "<pre style='background: #f5f5f5; padding: 10px;'>";
            echo "UPDATE staff_users SET password = '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE email = 'admin@vishwakkannada.com';";
            echo "</pre>";
        }
    } else {
        echo "<p style='color: red;'>✗ No user found with email: $testEmail (or user is inactive)</p>";
        echo "<p><strong>FIX:</strong> Run this SQL in phpMyAdmin:</p>";
        echo "<pre style='background: #f5f5f5; padding: 10px;'>";
        echo "INSERT INTO staff_users (name, email, password, role, status) VALUES \n";
        echo "('System Admin', 'admin@vishwakkannada.com', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);";
        echo "</pre>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Quick Actions:</h3>";
echo "<p><a href='index.php' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Try Login Again</a></p>";
echo "<p><a href='http://localhost/phpmyadmin' target='_blank' style='padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>Open phpMyAdmin</a></p>";

echo "</body></html>";
?>
