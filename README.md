# Plant Nursery Information System

A simple PHP + MySQL CRUD system for a school plant nursery's seedling inventory.
Each row is one plant variety in one growing area; `quantity` is the number of seedlings.

## Setup

1. **Start Apache and MySQL** (e.g. XAMPP/WAMP/Laragon) and place this folder at
   `htdocs/plant-nursery-system/` (or your server's web root).
2. **Import the database:** open phpMyAdmin, go to *Import*, choose `database.sql`, and run it.
   Or from a terminal: `mysql -u root -p < database.sql`.
   This creates `plant_nursery_db`, the `plants` table, and three sample records.
3. **Set credentials:** open `config.php` and set `$username` and `$password`
   to the local MySQL credentials supplied by your instructor.
   (`$dbName` is already `plant_nursery_db`.)
4. **Open the system:** http://localhost/plant-nursery-system/index.php

## Files

| File | Purpose |
|------|---------|
| config.php | PDO connection and shared helpers (escaping, ID check, validation) |
| index.php | List all plants with View / Edit / Delete links |
| create.php | Add a plant |
| view.php | Show one plant's full details |
| edit.php | Update a plant (hidden ID; same validation as create) |
| delete.php | Confirm, then delete (POST only) |
| database.sql | Schema and sample data |

## Rules

- All fields are required.
- Quantity must be a whole number >= 0 (zero is valid). Values like `-1` or `1.5` are rejected.
- All changes use POST and prepared statements; saved values are HTML-escaped on display.
