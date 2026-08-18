<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/database.php';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delStmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    $delStmt->execute([(int) $_GET['delete']]);
    header("Location: comments.php");
    exit;
}

$sql = "SELECT comments.*, blogs.title AS blog_title 
        FROM comments 
        JOIN blogs ON comments.blog_id = blogs.id 
        ORDER BY comments.created_at DESC";
$stmt = $pdo->query($sql);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Comments - Power of Manifesting</title>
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
    <h1>All Comments</h1>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Blog</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Comment</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($comments) > 0): ?>
                    <?php foreach ($comments as $comment): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($comment['blog_title']); ?></td>
                            <td><?php echo htmlspecialchars($comment['name']); ?></td>
                            <td><?php echo htmlspecialchars($comment['email']); ?></td>
                            <td><?php echo htmlspecialchars($comment['comment']); ?></td>
                            <td><?php echo date('M j, Y g:i A', strtotime($comment['created_at'])); ?></td>
                            <td>
                                <a href="comments.php?delete=<?php echo $comment['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this comment?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">No comments found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script src="../assets/js/script.js"></script>
</body>
</html>