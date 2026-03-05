@echo off
title Classroom Campus - Dev Server
echo ==========================================
echo   Classroom Campus Development Server
echo ==========================================
echo.
echo [Backend]  http://localhost:8000
echo [Frontend] http://localhost:5173
echo.
echo Tekan Ctrl+C untuk menghentikan semua server
echo ==========================================
echo.

start "Backend - Laravel" cmd /k "cd /d %~dp0backend && php artisan serve --port=8000"
timeout /t 2 /nobreak >nul
start "Frontend - Vite" cmd /k "cd /d %~dp0frontend && npm run dev"
