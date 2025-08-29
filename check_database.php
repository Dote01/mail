<?php
require_once 'includes/db.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    // Check if table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    $tableExists = $stmt->rowCount() > 0;
    
    echo "<h2>Database Check Results:</h2>";
    
    if ($tableExists) {
        echo "✅ Users table exists<br>";
        
        // Check table structure
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "Table columns: " . implode(", ", $columns) . "<br>";
        
        // Check for admin user
        $stmt = $pdo->query("SELECT id, email, role, password FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>Existing Users:</h3>";
        foreach ($users as $user) {
            echo "ID: {$user['id']}, Email: {$user['email']}, Role: {$user['role']}, Password Hash: {$user['password']}<br>";
        }
        
    } else {
        echo "❌ Users table does not exist<br>";
        echo "<a href='setup_database.php'>Click here to run database setup</a>";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>