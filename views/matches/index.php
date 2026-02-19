<?php include '../includes/header.php'; ?>

<div class="matches-page">
    <div class="page-header">
        <h1>Matches</h1>
        <button class="btn btn-primary" onclick="openAddMatchModal()">+ Create Match</button>
    </div>
    
    <div class="tabs">
        <button class="tab-btn active" onclick="showTab('upcoming')">Upcoming</button>
        <button class="tab-btn" onclick="showTab('history')">History</button>
    </div>
    
    <div id="upcoming" class="tab-content active">
        <div class="matches-list">
            <div class="match-card">
                <div class="match-header">
                    <span class="match-date">Feb 25, 2026 - 3:00 PM</span>
                    <span class="match-status upcoming">Upcoming</span>
                </div>
                <div class="match-body">
                    <div class="match-teams">
                        <h3>Team A vs Team B</h3>
                        <p class="match-venue">📍 Central Court</p>
                    </div>
                </div>
                <div class="match-actions">
                    <button class="btn btn-secondary">Build Lineup</button>
                    <button class="btn btn-outline">Edit</button>
                </div>
            </div>
        </div>
    </div>
    
    <div id="history" class="tab-content">
        <div class="matches-list">
            <div class="match-card">
                <div class="match-header">
                    <span class="match-date">Feb 18, 2026</span>
                    <span class="match-status won">Won</span>
                </div>
                <div class="match-body">
                    <div class="match-teams">
                        <h3>Team A vs Team C</h3>
                        <p class="match-score">45 - 38</p>
                        <p class="match-venue">📍 Sports Arena</p>
                    </div>
                </div>
                <div class="match-actions">
                    <button class="btn btn-secondary">View Stats</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Match Modal -->
<div id="addMatchModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeAddMatchModal()">&times;</span>
        <h2>Create New Match</h2>
        <form action="../../controllers/MatchController.php?action=create" method="POST">
            <div class="form-group">
                <label for="opponent">Opponent Team</label>
                <input type="text" id="opponent" name="opponent" required>
            </div>
            
            <div class="form-group">
                <label for="match_date">Match Date</label>
                <input type="datetime-local" id="match_date" name="match_date" required>
            </div>
            
            <div class="form-group">
                <label for="venue">Venue</label>
                <input type="text" id="venue" name="venue" required>
            </div>
            
            <div class="form-group">
                <label for="match_type">Match Type</label>
                <select id="match_type" name="match_type">
                    <option value="league">League</option>
                    <option value="friendly">Friendly</option>
                    <option value="tournament">Tournament</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Create Match</button>
        </form>
    </div>
</div>

<script src="../../assets/js/matches.js"></script>
<?php include '../includes/footer.php'; ?>
