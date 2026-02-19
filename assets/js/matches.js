function showTab(tab) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    
    if (tab === 'upcoming') {
        document.getElementById('upcomingTab').classList.add('active');
        loadUpcomingMatches();
    } else {
        document.getElementById('historyTab').classList.add('active');
        loadMatchHistory();
    }
    
    event.target.classList.add('active');
}

async function loadUpcomingMatches() {
    try {
        const response = await fetch('../controllers/MatchController.php?action=getUpcoming');
        const data = await response.json();
        
        if (data.success) {
            const html = data.matches.map(match => `
                <div class="match-card">
                    <h3>${match.opponent}</h3>
                    <p>Date: ${match.date} ${match.time}</p>
                    <p>Venue: ${match.venue}</p>
                    <button onclick="viewMatch(${match.id})">View Details</button>
                </div>
            `).join('');
            
            document.getElementById('upcomingMatchesList').innerHTML = html;
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

async function loadMatchHistory() {
    try {
        const response = await fetch('../controllers/MatchController.php?action=getHistory');
        const data = await response.json();
        
        if (data.success) {
            const html = data.matches.map(match => `
                <div class="match-card">
                    <h3>${match.opponent}</h3>
                    <p>Date: ${match.date}</p>
                    <p>Score: ${match.score}</p>
                    <p>Result: ${match.result}</p>
                </div>
            `).join('');
            
            document.getElementById('matchHistoryList').innerHTML = html;
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function openAddMatchModal() {
    document.getElementById('matchModal').style.display = 'block';
}

function closeMatchModal() {
    document.getElementById('matchModal').style.display = 'none';
}

document.getElementById('matchForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        action: 'create',
        opponent: document.getElementById('opponent').value,
        date: document.getElementById('matchDate').value,
        time: document.getElementById('matchTime').value,
        venue: document.getElementById('venue').value
    };
    
    try {
        const response = await fetch('../controllers/MatchController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            closeMatchModal();
            loadUpcomingMatches();
        }
    } catch (error) {
        console.error('Error:', error);
    }
});

document.addEventListener('DOMContentLoaded', loadUpcomingMatches);
