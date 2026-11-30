@echo off
rem Zumbalu - startet Laravel-Server (Port 8222 oder naechster freier Port), Vite und Queue-Worker.
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0scripts\dev-start.ps1"
if errorlevel 1 pause
