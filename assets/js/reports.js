let charts = {};

async function generateReport() {
    const reportType = document.getElementById('reportType').value;
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    
    try {
        const response = await fetch(`../controllers/ReportsController.php?action=generate&type=${reportType}&start=${startDate}&end=${endDate}`);
        const data = await response.json();
        
        if (data.success) {
            createCharts(data.chartData);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function createCharts(data) {
    // Goals Chart
    if (charts.goals) charts.goals.destroy();
    charts.goals = new Chart(document.getElementById('goalsChart'), {
        type: 'line',
        data: {
            labels: data.matches,
            datasets: [{
                label: 'Goals Scored',
                data: data.goals,
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        }
    });
    
    // Ratings Chart
    if (charts.ratings) charts.ratings.destroy();
    charts.ratings = new Chart(document.getElementById('ratingsChart'), {
        type: 'bar',
        data: {
            labels: data.players,
            datasets: [{
                label: 'Average Rating',
                data: data.ratings,
                backgroundColor: 'rgba(54, 162, 235, 0.5)'
            }]
        }
    });
    
    // Win/Loss Chart
    if (charts.winLoss) charts.winLoss.destroy();
    charts.winLoss = new Chart(document.getElementById('winLossChart'), {
        type: 'pie',
        data: {
            labels: ['Wins', 'Losses', 'Draws'],
            datasets: [{
                data: [data.wins, data.losses, data.draws],
                backgroundColor: ['#4CAF50', '#F44336', '#FFC107']
            }]
        }
    });
}

async function showLeaderboard(type) {
    try {
        const response = await fetch(`../controllers/ReportsController.php?action=leaderboard&type=${type}`);
        const data = await response.json();
        
        if (data.success) {
            const html = `
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Player</th>
                            <th>Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${data.leaderboard.map((player, index) => `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${player.name}</td>
                                <td>${player.score}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
            
            document.getElementById('leaderboardContent').innerHTML = html;
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    showLeaderboard('scorer');
});
