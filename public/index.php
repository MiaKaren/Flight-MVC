<?php

session_start();

require_once __DIR__ . '/../app/securite/Auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/api/Reponse.php';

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

/*
|--------------------------------------------------------------------------
| ROUTES API
|--------------------------------------------------------------------------
*/

if (strpos($route, '/api/') === 0) {

    require_once __DIR__ . '/../routes/api.php';

    $method = $_SERVER['REQUEST_METHOD'];

    // Gestion des routes avec identifiant
    if (preg_match('#^/api/v1/commandes/([0-9]+)$#', $route, $matches)) {
        $_GET['id'] = $matches[1];
        $route = '/api/v1/commandes/{id}';
    }

    if (!isset($routesApi[$method][$route])) {
        Reponse::erreur(
            'Route API introuvable ou méthode non autorisée.',
            404
        );
    }

    try {
        require_once __DIR__ . '/../app/controllers/CommandeController.php';

        $controller = new CommandeController();
        $methodName = $routesApi[$method][$route]['method'];

        if (!method_exists($controller, $methodName)) {
            Reponse::erreur('Méthode API introuvable.', 500);
        }

        $controller->$methodName();

    } catch (Throwable $e) {
        error_log('[API] ' . $e->getMessage());

        Reponse::erreur(
            'Une erreur interne est survenue sur le serveur.',
            500
        );
    }

    exit;
}

/*
|--------------------------------------------------------------------------
| ROUTES WEB
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../routes/web.php';

$method = $_SERVER['REQUEST_METHOD'];

if (!isset($routes[$method][$route])) {
    http_response_code(404);
    exit('Page introuvable.');
}

$routeConfig = $routes[$method][$route];

$controllerName = $routeConfig['controller'];
$methodName = $routeConfig['method'];

require_once __DIR__ . '/../app/controllers/' . $controllerName . '.php';

$controller = new $controllerName();

if (!method_exists($controller, $methodName)) {
    http_response_code(500);
    exit('Méthode introuvable.');
}

$controller->$methodName();