<?php
require 'config.php';
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: login.php');
    exit;
}

$book_id = intval($_GET['book_id'] ?? 0);
if (!$book_id) {
    header('Location: books.php');
    exit;
}

// check book availability
$stmt = $pdo->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();
if (!$book) {
    $_SESSION['flash_err'] = "Selected book not found.";
    header('Location: books.php'); exit;
}
if ($book['availability'] !== 'available') {
    $_SESSION['flash_err'] = "This book is not available.";
    header('Location: books.php'); exit;
}

// Begin transaction
$pdo->beginTransaction();
try {
    // update availability
    $u = $pdo->prepare("UPDATE books SET availability = 'borrowed' WHERE book_id = ?");
    $u->execute([$book_id]);

    // insert into borrowed_books
    $insert = $pdo->prepare("INSERT INTO borrowed_books (user_id, book_id, borrow_date, status) VALUES (?, ?, ?, 'borrowed')");
    $today = date('Y-m-d');
    $insert->execute([$_SESSION['user']['user_id'], $book_id, $today]);

    $pdo->commit();
    $_SESSION['flash_success'] = "Book borrowed successfully.";
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash_err'] = "Error borrowing book: " . $e->getMessage();
}
header('Location: dashboard.php');
exit;
