# FixIt Campus – Campus Complaint and Maintenance Management System

Students report problems with campus facilities. The admin views complaints, updates their status and gets a summary.

Built with PHP and MySQL (XAMPP, localhost). It uses no external APIs, cloud services or AI.

## How to run (XAMPP)
1. Copy the `fixit-campus` folder into `C:\xampp\htdocs\`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open http://localhost/phpmyadmin, click **Import**, choose `database/fixit_campus.sql` and click **Import**.
4. Open http://localhost/fixit-campus

All data is stored in the MySQL database `fixit_campus`. View it at http://localhost/phpmyadmin.

## Login accounts
| Role    | Email             | Password   |
|---------|-------------------|------------|
| Admin   | admin@campus.edu  | admin123   |
| Student | ali@student.edu   | student123 |

New students can register from the login page. Admin accounts can only be created in the database.

## Scope (within project limits)
| Limit | This project |
|---|---|
| Modules (max 3) | 1. User Management (register/login/logout) 2. Complaint Management (submit, track) 3. Admin Management (view, update status, summary) |
| User roles (max 2) | Student, Admin |
| Database (1 type) | MySQL (XAMPP) |
| Tables (max 5) | users, categories, complaints, status_history (4) |
| Extra features (max 2) | 1. Status history log 2. Search/filter complaints |

## Files
| File | Purpose |
|---|---|
| config.php | Database connection, session and helper functions |
| index.php / register.php / logout.php | Module 1: User Management |
| student.php | Module 2: submit a complaint and see your own complaints |
| view.php | Complaint details and status history; the admin updates the status here |
| admin.php | Module 3: all complaints with search and filter |
| summary.php | Module 3: complaint summary report (printable) |
| database/fixit_campus.sql | MySQL schema and sample data (import in phpMyAdmin) |

## Test cases
| ID | Test | Input | Expected result | Type |
|---|---|---|---|---|
| TC1 | Student submits a valid complaint | Category=Classroom, Location="Block B 204", valid description | "Complaint #N submitted successfully" and the complaint appears as Pending | Positive |
| TC2 | Admin updates the status | Status set to Resolved, remarks "Fixed" | "Status updated from Pending to Resolved", history row added, student sees Resolved | Positive |
| TC3 | Login with wrong password | ali@student.edu / wrong | "Invalid email or password" and no login | Negative |
| TC4 | Submit with empty description | Description left blank | "Description must be at least 10 characters" and nothing saved | Negative |
| TC5 | Student opens the admin page | Student goes to admin.php | Redirected to the login page | Negative (security) |
