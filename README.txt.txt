Name: Kyle Phillips
Student ID: [YOUR ID]
Course: CS 305 / CIT 332 - Software Engineering
Task 12 - Skeleton Project

TEST CREDENTIALS
Username: student
Password: Student@123

SETUP
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin and import setup.sql (creates database user_auth and table users).
3. Visit hash.php once to generate the password hash, copy the INSERT statement
   it prints, run it in phpMyAdmin, then delete hash.php.
4. Place all files in htdocs/login_project and visit http://localhost/login_project/login.php

FILES
login.php      - login form and authentication logic
dashboard.php  - protected page (session required)
logout.php     - destroys session and redirects
db.php         - database connection
setup.sql      - database and table creation
hash.php       - password hash generator (delete after use)
style.css      - styling

SECURITY
- Passwords stored with password_hash() and verified with password_verify()
- MySQLi prepared statements to prevent SQL injection
- htmlspecialchars() on output to prevent XSS
- session_regenerate_id() after login
- Generic error message (no username enumeration)
- Session-protected dashboard, full session destruction on logout

REFLECTION
This project helped me understand how the client-server model works in practice:
a form submits to PHP, PHP queries MySQL, and a session keeps the user logged in
across page requests. The most challenging part was understanding how
password_verify() can check a password without being able to reverse the hash,
and making sure header() calls run before any HTML output. I learned that most
of the effort in authentication goes into making it secure rather than making
it work.

NOTE
Submitted under finals-week time constraints, so the project has not been fully
tested end to end.