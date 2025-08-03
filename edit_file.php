<?php
require 'includes/auth.php';
require 'includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: student_dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$fileId = intval($_GET['id']);
$error = '';
$success = '';

// Fetch existing file details and filename
$stmt = $conn->prepare("SELECT title, description, category, filename FROM files WHERE id = ?");
$stmt->bind_param("i", $fileId);
$stmt->execute();
$stmt->bind_result($title, $description, $category, $filename);
if (!$stmt->fetch()) {
    $stmt->close();
    header("Location: admin_dashboard.php");
    exit();
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newTitle = trim($_POST['title']);
    $newDescription = trim($_POST['description']);
    $newCategory = trim($_POST['category']);

    // Handle file upload if a new file is provided
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $uploadedFile = $_FILES['file'];
        $fileTmpPath = $uploadedFile['tmp_name'];
        $fileName = basename($uploadedFile['name']);
        $fileSize = $uploadedFile['size'];
        $fileType = $uploadedFile['type'];

        // Generate a unique filename to avoid conflicts
        $newFileName = uniqid() . '-' . $fileName;
        $destPath = $uploadDir . $newFileName;

        // Move uploaded file to destination
        if (move_uploaded_file($fileTmpPath, $destPath)) {
            // Delete old file if exists
            if ($filename && file_exists($uploadDir . $filename)) {
                unlink($uploadDir . $filename);
            }
            $filename = $newFileName;
        } else {
            $error = "Failed to upload new file.";
        }
    }

    if (empty($newTitle) || empty($newCategory)) {
        $error = "Title and Category are required.";
    }

    if (!$error) {
        $updateStmt = $conn->prepare("UPDATE files SET title = ?, description = ?, category = ?, filename = ? WHERE id = ?");
        $updateStmt->bind_param("ssssi", $newTitle, $newDescription, $newCategory, $filename, $fileId);
        if ($updateStmt->execute()) {
            $success = "File details updated successfully.";
            // Update local variables to reflect changes
            $title = $newTitle;
            $description = $newDescription;
            $category = $newCategory;
        } else {
            $error = "Failed to update file details: " . $conn->error;
        }
        $updateStmt->close();
    }
}

$categories = ["Educational", "Sports", "Events", "Entertainment", "Technology", "Others"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit File - ShareNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-xl shadow-sm p-6 max-w-lg mx-auto">
            <h1 class="text-2xl font-bold mb-6">Edit File Details</h1>

            <?php if ($error): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="space-y-5">
                <div>
                    <label for="title" class="block font-medium mb-1">Title</label>
                    <input type="text" id="title" name="title" required
                        value="<?= htmlspecialchars($title) ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>

                <div>
                    <label class="block font-medium mb-1">Current File</label>
                    <?php if ($filename && file_exists('uploads/' . $filename)): ?>
                        <a href="uploads/<?= htmlspecialchars($filename) ?>" target="_blank" class="text-blue-600 hover:underline">
                            View Current File
                        </a>
                    <?php else: ?>
                        <span class="text-gray-500">No file uploaded</span>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="description" class="block font-medium mb-1">Description</label>
                    <textarea id="description" name="description" rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= htmlspecialchars($description) ?></textarea>
                </div>

                <div>
                    <label for="category" class="block font-medium mb-1">Category</label>
                    <select id="category" name="category" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="" disabled>Select category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $cat === $category ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="file" class="block font-medium mb-1">Upload New File (optional)</label>
                    <input type="file" id="file" name="file"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>

                <div class="flex justify-between items-center">
                    <a href="admin_dashboard.php" class="text-blue-600 hover:underline">Cancel</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300 ease-in-out">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
