<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

$items = $pdo->query('SELECT i.id, i.sku, i.name, COALESCE(SUM(sm.qty*sm.movement_type),0) AS on_hand
                      FROM items i LEFT JOIN stock_movements sm ON sm.item_id=i.id
                      GROUP BY i.id ORDER BY i.name')->fetchAll();
$err = '';
if (is_post()) {
  $item_id = (int)($_POST['item_id'] ?? 0);
  $qty = (int)($_POST['qty'] ?? 0);
  $price = (float)($_POST['unit_price'] ?? 0);
  $customer = trim($_POST['customer'] ?? '');
  $notes = trim($_POST['notes'] ?? '');
  if ($item_id<=0 || $qty<=0) $err='Item and positive quantity required';
  // enforce available stock
  if (!$err) {
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(qty*movement_type),0) AS on_hand FROM stock_movements WHERE item_id=?');
    $stmt->execute([$item_id]);
    $on = (int)$stmt->fetch()['on_hand'];
    if ($qty > $on) $err = 'Insufficient stock';
  }
  if (!$err) {
    $stmt = $pdo->prepare('INSERT INTO stock_movements(item_id, qty, unit_price, movement_type, ref_type, customer, notes) VALUES(?,?,?,?,?,?,?)');
    $stmt->execute([$item_id,$qty,$price,-1,'sale',$customer,$notes]);
    redirect('/reports/stock.php');
  }
}
include __DIR__ . '/../../partials/header.php';
?>
<h3>Issue Stock</h3>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="col-md-8">
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Item</label>
      <select name="item_id" class="form-select" required>
        <option value="">— Select —</option>
        <?php foreach ($items as $i): ?><option value="<?= $i['id'] ?>"><?= e($i['sku'].' — '.$i['name'].' (On: '.$i['on_hand'].')') ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3"><label class="form-label">Qty</label><input name="qty" type="number" min="1" class="form-control" required></div>
    <div class="col-md-3"><label class="form-label">Unit Price</label><input name="unit_price" type="number" step="0.01" class="form-control" value="0"></div>
    <div class="col-md-6"><label class="form-label">Customer</label><input name="customer" class="form-control"></div>
    <div class="col-md-12"><label class="form-label">Notes</label><input name="notes" class="form-control"></div>
  </div>
  <div class="mt-3"><button class="btn btn-danger">Issue Stock</button></div>
</form>
<?php include __DIR__ . '/../../partials/footer.php';