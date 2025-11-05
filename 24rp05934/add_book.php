<?php
require 'config.php';
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: login.php'); exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');

    if (!$title || !$author || !$category) $errors[] = "All fields required.";
    else {
        $ins = $pdo->prepare("INSERT INTO books (title, author, category) VALUES (?, ?, ?)");
        $ins->execute([$title, $author, $category]);
        header('Location: admin_books.php');
        exit;
    }
}
require 'header.php';
?>
<div class="row">
  <div class="col-md-6">
    <h5>Add Book</h5>
    <?php if($errors) echo '<div class="alert alert-danger">'.implode('<br>',$errors).'</div>'; ?>
    <form method="post">
      <div class="mb-3"><label>Title</label><input name="title" class="form-control" required></div>
      <div class="mb-3"><label>Author</label><input name="author" class="form-control" required></div>
      <div class="mb-3"><label>Category</label><input name="category" class="form-control" required></div>
      <button class="btn btn-primary">Add</button>
    </form>
  </div>
</div>
<?php require 'footer.php'; ?>
