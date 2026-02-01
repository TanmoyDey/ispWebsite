<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Password Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #1e40af; }
        .success { background: #d1fae5; padding: 15px; border-left: 4px solid #10b981; margin: 10px 0; }
        .error { background: #fee2e2; padding: 15px; border-left: 4px solid #ef4444; margin: 10px 0; }
        .info { background: #dbeafe; padding: 15px; border-left: 4px solid #3b82f6; margin: 10px 0; }
        code { background: #f3f4f6; padding: 2px 6px; border-radius: 3px; }
        button { background: #1e40af; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #1e3a8a; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Admin Login Test</h1>
        
        <?php
        require_once 'config.php';
        
        $testPassword = 'admin123';
        $correctHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        
        echo "<div class='info'><strong>Testing Password:</strong> <code>$testPassword</code></div>";
        
        // Test if password_verify works
        if (password_verify($testPassword, $correctHash)) {
            echo "<div class='success'>✅ Password verification works correctly!</div>";
        } else {
            echo "<div class='error'>❌ Password verification failed!</div>";
        }
        
        // Check database
        try {
            $stmt = $pdo->query("SELECT username, password FROM admins WHERE username = 'admin'");
            $admin = $stmt->fetch();
            
            if ($admin) {
                echo "<div class='success'>✅ Admin user found in database</div>";
                echo "<div class='info'><strong>Username:</strong> <code>{$admin['username']}</code></div>";
                
                // Test the password from database
                if (password_verify($testPassword, $admin['password'])) {
                    echo "<div class='success'>✅ Database password is correct! You can login now.</div>";
                    echo "<div class='info'>";
                    echo "<strong>Login Credentials:</strong><br>";
                    echo "Username: <code>admin</code><br>";
                    echo "Password: <code>admin123</code><br><br>";
                    echo "<a href='admin/index.php'><button>Go to Admin Login →</button></a>";
                    echo "</div>";
                } else {
                    echo "<div class='error'>❌ Database password doesn't match!</div>";
                    echo "<div class='info'><strong>Fix it:</strong> Click the button below to update the password</div>";
                    
                    if (isset($_GET['fix'])) {
                        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
                        $stmt->execute([$correctHash]);
                        echo "<div class='success'>✅ Password updated! <a href='test_login.php'>Refresh this page</a></div>";
                    } else {
                        echo "<a href='?fix=1'><button>Fix Password Now</button></a>";
                    }
                }
            } else {
                echo "<div class='error'>❌ Admin user not found in database!</div>";
                echo "<div class='info'><strong>Fix it:</strong> Click below to create admin user</div>";
                
                if (isset($_GET['create'])) {
                    $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
                    $stmt->execute(['admin', $correctHash]);
                    echo "<div class='success'>✅ Admin user created! <a href='test_login.php'>Refresh this page</a></div>";
                } else {
                    echo "<a href='?create=1'><button>Create Admin User</button></a>";
                }
            }
            
        } catch (PDOException $e) {
            echo "<div class='error'>❌ Database Error: " . $e->getMessage() . "</div>";
            echo "<div class='info'>Make sure you have imported database.sql first!</div>";
        }
        ?>
        
        <hr style="margin: 30px 0;">
        <div class="info">
            <strong>📝 Steps if still having issues:</strong><br>
            1. Make sure XAMPP MySQL is running<br>
            2. Import <code>database.sql</code> in PHPMyAdmin<br>
            3. Use the "Fix Password" button above<br>
            4. Try logging in at <code>/admin/</code>
        </div>
    </div>
</body>
</html>
