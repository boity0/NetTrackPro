<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/database.php';
require_once '../models/Lineup.php';

$database = new Database();
$db = $database->getConnection();
$lineup = new Lineup($db);

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($method) {
    case 'GET':
        if($action == 'getByMatch' && isset($_GET['match_id'])) {
            $lineup->match_id = $_GET['match_id'];
            $stmt = $lineup->getByMatch();
            $lineup_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($lineup_arr, $row);
            }
            
            echo json_encode(array("success" => true, "lineup" => $lineup_arr));
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if($data->action == 'save') {
            $lineup->match_id = $data->match_id;
            $success = true;
            
            // Delete existing lineup for this match
            $lineup->deleteByMatch();
            
            // Insert new lineup
            foreach($data->lineup as $position => $player_id) {
                $lineup->player_id = $player_id;
                $lineup->position = $position;
                
                if(!$lineup->create()) {
                    $success = false;
                    break;
                }
            }
            
            if($success) {
                echo json_encode(array("success" => true, "message" => "Lineup saved successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to save lineup"));
            }
        }
        break;
}
?>