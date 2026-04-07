@echo off
echo ========================================
echo Database Connection Test
echo ========================================
echo.

echo This will verify your database setup.
echo.
echo Checking if database exists...
echo.

cd /d "C:\xampp\mysql\bin"
mysql -u root -e "SHOW DATABASES LIKE 'vishwa%%';" 2>nul

if %errorlevel% neq 0 (
    echo ERROR: Cannot connect to MySQL
    echo.
    echo Please check:
    echo 1. XAMPP MySQL is running
    echo 2. MySQL service is started in XAMPP Control Panel
    echo.
    pause
    exit /b
)

echo.
echo Checking tables in database...
mysql -u root -e "USE vishwa_kannada_naadi; SHOW TABLES;" 2>nul

if %errorlevel% neq 0 (
    echo.
    echo ERROR: Database 'vishwa_kannada_naadi' not found or empty
    echo.
    echo Please:
    echo 1. Go to http://localhost/phpmyadmin
    echo 2. Create database: vishwa_kannada_naadi
    echo 3. Import database.sql file
    echo.
    start http://localhost/phpmyadmin
    pause
    exit /b
)

echo.
echo Checking admin user...
mysql -u root -e "USE vishwa_kannada_naadi; SELECT email, role FROM staff_users WHERE role='admin';" 2>nul

echo.
echo ========================================
echo Database Status: OK
echo ========================================
echo.
echo If you see admin email above, database is set up correctly.
echo.
echo Login Credentials:
echo Email: admin@vishwakkannada.com
echo Password: admin123
echo.
echo If login still fails, check:
echo 1. You're accessing: http://localhost/vishwakannadanaadi/
echo 2. Copy-paste the email exactly (no extra spaces)
echo 3. Password is exactly: admin123
echo.
pause
