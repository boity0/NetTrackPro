<?php
class Performance {
    private $conn;
    private $table_name = "performances";

    public $id;
    public $player_id;
    public $match_id;
    public $goals;
    public $assists;
    public $intercepts;
    public $fouls;
    public $minutes_played;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT p.*, pl.name as player_name, m.opponent as match_opponent 
                  FROM " . $this->table_name . " p
                  JOIN players pl ON p.player_id = pl.id
                  JOIN matches m ON p.match_id = m.id
                  ORDER BY m.match_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getByPlayer() {
        $query = "SELECT p.*, m.opponent, m.match_date 
                  FROM " . $this->table_name . " p
                  JOIN matches m ON p.match_id = m.id
                  WHERE p.player_id = :player_id
                  ORDER BY m.match_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':player_id', $this->player_id);
        $stmt->execute();
        return $stmt;
    }

    public function getByMatch() {
        $query = "SELECT p.*, pl.name as player_name 
                  FROM " . $this->table_name . " p
                  JOIN players pl ON p.player_id = pl.id
                  WHERE p.match_id = :match_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':match_id', $this->match_id);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (player_id, match_id, goals, assists, intercepts, fouls, minutes_played) 
                  VALUES (:player_id, :match_id, :goals, :assists, :intercepts, :fouls, :minutes_played)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':player_id', $this->player_id);
        $stmt->bindParam(':match_id', $this->match_id);
        $stmt->bindParam(':goals', $this->goals);
        $stmt->bindParam(':assists', $this->assists);
        $stmt->bindParam(':intercepts', $this->intercepts);
        $stmt->bindParam(':fouls', $this->fouls);
        $stmt->bindParam(':minutes_played', $this->minutes_played);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET goals = :goals, 
                      assists = :assists, 
                      intercepts = :intercepts, 
                      fouls = :fouls, 
                      minutes_played = :minutes_played 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':goals', $this->goals);
        $stmt->bindParam(':assists', $this->assists);
        $stmt->bindParam(':intercepts', $this->intercepts);
        $stmt->bindParam(':fouls', $this->fouls);
        $stmt->bindParam(':minutes_played', $this->minutes_played);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>