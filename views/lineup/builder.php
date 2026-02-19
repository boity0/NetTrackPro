<?php include '../includes/header.php'; ?>

<div class="lineup-builder">
    <div class="page-header">
        <h1>Lineup Builder</h1>
        <div class="match-info">
            <span>Match: Team A vs Team B</span>
            <span>Date: Feb 25, 2026</span>
        </div>
    </div>
    
    <div class="builder-container">
        <div class="court-section">
            <h2>Netball Court</h2>
            <div class="netball-court">
                <div class="court-position" data-position="GS">
                    <span class="position-label">GS</span>
                    <div class="player-slot" id="slot-GS">
                        <span class="empty-text">Drop player here</span>
                    </div>
                </div>
                
                <div class="court-position" data-position="GA">
                    <span class="position-label">GA</span>
                    <div class="player-slot" id="slot-GA">
                        <span class="empty-text">Drop player here</span>
                    </div>
                </div>
                
                <div class="court-position" data-position="WA">
                    <span class="position-label">WA</span>
                    <div class="player-slot" id="slot-WA">
                        <span class="empty-text">Drop player here</span>
                    </div>
                </div>
                
                <div class="court-position" data-position="C">
                    <span class="position-label">C</span>
                    <div class="player-slot" id="slot-C">
                        <span class="empty-text">Drop player here</span>
                    </div>
                </div>
                
                <div class="court-position" data-position="WD">
                    <span class="position-label">WD</span>
                    <div class="player-slot" id="slot-WD">
                        <span class="empty-text">Drop player here</span>
                    </div>
                </div>
                
                <div class="court-position" data-position="GD">
                    <span class="position-label">GD</span>
                    <div class="player-slot" id="slot-GD">
                        <span class="empty-text">Drop player here</span>
                    </div>
                </div>
                
                <div class="court-position" data-position="GK">
                    <span class="position-label">GK</span>
                    <div class="player-slot" id="slot-GK">
                        <span class="empty-text">Drop player here</span>
                    </div>
                </div>
            </div>
            
            <div class="lineup-actions">
                <button class="btn btn-secondary" onclick="autoSuggestLineup()">🔥 Auto Suggest</button>
                <button class="btn btn-outline" onclick="clearLineup()">Clear All</button>
                <button class="btn btn-primary" onclick="saveLineup()">Save Lineup</button>
            </div>
        </div>
        
        <div class="players-section">
            <h2>Available Players</h2>
            <input type="text" placeholder="Search players..." class="search-input">
            
            <div class="available-players">
                <div class="draggable-player" draggable="true" data-player-id="1">
                    <div class="player-avatar">SJ</div>
                    <div class="player-details">
                        <strong>Sarah Johnson</strong>
                        <span>GS | Fitness: 85%</span>
                    </div>
                </div>
                <!-- More players will be loaded dynamically -->
            </div>
        </div>
    </div>
</div>

<script src="../../assets/js/lineup.js"></script>
<?php include '../includes/footer.php'; ?>
