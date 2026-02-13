<?php
namespace Models;
use PDO;

class User {
    private $db;
    public function __construct(){ global $pdo; $this->db=$pdo; }
    public function checkCredentials($u,$p){
        $stmt=$this->db->prepare('SELECT * FROM users WHERE username=? AND password=SHA2(?,256)');
        $stmt->execute([$u,$p]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
