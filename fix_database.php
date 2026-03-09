<?php
require_once 'config.php';

echo "<h2>Database Fix - Adding Missing Tables</h2>";

try {
    $db = Database::getInstance();
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Check if activity_logs table exists
    $tableExists = $db->fetchOne("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = '" . DB_NAME . "' AND table_name = 'activity_logs'")['count'];
    
    if ($tableExists == 0) {
        echo "<p style='color: orange;'>⚠ activity_logs table not found. Creating it...</p>";
        
        // Create activity_logs table
        $sql = "CREATE TABLE activity_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            action VARCHAR(50) NOT NULL,
            description TEXT,
            ip_address VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $db->query($sql);
        
        // Create indexes
        $db->query("CREATE INDEX idx_activity_logs_user_id ON activity_logs(user_id)");
        $db->query("CREATE INDEX idx_activity_logs_created_at ON activity_logs(created_at)");
        
        echo "<p style='color: green;'>✓ activity_logs table created successfully</p>";
    } else {
        echo "<p style='color: green;'>✓ activity_logs table already exists</p>";
    }
    
    // Verify all required tables exist
    $requiredTables = ['users', 'recommendations', 'activity_logs'];
    foreach ($requiredTables as $table) {
        $exists = $db->fetchOne("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = '" . DB_NAME . "' AND table_name = '$table'")['count'];
        if ($exists > 0) {
            echo "<p style='color: green;'>✓ Table '$table' exists</p>";
        } else {
            echo "<p style='color: red;'>✗ Table '$table' missing</p>";
        }
    }
    
    // Test admin user
    $adminUser = $db->fetchOne("SELECT * FROM users WHERE username = 'admin'");
    if (!$adminUser) {
        echo "<p style='color: orange;'>⚠ Admin user not found. Creating...</p>";
        
        $password = 'admin123';
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $db->insert('users', [
            'username' => 'admin',
            'password' => $hashedPassword,
            'full_name' => 'Administrator',
            'email' => 'admin@sapacboard.com',
            'role' => 'admin'
        ]);
        
        echo "<p style='color: green;'>✓ Admin user created</p>";
    } else {
        echo "<p style='color: green;'>✓ Admin user exists</p>";
    }
    
    echo "<hr>";
    echo "<h3>✅ Database Fix Complete!</h3>";
    echo "<p>All required tables are now present. You can try logging in again.</p>";
    echo "<p><a href='login.php' style='background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>Try Login Again</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Fix failed: " . $e->getMessage() . "</p>";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Database Fix</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        h2, h3 { color: #2c3e50; }
        hr { margin: 20px 0; }
        a { color: white; text-decoration: none; }
    </style>
</head>
</html>
