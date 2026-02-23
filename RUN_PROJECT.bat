@echo off
cls
echo ========================================
echo    NetTrackPro - Quick Start
echo ========================================
echo.
echo Setting up SQLite database (no phpMyAdmin needed)...
copy /Y config\database_sqlite.php config\database.php >nul 2>&1
echo ✓ Database configured
echo.
echo Starting server...
echo.
echo ========================================
echo   SERVER RUNNING!
echo ========================================
echo.
echo Open your browser and go to:
echo.
echo   http://localhost:8000/views/login.php
echo.
echo Login with:
echo   Email: admin@nettrackpro.com
echo   Password: admin123
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.
php -S localhost:8000
pause
