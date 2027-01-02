
<?php

require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent browser caching of authenticated pages
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Get URL
if (isset($_GET['url'])) {
    $url = explode('/', rtrim($_GET['url'], '/'));
} else {
    $url = [];
}

// If accessing the main application page
if (empty($url[0])) {

    if (!isset($_SESSION['staff'])) {
        header("Location: " . BASE_URL . "authcontroller");
        exit;
    }

    require_once 'views/home.php';
    exit;
}

// Get controller and method
$controllerName = $url[0];

$method = isset($url[1]) ? $url[1] : "index";

$params = array_slice($url, 2);

// Protect all controllers except authentication
if (
    strtolower($controllerName) !== 'authcontroller' &&
    !isset($_SESSION['staff'])
) {
    header("Location: " . BASE_URL . "authcontroller");
    exit;
}

// Load controller
$controllerFile = "controllers/$controllerName.php";

if (file_exists($controllerFile)) {

    require_once $controllerFile;

    $controller = new $controllerName();

    if (method_exists($controller, $method)) {

        call_user_func_array(
            [$controller, $method],
            $params
        );

    } else {

        http_response_code(404);
        echo "Method not found!";

    }

} else {

    http_response_code(404);
    echo "Controller not found!";

}

?>
