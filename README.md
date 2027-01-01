# Job & Internship Management Platform

A web application that connects students and job seekers with companies offering jobs and internships. Companies publish posts and review applicants, students build a profile, upload CVs and apply, and an admin supervises the whole system. Built with PHP (MVC), MySQL, HTML, CSS and JavaScript.

- **Team:** Abdalmalek Marsoka, Jehad Al-Fantazi

## Requirements

- **PHP 8.2 or later** with the extensions `pdo_mysql`, `mbstring`, `fileinfo` and `openssl`. XAMPP turns all four on.
- **MariaDB 10.4 or later, or MySQL 8.0.16 or later.**
- **Apache** with `mod_rewrite`, and `AllowOverride All` for the project folder. This is XAMPP's default.

The project is developed on XAMPP 8.5.13 (PHP 8.5, MariaDB 10.11). There is nothing to build and no package manager: PHPMailer, the only library, is in `lib/`.

## Local setup with XAMPP

Run the commands in Command Prompt or PowerShell, from the project folder. They use XAMPP's `root` account, which has no password by default; if yours has one, add `-p` after `-u root` and type it when asked.

`mariadb.exe` is the command-line client of XAMPP 8.5. In older versions, such as 8.2.12, use `mysql.exe` in the same folder instead.

### 1. Put the project in place

Copy or clone it to `C:\xampp\htdocs\job-internship-platform`, then start **Apache** and **MySQL** in the XAMPP Control Panel.

### 2. Create the database

```
C:\xampp\mysql\bin\mariadb.exe -u root --abort-source-on-error -e "source database/schema.sql"
C:\xampp\mysql\bin\mariadb.exe -u root --abort-source-on-error -e "source database/seed.sql"
```

The first command creates the database `job_internship_platform` and its tables; the second adds the categories and the first admin account. You can also import the two files in phpMyAdmin, in this order.

Import each file only once, and keep `--abort-source-on-error` in the commands. Without it the client continues after errors, and importing `seed.sql` again after you changed the admin's email would add the default admin account, with its public password, a second time.

### 3. Load the time zone (Africa/Tripoli)

The application sets every database connection to the `Africa/Tripoli` time zone, so that dates in MySQL match dates in PHP. XAMPP's MySQL (MariaDB) starts with empty time zone tables. Until they contain `Africa/Tripoli`, every page that uses the database fails with error 1298, "Unknown or incorrect time zone". Do this once on each machine.

1. Load the time zone data:

   ```
   C:\xampp\mysql\bin\mariadb.exe -u root -e "source database/timezone.sql"
   ```

   The command prints nothing when it succeeds.

2. Restart MySQL: in the XAMPP Control Panel, click **Stop** and then **Start** on the MySQL row. The server caches time zones, so it only sees replaced data after a restart.

3. Check the result:

   ```
   C:\xampp\mysql\bin\mariadb.exe -u root -e "SELECT CONVERT_TZ('2012-12-01 12:00:00','+00:00','Africa/Tripoli') AS winter_2012, CONVERT_TZ('2013-06-01 12:00:00','+00:00','Africa/Tripoli') AS summer_2013, CONVERT_TZ('2026-01-01 12:00:00','+00:00','Africa/Tripoli') AS today"
   ```

   | Column | Expected value | Why |
   |---|---|---|
   | `winter_2012` | `2012-12-01 13:00:00` | UTC+1 (November 2012 to March 2013) |
   | `summer_2013` | `2013-06-01 14:00:00` | UTC+2, summer time in 2013 |
   | `today` | `2026-01-01 14:00:00` | UTC+2, in force since October 2013 |

   - `NULL` in every column: the data isn't loaded. Repeat step 1.
   - `12:00:00` in every column: a wrong UTC+0 entry is loaded. Repeat steps 1 and 2.

Notes:

- `database/timezone.sql` changes only the `Africa/Tripoli` entry and can be run again safely. It leaves other time zones alone.
- If the check already shows the expected values, for example on a server that has full time zone tables, loading and restarting aren't needed.
- Don't load the time zones with `mysql_tzinfo_to_sql` or `mariadb-tzinfo-to-sql`. With the current IANA time zone files they record `Africa/Tripoli` as UTC+0.

### 4. Create the configuration

Copy `config/config.example.php` to `config/config.php` and edit the copy. Git ignores `config.php`, so its passwords stay on your machine.

