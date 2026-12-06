# Orbis Kitchen – Digital Restaurant Menu

A responsive digital restaurant menu with a private admin panel, built with **PHP, MySQL (PDO), HTML and CSS**.
The public page shows an international menu (Italian, American, Mexican, Asian, French and Albanian/Balkan dishes, plus desserts, soft drinks, juices, coffees and teas). Everything is read from the database, so any change made in the admin panel appears on the public menu immediately.

## Features

- **Public menu** (`index.php`): restaurant name, items grouped by category, name + short description + price in euros, sticky category navigation, fully responsive.
- **Admin panel** (`admin/`): login/logout with PHP sessions, full CRUD for menu items, add and rename categories, category dropdown on the item forms, confirmation before deleting, unauthorised visitors are redirected to the login page.
- **Security**: PDO prepared statements, `password_hash()` / `password_verify()`, `htmlspecialchars()` on all output, server-side validation (no empty names, no negative prices, price max 2 decimals), CSRF tokens on every form that changes data, POST-only create/update/delete, session ID regeneration on login, simple login lockout (5 failed tries → 1 minute pause).

## Project structure

```
index.php                 Public menu
config.php                Local settings (database login) – NOT uploaded to GitHub
config.example.php        Safe template to copy to config.php
database.sql              Creates menu_db, tables, demo data, demo admin
includes/                 Shared helpers (functions, admin layout, item form)
admin/login.php           Admin login
admin/dashboard.php       Items table + category management
admin/add.php             Add item
admin/edit.php            Edit item
admin/delete.php          Delete item (POST + CSRF only)
admin/logout.php          Logout (POST + CSRF)
assets/css/style.css      One stylesheet for the whole site
assets/js/admin.js        Delete confirmation dialog
.gitignore                Keeps config.php out of GitHub
```

## Run locally with Laragon

1. Copy the folder `digital-menu` into `C:\laragon\www\`.
2. Start **Laragon** → *Start All* (Apache + MySQL).
3. Open **phpMyAdmin** (Laragon → *Database* → or `http://localhost/phpmyadmin`, user `root`, empty password) → **Import** → choose `database.sql` → *Go*. This creates the database **`menu_db`** with all tables and demo data.
4. Open `http://localhost/digital-menu/` (or `http://digital-menu.test/` if Laragon auto-virtual-hosts are on).
5. Admin panel: `http://localhost/digital-menu/admin/login.php`

The included `config.php` already uses the Laragon defaults (`root`, no password, database `menu_db`). If your MySQL has a password, edit `config.php`.

### Demo admin login (testing only)

| Username | Password     |
|----------|--------------|
| `admin`  | `Admin@12345` |

This is a **demo account**. Change the password before putting the site online (see below).

## Change the admin password

1. Generate a new hash (Laragon terminal, or any PHP):
   ```
   php -r "echo password_hash('YourNewStrongPassword', PASSWORD_DEFAULT);"
   ```
2. In phpMyAdmin → `menu_db` → `admins` → edit the `admin` row and paste the result into `password_hash`
   (or run: `UPDATE admins SET password_hash = '<hash>' WHERE username = 'admin';`).

## Put it online (AwardSpace / InfinityFree)

1. Create a free hosting account and a **MySQL database** in the control panel. Write down the host, database name, user and password (free hosts add a prefix to names, e.g. `if0_12345678_menu_db`).
2. Open **phpMyAdmin** from the control panel, **select your database**, then import `database.sql`.
   Free hosts do not allow `CREATE DATABASE`, so before importing delete these two lines at the top of `database.sql`:
   `CREATE DATABASE IF NOT EXISTS menu_db ...;` and `USE menu_db;`
3. Upload all project files to your site's web folder (File Manager or FTP; `htdocs` on InfinityFree, your domain's folder on AwardSpace).
4. On the server, edit **`config.php`** with your hosting values:
   ```php
   define('DB_HOST', 'your-mysql-host');
   define('DB_NAME', 'your_database_name');
   define('DB_USER', 'your_database_user');
   define('DB_PASS', 'your_database_password');
   ```
5. Visit your subdomain, then `/admin/login.php`, log in and **change the demo password**.

## Publish on GitHub (public repository)

```bash
git init
git add .
git status          # make sure config.php is NOT listed
git commit -m "Digital restaurant menu"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPO.git
git push -u origin main
```

`.gitignore` already excludes `config.php`, so real credentials are never uploaded. Anyone who clones the repo copies `config.example.php` to `config.php` and enters their own details.

## Customise

- Restaurant name and tagline: `RESTAURANT_NAME` and `RESTAURANT_TAGLINE` in `config.php`.
- Colours and fonts: the variables at the top of `assets/css/style.css`.

## Troubleshooting

- **"Service unavailable" page** – the database connection failed. Check `config.php` (host, database name, user, password) and that MySQL is running. Set `APP_DEBUG` to `true` temporarily to see the reason, then set it back to `false`.
- **Login does nothing / "request blocked"** – cookies must be enabled; reload the login page and try again.
- **Re-importing `database.sql`** erases existing tables and data (it is meant for the first setup).
