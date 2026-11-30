@echo off
rem Zumbalu - stoppt nur die von start.bat gestarteten Prozesse.
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0scripts\dev-stop.ps1"
