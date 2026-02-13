<?php
namespace App\Controllers;

use App\Database\Database;

class EquipeController extends BaseController
{
    public function index(): void
    {
        $pdo = Database::getInstance();
        $equipes = $pdo->query('SELECT e.*, c.nom AS championnat FROM equipes e JOIN championnats c ON c.id=e.id_championnat ORDER BY e.nom')->fetchAll();
        $championnats = $pdo->query('SELECT * FROM championnats ORDER BY nom')->fetchAll();
        $this->render('equipe.lame.php', compact('equipes','championnats'));
    }

    public function store(): void
    {
        $pdo = Database::getInstance();
        $nom = ValidationController::clean($_POST['nom'] ?? '');
        $ville = ValidationController::clean($_POST['ville'] ?? '');
        $idc = (int)($_POST['id_championnat'] ?? 0);
        $errors = [];
        if (!ValidationController::nom($nom)) $errors[] = 'Nom d\'équipe invalide';
        if (!ValidationController::ville($ville)) $errors[] = 'Ville invalide';
        if ($idc <= 0) $errors[] = 'Championnat requis';
        $blason = $this->handleImageUpload('blason');
        if ($errors) {
            $equipes = $pdo->query('SELECT e.*, c.nom AS championnat FROM equipes e JOIN championnats c ON c.id=e.id_championnat ORDER BY e.nom')->fetchAll();
            $championnats = $pdo->query('SELECT * FROM championnats ORDER BY nom')->fetchAll();
            $this->render('equipe.lame.php', compact('equipes','championnats','errors'));
            return;
        }
        $pdo->prepare('INSERT INTO equipes(nom,ville,id_championnat,blason) VALUES (?,?,?,?)')
            ->execute([$nom,$ville,$idc,$blason]);
        header('Location: ?route=equipes');
    }

    public function update(): void
    {
        $pdo = Database::getInstance();
        $id = (int)($_POST['id'] ?? 0);
        $nom = ValidationController::clean($_POST['nom'] ?? '');
        $ville = ValidationController::clean($_POST['ville'] ?? '');
        $idc = (int)($_POST['id_championnat'] ?? 0);
        $blason = $this->handleImageUpload('blason') ?? ($_POST['blason_exist'] ?? null);
        $pdo->prepare('UPDATE equipes SET nom=?, ville=?, id_championnat=?, blason=? WHERE id=?')
            ->execute([$nom,$ville,$idc,$blason,$id]);
        header('Location: ?route=equipes');
    }

    public function delete(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        Database::getInstance()->prepare('DELETE FROM equipes WHERE id=?')->execute([$id]);
        header('Location: ?route=equipes');
    }
}

?>