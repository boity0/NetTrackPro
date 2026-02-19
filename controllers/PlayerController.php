<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/database.php';
require_once '../models/Player.php';

$database = new Database();
$db = $database->getConnection();
$player = new Player($db);

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($method) {
    case 'GET':
        if($action == 'getAll') {
            $stmt = $player->readAll();
            $players_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $player_item = array(
                    "id" => $id,
                    "name" => $name,
                    "position" => $position,
                    "fitness" => $fitness_level,
                    "injury_status" => $injury_status,
                    "team_id" => $team_id
                );
                array_push($players_arr, $player_item);
            }
            
            echo json_encode(array("success" => true, "players" => $players_arr));
        } 
        elseif($action == 'getAvailable') {
            $stmt = $player->getAvailable();
            $players_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($players_arr, $row);
            }
            
            echo json_encode(array("success" => true, "players" => $players_arr));
        }
        elseif($action == 'getById' && isset($_GET['id'])) {
            $player->id = $_GET['id'];
            $player->readOne();
            
            if($player->name != null) {
                $player_arr = array(
                    "id" => $player->id,
                    "name" => $player->name,
                    "position" => $player->position,
                    "fitness" => $player->fitness_level,
                    "injury_status" => $player->injury_status
                );
                echo json_encode(array("success" => true, "player" => $player_arr));
            } else {
                echo json_encode(array("success" => false, "message" => "Player not found"));
            }
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if($data->action == 'create') {
            $player->name = $data->name;
            $player->position = $data->position;
            $player->fitness_level = $data->fitness;
            $player->injury_status = $data->injury_status;
            $player->team_id = 1; // Default team
            
            if($player->create()) {
                echo json_encode(array("success" => true, "message" => "Player created successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to create player"));
            }
        }
        elseif($data->action == 'update') {
            $player->id = $data->id;
            $player->name = $data->name;
            $player->position = $data->position;
            $player->fitness_level = $data->fitness;
            $player->injury_status = $data->injury_status;
            
            if($player->update()) {
                echo json_encode(array("success" => true, "message" => "Player updated successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to update player"));
            }
        }
        break;
        
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        $player->id = $data->id;
        
        if($player->delete()) {
            echo json_encode(array("success" => true, "message" => "Player deleted successfully"));
        } else {
            echo json_encode(array("success" => false, "message" => "Unable to delete player"));
        }
        break;
}
?>