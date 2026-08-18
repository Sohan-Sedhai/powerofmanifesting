<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/database.php';

$stmt = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC");
$blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Power of Manifesting</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="admin-header">
    <a href="dashboard.php" class="logo">✨ Admin Dashboard</a>
    <nav class="admin-nav">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
        <a href="comments.php" class="btn btn-outline-light">Comments</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </nav>
</header>

<main class="admin-main">
    <div class="admin-toolbar">
        <h1>Manage Blogs</h1>
        <a href="add-blog.php" class="btn btn-primary">+ Add New Blog</a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Created</th>
                    <th>Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
           <tbody>
    <?php if (count($blogs) > 0): ?>
        <?php foreach ($blogs as $blog): ?>
            <?php
                if (!empty($blog['image'])) {
                    $image = (strpos($blog['image'], 'http') === 0) ? $blog['image'] : '../' . $blog['image'];
                } else {
                    $image = '../assets/images/default.jpg';
                }
            ?>
            <tr>
                <td><img src="<?php echo htmlspecialchars($image); ?>" alt="" class="admin-thumb"></td>
                <td><?php echo htmlspecialchars($blog['title']); ?></td>
                <td><?php echo date('M j, Y', strtotime($blog['created_at'])); ?></td>
                <td><?php echo date('M j, Y', strtotime($blog['updated_at'])); ?></td>
                <td class="actions-cell">
                    <a href="edit-blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-outline">Edit</a>
                    <a href="delete-blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this blog?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="5">No blogs found.</td></tr>
    <?php endif; ?>
</tbody>
        </table>
    </div>
</main>

<script src="../assets/js/script.js"></script>
</body>
</html>