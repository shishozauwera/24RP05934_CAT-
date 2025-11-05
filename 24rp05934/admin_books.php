<?php
require 'config.php';
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: login.php'); exit; }

$stmt = $pdo->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $stmt->fetchAll();

require 'header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Manage Books</h4>
  <a href="add_book.php" class="btn btn-success">Add Book</a>
</div>

<table class="table table-striped">
  <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Availability</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach($books as $b): ?>
      <tr>
        <td><?php echo htmlspecialchars($b['title']); ?></td>
        <td><?php echo htmlspecialchars($b['author']); ?></td>
        <td><?php echo htmlspecialchars($b['category']); ?></td>
        <td><?php echo htmlspecialchars($b['availability']); ?></td>
        <td>
          <a href="edit_book.php?id=<?php echo $b['book_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="delete_book.php?id=<?php echo $b['book_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require 'footer.php'; ?>
