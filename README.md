[README.md](https://github.com/user-attachments/files/35540283/README.md)
# Sandy Flora Web Application

A full-stack web application for "Sandy Flora", a flower shop located in Welimada Boralanda, Sri Lanka.

## Technologies Used
*   **Frontend**: HTML5, CSS3, Vanilla JavaScript (No frameworks, pure code)
*   **Backend**: PHP 8 with PDO
*   **Database**: MySQL
*   **Architecture**: Custom modular MVC-like structure (includes, admin panel, pages)

## Features
*   **User Side**:
    *   Browse flowers with categories, search, and sorting.
    *   Shopping Cart & Wishlist management.
    *   User Authentication (Register/Login).
    *   User Dashboard (Profile, Order History, Messages).
    *   Checkout (Cash on Delivery).
    *   Contact page with messaging system.
*   **Admin Panel**:
    *   Dashboard with statistics.
    *   Manage Products (Add, Delete).
    *   Manage Categories (Add, Delete).
    *   Manage Orders (Update status).
    *   View Registered Users.
    *   Reply to customer messages.

## Setup Instructions (for XAMPP)

1.  **Clone or Copy Files**: 
    Copy the entire `sandy-flora` folder to your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\sandy-flora`).
2.  **Start XAMPP**: 
    Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3.  **Database Setup**:
    *   Open phpMyAdmin by navigating to `http://localhost/phpmyadmin` in your browser.
    *   Click on **Import** in the top menu.
    *   Choose the file `sandy-flora/database/sandy_flora.sql` from your project folder.
    *   Click **Go** at the bottom to execute the SQL script. This will automatically create the `sandy_flora` database, tables, and insert sample data including the default admin account.
4.  **Database Configuration**:
    If your MySQL setup requires a password for the `root` user, edit `sandy-flora/includes/db.php` and update the `$pass` variable accordingly. By default in XAMPP, the password is empty `''`.
5.  **Access the Application**:
    *   Open your browser and go to `http://localhost/sandy-flora`.

## Default Admin Credentials

*   **Email**: `admin@sandyflora.com`
*   **Password**: `admin123`

To access the admin panel, simply log in using these credentials via the standard login page (`login.php`). You will automatically be redirected to the admin dashboard.

## Folder Structure
*   `/admin/` - Admin dashboard files and logic
*   `/css/` - Custom stylesheets (`style.css`)
*   `/js/` - Vanilla JavaScript logic (`script.js`)
*   `/images/products/` - Product images
*   `/includes/` - Reusable PHP components (`header.php`, `footer.php`, `db.php`)
*   `/database/` - Database SQL script
*   `/*.php` - Main user-facing pages

Enjoy using the Sandy Flora Web Application!
