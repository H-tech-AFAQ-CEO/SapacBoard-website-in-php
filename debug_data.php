<?php
require_once 'config.php';

echo "<h2>Debug - Database Data</h2>";

try {
    $db = Database::getInstance();
    $recommendations = $db->fetchAll("SELECT * FROM recommendations ORDER BY meeting_date DESC, id DESC");
    
    echo "<h3>Total Records: " . count($recommendations) . "</h3>";
    
    if (empty($recommendations)) {
        echo "<p style='color: red;'>No recommendations found in database!</p>";
        
        // Check if table exists
        $tableExists = $db->fetchOne("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = '" . DB_NAME . "' AND table_name = 'recommendations'")['count'];
        echo "<p>Table exists: " . ($tableExists > 0 ? 'Yes' : 'No') . "</p>";
        
        if ($tableExists > 0) {
            // Show table structure
            $columns = $db->fetchAll("DESCRIBE recommendations");
            echo "<h4>Table Structure:</h4>";
            echo "<table border='1'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
            foreach ($columns as $col) {
                echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
            }
            echo "</table>";
        }
    } else {
        echo "<h4>Sample Data (First 3 records):</h4>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        
        // Show headers
        if (!empty($recommendations)) {
            echo "<tr style='background: #2c3e50; color: white;'>";
            foreach (array_keys($recommendations[0]) as $key) {
                echo "<th style='padding: 5px; text-align: right;'>$key</th>";
            }
            echo "</tr>";
            
            // Show first 3 records
            for ($i = 0; $i < min(3, count($recommendations)); $i++) {
                echo "<tr>";
                foreach ($recommendations[$i] as $value) {
                    echo "<td style='padding: 5px; text-align: right;'>" . htmlspecialchars($value ?? '') . "</td>";
                }
                echo "</tr>";
            }
        }
        
        echo "</table>";
        
        // Show JSON output
        echo "<h4>JSON Output (First record):</h4>";
        echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 4px;'>";
        if (!empty($recommendations)) {
            echo json_encode($recommendations[0], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        echo "</pre>";
        
        // Test what JavaScript would see
        echo "<h4>JavaScript Test:</h4>";
        echo "<script>";
        echo "const recommendationsData = " . json_encode($recommendations, JSON_UNESCAPED_UNICODE) . ";";
        echo "console.log('Total records:', recommendationsData.length);";
        echo "if (recommendationsData.length > 0) {";
        echo "    console.log('First record:', recommendationsData[0]);";
        echo "    console.log('Title field:', recommendationsData[0].title);";
        echo "    console.log('Department field:', recommendationsData[0].department);";
        echo "}";
        echo "</script>";
    }
    
    echo "<hr>";
    echo "<h3>Quick Tests:</h3>";
    echo "<p><a href='index.php' target='_blank'>Open Main Page</a></p>";
    echo "<p><a href='admin.php' target='_blank'>Open Admin Panel</a></p>";
    echo "<p><a href='login.php' target='_blank'>Open Login</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Debug Data</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 20px auto; padding: 20px; }
        h2, h3, h4 { color: #2c3e50; }
        table { width: 100%; margin: 10px 0; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: right; }
        pre { overflow-x: auto; }
        a { background: #3498db; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; margin: 5px; display: inline-block; }
        a:hover { background: #2980b9; }
    </style>
</head>
</html>
