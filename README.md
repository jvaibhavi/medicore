# MediCore HMS — Hospital Management System
### Final Year Project | 100% PHP + MySQL

Pure PHP project. No Python, Java, Node, Composer packages or command-line tools are needed.
Everything (routing, auth, billing, PDF invoices, database backup, installer) is written in PHP.

---

## Tech Stack
| Technology | Role |
|------------|------|
| PHP 8      | Backend, routing, auth, DB queries, PDF invoices, DB backup, installer |
| MySQL / MariaDB | Database (8 tables) |
| HTML + CSS + JS | Pages, styling, modal UI (browser side) |

---

## Setup Instructions

### 1. Requirements
- PHP 8.0+ with the `mysqli` extension (enabled by default in XAMPP / WAMP / Laragon)
- MySQL 5.7+ / MariaDB

### 2. Put the project in your web root
- XAMPP: `C:/xampp/htdocs/medicore/`

### 3. Configure the DB connection
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');       // your MySQL password
define('DB_NAME', 'medicore_hms');
```

### 4. Create the database (pick one)
- **Installer (easiest):** start Apache + MySQL, open `http://localhost/medicore/install.php`, click *Install Database*, then **delete `install.php`**.
- **Manual:** import `sql/medicore.sql` in phpMyAdmin.

### 5. Open the app
`http://localhost/medicore/`

| Role    | Email                   | Password |
|---------|-------------------------|----------|
| Admin   | admin@medicore.com      | password |
| Patient | rohan@medicore.com      | password |
| Patient | sneha@medicore.com      | password |
| Patient | amit@medicore.com       | password |
| Patient | pooja@medicore.com      | password |

New patients can also register from the login page.

The database comes with sample data: 5 patients (one without a login, as if added by the admin), 9 appointments, prescriptions, lab reports and invoices. Dates are relative to today. To start clean, delete the "SAMPLE DATA" section at the end of `sql/medicore.sql` before importing.

---

## Modules
1. **Patient Registration & Records** — register, search, edit, view history
2. **Doctor & Staff Management** — add/edit doctors, toggle active status
3. **Appointment Scheduling** — book, confirm, complete, cancel
4. **Billing & Invoicing** — create invoices, mark paid, download PDF invoice
5. **Lab/Test Reports** — upload reports, mark ready, patient download
6. **Pharmacy Management** — medicine stock, low-stock alerts, restock
7. **Database Backup** — create / download / delete `.sql` backups from the admin panel

---

## Pure-PHP Features
- **PDF invoices:** `includes/pdf.php` is a small built-in PDF writer (no libraries). Billing → *PDF* button downloads `INVxxxx.pdf`.
- **Database backup:** `includes/backup.php` dumps every table with `mysqli` (no `mysqldump`). Backups are saved in `backups/` (blocked from web access by `.htaccess`); the latest 5 are kept automatically.
- **Installer:** `install.php` creates the database and imports `sql/medicore.sql` using PHP only.

---

## Project Structure
```
medicore/
├── index.php                  # Entry point / router
├── install.php                # One-time DB installer (delete after use)
├── config/db.php              # DB connection
├── includes/
│   ├── pdf.php                # Pure-PHP PDF invoice generator
│   └── backup.php             # Pure-PHP database backup
├── controllers/               # Business logic
│   ├── auth.php  dashboard.php  patients.php  doctors.php
│   ├── appointments.php  billing.php  lab.php  pharmacy.php
│   ├── backup.php  patient_portal.php
├── views/
│   ├── shared/                # header, footer, auth, 404
│   ├── admin/                 # all admin pages (incl. backup.php)
│   └── patient/               # patient portal
├── assets/css/style.css  assets/js/app.js
├── uploads/lab_reports/       # uploaded lab report files
├── backups/                   # generated SQL backups
└── sql/medicore.sql           # Full DB schema + seed data
```

---

## Notes for Viva
- **Single language backend:** all server logic is PHP; invoices and backups no longer call external programs (`shell_exec`, Python, Java are gone).
- **PDF generation:** `SimplePDF` writes the PDF file format directly (objects, xref table, Helvetica fonts) and streams it to the browser.
- **Backup:** `backup_create()` runs `SHOW CREATE TABLE` + `SELECT *` for each table and writes `DROP/CREATE/INSERT` statements to a `.sql` file.
- **Security:** passwords hashed with `password_hash()` (bcrypt); inputs escaped via `real_escape_string()`; role-based access enforced in `index.php`; upload and backup folders are protected with `.htaccess`.
- **Session Auth:** admin vs patient roles.

---
*MediCore HMS — Final Year Project*
