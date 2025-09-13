# Tourville - Tourism Management System

Tourville is a comprehensive web application designed to manage tourism packages, agencies, and bookings. It provides a platform for tourists to explore various travel packages, book their trips, and manage their profiles. Agencies can list their packages, manage employees, and handle bookings, while administrators oversee the entire system.

## Features

*   **User Authentication & Authorization**: Separate dashboards and functionalities for Admin, Agency, and Tourist roles.
*   **Package Management**: Agencies can add, edit, and manage their tour packages, including details, dates, and pricing.
*   **Agency Management**: Admins can manage registered travel agencies, including their profiles and listings.
*   **Tourist Management**: Admins can manage tourist accounts, and tourists can manage their bookings and profiles.
*   **Booking System**: Tourists can book packages, and agencies can view and manage bookings.
*   **Review & Rating System**: Tourists can leave reviews and ratings for agencies and packages.
*   **Payment Integration**: (Implied by `charge.php`, `payment.php`, `stripe.js`)
*   **Search Functionality**: Search for packages and agencies.
*   **Responsive Design**: (Implied by Bootstrap usage)

## Technologies Used

*   **Backend**: PHP
*   **Database**: MySQL (via `tourism_db.sql`)
*   **Frontend**: HTML, CSS, JavaScript, Bootstrap 5
*   **Other**: Composer (for dependency management, `composer.json`, `composer.lock`)

## Setup Instructions

To set up Tourville on your local machine, follow these steps:

1.  **Clone the repository**:
    ```bash
    git clone <repository_url>
    cd tourville
    ```

2.  **Set up your web server**:
    Ensure you have a PHP-compatible web server (like Apache or Nginx) and MySQL database server installed (e.g., using XAMPP, WAMP, or Laragon).

3.  **Create a database**:
    Create a new MySQL database, for example, `tourism_db`.

4.  **Import the database schema**:
    Import the `tourism_db.sql` file located in the `database/` directory into your newly created MySQL database.

5.  **Configure database connection**:
    Open `includes/db.php` and update the database connection details (DB\_HOST, DB\_USER, DB\_PASS, DB\_NAME) to match your MySQL setup.

6.  **Install PHP dependencies**:
    If there are any PHP dependencies managed by Composer, run:
    ```bash
    composer install
    ```

7.  **Access the application**:
    Place the `tourville` folder in your web server's document root (e.g., `htdocs` for XAMPP, `www` for Laragon). Then, navigate to `http://localhost/tourville` (or your configured URL) in your web browser.

## Usage

*   **Admin Panel**: Access the admin panel via `/admin` to manage users, agencies, and overall system settings.
*   **Agency Panel**: Agencies can log in via `/agency` to manage their packages, employees, and bookings.
*   **Tourist Interface**: Tourists can browse packages, register, log in, book trips, and manage their profiles from the main site.

## Project Structure

```
.
├── admin/            # Admin panel files
├── agency/           # Agency panel files
├── css/              # Global CSS files
├── database/         # Database schema (tourism_db.sql)
├── images/           # Image assets
├── includes/         # PHP utility files (db connection, functions, login/logout)
├── js/               # Global JavaScript files
├── layouts/          # Reusable header, footer, navbar components
├── tourist/          # Tourist-specific files (e.g., registration)
├── videos/           # Video assets
├── *.php             # Main application pages (index, about, packages, booking, etc.)
├── composer.json
├── composer.lock
└── README.md
```
