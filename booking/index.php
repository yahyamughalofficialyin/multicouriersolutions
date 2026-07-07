<?php
/**
 * Booking Front Controller & Autoloader
 * Multi Courier Solutions
 */

date_default_timezone_set('Asia/Karachi');
session_start();

// Load Composer Autoloader
$composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}

// Custom Namespace Autoloader for Booking Panel
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    
    if (strpos($class, 'App/Models/') === 0) {
        // App/Models/Employee -> ../app/Models/Employee.php
        $file = dirname(__DIR__) . '/app/Models/' . substr($class, 11) . '.php';
    } elseif (strpos($class, 'Config/') === 0) {
        // Config/Database -> ../config/Database.php
        $file = dirname(__DIR__) . '/config/' . substr($class, 7) . '.php';
    } elseif (strpos($class, 'Booking/Controllers/') === 0) {
        // Booking/Controllers/BookingPanelController -> ./Controllers/BookingPanelController.php
        $file = __DIR__ . '/Controllers/' . substr($class, 20) . '.php';
    } else {
        return;
    }
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// Set global base URL helper dynamically based on location
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$bookingDir = str_replace('\\', '/', dirname($scriptName));
$baseDir = str_replace('\\', '/', dirname($bookingDir));
if ($baseDir === '/') {
    $baseDir = '';
}
define('BASE_URL', $baseDir);
define('BOOKING_URL', $bookingDir);

// Clean up incoming path from .htaccess URL rewriting parameter
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

// Routing Map Table for Booking
$routes = [
    '' => ['Booking\Controllers\BookingPanelController', 'dashboard'],
    'dashboard' => ['Booking\Controllers\BookingPanelController', 'dashboard'],
    'login' => ['Booking\Controllers\BookingAuthController', 'login'],
    'logout' => ['Booking\Controllers\BookingAuthController', 'logout'],
    
    'submit' => ['Booking\Controllers\BookingPanelController', 'submit'],
    'cancel' => ['Booking\Controllers\BookingPanelController', 'cancelShipment'],
    'pdf' => ['Booking\Controllers\BookingPanelController', 'pdf'],
    'label' => ['Booking\Controllers\BookingPanelController', 'labelPrint'],
    'shipper_info' => ['Booking\Controllers\BookingPanelController', 'shipperInfo'],
    'shipper_info_by_account' => ['Booking\Controllers\BookingPanelController', 'shipperInfoByAccount'],
    'receiver_info' => ['Booking\Controllers\BookingPanelController', 'receiverInfo'],
    
    // Bookings table and details
    'shipments' => ['Booking\Controllers\BookingPanelController', 'shipmentsList'],
    'shipment' => ['Booking\Controllers\BookingPanelController', 'shipmentDetail'],
    
    // Handover manifest list & create
    'manifests' => ['Booking\Controllers\BookingPanelController', 'manifests'],
    'manifest/create' => ['Booking\Controllers\BookingPanelController', 'manifestCreate'],
    
    // Cash sheets list & create
    'cash_sheets' => ['Booking\Controllers\BookingPanelController', 'cashSheets'],
    'cash_sheet/create' => ['Booking\Controllers\BookingPanelController', 'cashSheetCreate'],
];

// Execute controller route
if (array_key_exists($url, $routes)) {
    $controllerName = $routes[$url][0];
    $methodName = $routes[$url][1];
    
    // Auth Guard: redirect to login if session lacks booking login key
    if ($url !== 'login' && !isset($_SESSION['booking_logged_in'])) {
        header('Location: ' . BOOKING_URL . '/login');
        exit();
    }
    
    $controller = new $controllerName();
    $controller->$methodName();
} else {
    // Booking route not found -> 404
    http_response_code(404);
    echo "<h1>404 Not Found</h1><p>Booking route not registered.</p>";
}
