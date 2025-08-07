<?php
require_once '../config/database.php';
require_once 'auth_check.php';

header('Content-Type: application/json');

// Check if ID is provided
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID UKM tidak valid']);
    exit();
}

try {
    $pdo->beginTransaction();
    
    // Get the UKM data to delete the photo file
    $stmt = $pdo->prepare("SELECT foto FROM ukm WHERE id = ?");
    $stmt->execute([$_POST['id']]);
    $ukm = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ukm) {
        throw new Exception('UKM tidak ditemukan');
    }

    // Delete the photo file if it exists
    if ($ukm['foto'] && file_exists($ukm['foto'])) {
        unlink($ukm['foto']);
    }

    // Delete the UKM record
    $stmt = $pdo->prepare("DELETE FROM ukm WHERE id = ?");
    $stmt->execute([$_POST['id']]);
    
    $pdo->commit();
    
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus UKM: ' . $e->getMessage()]);
}
