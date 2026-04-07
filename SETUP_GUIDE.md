# Database Setup & Deployment Guide

## Step 1: Create Database via phpMyAdmin (Recommended)

Since you're moving to htdocs, use phpMyAdmin:

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL

2. **Open phpMyAdmin**
   - Go to: `http://localhost/phpmyadmin`
   - Click "New" in the left sidebar
   - Database name: `vishwa_kannada_naadi`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

3. **Import Database Schema**
   - Select the `vishwa_kannada_naadi` database
   - Click "Import" tab
   - Click "Choose File"
   - Select: `database.sql` from your project folder
   - Click "Go" at the bottom
   - Wait for success message

## Step 2: Move Project to htdocs

### Option A: Copy Entire Folder
```bash
# Copy the entire project folder to htdocs
xcopy "c:\Users\DELL\OneDrive\Desktop\vishwakannadanaadi" "C:\xampp\htdocs\vishwakannadanaadi\" /E /I
```

### Option B: Manual Copy
1. Open File Explorer
2. Navigate to: `c:\Users\DELL\OneDrive\Desktop\vishwakannadanaadi`
3. Copy the entire folder
4. Paste into: `C:\xampp\htdocs\`

## Step 3: Verify Database Connection

The `config/db.php` is already configured for XAMPP defaults:
- Host: localhost
- User: root
- Password: (empty)
- Database: vishwa_kannada_naadi

## Step 4: Access Your CMS

1. Open browser
2. Go to: `http://localhost/vishwakannadanaadi/`
3. Login with:
   - Email: `admin@vishwakkannada.com`
   - Password: `admin123`

## Step 5: Verify Everything Works

Test these features:
- ✅ Login successful
- ✅ Dashboard loads with widgets
- ✅ Create a test article
- ✅ Upload an image
- ✅ Create a category
- ✅ Create a writer account

## Troubleshooting

### If database connection fails:
1. Check MySQL is running in XAMPP
2. Verify database name is correct
3. Check `config/db.php` credentials

### If pages show errors:
1. Enable error display in PHP
2. Check file permissions
3. Verify all files copied correctly

### If uploads fail:
1. Check `assets/uploads/` folder exists
2. Verify folder has write permissions

## Quick Commands (if using command line)

```bash
# Create database
mysql -u root -e "CREATE DATABASE vishwa_kannada_naadi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import schema
mysql -u root vishwa_kannada_naadi < database.sql

# Verify database created
mysql -u root -e "SHOW DATABASES LIKE 'vishwa%';"

# Verify tables created
mysql -u root -e "USE vishwa_kannada_naadi; SHOW TABLES;"
```

## Default Credentials

**Admin Account:**
- Email: admin@vishwakkannada.com
- Password: admin123

**⚠️ IMPORTANT:** Change this password immediately after first login!

## File Permissions (if needed)

Make sure these folders are writable:
- `assets/uploads/images/`
- `assets/uploads/videos/`

## Next Steps After Setup

1. Login as admin
2. Change default password
3. Create writer accounts
4. Add/modify categories
5. Start creating articles!

---

**Your CMS will be accessible at:**
`http://localhost/vishwakannadanaadi/`
