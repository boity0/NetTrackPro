<?php
class Team {
    private $conn;
    private $table_name = "teams";

    public $id;
    public $name;
    public $coach_id;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT t.*, u.name as coach_name 
                  FROM " . $this->table_name . " t
                  LEFT JOIN users u ON t.coach_id = u.id
                  ORDER BY t.name ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT t.*, u.name as coach_name 
                  FROM " . $this->table_name . " t
                  LEFT JOIN users u ON t.coach_id = u.id
                  WHERE t.id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->name = $row['name'];
            $this->coach_id = $row['coach_id'];
            $this->created_at = $row['created_at'];
        }
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (name, coach_id) 
                  VALUES (:name, :coach_id)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':coach_id', $this->coach_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name = :name, 
                      coach_id = :coach_id 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':coach_id', $this->coach_id);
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
