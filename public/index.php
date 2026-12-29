<?php
/**
 * نقطة الدخول الوحيدة للنظام (Front Controller).
 * كل الطلبات تمر من هنا: index.php?route=cars/index
 */
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', __DIR__);

session_start();

// تحميل الكلاسات تلقائياً من مجلدات app
spl_autoload_register(function (string $class) {
    foreach (['core', 'models', 'controllers', 'services'] as $dir) {
        $file = APP_PATH . "/$dir/$class.php";
        if (is_file($file)) { require $file; return; }
    }
});
require APP_PATH . '/core/helpers.php';

date_default_timezone_set(config('app')['timezone']);
if (config('app')['debug']) { ini_set('display_errors', '1'); error_reporting(E_ALL); }

$routes = require APP_PATH . '/routes.php';
$route  = $_GET['route'] ?? (isset($_SESSION['user']) ? 'dashboard/index' : 'auth/login');

if (!isset($routes[$route])) {
    http_response_code(404);
    exit('الصفحة غير موجودة');
}

[$controllerName, $method] = $routes[$route];

try {
    (new $controllerName())->$method();
} catch (PDOException $e) {
    http_response_code(500);
    if (config('app')['debug']) {
        echo '<pre dir="ltr">Database error: ' . e($e->getMessage()) . '</pre>';
        echo '<p>إذا لم تقومي بتثبيت قاعدة البيانات بعد افتحي <a href="install.php">install.php</a></p>';
    } else {
        echo 'حدث خطأ في قاعدة البيانات.';
    }
}
