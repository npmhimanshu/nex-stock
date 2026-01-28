<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM categories WHERE id=?');
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) { http_response_code(404); echo 'Not found'; exit; }

$err = '';
if (is_post()) {
  $name = trim($_POST['name'] ?? '');
  if ($name === '') $err = 'Name required';
  if (!$err) {
    $stmt = $pdo->prepare('UPDATE categories SET name=? WHERE id=?');
    $stmt->execute([$name,$id]);
    redirect('/categories/index.php');
  }
}
include __DIR__ . '/../../partials/header.php';
?>
<h3>Edit Category</h3>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="col-md-6">
  <div class="mb-3"><label class="form-label">Name</label>
  <input name="name" class="form-control" value="<?= e($row['name']) ?>" required></div>
  <button class="btn btn-primary">Update</button>
</form>
<?php include __DIR__ . '/../../partials/footer.php';