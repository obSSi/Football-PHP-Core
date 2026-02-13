<?php
// Point d'entrée unique
require __DIR__ . '/Autoload.php';

use App\Database\Database;
use App\Controllers\ChampionnatController;
use App\Controllers\EquipeController;
use App\Controllers\JoueurController;

// Debug (optionnel en dev)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Crée les tables si absentes
Database::migrate();

// Routage très simple
$route  = $_GET['route']  ?? 'accueil';
$action = $_GET['action'] ?? 'index';

switch ($route) {
    case 'championnats':
        $controller = new ChampionnatController();
        break;

    case 'equipes':
        $controller = new EquipeController();
        break;

    case 'joueurs':
        $controller = new JoueurController();
        break;

    case 'jointure': // joueurs + équipes
        $controller = new JoueurController();
        $action = 'withEquipes';
        break;

    default:
        // Vue d'accueil
        require __DIR__ . '/Views/layout/header.lame.php';
        require __DIR__ . '/Views/accueil.lame.php';
        require __DIR__ . '/Views/layout/footer.lame.php';
        exit;
}

// Sécurité: vérifie que l'action existe
if (!method_exists($controller, $action)) {
    http_response_code(404);
    echo "Action introuvable";
    exit;
}

// Exécute l'action
$controller->$action();