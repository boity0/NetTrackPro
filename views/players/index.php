<?php include '../includes/header.php'; ?>

<div class="players-page">
    <div class="page-header">
        <h1>Players</h1>
        <button class="btn btn-primary" onclick="openAddPlayerModal()">+ Add Player</button>
    </div>
    
    <div class="filters">
        <input type="text" id="searchPlayer" placeholder="Search players..." class="search-input">
        <select id="filterPosition" class="filter-select">
            <option value="">All Positions</option>
            <option value="GS">Goal Shooter (GS)</option>
            <option value="GA">Goal Attack (GA)</option>
            <option value="WA">Wing Attack (WA)</option>
            <option value="C">Center (C)</option>
            <option value="WD">Wing Defence (WD)</option>
            <option value="GD">Goal Defence (GD)</option>
            <option value="GK">Goal Keeper (GK)</option>
        </select>
        <select id="filterStatus" class="filter-select">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="injured">Injured</option>
        </select>
    </div>
    
    <div class="players-grid">
        <!-- Player cards will be dynamically loaded -->
        <div class="player-card">
            <div class="player-avatar">SJ</div>
            <div class="player-info">
                <h3>Sarah Johnson</h3>
                <p class="player-position">GS</p>
                <div class="player-stats">
                    <span class="stat">Fitness: 85%</span>
                    <span class="stat status-active">Active</span>
                </div>
            </div>
            <div class="player-actions">
                <button class="btn-icon" title="Edit">✏️</button>
                <button class="btn-icon" title="View">👁️</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Player Modal -->
<div id="addPlayerModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeAddPlayerModal()">&times;</span>
        <h2>Add New Player</h2>
        <form action="../../controllers/PlayerController.php?action=create" method="POST">
            <div class="form-group">
                <label for="player_name">Full Name</label>
                <input type="text" id="player_name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="position">Position</label>
                <select id="position" name="position" required>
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
                <label for="fitness_level">Fitness Level (%)</label>
                <input type="number" id="fitness_level" name="fitness_level" min="0" max="100" value="100">
            </div>
            
            <div class="form-group">
                <label for="injury_status">Injury Status</label>
                <select id="injury_status" name="injury_status">
                    <option value="none">None</option>
                    <option value="minor">Minor</option>
                    <option value="major">Major</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Add Player</button>
        </form>
    </div>
</div>

<script src="../../assets/js/players.js"></script>
<?php include '../includes/footer.php'; ?>
