# ApexSecure User Management System

Creative PHP + MySQL internship task project with frontend dashboard, authentication, CRUD API, role-based access, profile upload, and normalized database design.

## Setup

1. Start Apache and MySQL in XAMPP.
2. Put this folder inside `htdocs`, or open it through your local Apache path.
3. Open `install.php` once. It creates the database, tables, roles, and admin account.
4. Open `login.php` in the browser.

Seed admin:

- Email: `admin@apex.local`
- Password: `Admin@123`

## Features

- User registration with `password_hash()`
- Login/logout using PHP sessions
- Admin-only user CRUD API in `api/users.php`
- Prepared statements with `mysqli_prepare`
- Server-side validation for email, password, roles, and profile uploads
- Profile photo upload with MIME and size checks
- Normalized `roles` and `users` tables
- Attractive frontend demo in `index.html`
- One-click setup through `install.php`

## Demo Flow

1. Show `index.html` as the polished concept dashboard.
2. Run `install.php`.
3. Login through `login.php`.
4. Open dashboard and profile page.
5. Explain admin CRUD API and prepared statements.
6. Show database tables and role relationship.
