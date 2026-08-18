<?php
require_once 'config/database.php';

// Configuration
define('MAX_WORDS', 100); // max words allowed per comment

function getClientIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    }
    return $_SERVER['REMOTE_ADDR'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blog_id = isset($_POST['blog_id']) ? (int) $_POST['blog_id'] : 0;
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $ip = getClientIP();

    // Basic validation
    if ($blog_id <= 0 || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $comment === '') {
        header("Location: blog.php?id=" . $blog_id . "&status=error");
        exit;
    }

    // Word limit check
    $wordCount = str_word_count($comment);
    if ($wordCount > MAX_WORDS) {
        header("Location: blog.php?id=" . $blog_id . "&status=toolong");
        exit;
    }

    // One comment per IP per blog check
    $checkStmt = $pdo->prepare("SELECT id FROM comments WHERE blog_id = ? AND ip_address = ?");
    $checkStmt->execute([$blog_id, $ip]);
    if ($checkStmt->fetch()) {
        header("Location: blog.php?id=" . $blog_id . "&status=duplicate");
        exit;
    }

    // Insert comment
    $stmt = $pdo->prepare("INSERT INTO comments (blog_id, name, email, ip_address, comment) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$blog_id, $name, $email, $ip, $comment]);

    header("Location: blog.php?id=" . $blog_id . "&status=success");
    exit;
}

header("Location: index.php");
exit;
?>