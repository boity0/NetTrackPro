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
    <title>Lineup Builder - NetTrackPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h1>Lineup Builder</h1>
        
        <div class="lineup-section">
            <div class="match-selector">
                <label for="selectMatch">Select Match:</label>
                <select id="selectMatch">
                    <option value="">Choose a match...</option>
                </select>
            </div>
            
            <div class="lineup-builder">
                <div class="court-positions">
                    <h2>Court Positions</h2>
                    <div class="netball-court">
                        <div class="position-slot" data-position="GS">
                            <span class="position-label">GS</span>
                            <div class="player-slot" id="slot-GS">Drop player here</div>
                        </div>
                        <div class="position-slot" data-position="GA">
                            <span class="position-label">GA</span>
                            <div class="player-slot" id="slot-GA">Drop player here</div>
                        </div>
                        <div class="position-slot" data-position="WA">
                            <span class="position-label">WA</span>
                            <div class="player-slot" id="slot-WA">Drop player here</div>
                        </div>
                        <div class="position-slot" data-position="C">
                            <span class="position-label">C</span>
                            <div class="player-slot" id="slot-C">Drop player here</div>
                        </div>
                        <div class="position-slot" data-position="WD">
                            <span class="position-label">WD</span>
                            <div class="player-slot" id="slot-WD">Drop player here</div>
                        </div>
                        <div class="position-slot" data-position="GD">
                            <span class="position-label">GD</span>
                            <div class="player-slot" id="slot-GD">Drop player here</div>
                        </div>
                        <div class="position-slot" data-position="GK">
                            <span class="position-label">GK</span>
                            <div class="player-slot" id="slot-GK">Drop player here</div>
                        </div>
                    </div>
                </div>
                
                <div class="available-players">
                    <h2>Available Players</h2>
                    <div id="playersList"></div>
                </div>
            </div>
            
            <button class="btn btn-primary" onclick="saveLineup()">Save Lineup</button>
        </div>
    </div>
    
    <script src="../assets/js/lineup.js"></script>
</body>
</html>
