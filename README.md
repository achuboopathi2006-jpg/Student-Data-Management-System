# Student Management System (CRUD)

A simple full-stack CRUD app: **HTML + CSS + JavaScript** frontend, **PHP + MySQL** backend, built to run on **XAMPP**.

Manage student records: name, age, marks — with **rank calculated automatically** from marks (highest marks = rank 1; ties share a rank).

## Tech stack
- Frontend: HTML5, CSS3, vanilla JavaScript (`fetch` API, no frameworks)
- Backend: PHP (mysqli, prepared statements)
- Database: MySQL (via XAMPP)

## Folder structure
```
student-management-system/
├── database.sql        # Run this once to create the DB + table
├── config.php           # DB connection settings
├── api.php              # CRUD API (create / read / update / delete)
├── index.html            # Main UI
├── css/style.css         # Styling
└── js/script.js           # Frontend logic (AJAX calls to api.php)
```

## Setup on XAMPP

1. **Install XAMPP** (if not already) from https://www.apachefriends.org and start the **Apache** and **MySQL** modules from the XAMPP Control Panel.

2. **Copy the project folder** into your XAMPP web root:
   - Windows: `C:\xampp\htdocs\student-management-system`
   - macOS: `/Applications/XAMPP/htdocs/student-management-system`
   - Linux: `/opt/lampp/htdocs/student-management-system`

3. **Create the database.** Open `http://localhost/phpmyadmin`, click the **SQL** tab, paste the contents of `database.sql`, and run it.
   - This creates a `student_management` database with a `students` table and a few sample rows.

4. **Check the DB credentials** in `config.php` match your MySQL setup. The XAMPP defaults (`root` user, empty password) are already set — usually no changes needed.

5. **Open the app** in your browser:
   ```
   http://localhost/student-management-system/
   ```

That's it — you should see the student list load, and you can add, edit, delete, and search students.

## How it works

- `index.html` renders the form and table, and loads `js/script.js`.
- `js/script.js` calls `api.php?action=...` using `fetch()`, sending/receiving JSON.
- `api.php` handles four actions:
  - `create` — POST with `{ name, age, marks }` → inserts a new student
  - `read` — GET → returns all students, each annotated with a computed `rank`
  - `update` — POST with `{ id, name, age, marks }` → updates a student
  - `delete` — POST with `{ id }` → removes a student
- `config.php` opens the MySQL connection using `mysqli`.
- All queries use **prepared statements** to prevent SQL injection.
- Rank isn't stored in the database — it's calculated on every `read` call by sorting students by marks (descending), so it's always accurate even after edits/deletes.

## Customizing

- Add more fields (e.g. class/section, email) by adding columns in `database.sql`, then extending the `createStudent`/`updateStudent` functions in `api.php`, the form in `index.html`, and the payload in `script.js`.
- Change validation rules (age range, marks range) in the `validateStudent()` function in `api.php`.

## Troubleshooting

- **"Database connection failed"** — make sure MySQL is running in XAMPP and `database.sql` has been imported.
- **Blank page / fetch errors** — make sure you're accessing the app via `http://localhost/...` and not opening `index.html` directly as a file (PHP needs Apache to run).
- **CORS errors** — only relevant if you host the frontend separately from `api.php`; by default both are served from the same XAMPP host, so this shouldn't occur.
