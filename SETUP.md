# NetTrackPro Setup Guide

## Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Web browser

## Installation Steps

### 1. Database Setup

1. Open phpMyAdmin or MySQL command line
2. Import the database schema:
   ```sql
   mysql -u root -p < database/schema.sql
   ```
   Or manually run the SQL file in phpMyAdmin

3. Update database credentials in `config/database.php`:
   ```php
   private $host = "localhost";
   private $db_name = "nettrackpro";
   private $username = "root";
   private $password = "your_password";
   ```

### 2. Web Server Configuration

#### For Apache (XAMPP/WAMP)
1. Copy the project folder to `htdocs` directory
2. Access the application at: `http://localhost/NetTrackPro/views/login.php`

#### For PHP Built-in Server
```bash
cd NetTrackPro
php -S localhost:8000
```
Access at: `http://localhost:8000/views/login.php`

### 3. Default Login Credentials

- **Email:** admin@nettrackpro.com
- **Password:** admin123

## Project Structure

```
NetTrackPro/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       ├── login.js
│       ├── register.js
│       ├── dashboard.js
│       ├── players.js
│       ├── matches.js
│       ├── lineup.js
│       ├── performance.js
│       ├── reports.js
│       └── attendance.js
├── config/
│   └── database.php
├── controllers/
│   ├── AuthController.php
│   ├── PlayerController.php
│   ├── MatchController.php
│   ├── LineupController.php
│   ├── PerformanceController.php
│   ├── DashboardController.php
│   ├── ReportsController.php
│   ├── AttendanceController.php
│   └── logout.php
├── models/
│   ├── Player.php
│   ├── Match.php
│   ├── Lineup.php
│   ├── Performance.php
│   └── Team.php
├── views/
│   ├── includes/
│   │   └── navbar.php
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── players.php
│   ├── matches.php
│   ├── lineup.php
│   ├── performance.php
│   ├── reports.php
│   └── attendance.php
└── database/
    └── schema.sql
```

## Features

### Phase 1 - Core Features
✅ Player Management (Add, Edit, Position, Fitness, Injury Status)
✅ Match Management (Create, Upcoming, History)
✅ Lineup Builder (Drag & Drop Position Assignment)
✅ Performance Tracking (Goals, Assists, Intercepts, Fouls, Minutes)

### Phase 2 - Advanced Features
✅ Player Performance Rating Score
✅ Attendance Tracking
✅ Reports with Graphs (Chart.js)
✅ Leaderboard (Top Scorer, Best Defender, Most Assists)

## API Endpoints

### Authentication
- POST `/controllers/AuthController.php` - Login/Register

### Players
- GET `/controllers/PlayerController.php?action=getAll` - Get all players
- GET `/controllers/PlayerController.php?action=getAvailable` - Get available players
- POST `/controllers/PlayerController.php` - Create/Update player

### Matches
- GET `/controllers/MatchController.php?action=getUpcoming` - Get upcoming matches
- GET `/controllers/MatchController.php?action=getHistory` - Get match history
- POST `/controllers/MatchController.php` - Create match

### Lineup
- GET `/controllers/LineupController.php?action=getByMatch&match_id=1` - Get lineup
- POST `/controllers/LineupController.php` - Save lineup

### Performance
- GET `/controllers/PerformanceController.php?action=getAll` - Get all performances
- POST `/controllers/PerformanceController.php` - Record performance

### Reports
- GET `/controllers/ReportsController.php?action=generate` - Generate reports
- GET `/controllers/ReportsController.php?action=leaderboard&type=scorer` - Get leaderboard

### Attendance
- GET `/controllers/AttendanceController.php?action=getSessions` - Get training sessions
- POST `/controllers/AttendanceController.php` - Create session/Mark attendance

## Troubleshooting

### Database Connection Error
- Check database credentials in `config/database.php`
- Ensure MySQL service is running
- Verify database exists

### 404 Errors
- Check file paths in JavaScript files
- Ensure web server is configured correctly
- Verify .htaccess if using Apache

### CORS Issues
- Headers are already set in controllers
- If issues persist, check web server configuration

## Support
For issues or questions, please contact the development team.
