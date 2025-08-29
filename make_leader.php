<?php
require 'includes/db.php';

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Your email address here
$email = ''; // <-- Put your email here

if (empty($email)) {
    die("Please edit this file and put your email address in the \$email variable first!");
}

try {
    // Update the user role to leader
    $stmt = $pdo->prepare("UPDATE users SET role = 'leader' WHERE email = ?");
    $result = $stmt->execute([$email]);
    
    if ($result) {
        $rowCount = $stmt->rowCount();
        if ($rowCount > 0) {
            echo "Success! User with email {$email} has been updated to leader role.";
            echo "<br><br>You can now <a href='login.php'>login here</a>.";
        } else {
            echo "No user found with email {$email}. Please check the email address.";
        }
    } else {
        echo "Failed to update user role. Please check the database connection.";
    }
    
    // Show current user roles
    echo "<h3>Current Users and Roles:</h3>";
    $stmt = $pdo->query("SELECT email, role FROM users");
    echo "<table border='1'>";
    echo "<tr><th>Email</th><th>Role</th></tr>";
    while ($row = $stmt->fetch()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['role']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>
