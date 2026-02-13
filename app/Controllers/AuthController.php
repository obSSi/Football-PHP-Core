<?php
namespace Controllers;
use Models\User;

class AuthController {
    public function login(){
        if(isset($_SESSION['user'])) header('Location: ?action=accueil');
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $userModel=new User();
            $user=$userModel->checkCredentials($_POST['username'],$_POST['password']);
            if($user){$_SESSION['user']=$user;header('Location: ?action=accueil');exit;}
            else $error='Identifiants invalides';
        }
        include __DIR__.'/../Views/login.php';
    }

    public function logout(){
        session_destroy();
        header('Location: ?action=login');
    }

    public function accueil(){
        include __DIR__.'/../Views/accueil.php';
    }
}
