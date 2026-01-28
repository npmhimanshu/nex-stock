<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

$err = '';
if (is_post()) {
  $name = trim($_POST['name'] ?? '');
  if ($name === '') $err = 'Name required';
  if (!$err) {
    $stmt = $pdo->prepare('INSERT INTO categories(name) VALUES(?)');
    $stmt->execute([$name]);
    redirect('/categories/index.php');
  }
}
include __DIR__ . '/../../partials/header.php';
?>
<h3>New Category</h3>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="col-md-6">
  <div class="mb-3"><label class="form-label">Name</label>
  <input name="name" class="form-control" required></div>
  <button class="btn btn-primary">Save</button>
</form>
<?php include __DIR__ . '/../../partials/footer.php';