<?php
class Lineup {
    private $conn;
    private $table_name = "lineups";

    public $id;
    public $match_id;
    public $player_id;
    public $position;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getByMatch() {
        $query = "SELECT l.*, p.name as player_name 
                  FROM " . $this->table_name . " l
                  JOIN players p ON l.player_id = p.id
                  WHERE l.match_id = :match_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':match_id', $this->match_id);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (match_id, player_id, position) 
                  VALUES (:match_id, :player_id, :position)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':match_id', $this->match_id);
        $stmt->bindParam(':player_id', $this->player_id);
        $stmt->bindParam(':position', $this->position);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function deleteByMatch() {
        $query = "DELETE FROM " . $this->table_name . " WHERE match_id = :match_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':match_id', $this->match_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>