<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

// delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    redirect('/items/index.php');
}

$sql = 'SELECT i.*, c.name AS category_name,
        COALESCE(SUM(sm.qty * sm.movement_type), 0) AS on_hand
        FROM items i
        LEFT JOIN categories c ON c.id = i.category_id
        LEFT JOIN stock_movements sm ON sm.item_id = i.id
        GROUP BY i.id 
        ORDER BY i.name';
$rows = $pdo->query($sql)->fetchAll();

include __DIR__ . '/../../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Items</h3>
    <a class="btn btn-primary" href="/items/create.php">New Item</a>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th>SKU</th>
            <th>Name</th>
            <th>Category</th>
            <th>On Hand</th>
            <th>Min</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr class="<?= ($r['on_hand'] < $r['min_qty']) ? 'table-warning' : '' ?>">
            <td><?= e($r['sku']) ?></td>
            <td><?= e($r['name']) ?></td>
            <td><?= e($r['category_name']) ?></td>
            <td><?= e($r['on_hand']) ?> <?= e($r['unit']) ?></td>
            <td><?= e($r['min_qty']) ?></td>
            <td>
                <a class="btn btn-sm btn-outline-secondary" href="/items/edit.php?id=<?= $r['id'] ?>">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php include __DIR__ . '/../../partials/footer.php'; 
