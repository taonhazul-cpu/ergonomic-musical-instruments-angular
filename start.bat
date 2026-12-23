@echo off
title Khởi Động Dự Án Harmonia (MEAN Stack - Angular & MongoDB)
echo ==============================================================
echo    HARMONIA ERGONOMIC MUSICAL INSTRUMENTS (MEAN STACK)
echo    MongoDB + Express.js + Angular 22 + Node.js
echo ==============================================================
echo.
echo [1/2] Dang khoi dong Backend API (Port 5000)...
start "Harmonia Backend API" cmd /k "cd /d %~dp0backend && npm start"

echo [2/2] Dang khoi dong Angular Frontend (Port 4200)...
start "Harmonia Angular Frontend" cmd /k "cd /d %~dp0frontend && npm start"

echo.
echo ==============================================================
echo  - Backend API:       http://localhost:5000/api
echo  - Angular Frontend:  http://localhost:4200
echo  - Database:          MongoDB (ergonomic_instruments)
echo ==============================================================
echo.
pause
