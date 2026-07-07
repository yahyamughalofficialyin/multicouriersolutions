<?php
/**
 * Operation Panel Front Controller & Autoloader
 * Multi Courier Solutions
 */

date_default_timezone_set('Asia/Karachi');
session_start();

// Custom Namespace Autoloader for Operation Panel
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    
    if (strpos($class, 'App/Models/') === 0) {
        $file = dirname(__DIR__) . '/app/Models/' . substr($class, 11) . '.php';
    } elseif (strpos($class, 'Config/') === 0) {
        $file = dirname(__DIR__) . '/config/' . substr($class, 7) . '.php';
    } elseif (strpos($class, 'Operation/Controllers/') === 0) {
        $file = __DIR__ . '/Controllers/' . substr($class, 22) . '.php';
    } else {
        return;
    }
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// Set global base URL helper dynamically based on location
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$operationDir = str_replace('\\', '/', dirname($scriptName));
$baseDir = str_replace('\\', '/', dirname($operationDir));
if ($baseDir === '/') {
    $baseDir = '';
}
define('BASE_URL', $baseDir);
define('OPERATION_URL', $operationDir);

// Clean up incoming path from .htaccess URL rewriting parameter
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

// Routing Map Table for Operation
$routes = [
    '' => ['Operation\Controllers\OperationPanelController', 'pickupList'],
    'pickup' => ['Operation\Controllers\OperationPanelController', 'pickupList'],
    'pickup/create_manifest' => ['Operation\Controllers\OperationPanelController', 'pickupCreateManifest'],
    
    'deliver' => ['Operation\Controllers\OperationPanelController', 'deliverList'],
    'deliver/create_manifest' => ['Operation\Controllers\OperationPanelController', 'deliverCreateManifest'],
    
    'manifests' => ['Operation\Controllers\OperationPanelController', 'manifestsList'],
    'manifests/arrive' => ['Operation\Controllers\OperationPanelController', 'arriveManifest'],
    
    'arrived' => ['Operation\Controllers\OperationPanelController', 'arrivedList'],
    'arrived/remanifest' => ['Operation\Controllers\OperationPanelController', 'remanifestCreate'],
    
    'operation_manifests' => ['Operation\Controllers\OperationPanelController', 'operationManifestsList'],
    'operation_manifests/save_routes' => ['Operation\Controllers\OperationPanelController', 'saveRoutes'],
    'operation_manifests/reach' => ['Operation\Controllers\OperationPanelController', 'reachTransitRoute'],
    
    'login' => ['Operation\Controllers\OperationAuthController', 'login'],
    'logout' => ['Operation\Controllers\OperationAuthController', 'logout'],
];

// Execute controller route
if (array_key_exists($url, $routes)) {
    $controllerName = $routes[$url][0];
    $methodName = $routes[$url][1];
    
    // Auth Guard: redirect to login if session lacks operations login key
    if ($url !== 'login' && !isset($_SESSION['operation_logged_in'])) {
        header('Location: ' . OPERATION_URL . '/login');
        exit();
    }
    
    $controller = new $controllerName();
    $controller->$methodName();
} else {
    // Operation route not found -> 404
    http_response_code(404);
    echo "<h1>404 Not Found</h1><p>Operation route not registered.</p>";
}
