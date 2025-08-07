<?php
require_once 'config/database.php';

try {
    // Check if ukm table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'ukm'");
    $table_exists = $stmt->rowCount() > 0;

    if ($table_exists) {
        echo "Tabel UKM sudah ada di database.<br>";
        
        // Get table structure
        $stmt = $pdo->query("DESCRIBE ukm");
        echo "<h3>Struktur Tabel UKM:</h3>";
        echo "<table class='table'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";

        // Get data count
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM ukm");
        $count = $stmt->fetch()['count'];
        echo "<p>Jumlah data UKM: " . $count . "</p>";
    } else {
        echo "Tabel UKM belum ada di database.";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
