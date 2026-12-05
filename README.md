
# PharmacyPortal 2.0

CIS 344 Fall 2026- Database Design and Programming  
CUNY Lehman College 

## Project Overview

This PharmacyPortal 2.0 is a database-driven web application designed to manage patients, pharmacists, prescriptions, medication inventory, and sales.

The project was provided with starter code, I added some codes and made changes while preserving its original application architecture.

## software Used
- PHP
- MariaDB (10.11.16)
- HTML and CSS
- XAMPP and phpMyAdmin
- Visual Studio Code

## Changes and Implementations from the starter code pack:

- **PharmacyDatabase.php:** Completed six TODO methods for user registration, prescription creation, inventory retrieval, patient history, low-stock reporting, and sale processing.
- **PharmacyServer.php:** Completed five TODO controller actions to connect the website with the database.
- **PHP Templates:** Completed forms, dynamic tables, input validation, and success/error messages.
- **schema.sql:** Created five related database tables with primary keys, foreign keys, and constraints.
- **seed.sql:** Added fictional sample data for testing.
- **procedures_views_triggers.sql:** Created two stored procedures, two views, and two inventory triggers.
- **style.css:** Designed a shared stylesheet for a consistent and user-friendly interface.

## Database Features

- Relational database design
- Prepared statements to prevent SQL injection
- JOIN queries and database views
- Automatic prevention of negative inventory
- Transaction processing using COMMIT and ROLLBACK
- Automatic sale amount calculation and inventory updates

## Setup Instructions

1. Clone or download this repository.
2. Place the project folder inside `C:\xampp\htdocs\`.
3. Start Apache and MySQL in XAMPP.
4. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
5. Import the SQL files in the following order:
   - schema.sql
   - seed.sql
   - procedures_views_triggers.sql
6. Verify the database connection settings in PharmacyDatabase.php.
7. Open the application using:
   `http://localhost/PharmacyPortal2/`

Rename the downloaded project folder to PharmacyPortal2 if necessary probably better.

## Testing

The application was tested for successful user registration, duplicate username rejection, prescription creation, patient history, low-stock filtering, successful sales, and insufficient-stock transaction rollback.

## Disclaimer

This project was developed for educational purposes using fictional data only. It is not intended for production healthcare use.
