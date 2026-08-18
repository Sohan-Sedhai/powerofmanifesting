<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/database.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $pdo->prepare("SELECT image FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($blog) {
        if (!empty($blog['image']) && file_exists('../' . $blog['image'])) {
            unlink('../' . $blog['image']);
        }
        $del = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
        $del->execute([$id]);
    }
}

header("Location: dashboard.php");
exit;
?>