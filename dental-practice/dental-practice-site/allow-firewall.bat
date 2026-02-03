@echo off
echo Adding firewall rule for PHP server on port 8080...
netsh advfirewall firewall add rule name="PHP Dev Server 8080" dir=in action=allow protocol=TCP localport=8080
if %errorlevel% equ 0 (
    echo Firewall rule added successfully!
) else (
    echo Failed to add firewall rule. Please run this file as Administrator.
)
pause
