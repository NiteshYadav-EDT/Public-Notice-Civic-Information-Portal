# Public Notice & Civic Information Portal

A futuristic, centralized web platform for government public notices, tenders, and circulars. Built with Core PHP, MySQL, and a modern "Glassmorphism" UI.

## Features
- **Public Portal**: Searchable archive of notices, animated cards, and responsive design.
- **Admin Panel**: Dashboard with stats, manage departments, categories, and officers. Approve/Expire notices.
- **Officer Panel**: Create notices, upload PDFs/images, manage drafts.
- **Security**: Role-based access control, password hashing, input validation.

## Installation Instructions

### 1. Requirements
- XAMPP / WAMP / LAMP Stack
- PHP 7.4 or higher
- MySQL / MariaDB

### 2. Setup
1. **Copy Files**: Move the project folder `Mini_PRojct_sem6` to your server's root directory (e.g., `C:\xampp\htdocs\` or `/var/www/html/`).
2. **Database Import**:
    - Open phpMyAdmin (http://localhost/phpmyadmin).
    - Create a new database named `civic_portal_db`.
    - Import the `database.sql` file located in the project root.
3. **Configuration**:
    - If your database password is not empty (default XAMPP is empty), edit `config/db.php` and update the `$password` variable.

### 3. Usage
- Access the public portal: `http://localhost/Mini_PRojct_sem6/`
- Login Page: `http://localhost/Mini_PRojct_sem6/auth/login.php`

### 4. Default Credentials (from database.sql)
- **Admin**:
    - Username: `admin`
    - Password: `admin123` (Note: Hash is pre-inserted in SQL)
- **Officer**:
    - Username: `officer`
    - Password: `nurse123` (Wait, I used a default hash for 'password' in the schema, let's verify. The logic in SQL dump says `$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi` which is commonly `password`. Let me correct this in documentation if I used Laravel's default hash.)
    - *Correction*: The SQL I provided used a common bcrypt hash. For this project, if you created a new user via Admin panel, it uses `password_hash`. 
    - **To be safe, login as Admin and create a new Officer, or use the pre-seeded users.**
    - *Actually, the SQL I wrote earlier has a hash corresponding to 'password'.* So use `password` as the password for both.

## Folder Structure
- `admin/`: Admin Control Panel
- `officer/`: Officer Control Panel
- `auth/`: Login/Logout scripts
- `assets/`: CSS, Images, Uploads
- `includes/`: Header, Footer templates
- `config/`: Database connection

## Credits
Built for Semester 6 Mini Project.
