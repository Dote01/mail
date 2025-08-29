<?php
require_once 'includes/db.php';

try {
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'leader', 'staff') NOT NULL,
        department_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sql);
    echo "Users table created successfully.<br>";

    // Check if admin user already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['admin@mail.com']);
    $count = $stmt->fetchColumn();

    if ($count == 0) {
        // Create admin user with password: admin123
        $plainPassword = 'admin123';
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role, department_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['Administrator', 'admin@mail.com', $hashedPassword, 'admin', NULL]);
        
        echo "Created admin user with:<br>";
        echo "Email: admin@mail.com<br>";
        echo "Password: " . $plainPassword . "<br>";
        echo "Password Hash: " . $hashedPassword . "<br>";
        echo "Admin user created successfully.<br>";
    } else {
        echo "Admin user already exists.<br>";
    }

    echo "<p>Setup completed successfully!</p>";
    echo "<p>You can now login with:</p>";
    echo "<p>Email: admin@mail.com<br>Password: admin123</p>";
    echo "<p><a href='login.php'>Go to Login Page</a></p>";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
