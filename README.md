# online-city-library
PHP and MariaDB library system with catalogue search, checkout and return, fines, and admin reports.

**library_schema.sql starts with DROP DATABASE IF EXISTS library;, so importing it wipes any existing library database.**

A PHP and MariaDB web app for managing a city library. Readers can search the catalogue of books and journals, check out and return documents, and see their due dates and fines. Admins can add books and journals, manage copies, promote or demote users, and view reports on top borrowers, most borrowed documents, and average fines.

To run it, install XAMPP and start Apache and MySQL, import the schema file and then the data file in phpMyAdmin, copy the PHP files into htdocs/library, and open http://localhost/library/index.php. You can log in as admin with the password admin123, or as alice with the password alice_pw. This is a basic class project.
