# Employee CRUD System
PHP · MySQL Stored Procedures · Ajax jQuery · Bootstrap 5

## Project Structure

```
crud_app/
├── index.php                  ← Entry point — assembles all partials
├── api.php                    ← REST API — all CRUD via Stored Procedures
├── database.sql               ← Schema + stored procedures + sample data
│
├── includes/
│   ├── db.php                 ← MySQL connection config
│   ├── header.php             ← <head> meta, CSS links
│   ├── navbar.php             ← Top navigation bar
│   ├── stats.php              ← Dashboard stat cards
│   ├── table.php              ← Employee data table
│   ├── modals.php             ← Add/Edit & Delete modals + Toast container
│   └── footer.php             ← JS scripts, </body></html>
│
└── assets/
    ├── css/
    │   └── style.css          ← All custom styles
    └── js/
        └── app.js             ← Ajax / jQuery CRUD logic
```

## How index.php Works

index.php is the server entry point. It uses PHP `include` to stitch
together the page from separate partial files:

```php
include 'includes/header.php';   // <head> + open <body>
include 'includes/navbar.php';   // top bar
include 'includes/stats.php';    // stat cards
include 'includes/table.php';    // data table
include 'includes/modals.php';   // modals + toasts
include 'includes/footer.php';   // scripts + </body></html>
```

## Setup Instructions

### 1. Database
Run in phpMyAdmin or MySQL terminal:
```sql
SOURCE /path/to/crud_app/database.sql;
```
Creates `crud_db`, `employees` table, 5 stored procedures, and sample data.

### 2. Configure DB Connection
Edit `includes/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // your MySQL username
define('DB_PASS', '');         // your MySQL password
define('DB_NAME', 'crud_db');
```

### 3. Deploy
Copy `crud_app/` to your web server root:
- XAMPP → `C:/xampp/htdocs/crud_app/`
- WAMP  → `C:/wamp64/www/crud_app/`
- Linux → `/var/www/html/crud_app/`

### 4. Open in Browser
```
http://localhost/crud_app/
```

## Stored Procedures

| Procedure            | Operation |
|----------------------|-----------|
| sp_GetAllEmployees   | SELECT all |
| sp_GetEmployeeById   | SELECT by ID |
| sp_CreateEmployee    | INSERT |
| sp_UpdateEmployee    | UPDATE by ID |
| sp_DeleteEmployee    | DELETE by ID |

## Tech Stack
- Frontend: Bootstrap 5, Bootstrap Icons, jQuery 3.7
- Backend: PHP 8+ (MySQLi, prepared statements)
- Database: MySQL 8 with Stored Procedures
- Communication: Ajax JSON
>>>>>>> e9e6942 (Initial commit for Employee Manager project)
