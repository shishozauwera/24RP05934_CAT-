<?php
require 'config.php';
if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: dashboard.php'); exit; }

// fetch record and ensure user is owner or admin
$stmt = $pdo->prepare("SELECT * FROM borrowed_books WHERE id = ?");
$stmt->execute([$id]);
$rec = $stmt->fetch();
if (!$rec) { $_SESSION['flash_err'] = "Record not found."; header('Location: dashboard.php'); exit; }

if ($_SESSION['user']['role'] !== 'admin' && $rec['user_id'] != $_SESSION['user']['user_id']) {
    $_SESSION['flash_err'] = "Unauthorized."; header('Location: dashboard.php'); exit;
}

try {
    $pdo->beginTransaction();
    $rdate = date('Y-m-d');
    $p1 = $pdo->prepare("UPDATE borrowed_books SET status='returned', return_date = ? WHERE id = ?");
    $p1->execute([$rdate, $id]);

    $p2 = $pdo->prepare("UPDATE books SET availability = 'available' WHERE book_id = ?");
    $p2->execute([$rec['book_id']]);

    $pdo->commit();
    $_SESSION['flash_success'] = "Book returned successfully.";
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash_err'] = "Error returning book.";
}
header('Location: dashboard.php');
exit;
