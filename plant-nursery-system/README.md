# Plant Nursery Information System

## Files

- `config.php` — PDO connection, shared helper/layout functions, and embedded CSS styling
- `index.php` — plant records list and summary metrics
- `create.php` — add a plant record
- `view.php` — view one plant record
- `edit.php` — update a plant record
- `delete.php` — confirm and delete a plant record
- `database.sql` — database, table, and three starting records
- `README.md` — setup guide

## XAMPP setup

1. Copy the `plant-nursery-system` folder into `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin/`.
4. Choose **Import**, select this folder's `database.sql`, then click **Import** / **Go**.
5. Open `config.php`. The default local XAMPP settings are host `127.0.0.1`, database `plant_nursery_db`, username `root`, and an empty password. Change these only if your MySQL setup uses different credentials.
6. Visit `http://localhost/plant-nursery-system/index.php`.

## Included starting records

- Mango Seedling — Carabao — Greenhouse A — 85
- Calamansi — Native Seedless — Shade House B — 60
- Tomato — Cherry — Seedling Bed 1 — 3

## Features

- List, create, view, edit, and delete plant records
- Summary metrics for entries, total quantity, and active growing areas
- PHP validation for required fields, field lengths, and whole-number quantity (zero is allowed)
- PDO prepared statements for inserts, updates, lookups, and deletes
- Escaped output and POST-only deletion confirmation

## Suggested checks

1. Add a plant and confirm it appears in the list.
2. View the record details.
3. Edit the record and confirm its ID stays the same.
4. Try quantity `-1` and `1.5`; both should be rejected. Quantity `0` should be accepted.
5. Open Delete and choose Cancel; the record should remain.
6. Confirm Delete; only the selected record should be removed.
7. Refresh the page; the database records should remain saved.
