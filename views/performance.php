<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance Stats - NetTrackPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h1>Performance Stats</h1>
        
        <div class="filters">
            <select id="filterMatch">
                <option value="">All Matches</option>
            </select>
            <select id="filterPlayer">
                <option value="">All Players</option>
            </select>
        </div>
        
        <div class="performance-grid">
            <div class="performance-card">
                <h3>Top Scorer</h3>
                <div id="topScorer"></div>
            </div>
            <div class="performance-card">
                <h3>Most Assists</h3>
                <div id="topAssists"></div>
            </div>
            <div class="performance-card">
                <h3>Most Intercepts</h3>
                <div id="topIntercepts"></div>
            </div>
        </div>
        
        <div class="performance-table">
            <h2>Detailed Performance</h2>
            <table id="performanceTable">
                <thead>
                    <tr>
                        <th>Player</th>
                        <th>Match</th>
                        <th>Goals</th>
                        <th>Assists</th>
                        <th>Intercepts</th>
                        <th>Fouls</th>
                        <th>Minutes</th>
                        <th>Rating</th>
                    </tr>
                </thead>
                <tbody id="performanceBody"></tbody>
            </table>
        </div>
    </div>
    
    <script src="../assets/js/performance.js"></script>
</body>
</html>
