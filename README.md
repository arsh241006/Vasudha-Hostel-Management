# Vasudha Girls Hostel Management System

A PHP + MySQL web application for managing hostel operations at Vasudha Girls Hostel, with separate portals for **students** and the **warden**.

## Features

### Student Portal
- Login with Roll Number + password
- View room allocation details
- View mess bill history (amount, month, payment status)
- View fines (violation, amount, status)
- Submit complaints

### Warden Portal
- Login with email + password
- Dashboard with quick stats (total rooms, occupied rooms, total students, pending complaints)
- Manage students (add/edit student records)
- Manage rooms (add rooms, set type/capacity)
- Allocate / deallocate rooms to students
- View and resolve student complaints
- Manage fines
- View room occupancy status
- Generate reports (rooms + student overview)

## Tech Stack

- **Backend:** PHP (PDO for MySQL access)
- **Database:** MySQL
- **Frontend:** Bootstrap 5.3.2 (via CDN) + custom CSS (`assets/style.css`)
- **Session handling:** PHP native sessions

## Project Structure

```
vasudha_hostel_final/
├── index.php               # Landing page (choose Student/Warden login)
├── student_login.php       # Student login
├── warden_login.php        # Warden login
├── logout.php              # Logs out current session
├── config.php              # Database connection (PDO)
├── vasudha_db.sql          # Main schema + seed data (tables + a few sample rows)
├── data.sql                # Bulk seed data (50 extra student records)
├── seed_extra.sql          # Additional seed data (students, rooms, allocations)
├── assets/
│   ├── style.css
│   └── logo.svg
├── student/
│   ├── dashboard.php
│   ├── fines.php
│   ├── mess_bill.php
│   └── submit_complaint.php
├── warden/
│   ├── dashboard.php
│   ├── allocate_room.php
│   ├── deallocate.php
│   ├── manage_rooms.php
│   ├── manage_students.php
│   ├── edit_student.php
│   ├── complaints.php
│   ├── resolve_complaint.php
│   ├── fines.php
│   ├── room_status.php
│   ├── student_rooms.php
│   └── reports.php
└── Vasudha_Report.pdf      # Project report/documentation
```

## Database Schema

The database (`vasudha_db_final`) has 5 tables:

| Table | Purpose |
|---|---|
| `users` | Students and wardens (role-based) |
| `room` | Room number, type (AC/Non-AC), capacity, status |
| `allocation` | Maps students to rooms |
| `messbill` | Monthly mess billing per student |
| `complaint` | Student complaints and resolution status |
| `fine` | Fines/violations per student |

## Setup Instructions

1. **Install prerequisites**
   - PHP 7.4+ (with PDO MySQL extension)
   - MySQL/MariaDB
   - A local server stack such as XAMPP/WAMP/MAMP, or PHP's built-in server

2. **Set up the database**
   ```bash
   mysql -u root -p < vasudha_db.sql
   mysql -u root -p vasudha_db_final < data.sql
   mysql -u root -p vasudha_db_final < seed_extra.sql
   ```

3. **Configure the database connection**
   Edit `config.php` if your MySQL credentials differ from the defaults:
   ```php
   $host = '127.0.0.1';
   $db   = 'vasudha_db_final';
   $user = 'root';
   $pass = '';
   ```

4. **Run the app**
   - Place the `vasudha_hostel_final` folder inside your server's web root (e.g. `htdocs` for XAMPP), or
   - Run PHP's built-in server from inside the folder:
     ```bash
     php -S localhost:8000
     ```
   - Open `http://localhost:8000` (or `http://localhost/vasudha_hostel_final`) in your browser.

## Default Login Credentials (from seed data)

**Warden**
- Email: `warden@example.com`
- Password: `wardenpass`

**Student** (example)
- Roll No: `241210022`
- Password: `studentpass`

> Additional student accounts are available in `data.sql` and `seed_extra.sql`, all using the password `studentpass`.
