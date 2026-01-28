<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

$cats = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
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
    $stmt = $pdo->prepare('INSERT INTO items(sku,name,category_id,unit,cost_price,sell_price,min_qty) VALUES(?,?,?,?,?,?,?)');
    $stmt->execute([$sku,$name,$category_id ?: null,$unit,$cost,$sell,$min]);
    redirect('/items/index.php');
  }
}
include __DIR__ . '/../../partials/header.php';
?>
<h3>New Item</h3>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="col-md-8">
  <div class="row g-3">
    <div class="col-md-3"><label class="form-label">SKU</label><input name="sku" class="form-control" required></div>
    <div class="col-md-5"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Category</label>
      <select name="category_id" class="form-select">
        <option value="">—</option>
        <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2"><label class="form-label">Unit</label><input name="unit" class="form-control" value="pcs"></div>
    <div class="col-md-2"><label class="form-label">Cost Price</label><input name="cost_price" type="number" step="0.01" class="form-control" value="0"></div>
    <div class="col-md-2"><label class="form-label">Sell Price</label><input name="sell_price" type="number" step="0.01" class="form-control" value="0"></div>
    <div class="col-md-2"><label class="form-label">Min Qty</label><input name="min_qty" type="number" class="form-control" value="0"></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Save</button></div>
</form>
<?php include __DIR__ . '/../../partials/footer.php';