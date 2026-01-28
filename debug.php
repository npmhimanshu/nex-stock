<?php
/**
 * Debug Script for Production Issues
 * Access this file to check database connectivity and table status
 * DELETE THIS FILE AFTER DEBUGGING!
 */

// Start output
echo "<!DOCTYPE html><html><head><title>Stock Mate Debug</title>";
echo "<style>body{font-family:Arial;padding:20px;background:#f5f5f5;} .success{color:green;} .error{color:red;} .info{color:blue;} pre{background:#fff;padding:10px;border:1px solid #ddd;}</style>";
echo "</head><body>";
echo "<h1>Stock Mate - Debug Information</h1>";

// 1. Check PHP Version
echo "<h2>PHP Configuration</h2>";
echo "<p>PHP Version: <strong>" . phpversion() . "</strong></p>";
echo "<p>Server: <strong>" . $_SERVER['SERVER_SOFTWARE'] . "</strong></p>";
echo "<p>Document Root: <strong>" . $_SERVER['DOCUMENT_ROOT'] . "</strong></p>";

// 2. Check if config file exists
echo "<h2>Configuration Files</h2>";
$config_file = __DIR__ . '/config/db.php';
if (file_exists($config_file)) {
    echo "<p class='success'>✓ config/db.php exists</p>";
} else {
    echo "<p class='error'>✗ config/db.php NOT FOUND</p>";
    echo "<p>Expected location: <code>$config_file</code></p>";
}

// 3. Try to include config
echo "<h2>Database Connection</h2>";
try {
    require __DIR__ . '/config/db.php';
    echo "<p class='success'>✓ Database config loaded successfully</p>";
    
    // Check connection
    if (isset($pdo)) {
        echo "<p class='success'>✓ PDO connection established</p>";
        
        // Test query
        try {
            $version = $pdo->query('SELECT VERSION()')->fetchColumn();
            echo "<p class='success'>✓ MySQL Version: $version</p>";
        } catch (Exception $e) {
            echo "<p class='error'>✗ MySQL query failed: " . $e->getMessage() . "</p>";
        }
        
    } else {
        echo "<p class='error'>✗ PDO connection NOT established</p>";
    }
    
} catch (Exception $e) {
    echo "<p class='error'>✗ Database connection failed</p>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}

// 4. Check database tables
if (isset($pdo)) {
    echo "<h2>Database Tables</h2>";
    $tables = ['users', 'categories', 'items', 'suppliers', 'stock_movements'];
    
    foreach ($tables as $table) {
        try {
            $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
            echo "<p class='success'>✓ Table '$table' exists ($count rows)</p>";
        } catch (Exception $e) {
            echo "<p class='error'>✗ Table '$table' missing or error</p>";
            echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
        }
    }
}

// 5. Check middleware
echo "<h2>Middleware Files</h2>";
$auth_file = __DIR__ . '/middleware/auth.php';
if (file_exists($auth_file)) {
    echo "<p class='success'>✓ middleware/auth.php exists</p>";
} else {
    echo "<p class='error'>✗ middleware/auth.php NOT FOUND</p>";
}

// 6. Check routes
echo "<h2>Route Files</h2>";
$routes = [
    '/public/dashboard.php',
    '/public/login.php',
    '/public/items/index.php',
    '/public/categories/index.php'
];

foreach ($routes as $route) {
    $file = __DIR__ . $route;
    if (file_exists($file)) {
        echo "<p class='success'>✓ $route exists</p>";
    } else {
        echo "<p class='error'>✗ $route NOT FOUND</p>";
    }
}

// 7. Check permissions
echo "<h2>File Permissions</h2>";
$dirs = ['config', 'public', 'middleware'];
foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (is_dir($path)) {
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "<p class='info'>Directory '$dir': $perms</p>";
    }
}

// 8. Environment Info
echo "<h2>Environment Variables</h2>";
echo "<p>Current Directory: <strong>" . getcwd() . "</strong></p>";
echo "<p>Script Filename: <strong>" . $_SERVER['SCRIPT_FILENAME'] . "</strong></p>";

// 9. Error Log
echo "<h2>PHP Error Settings</h2>";
echo "<p>Display Errors: <strong>" . ini_get('display_errors') . "</strong></p>";
echo "<p>Error Reporting: <strong>" . error_reporting() . "</strong></p>";
echo "<p>Log Errors: <strong>" . ini_get('log_errors') . "</strong></p>";

// 10. Test Dashboard Query
if (isset($pdo)) {
    echo "<h2>Test Dashboard Queries</h2>";
    
    try {
        $items = $pdo->query('SELECT COUNT(*) c FROM items')->fetch()['c'];
        echo "<p class='success'>✓ Items count query works: $items items</p>";
    } catch (Exception $e) {
        echo "<p class='error'>✗ Items count failed: " . $e->getMessage() . "</p>";
    }
    
    try {
        $suppliers = $pdo->query('SELECT COUNT(*) c FROM suppliers')->fetch()['c'];
        echo "<p class='success'>✓ Suppliers count query works: $suppliers suppliers</p>";
    } catch (Exception $e) {
        echo "<p class='error'>✗ Suppliers count failed: " . $e->getMessage() . "</p>";
    }
}

echo "<hr>";
echo "<p><strong>Note:</strong> DELETE THIS FILE (debug.php) after debugging!</p>";
echo "</body></html>";
?>
