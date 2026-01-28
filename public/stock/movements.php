<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

$q = trim($_GET['q'] ?? '');
$export = isset($_GET['export']) && $_GET['export'] === 'csv';

// Base SQL
$sql = 'SELECT sm.id, sm.moved_at, i.sku, i.name, i.unit, c.name AS category,
        sm.qty, sm.movement_type, sm.notes, sm.customer, s.name AS supplier
        FROM stock_movements sm
        JOIN items i ON i.id = sm.item_id
        LEFT JOIN categories c ON c.id = i.category_id
        LEFT JOIN suppliers s ON s.id = sm.supplier_id
        WHERE (i.sku LIKE :q OR i.name LIKE :q OR sm.notes LIKE :q OR sm.customer LIKE :q)
        ORDER BY sm.moved_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute([':q' => "%{$q}%"]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($export) {
    // --- Export CSV ---
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="stock_movements.csv"');

    $out = fopen('php://output', 'w');
    // Header row
    fputcsv($out, ['Date', 'SKU', 'Name', 'Category', 'Qty', 'Unit', 'Type', 'Supplier', 'Customer', 'Notes']);

    foreach ($rows as $r) {
        fputcsv($out, [
            date('Y-m-d H:i', strtotime($r['moved_at'])),
            $r['sku'],
            $r['name'],
            $r['category'],
            $r['qty'],
            $r['unit'],
            ($r['movement_type'] == 1 ? 'IN' : 'OUT'),
            $r['supplier'],
            $r['customer'],
            $r['notes']
        ]);
    }
    fclose($out);
    exit;
}

include __DIR__ . '/../../partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Stock Movement Activity Report</h3>
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="q" placeholder="Search SKU/Name/Remarks" value="<?= e($q) ?>">
    <button class="btn btn-outline-secondary me-2">Search</button>
    <button class="btn btn-success" name="export" value="csv">Export CSV</button>
  </form>
</div>

<table class="table table-bordered table-sm align-middle">
  <thead class="table-light">
    <tr>
      <th>Date</th><th>SKU</th><th>Name</th><th>Category</th>
      <th>Qty</th><th>Unit</th><th>Type</th><th>Supplier</th><th>Customer</th><th>Notes</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
    <tr class="<?= ($r['movement_type'] == 1) ? 'table-success' : 'table-danger' ?>">
      <td><?= date('Y-m-d H:i', strtotime($r['moved_at'])) ?></td>
      <td><?= e($r['sku']) ?></td>
      <td><?= e($r['name']) ?></td>
      <td><?= e($r['category']) ?></td>
      <td><?= (int)$r['qty'] ?></td>
      <td><?= e($r['unit']) ?></td>
      <td><?= ($r['movement_type'] == 1) ? 'IN' : 'OUT' ?></td>
      <td><?= e($r['supplier']) ?></td>
      <td><?= e($r['customer']) ?></td>
      <td><?= e($r['notes']) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
