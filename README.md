PHP To-Do List
================

Simple To-Do List web app using PHP and MySQL.

Setup
------

1. Create the database and table:

```sql
-- run in MySQL or import via CLI
CREATE DATABASE php_todo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_todo;
CREATE TABLE todos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NULL,
  is_done TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

2. Update database credentials in `db.php` if needed.

3. Run built-in PHP server from the project folder:

```bash
php -S localhost:8000
```

Open http://localhost:8000 in your browser.

Files
-----
- index.php: main UI and list
- db.php: PDO connection
- add.php, edit.php, delete.php, toggle.php: CRUD endpoints
- init.sql: SQL schema
- style.css: basic styles
