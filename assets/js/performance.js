async function loadPerformanceData() {
    try {
        const response = await fetch('../controllers/PerformanceController.php?action=getAll');
        const data = await response.json();
        
        if (data.success) {
            displayPerformanceTable(data.performances);
            displayTopPerformers(data.performances);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function displayPerformanceTable(performances) {
    const html = performances.map(perf => `
        <tr>
            <td>${perf.player_name}</td>
            <td>${perf.match_opponent}</td>
            <td>${perf.goals}</td>
            <td>${perf.assists}</td>
            <td>${perf.intercepts}</td>
            <td>${perf.fouls}</td>
            <td>${perf.minutes_played}</td>
            <td>${calculateRating(perf)}</td>
        </tr>
    `).join('');
    
    document.getElementById('performanceBody').innerHTML = html;
}

function displayTopPerformers(performances) {
    const topScorer = performances.reduce((max, p) => p.goals > max.goals ? p : max, performances[0]);
    const topAssists = performances.reduce((max, p) => p.assists > max.assists ? p : max, performances[0]);
    const topIntercepts = performances.reduce((max, p) => p.intercepts > max.intercepts ? p : max, performances[0]);
    
    document.getElementById('topScorer').innerHTML = `
        <p><strong>${topScorer.player_name}</strong></p>
        <p>${topScorer.goals} goals</p>
    `;
    
    document.getElementById('topAssists').innerHTML = `
        <p><strong>${topAssists.player_name}</strong></p>
        <p>${topAssists.assists} assists</p>
    `;
    
    document.getElementById('topIntercepts').innerHTML = `
        <p><strong>${topIntercepts.player_name}</strong></p>
        <p>${topIntercepts.intercepts} intercepts</p>
    `;
}

function calculateRating(performance) {
    const rating = (performance.goals * 2 + performance.assists * 1.5 + 
                   performance.intercepts * 1.5 - performance.fouls * 0.5);
    return Math.max(0, Math.min(10, rating)).toFixed(1);
}

document.addEventListener('DOMContentLoaded', loadPerformanceData);
