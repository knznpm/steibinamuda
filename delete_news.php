<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("HTTP/1.1 401 Unauthorized");
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Check if request method is POST and ID is provided
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header("HTTP/1.1 400 Bad Request");
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$id = (int)$_POST['id'];
$response = ['success' => false, 'message' => ''];

try {
    // Begin transaction
    $pdo->beginTransaction();
    
    // Get image filename before deleting
    $stmt = $pdo->prepare("SELECT image FROM news WHERE id = ?");
    $stmt->execute([$id]);
    $news = $stmt->fetch();
    
    if (!$news) {
        throw new Exception('News not found');
    }
    
    // Delete the news
    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        // Delete the associated image file if it exists
        if ($news['image'] && file_exists('../assets/images/news/' . $news['image'])) {
            unlink('../assets/images/news/' . $news['image']);
        }
        
        $pdo->commit();
        // Set success message in session and redirect
        $_SESSION['message'] = 'Berita berhasil dihapus';
        header('Location: news.php');
        exit;
    } else {
        throw new Exception('Gagal menghapus berita');
    }
    
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Delete news error: " . $e->getMessage());
    $response['message'] = $e->getMessage();
}

// If we get here, there was an error
$_SESSION['error'] = $response['message'];
header('Location: news.php');
exit;
