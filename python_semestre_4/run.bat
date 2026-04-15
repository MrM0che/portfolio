@echo off
chcp 65001 >nul

if not exist "venv\" (
    echo [ERREUR] L'environnement virtuel est introuvable.
    echo Veuillez d'abord executer installer.bat
    pause
    exit /b 1
)

call venv\Scripts\activate.bat

set PYTHONPATH=%~dp0

python src\main.py

if errorlevel 1 (
    echo.
    echo [ERREUR] Le programme s'est termine avec une erreur.
    pause
)