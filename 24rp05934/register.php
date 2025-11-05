<?php
require 'config.php';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $student_id = trim($_POST['student_id'] ?? '');

    // Basic server-side validation
    if (!$username || !$email || !$password || !$student_id) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    } else {
        // Check unique username/email
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = "Username or email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (username, email, password, student_id, role) VALUES (?, ?, ?, ?, 'student')");
            $ins->execute([$username, $email, $hash, $student_id]);
            $success = "Registration successful. You can now login.";
        }
    }
}

require 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Student Registration</h5>

        <?php if($errors): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach($errors as $e) echo "<li>{$e}</li>"; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if($success): ?>
          <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="post" class="needs-validation" novalidate>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" required class="form-control" value="<?php echo htmlspecialchars($_POST['username'] ?? '') ?>">
            <div class="invalid-feedback">Please enter a username.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" required class="form-control" value="<?php echo htmlspecialchars($_POST['email'] ?? '') ?>">
            <div class="invalid-feedback">Enter a valid email.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Student ID</label>
            <input name="student_id" required class="form-control" value="<?php echo htmlspecialchars($_POST['student_id'] ?? '') ?>">
            <div class="invalid-feedback">Enter your student ID.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password" required minlength="6" type="password" class="form-control">
            <div class="invalid-feedback">Password (min 6 chars).</div>
          </div>
          <button class="btn btn-primary">Register</button>
        </form>

      </div>
    </div>
  </div>
</div>

<script>
// Bootstrap client-side validation
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})();
</script>

<?php require 'footer.php'; ?>