| Setting | Value for a local install |
|---|---|
| `timezone` | Keep `Africa/Tripoli`. |
| `base_url` | The address you open in the browser: `http://localhost/job-internship-platform`. Required. |
| `db` | `user` and `password` of your database account. For a default XAMPP: `root` and an empty password. |
| `mail` | Keep `'enabled' => false` to start with; see [Email](#email). |

### 5. Log in and change the admin account

Open <http://localhost/job-internship-platform>. The first admin is `admin@example.com` with the password `ChangeMe@2026`. Both are public in this repository, so change them right away:

1. Log in, open **Manage Users** and click **System Admin**.
2. Enter your own email address, a **New password** and the same password again, then click **Save changes**.
3. Log out and log in with the new email and password.

A password needs at least 8 characters with an uppercase letter, a lowercase letter, a digit and a special character. Students and companies register on the site; the admin can also add users of any role.

### If something doesn't work

| What you see | Where to look |
|---|---|
| "Something went wrong" on every page | `storage/logs/app.log` has the exact reason, for example a missing setting in `config.php` or the time zone error of step 3. |
| Apache's own "Internal Server Error" | `mod_rewrite` is off; see `C:\xampp\apache\logs\error.log`. |
| No emails arrive | `storage/logs/mail.log`, see [Email](#email). |

## Email

The application sends these emails, each in English and Arabic:

| When | To |
|---|---|
| A user registers, or the admin creates an account | The new user |
| A student applies to a post | The company, and the student as a confirmation |
| An application's status changes | The student |
| A user asks for a link to choose a new password | That user |

While `enabled` is `false`, or the `mail` section is missing, **nothing is sent**: each email is added to `storage/logs/mail.log` instead, which is where to read them during development.

To send real emails, fill in the `mail` section of `config/config.php` and set `enabled` to `true`:

| Setting | Meaning | Gmail, as an example |
|---|---|---|
| `host` | The SMTP server | `smtp.gmail.com` |
| `port` | A number, without quotes | `587` |
| `encryption` | `tls` (usually port 587) or `ssl` (usually port 465) | `tls` |
| `username` | The SMTP user | The full Gmail address |
| `password` | The SMTP password | An app password, not the account's own password |
| `from_email` | The sender | The same Gmail address |
| `from_name` | The sender's name | Any name |

Google offers app passwords only for accounts with 2-Step Verification: <https://myaccount.google.com/apppasswords>. Use an account made for the project, not a personal one.

Every setting is required once `enabled` is `true`; if one is missing or invalid, the application stops and `app.log` names it. To test, register with an address you can read. If no email arrives, `mail.log` holds it with the reason. A mail failure never blocks the user's action, but a server that doesn't answer can delay the page by about 10 seconds.

## Deployment

**The server needs** everything under [Requirements](#requirements), and also:

- HTTPS, and `base_url` set to the public `https://` address.
- Write access for PHP to `storage/cvs`, `storage/logs`, `storage/sessions` and `public/uploads/logos`.
- `upload_max_filesize` of at least `5M` and a `post_max_size` above it, for CV uploads.
- The `Africa/Tripoli` time zone in the database server. Run the check in [step 3](#3-load-the-time-zone-africatripoli) first: loading the data needs administrator rights on the database server, which many shared hosts don't give.
- A database. `schema.sql` and `seed.sql` create and select `job_internship_platform`. If your host gives you a database with another name, remove the `CREATE DATABASE` statement and both `USE` lines from your copies, import them into that database, and set its name in `config.php`.

**Before you open the site to visitors:**

1. Change the admin email and password ([step 5](#5-log-in-and-change-the-admin-account)).
2. Use a database account of its own, never `root`. It needs only these rights:

   ```sql
   CREATE USER 'job_app'@'localhost' IDENTIFIED BY 'a-long-random-password';
   GRANT SELECT, INSERT, UPDATE, DELETE ON job_internship_platform.* TO 'job_app'@'localhost';
   ```

3. Point the web server's document root at `public/`, if the host allows it. Otherwise the `.htaccess` files must keep working, because they protect the configuration, the CVs and the logs. Nginx ignores them, so there the document root must be `public/`.
4. Check that private files are refused: opening `/config/config.php`, `/storage/logs/mail.log` and `/database/seed.sql` on your site must show an error, never the file.
5. Keep `config/config.php` out of the repository, and clear `storage/logs/mail.log` from time to time: it contains names, email addresses and password recovery links.

Project rules and conventions: [PROJECT_RULES.md](PROJECT_RULES.md). Terms: [GLOSSARY.md](GLOSSARY.md).
