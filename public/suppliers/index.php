<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM suppliers WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    redirect('/suppliers/index.php');
}

$rows = $pdo->query('SELECT * FROM suppliers ORDER BY created_at DESC')->fetchAll();

include __DIR__ . '/../../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Suppliers</h3>
    <a class="btn btn-primary" href="/suppliers/create.php">New Supplier</a>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['name']) ?></td>
            <td><?= e($r['email']) ?></td>
            <td><?= e($r['phone']) ?></td>
            <td>
                <a class="btn btn-sm btn-outline-secondary" href="/suppliers/edit.php?id=<?= $r['id'] ?>">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include __DIR__ . '/../../partials/footer.php'; 
