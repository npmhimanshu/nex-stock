<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';
include __DIR__ . '/../../partials/header.php';

$q = trim($_GET['q'] ?? '');

$sql = 'SELECT i.id, i.sku, i.name, i.unit, i.min_qty, c.name AS category,
        COALESCE(SUM(sm.qty*sm.movement_type),0) AS on_hand,
        SUM(CASE WHEN sm.movement_type=1 THEN sm.qty ELSE 0 END) AS total_in,
        SUM(CASE WHEN sm.movement_type=-1 THEN sm.qty ELSE 0 END) AS total_out
        FROM items i
        LEFT JOIN categories c ON c.id=i.category_id
        LEFT JOIN stock_movements sm ON sm.item_id=i.id
        WHERE (i.sku LIKE :q OR i.name LIKE :q)
        GROUP BY i.id
        HAVING on_hand < i.min_qty
        ORDER BY i.name';
$stmt = $pdo->prepare($sql);
$stmt->execute([':q'=>"%{$q}%"]);
$rows = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Low Stock Report</h3>
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="q" placeholder="Search SKU/Name" value="<?= e($q) ?>">
    <button class="btn btn-outline-secondary">Search</button>
  </form>
</div>

<table class="table table-bordered table-sm align-middle">
  <thead class="table-light">
    <tr><th>SKU</th><th>Name</th><th>Category</th><th>On Hand</th><th>Min</th><th>Total In</th><th>Total Out</th></tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
    <tr class="table-warning">
      <td><?= e($r['sku']) ?></td>
      <td><?= e($r['name']) ?></td>
      <td><?= e($r['category']) ?></td>
      <td><?= (int)$r['on_hand'] ?> <?= e($r['unit']) ?></td>
      <td><?= (int)$r['min_qty'] ?></td>
      <td><?= (int)$r['total_in'] ?></td>
      <td><?= (int)$r['total_out'] ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../../partials/footer.php'; ?>