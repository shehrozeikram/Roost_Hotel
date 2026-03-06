# Roost Hotel

Hotel management app (PHP + MySQL): rooms, POS, inventory, events, reports, and more.

## Requirements

- **PHP** 7.4+
- **MySQL** (e.g. MAMP, XAMPP, or standalone)
- Web server (MAMP Apache, or PHP built-in server)

## After cloning – get it running

Do these steps once after each clone.

### 1. Create config from template

```bash
cp config/config.example.php config/config.php
```

Edit `config/config.php`: set your database **password**, and if needed change **host**, **port** (e.g. `8889` for MAMP, `3306` for default MySQL), and **url** to match your setup.

### 2. Create the database and restore the full dump

Use the included full schema + data dump so the app has all tables and works correctly.

**MAMP (MySQL on port 8889):**

```bash
# Create empty database first
mysql -u root -proot -P 8889 -h 127.0.0.1 -e "CREATE DATABASE IF NOT EXISTS hotel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Restore full schema and data (this is the latest DB)
mysql -u root -proot -P 8889 -h 127.0.0.1 hotel < db/full_schema_and_data.sql
```

**Default MySQL (port 3306):**

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS hotel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p hotel < db/full_schema_and_data.sql
```

Use the same user/password as in `config/config.php`.

### 3. Run the app

- **MAMP:** Point the document root to this folder (or to the `public` folder). Open the URL you set in `config.php` (e.g. `http://localhost:8888`).
- **PHP built-in server:**
  ```bash
  php -S localhost:8888 -t public
  ```
  Then open http://localhost:8888

---

**Summary:** After cloning, create `config/config.php` from the example, create the `hotel` database and restore `db/full_schema_and_data.sql`, then start your web server. The app will work.
