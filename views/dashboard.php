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
    <title>Dashboard - NetTrackPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h1>Dashboard</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Players</h3>
                <p class="stat-number" id="totalPlayers">0</p>
            </div>
            <div class="stat-card">
                <h3>Upcoming Matches</h3>
                <p class="stat-number" id="upcomingMatches">0</p>
            </div>
            <div class="stat-card">
                <h3>Active Players</h3>
                <p class="stat-number" id="activePlayers">0</p>
            </div>
            <div class="stat-card">
                <h3>Injured Players</h3>
                <p class="stat-number" id="injuredPlayers">0</p>
            </div>
        </div>

        <div class="dashboard-sections">
            <div class="section">
                <h2>Recent Matches</h2>
                <div id="recentMatches"></div>
            </div>
            
            <div class="section">
                <h2>Quick Actions</h2>
                <div class="quick-actions">
                    <a href="players.php" class="btn btn-primary">Manage Players</a>
                    <a href="matches.php" class="btn btn-primary">View Matches</a>
                    <a href="lineup.php" class="btn btn-primary">Build Lineup</a>
                    <a href="performance.php" class="btn btn-primary">Performance Stats</a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/dashboard.js"></script>
</body>
</html>
