<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';


if ($_SESSION["role"] !== "admin") {
    echo "<h2>Access Denied</h2><p>Only admin can access this page.</p>";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$search = $_GET["search"] ?? "";


$search = isset($_GET['search']) ? "%" . $conn->real_escape_string($_GET['search']) . "%" : "";

$query = "SELECT files.*, users.full_name FROM files 
          JOIN users ON files.user_id = users.id 
          WHERE files.title LIKE ? OR files.description LIKE ? 
          ORDER BY files.uploaded_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $search, $search);
$stmt->execute();
$result = $stmt->get_result();

$files = [];
while ($row = $result->fetch_assoc()) {
    $files[] = $row;
}
?>

