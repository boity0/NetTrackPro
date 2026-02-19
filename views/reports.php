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
    <title>Reports - NetTrackPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h1>Reports & Analytics</h1>
        
        <div class="report-filters">
            <select id="reportType">
                <option value="team">Team Performance</option>
                <option value="player">Player Statistics</option>
                <option value="match">Match Analysis</option>
            </select>
            <input type="date" id="startDate">
            <input type="date" id="endDate">
            <button class="btn btn-primary" onclick="generateReport()">Generate Report</button>
        </div>
        
        <div class="charts-grid">
            <div class="chart-container">
                <h3>Goals Per Match</h3>
                <canvas id="goalsChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Player Performance Ratings</h3>
                <canvas id="ratingsChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Win/Loss Record</h3>
                <canvas id="winLossChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Position Performance</h3>
                <canvas id="positionChart"></canvas>
            </div>
        </div>
        
        <div class="leaderboard">
            <h2>Leaderboard</h2>
            <div class="leaderboard-tabs">
                <button class="tab-btn active" onclick="showLeaderboard('scorer')">Top Scorers</button>
                <button class="tab-btn" onclick="showLeaderboard('defender')">Best Defenders</button>
                <button class="tab-btn" onclick="showLeaderboard('assists')">Most Assists</button>
            </div>
            <div id="leaderboardContent"></div>
        </div>
    </div>
    
    <script src="../assets/js/reports.js"></script>
</body>
</html>
