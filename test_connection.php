<?php
// test_connection.php - Database Connection Test
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

// Database credentials
$host = 'localhost';
$db   = 'vishwa_kannada_naadi';
$user = 'root';
$pass = '';

echo "<p><strong>Testing connection to:</strong></p>";
echo "<ul>";
echo "<li>Host: $host</li>";
echo "<li>Database: $db</li>";
echo "<li>User: $user</li>";
echo "</ul>";

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    echo "<p style='color: green;'><strong>✓ Database connection successful!</strong></p>";
    
    // Check if staff_users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'staff_users'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'><strong>✓ Table 'staff_users' exists</strong></p>";
        
        // Check for admin user
        $stmt = $pdo->query("SELECT id, name, email, role, status FROM staff_users WHERE role = 'admin'");
        $admins = $stmt->fetchAll();
        
        if (count($admins) > 0) {
            echo "<p style='color: green;'><strong>✓ Admin user(s) found:</strong></p>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>";
            foreach ($admins as $admin) {
                echo "<tr>";
                echo "<td>{$admin['id']}</td>";
                echo "<td>{$admin['name']}</td>";
                echo "<td>{$admin['email']}</td>";
                echo "<td>{$admin['role']}</td>";
                echo "<td>" . ($admin['status'] ? 'Active' : 'Inactive') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Test password verification
            echo "<h3>Testing Password Verification</h3>";
            $stmt = $pdo->query("SELECT password FROM staff_users WHERE email = 'admin@vishwakkannada.com'");
            $user = $stmt->fetch();
            
            if ($user) {
                $testPassword = 'admin123';
                if (password_verify($testPassword, $user['password'])) {
                    echo "<p style='color: green;'><strong>✓ Password 'admin123' is CORRECT!</strong></p>";
                } else {
                    echo "<p style='color: red;'><strong>✗ Password verification FAILED!</strong></p>";
                    echo "<p>The stored hash is: " . substr($user['password'], 0, 30) . "...</p>";
                }
            } else {
                echo "<p style='color: red;'><strong>✗ User with email 'admin@vishwakkannada.com' not found!</strong></p>";
            }
            
        } else {
            echo "<p style='color: red;'><strong>✗ No admin users found!</strong></p>";
            echo "<p>Please import database.sql file</p>";
        }
        
    } else {
        echo "<p style='color: red;'><strong>✗ Table 'staff_users' does NOT exist!</strong></p>";
        echo "<p>Please import database.sql file in phpMyAdmin</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>✗ Connection failed:</strong> " . $e->getMessage() . "</p>";
    
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "<p><strong>Solution:</strong></p>";
        echo "<ol>";
        echo "<li>Go to <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>";
        echo "<li>Click 'New' in the left sidebar</li>";
        echo "<li>Database name: <strong>vishwa_kannada_naadi</strong></li>";
        echo "<li>Click 'Create'</li>";
        echo "<li>Select the database and click 'Import'</li>";
        echo "<li>Choose database.sql file and click 'Go'</li>";
        echo "</ol>";
    }
}

echo "<hr>";
echo "<h3>Login Credentials to Use:</h3>";
echo "<p><strong>Email:</strong> admin@vishwakkannada.com</p>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "<p><a href='index.php'>← Back to Login</a></p>";
?>
