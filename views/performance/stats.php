<?php include '../includes/header.php'; ?>

<div class="performance-page">
    <div class="page-header">
        <h1>Performance Stats</h1>
        <select id="matchSelect" class="filter-select">
            <option value="">Select Match</option>
            <option value="1">Team A vs Team B - Feb 18, 2026</option>
            <option value="2">Team A vs Team C - Feb 11, 2026</option>
        </select>
    </div>
    
    <div class="performance-summary">
        <div class="summary-card">
            <h3>Match Result</h3>
            <p class="result-score">45 - 38</p>
            <p class="result-status won">Victory</p>
        </div>
        
        <div class="summary-card">
            <h3>Top Scorer</h3>
            <p class="player-name">Sarah Johnson</p>
            <p class="stat-value">18 goals</p>
        </div>
        
        <div class="summary-card">
            <h3>Best Defender</h3>
            <p class="player-name">Emma Davis</p>
            <p class="stat-value">12 intercepts</p>
        </div>
    </div>
    
    <div class="performance-table">
        <h2>Player Performance</h2>
        <table>
            <thead>
                <tr>
                    <th>Player</th>
                    <th>Position</th>
                    <th>Goals</th>
                    <th>Assists</th>
                    <th>Intercepts</th>
                    <th>Fouls</th>
                    <th>Minutes</th>
                    <th>Rating</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sarah Johnson</td>
                    <td>GS</td>
                    <td>18</td>
                    <td>5</td>
                    <td>2</td>
                    <td>1</td>
                    <td>60</td>
                    <td><span class="rating excellent">9.2</span></td>
                    <td>
                        <button class="btn-icon" onclick="editPerformance(1)">✏️</button>
                    </td>
                </tr>
                <!-- More rows will be loaded dynamically -->
            </tbody>
        </table>
    </div>
    
    <div class="add-performance">
        <button class="btn btn-primary" onclick="openAddPerformanceModal()">+ Add Performance Data</button>
    </div>
</div>

<!-- Add Performance Modal -->
<div id="addPerformanceModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeAddPerformanceModal()">&times;</span>
        <h2>Add Performance Data</h2>
        <form action="../../controllers/PerformanceController.php?action=create" method="POST">
            <div class="form-group">
                <label for="player_id">Player</label>
                <select id="player_id" name="player_id" required>
                    <option value="">Select Player</option>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="goals">Goals Scored</label>
                    <input type="number" id="goals" name="goals" min="0" value="0">
                </div>
                
                <div class="form-group">
                    <label for="assists">Assists</label>
                    <input type="number" id="assists" name="assists" min="0" value="0">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="intercepts">Intercepts</label>
                    <input type="number" id="intercepts" name="intercepts" min="0" value="0">
                </div>
                
                <div class="form-group">
                    <label for="fouls">Fouls</label>
                    <input type="number" id="fouls" name="fouls" min="0" value="0">
                </div>
            </div>
            
            <div class="form-group">
                <label for="minutes_played">Minutes Played</label>
                <input type="number" id="minutes_played" name="minutes_played" min="0" max="60" value="60">
            </div>
            
            <button type="submit" class="btn btn-primary">Save Performance</button>
        </form>
    </div>
</div>

<script src="../../assets/js/performance.js"></script>
<?php include '../includes/footer.php'; ?>
