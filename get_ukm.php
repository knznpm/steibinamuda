<?php
require_once '../config/database.php';
require_once 'auth_check.php';

header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'ID UKM tidak valid']);
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT * FROM ukm WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $ukm = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$ukm) {
        http_response_code(404);
        echo json_encode(['error' => 'UKM tidak ditemukan']);
        exit();
    }
    
    echo json_encode($ukm);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
