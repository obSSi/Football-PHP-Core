<?php
namespace Controllers;
use Models\Equipe;

class EquipeController {
    public function index(){
        $equipe=new Equipe();
        $equipes=$equipe->all();
        include __DIR__.'/../Views/equipes.php';
    }

    public function create(){
        if($_SESSION['user']['role']!=='admin') die('⛔ Accès refusé');
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $e=new Equipe();
            $e->create($_POST['nom'],$_POST['championnat_id']);
            header('Location: ?action=equipes');
        }
    }
}
