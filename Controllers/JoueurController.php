<?php
namespace App\Controllers;

use App\Database\Database;

class JoueurController extends BaseController
{
    public function index(): void
    {
        $pdo = Database::getInstance();
        $joueurs = $pdo->query('SELECT j.*, e.nom AS equipe FROM joueurs j JOIN equipes e ON e.id=j.id_equipe ORDER BY j.nom')->fetchAll();
        $equipes = $pdo->query('SELECT id, nom FROM equipes ORDER BY nom')->fetchAll();
        $this->render('joueur.lame.php', compact('joueurs','equipes'));
    }

    public function store(): void
    {
        $pdo = Database::getInstance();
        $nom = ValidationController::clean($_POST['nom'] ?? '');
        $prenom = ValidationController::clean($_POST['prenom'] ?? '');
        $poste = ValidationController::clean($_POST['poste'] ?? '');
        $id_equipe = (int)($_POST['id_equipe'] ?? 0);
        $errors = [];
        if (!ValidationController::nom($nom)) $errors[] = 'Nom invalide';
        if (!ValidationController::nom($prenom)) $errors[] = 'Prénom invalide';
        if (!ValidationController::poste($poste)) $errors[] = 'Poste invalide';
        if ($id_equipe <= 0) $errors[] = 'Équipe requise';
        $photo = $this->handleImageUpload('photo');
        if ($errors) {
            $joueurs = $pdo->query('SELECT j.*, e.nom AS equipe FROM joueurs j JOIN equipes e ON e.id=j.id_equipe')->fetchAll();
            $equipes = $pdo->query('SELECT id, nom FROM equipes ORDER BY nom')->fetchAll();
            $this->render('joueur.lame.php', compact('joueurs','equipes','errors'));
            return;
        }
        $pdo->prepare('INSERT INTO joueurs(nom,prenom,poste,id_equipe,photo) VALUES (?,?,?,?,?)')
            ->execute([$nom,$prenom,$poste,$id_equipe,$photo]);
        header('Location: ?route=joueurs');
    }

    public function update(): void
    {
        $pdo = Database::getInstance();
        $id = (int)($_POST['id'] ?? 0);
        $nom = ValidationController::clean($_POST['nom'] ?? '');
        $prenom = ValidationController::clean($_POST['prenom'] ?? '');
        $poste = ValidationController::clean($_POST['poste'] ?? '');
        $id_equipe = (int)($_POST['id_equipe'] ?? 0);
        $photo = $this->handleImageUpload('photo') ?? ($_POST['photo_exist'] ?? null);
        $pdo->prepare('UPDATE joueurs SET nom=?, prenom=?, poste=?, id_equipe=?, photo=? WHERE id=?')
            ->execute([$nom,$prenom,$poste,$id_equipe,$photo,$id]);
        header('Location: ?route=joueurs');
    }

    public function delete(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        Database::getInstance()->prepare('DELETE FROM joueurs WHERE id=?')->execute([$id]);
        header('Location: ?route=joueurs');
    }

    /** Vue jointe Joueur + Equipe */
    public function withEquipes(): void
    {
        $pdo = Database::getInstance();
        $rows = $pdo->query('SELECT j.id, j.nom, j.prenom, j.poste, j.photo, e.nom AS equipe, e.blason
                              FROM joueurs j JOIN equipes e ON e.id=j.id_equipe
                              ORDER BY e.nom, j.nom')->fetchAll();
        $this->render('equipe_joueur.lame.php', ['rows' => $rows]);
    }
}

?>