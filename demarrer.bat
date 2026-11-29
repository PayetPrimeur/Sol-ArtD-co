@echo off
cd /d "%~dp0"
title Site Sol ^& ArtDeco (local)

where git >nul 2>nul
if not errorlevel 1 if exist ".git" (
  echo Mise a jour depuis GitHub...
  git pull --ff-only
  echo.
)

set "PHP="
for /d %%D in ("C:\wamp64\bin\php\php*" "C:\wamp\bin\php\php*") do if exist "%%D\php.exe" set "PHP=%%D\php.exe"

if not defined PHP (
  echo.
  echo PHP est introuvable. Verifiez que WAMP est installe dans C:\wamp64 ou C:\wamp.
  echo.
  pause
  exit /b 1
)

echo PHP utilise : %PHP%
"%PHP%" -v | findstr /b "PHP"
echo.

if not exist app\config.php (
  echo Premier lancement : creation de la configuration...
  "%PHP%" bin\init.php
  echo.
)

echo ============================================================
echo  Le site est disponible sur :  http://localhost:8002
echo  Copiez cette adresse dans votre navigateur.
echo.
echo  LAISSEZ CETTE FENETRE OUVERTE tant que vous testez.
echo  Pour arreter le site : fermez cette fenetre.
echo ============================================================
echo.

"%PHP%" -S localhost:8002 -t www dev-router.php
pause
