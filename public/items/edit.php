<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

$id = (int)($_GET['id'] ?? 0);
$cats = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$stmt = $pdo->prepare('SELECT * FROM items WHERE id=?');
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) { http_response_code(404); echo 'Not found'; exit; }

$err = '';
if (is_post()) {
  $sku = trim($_POST['sku'] ?? '');
  $name = trim($_POST['name'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $unit = trim($_POST['unit'] ?? 'pcs');
  $cost = (float)($_POST['cost_price'] ?? 0);
  $sell = (float)($_POST['sell_price'] ?? 0);
  $min = (int)($_POST['min_qty'] ?? 0);

  if ($sku === '' || $name === '') $err = 'SKU and Name are required';
  if (!$err) {
    $stmt = $pdo->prepare('UPDATE items SET sku=?, name=?, category_id=?, unit=?, cost_price=?, sell_price=?, min_qty=? WHERE id=?');
    $stmt->execute([$sku,$name,$category_id ?: null,$unit,$cost,$sell,$min,$id]);
    redirect('/items/index.php');
  }
}
include __DIR__ . '/../../partials/header.php';
?>
<h3>Edit Item</h3>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="col-md-8">
  <div class="row g-3">
    <div class="col-md-3"><label class="form-label">SKU</label><input name="sku" class="form-control" value="<?= e($item['sku']) ?>" required></div>
    <div class="col-md-5"><label class="form-label">Name</label><input name="name" class="form-control" value="<?= e($item['name']) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Category</label>
      <select name="category_id" class="form-select">
        <option value="">—</option>
        <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $item['category_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2"><label class="form-label">Unit</label><input name="unit" class="form-control" value="<?= e($item['unit']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Cost Price</label><input name="cost_price" type="number" step="0.01" class="form-control" value="<?= e($item['cost_price']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Sell Price</label><input name="sell_price" type="number" step="0.01" class="form-control" value="<?= e($item['sell_price']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Min Qty</label><input name="min_qty" type="number" class="form-control" value="<?= e($item['min_qty']) ?>"></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Update</button></div>
</form>
<?php include __DIR__ . '/../../partials/footer.php';