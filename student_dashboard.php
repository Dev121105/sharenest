<?php
require 'includes/auth.php';
require 'includes/db.php';

if ($_SESSION['role'] !== 'student' && $_SESSION['role'] !== 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

$search = isset($_GET['search']) ? '%' . $_GET['search'] . '%' : '%';
$category = isset($_GET['category']) ? $_GET['category'] : '';

if ($category && $category !== '') {
    $stmt = $conn->prepare("SELECT * FROM files WHERE title LIKE ? AND category = ? ORDER BY uploaded_at DESC");
    $stmt->bind_param("ss", $search, $category);
} else {
    $stmt = $conn->prepare("SELECT * FROM files WHERE title LIKE ? ORDER BY uploaded_at DESC");
    $stmt->bind_param("s", $search);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - ShareNest</title>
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
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">👋 Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h1>
                    <p class="text-gray-600">Student Dashboard</p>
                </div>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 ease-in-out transform hover:-translate-y-0.5 hover:shadow-md">
                    Logout
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b border-gray-100">Find Files</h2>
            <form method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-grow">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search Files</label>
                    <input type="text" name="search" placeholder="Search by title..." 
                        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category" 
                        class="w-full md:w-48 px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">All Categories</option>
                        <option value="Educational" <?= (isset($_GET['category']) && $_GET['category'] === 'Educational') ? 'selected' : '' ?>>Educational</option>
                        <option value="Sports" <?= (isset($_GET['category']) && $_GET['category'] === 'Sports') ? 'selected' : '' ?>>Sports</option>
                        <option value="Events" <?= (isset($_GET['category']) && $_GET['category'] === 'Events') ? 'selected' : '' ?>>Events</option>
                        <option value="Entertainment" <?= (isset($_GET['category']) && $_GET['category'] === 'Entertainment') ? 'selected' : '' ?>>Entertainment</option>
                        <option value="Technology" <?= (isset($_GET['category']) && $_GET['category'] === 'Technology') ? 'selected' : '' ?>>Technology</option>
                        <option value="Others" <?= (isset($_GET['category']) && $_GET['category'] === 'Others') ? 'selected' : '' ?>>Others</option>
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" 
                        class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg transition duration-300 ease-in-out transform hover:-translate-y-0.5 hover:shadow-md">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-800">Available Files</h2>
                <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                    <?= $result->num_rows ?> files
                </span>
            </div>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition duration-300 ease-in-out transform hover:-translate-y-0.5">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-lg font-semibold text-gray-900"><?= htmlspecialchars($row['title']) ?></h3>
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full whitespace-nowrap">
                                    <?= htmlspecialchars($row['category']) ?>
                                </span>
                            </div>
                            <p class="text-gray-600 text-sm mb-4"><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                            <div class="flex justify-between items-center text-xs text-gray-500">
                                <span><?= $row['uploaded_at'] ?></span>
                                <a href="download.php?id=<?= $row['id'] ?>" 
                                    class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                    Download
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No files found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof gsap !== 'undefined') {
                setTimeout(function() {
                    const items = document.querySelectorAll(".grid > div");
                    if (items.length > 0) {
                        gsap.fromTo(items, {
                            opacity: 0,
                            y: 20
                        }, {
                            opacity: 1,
                            y: 0,
                            stagger: 0.05,
                            duration: 0.3,
                            ease: "power2.out",
                            onComplete: function() {
                                items.forEach(item => {
                                    item.style.opacity = '1';
                                });
                            }
                        });
                    } else {
                        const grid = document.querySelector(".grid");
                        if (grid) {
                            grid.style.opacity = '1';
                        }
                    }
                }, 100);
            } else {
                const items = document.querySelectorAll(".grid > div");
                items.forEach(item => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                });
            }
        });
    </script>
</body>
</html>
