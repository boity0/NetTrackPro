<?php
class Player {
    private $conn;
    private $table_name = "players";

    public $id;
    public $name;
    public $position;
    public $fitness_level;
    public $injury_status;
    public $team_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getAvailable() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE injury_status = 'none' 
                  ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->name = $row['name'];
            $this->position = $row['position'];
            $this->fitness_level = $row['fitness_level'];
            $this->injury_status = $row['injury_status'];
            $this->team_id = $row['team_id'];
        }
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (name, position, fitness_level, injury_status, team_id) 
                  VALUES (:name, :position, :fitness_level, :injury_status, :team_id)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':position', $this->position);
        $stmt->bindParam(':fitness_level', $this->fitness_level);
        $stmt->bindParam(':injury_status', $this->injury_status);
        $stmt->bindParam(':team_id', $this->team_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name = :name, 
                      position = :position, 
                      fitness_level = :fitness_level, 
                      injury_status = :injury_status 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':position', $this->position);
        $stmt->bindParam(':fitness_level', $this->fitness_level);
        $stmt->bindParam(':injury_status', $this->injury_status);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>