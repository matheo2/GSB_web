<?php
// Point d'entrée de l'application MVC

// Chargement de la configuration
require_once 'config/config.php';

// Récupération du contrôleur et de l'action depuis l'URL
// Par défaut, on envoie désormais vers la page de connexion
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'login';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Construction du nom du contrôleur
$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = 'controllers/' . $controllerName . '.php';

// Vérification de l'existence du contrôleur
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    // Instanciation du contrôleur
    $controllerInstance = new $controllerName();
    
    // Vérification de l'existence de la méthode
    if (method_exists($controllerInstance, $action)) {
        $controllerInstance->$action();
    } else {
        die("L'action '$action' n'existe pas dans le contrôleur '$controllerName'");
    }
} else {
    die("Le contrôleur '$controllerName' n'existe pas");
}

