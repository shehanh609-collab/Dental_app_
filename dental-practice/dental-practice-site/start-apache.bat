@echo off
echo Starting Apache...
cd /d C:\xampp
apache_start.bat
if %errorlevel% equ 0 (
    echo Apache started successfully!
    echo You can now access phpMyAdmin at: http://localhost/phpmyadmin
) else (
    echo Failed to start Apache. Opening XAMPP Control Panel...
    start "" "C:\xampp\xampp-control.exe"
)
pause
