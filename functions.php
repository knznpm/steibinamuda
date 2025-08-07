<?php
function getFileUrl($path) {
    if (empty($path)) {
        return '';
    }
    // Remove any '../' from the path
    $cleanPath = str_replace('../', '', $path);
    return '/' . ltrim($cleanPath, '/');
}

function uploadFile($file, $targetDir) {
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = uniqid() . '_' . basename($file['name']);
    $targetPath = $targetDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $targetPath;
    }
    
    return false;
}
?>
