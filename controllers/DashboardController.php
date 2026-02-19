<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$action = isset($_GET['action']) ? $_GET['action'] : '';

if($action == 'getStats') {
    // Get total players
    $query = "SELECT COUNT(*) as total FROM players";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $totalPlayers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get upcoming matches
    $query = "SELECT COUNT(*) as total FROM matches WHERE match_date >= CURDATE() AND status = 'scheduled'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $upcomingMatches = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get active players
    $query = "SELECT COUNT(*) as total FROM players WHERE injury_status = 'none'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $activePlayers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get injured players
    $query = "SELECT COUNT(*) as total FROM players WHERE injury_status != 'none'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $injuredPlayers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo json_encode(array(
        "success" => true,
        "stats" => array(
            "totalPlayers" => $totalPlayers,
            "upcomingMatches" => $upcomingMatches,
            "activePlayers" => $activePlayers,
            "injuredPlayers" => $injuredPlayers
        )
    ));
}
?>
