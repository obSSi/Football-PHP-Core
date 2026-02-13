<?php
session_start();
require_once __DIR__ . '/../Autoload.php';
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? 'accueil';
use Controllers\AuthController;
use Controllers\ChampionnatController;
use Controllers\EquipeController;
use Controllers\MatchController;

switch($action){
    case 'login': (new AuthController())->login(); break;
    case 'logout': (new AuthController())->logout(); break;
    case 'championnats': (new ChampionnatController())->index(); break;
    case 'ajouterChampionnat': (new ChampionnatController())->create(); break;
    case 'equipes': (new EquipeController())->index(); break;
    case 'ajouterEquipe': (new EquipeController())->create(); break;
    case 'genererMatchs': (new MatchController())->generer(); break;
    case 'simulerMatchs': (new MatchController())->simuler(); break;
    case 'classement': (new MatchController())->classement(); break;
    default: (new AuthController())->accueil(); break;
}
?>