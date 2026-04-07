@echo off
echo ========================================
echo Vishva Kannada Naadi CMS - Quick Setup
echo ========================================
echo.

echo Step 1: Checking XAMPP MySQL...
echo Please make sure XAMPP Control Panel shows MySQL as RUNNING
echo.
pause

echo.
echo Step 2: Opening phpMyAdmin...
start http://localhost/phpmyadmin
echo.
echo In phpMyAdmin:
echo 1. Click "New" in the left sidebar
echo 2. Database name: vishwa_kannada_naadi
echo 3. Collation: utf8mb4_unicode_ci
echo 4. Click "Create"
echo.
pause

echo.
echo Step 3: Import database.sql...
echo In phpMyAdmin:
echo 1. Click on "vishwa_kannada_naadi" database (left sidebar)
echo 2. Click "Import" tab at the top
echo 3. Click "Choose File" button
echo 4. Select "database.sql" from this folder
echo 5. Scroll down and click "Go"
echo 6. Wait for success message
echo.
pause

echo.
echo Step 4: Copy project to htdocs...
echo Opening both folders for you...
start "" "%CD%"
start "" "C:\xampp\htdocs"
echo.
echo Please copy the entire "vishwakannadanaadi" folder to C:\xampp\htdocs\
echo.
pause

echo.
echo Step 5: Opening your CMS...
start http://localhost/vishwakannadanaadi/
echo.
echo Login with:
echo Email: admin@vishwakkannada.com
echo Password: admin123
echo.
echo ========================================
echo Setup Complete! Enjoy your CMS!
echo ========================================
pause
