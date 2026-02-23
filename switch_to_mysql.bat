@echo off
echo Switching to MySQL database...
copy /Y config\database_mysql.php config\database.php
echo.
echo ✓ Switched to MySQL!
echo.
echo Make sure to:
echo 1. Start XAMPP/WAMP
echo 2. Import database/schema.sql via phpMyAdmin
echo 3. Update credentials in config/database.php if needed
echo.
pause
