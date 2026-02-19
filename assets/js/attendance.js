async function loadSessions() {
    try {
        const response = await fetch('../controllers/AttendanceController.php?action=getSessions');
        const data = await response.json();
        
        if (data.success) {
            const html = data.sessions.map(session => `
                <div class="session-card" onclick="selectSession(${session.id})">
                    <h3>${session.type}</h3>
                    <p>${session.date} ${session.time}</p>
                    <p>Attendance: ${session.attendance_count}/${session.total_players}</p>
                </div>
            `).join('');
            
            document.getElementById('sessionsList').innerHTML = html;
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

async function selectSession(sessionId) {
    try {
        const response = await fetch(`../controllers/AttendanceController.php?action=getPlayers&session_id=${sessionId}`);
        const data = await response.json();
        
        if (data.success) {
            const html = `
                <form id="attendanceMarkForm">
                    ${data.players.map(player => `
                        <div class="attendance-item">
                            <label>
                                <input type="checkbox" name="attendance[]" value="${player.id}" 
                                    ${player.attended ? 'checked' : ''}>
                                ${player.name}
                            </label>
                        </div>
                    `).join('')}
                    <button type="submit" class="btn btn-primary">Save Attendance</button>
                </form>
            `;
            
            document.getElementById('attendanceForm').innerHTML = html;
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function openAddSessionModal() {
    document.getElementById('sessionModal').style.display = 'block';
}

function closeSessionModal() {
    document.getElementById('sessionModal').style.display = 'none';
}

document.getElementById('sessionForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        action: 'createSession',
        date: document.getElementById('sessionDate').value,
        time: document.getElementById('sessionTime').value,
        type: document.getElementById('sessionType').value
    };
    
    try {
        const response = await fetch('../controllers/AttendanceController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            closeSessionModal();
            loadSessions();
        }
    } catch (error) {
        console.error('Error:', error);
    }
});

document.addEventListener('DOMContentLoaded', loadSessions);
