<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Stock Mate - Professional Inventory Management System">
  <meta name="author" content="Stock Mate">
  <title><?= isset($page_title) ? e($page_title) . ' - Stock Mate' : 'Stock Mate - Inventory Management' ?></title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><rect width='16' height='16' fill='%23007bff' rx='3'/><path d='M3 3h10v10H3z' fill='white' opacity='0.2'/><path d='M5 5h6v6H5z' fill='white'/><path d='M6 6h4v4H6z' fill='%23007bff'/></svg>">
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  
  <!-- Custom Styles -->
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
      --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
      --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
      --navbar-height: 70px;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8fafc;
      line-height: 1.6;
    }

    /* Enhanced Navbar Styling */
    .navbar {
      background: var(--primary-gradient) !important;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      padding: 0.75rem 0;
      min-height: var(--navbar-height);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .navbar-brand {
      font-weight: 800;
      font-size: 1.5rem;
      display: flex;
      align-items: center;
      text-shadow: 0 2px 4px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }

    .navbar-brand:hover {
      transform: scale(1.05);
    }

    .brand-icon {
      width: 40px;
      height: 40px;
      background: rgba(255,255,255,0.2);
      border: 2px solid rgba(255,255,255,0.3);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
      font-size: 1.3rem;
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
    }

    .brand-icon:hover {
      background: rgba(255,255,255,0.3);
      transform: rotate(360deg);
    }

    .nav-link {
      font-weight: 600;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border-radius: 10px;
      margin: 0 4px;
      padding: 0.6rem 1rem !important;
      position: relative;
      overflow: hidden;
    }

    .nav-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255,255,255,0.1);
      transition: left 0.3s ease;
      z-index: 0;
    }

    .nav-link:hover::before {
      left: 0;
    }

    .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.15);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .nav-link.active {
      background-color: rgba(255, 255, 255, 0.25);
      font-weight: 700;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    .nav-link i {
      position: relative;
      z-index: 1;
    }

    .nav-link span {
      position: relative;
      z-index: 1;
    }

    /* Enhanced Dropdown Styling */
    .dropdown-menu {
      border: none;
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
      border-radius: 16px;
      margin-top: 12px;
      padding: 0.5rem 0;
      backdrop-filter: blur(20px);
      background: rgba(255,255,255,0.95);
    }

    .dropdown-item {
      padding: 0.75rem 1.5rem;
      font-weight: 500;
      transition: all 0.3s ease;
      border-radius: 0;
      position: relative;
    }

    .dropdown-item:hover {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      transform: translateX(6px);
      color: #495057;
    }

    .dropdown-header {
      padding: 0.75rem 1.5rem 0.5rem;
      font-weight: 700;
      color: #6c757d;
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 0.5px;
    }

    /* User Avatar Enhancements */
    .user-avatar {
      width: 36px;
      height: 36px;
      background: var(--success-gradient);
      border: 2px solid rgba(255,255,255,0.3);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.9rem;
      margin-right: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
      transition: all 0.3s ease;
    }

    .user-avatar:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 16px rgba(0,0,0,0.25);
    }

    /* Notification Badge */
    .notification-badge {
      position: relative;
    }

    .notification-badge .badge {
      position: absolute;
      top: -6px;
      right: -6px;
      font-size: 0.65rem;
      padding: 0.25em 0.45em;
      background: var(--danger-gradient) !important;
      border: 2px solid white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }

    /* Container Enhancements */
    .main-container {
      padding: 2rem;
      max-width: 1400px;
      margin: 0 auto;
      min-height: calc(100vh - var(--navbar-height) - 100px);
    }

    /* Responsive Design */
    @media (max-width: 991.98px) {
      .main-container {
        padding: 1rem;
      }
      
      .nav-link {
        margin: 4px 0;
        padding: 0.75rem 1rem !important;
      }
      
      .dropdown-menu {
        margin-top: 8px;
        border-radius: 12px;
      }
      
      .navbar-brand {
        font-size: 1.3rem;
      }
      
      .brand-icon {
        width: 35px;
        height: 35px;
        font-size: 1.1rem;
      }
    }

    @media (max-width: 575.98px) {
      .main-container {
        padding: 0.75rem;
      }
      
      .navbar-brand span {
        display: none;
      }
      
      .user-avatar {
        width: 32px;
        height: 32px;
        font-size: 0.8rem;
      }
    }

    /* Loading States */
    .btn-loading {
      position: relative;
    }

    .btn-loading::after {
      content: '';
      position: absolute;
      width: 16px;
      height: 16px;
      margin: auto;
      border: 2px solid transparent;
      border-top-color: currentColor;
      border-radius: 50%;
      animation: spin 1s ease infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Enhanced Cards */
    .card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
    }

    .card:hover {
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f3f4;
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb {
      background: #c1c8cd;
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #a8b3ba;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container-fluid">
    <!-- Enhanced Brand -->
    <a class="navbar-brand" href="/dashboard.php">
      <div class="brand-icon">
        <i class="bi bi-boxes text-white"></i>
      </div>
      <span>Stock Mate</span>
    </a>
    
    <!-- Mobile toggle button with enhanced styling -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="nav">
      <?php if (!empty($_SESSION['user'])): ?>
        <!-- Enhanced Main Navigation -->
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="/dashboard.php">
              <i class="bi bi-speedometer2 me-2"></i><span>Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/items/') !== false || basename($_SERVER['PHP_SELF']) === 'items.php' ? 'active' : '' ?>" href="/items/index.php">
              <i class="bi bi-box-seam me-2"></i><span>Items</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/categories/') !== false ? 'active' : '' ?>" href="/categories/index.php">
              <i class="bi bi-tags me-2"></i><span>Categories</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/suppliers/') !== false ? 'active' : '' ?>" href="/suppliers/index.php">
              <i class="bi bi-building me-2"></i><span>Suppliers</span>
            </a>
          </li>
          
          <!-- Enhanced Stock Operations Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle <?= strpos($_SERVER['PHP_SELF'], '/stock/') !== false ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-arrow-up-down me-2"></i><span>Stock</span>
            </a>
            <ul class="dropdown-menu">
              <li><h6 class="dropdown-header">Stock Operations</h6></li>
              <li>
                <a class="dropdown-item" href="/stock/receive.php">
                  <i class="bi bi-arrow-down-circle text-success me-3"></i>
                  <div>
                    <strong>Receive Stock</strong>
                    <small class="text-muted d-block">Add inventory items</small>
                  </div>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="/stock/issue.php">
                  <i class="bi bi-arrow-up-circle text-danger me-3"></i>
                  <div>
                    <strong>Issue Stock</strong>
                    <small class="text-muted d-block">Remove inventory items</small>
                  </div>
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item" href="/stock/movements.php">
                  <i class="bi bi-clock-history text-info me-3"></i>
                  <div>
                    <strong>Movement History</strong>
                    <small class="text-muted d-block">Track all changes</small>
                  </div>
                </a>
              </li>
            </ul>
          </li>
          
          <!-- Enhanced Reports Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle <?= strpos($_SERVER['PHP_SELF'], '/reports/') !== false ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-bar-chart me-2"></i><span>Reports</span>
            </a>
            <ul class="dropdown-menu">
              <li><h6 class="dropdown-header">Available Reports</h6></li>
              <li>
                <a class="dropdown-item" href="/reports/stock.php">
                  <i class="bi bi-clipboard-data text-primary me-3"></i>
                  <div>
                    <strong>Stock Report</strong>
                    <small class="text-muted d-block">Current inventory levels</small>
                  </div>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="/reports/low-stock.php">
                  <i class="bi bi-exclamation-triangle text-warning me-3"></i>
                  <div>
                    <strong>Low Stock Report</strong>
                    <small class="text-muted d-block">Items needing reorder</small>
                  </div>
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item" href="/reports/movements.php">
                  <i class="bi bi-graph-up text-success me-3"></i>
                  <div>
                    <strong>Activity Report</strong>
                    <small class="text-muted d-block">Stock movement trends</small>
                  </div>
                </a>
              </li>
            </ul>
          </li>
        </ul>
        
        <!-- Enhanced Right side navigation -->
        <ul class="navbar-nav">
          <!-- Enhanced Notifications -->
          <?php
          // Get low stock count for notifications
          $low_stock_count = 0;
          if (isset($pdo)) {
            try {
              $low_stock_count = $pdo->query("
                SELECT COUNT(*) as count FROM (
                  SELECT i.id
                  FROM items i
                  LEFT JOIN stock_movements sm ON sm.item_id = i.id
                  GROUP BY i.id, i.min_qty
                  HAVING COALESCE(SUM(sm.qty * sm.movement_type), 0) < i.min_qty
                ) as low_items
              ")->fetch()['count'];
            } catch (Exception $e) {
              // Silently handle error
            }
          }
          ?>
          <li class="nav-item dropdown me-2">
            <a class="nav-link notification-badge" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
              <i class="bi bi-bell fs-5"></i>
              <?php if ($low_stock_count > 0): ?>
                <span class="badge bg-danger rounded-pill"><?= $low_stock_count ?></span>
              <?php endif; ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" style="width: 320px;">
              <li>
                <h6 class="dropdown-header d-flex justify-content-between align-items-center">
                  <span>Notifications</span>
                  <?php if ($low_stock_count > 0): ?>
                    <span class="badge bg-primary rounded-pill"><?= $low_stock_count ?></span>
                  <?php endif; ?>
                </h6>
              </li>
              <li><hr class="dropdown-divider"></li>
              <?php if ($low_stock_count > 0): ?>
              <li>
                <a class="dropdown-item" href="/reports/low-stock.php">
                  <div class="d-flex align-items-start">
                    <div class="flex-shrink-0 me-3">
                      <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                    </div>
                    <div class="flex-grow-1">
                      <strong class="d-block">Low Stock Alert</strong>
                      <p class="mb-1 small text-muted"><?= $low_stock_count ?> item(s) below minimum level</p>
                      <small class="text-muted">Requires attention</small>
                    </div>
                  </div>
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <?php else: ?>
              <li>
                <div class="dropdown-item-text text-center py-4">
                  <i class="bi bi-check-circle text-success fs-1"></i>
                  <p class="mb-0 mt-2 text-muted">No notifications</p>
                  <small class="text-muted">All systems running smoothly</small>
                </div>
              </li>
              <li><hr class="dropdown-divider"></li>
              <?php endif; ?>
              <li>
                <a class="dropdown-item text-center small fw-semibold" href="/reports/low-stock.php">
                  <i class="bi bi-arrow-right me-1"></i>View all alerts
                </a>
              </li>
            </ul>
          </li>
          
          <!-- Enhanced User Profile -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['user']['name'], 0, 1)) ?>
              </div>
              <span class="d-none d-md-inline fw-semibold"><?= e($_SESSION['user']['name']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <div class="dropdown-header">
                  <div class="d-flex align-items-center">
                    <div class="user-avatar me-3">
                      <?= strtoupper(substr($_SESSION['user']['name'], 0, 1)) ?>
                    </div>
                    <div>
                      <strong class="d-block"><?= e($_SESSION['user']['name']) ?></strong>
                      <?php if (!empty($_SESSION['user']['email'])): ?>
                        <small class="text-muted"><?= e($_SESSION['user']['email']) ?></small>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item" href="/profile.php">
                  <i class="bi bi-person me-3"></i>My Profile
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="/settings.php">
                  <i class="bi bi-gear me-3"></i>Settings
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="/help.php">
                  <i class="bi bi-question-circle me-3"></i>Help & Support
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-danger" href="/logout.php">
                  <i class="bi bi-box-arrow-right me-3"></i>Logout
                </a>
              </li>
            </ul>
          </li>
        </ul>
        
      <?php else: ?>
        <!-- Enhanced Login/Register for non-authenticated users -->
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="/login.php">
              <i class="bi bi-box-arrow-in-right me-2"></i><span>Login</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link btn btn-light text-primary ms-2 px-3 fw-semibold" href="/register.php" style="border-radius: 8px;">
              <i class="bi bi-person-plus me-2"></i><span>Register</span>
            </a>
          </li>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Main Content Container -->
<div class="main-container">