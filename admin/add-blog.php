<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/database.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $imagePath = "";

    if ($title === '' || $content === '') {
        $error = "Title and content are required.";
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $fileName = uniqid('blog_', true) . '.' . $ext;
                $targetPath = '../uploads/blogs/' . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imagePath = 'uploads/blogs/' . $fileName;
                } else {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "Invalid image format.";
            }
        }

        if ($error === '') {
            $stmt = $pdo->prepare("INSERT INTO blogs (title, content, image, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
            $stmt->execute([$title, $content, $imagePath]);
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Blog - Power of Manifesting</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="admin-header">
    <a href="dashboard.php" class="logo">✨ Admin Dashboard</a>
    <nav class="admin-nav">
        <a href="dashboard.php" class="btn btn-outline-light">Back to Dashboard</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </nav>
</header>

<main class="admin-main">
    <h1>Add New Blog</h1>

    <?php if ($error): ?>
        <p class="alert-error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form action="add-blog.php" method="POST" enctype="multipart/form-data" class="admin-form">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="image">Featured Image</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <div class="form-group">
            <label for="content">Content</label>
            <textarea id="content" name="content" rows="10" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Publish Blog</button>
    </form>
</main>

<script src="../assets/js/script.js"></script>
</body>
</html>