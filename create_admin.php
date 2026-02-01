<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Create New Admin</title>
    <style>
        body { font-family: Arial; padding: 40px; background: #1e40af; }
        .box { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #1e40af; text-align: center; }
        .success { background: #d1fae5; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .error { background: #fee2e2; padding: 15px; border-radius: 5px; margin: 20px 0; }
        button { background: #1e40af; color: white; padding: 15px 30px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        button:hover { background: #1e3a8a; }
        code { background: #f3f4f6; padding: 3px 8px; border-radius: 3px; }
        .info { background: #dbeafe; padding: 15px; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="box">
        <h1>🔧 Admin User Setup</h1>
        
        <?php
        if (isset($_POST['create'])) {
            require_once 'config.php';
            
            $username = 'admin';
            $password = 'admin123';
            
            // Create a fresh hash
            $hash = password_hash($password, PASSWORD_DEFAULT);
            
            try {
                // Delete old admin if exists
                $pdo->exec("DELETE FROM admins WHERE username = 'admin'");
                
                // Insert new admin
                $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
                $stmt->execute([$username, $hash]);
                
                // Verify it was created
                $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
                $stmt->execute([$username]);
                $admin = $stmt->fetch();
                
                if ($admin && password_verify($password, $admin['password'])) {
                    echo '<div class="success">';
                    echo '<h2 style="margin-top:0;">✅ সফল!</h2>';
                    echo '<p><strong>Admin user তৈরি হয়েছে এবং টেস্ট করা হয়েছে!</strong></p>';
                    echo '<hr>';
                    echo '<p><strong>Login Credentials:</strong></p>';
                    echo '<p>Username: <code>admin</code><br>';
                    echo 'Password: <code>admin123</code></p>';
                    echo '<hr>';
                    echo '<a href="admin/index.php" style="text-decoration:none;"><button type="button">Admin Login এ যান →</button></a>';
                    echo '</div>';
                } else {
                    echo '<div class="error">❌ Something went wrong. Please try again.</div>';
                }
                
            } catch (PDOException $e) {
                echo '<div class="error">❌ Error: ' . $e->getMessage() . '</div>';
            }
            
        } else {
        ?>
        
        <div class="info">
            <p><strong>এই টুলটি করবে:</strong></p>
            <ul>
                <li>পুরাতন admin user মুছে ফেলবে</li>
                <li>নতুন admin user তৈরি করবে</li>
                <li>Password টেস্ট করবে</li>
                <li>নিশ্চিত করবে যে login কাজ করবে</li>
            </ul>
        </div>
        
        <form method="POST">
            <button type="submit" name="create">Create Admin User</button>
        </form>
        
        <?php } ?>
    </div>
</body>
</html>
