<?php
require_once 'database.php';

try {
    // Read SQL file
    $sql = file_get_contents('database.sql');
    
    // Execute SQL
    $pdo->exec($sql);
    
    echo "SQL file imported successfully!\n";
    echo "Admin account created with:\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
    echo "Email: admin@steibinamuda.ac.id\n";
} catch(PDOException $e) {
    echo "Error importing SQL: " . $e->getMessage() . "\n";
}
?> 