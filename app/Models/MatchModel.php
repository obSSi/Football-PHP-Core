<?php
namespace Models;
use PDO;
class MatchModel {
    private $db;
    public function __construct(){ global $pdo; $this->db=$pdo; }

    public function genererMatchs(){
        $teams=$this->db->query('SELECT id FROM equipes')->fetchAll(PDO::FETCH_COLUMN);
        for($i=0;$i<count($teams);$i++){
            for($j=$i+1;$j<count($teams);$j++){
                $stmt=$this->db->prepare('INSERT INTO matchs(equipe1_id,equipe2_id,championnat_id) VALUES (?,?,1)');
                $stmt->execute([$teams[$i],$teams[$j]]);
            }
        }
    }

    public function simulerMatchs(){
        $matchs=$this->db->query('SELECT * FROM matchs')->fetchAll(PDO::FETCH_ASSOC);
        foreach($matchs as $m){
            $s1=rand(0,5); $s2=rand(0,5);
            $stmt=$this->db->prepare('UPDATE matchs SET score1=?,score2=? WHERE id=?');
            $stmt->execute([$s1,$s2,$m['id']]);
        }
    }

    public function classement(){
        $sql='SELECT e.nom,
        SUM(CASE WHEN m.score1>m.score2 AND e.id=m.equipe1_id THEN 3
                 WHEN m.score2>m.score1 AND e.id=m.equipe2_id THEN 3
                 WHEN m.score1=m.score2 THEN 1 ELSE 0 END) AS points
        FROM equipes e
        LEFT JOIN matchs m ON e.id IN (m.equipe1_id,m.equipe2_id)
        GROUP BY e.id ORDER BY points DESC';
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
