Name: Kyle Phillips
Student ID: 903-02-2780
Course: CS 305 / CIT 332 - Software Engineering
Task 12 - Skeleton Project

TEST CREDENTIALS
Username: student
Password: Student@123

SETUP
STEP 1 - Start XAMPP
  Open the XAMPP Control Panel and start:
     Apache and MySQL

STEP 2 - Create the project folder
  Copy all project files into:
    Windows: C:\xampp\htdocs\login_project
    Linux/Mac: /opt/lampp/htdocs/login_project

STEP 3 - Create the database
  Open http://localhost/phpmyadmin
  Click the "SQL" tab and run the contents of setup.sql
  This creates the database `user_auth` and the table `users`.

STEP 4 - Generate the password hash
  Visit http://localhost/login_project/hash.php
  Copy the INSERT statement it prints.
  Paste it into the phpMyAdmin SQL tab and run it.
  ** DELETE hash.php afterwards. **

STEP 5 - Run the application
  Visit http://localhost/login_project/login.php
  Log in with the test credentials above.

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
This project helped me understand how the client-server model works in practice
a form submits it to the PHP, PHP queries MySQL, and a session keeps the user logged in
across page requests. The most challenging part was understanding how
password_verify() can check a password without being able to reverse the hash,
and making sure header() calls run before any HTML output. I learned that most
of the effort in authentication goes into making it secure rather than making
it work and making sure its actually secure

NOTE
Submitted under finals-week time constraints, so the project has not been fully
tested end to end.
