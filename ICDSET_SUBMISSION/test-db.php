<?php
// Simple database connection test
echo "Testing database connection...<br><br>";

try {
    require __DIR__ . '/config/db.php';
    echo "<strong style='color: green;'>✓ Database connection successful!</strong><br>";
    
    // Test if users table exists
    $result = $pdo->query("SELECT COUNT(*) as count FROM users");
    $row = $result->fetch();
    echo "<strong>Users table found:</strong> " . $row['count'] . " users<br>";
    
    // Test if submissions table exists
    $result = $pdo->query("SELECT COUNT(*) as count FROM submissions");
    $row = $result->fetch();
    echo "<strong>Submissions table found:</strong> " . $row['count'] . " submissions<br>";
    
} catch (Exception $e) {
    echo "<strong style='color: red;'>✗ Database connection FAILED!</strong><br>";
    echo "<strong>Error:</strong> " . $e->getMessage();
}
?>
