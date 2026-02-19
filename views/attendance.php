<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Attendance - NetTrackPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Training Attendance</h1>
            <button class="btn btn-primary" onclick="openAddSessionModal()">Add Training Session</button>
        </div>
        
        <div class="attendance-section">
            <div class="session-list">
                <h2>Training Sessions</h2>
                <div id="sessionsList"></div>
            </div>
            
            <div class="attendance-tracker">
                <h2>Mark Attendance</h2>
                <div id="attendanceForm"></div>
            </div>
        </div>
        
        <div class="attendance-stats">
            <h2>Attendance Statistics</h2>
            <div id="attendanceStats"></div>
        </div>
    </div>
    
    <!-- Add Session Modal -->
    <div id="sessionModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeSessionModal()">&times;</span>
            <h2>Add Training Session</h2>
            <form id="sessionForm">
                <div class="form-group">
                    <label for="sessionDate">Date</label>
                    <input type="date" id="sessionDate" required>
                </div>
                <div class="form-group">
                    <label for="sessionTime">Time</label>
                    <input type="time" id="sessionTime" required>
                </div>
                <div class="form-group">
                    <label for="sessionType">Type</label>
                    <select id="sessionType" required>
                        <option value="practice">Practice</option>
                        <option value="fitness">Fitness</option>
                        <option value="tactics">Tactics</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Create Session</button>
            </form>
        </div>
    </div>
    
    <script src="../assets/js/attendance.js"></script>
</body>
</html>
