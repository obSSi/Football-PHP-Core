<?php
namespace Controllers;
use Models\Championnat;

class ChampionnatController {
    public function index(){
        $championnat=new Championnat();
        $championnats=$championnat->all();
        include __DIR__.'/../Views/championnat.php';
    }

    public function create(){
        if($_SESSION['user']['role']!=='admin') die('⛔ Accès refusé');
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $c=new Championnat();
            $c->create($_POST['nom']);
            header('Location: ?action=championnats');
        }
    }
}
