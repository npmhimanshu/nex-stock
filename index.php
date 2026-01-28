<?php
/**
 * Front Controller / Router for Stock Mate
 * Allows running the app from root: php -S localhost:5050
 */

// Get the requested URI
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove leading slash
$requestUri = ltrim($requestUri, '/');

// If empty, redirect to dashboard
if (empty($requestUri) || $requestUri === 'index.php') {
    header('Location: /dashboard.php');
    exit;
}

// Check if it's a static file (CSS, JS, images, etc.)
$extension = pathinfo($requestUri, PATHINFO_EXTENSION);
$staticExtensions = ['css', 'js', 'jpg', 'jpeg', 'png', 'gif', 'svg', 'ico', 'woff', 'woff2', 'ttf', 'eot'];

if (in_array(strtolower($extension), $staticExtensions)) {
    // Try to serve from public directory first
    $publicPath = __DIR__ . '/public/' . $requestUri;
    if (file_exists($publicPath)) {
        return false; // Let PHP's built-in server handle it
    }
    
    // Try from root
    $rootPath = __DIR__ . '/' . $requestUri;
    if (file_exists($rootPath)) {
        return false; // Let PHP's built-in server handle it
    }
    
    // Not found
    http_response_code(404);
    echo '404 - File not found';
    exit;
}

// Define routes mapping
$routes = [
    // Root files that should be accessible from root
    'login.php' => '/public/login.php',
    'register.php' => '/public/register.php',
    'logout.php' => '/public/logout.php',
    'dashboard.php' => '/public/dashboard.php',
    
    // Categories
    'categories/index.php' => '/public/categories/index.php',
    'categories/create.php' => '/public/categories/create.php',
    'categories/edit.php' => '/public/categories/edit.php',
    
    // Items
    'items/index.php' => '/public/items/index.php',
    'items/create.php' => '/public/items/create.php',
    'items/edit.php' => '/public/items/edit.php',
    
    // Suppliers
    'suppliers/index.php' => '/public/suppliers/index.php',
    'suppliers/create.php' => '/public/suppliers/create.php',
    'suppliers/edit.php' => '/public/suppliers/edit.php',
    
    // Stock operations
    'stock/receive.php' => '/public/stock/receive.php',
    'stock/issue.php' => '/public/stock/issue.php',
    'stock/movements.php' => '/public/stock/movements.php',
    
    // Reports
    'reports/stock.php' => '/public/reports/stock.php',
    'reports/low-stock.php' => '/public/reports/low-stock.php',
    'reports/movements.php' => '/public/reports/movements.php',
];

// Check if the route exists in our mapping
if (isset($routes[$requestUri])) {
    $targetFile = __DIR__ . $routes[$requestUri];
    
    if (file_exists($targetFile)) {
        // Include the file
        require $targetFile;
        exit;
    }
}

// Try to find the file directly in public directory
$publicFile = __DIR__ . '/public/' . $requestUri;
if (file_exists($publicFile) && is_file($publicFile)) {
    require $publicFile;
    exit;
}

// 404 - Not Found
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-md-8 col-lg-6 text-center">
                <div class="card shadow-lg border-0" style="border-radius: 20px;">
                    <div class="card-body p-5">
                        <div class="mb-4">
                            <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 6rem; animation: pulse 2s infinite;"></i>
                        </div>
                        <h1 class="display-4 fw-bold text-dark mb-3">404</h1>
                        <h2 class="h4 text-muted mb-4">Page Not Found</h2>
                        <p class="lead text-muted mb-4">
                            The page you're looking for doesn't exist or has been moved.
                        </p>
                        <div class="alert alert-light border mb-4">
                            <small class="text-muted">
                                <i class="bi bi-link-45deg me-2"></i>
                                Requested: <code class="text-danger"><?= htmlspecialchars($requestUri) ?></code>
                            </small>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="/dashboard.php" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-house-door me-2"></i>Go to Dashboard
                            </a>
                            <button onclick="window.history.back()" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bi bi-arrow-left me-2"></i>Go Back
                            </button>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="row text-start g-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-link me-2"></i>Quick Links
                                </h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <a href="/items/index.php" class="text-decoration-none">
                                            <i class="bi bi-box-seam me-2"></i>Items
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="/categories/index.php" class="text-decoration-none">
                                            <i class="bi bi-tags me-2"></i>Categories
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="/suppliers/index.php" class="text-decoration-none">
                                            <i class="bi bi-building me-2"></i>Suppliers
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-success mb-3">
                                    <i class="bi bi-bar-chart me-2"></i>Reports
                                </h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <a href="/reports/stock.php" class="text-decoration-none">
                                            <i class="bi bi-clipboard-data me-2"></i>Stock Report
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="/reports/low-stock.php" class="text-decoration-none">
                                            <i class="bi bi-exclamation-triangle me-2"></i>Low Stock
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="/reports/movements.php" class="text-decoration-none">
                                            <i class="bi bi-clock-history me-2"></i>Movements
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <p class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        If you believe this is an error, please contact support.
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }
        
        .card {
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        a:not(.btn) {
            color: #0d6efd;
            transition: all 0.2s ease;
        }
        
        a:not(.btn):hover {
            color: #0a58ca;
            padding-left: 5px;
        }
    </style>
</body>
</html>
