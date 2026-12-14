PROJECT TITLE
Student Record Management System
CCS112 - Application Development and Emerging Technologies
Covers Prelim Laboratory 1 (CREATE + READ) and Prelim Laboratory 2 (UPDATE + DELETE)

GROUP MEMBERS
Lagradilla, Mark Lordy L.
Peralta, James Dranzer T.
Segundo, Jewel P.

GITHUB REPOSITORY
https://github.com/MLLagradilla/student-record-management-system-lab

GITHUB LIVE LINK
https://studentms-crud.infinityfree.io/

LAB COVERAGE
Lab 1: create.php (CREATE), index.php (READ), db.php, database/project.sql, assets/css/style.css
Lab 2: edit.php (UPDATE), delete.php (DELETE), plus Edit/Delete buttons and feedback messages in index.php

SELECTED DOMAIN
Student Record Management System

DATABASE NAME
student_records_db (table: students)

SETUP INSTRUCTIONS
1. Open the XAMPP Control Panel and start Apache and MySQL.
2. Copy this project folder into C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin
4. Click the Import tab, choose database/project.sql, then click Go.
   (If you already imported the Lab 1 database, drop it first or run the
   UPDATE statements noted at the bottom so the sample courses match the form.)
5. Open db.php and check the connection settings:
   user: root
   password: (empty)
   port: 3306 (change $port to 3307 if your MySQL uses the default port)

HOW TO RUN
Add form (CREATE):   http://localhost/student-record-management-system-lab/create.php
Records page (READ): http://localhost/student-record-management-system-lab/index.php
Edit form (Update):   http://localhost/student-record-management-system-lab/edit.php
delete form (Delete):   http://localhost/student-record-management-system-lab/delete.php

FILES
index.php              READ: lists all records, with Edit and Delete buttons
create.php             CREATE: add form, validation, and INSERT
edit.php               UPDATE: pre-filled form, validation, and UPDATE
delete.php             DELETE: confirmation page (GET) and deletion (POST)
db.php                 database connection + shared helpers (validation, CSRF, flash messages)
header.php, footer.php shared page layout and navigation
assets/css/style.css   styling (responsive)
database/project.sql   database structure and sample records

HOW THE SELECTED RECORD IS IDENTIFIED
Every row has an auto-increment primary key (id). The Edit and Delete buttons
pass that id (edit.php?id=3, delete.php?id=3). On every request the id is
validated as a positive integer, and then used in the WHERE clause:
  SELECT * FROM students WHERE id = :id
  UPDATE students SET ... WHERE id = :id
  DELETE FROM students WHERE id = :id
Because the WHERE clause uses the primary key, only the one selected record
can be read, changed, or removed. The id is displayed read-only in the edit
form and is never updated.

HOW PREPARED STATEMENTS ARE USED
All SQL that uses user-supplied values is written with named placeholders
(:id, :first_name, ...) through PDO prepare() and execute(). The values are
sent to MySQL separately from the SQL text (emulated prepares are turned off),
so input can never change the structure of a query (SQL injection). Output is
escaped with htmlspecialchars() through the h() helper.

DELETE SAFETY
- Clicking Delete only opens a confirmation page (GET changes nothing).
- The actual deletion happens through an HTML form using POST, after the user
  clicks "Yes, Delete". Cancel returns to the list without deleting.
- The server checks the id, a CSRF token, and that exactly one row was deleted.

TESTING CHECKLIST (verify each item before submitting)
- Add, view, edit, and delete a record; the list always shows the latest data.
- Edit with an invalid/missing/nonexistent id shows a message.
- Empty or invalid values and duplicate student numbers are rejected.
- Cancel on the delete page does not delete anything.
- Deleting an already-deleted record shows a "not found" message.
- Layout works on desktop and mobile widths.

NOTE ON SAMPLE DATA
The Lab 1 sample rows used short course names ("BS Computer Science") that were
not in the form's course list. project.sql now uses the full names. To fix an
existing database without re-importing, run:
  UPDATE students SET course='Bachelor of Science in Computer Science' WHERE course='BS Computer Science';
  UPDATE students SET course='Bachelor of Science in Information Technology' WHERE course='BS Information Technology';
(edit.php still opens records with an old course value, so nothing breaks.)

HOSTING (INFINITYFREE) NOTES
- Import database/project-hosting.sql (no CREATE DATABASE / USE lines) into the database created in the hosting panel.
- Copy config.example.php to config.php on the host and fill in the host, database name, username, and password.
- config.php is in .gitignore and must never be pushed to GitHub.
