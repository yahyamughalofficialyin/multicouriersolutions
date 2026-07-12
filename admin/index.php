<?php
/**
 * Admin Front Controller & Autoloader
 * Multi Courier Solutions
 */

date_default_timezone_set('Asia/Karachi');
session_start();

// Custom Namespace Autoloader for Admin Panel
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    
    if (strpos($class, 'App/Models/') === 0) {
        // App/Models/Shipment -> ../app/Models/Shipment.php
        $file = dirname(__DIR__) . '/app/Models/' . substr($class, 11) . '.php';
    } elseif (strpos($class, 'Config/') === 0) {
        // Config/Database -> ../config/Database.php
        $file = dirname(__DIR__) . '/config/' . substr($class, 7) . '.php';
    } elseif (strpos($class, 'Admin/Controllers/') === 0) {
        // Admin/Controllers/AdminController -> ./Controllers/AdminController.php
        $file = __DIR__ . '/Controllers/' . substr($class, 18) . '.php';
    } else {
        return;
    }
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// Set global base URL helper dynamically based on location
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$adminDir = str_replace('\\', '/', dirname($scriptName));
$baseDir = str_replace('\\', '/', dirname($adminDir));
if ($baseDir === '/') {
    $baseDir = '';
}
define('BASE_URL', $baseDir);
define('ADMIN_URL', $adminDir);

// Clean up incoming path from .htaccess URL rewriting parameter
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

// Routing Map Table for Admin
$routes = [
    '' => ['Admin\Controllers\AdminController', 'dashboard'],
    'dashboard' => ['Admin\Controllers\AdminController', 'dashboard'],
    'login' => ['Admin\Controllers\AuthController', 'login'],
    'logout' => ['Admin\Controllers\AuthController', 'logout'],
    
    // Shipments Operations
    'shipments' => ['Admin\Controllers\AdminController', 'shipments'],
    'shipment/edit' => ['Admin\Controllers\AdminController', 'shipmentEdit'],
    
    // CMS Page Copy
    'content' => ['Admin\Controllers\AdminController', 'content'],
    'content/update' => ['Admin\Controllers\AdminController', 'contentUpdate'],
    
    // FAQ Management
    'faqs' => ['Admin\Controllers\AdminController', 'faqs'],
    'faq/create' => ['Admin\Controllers\AdminController', 'faqCreate'],
    'faq/delete' => ['Admin\Controllers\AdminController', 'faqDelete'],
    
    // Careers & CV Applications
    'careers' => ['Admin\Controllers\AdminController', 'careers'],
    'career/create' => ['Admin\Controllers\AdminController', 'careerCreate'],
    'career/delete' => ['Admin\Controllers\AdminController', 'careerDelete'],
    'applications' => ['Admin\Controllers\AdminController', 'applications'],
    
    // Employees Management
    'employees' => ['Admin\Controllers\AdminController', 'employees'],
    'employee/create' => ['Admin\Controllers\AdminController', 'employeeCreate'],
    'employee/edit' => ['Admin\Controllers\AdminController', 'employeeEdit'],
    'employee/update' => ['Admin\Controllers\AdminController', 'employeeUpdate'],
    'employee/delete' => ['Admin\Controllers\AdminController', 'employeeDelete'],
    
    // Settings
    'settings' => ['Admin\Controllers\AdminController', 'settings'],
];

// Execute controller route
if (array_key_exists($url, $routes)) {
    $controllerName = $routes[$url][0];
    $methodName = $routes[$url][1];
    
    // Auth Guard: redirect to login if session lacks admin id
    if ($url !== 'login' && !isset($_SESSION['admin_logged_in'])) {
        header('Location: ' . ADMIN_URL . '/login');
        exit();
    }
    
    $controller = new $controllerName();
    $controller->$methodName();
} else {
    // Admin route not found -> 404
    http_response_code(404);
    echo "<h1>404 Not Found</h1><p>Admin route not registered.</p>";
}
