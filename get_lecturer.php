<?php
require_once '../config/database.php';
session_start();

// Check if user is logged in and is admin
if(!isset($_SESSION['admin_id'])) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit();
}

$id = (int)$_GET['id'];

try {
    // Prepare and execute the query
    $stmt = $pdo->prepare("SELECT id, name, position, education, email, linkedin, photo, is_active FROM lecturers WHERE id = ?");
    $stmt->execute([$id]);
    $lecturer = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($lecturer) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'id' => $lecturer['id'],
            'name' => $lecturer['name'],
            'position' => $lecturer['position'],
            'education' => $lecturer['education'],
            'email' => $lecturer['email'],
            'linkedin' => $lecturer['linkedin'],
            'photo' => $lecturer['photo'],
            'is_active' => (bool)$lecturer['is_active']
        ]);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['success' => false, 'message' => 'Lecturer not found']);
    }
} catch (PDOException $e) {
    error_log("Error fetching lecturer: " . $e->getMessage());
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
