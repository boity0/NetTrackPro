@echo off
echo Switching to SQLite database...
copy /Y config\database_sqlite.php config\database.php
echo.
echo ✓ Switched to SQLite!
echo.
echo The database will be created automatically at: database\nettrackpro.db
echo.
echo You can now run: php -S localhost:8000
echo.
pause
