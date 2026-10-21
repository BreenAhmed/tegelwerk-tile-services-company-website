<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

// Get picture ID from URL
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit();
}

try {
    // Get picture data first
    $stmt = $pdo->prepare("SELECT * FROM work_pictures WHERE id = ?");
    $stmt->execute([$id]);
    $picture = $stmt->fetch();
    
    if (!$picture) {
        header('Location: dashboard.php');
        exit();
    }
    
    // Delete the image file
    $image_path = '../' . $picture['image_path'];
    if (file_exists($image_path)) {
        unlink($image_path);
    }
    
    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM work_pictures WHERE id = ?");
    $stmt->execute([$id]);
    
    // Redirect with success message
    header('Location: dashboard.php?deleted=1');
    exit();
    
} catch (PDOException $e) {
    // Redirect with error message
    header('Location: dashboard.php?error=1');
    exit();
}
?>


