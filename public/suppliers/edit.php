<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare('SELECT * FROM suppliers WHERE id=?');
$stmt->execute([$id]);
$row=$stmt->fetch();
if(!$row){ http_response_code(404); echo 'Not found'; exit; }

$err='';
if(is_post()){
  $name=trim($_POST['name']??'');
  $email=trim($_POST['email']??'');
  $phone=trim($_POST['phone']??'');
  $address=trim($_POST['address']??'');
  if($name==='') $err='Name required';
  if(!$err){
    $stmt=$pdo->prepare('UPDATE suppliers SET name=?,email=?,phone=?,address=? WHERE id=?');
    $stmt->execute([$name,$email,$phone,$address,$id]);
    redirect('/suppliers/index.php');
  }
}
include __DIR__ . '/../../partials/header.php';
?>
<h3>Edit Supplier</h3>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="col-md-8">
  <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" value="<?= e($row['name']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="<?= e($row['email']) ?>"></div>
  <div class="mb-3"><label class="form-label">Phone</label><input name="phone" class="form-control" value="<?= e($row['phone']) ?>"></div>
  <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="3"><?= e($row['address']) ?></textarea></div>
  <button class="btn btn-primary">Update</button>
</form>
<?php include __DIR__ . '/../../partials/footer.php';