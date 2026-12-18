
<?php

session_start();

require_once __DIR__ . '/../app/securite/Auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../routes/web.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = '/mvc/Flight-MVC/public';

if (strpos($uri, $basePath) !== 0) {
    http_response_code(404);
    exit('Page introuvable.');
}

$route = substr($uri, strlen($basePath));

if ($route === '' || $route === '/index.php') {
    $route = '/';
}

// Vérifier d'abord que la route existe
if (!isset($routes[$route])) {
    http_response_code(404);
    require __DIR__ . '/../app/views/errors/404.php';
    exit;
}

// Routes publiques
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

// Une seule vérification de connexion
if (!in_array($route, $routesPubliques, true)) {
    Auth::requireLogin();
}

$controllerName = $routes[$route]['controller'];
$methodName = $routes[$route]['method'];

$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(500);
    exit('Contrôleur introuvable.');
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    http_response_code(500);
    exit('Classe du contrôleur introuvable.');
}

$controller = new $controllerName();

if (!method_exists($controller, $methodName)) {
    http_response_code(500);
    exit('Méthode du contrôleur introuvable.');
}

$controller->$methodName();
