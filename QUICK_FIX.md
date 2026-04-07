# QUICK FIX GUIDE - Login Not Working

## The Problem
You're getting "Invalid email or password" because the admin user wasn't inserted into the database.

## The Solution (2 minutes)

### Method 1: Run SQL in phpMyAdmin (EASIEST)

1. **Open phpMyAdmin**: http://localhost/phpmyadmin

2. **Select your database**: Click on `vishwa_kannada_naadi` in the left sidebar

3. **Click the "SQL" tab** at the top

4. **Copy and paste this SQL**:
```sql
DELETE FROM staff_users WHERE email = 'admin@vishwakkannada.com';

INSERT INTO staff_users (name, email, password, role, status) VALUES 
('System Admin', 'admin@vishwakkannada.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);
```

5. **Click "Go"** button at the bottom

6. **You should see**: "1 row inserted" message

7. **Now try logging in** at: http://localhost/vishwakannadanaadi/
   - Email: `admin@vishwakkannada.com`
   - Password: `admin123`

### Method 2: Import the FIX_ADMIN_USER.sql file

1. Open phpMyAdmin
2. Select `vishwa_kannada_naadi` database
3. Click "Import" tab
4. Choose file: `FIX_ADMIN_USER.sql`
5. Click "Go"

---

## Why This Happened

The `database.sql` file creates the tables but the INSERT statements at the end might not have run. This SQL manually adds the admin user.

## After Login Works

Once you can login:
1. Change the default password immediately
2. Create writer accounts via Staff Management
3. Start using your CMS!

---

**Need more help?** Run `debug_login.php` in your browser to see detailed diagnostics.
