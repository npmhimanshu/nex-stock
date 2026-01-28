<?php
require __DIR__ . '/../../config/db.php';
require __DIR__ . '/../../middleware/auth.php';
require __DIR__ . '/../../utils/helpers.php';

// Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    redirect('/categories/index.php');
}

$rows = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

include __DIR__ . '/../../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Categories</h3>
    <a class="btn btn-primary" href="/categories/create.php">New Category</a>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['name']) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-secondary" href="/categories/edit.php?id=<?= $r['id'] ?>">Edit</a>
                    <a class="btn btn-sm btn-outline-danger" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include __DIR__ . '/../../partials/footer.php'; 
