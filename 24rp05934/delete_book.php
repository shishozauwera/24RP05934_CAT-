<?php
require 'config.php';
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if ($id) {
    $del = $pdo->prepare("DELETE FROM books WHERE book_id = ?");
    $del->execute([$id]);
}
header('Location: admin_books.php');
exit;
