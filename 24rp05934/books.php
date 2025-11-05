<?php
require 'config.php';

// search/filter
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

// build query dynamically but using prepared statements
$sql = "SELECT * FROM books WHERE 1=1";
$params = [];

if ($q !== '') {
    $sql .= " AND (title LIKE ? OR author LIKE ? OR category LIKE ?)";
    $like = "%$q%";
    $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY title ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

// fetch distinct categories
$catStmt = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category");
$cats = $catStmt->fetchAll(PDO::FETCH_COLUMN);

require 'header.php';
?>

<div class="row">
  <div class="col-md-12">
    <h4>Books</h4>
    <form class="row gx-2 gy-2 mb-3" method="get">
      <div class="col-md-6">
        <input name="q" value="<?php echo htmlspecialchars($q); ?>" class="form-control" placeholder="Search title, author, category">
      </div>
      <div class="col-md-3">
        <select name="category" class="form-select">
          <option value="">All categories</option>
          <?php foreach($cats as $c): ?>
            <option value="<?php echo htmlspecialchars($c); ?>" <?php if($category==$c) echo 'selected'; ?>><?php echo htmlspecialchars($c); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <button class="btn btn-primary w-100">Search</button>
      </div>
    </form>

    <table class="table table-bordered">
      <thead>
        <tr><th>Title</th><th>Author</th><th>Category</th><th>Availability</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php if(!$books): ?>
          <tr><td colspan="5" class="text-center">No books found.</td></tr>
        <?php else: ?>
          <?php foreach($books as $b): ?>
            <tr>
              <td><?php echo htmlspecialchars($b['title']); ?></td>
              <td><?php echo htmlspecialchars($b['author']); ?></td>
              <td><?php echo htmlspecialchars($b['category']); ?></td>
              <td><?php echo htmlspecialchars($b['availability']); ?></td>
              <td>
                <?php if(!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'student'): ?>
                    <?php if($b['availability'] === 'available'): ?>
                      <a href="borrow_request.php?book_id=<?php echo $b['book_id']; ?>" class="btn btn-sm btn-success">Borrow</a>
                    <?php else: ?>
                      <button class="btn btn-sm btn-secondary" disabled>Not available</button>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline-primary">Login to borrow</a>
                <?php endif; ?>

                <?php if(!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                  <a href="edit_book.php?id=<?php echo $b['book_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="delete_book.php?id=<?php echo $b['book_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this book?')">Delete</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

  </div>
</div>

<?php require 'footer.php'; ?>
