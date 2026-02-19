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
    <title>Matches - NetTrackPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Matches</h1>
            <button class="btn btn-primary" onclick="openAddMatchModal()">Create Match</button>
        </div>
        
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('upcoming')">Upcoming</button>
            <button class="tab-btn" onclick="showTab('history')">History</button>
        </div>
        
        <div id="upcomingTab" class="tab-content active">
            <h2>Upcoming Matches</h2>
            <div id="upcomingMatchesList"></div>
        </div>
        
        <div id="historyTab" class="tab-content">
            <h2>Match History</h2>
            <div id="matchHistoryList"></div>
        </div>
    </div>
    
    <!-- Add Match Modal -->
    <div id="matchModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeMatchModal()">&times;</span>
            <h2>Create Match</h2>
            <form id="matchForm">
                <div class="form-group">
                    <label for="opponent">Opponent Team</label>
                    <input type="text" id="opponent" required>
                </div>
                <div class="form-group">
                    <label for="matchDate">Date</label>
                    <input type="date" id="matchDate" required>
                </div>
                <div class="form-group">
                    <label for="matchTime">Time</label>
                    <input type="time" id="matchTime" required>
                </div>
                <div class="form-group">
                    <label for="venue">Venue</label>
                    <input type="text" id="venue" required>
                </div>
                <button type="submit" class="btn btn-primary">Create Match</button>
            </form>
        </div>
    </div>
    
    <script src="../assets/js/matches.js"></script>
</body>
</html>
