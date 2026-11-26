# Job & Internship Management Platform

A web application that connects students and job seekers with companies offering jobs and internships. Companies publish posts and review applicants, students build a profile, upload CVs and apply, and an admin supervises the whole system. Built with PHP (MVC), MySQL, HTML, CSS and JavaScript.

- **Team:** Abdalmalek Marsoka, Jehad Al-Fantazi

## Setup

The complete setup steps will be added with the first release. The step below is already required.

### MySQL time zone (Africa/Tripoli)

The application sets every database connection to the `Africa/Tripoli` time zone, so that dates in MySQL match dates in PHP. XAMPP's MySQL (MariaDB) starts with empty time zone tables. Until they contain `Africa/Tripoli`, every page that uses the database fails with error 1298, "Unknown or incorrect time zone".

Do this once on each machine, after the database is imported and while MySQL is running in the XAMPP Control Panel. The commands work in Command Prompt and PowerShell; run them from the project folder. XAMPP's `root` account has no password by default; if yours has one, add `-p` after `-u root` and type it when asked.

1. Load the time zone data:

   ```
   C:\xampp\mysql\bin\mysql.exe -u root -e "source database/timezone.sql"
   ```

   The command prints nothing when it succeeds.

2. Restart MySQL: in the XAMPP Control Panel, click **Stop** and then **Start** on the MySQL row. The server caches time zones, so it only sees replaced data after a restart.

3. Check the result:

   ```
   C:\xampp\mysql\bin\mysql.exe -u root -e "SELECT CONVERT_TZ('2012-12-01 12:00:00','+00:00','Africa/Tripoli') AS winter_2012, CONVERT_TZ('2013-06-01 12:00:00','+00:00','Africa/Tripoli') AS summer_2013, CONVERT_TZ('2026-01-01 12:00:00','+00:00','Africa/Tripoli') AS today"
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
- If the check in step 3 already shows the expected values, for example on a server that has full time zone tables, steps 1 and 2 aren't needed.
- Don't load the time zones with `mysql_tzinfo_to_sql` or `mariadb-tzinfo-to-sql`. With the current IANA time zone files they record `Africa/Tripoli` as UTC+0.

### Email

The `mail` section of `config/config.php` controls the email notifications; `config/config.example.php` shows every setting. While `enabled` is `false`, or the section is missing, nothing is sent: each email is added to `storage/logs/mail.log` instead, which is where to read them during development. That file is not reachable by URL. With `enabled` set to `true`, every setting in the section is required, and the application stops with an error naming any setting that is missing or invalid.

Project rules and conventions: [PROJECT_RULES.md](PROJECT_RULES.md). Terms: [GLOSSARY.md](GLOSSARY.md).
