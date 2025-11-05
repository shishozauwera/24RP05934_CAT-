<?php
session_start();
require 'config.php';

// Ensure the user is logged in
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

try {
    // Fetch borrowed books — using correct column "student_id"
    $stmt = $pdo->prepare("
        SELECT 
            bb.borrow_id, 
            bb.borrow_date, 
            bb.return_date, 
            bb.status, 
            b.title, 
            b.author
        FROM borrowed_books bb
        JOIN books b ON b.book_id = bb.book_id
        WHERE bb.student_id = ?
        ORDER BY bb.borrow_date DESC
    ");
    $stmt->execute([$user['id']]); // "id" from users table (session)
    $borrowed = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . htmlspecialchars($e->getMessage()));
}

require 'header.php';
?>

<div class="container mt-4">
  <div class="row">
    <div class="col-md-8">
      <h3>Hello, <?php echo htmlspecialchars($user['username']); ?></h3>
      <p>Your role: <strong><?php echo htmlspecialchars($user['role']); ?></strong></p>

      <h5 class="mt-4">Your Borrowed Books</h5>
      <?php if (count($borrowed) === 0): ?>
        <div class="alert alert-info">You have not borrowed any books.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped table-bordered">
            <thead class="table-dark">
              <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Borrow Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($borrowed as $b): ?>
                <tr>
                  <td><?= htmlspecialchars($b['title']); ?></td>
                  <td><?= htmlspecialchars($b['author']); ?></td>
                  <td><?= htmlspecialchars($b['borrow_date']); ?></td>
                  <td><?= $b['return_date'] ? htmlspecialchars($b['return_date']) : '—'; ?></td>
                  <td>
                    <?php if ($b['status'] === 'borrowed'): ?>
                      <span class="badge bg-warning text-dark">Borrowed</span>
                    <?php else: ?>
                      <span class="badge bg-success">Returned</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($b['status'] === 'borrowed'): ?>
                      <a href="return_book.php?id=<?= $b['borrow_id']; ?>" 
                         class="btn btn-sm btn-warning"
                         onclick="return confirm('Return this book?');">
                         Return
                      </a>
                    <?php else: ?>
                      <span class="text-muted">—</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6 class="fw-bold">Quick Links</h6>
          <ul class="list-unstyled">
            <li><a href="books.php">📚 Browse Books</a></li>
            <?php if ($user['role'] === 'admin'): ?>
              <li><a href="admin_books.php">⚙️ Manage Books (Admin)</a></li>
            <?php endif; ?>
            <li><a href="logout.php">🚪 Logout</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require 'footer.php'; ?>
