<?php
class Match {
    private $conn;
    private $table_name = "matches";

    public $id;
    public $opponent;
    public $match_date;
    public $match_time;
    public $venue;
    public $team_score;
    public $opponent_score;
    public $result;
    public $status;
    public $team_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getUpcoming() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE match_date >= CURDATE() AND status = 'scheduled'
                  ORDER BY match_date ASC, match_time ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getHistory() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE status = 'completed'
                  ORDER BY match_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getRecent($limit = 5) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  ORDER BY match_date DESC 
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (opponent, match_date, match_time, venue, status, team_id) 
                  VALUES (:opponent, :match_date, :match_time, :venue, 'scheduled', :team_id)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':opponent', $this->opponent);
        $stmt->bindParam(':match_date', $this->match_date);
        $stmt->bindParam(':match_time', $this->match_time);
        $stmt->bindParam(':venue', $this->venue);
        $stmt->bindParam(':team_id', $this->team_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function updateScore() {
        $query = "UPDATE " . $this->table_name . " 
                  SET team_score = :team_score, 
                      opponent_score = :opponent_score, 
                      result = :result,
                      status = 'completed'
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':team_score', $this->team_score);
        $stmt->bindParam(':opponent_score', $this->opponent_score);
        $stmt->bindParam(':result', $this->result);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>