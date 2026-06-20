# UdharDesk 📝

UdharDesk is a digital ledger and credit management web application designed to help businesses and individuals keep track of their customer transactions, outstanding balances, and credit/debit history.

## Features

- **User Authentication**: Secure register, login, and logout functionalities.
- **Dashboard**: A comprehensive overview of total receivables, recent transactions, and key metrics.
- **Customer Management**: Add and manage customer details easily.
- **Ledger System**: Track debit (udhar) and credit (payment) logs for each customer.
- **Reports**: Generate financial reports and summaries of outstanding dues.
- **Database Schema**: Pre-defined MySQL schema included (`schema.sql`).

## Tech Stack

- **Frontend**: HTML5, Vanilla CSS (Premium & Modern UI), JavaScript
- **Backend**: PHP
- **Database**: MySQL

## Local Setup Instructions

1. **Clone the repository**:
   ```bash
   git clone https://github.com/<your-username>/udhardesk.git
   ```

2. **Move to Web Server Directory**:
   Copy the project folder to your local web server directory (e.g., `C:/wamp64/www/` for WAMP or `C:/xampp/htdocs/` for XAMPP).

3. **Database Configuration**:
   - Start WAMP/XAMPP and open **phpMyAdmin**.
   - Create a database named `udhardesk`.
   - Import the `schema.sql` file into the database.
   - Configure your credentials in [config/db.php](file:///c:/wamp64/www/udhardesk/config/db.php):
     ```php
     $host = '127.0.0.1';
     $db   = 'udhardesk';
     $user = 'root';
     $pass = 'your_mysql_password';
     ```

4. **Run the Project**:
   Access the project in your browser:
   ```
   http://localhost/udhardesk/index.php
   ```
