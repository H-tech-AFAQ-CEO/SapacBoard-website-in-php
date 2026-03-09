<?php
require_once 'config.php';

echo "<h2>SapacBoard Setup</h2>";

try {
    $db = Database::getInstance();
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Check if admin user exists
    $adminUser = $db->fetchOne("SELECT * FROM users WHERE username = ?", [ADMIN_USERNAME]);
    
    if (!$adminUser) {
        echo "<p style='color: orange;'>⚠ Admin user not found. Creating admin user...</p>";
        
        // Create admin user with correct password hash
        $password = ADMIN_PASSWORD;
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $db->insert('users', [
            'username' => ADMIN_USERNAME,
            'password' => $hashedPassword,
            'full_name' => 'Administrator',
            'email' => 'admin@sapacboard.com',
            'role' => 'admin'
        ]);
        
        echo "<p style='color: green;'>✓ Admin user created successfully</p>";
        echo "<p><strong>Username:</strong> " . ADMIN_USERNAME . "</p>";
        echo "<p><strong>Password:</strong> " . ADMIN_PASSWORD . "</p>";
    } else {
        echo "<p style='color: green;'>✓ Admin user already exists</p>";
        
        // Verify the password hash
        if (password_verify(ADMIN_PASSWORD, $adminUser['password'])) {
            echo "<p style='color: green;'>✓ Admin password verification successful</p>";
        } else {
            echo "<p style='color: red;'>✗ Admin password verification failed. Updating password...</p>";
            
            // Update the password
            $hashedPassword = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);
            $db->update('users', ['password' => $hashedPassword], 'username = ?', [ADMIN_USERNAME]);
            echo "<p style='color: green;'>✓ Admin password updated successfully</p>";
        }
    }
    
    // Check if recommendations table exists and has data
    $recommendationsCount = $db->fetchOne("SELECT COUNT(*) as count FROM recommendations")['count'];
    echo "<p style='color: green;'>✓ Recommendations table exists with $recommendationsCount records</p>";
    
    if ($recommendationsCount == 0) {
        echo "<p style='color: orange;'>⚠ No sample data found. You can add recommendations through the admin panel.</p>";
    }
    
    echo "<hr>";
    echo "<h3>Setup Complete!</h3>";
    echo "<p>You can now login to the system:</p>";
    echo "<ul>";
    echo "<li><strong>URL:</strong> <a href='login.php'>login.php</a></li>";
    echo "<li><strong>Username:</strong> " . ADMIN_USERNAME . "</li>";
    echo "<li><strong>Password:</strong> " . ADMIN_PASSWORD . "</li>";
    echo "</ul>";
    echo "<p><a href='login.php' style='background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>Go to Login</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Setup failed: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in config.php</p>";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>SapacBoard Setup</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        h2 { color: #2c3e50; }
        h3 { color: #27ae60; }
        hr { margin: 20px 0; }
        ul { background: #f8f9fa; padding: 15px; border-radius: 4px; }
        li { margin: 5px 0; }
    </style>
</head>
</html>
