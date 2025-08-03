<?php
session_start();
require 'includes/auth.php'; 
require 'includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    die("Access denied.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $user_id = $_SESSION['user_id'];

    if (!empty($_FILES['file']['name'])) {
        $filename = basename($_FILES['file']['name']);
        $targetPath = "uploads/" . $filename;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
            $stmt = $conn->prepare("INSERT INTO files (user_id, title, description, filename, category) VALUES (?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param("issss", $user_id, $title, $description, $filename, $category);

            if ($stmt->execute()) {
                header("Location: admin_dashboard.php?success=1");
                exit;
            } else {
                die("Execute failed: " . $stmt->error);
            }
        } else {
            echo "Failed to upload file to server.";
        }
    } else {
        echo "No file selected.";
    }
}
?>