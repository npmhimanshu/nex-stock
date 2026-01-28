<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../utils/helpers.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$errors = [];
if (is_post()) {
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';

  $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if (!$user || !password_verify($pass, $user['password_hash'])) {
    $errors[] = 'Invalid credentials';
  } else {
    $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email']];
    redirect('/dashboard.php');
  }
}
include __DIR__ . '/../partials/header.php';
?>
<h3>Login</h3>
<?php foreach ($errors as $e): ?>
<div class="alert alert-danger"><?= e($e) ?></div>
<?php endforeach; ?>
<form method="post" class="col-md-6">
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input name="email" type="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input name="password" type="password" class="form-control" required>
  </div>
  <button class="btn btn-primary">Login</button>
  <a href="/register.php" class="btn btn-link">Register</a>
</form>
<?php include __DIR__ . '/../partials/footer.php';