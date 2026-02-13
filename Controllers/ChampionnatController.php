<?php
namespace App\Controllers;

use App\Database\Database;

class ChampionnatController extends BaseController
{
    public function index(): void
    {
        $rows = Database::getInstance()->query('SELECT * FROM championnats ORDER BY nom')->fetchAll();
        $this->render('championnat.lame.php', ['championnats' => $rows]);
    }

    public function store(): void
    {
        $nom = ValidationController::clean($_POST['nom'] ?? '');
        $pays = ValidationController::clean($_POST['pays'] ?? '');
        $errors = [];
        if (!ValidationController::nom($nom)) $errors[] = 'Nom de championnat invalide';
        if (!ValidationController::pays($pays)) $errors[] = 'Pays invalide';
        $blason = $this->handleImageUpload('blason');
        if ($errors) {
            $this->render('championnat.lame.php', [
                'championnats' => Database::getInstance()->query('SELECT * FROM championnats')->fetchAll(),
                'errors' => $errors
            ]);
            return;
        }
        Database::getInstance()->prepare('INSERT INTO championnats(nom,pays,blason) VALUES (?,?,?)')
            ->execute([$nom, $pays, $blason]);
        header('Location: ?route=championnats');
    }

    public function update(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $nom = ValidationController::clean($_POST['nom'] ?? '');
        $pays = ValidationController::clean($_POST['pays'] ?? '');
        $blason = $this->handleImageUpload('blason') ?? ($_POST['blason_exist'] ?? null);
        Database::getInstance()->prepare('UPDATE championnats SET nom=?, pays=?, blason=? WHERE id=?')
            ->execute([$nom, $pays, $blason, $id]);
        header('Location: ?route=championnats');
    }

    public function delete(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        Database::getInstance()->prepare('DELETE FROM championnats WHERE id=?')->execute([$id]);
        header('Location: ?route=championnats');
    }
}

?>