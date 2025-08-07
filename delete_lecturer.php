<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Check if request method is POST and ID is provided
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    $_SESSION['error'] = 'Permintaan tidak valid';
    header('Location: lecturers.php');
    exit();
}

$id = (int)$_POST['id'];

try {
    // Get photo filename before deleting
    $stmt = $pdo->prepare("SELECT photo FROM lecturers WHERE id = ?");
    $stmt->execute([$id]);
    $lecturer = $stmt->fetch();
    
    if (!$lecturer) {
        throw new Exception('Data dosen tidak ditemukan');
    }
    
    // Delete the lecturer
    $stmt = $pdo->prepare("DELETE FROM lecturers WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        // Delete the associated photo file if it exists
        if ($lecturer['photo'] && file_exists('../assets/images/lecturers/' . $lecturer['photo'])) {
            unlink('../assets/images/lecturers/' . $lecturer['photo']);
        }
        
        $_SESSION['message'] = 'Data dosen berhasil dihapus';
    } else {
        throw new Exception('Gagal menghapus data dosen');
    }
    
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}

// Redirect back to lecturers page
header('Location: lecturers.php');
exit();
