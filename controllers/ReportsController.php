<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$action = isset($_GET['action']) ? $_GET['action'] : '';

if($action == 'generate') {
    $type = $_GET['type'];
    $start = isset($_GET['start']) ? $_GET['start'] : null;
    $end = isset($_GET['end']) ? $_GET['end'] : null;
    
    $chartData = array();
    
    // Get match data
    $query = "SELECT m.opponent, COALESCE(SUM(p.goals), 0) as total_goals 
              FROM matches m 
              LEFT JOIN performances p ON m.id = p.match_id 
              WHERE m.status = 'completed'";
    
    if($start && $end) {
        $query .= " AND m.match_date BETWEEN :start AND :end";
    }
    
    $query .= " GROUP BY m.id ORDER BY m.match_date";
    
    $stmt = $db->prepare($query);
    if($start && $end) {
        $stmt->bindParam(':start', $start);
        $stmt->bindParam(':end', $end);
    }
    $stmt->execute();
    
    $matches = array();
    $goals = array();
    
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $matches[] = $row['opponent'];
        $goals[] = $row['total_goals'];
    }
    
    // Get player ratings
    $query = "SELECT p.name, 
              AVG((perf.goals * 2 + perf.assists * 1.5 + perf.intercepts * 1.5 - perf.fouls * 0.5)) as avg_rating
              FROM players p
              LEFT JOIN performances perf ON p.id = perf.player_id
              GROUP BY p.id
              ORDER BY avg_rating DESC
              LIMIT 10";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $players = array();
    $ratings = array();
    
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $players[] = $row['name'];
        $ratings[] = round($row['avg_rating'], 2);
    }
    
    // Get win/loss record
    $query = "SELECT 
              SUM(CASE WHEN result = 'win' THEN 1 ELSE 0 END) as wins,
              SUM(CASE WHEN result = 'loss' THEN 1 ELSE 0 END) as losses,
              SUM(CASE WHEN result = 'draw' THEN 1 ELSE 0 END) as draws
              FROM matches WHERE status = 'completed'";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $chartData = array(
        "matches" => $matches,
        "goals" => $goals,
        "players" => $players,
        "ratings" => $ratings,
        "wins" => $record['wins'],
        "losses" => $record['losses'],
        "draws" => $record['draws']
    );
    
    echo json_encode(array("success" => true, "chartData" => $chartData));
}
elseif($action == 'leaderboard') {
    $type = $_GET['type'];
    
    $leaderboard = array();
    
    if($type == 'scorer') {
        $query = "SELECT p.name, SUM(perf.goals) as score
                  FROM players p
                  JOIN performances perf ON p.id = perf.player_id
                  GROUP BY p.id
                  ORDER BY score DESC
                  LIMIT 10";
    }
    elseif($type == 'defender') {
        $query = "SELECT p.name, SUM(perf.intercepts) as score
                  FROM players p
                  JOIN performances perf ON p.id = perf.player_id
                  GROUP BY p.id
                  ORDER BY score DESC
                  LIMIT 10";
    }
    elseif($type == 'assists') {
        $query = "SELECT p.name, SUM(perf.assists) as score
                  FROM players p
                  JOIN performances perf ON p.id = perf.player_id
                  GROUP BY p.id
                  ORDER BY score DESC
                  LIMIT 10";
    }
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $leaderboard[] = $row;
    }
    
    echo json_encode(array("success" => true, "leaderboard" => $leaderboard));
}
?>
