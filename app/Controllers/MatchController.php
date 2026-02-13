<?php
namespace Controllers;
use Models\MatchModel;

class MatchController {
    public function generer(){
        if($_SESSION['user']['role']!=='admin') die('⛔ Accès refusé');
        (new MatchModel())->genererMatchs();
        header('Location: ?action=classement');
    }

    public function simuler(){
        if($_SESSION['user']['role']!=='admin') die('⛔ Accès refusé');
        (new MatchModel())->simulerMatchs();
        header('Location: ?action=classement');
    }

    public function classement(){
        $classement=(new MatchModel())->classement();
        include __DIR__.'/../Views/classement.php';
    }
}
