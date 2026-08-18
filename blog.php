<?php
require_once 'config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

function getClientIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    }
    return $_SERVER['REMOTE_ADDR'];
}

$visitorIP = getClientIP();
$hasCommentedStmt = $pdo->prepare("SELECT id FROM comments WHERE blog_id = ? AND ip_address = ?");
$hasCommentedStmt->execute([$id, $visitorIP]);
$hasCommented = $hasCommentedStmt->fetch() ? true : false;

$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->execute([$id]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    header("Location: index.php");
    exit;
}

$commentStmt = $pdo->prepare("SELECT * FROM comments WHERE blog_id = ? ORDER BY created_at DESC");
$commentStmt->execute([$id]);
$comments = $commentStmt->fetchAll(PDO::FETCH_ASSOC);

$image = !empty($blog['image']) ? $blog['image'] : 'assets/images/default.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($blog['title']); ?> - Power of Manifesting</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <nav class="navbar">
        <a href="index.php" class="logo">
            <img src="assets/images/logo.png" alt="Power of Manifesting Logo" class="logo-img">
            Power of Manifesting
        </a>
        <div class="nav-right">
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#blogs">Blogs</a></li>
            </ul>
            <button class="nav-toggle" id="navToggle">☰</button>
        </div>
    </nav>
</header>

<article class="single-blog">
    <div class="single-blog-header">
        <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
        <span class="blog-date">Published on <?php echo date('F j, Y', strtotime($blog['created_at'])); ?></span>
    </div>
    <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="single-blog-img">
    <div class="single-blog-content">
        <?php echo nl2br(htmlspecialchars($blog['content'])); ?>
    </div>
</article>

<section class="comments-section">
    <h2>Comments (<?php echo count($comments); ?>)</h2>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <p class="alert-success">Your comment has been posted!</p>
    <?php elseif (isset($_GET['status']) && $_GET['status'] === 'duplicate'): ?>
        <p class="alert-error">You have already commented on this post. Only one comment per visitor is allowed.</p>
    <?php elseif (isset($_GET['status']) && $_GET['status'] === 'toolong'): ?>
        <p class="alert-error">Your comment is too long. Please keep it under 100 words.</p>
    <?php elseif (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
        <p class="alert-error">Please fill in all fields correctly.</p>
    <?php endif; ?>

    <div class="comment-list">
        <?php if (count($comments) > 0): ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment-card">
                    <div class="comment-header">
                        <strong><?php echo htmlspecialchars($comment['name']); ?></strong>
                        <span><?php echo date('M j, Y g:i A', strtotime($comment['created_at'])); ?></span>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No comments yet. Be the first to share your thoughts!</p>
        <?php endif; ?>
    </div>

    <?php if ($hasCommented): ?>
        <div class="comment-form-wrapper">
            <p class="alert-success">Thanks for sharing your thoughts — you've already commented on this post.</p>
        </div>
    <?php else: ?>
        <div class="comment-form-wrapper">
            <h3>Leave a Comment</h3>
            <form action="add-comment.php" method="POST" class="comment-form" id="commentForm">
                <input type="hidden" name="blog_id" value="<?php echo $blog['id']; ?>">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="comment">Comment <span style="font-weight:400;color:var(--text-light);">(max 100 words)</span></label>
                    <textarea id="comment" name="comment" rows="4" required></textarea>
                    <span id="wordCounter" style="font-size:0.85rem;color:var(--text-light);">0 / 100 words</span>
                </div>
                <button type="submit" class="btn btn-primary">Post Comment</button>
            </form>
        </div>
    <?php endif; ?>
</section>

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> Power of Manifesting. All rights reserved.</p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>