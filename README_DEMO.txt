========================================================================
PREMIUM PHP CONTACT FORM - DEMO VERSION
========================================================================

Thank you for checking out the demo version of Contact Pro.
This version is pre-configured for demonstration purposes with security features enabled.

------------------------------------------------------------------------
INSTALLATION INSTRUCTIONS
------------------------------------------------------------------------

1. UPLOAD FILES
   Upload all files to your web server (public_html or subfolder).

2. CREATE DATABASE
   Create a new MySQL database via your hosting control panel (cPanel, etc.).

3. IMPORT DATA
   Import the `database_demo.sql` file into your new database.
   This helps populate the admin panel with sample data.

4. CONFIGURE
   Edit `config.php` and update the database credentials:

   $host = 'localhost';
   $db   = 'your_database_name';
   $user = 'your_username';
   $pass = 'your_password';

   NOTE: DO NOT change `define('DEMO_MODE', true);` line.

------------------------------------------------------------------------
DEMO CREDENTIALS
------------------------------------------------------------------------

Admin Panel URL: /admin/login.php

Username: admin
Password: admin123

------------------------------------------------------------------------
DEMO LIMITATIONS
------------------------------------------------------------------------

In this demo version (DEMO_MODE = true):
- You CANNOT delete messages.
- You CANNOT update admin profile settings.
- You CANNOT change passwords.
- You CAN send new messages via the contact form (emails are sent depending on server config).

------------------------------------------------------------------------
SUPPORT
------------------------------------------------------------------------

For full version purchase or support, contact: support@walid.com
