<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../middleware/auth.php';
require __DIR__ . '/../utils/helpers.php';
include __DIR__ . '/../partials/header.php';

// KPIs - with error handling
try {
    $items = $pdo->query('SELECT COUNT(*) c FROM items')->fetch()['c'];
} catch (Exception $e) {
    $items = 0;
}

try {
    $suppliers = $pdo->query('SELECT COUNT(*) c FROM suppliers')->fetch()['c'];
} catch (Exception $e) {
    $suppliers = 0;
}

// Calculate total value
try {
    $total_value = $pdo->query("
        SELECT COALESCE(SUM(i.cost_price * COALESCE(stock.on_hand, 0)), 0) as total
        FROM items i
        LEFT JOIN (
            SELECT item_id, SUM(qty * movement_type) as on_hand
            FROM stock_movements
            GROUP BY item_id
        ) stock ON stock.item_id = i.id
    ")->fetch()['total'];
} catch (Exception $e) {
    $total_value = 0;
}

try {
    $low = $pdo->query("
        SELECT i.id, i.name, i.min_qty, COALESCE(SUM(sm.qty * sm.movement_type), 0) AS on_hand
        FROM items i
        LEFT JOIN stock_movements sm ON sm.item_id = i.id
        GROUP BY i.id, i.min_qty, i.name
        HAVING on_hand < i.min_qty
        ORDER BY (on_hand / i.min_qty) ASC
        LIMIT 5
    ")->fetchAll();
} catch (Exception $e) {
    $low = [];
}

$low_count = count($low);

// Recent activity (last 10 stock movements)
try {
    $recent_movements = $pdo->query("
        SELECT sm.*, i.name as item_name
        FROM stock_movements sm
        JOIN items i ON i.id = sm.item_id
        ORDER BY sm.moved_at DESC
        LIMIT 10
    ")->fetchAll();
} catch (Exception $e) {
    $recent_movements = [];
}

// Top selling items (based on outgoing movements)
try {
    $top_items = $pdo->query("
        SELECT i.name, SUM(ABS(sm.qty)) as total_moved
        FROM items i
        JOIN stock_movements sm ON i.id = sm.item_id
        WHERE sm.movement_type = -1 AND sm.moved_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY i.id, i.name
        ORDER BY total_moved DESC
        LIMIT 5
    ")->fetchAll();
} catch (Exception $e) {
    $top_items = [];
}
?>

<!-- Page Header with Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/dashboard.php" class="text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="display-6 fw-bold text-primary mb-2">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </h1>
        <p class="text-muted mb-0 lead">Welcome back! Here's what's happening with your inventory.</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-success fs-6 px-3 py-2">
            <i class="bi bi-clock me-1"></i>
            Last updated: <?= date('M j, Y g:i A') ?>
        </span>
        <button class="btn btn-outline-secondary btn-sm" onclick="location.reload()">
            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
        </button>
    </div>
</div>

<!-- Alert for Low Stock -->
<?php if ($low_count > 0): ?>
<div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Attention!</strong> You have <?= $low_count ?> item(s) running low on stock.
    <a href="/reports/low-stock.php" class="alert-link">View details</a>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- KPI Cards -->
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-gradient rounded-4 p-3 shadow-sm">
                            <i class="bi bi-box-seam text-white" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1 text-uppercase small fw-semibold">Total Items</h6>
                        <h2 class="mb-1 fw-bold text-dark"><?= e($items) ?></h2>
                        <small class="text-success fw-medium">
                            <i class="bi bi-arrow-up"></i> Active inventory
                        </small>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-gradient rounded-4 p-3 shadow-sm">
                            <i class="bi bi-building text-white" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1 text-uppercase small fw-semibold">Suppliers</h6>
                        <h2 class="mb-1 fw-bold text-dark"><?= e($suppliers) ?></h2>
                        <small class="text-info fw-medium">
                            <i class="bi bi-handshake"></i> Active partners
                        </small>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: 85%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-<?= $low_count > 0 ? 'warning' : 'success' ?> bg-gradient rounded-4 p-3 shadow-sm">
                            <i class="bi bi-<?= $low_count > 0 ? 'exclamation-triangle' : 'shield-check' ?> text-white" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1 text-uppercase small fw-semibold">Low Stock Alerts</h6>
                        <h2 class="mb-1 fw-bold text-<?= $low_count > 0 ? 'warning' : 'success' ?>"><?= e($low_count) ?></h2>
                        <small class="text-<?= $low_count > 0 ? 'warning' : 'success' ?> fw-medium">
                            <i class="bi bi-<?= $low_count > 0 ? 'exclamation-triangle' : 'check-circle' ?>"></i> 
                            <?= $low_count > 0 ? 'Needs attention' : 'All good' ?>
                        </small>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-<?= $low_count > 0 ? 'warning' : 'success' ?>" role="progressbar" style="width: <?= $low_count > 0 ? '75%' : '100%' ?>"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-gradient rounded-4 p-3 shadow-sm">
                            <i class="bi bi-currency-dollar text-white" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1 text-uppercase small fw-semibold">Total Value</h6>
                        <h2 class="mb-1 fw-bold text-dark">$<?= number_format($total_value, 0) ?></h2>
                        <small class="text-success fw-medium">
                            <i class="bi bi-graph-up"></i> Inventory value
                        </small>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 90%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Low Stock Items -->
    <?php if ($low_count > 0): ?>
    <div class="col-lg-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-gradient-warning text-white border-0">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Low Stock Items
                    </h5>
                    <span class="badge bg-white text-warning fw-bold"><?= $low_count ?></span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($low as $item): ?>
                        <?php 
                            $percentage = ($item['on_hand'] / $item['min_qty']) * 100;
                            $urgency = $percentage < 25 ? 'danger' : ($percentage < 50 ? 'warning' : 'info');
                        ?>
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-semibold"><?= e($item['name']) ?></h6>
                                    <small class="text-muted">
                                        <i class="bi bi-box me-1"></i>
                                        Current: <?= e($item['on_hand']) ?> | Min: <?= e($item['min_qty']) ?>
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-<?= $urgency ?> rounded-pill px-3 py-2">
                                        <?= number_format($percentage, 0) ?>%
                                    </span>
                                </div>
                            </div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-<?= $urgency ?>" role="progressbar" 
                                     style="width: <?= min($percentage, 100) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="/reports/low-stock.php" class="btn btn-outline-warning btn-sm w-100">
                        <i class="bi bi-eye me-1"></i>View All Low Stock Items
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Activity -->
    <div class="col-lg-<?= $low_count > 0 ? '6' : '8' ?> col-xl-<?= $low_count > 0 ? '4' : '8' ?>">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-semibold text-primary">
                        <i class="bi bi-clock-history me-2"></i>
                        Recent Activity
                    </h5>
                    <a href="/reports/movements.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-right me-1"></i>View All
                    </a>
                </div>
            </div>
            <div class="card-body pt-2 px-0">
                <?php if (!empty($recent_movements)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($recent_movements, 0, 6) as $movement): ?>
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-<?= $movement['movement_type'] == 1 ? 'success' : 'danger' ?> bg-opacity-10 rounded-circle p-2">
                                            <i class="bi bi-arrow-<?= $movement['movement_type'] == 1 ? 'up' : 'down' ?>-circle text-<?= $movement['movement_type'] == 1 ? 'success' : 'danger' ?>" style="font-size: 1.2rem;"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1 fw-semibold"><?= e($movement['item_name']) ?></h6>
                                        <small class="text-muted">
                                            <span class="badge bg-light text-dark me-1">
                                                <?= $movement['movement_type'] == 1 ? '+' : '-' ?><?= e($movement['qty']) ?>
                                            </span>
                                            <?php if (!empty($movement['notes'])): ?>
                                                • <?= e(substr($movement['notes'], 0, 30)) ?><?= strlen($movement['notes']) > 30 ? '...' : '' ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted">
                                            <?= date('M j, g:i A', strtotime($movement['moved_at'])) ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mb-0 mt-2">No recent activity</p>
                        <small class="text-muted">Stock movements will appear here</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Top Moving Items -->
    <?php if (!empty($top_items)): ?>
    <div class="col-lg-12 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pb-2">
                <h5 class="mb-0 fw-semibold text-success">
                    <i class="bi bi-graph-up-arrow me-2"></i>
                    Top Moving Items (30 days)
                </h5>
            </div>
            <div class="card-body pt-2">
                <?php foreach ($top_items as $index => $item): ?>
                    <div class="d-flex align-items-center py-2 <?= $index < count($top_items) - 1 ? 'border-bottom' : '' ?>">
                        <div class="flex-shrink-0">
                            <span class="badge bg-success rounded-circle p-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                <?= $index + 1 ?>
                            </span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1 fw-semibold"><?= e($item['name']) ?></h6>
                            <small class="text-muted">
                                <i class="bi bi-box-arrow-right me-1"></i>
                                <?= e($item['total_moved']) ?> units moved
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4 fw-bold text-primary">
                    <i class="bi bi-lightning-charge-fill me-2"></i>
                    Quick Actions
                </h5>
                <div class="row g-3">
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <a href="/items/create.php" class="btn btn-outline-primary w-100 py-4 text-decoration-none hover-lift">
                            <i class="bi bi-plus-circle-fill mb-2 d-block" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Add New Item</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <a href="/stock/receive.php" class="btn btn-outline-success w-100 py-4 text-decoration-none hover-lift">
                            <i class="bi bi-arrow-up-circle-fill mb-2 d-block" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Receive Stock</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <a href="/stock/issue.php" class="btn btn-outline-danger w-100 py-4 text-decoration-none hover-lift">
                            <i class="bi bi-arrow-down-circle-fill mb-2 d-block" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Issue Stock</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <a href="/suppliers/create.php" class="btn btn-outline-info w-100 py-4 text-decoration-none hover-lift">
                            <i class="bi bi-building-fill-add mb-2 d-block" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Add Supplier</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <a href="/reports/stock.php" class="btn btn-outline-secondary w-100 py-4 text-decoration-none hover-lift">
                            <i class="bi bi-bar-chart-fill mb-2 d-block" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Stock Report</span>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <a href="/categories/create.php" class="btn btn-outline-warning w-100 py-4 text-decoration-none hover-lift">
                            <i class="bi bi-tags-fill mb-2 d-block" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Add Category</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
:root {
    --bs-primary: #0d6efd;
    --bs-success: #198754;
    --bs-warning: #ffc107;
    --bs-danger: #dc3545;
    --bs-info: #0dcaf0;
}

.hover-card {
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.08) !important;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #ffc107 0%, #ffcd39 100%) !important;
}

.card {
    border-radius: 16px !important;
}

.card-header {
    border-radius: 16px 16px 0 0 !important;
}

.btn {
    border-radius: 12px !important;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.badge {
    border-radius: 8px !important;
}

.progress {
    border-radius: 4px !important;
}

.list-group-item:hover {
    background-color: rgba(0,0,0,0.02);
    transition: background-color 0.2s ease;
}

.bg-opacity-10 {
    --bs-bg-opacity: 0.1;
}

/* Custom scrollbar for better UX */
.card-body::-webkit-scrollbar {
    width: 4px;
}

.card-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 2px;
}

.card-body::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 2px;
}

.card-body::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .display-6 {
        font-size: 1.5rem !important;
    }
    
    .hover-card:hover {
        transform: none;
    }
    
    .hover-lift:hover {
        transform: none;
    }
}
</style>

<?php include __DIR__ . '/../partials/footer.php'; ?>