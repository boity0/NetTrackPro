<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/database.php';
require_once '../models/Performance.php';

$database = new Database();
$db = $database->getConnection();
$performance = new Performance($db);

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($method) {
    case 'GET':
        if($action == 'getAll') {
            $stmt = $performance->readAll();
            $performances_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($performances_arr, $row);
            }
            
            echo json_encode(array("success" => true, "performances" => $performances_arr));
        }
        elseif($action == 'getByPlayer' && isset($_GET['player_id'])) {
            $performance->player_id = $_GET['player_id'];
            $stmt = $performance->getByPlayer();
            $performances_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($performances_arr, $row);
            }
            
            echo json_encode(array("success" => true, "performances" => $performances_arr));
        }
        elseif($action == 'getByMatch' && isset($_GET['match_id'])) {
            $performance->match_id = $_GET['match_id'];
            $stmt = $performance->getByMatch();
            $performances_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($performances_arr, $row);
            }
            
            echo json_encode(array("success" => true, "performances" => $performances_arr));
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if($data->action == 'create') {
            $performance->player_id = $data->player_id;
            $performance->match_id = $data->match_id;
            $performance->goals = $data->goals;
            $performance->assists = $data->assists;
            $performance->intercepts = $data->intercepts;
            $performance->fouls = $data->fouls;
            $performance->minutes_played = $data->minutes_played;
            
            if($performance->create()) {
                echo json_encode(array("success" => true, "message" => "Performance recorded successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to record performance"));
            }
        }
        elseif($data->action == 'update') {
            $performance->id = $data->id;
            $performance->goals = $data->goals;
            $performance->assists = $data->assists;
            $performance->intercepts = $data->intercepts;
            $performance->fouls = $data->fouls;
            $performance->minutes_played = $data->minutes_played;
            
            if($performance->update()) {
                echo json_encode(array("success" => true, "message" => "Performance updated successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to update performance"));
            }
        }
        break;
}
?>
