<?php

session_start();

require_once __DIR__ . '/../app/securite/Auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../routes/web.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Chemin de base du projet
$basePath = '/mvc/Flight-MVC/public';

$route = substr($uri, strlen($basePath));

if ($route === '' || $route === '/index.php') {
    $route = '/';
}

// Routes accessibles aux visiteurs
$routesPubliques = [
    '/',
    '/login',
    '/register',
    '/forgot-password',
    '/reset-password',
    '/send-reset-link',
    '/products',
    '/products/show'
];

// Vérifier si la route nécessite une connexion
if (!in_array($route, $routesPubliques, true)) {
    Auth::requireLogin();
}

// Vérifier si la route nécessite une connexion
if (!in_array($route, $routesPubliques, true)) {
    Auth::requireLogin();
}

// Vérifier si la route existe
if (!isset($routes[$route])) {
    http_response_code(404);
    echo "Page introuvable.";
    exit;
}

$controllerName = $routes[$route]['controller'];
$methodName = $routes[$route]['method'];

$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die("Contrôleur introuvable : " . $controllerName);
}

require_once $controllerFile;

$controller = new $controllerName();

if (!method_exists($controller, $methodName)) {
    die("Méthode introuvable : " . $methodName);
}

$controller->$methodName();

?>