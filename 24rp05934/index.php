<?php
require 'header.php';
?>
<div class="row align-items-center">
  <div class="col-md-7">
    <h1>Welcome to RP Karongi Library</h1>
    <p class="lead">Search, borrow and manage books online. Students can register, log in, borrow books, and view their borrowed books.</p>
    <?php if(empty($_SESSION['user'])): ?>
      <a href="register.php" class="btn btn-success me-2">Register</a>
      <a href="login.php" class="btn btn-outline-primary">Login</a>
    <?php else: ?>
      <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
    <?php endif; ?>
  </div>
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Quick book search</h5>
        <form action="books.php" method="get" class="row g-2">
          <div class="col-8">
            <input name="q" class="form-control" placeholder="Title, author or category">
          </div>
          <div class="col-4">
            <button class="btn btn-primary w-100">Search</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<hr>
<div id="contact" class="mt-4">
  <h4>Contact</h4>
  <p>Email: library@rpkarongi.ac.rw | Phone: +250 123 456</p>
</div>

<?php require 'footer.php'; ?>
