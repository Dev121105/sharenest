<?php
require 'includes/auth.php';
require 'includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: student_dashboard.php");
    exit();
}

if (isset($_GET['delete'])) {
    $fileId = intval($_GET['delete']);

    $stmt = $conn->prepare("SELECT filename FROM files WHERE id = ?");
    $stmt->bind_param("i", $fileId);
    $stmt->execute();
    $stmt->bind_result($filename);
    $stmt->fetch();
    $stmt->close();

    if ($filename && file_exists("uploads/" . $filename)) {
        unlink("uploads/" . $filename); 
    }

    $stmt = $conn->prepare("DELETE FROM files WHERE id = ?");
    $stmt->bind_param("i", $fileId);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_dashboard.php"); 
    exit();
}

$query = "SELECT files.*, users.full_name FROM files JOIN users ON files.user_id = users.id ORDER BY uploaded_at DESC";
$result = $conn->query($query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ShareNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">📁 Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h1>
                    <p class="text-gray-600">Administrator Dashboard</p>
                </div>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 ease-in-out transform hover:-translate-y-0.5 hover:shadow-md">
                    Logout
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b border-gray-100">Upload New File</h2>
                    <form action="upload_file.php" method="post" enctype="multipart/form-data" class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">File Title</label>
                            <input type="text" name="title" placeholder="Enter file title" required 
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" placeholder="Enter file description" rows="3"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">File</label>
                            <input type="file" name="file" required 
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select name="category" required 
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="" disabled selected>Select category</option>
                                <option value="Educational">Educational</option>
                                <option value="Sports">Sports</option>
                                <option value="Events">Events</option>
                                <option value="Entertainment">Entertainment</option>
                                <option value="Technology">Technology</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                        
                        <button type="submit" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-lg transition duration-300 ease-in-out transform hover:-translate-y-0.5 hover:shadow-md">
                            Upload File
                        </button>
                    </form>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-100">System Actions</h2>
                    <a href="download_log.php" 
                        class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-4 rounded-lg text-center transition duration-300 ease-in-out transform hover:-translate-y-0.5 hover:shadow-md">
                        📊 View Download Logs
                    </a>
                </div>
            </div>
            
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800">Manage Files</h2>
                        <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                            <?= $result->num_rows ?> files
                        </span>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <?php if ($result->num_rows > 0): ?>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Uploaded By</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="file-table-body" class="bg-white divide-y divide-gray-200">
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($row['title']) ?></div>
                                                <div class="text-sm text-gray-500 max-w-xs truncate"><?= htmlspecialchars($row['description']) ?></div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    <?= htmlspecialchars($row['category']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= htmlspecialchars($row['full_name']) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= htmlspecialchars($row['uploaded_at']) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="uploads/<?= urlencode($row['filename']) ?>" download 
                                                    class="text-blue-600 hover:text-blue-900 mr-3">Download</a>
                                                <a href="?delete=<?= $row['id'] ?>" 
                                                    class="text-red-600 hover:text-red-900"
                                                    onclick="return confirm('Are you sure you want to delete this file?')">Delete</a>
                                                <a href="edit_file.php?id=<?= $row['id'] ?>" 
                                                    class="text-green-600 hover:text-green-900 ml-3">Edit</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No files</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by uploading a new file.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof gsap !== 'undefined') {
                setTimeout(function() {
                    const rows = document.querySelectorAll("#file-table-body tr");
                    if (rows.length > 0) {
                        gsap.fromTo(rows, {
                            opacity: 0,
                            y: 20
                        }, {
                            opacity: 1,
                            y: 0,
                            stagger: 0.05,
                            duration: 0.3,
                            ease: "power2.out",
                            onComplete: function() {
                                rows.forEach(row => {
                                    row.style.opacity = '1';
                                });
                            }
                        });
                    } else {
                        document.getElementById('file-table-body').style.opacity = '1';
                    }
                }, 100);
            } else {
                    const rows = document.querySelectorAll("#file-table-body tr");
                rows.forEach(row => {
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                });
            }
        });

        const uploadButton = document.querySelector("button[type='submit']");
        if (uploadButton) {
            uploadButton.addEventListener("mouseenter", () => {
                gsap.to(uploadButton, { backgroundColor: "#2563eb", duration: 0.3, ease: "power1.out" });
            });
            uploadButton.addEventListener("mouseleave", () => {
                gsap.to(uploadButton, { backgroundColor: "#2563eb", duration: 0.3, ease: "power1.out" });
            });
        }
    </script>
</body>
</html>
