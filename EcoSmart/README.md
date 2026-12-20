# EcoSmart – AI Waste Management (Basic PHP + MySQL version)

## Features
- User registration and login with PHP sessions and password hashing
- Submit waste reports with category, location and description
- User dashboard with report status and reward points
- Admin panel to review reports and change status
- 10 reward points are awarded for each report marked Resolved
- Responsive green-themed interface

## Requirements
- XAMPP (Apache + PHP + MySQL/MariaDB)
- A modern web browser

## Installation (Windows / XAMPP)
1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Copy the complete `EcoSmart` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select `database.sql` from this folder, and click **Import**.
6. Open `config.php`. Set `$dbuser` and `$dbpass` if your MySQL credentials differ from the XAMPP defaults.
7. Visit `http://localhost/EcoSmart/`.
8. Register a normal account.

## Make your account an administrator
1. Open phpMyAdmin, select the `ecosmart` database, and open the SQL tab.
2. Run this query, replacing the email with the account you registered:
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`
3. Log out and log back in. The Admin panel link will appear.
4. Open the Admin panel and update report statuses. Marking a report Resolved awards 10 points.

## Project structure
- `index.php` – landing page
- `register.php`, `login.php`, `logout.php` – authentication
- `dashboard.php` – user's reports and points
- `report.php` – submit a waste report
- `admin.php` – admin status management
- `config.php` – database connection and helper functions
- `database.sql` – database and tables
- `assets/style.css` – responsive UI
- `assets/app.js` – browser-side form validation

## Important notes
- This is a basic educational hackathon prototype. It does not currently use an AI model, image recognition, maps, email/SMS notifications, or real municipal integrations.
- The category is selected manually by the user. Describe it as an AI-ready waste management prototype, not as a working AI classifier.
- For a real public deployment, add CSRF protection, rate limiting, stronger validation, secure production configuration, HTTPS, audit logs, privacy policy and moderation.
- The admin role should only be granted to trusted project administrators.

## path copy in project 
C:\xampp\htdocs
