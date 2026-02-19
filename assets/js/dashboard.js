async function loadDashboardData() {
    try {
        const response = await fetch('../controllers/DashboardController.php?action=getStats');
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('totalPlayers').textContent = data.stats.totalPlayers;
            document.getElementById('upcomingMatches').textContent = data.stats.upcomingMatches;
            document.getElementById('activePlayers').textContent = data.stats.activePlayers;
            document.getElementById('injuredPlayers').textContent = data.stats.injuredPlayers;
            
            loadRecentMatches();
        }
    } catch (error) {
        console.error('Error loading dashboard:', error);
    }
}

async function loadRecentMatches() {
    try {
        const response = await fetch('../controllers/MatchController.php?action=getRecent&limit=5');
        const data = await response.json();
        
        if (data.success) {
            const matchesHtml = data.matches.map(match => `
                <div class="match-item">
                    <p><strong>${match.opponent}</strong></p>
                    <p>${match.date} - ${match.venue}</p>
                    <p>Score: ${match.score || 'TBD'}</p>
                </div>
            `).join('');
            
            document.getElementById('recentMatches').innerHTML = matchesHtml;
        }
    } catch (error) {
        console.error('Error loading matches:', error);
    }
}

document.addEventListener('DOMContentLoaded', loadDashboardData);
