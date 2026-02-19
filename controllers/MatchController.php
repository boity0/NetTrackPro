<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/database.php';
require_once '../models/Match.php';

$database = new Database();
$db = $database->getConnection();
$match = new Match($db);

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($method) {
    case 'GET':
        if($action == 'getUpcoming') {
            $stmt = $match->getUpcoming();
            $matches_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($matches_arr, $row);
            }
            
            echo json_encode(array("success" => true, "matches" => $matches_arr));
        }
        elseif($action == 'getHistory') {
            $stmt = $match->getHistory();
            $matches_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($matches_arr, $row);
            }
            
            echo json_encode(array("success" => true, "matches" => $matches_arr));
        }
        elseif($action == 'getRecent') {
            $limit = isset($_GET['limit']) ? $_GET['limit'] : 5;
            $stmt = $match->getRecent($limit);
            $matches_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($matches_arr, $row);
            }
            
            echo json_encode(array("success" => true, "matches" => $matches_arr));
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if($data->action == 'create') {
            $match->opponent = $data->opponent;
            $match->match_date = $data->date;
            $match->match_time = $data->time;
            $match->venue = $data->venue;
            $match->team_id = 1; // Default team
            
            if($match->create()) {
                echo json_encode(array("success" => true, "message" => "Match created successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to create match"));
            }
        }
        elseif($data->action == 'updateScore') {
            $match->id = $data->id;
            $match->team_score = $data->team_score;
            $match->opponent_score = $data->opponent_score;
            $match->result = $data->result;
            
            if($match->updateScore()) {
                echo json_encode(array("success" => true, "message" => "Score updated successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to update score"));
            }
        }
        break;
}
?>