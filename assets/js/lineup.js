let selectedMatch = null;
let lineup = {};

async function loadMatches() {
    try {
        const response = await fetch('../controllers/MatchController.php?action=getUpcoming');
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('selectMatch');
            select.innerHTML = '<option value="">Choose a match...</option>' +
                data.matches.map(m => `<option value="${m.id}">${m.opponent} - ${m.date}</option>`).join('');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

async function loadPlayers() {
    try {
        const response = await fetch('../controllers/PlayerController.php?action=getAvailable');
        const data = await response.json();
        
        if (data.success) {
            const html = data.players.map(player => `
                <div class="player-card" draggable="true" data-player-id="${player.id}">
                    <p><strong>${player.name}</strong></p>
                    <p>${player.position}</p>
                    <p>Fitness: ${player.fitness}/10</p>
                </div>
            `).join('');
            
            document.getElementById('playersList').innerHTML = html;
            setupDragAndDrop();
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function setupDragAndDrop() {
    const playerCards = document.querySelectorAll('.player-card');
    const slots = document.querySelectorAll('.player-slot');
    
    playerCards.forEach(card => {
        card.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('playerId', card.dataset.playerId);
        });
    });
    
    slots.forEach(slot => {
        slot.addEventListener('dragover', (e) => {
            e.preventDefault();
        });
        
        slot.addEventListener('drop', (e) => {
            e.preventDefault();
            const playerId = e.dataTransfer.getData('playerId');
            const position = slot.id.replace('slot-', '');
            
            lineup[position] = playerId;
            slot.textContent = `Player ${playerId}`;
            slot.classList.add('filled');
        });
    });
}

async function saveLineup() {
    if (!selectedMatch) {
        alert('Please select a match first');
        return;
    }
    
    try {
        const response = await fetch('../controllers/LineupController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'save',
                match_id: selectedMatch,
                lineup: lineup
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Lineup saved successfully!');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

document.getElementById('selectMatch').addEventListener('change', (e) => {
    selectedMatch = e.target.value;
    if (selectedMatch) {
        loadPlayers();
    }
});

document.addEventListener('DOMContentLoaded', loadMatches);
