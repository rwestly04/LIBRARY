# Integrated Library Management System
ITEL 304 — Prerequisite Laboratory Activity

A web-based Library Management System built with HTML, CSS, JavaScript, PHP, MySQL, and JSON.

## Features

- **User Management** — login, logout, role-based access (Administrator, Librarian)
- **Borrower Management** — register, update, delete, and list borrowers
- **Book Management** — add, update, delete, list, and live-search books
- **Library Transactions** — borrow, return, view history, and automatic blocking of borrowing when no copies are available

## Folder Structure

```
library-management-system/
├── index.php              # Entry point, redirects to login/dashboard
├── login.php               # Login page
├── logout.php              # Ends session
├── dashboard.php            # Summary stats + recent activity
├── includes/
│   ├── db.php               # Database connection
│   ├── auth.php              # Session/role guards
│   ├── functions.php          # Shared helpers (validation, sanitation, flash messages)
│   ├── header.php             # Shared page header + nav
│   └── footer.php             # Shared page footer
├── assets/
│   ├── css/style.css          # All styling
│   └── js/script.js           # Delete confirmations, live AJAX search, form validation
├── books/
│   ├── list.php, add.php, edit.php, delete.php
│   └── search.php             # JSON endpoint for live search
├── borrowers/
│   └── list.php, add.php, edit.php, delete.php
├── transactions/
│   └── borrow.php, return.php, history.php
├── users/
│   └── list.php, add.php, delete.php   (Administrator only)
└── library.sql               # Full database schema + seed data
```

## Setup

1. Create the database by importing `library.sql` into MySQL (e.g. via phpMyAdmin or the CLI:
   `mysql -u root -p < library.sql`).
2. Update the credentials in `includes/db.php` if your MySQL setup differs from the defaults
   (`localhost` / `root` / no password).
3. Place the project folder inside your PHP server's document root (e.g. `htdocs` for XAMPP)
   and start Apache + MySQL.
4. Visit `http://localhost/library-management-system/` in your browser.

## Demo Accounts

| Role          | Username  | Password    |
|---------------|-----------|-------------|
| Administrator | admin     | password123 |
| Librarian     | librarian | password123 |

## Notes on Design Decisions

- Passwords are hashed with PHP's `password_hash()` (bcrypt) and verified with `password_verify()`.
- All database queries use prepared statements (mysqli) to prevent SQL injection.
- `available_copies` is kept in sync with `total_copies` minus active loans on every borrow/return,
  inside a database transaction, so copy counts can never go negative or drift out of sync.
- The book catalog's search bar uses `fetch()` to call `books/search.php`, which returns JSON —
  satisfying the JSON requirement while keeping the search responsive without a full page reload.
- Deleting a book or borrower is blocked while they have an active loan, to protect referential
  integrity beyond what foreign keys alone would catch.
