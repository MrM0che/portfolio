@echo off
chcp 65001 >nul
echo ============================================
echo   Installation de SAE-A.01 - MinMax
echo ============================================
echo.

python --version >nul 2>&1
if errorlevel 1 (
    echo [ERREUR] Python n'est pas installe sur ce PC.
    echo.
    echo Veuillez telecharger et installer Python 3.14 depuis :
    echo https://www.python.org/downloads/
    echo.
    echo IMPORTANT : Cochez bien "Add Python to PATH" lors de l'installation.
    pause
    exit /b 1
)

echo [OK] Python detecte :
python --version
echo.

python -c "import sys; exit(0 if sys.version_info >= (3,10) else 1)" >nul 2>&1
if errorlevel 1 (
    echo [ERREUR] Python 3.10 ou superieur est requis.
    echo Veuillez mettre a jour Python depuis https://www.python.org/downloads/
    pause
    exit /b 1
)

if not exist "venv\" (
    echo Creation de l'environnement virtuel...
    python -m venv venv
    if errorlevel 1 (
        echo [ERREUR] Impossible de creer l'environnement virtuel.
        pause
        exit /b 1
    )
    echo [OK] Environnement virtuel cree.
) else (
    echo [OK] Environnement virtuel existant detecte.
)
echo.

call venv\Scripts\activate.bat

echo Mise a jour de pip...
python -m pip install --upgrade pip --quiet
echo [OK] pip a jour.
echo.

echo Installation des dependances (PyQt6, etc.)...
pip install -r requirements.txt --quiet
if errorlevel 1 (
    echo [ERREUR] L'installation des dependances a echoue.
    echo Verifiez votre connexion internet et relancez ce script.
    pause
    exit /b 1
)
echo [OK] Dependances installees.
echo.

echo ============================================
echo   Installation terminee avec succes !
echo   Lancez run.bat pour demarrer le programme.
echo ============================================
echo.
pause
