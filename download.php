<?php
require 'includes/auth.php';
require 'includes/db.php';

if (!isset($_GET['id'])) {
    die("No file selected.");
}

$file_id = intval($_GET['id']);
$student_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM files WHERE id = ?");
$stmt->bind_param("i", $file_id);
$stmt->execute();
$result = $stmt->get_result();
$file = $result->fetch_assoc();

if (!$file) {
    die("File not found.");
}

$filepath = "uploads/" . $file['filename'];

if (!file_exists($filepath)) {
    die("File not found on server.");
}


$log = $conn->prepare("INSERT INTO downloads (file_id, student_id) VALUES (?, ?)");
$log->bind_param("ii", $file_id, $student_id);
$log->execute();

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filepath));
readfile($filepath);
exit;
?>
