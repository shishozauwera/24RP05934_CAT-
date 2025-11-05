<?php
require 'config.php';
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: admin_books.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) { header('Location: admin_books.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $availability = in_array($_POST['availability'] ?? '', ['available','borrowed']) ? $_POST['availability'] : 'available';
    if (!$title || !$author || !$category) $errors[] = "All fields required.";
    else {
        $upd = $pdo->prepare("UPDATE books SET title=?, author=?, category=?, availability=? WHERE book_id=?");
        $upd->execute([$title, $author, $category, $availability, $id]);
        header('Location: admin_books.php');
        exit;
    }
}

require 'header.php';
?>
<div class="row">
  <div class="col-md-6">
    <h5>Edit Book</h5>
    <?php if($errors) echo '<div class="alert alert-danger">'.implode('<br>',$errors).'</div>'; ?>
    <form method="post">
      <div class="mb-3"><label>Title</label><input name="title" class="form-control" required value="<?php echo htmlspecialchars($book['title']); ?>"></div>
      <div class="mb-3"><label>Author</label><input name="author" class="form-control" required value="<?php echo htmlspecialchars($book['author']); ?>"></div>
      <div class="mb-3"><label>Category</label><input name="category" class="form-control" required value="<?php echo htmlspecialchars($book['category']); ?>"></div>
      <div class="mb-3">
        <label>Availability</label>
        <select name="availability" class="form-select">
          <option value="available" <?php if($book['availability']=='available') echo 'selected'; ?>>Available</option>
          <option value="borrowed" <?php if($book['availability']=='borrowed') echo 'selected'; ?>>Borrowed</option>
        </select>
      </div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
</div>
<?php require 'footer.php'; ?>
