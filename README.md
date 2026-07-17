# Vehicle Service Record System

A dynamic PHP + MySQL web application for a garage/service center to record,
track, and manage vehicle service history — built as a mini project
demonstrating full CRUD functionality, input validation, and error handling.

## Tech Stack
- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend:** PHP 8 (PDO)
- **Database:** MySQL

## Folder Structure
```
vehicle-service-record-system/
├── database/
│   └── schema.sql            # Creates DB, table, and sample data
├── config.php                 # PDO database connection + error handling
├── index.php                   # READ: list, search, filter records + stats
├── add_record.php              # CREATE: add a new service record
├── edit_record.php             # UPDATE: edit an existing record
├── delete_record.php           # DELETE: removes a record (POST only)
├── view_record.php             # READ: single-record detail view
├── includes/
│   ├── header.php              # Shared HTML header + navbar
│   ├── footer.php              # Shared HTML footer
│   └── functions.php           # Shared validation logic + helpers
└── assets/
    ├── css/style.css
    └── js/script.js
```

## Setup & Run
1. **Create the database:**
   ```bash
   mysql -u root -p < database/schema.sql
   ```
   This creates `vehicle_service_db` with a `service_records` table and 4 sample records.

2. **Configure the connection:** open `config.php` and set `$DB_USER` / `$DB_PASS` to match your MySQL setup.

3. **Run the app:**
   ```bash
   php -S localhost:8000
   ```
   Visit **http://localhost:8000**.

   (Or copy the whole folder into your XAMPP `htdocs` and visit `http://localhost/vehicle-service-record-system/`.)

## How This Maps to the Evaluation Criteria

**1. Database Design & PHP-MySQL Connectivity (5 marks)**
- `database/schema.sql` defines a single, well-structured `service_records` table with appropriate data types (`ENUM` for fixed-choice fields, `DECIMAL` for cost, `DATE` for dates, auto timestamps).
- `config.php` connects via **PDO** with `ERRMODE_EXCEPTION`, so any connection failure is caught and shown as a friendly message instead of a raw PHP error.

**2. Implementation of CRUD Operations (5 marks)**
- **Create:** `add_record.php` — form-based insert with a prepared statement.
- **Read:** `index.php` (list with search/filter/stats) and `view_record.php` (single-record detail).
- **Update:** `edit_record.php` — pre-filled form, updates by ID with a prepared statement.
- **Delete:** `delete_record.php` — POST-only deletion with a JS confirmation prompt.
- Every query uses **prepared statements with bound parameters** — no raw string concatenation into SQL anywhere in the app.

**3. User Input Validation & Error Handling (5 marks)**
- `includes/functions.php` → `validate_service_record()` centralizes all server-side validation (required fields, regex checks on vehicle number/owner name, valid dates, non-negative numeric cost, enum whitelist checks for service type/status) so it's applied identically on both Add and Edit.
- Server-side validation is the authority; HTML5 attributes (`required`, `min`, `maxlength`) are a UX nicety only, not a substitute.
- All database calls are wrapped in `try/catch` blocks; connection errors, query errors, and "record not found" cases all show a clear message instead of a stack trace or blank page.
- All output is escaped with `htmlspecialchars()` to prevent XSS.

**4. UI Design (HTML & CSS) & Overall Functionality (5 marks)**
- Clean, consistent Bootstrap 5 layout: navbar, stat cards, searchable/filterable table, and simple centered forms (`assets/css/style.css` adds a light custom theme on top).
- Status badges (Pending/In Progress/Completed) give an at-a-glance view of each record.
- Success/error banners confirm the result of every Create/Update/Delete action.
- Fully responsive (Bootstrap grid) — usable on both desktop and mobile.

## Testing Steps
1. Open the app — you should see 4 sample records and summary stat cards.
2. Click **+ Add Record**, submit the form with an empty required field — confirm you get a clear validation message and no data is lost from the form.
3. Fill it in correctly and submit — confirm it appears in the list with a success banner.
4. Search by vehicle number or owner name, and filter by status — confirm results narrow correctly.
5. Click **View** on a record to see its full details.
6. Click **Edit**, change the status to "Completed" and adjust the cost — confirm the change is reflected in the list and in the "Revenue (Completed)" stat.
7. Click **Delete** on a record, confirm the browser prompt, and confirm it's removed and a success banner appears.
8. (Optional) Temporarily set the wrong password in `config.php` to see the friendly "Database Connection Failed" message instead of a raw PHP error.

## Notes
- No login/authentication was added since the assignment brief doesn't ask for it — the app is a focused CRUD demonstration. Adding a login layer later would be a straightforward extension (happy to add it if you'd like).
