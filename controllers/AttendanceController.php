<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($method) {
    case 'GET':
        if($action == 'getSessions') {
            $query = "SELECT ts.*, 
                      COUNT(a.id) as attendance_count,
                      (SELECT COUNT(*) FROM players) as total_players
                      FROM training_sessions ts
                      LEFT JOIN attendance a ON ts.id = a.session_id AND a.attended = 1
                      GROUP BY ts.id
                      ORDER BY ts.session_date DESC, ts.session_time DESC";
            
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            $sessions = array();
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $sessions[] = $row;
            }
            
            echo json_encode(array("success" => true, "sessions" => $sessions));
        }
        elseif($action == 'getPlayers' && isset($_GET['session_id'])) {
            $session_id = $_GET['session_id'];
            
            $query = "SELECT p.id, p.name, 
                      COALESCE(a.attended, 0) as attended
                      FROM players p
                      LEFT JOIN attendance a ON p.id = a.player_id AND a.session_id = :session_id
                      ORDER BY p.name";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':session_id', $session_id);
            $stmt->execute();
            
            $players = array();
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $players[] = $row;
            }
            
            echo json_encode(array("success" => true, "players" => $players));
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if($data->action == 'createSession') {
            $query = "INSERT INTO training_sessions (session_date, session_time, session_type, team_id) 
                      VALUES (:date, :time, :type, 1)";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':date', $data->date);
            $stmt->bindParam(':time', $data->time);
            $stmt->bindParam(':type', $data->type);
            
            if($stmt->execute()) {
                echo json_encode(array("success" => true, "message" => "Session created successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to create session"));
            }
        }
        elseif($data->action == 'markAttendance') {
            $session_id = $data->session_id;
            
            // Delete existing attendance for this session
            $query = "DELETE FROM attendance WHERE session_id = :session_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':session_id', $session_id);
            $stmt->execute();
            
            // Insert new attendance records
            $query = "INSERT INTO attendance (session_id, player_id, attended) VALUES (:session_id, :player_id, 1)";
            $stmt = $db->prepare($query);
            
            $success = true;
            foreach($data->attendance as $player_id) {
                $stmt->bindParam(':session_id', $session_id);
                $stmt->bindParam(':player_id', $player_id);
                
                if(!$stmt->execute()) {
                    $success = false;
                    break;
                }
            }
            
            if($success) {
                echo json_encode(array("success" => true, "message" => "Attendance marked successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to mark attendance"));
            }
        }
        break;
}
?>
