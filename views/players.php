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
    <title>Players - NetTrackPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Players</h1>
            <button class="btn btn-primary" onclick="openAddPlayerModal()">Add Player</button>
        </div>
        
        <div class="filters">
            <input type="text" id="searchPlayer" placeholder="Search players...">
            <select id="filterPosition">
                <option value="">All Positions</option>
                <option value="GS">Goal Shooter (GS)</option>
                <option value="GA">Goal Attack (GA)</option>
                <option value="WA">Wing Attack (WA)</option>
                <option value="C">Center (C)</option>
                <option value="WD">Wing Defence (WD)</option>
                <option value="GD">Goal Defence (GD)</option>
                <option value="GK">Goal Keeper (GK)</option>
            </select>
            <select id="filterStatus">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="injured">Injured</option>
            </select>
        </div>
        
        <div id="playersTable"></div>
    </div>
    
    <!-- Add/Edit Player Modal -->
    <div id="playerModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closePlayerModal()">&times;</span>
            <h2 id="modalTitle">Add Player</h2>
            <form id="playerForm">
                <input type="hidden" id="playerId">
                <div class="form-group">
                    <label for="playerName">Full Name</label>
                    <input type="text" id="playerName" required>
                </div>
                <div class="form-group">
                    <label for="playerPosition">Position</label>
                    <select id="playerPosition" required>
                        <option value="GS">Goal Shooter (GS)</option>
                        <option value="GA">Goal Attack (GA)</option>
                        <option value="WA">Wing Attack (WA)</option>
                        <option value="C">Center (C)</option>
                        <option value="WD">Wing Defence (WD)</option>
                        <option value="GD">Goal Defence (GD)</option>
                        <option value="GK">Goal Keeper (GK)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="playerFitness">Fitness Level (1-10)</label>
                    <input type="number" id="playerFitness" min="1" max="10" required>
                </div>
                <div class="form-group">
                    <label for="playerInjury">Injury Status</label>
                    <select id="playerInjury" required>
                        <option value="none">None</option>
                        <option value="minor">Minor</option>
                        <option value="major">Major</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Save Player</button>
            </form>
        </div>
    </div>
    
    <script src="../assets/js/players.js"></script>
</body>
</html>
