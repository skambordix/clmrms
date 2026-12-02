# CLMRMS – ACLC College of Mandaue

Computer Laboratory Maintenance System  
**PHP + MySQL backend** (ready to connect)

## Quick setup

### 1. Requirements
- PHP 8.0+ with PDO MySQL extension
- MySQL 5.7+ / MariaDB 10.3+
- Apache, Nginx, or PHP built-in server

### 2. Create the database
```bash
mysql -u root -p < schema.sql
```
Or import `schema.sql` in phpMyAdmin.

This creates the `clmrms` database, all tables, seed rooms, default admin, and a demo student.

### 3. Configure connection
Edit **`config/database.php`**:

```php
return [
    'host'     => '127.0.0.1',
    'port'     => '3306',
    'dbname'   => 'clmrms',
    'username' => 'root',
    'password' => 'YOUR_MYSQL_PASSWORD',
    'charset'  => 'utf8mb4',
];
```

### 4. Run the app
From the project folder:

```bash
php -S localhost:8000
```

Open: http://localhost:8000

### 5. Test the connection
Open: http://localhost:8000/api/test_connection.php  
You should see the database name and list of tables. Delete this file after testing.

---

## Default accounts (after schema import)

| Portal   | Login page              | Username / School ID | Password    |
|----------|-------------------------|----------------------|-------------|
| Admin    | `/admin/login.php`      | `admin`              | `admin123`  |
| User     | `/user/login.php`       | `202412345`          | `student123`|
| Staff    | `/staff/login.php`      | (create in Admin → Personnel) | — |
| Director | `/director/login.php`   | (create in Admin → Personnel) | — |

---

## Project structure

```
config/
  database.php     ← edit MySQL credentials here
  config.php       ← app name, session settings
includes/
  db.php           ← PDO connection (db())
  auth.php         ← sessions, login/logout, roles
  bootstrap.php    ← include this on protected pages
api/
  test_connection.php
  user_login.php
  user_register.php
  admin_login.php  ← also used by staff & director
  logout.php
schema.sql         ← full database + seed data
user/  admin/  staff/  director/   ← portals
assets/            ← CSS & JS
```

---

## What works with the database now
- **User register** → saves to `users` table  
- **User login** → checks DB + starts PHP session  
- **Admin login** → checks `staff` table (role = admin)  
- **Staff / Director login** → same API, role-restricted  

## Still using browser storage (next step)
Dashboards (rooms, reports, comments, specs, notifications) still read/write `localStorage`.  
The tables for those features already exist in `schema.sql`. Next work is wiring the dashboard pages to PHP APIs that use these tables.

---

## PHP sessions
- Session name: `CLMRMSSESSID`
- Helpers: `current_user()`, `require_login()`, `require_role()`, `login_user()`, `logout_user()`
- Include on protected pages:

```php
<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role(['user']);   // or ['admin'], ['technician'], ['director']
?>
```

---

## Security notes
- Passwords are hashed with `password_hash()` (bcrypt).
- Never commit real passwords in `config/database.php`.
- Remove `api/test_connection.php` on a live server.
