<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

$err = '';
if (is_post()) {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $address = trim($_POST['address'] ?? '');
  if ($name==='') $err='Name required';
  if (!$err) {
    $stmt=$pdo->prepare('INSERT INTO suppliers(name,email,phone,address) VALUES(?,?,?,?)');
    $stmt->execute([$name,$email,$phone,$address]);
    redirect('/suppliers/index.php');
  }
}
include __DIR__ . '/../../partials/header.php';
?>
<h3>New Supplier</h3>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="col-md-8">
  <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="3"></textarea></div>
  <button class="btn btn-primary">Save</button>
</form>
<?php include __DIR__ . '/../../partials/footer.php';