<?php
namespace Models;
use PDO;
class Equipe {
    private $db;
    public function __construct(){ global $pdo; $this->db=$pdo; }
    public function all(){return $this->db->query('SELECT * FROM equipes')->fetchAll(PDO::FETCH_ASSOC);}
    public function create($nom,$champ){$stmt=$this->db->prepare('INSERT INTO equipes(nom,championnat_id) VALUES (?,?)');$stmt->execute([$nom,$champ]);}
}
