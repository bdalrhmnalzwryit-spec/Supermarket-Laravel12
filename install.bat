@echo off
setlocal
cd /d "%~dp0"
set "APP_DIR=Supermarket"
if not exist "supermarket-source\routes\web.php" (
  echo ERROR: supermarket-source files were not found. Extract the whole ZIP first.
  pause
  exit /b 1
)
if exist "%APP_DIR%\artisan" (
  echo A Laravel project already exists in %APP_DIR%.
  echo The installer will copy the supermarket files into it.
) else (
  echo Creating a fresh Laravel 12 project...
  composer create-project laravel/laravel "%APP_DIR%" "^12.0"
  if errorlevel 1 (
    echo Laravel installation failed. Check Composer and your internet connection.
    pause
    exit /b 1
  )
)
for %%D in (app database resources) do (
  if not exist "%APP_DIR%\%%D" mkdir "%APP_DIR%\%%D"
  xcopy "supermarket-source\%%D\*" "%APP_DIR%\%%D\" /E /I /Y >nul
)
copy /Y "supermarket-source\routes\web.php" "%APP_DIR%\routes\web.php" >nul
if errorlevel 1 (
  echo Could not copy routes. Please follow README_AR.md manually.
  pause
  exit /b 1
)
echo.
echo Files copied successfully.
echo Next: create the MySQL database named supermarket, edit .env, then run:
echo cd %APP_DIR%
echo php artisan key:generate
echo php artisan config:clear
echo php artisan migrate
echo php artisan db:seed --class=SupermarketSeeder
echo php artisan serve
pause
