@echo off
echo.
echo ========================================
echo    Aalia Radio - Site Web
echo ========================================
echo.
echo Demarrage du site web...
echo.

REM Vérifier si PHP est installé
php --version >nul 2>&1
if %errorlevel% == 0 (
    echo PHP detecte - Demarrage du serveur...
    echo.
    echo Le site sera accessible sur: http://localhost:8000
    echo Appuyez sur Ctrl+C pour arreter le serveur
    echo.
    php start.php
) else (
    echo PHP non detecte.
    echo.
    echo ========================================
    echo   UTILISATION SANS PHP
    echo ========================================
    echo.
    echo 1. Ouvrez le fichier 'index.html' dans votre navigateur
    echo 2. Ou double-cliquez sur 'index.html'
    echo 3. Le site fonctionnera directement !
    echo.
    echo Fichiers disponibles:
    echo - index.html (version complete)
    echo - demo.html (version de demonstration)
    echo.
    pause
)
