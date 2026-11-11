@echo off
title Spart-Track Server (LAN Wi-Fi)
echo ==============================================
echo Menjalankan Server Spart-Track untuk Jaringan Wi-Fi
echo URL Akses: http://192.168.0.117:8000
echo ==============================================
cd /d C:\xampp\htdocs\Spart-Track
"C:\Users\ASUS\.config\herd\bin\php84\php.exe" artisan serve --host 192.168.0.117 --port 8000 --no-reload
pause
