let players = [];

async function loadPlayers() {
    try {
        const response = await fetch('../controllers/PlayerController.php?action=getAll');
        const data = await response.json();
        
        if (data.success) {
            players = data.players;
            displayPlayers(players);
        }
    } catch (error) {
        console.error('Error loading players:', error);
    }
}

function displayPlayers(playerList) {
    const tableHtml = `
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Fitness</th>
                    <th>Injury Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                ${playerList.map(player => `
                    <tr>
                        <td>${player.name}</td>
                        <td>${player.position}</td>
                        <td>${player.fitness}/10</td>
                        <td>${player.injury_status}</td>
                        <td>
                            <button onclick="editPlayer(${player.id})">Edit</button>
                            <button onclick="deletePlayer(${player.id})">Delete</button>
                        </td>
                    </tr>
                `).join('')}
            </tbody>
        </table>
    `;
    
    document.getElementById('playersTable').innerHTML = tableHtml;
}

function openAddPlayerModal() {
    document.getElementById('modalTitle').textContent = 'Add Player';
    document.getElementById('playerForm').reset();
    document.getElementById('playerId').value = '';
    document.getElementById('playerModal').style.display = 'block';
}

function closePlayerModal() {
    document.getElementById('playerModal').style.display = 'none';
}

async function editPlayer(id) {
    const player = players.find(p => p.id === id);
    if (player) {
        document.getElementById('modalTitle').textContent = 'Edit Player';
        document.getElementById('playerId').value = player.id;
        document.getElementById('playerName').value = player.name;
        document.getElementById('playerPosition').value = player.position;
        document.getElementById('playerFitness').value = player.fitness;
        document.getElementById('playerInjury').value = player.injury_status;
        document.getElementById('playerModal').style.display = 'block';
    }
}

document.getElementById('playerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        action: document.getElementById('playerId').value ? 'update' : 'create',
        id: document.getElementById('playerId').value,
        name: document.getElementById('playerName').value,
        position: document.getElementById('playerPosition').value,
        fitness: document.getElementById('playerFitness').value,
        injury_status: document.getElementById('playerInjury').value
    };
    
    try {
        const response = await fetch('../controllers/PlayerController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            closePlayerModal();
            loadPlayers();
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error('Error:', error);
    }
});

document.getElementById('searchPlayer').addEventListener('input', (e) => {
    const search = e.target.value.toLowerCase();
    const filtered = players.filter(p => p.name.toLowerCase().includes(search));
    displayPlayers(filtered);
});

document.addEventListener('DOMContentLoaded', loadPlayers);
