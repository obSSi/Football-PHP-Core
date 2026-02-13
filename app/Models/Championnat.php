<?php
namespace Models;
use PDO;
class Championnat {
    private $db;
    public function __construct(){ global $pdo; $this->db=$pdo; }
    public function all(){return $this->db->query('SELECT * FROM championnats')->fetchAll(PDO::FETCH_ASSOC);}
    public function create($nom){$stmt=$this->db->prepare('INSERT INTO championnats(nom) VALUES (?)');$stmt->execute([$nom]);}
}
