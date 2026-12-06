<?php

session_start();

require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../routes/web.php';

// Récupération de l'URL demandée
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Suppression du chemin du projet
$basePath = '/mvc/Flight-MVC/public';

$route = substr($uri, strlen($basePath));

if ($route === '') {
    $route = '/';
}

// Vérification de la route
if (!isset($routes[$route])) {
    http_response_code(404);
    echo "Page introuvable.";
    exit;
}

// Récupération du contrôleur et de la méthode
$controllerName = $routes[$route]['controller'];
$methodName = $routes[$route]['method'];

// Chargement du contrôleur
$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die("Contrôleur introuvable : " . $controllerName);
}

require_once $controllerFile;

// Exécution
$controller = new $controllerName();

if (!method_exists($controller, $methodName)) {
    die("Méthode introuvable : " . $methodName);
}

$controller->$methodName();