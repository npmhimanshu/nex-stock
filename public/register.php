<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../utils/helpers.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$errors = [];
if (is_post()) {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';

  if ($name === '' || $email === '' || $pass === '') $errors[] = 'All fields are required';

  if (!$errors) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
      $errors[] = 'Email already registered';
    } else {
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)');
      $stmt->execute([$name,$email,$hash]);
      $_SESSION['user'] = ['id'=>$pdo->lastInsertId(),'name'=>$name,'email'=>$email];
      redirect('/dashboard.php');
    }
  }
}
include __DIR__ . '/../partials/header.php';
?>
<h3>Register</h3>
<?php foreach ($errors as $e): ?>
<div class="alert alert-danger"><?= e($e) ?></div>
<?php endforeach; ?>
<form method="post" class="col-md-6">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input name="email" type="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input name="password" type="password" class="form-control" required>
  </div>
  <button class="btn btn-primary">Create account</button>
  <a href="/login.php" class="btn btn-link">Login</a>
</form>
<?php include __DIR__ . '/../partials/footer.php';