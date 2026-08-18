<?php
require_once 'config/database.php';

$stmt = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC");
$blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Power of Manifesting</title>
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
                <li><a href="#blogs">Blogs</a></li>
            </ul>
            <button class="nav-toggle" id="navToggle">☰</button>
        </div>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Manifest The Life You Deserve</h1>
        <p>Discover the power of positive thinking, visualization, and intentional living. Transform your mindset, one belief at a time.</p>
        <a href="#blogs" class="btn btn-primary">Start Reading</a>
    </div>
</section>

<section class="blog-section" id="blogs">
    <h2 class="section-title">Latest Insights</h2>
    <div class="blog-grid">
        <?php if (count($blogs) > 0): ?>
            <?php foreach ($blogs as $blog): ?>
                <?php
                    $excerpt = substr(strip_tags($blog['content']), 0, 140) . "...";
                    $image = !empty($blog['image']) ? $blog['image'] : 'assets/images/default.jpg';
                ?>
                <div class="blog-card">
                    <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="blog-card-img">
                    <div class="blog-card-body">
                        <span class="blog-date"><?php echo date('F j, Y', strtotime($blog['created_at'])); ?></span>
                        <h3><?php echo htmlspecialchars($blog['title']); ?></h3>
                        <p><?php echo htmlspecialchars($excerpt); ?></p>
                        <a href="blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-outline">Read More</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No blog posts yet. Check back soon!</p>
        <?php endif; ?>
    </div>
</section>

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> Power of Manifesting. All rights reserved.</p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>