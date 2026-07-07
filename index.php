<?php
/**
 * Frontend Front Controller & Autoloader
 * Multi Courier Solutions PHP MVC
 */

date_default_timezone_set('Asia/Karachi');
session_start();

// Custom Namespace Autoloader
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    
    // Handle Config folder mapping
    if (strpos($class, 'Config/') === 0) {
        $file = __DIR__ . '/config/' . substr($class, 7) . '.php';
    } else {
        // App/Controllers/HomeController -> app/Controllers/HomeController.php
        $parts = explode('/', $class);
        $parts[0] = strtolower($parts[0]);
        $file = __DIR__ . '/' . implode('/', $parts) . '.php';
    }
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// Set global base URL helper dynamically based on location
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$baseDir = str_replace('\\', '/', dirname($scriptName));
if ($baseDir === '/') {
    $baseDir = '';
}
define('BASE_URL', $baseDir);

// Clean up incoming path from .htaccess URL rewriting parameter
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

// Routing Map Table
$routes = [
    '' => ['App\Controllers\HomeController', 'index'],
    'home' => ['App\Controllers\HomeController', 'index'],
    'about' => ['App\Controllers\HomeController', 'about'],
    'services' => ['App\Controllers\HomeController', 'services'],
    'partners' => ['App\Controllers\HomeController', 'partners'],
    'network' => ['App\Controllers\HomeController', 'network'],
    'corporate' => ['App\Controllers\HomeController', 'corporate'],
    'pricing' => ['App\Controllers\HomeController', 'pricing'],
    'mobile-app' => ['App\Controllers\HomeController', 'mobileApp'],
    
    // Interactive Tools pages
    'calculator' => ['App\Controllers\CalculatorController', 'index'],
    'track' => ['App\Controllers\TrackingController', 'index'],
    
    // Booking workflow pages
    'book' => ['App\Controllers\BookingController', 'index'],
    'book/submit' => ['App\Controllers\BookingController', 'submit'],
    'success' => ['App\Controllers\BookingController', 'success'],
    
    // Support resources pages
    'faq' => ['App\Controllers\ResourcesController', 'faq'],
    'careers' => ['App\Controllers\ResourcesController', 'careers'],
    'careers/apply' => ['App\Controllers\ResourcesController', 'apply'],
    'help' => ['App\Controllers\ResourcesController', 'help'],
    'contact' => ['App\Controllers\ContactController', 'index'],
    'contact/submit' => ['App\Controllers\ContactController', 'submit'],
    
    // Blog resources pages
    'blog' => ['App\Controllers\ResourcesController', 'blog'],
    'blog-detail' => ['App\Controllers\ResourcesController', 'blogDetail'],
    
    // Diagnostics fallback pages
    '404' => ['App\Controllers\HomeController', 'err404'],
    '500' => ['App\Controllers\HomeController', 'err500'],
    'offline' => ['App\Controllers\HomeController', 'offline'],
];

// Execute controller route
if (array_key_exists($url, $routes)) {
    $controllerName = $routes[$url][0];
    $methodName = $routes[$url][1];
    
    $controller = new $controllerName();
    $controller->$methodName();
} else {
    // Route not found -> 404
    $controller = new App\Controllers\HomeController();
    $controller->err404();
}
