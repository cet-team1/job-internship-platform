# Project Rules — Job & Internship Management Platform

Rules for everyone working on this project, people and AI assistants alike. Read this whole file before doing any work.

- **Team:** Abdalmalek Marsoka, Jehad Al-Fantazi

---

## 1. Sources of truth

| # | Document | Authority |
|---|----------|-----------|
| S1 | **Course project specification** (the instructor's requirements document, Arabic, 2 pages) | **Mandatory.** Every item must be met. It overrides everything else. |
| S2 | **Project Proposal — Job & Internship Management Platform** (8 pages) | **Project scope.** Defines what we build. Every FR and NFR in it is a commitment. |
| S3 | **Decisions Log** (Section 11 of this file) | Decisions explicitly approved by a team member, each recorded with that member's name. They resolve ambiguities in S1/S2. |

Rules:
1. Build only what S1 and S2 require or what S3 records as approved. Do not invent features, fields, statuses, roles, pages or business rules.
2. Do not expand, reduce or change scope without explicit approval (see below).
3. If S1 and S2 disagree, or either is silent on something the code needs, **stop and ask** a team member (Section 10 lists the known cases). Never resolve it silently.
4. When a requirement is referenced in code or a summary, cite its ID (e.g. `FR8`, `S1-SEC-3`).
5. Use the official terms in `GLOSSARY.md` (Post, Student, Applicant, Suspended, Closed, Expired, …) in code, comments and documentation, and its Arabic words in the Arabic UI (Arabic terms). Page names follow the S2 site map instead (Section 8).

### Authority and approval
- **Equal authority:** both members are equal Owners of the GitHub organization (Section 15) and have equal authority. Neither has a veto.
- **Approval** means an explicit decision by **any one** team member, recorded in Section 11 with that member's name. Wherever this file says "approval" or "approved", this is what it means.
- Either member may make or change any decision alone: scope, architecture, schema, this file, and decisions the other member made. No change needs the other member's agreement before it is built or merged.
- A decision stays in effect until either member replaces it. When two decisions conflict, the one merged most recently is in effect.
- Neither Owner removes or demotes the other, changes the other's access, or deletes the organization or the repository. Leaving or giving up ownership happens only by one's own choice.
- For an AI assistant, approval comes from the member it is working with.

---

## 2. Mandatory course requirements (S1)

Translated from the Arabic spec. IDs are ours, for traceability.

### Front-end
- **S1-FE-1** HTML5 for page structure.
- **S1-FE-2** CSS3 for styling and layout.
- **S1-FE-3** JavaScript for interactivity.
- **S1-FE-4** Responsive design that works across devices.
- **S1-FE-5** Feedback messages: success and error.
- **S1-FE-6** Good user experience through a clear, easy-to-use interface.

### Back-end
- **S1-BE-1** PHP as the server-side language.
- **S1-BE-2** Efficient form handling.
- **S1-BE-3** Input validation before processing.
- **S1-BE-4** Sessions to track users.
- **S1-BE-5** Use cookies, but never store passwords or sensitive data in them. *(The language cookie, Section 8, satisfies this.)*
- **S1-BE-6** Admin dashboard to manage: users, products, orders. *(Mapped to our domain in Section 3.)*
- **S1-BE-7** User roles / permissions (spec example: Admin / User).
- **S1-BE-8** Strong passwords enforced at registration.
- **S1-BE-9** AJAX (Fetch API) to update parts of a page without reloading.
- **S1-BE-10** Organized pages with clear navigation.
- **S1-BE-11** Email notifications (spec example: booking or order confirmation).
- **S1-BE-12** Purchase-process tracking "if applicable" (add to cart, payment, order processing, shipping, delivery). *(See D-Q2 in Section 3.)*
- **S1-BE-13** Tooltips on hover over icons.
- **S1-BE-14** Password recovery, with a recovery email.

### Database
- **S1-DB-1** MySQL as the DBMS.
- **S1-DB-2** Correctly normalized design.
- **S1-DB-3** Full CRUD: Create, Read, Update, Delete.
- **S1-DB-4** Operations are restricted by user role/permissions.
- **S1-DB-5** Secure connection between PHP and the database.

### Architecture
- **S1-AR-1** Clear folders: `Models`, `Views`, `Controllers`.
- **S1-AR-2** Apply the MVC concept.
- **S1-AR-3** Separate business logic from the user interface.

### Security ("applied professionally")
- **S1-SEC-1** Validate all inputs.
- **S1-SEC-2** SQL-injection protection with prepared statements.
- **S1-SEC-3** Password hashing with `password_hash()`.
- **S1-SEC-4** XSS protection.
- **S1-SEC-5** CSRF protection.

### Deliverables (per group)
- **S1-DL-1** Complete project files.
- **S1-DL-2** Project report as PDF, **max 30 pages**, electronic copy only.
- **S1-DL-3** Presentation, **10 minutes**.

S1 gives **no grading rubric, weights or deadlines**. Do not assume any.

---

## 3. How S1 maps to this project

| S1 item | Our implementation (from S2) |
|---|---|
| Admin manages "users" | FR3 manage users; site map also lists "Manage Companies" |
| Admin manages "products" | Job / internship posts (FR6 moderation, FR12) — adopted (D-Q1), team to confirm with the supervisor |
| Admin manages "orders" | Applications (FR12, "Manage Applications") — adopted (D-Q1), team to confirm with the supervisor |
| Roles "Admin / User" | Three roles: `admin`, `company`, `student` (a superset of S1) |
| Email "booking/order confirmation" | FR11: registration, new application, status change |
| Purchase tracking (cart → delivery) | Treated as not applicable, since payments are out of scope in S2. The application status lifecycle and timeline (FR9) are presented as the equivalent tracking (D-Q2). Team to confirm with the supervisor. The report and presentation should state this explicitly. |
| AJAX / Fetch | FR7 live search and filters; S2 §5.3 also says status updates without reload |
| Tooltips | S2 NFR Usability: tooltips on icons |
| Feedback messages | FR13 |

---

## 4. Project scope (S2)

### Purpose
A web app that connects students and job seekers with companies offering jobs and internships. Companies publish opportunities and review applicants. Students build a profile, upload CVs and apply. An admin supervises the system. Each application moves through statuses that both sides can follow.

### Roles
| Role | Can do (per S2) |
|---|---|
| **Student** | Register; edit own profile; upload, list, set default and delete CVs (PDF/DOCX); search and filter posts; save and unsave posts; apply with a selected CV and optional cover letter; view own applications, status and timeline. |
| **Company** | Register; edit own company profile; add, edit, close and delete own posts; view applicants to own posts; update application status. |
| **Admin** | Dashboard with statistics; add, view, edit, suspend and delete users; manage companies; moderate any post; manage applications. |
| **Guest** | Home page, browse and search posts, view post details, register, log in (from the site map). |

### Functional requirements
| ID | Requirement | Detail |
|---|---|---|
| FR1 | Register | Students and companies create accounts. Strong password enforced. |
| FR2 | Login / Logout | Authenticate, manage sessions, redirect by role. |
| FR3 | Manage users | Admin adds, views, edits, suspends, deletes users. |
| FR4 | Manage profile | Student and company edit their own profile. |
| FR5 | Manage CVs | Student uploads, lists, sets default, deletes CV files (PDF/DOCX). |
| FR6 | Manage job posts | Company adds, edits, closes, deletes posts. Admin can moderate any post. |
| FR7 | Display and search | Posts with live search and filters (type, category, location) via Fetch API. |
| FR8 | Apply | Student applies with a CV and an optional cover letter. |
| FR9 | Track status | Company updates status; student sees status and timeline. |
| FR10 | Save jobs | Student saves or removes favorite posts. |
| FR11 | Email notifications | On registration, new application, status change. |
| FR12 | Admin dashboard | Statistics plus management tables for users, posts, applications. |
| FR13 | Feedback messages | Success and error messages after every operation. |

### Application statuses (exact set, FR9 / S2 §2.1)
`Submitted`, `Under Review`, `Interview`, `Accepted`, `Rejected`. No other statuses. Any status may be set at any time (D-Q6, Section 8).

### Post types
`job`, `internship` (ER diagram).

### Non-functional requirements
- **Security:** `password_hash()`; prepared statements; output escaping (XSS); CSRF tokens on **all** forms; validate all inputs; secure session handling; CV uploads checked for type and size, renamed, stored **outside the public web path**.
- **Performance:** fast pages; indexes on frequently searched columns; Fetch for partial updates; **pagination for long lists**.
- **Usability:** clear navigation, consistent layout, tooltips on icons, responsive for phones, tablets and desktops, understandable feedback messages.
- **Maintainability:** MVC with separate Models, Views, Controllers; commented, organized code.
- **Compatibility:** current Chrome, Edge, Firefox.

### Site map (S2 Figure 1)
- **Public:** Home → Register; Home → Login; Home → Browse Jobs/Internships (Search & Filter) → Job Details → Apply for Job.
- **Student:** Student Dashboard → Saved Jobs; Profile & CV Management; My Applications & Status.
- **Company:** Company Dashboard → Company Profile; Manage Job Posts (Add/Edit/Delete); View Applicants & Update Status.
- **Admin:** Admin Dashboard → Manage Users; Manage Companies; Manage Job Posts; Manage Applications.

### Explicitly out of scope
Online interviews or video calls, payments, mobile applications, AI-based CV analysis. Do not build these or lay groundwork for them.

---

## 5. Technology stack (established by S1 and S2)

| Layer | Technology |
|---|---|
| Server language | PHP |
| Database | MySQL (phpMyAdmin for management) |
| Front-end | HTML5, CSS3 (Flexbox/Grid, media queries), vanilla JavaScript, Fetch API |
| Local environment | XAMPP (Apache + PHP + MySQL) |
| Architecture | MVC with `Models/`, `Views/`, `Controllers/` folders |
| Editor / VCS | VS Code, Git/GitHub |

Stack rules:
- **No frameworks or libraries** (Laravel, Symfony, Bootstrap, Tailwind, jQuery, React and so on) unless one is explicitly approved. Neither document mentions any; the course is about applying PHP, MVC, sessions and Fetch directly.
- **No new dependency of any kind** (Composer package, npm package, CDN script) without approval. If something seems to need one, explain the trade-off and ask.
- **Approved exception:** PHPMailer v7.2.0, copied unchanged into `lib/PHPMailer/` (no Composer), for email only (D-Q4, PHPMailer version).
- **Versions (Versions):** develop and test on the official XAMPP 8.5.13: **PHP 8.5** and **MariaDB 10.11**. The project must also run on XAMPP 8.2.12 (**PHP 8.2**, **MariaDB 10.4**), which a grader may have: use no PHP syntax or function newer than 8.2, and nothing deprecated in 8.5. XAMPP ships MariaDB, the MySQL-compatible server, which satisfies S1-DB-1. Write SQL that runs on MySQL 8.0.16 or later and MariaDB 10.4 or later; avoid engine-specific features.
- **Database access (D-Q3):** PDO only, never MySQLi. One shared connection with `ERRMODE_EXCEPTION`, `EMULATE_PREPARES = false`, `FETCH_ASSOC`, charset `utf8mb4`.
- **Encoding:** `utf8mb4` everywhere (database, tables, connection, HTML `<meta charset>`), because the UI is bilingual (D-Q24).
- **Timezone (Deadline):** `Africa/Tripoli`, set once in config and applied to both PHP (`date_default_timezone_set`) and the database connection, so "today" means the same thing in both.

---

## 6. Database design (S2 §4.2–4.4)

Normalized to 3NF. Role data is separated from `users`. Status changes are stored in a history table for the timeline. Use these table and column names exactly (snake_case).

Items marked **(+)** are approved additions to the proposal's schema; they must also appear in the report's ER diagram.

| Table | Columns |
|---|---|
| `users` | user_id PK, full_name, email UNIQUE, password_hash, role (`admin`/`company`/`student`), phone, **is_active (+)** (default 1), created_at |
| `password_recoveries` **(+)** | recovery_id PK, user_id FK→users UNIQUE, token_hash UNIQUE, requested_at |
| `companies` | company_id PK, user_id FK→users **UNIQUE (+)**, company_name, description, website, city, logo_path |
| `students` | student_id PK, user_id FK→users **UNIQUE (+)**, university, major, skills, bio |
| `cvs` | cv_id PK, student_id FK→students, file_name, stored_name, uploaded_at, is_default |
| `categories` | category_id PK, name (English), **name_ar (+)** (Arabic) |
| `jobs` | job_id PK, company_id FK→companies, category_id FK→categories, title, description, type (`job`/`internship`), location, deadline (`DATE`), status (`open`/`closed`) |
| `applications` | application_id PK, job_id FK→jobs, student_id FK→students, cv_id FK→cvs, cover_letter (plain text, optional), status, applied_at; **UNIQUE (job_id, student_id)** |
| `application_status_history` | history_id PK, application_id FK→applications, old_status (NULL for the first row), new_status, **changed_by (+)** FK→users (nullable), changed_at |
| `saved_jobs` | saved_id PK, student_id FK→students, job_id FK→jobs, saved_at; **UNIQUE (student_id, job_id) (+)** |

`jobs.location` and `companies.city` hold a key from one fixed city list kept in `config/cities.php` (D-Q23, D-Q23b, Cities file). The key is validated against that list on the server. Display names come from the lang files (`city.<key>`).

**Cities (D-Q23b):** `tripoli` Tripoli / طرابلس · `benghazi` Benghazi / بنغازي · `misrata` Misrata / مصراتة · `zawiya` Zawiya / الزاوية · `zliten` Zliten / زليتن · `khoms` Khoms / الخمس · `sirte` Sirte / سرت · `sabha` Sabha / سبها · `bayda` Bayda / البيضاء · `tobruk` Tobruk / طبرق · `derna` Derna / درنة · `gharyan` Gharyan / غريان · `remote` Remote / عن بُعد

**Categories (D-Q9):** a fixed seed list; there is no category CRUD. Information Technology / تقنية المعلومات · Engineering / الهندسة · Business & Administration / الأعمال والإدارة · Accounting & Finance / المحاسبة والمالية · Marketing & Sales / التسويق والمبيعات · Design & Media / التصميم والإعلام · Education & Training / التعليم والتدريب · Healthcare / الرعاية الصحية · Customer Service / خدمة العملاء · Other / أخرى

**Field rules (Field rules).** Enforced the same way in the schema (lengths), server validation (authoritative) and JS validation (§8). A value made only of invisible characters counts as empty (Invisible text).

| Table | Field | Rule |
|---|---|---|
| `users` | full_name | required, 2–100 characters (for a company account: the contact person's name) |
| | email | required, valid format, max 255, unique; stored lowercase so `A@x.com` and `a@x.com` are the same account |
| | phone | optional; 7–20 digits, with an optional leading `+`. Arabic digits, spaces, hyphens and hidden direction marks are cleaned first (Phone input) |
| | password | the D-Q13 policy (§9.2) |
| `companies` | company_name | required, 2–150 |
| | description | optional, max 2000 |
| | website | optional, valid `http`/`https` URL in ASCII, max 255 (Website) |
| | city | required, a key from the city list |
| | logo | optional (§9.7) |
| `students` | university | optional, max 150 |
| | major | optional, max 100 |
| | skills | optional, max 500, free text |
| | bio | optional, max 1000 |
| `jobs` | title | required, 3–150 |
| | description | required, max 5000 |
| | type, category, location, deadline | required; deadline is today or later when a post is created or edited (Deadline edits) |
| `applications` | cover_letter | optional, max 3000 |
| `cvs` | file_name | the original file name, max 255 |

**Deadline (Deadline):** `jobs.deadline` is a `DATE` and the deadline day is inclusive. A post is open through the whole deadline day and is Expired from the next day (`deadline < CURDATE()`), in the §5 timezone.

Relationships: users→companies and users→students are 1:0..1 (an admin has neither profile), and so is users→password_recoveries. companies→jobs, categories→jobs, students→cvs, students→applications, jobs→applications, cvs→applications and applications→application_status_history are 1:N. students↔jobs is M:N through `saved_jobs`, and through `applications` with the unique pair.

**Deletion rules (D-Q8: never silently erase important data).** Records with history are protected. The app checks before deleting and tells the user why it can't, and what to do instead.

| FK | ON DELETE | Effect |
|---|---|---|
| companies.user_id, students.user_id | CASCADE | The profile goes with the account, but only when nothing below blocks it. |
| password_recoveries.user_id | CASCADE | An open recovery link isn't important data. |
| jobs.company_id | RESTRICT | A company with posts can't be deleted. Suspend it instead. |
| jobs.category_id | RESTRICT | A category in use can't be deleted. |
| applications.job_id | RESTRICT | A post with applications can't be deleted. Close it instead. |
| applications.student_id | RESTRICT | A student with applications can't be deleted. Suspend instead. |
| applications.cv_id | RESTRICT | A CV attached to an application can't be deleted (row and file are kept). Unused CVs delete normally (FR5). |
| cvs.student_id | CASCADE | Unused CVs go with the student (files removed from disk too). |
| saved_jobs.student_id, saved_jobs.job_id | CASCADE | Saved posts aren't important data. |
| application_status_history.application_id | CASCADE | Only when an admin deliberately deletes an application. |
| application_status_history.changed_by | SET NULL | History survives if the user who made the change is deleted. |

Database rules:
1. The schema above is the baseline. **Do not add, rename or remove a table or column, or change a relationship, without approval.** Raise new gaps in Section 10.
2. Every FK is a real constraint with the `ON DELETE` rule in the table above.
3. Data types, lengths and the indexes needed for search (title, type, category, location, status) must be proposed and approved (Section 1) before the first schema is written.
4. Application status changes are written to `applications.status` **and** `application_status_history` in one transaction. The two must never drift apart.
5. Keep the schema file, the Models and the report's ER diagram consistent. If one changes, flag the others.
6. Seed data lives in `database/seed.sql`: the first admin account (D-Q10) and the category list above (D-Q9). The seed admin's password must be a placeholder that the README tells whoever installs the project to change. Never put a real password in the repo.
7. Indexes: in addition to PKs, FKs and the UNIQUE keys, index `jobs(status, deadline)`, `jobs(type)`, `jobs(location)`, `jobs(category_id)`, `applications(status)`. Propose the final list with the first schema. There is no index on `jobs.title`: FR7 title search uses `LIKE '%q%'` through a prepared statement, with the user's `%`, `_` and `\` escaped, so it matches any part of the title in both languages and behaves the same on MySQL and MariaDB (Title search).
8. **Files on disk (File cleanup):** a database CASCADE doesn't delete files, so the app does. The old logo file is deleted when a company uploads a new one or its account is deleted; a CV file is deleted when its CV row is deleted, including through student-account deletion. A file is deleted only after the database change has succeeded. One method in the `Upload` class does this.

---

## 7. Architecture and code conventions

### Structure
- MVC is mandatory (S1-AR-1..3). Controllers handle the request, authorization and validation, and call Models. Models hold all SQL and data logic. Views only render; they contain no SQL and no business logic beyond simple display loops and conditions.
- **Approved layout (D-Q12):** one front controller, `public/index.php`, plus a small router that maps URLs to `Controller@method`. Apache `mod_rewrite` (enabled in XAMPP) sends every request to it. Pages are not separate PHP entry files.

```
project-root/
├── public/                  # the only web-facing folder
│   ├── index.php            # front controller
│   ├── .htaccess            # rewrite all requests to index.php
│   ├── assets/{css,js,img,fonts}/
│   └── uploads/logos/       # company logos (public by design)
├── app/
│   ├── Controllers/         # S1-AR-1
│   ├── Models/              # S1-AR-1
│   ├── Views/               # S1-AR-1: layouts/, partials/, public/, auth/, student/, company/, admin/, emails/
│   ├── Core/                # Router, Database, Session, Auth, Csrf, Validator, View, Upload, Pagination, Mailer, Lang, HttpException, ErrorHandler (Errors)
│   ├── bootstrap.php        # error handling, loads config and classes, sets the timezone, configures Database (Bootstrap, Autoload, Errors)
│   └── helpers.php          # small global helpers (escape, url, flash, trans, csrfField, redirect, abort, cities, asset, formatDate) (Front-end files)
├── config/
│   ├── cities.php           # city keys (Cities file)
│   ├── config.example.php   # committed, placeholder values
│   ├── config.php           # real values, git-ignored
│   └── routes.php
├── lang/{en.php, ar.php}    # all UI strings (D-Q24)
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── timezone.sql         # Africa/Tripoli time zone data for the server (Timezone data)
├── storage/
│   ├── cvs/                 # CV files, never web-reachable
│   ├── sessions/            # session files, never web-reachable (Session lifetime)
│   └── logs/                # app.log, mail.log
├── lib/PHPMailer/           # vendored (D-Q4)
├── .htaccess                # root: send everything to public/
├── .gitignore
├── CLAUDE.md                # pointer to PROJECT_RULES.md for the coding assistant
├── GLOSSARY.md              # official domain terms
├── PROJECT_RULES.md         # this file: the source of truth for all project rules
└── README.md                # setup steps for XAMPP and graders
```
- **XAMPP caveat:** when the project sits inside `htdocs`, every folder is reachable by URL unless blocked. The root `.htaccess` must route requests into `public/`, and `app/`, `config/`, `database/`, `lang/`, `storage/` and `lib/` must each refuse direct access (`Require all denied`). In `public/uploads/` only images are served and nothing runs as a script (Blocked files). Verify this by requesting a CV URL directly; it must fail.
- Do not add folders outside this tree without approval.
- One shared layout (header, navigation, footer, flash-message area) is reused by all views (consistent layout NFR).
- Shared concerns live in one place each: DB connection, auth/role checks, CSRF, validation, output escaping, flash messages, file uploads, mail sending, pagination. Never copy-paste these into individual controllers.

### Naming
- **Database:** snake_case, as in Section 6.
- **PHP:** classes `PascalCase` (`PostController`, `Application`), methods and variables `camelCase`, constants `UPPER_SNAKE_CASE`. One class per file, file name = class name.
- **Views:** grouped by area/role folder, lowercase file names.
- **JS/CSS:** camelCase in JS; kebab-case CSS classes and file names.
- Role names and status values are defined once as constants and reused everywhere (PHP, SQL, JS). Never hard-code the strings in multiple places. They live in the model they belong to: `User` (roles), `Post` (types, open/closed), `Application` (statuses) (Constants).

### Style
- Simple and readable over clever. No overengineering: no service containers, ORMs, event buses or abstraction layers the project does not need.
- Comment the *why* where it is not obvious (Maintainability NFR requires commented code), but don't narrate trivial lines.
- No dead code, no commented-out blocks, no debug output (`var_dump`, `console.log`) left in finished work.

---

## 8. Front-end and back-end rules

- **Consistency:** every feature is implemented on both sides. A button exists only if the endpoint exists; an endpoint exists only if the feature is specified. Role checks in the UI are cosmetic; the server always enforces them.
- **Validation:** validate on the client (JS, for UX) **and** on the server (authoritative, S1-BE-3, S1-SEC-1). Server validation never relies on client validation. The JS check reads the rules from `Validator::FIELD_RULES`, and those for files from `Upload::KINDS` (JS validation). A controller defines its field list once and uses it for both `Validator::check()` and `Validator::clientRules()`; the form carries the result as JSON (Client rules). The JS check runs on submit and when a field is left, re-checks a wrong field while the user types, and may be looser than the server but never stricter (JS check). Form fields are printed by `partials/field.php`; fields that are not required are marked "(optional)", except the password confirmation (Optional fields).
- **Feedback (FR13, S1-FE-5):** every create/update/delete/apply/upload/login action shows a clear success or error message; a result that is neither, e.g. nothing had to change, shows a warning (Warnings). Use the post-redirect-get pattern for normal forms with a session flash message. Fetch endpoints return JSON with a consistent shape (success flag, message, data or errors) agreed once and reused (Section 16). Messages stay until closed or the next page, in one area that sticks to the top of the screen; Fetch messages use the same area (Flash). A refused form marks its wrong fields and shows one message at the top, the same from JS and from the server (JS check). Delete, suspend and close ask first, in our own dialog (Confirmation).
- **Fetch (S1-BE-9, FR7):** live search and filters must use Fetch; S2 also names status updates. Fetch endpoints enforce the same auth, role and CSRF checks as normal forms. Every Fetch call goes through `api.js` (Fetch failures).
- **Errors:** users see friendly messages; technical details go to logs only. Never show SQL errors, stack traces or file paths in the browser. A PHP warning or deprecation is logged and the page continues; an uncaught exception or fatal error shows the 500 page. Details go to `storage/logs/app.log`, and there is no debug switch (Errors).
- **Pagination:** all lists that can grow (posts, applicants, users, applications) are paginated.
- **Responsive (S1-FE-4):** test layouts at phone, tablet and desktop widths. On phones a table row is shown as a card, so every cell carries its label in `data-label` (Phone tables).
- **Tooltips (S1-BE-13):** every icon-only control has a tooltip and an accessible label. Icons are our own inline SVG, printed by `partials/icon.php`.
- **Navigation (S1-BE-10):** follow the site map in Section 4. Each role sees only its own menu. Page names in the UI and the report match the site map exactly ("Browse Jobs / Internships", "Saved Jobs", "Manage Job Posts", …); `GLOSSARY.md` terms govern code, comments and all other text.
- **Menus (Menus, Unbuilt pages):** an item is shown only once its controller method exists. A logged-in user also sees their `full_name` and Logout; the brand links to Home.
  - Guest: Home, Browse Jobs / Internships. Login and Register are buttons above the menu, beside the language button (Header buttons).
  - Student: Home, Browse Jobs / Internships, Student Dashboard, Saved Jobs, Profile & CV Management, My Applications & Status.
  - Company: Company Dashboard, Company Profile, Manage Job Posts, View Applicants & Update Status.
  - Admin: Admin Dashboard, Manage Users, Manage Companies, Manage Job Posts, Manage Applications.
- **Bilingual UI (D-Q24):** English and Arabic. No UI text is hard-coded in views or JS; every string comes from `lang/en.php` / `lang/ar.php` through one helper, and JS receives the strings it needs from the server. A language switcher is on every page; the choice is kept in the session and a cookie (no sensitive data). `<html lang dir>` is set per language, and CSS uses logical properties (`margin-inline-start`, `text-align: start`, etc.) so the same stylesheet works in RTL. Test every page in both languages. User-entered content (job titles, bios) is shown as entered, not translated. A first-time visitor sees **English** (D-Q26). Category names come from `categories.name` / `name_ar`; city names come from the lang files.
- **Text direction (Text direction):** user-entered text is printed with `dir="auto"`; emails, phones, websites and passwords with `dir="ltr"`.
- **Dates (Dates):** `25/11/2026`, with `14:30` added where the time matters, and digits 0–9 in both languages, through `formatDate()`.
- **Badges (Badges):** Submitted and Closed grey, Under Review blue, Interview amber, Accepted and Open green, Rejected and Suspended red; always with the word.
- **Application statuses (D-Q6):** a company (for its own posts) or the admin may set an application to any of the five statuses at any time, including changing an Accepted or Rejected one. Setting the same status again is ignored. Every real change writes one history row and triggers the FR11 email.
- **Applying (D-Q17):** a student can apply only if the post's status is `open` **and** its deadline has not passed. Check this on the server at submit time, not just in the UI.
- **Closed and expired posts (D-Q27):** a post is treated as closed when its status is `closed` **or** its deadline has passed **or** its company's account is suspended (Suspended company); none of these changes `jobs.status`. Such posts are hidden from public browse and search, and can't be applied to. They stay visible, marked "Closed", to their company, the admin, and students who saved or applied to them. Opening the post details page directly shows it to anyone, marked "Closed", with no Apply button and no Save button (Post details); if the student already saved it, an Unsave button stays (Save Closed). The save API rejects such posts with `422`. This one "is closed" check lives in the `Post` model and is reused everywhere.
- **Suspended company (Suspended company):** while a company's user account is suspended, all its posts behave as Closed (above). Activating the account brings them back as they were.
- **Deadline edits (Deadline edits):** the deadline must be today or later when a post is created or edited. A company may extend the deadline of its own Expired post whose status is `open`; that is not reopening. A post with status `closed` can be reopened only by the admin (Reopen). A company may also edit its own Closed post; editing never changes the status (Edit Closed).
- **Registration forms (Registration):** minimal. Student: full name, email, phone (optional), password, confirm password; university, major, skills and bio are filled in later on the profile. Company: contact person's full name (`users.full_name`), company name, city, email, phone (optional), password, confirm password; description, website and logo come later on the profile. The user and profile rows are created in one transaction. After registering, the user is logged in and lands on their dashboard with a success message, as after a login (Register login).
- **Admin-created users (Admin users, Admin welcome):** the admin's create form shows the same fields as that role's registration form (none extra for an admin) and reuses the registration code, creating the user and profile in one transaction. A user's role can't be changed after creation; to change it, the admin creates a new account. Admin-created users get the same welcome email as self-registration; it never contains the password (§9.2), and tells them to get it from the administrator.
- **Default CV (D-Q18):** each student has at most one default CV. The first upload becomes the default automatically; choosing a new default clears the old one in the same transaction. If the default is deleted, the most recent remaining CV becomes the default.
- **Company view of applicants (D-Q21):** a company sees the full student profile (name, email, phone, university, major, skills, bio), the CV and the cover letter, but only for students who applied to its own posts. There is no browsing of all students.
- **Admin powers (D-Q10, D-Q20):** the admin can create users of any role, including other admins. Per entity (deletes follow Section 6; "moderate any post" in FR6 means edit, close or delete):
  - **Users:** add, view, edit, suspend, activate (lift a suspension), delete.
  - **Companies:** view, edit, suspend, activate and delete (the last three through the company's user account).
  - **Posts:** view, edit, close or reopen, delete.
  - **Applications:** view, change status, delete.

  Only user accounts are suspended; only posts are closed. Admin status changes go through the same code path as company changes. The admin can't suspend or delete their own account, and the last active admin can't be suspended or deleted, so nobody is locked out.
- **Suspended accounts (D-Q5):** `is_active = 0` blocks login with a clear message, and ends any existing session on its next request.
- **Password recovery (S1-BE-14, Password recovery):** a user of any role asks for a link on `/forgot-password` with their email, and chooses a new password on `/new-password`. Every valid email gets the same answer, whether or not it has an account. A link works once, for 60 minutes; a newer one replaces it, at the earliest 2 minutes after the link that is still open. A Suspended account gets no link, and suspending an account ends its open link for good (Recovery links).
- **Email (D-Q4, D-Q25, FR11):** one `Mailer` class wraps PHPMailer over SMTP; settings come from config. It sends on registration (a welcome message, no address verification), on a new application (to the company, and to the student as a confirmation, *Application confirmation*), on each status change (to the student) and when a user asks for a password recovery link (S1-BE-14). A config flag turns real sending off; then, and whenever sending fails, the message is written to `storage/logs/mail.log` instead. Missing mail settings mean sending is off (Mail settings). A mail failure never breaks or rolls back the user's action. Every email contains both languages, English first and Arabic below a separator line, with a two-language subject (e.g. "Welcome to the platform | مرحبًا بك في المنصة") (D-Q26).

---

## 9. Security rules

These are mandatory (S1 §5, S2 Security NFR). Apply them to every feature, not as a later pass.

1. **SQL:** prepared statements for every query that includes any variable. No string-concatenated SQL. Dynamic ORDER BY / column names come from a whitelist.
2. **Passwords:** `password_hash()` / `password_verify()`. Never store, log, email or put in a cookie a plain password. Strong-password policy (D-Q13), enforced server-side (and mirrored in JS) at registration, admin user creation and any password change: **at least 8 characters, with at least one uppercase letter, one lowercase letter, one digit and one special character**, and at most 72 bytes (the bcrypt limit). A special character is any punctuation or symbol; spaces and letters don't count (Special character).
3. **XSS:** escape all output with `htmlspecialchars` (ENT_QUOTES, UTF-8) via one shared helper. In JS, insert user data with `textContent`, never `innerHTML` with untrusted data.
4. **CSRF:** token on **every** state-changing form and Fetch request; verify server-side. State changes only via POST, never GET.
5. **Sessions:** regenerate the session ID on login; destroy fully on logout; HttpOnly and SameSite cookie flags; check role and ownership on every protected request. A session ends after 2 hours without a request (Session lifetime), and a new password ends the account's other sessions on their next request (Password sessions).
6. **Authorization:** check not just the role but ownership. A company may touch only its own posts and applicants; a student only their own profile, CVs, applications and saved jobs. Never trust IDs from the request without checking ownership.
7. **Uploads (D-Q14, D-Q15):** whitelist the extension **and** check the real MIME type with `finfo`; rename to a random name; reject anything else with a clear message.
   - **CVs:** PDF or DOCX, max **5 MB**, stored in `storage/cvs/` (never web-reachable), the original name kept in `file_name` for display only.
   - **Logos:** JPG, PNG or WEBP, max **2 MB**, must pass `getimagesize()`, stored in `public/uploads/logos/`.
   - **CV downloads (D-Q16):** only through a controller that streams the file after checking that the requester is the CV's owner, a company with an application from that student using that CV on one of its posts, or an admin. Nobody else, including guests.
8. **Cookies:** never contain passwords or sensitive data (S1-BE-5). The language cookie is fine.
9. **Secrets:** DB credentials, SMTP credentials and similar live in `config/config.php`, which is git-ignored; `config/config.example.php` holds placeholders. Never print, commit or paste real secrets.
10. **Suspended users** (`is_active = 0`) can't log in or keep using an existing session.
11. **Pagination:** page size **10** for all paginated lists (D-Q15), defined once as a constant.

---

## 10. Open questions

Not resolved. Never decide these silently: either member may decide one (Section 1), and an AI assistant asks the member it is working with, **one question at a time**, starting with whichever the current task depends on. When decided, move the decision into Section 11 with the deciding member's name and delete the question here.

- **Q28 — SMTP account.** Which SMTP account sends the emails? Needed only when email is implemented; until then mail goes to the log. Recommendation (not yet approved): a new Gmail account created for the project, with an app password, not a personal account.
- **Q29 — Supervisor confirmation.** Results of asking the supervisor about D-Q1 and D-Q2, once the team has asked.

---

## 11. Decisions Log

Record each decision once a team member explicitly approves it (Section 1). **By** names who decided: `Abdalmalek`, `Jehad`, or `Both` for a decision made together; every row before Self-merge is `Both`. A recommendation nobody has approved does not go here. "Recommended" means the deciding member accepted the recommendation recorded in the section shown. A replaced decision stays in the log, marked *(superseded by <Ref>, <date>)*, and a new row states the rule now in effect.

| Date | Ref | By | Decision |
|---|---|---|---|
| 2026-11-22 | D-Q1 | Both | Admin "products" = job posts, "orders" = applications. Team will confirm with the supervisor. (§3) |
| 2026-11-22 | D-Q2 | Both | Purchase tracking is not applicable; the application status timeline is the equivalent. Team will confirm with the supervisor. (§3) |
| 2026-11-22 | D-Q3 | Both | PDO. (§5) |
| 2026-11-22 | D-Q4 | Both | Recommended: PHPMailer vendored without Composer, SMTP, with a log-to-file fallback. (§5, §8) |
| 2026-11-22 | D-Q5 | Both | `users.is_active` column; suspended users can't log in. (§6, §8) |
| 2026-11-22 | D-Q6 | Both | Any status can be set at any time by the company or admin; every change is logged. No student withdrawal (not in scope). (§8) |
| 2026-11-22 | D-Q7 | Both | First history row `NULL → Submitted` is written on apply; `changed_by` column added. (§6) |
| 2026-11-22 | D-Q8 | Both | Recommended: protect data with RESTRICT; suspend or close instead of delete. (§6) |
| 2026-11-22 | D-Q10 | Both | First admin is seeded; admin can create users of any role, including admins. (§6, §8) |
| 2026-11-22 | D-Q11 | Both | Latest official XAMPP (8.2.12): PHP 8.2, MariaDB 10.4. (§5) *(superseded by Versions, 2026-11-25)* |
| 2026-11-22 | D-Q12 | Both | Recommended: front controller and the folder tree in §7. |
| 2026-11-22 | D-Q13 | Both | Recommended password policy. (§9) |
| 2026-11-22 | D-Q14 | Both | Recommended logo rules. (§9) |
| 2026-11-22 | D-Q15 | Both | CV max 5 MB, logo max 2 MB, page size 10. (§9) |
| 2026-11-22 | D-Q16 | Both | CVs downloadable only by the owner, a company the student applied to with that CV, and the admin; not public, not guests. (§9) Wording confirmed 2026-11-23. |
| 2026-11-22 | D-Q17 | Both | `jobs.status` is `open`/`closed`; students can't apply to closed or expired posts. (§6, §8) |
| 2026-11-22 | D-Q18 | Both | One default CV per student; rules in §8. |
| 2026-11-22 | D-Q19 | Both | UNIQUE (student_id, job_id) on `saved_jobs`. (§6) |
| 2026-11-22 | D-Q20 | Both | Admin has full control over companies and applications. (§8) |
| 2026-11-22 | D-Q21 | Both | Companies see the full profile of their own applicants. (§8) |
| 2026-11-22 | D-Q22 | Both | Cover letter is optional plain text. (§6) |
| 2026-11-22 | D-Q23 | Both | Location is a fixed list (contents in D-Q23b). (§6) |
| 2026-11-22 | D-Q24 | Both | Bilingual UI: English and Arabic, with RTL. (§8) |
| 2026-11-22 | D-Q25 | Both | Registration email is a welcome message; no address verification for now. (§8) |
| 2026-11-22 | Rule | Both | Admin can't suspend or delete themselves or the last active admin (lock-out safety, part of the D-Q8 recommendation). (§8) |
| 2026-11-23 | Review | Both | The rules were checked against S1 and S2. S1-BE-5 reworded to "use cookies"; admin powers listed per entity; UNIQUE on `companies.user_id` / `students.user_id` marked (+). The other additions (`is_active`, `changed_by`, `saved_jobs` UNIQUE, PHPMailer, fixed city list, admin-creates-admins, lock-out rule) and the bilingual UI (D-Q24) are kept. (§2, §6, §8) |
| 2026-11-23 | D-Q9 | Both | Fixed list of 10 seeded categories, no CRUD; Arabic names stored in `categories.name_ar` (+). (§6) |
| 2026-11-23 | D-Q23b | Both | 12 Libyan cities plus Remote; keys in config, display names in the lang files. (§6) |
| 2026-11-23 | D-Q26 | Both | English is the default language. Emails contain both languages, English first, with a two-language subject. (§8) |
| 2026-11-23 | D-Q27 | Both | Closed and expired posts are hidden from public browse and search, still visible to their company, the admin, and students who saved or applied to them; a passed deadline counts as closed without changing `jobs.status`. (§8) |
| 2026-11-23 | Terms | Both | `GLOSSARY.md` holds the official terms. Page names follow the S2 site map. (§1, §8) |
| 2026-11-23 | Rules files | Both | `PROJECT_RULES.md` is the single source of truth. `CLAUDE.md` only points to it and holds no rules of its own. Both are committed. (§7) |
| 2026-11-23 | Approval | Both | "The team approves" means both members; every change to this file goes through a pull request reviewed by the other member. (§15) *(superseded by Self-merge, 2026-11-23)* |
| 2026-11-23 | Repo | Both | Private repository on GitHub Free under the owner's account, no licence; branch rules are kept by agreement. Project folder `C:\xampp\htdocs\job-internship-platform` on both machines. (§15) *(superseded by Organization, 2026-11-23)* |
| 2026-11-23 | Branches | Both | Permanent `main` (production) and `dev` (integration, default branch); feature branches from `dev`; no direct pushes to either. (§15) |
| 2026-11-23 | Merging | Both | Squash merge into `dev`, merge commit into `main`; rebase merging off; merged branches deleted automatically. (§15) |
| 2026-11-23 | Releases | Both | `v0.1`, `v0.9`, `v1.0`, each after the §13 checklist passes on `dev`. (§15) |
| 2026-11-23 | Attribution | Both | No AI-tool attribution anywhere; commits use each member's GitHub no-reply email. (§15) *(email part superseded by Commit email, 2026-11-23)* |
| 2026-11-23 | Tracking | Both | One issue per work item, labels, milestones matching releases, and a project board. (§15) |
| 2026-11-23 | Work split | Both | Abdalmalek: foundation core and the public + Student area. Jehad: database, auth and the Company + Admin area. (§15) |
| 2026-11-23 | Privacy | Both | The repository holds no student IDs, full legal names, supervisor name, institution or course details; the team is listed as "Abdalmalek Marsoka, Jehad Al-Fantazi". To remove them from history, the initial commit was amended and force-pushed once, before anyone cloned the repository; a one-time exception to the no-direct-push rule. (§15) |
| 2026-11-23 | Self-merge | Both | Both members have equal authority; neither has a veto. Approval is an explicit decision by any one member, recorded with that member's name. Either member may decide or change anything alone, including this file and the other member's decisions, and merges their own pull requests. Reviews are optional and advisory; the author never has to wait for one. The author runs the §13 checks before merging and states in the PR what was tested. A PR that adds, changes or replaces a decision tags the other member, for awareness only. When two decisions conflict, the one merged most recently is in effect. Agreed by both members under the previous Approval rule. (§1, §10, §12, §15) |
| 2026-11-23 | Organization | Both | The repository and the project board belong to the GitHub Free organization `cet-team1`, with both members as Owners. Neither Owner removes or demotes the other, changes the other's access, or deletes the organization or the repository. Private repository, no licence; branch protection isn't available for private repositories on Free, so the branch rules are kept by agreement. Project folder `C:\xampp\htdocs\job-internship-platform` on both machines. (§1, §15) *(visibility and branch protection part superseded by Visibility, 2027-01-01)* |
| 2026-11-23 | Contracts | Abdalmalek | URL rules, route table, JSON format, Fetch use, access failures, translation keys and controller list are fixed in §16. In code and URLs the concept is **Post** (`PostController`, `/posts`); the `jobs` table name stays inside the model; page names still follow the site map. (§7, §16) |
| 2026-11-23 | D-Q5b | Abdalmalek | The admin can lift a suspension (`activate`). Companies are suspended, activated and deleted through their user account. (§8, §16) |
| 2026-11-23 | Reopen | Abdalmalek | Only the admin can reopen a Closed post; a company can close its own post but not reopen it. (§8, §16) |
| 2026-11-23 | Passwords | Abdalmalek | No self-service password change or reset (not in S2). The admin can set a new password when editing a user, under the D-Q13 policy. (§9, §16) *(the part that rules out a self-service reset superseded by Password recovery, 2027-01-01)* |
| 2026-11-23 | Login landing | Abdalmalek | After login, every role lands on its own dashboard (FR2); there is no return to the previous page. (§16) |
| 2026-11-23 | Commit email | Abdalmalek | Commits may use any email address; the GitHub no-reply email is no longer required. Commits are still authored only by the team members, with no AI-tool attribution. (§15) |
| 2026-11-24 | Review 2 | Jehad | The rules and the issue list were checked against each other. Kept as they are: *Reopen* (only the admin reopens; issue #18 corrected), *Self-merge* (the issue list corrected), *Organization* (issue-list links moved to `cet-team1`), *Commit email* (issue-list step removed). |
| 2026-11-24 | Role checks | Jehad | Each route in `config/routes.php` declares who may call it; the router enforces it for every route through `Auth`. Replaces the per-prefix check. (§16) |
| 2026-11-24 | Deadline | Jehad | `jobs.deadline` is a `DATE`, the deadline day inclusive; timezone `Africa/Tripoli` for PHP and the database. (§5, §6) |
| 2026-11-24 | Field rules | Jehad | Required/optional fields, lengths and formats as in the §6 table; emails stored lowercase. (§6) |
| 2026-11-24 | Title search | Jehad | FR7 title search uses `LIKE '%q%'` with escaping; no index on `jobs.title`. (§6) |
| 2026-11-24 | Registration | Jehad | Minimal registration forms; for a company, `users.full_name` is the contact person. (§8) |
| 2026-11-24 | Admin users | Jehad | The admin's create form uses the registration fields of the chosen role and creates the profile in the same transaction; a role can't be changed after creation. (§8) |
| 2026-11-24 | Admin welcome | Jehad | Admin-created users get the welcome email, without the password. (§8) |
| 2026-11-24 | Deadline edits | Jehad | A deadline must be today or later on create and edit; a company may extend the deadline of its own Expired `open` post; only the admin reopens a `closed` post. (§6, §8) |
| 2026-11-24 | Suspended company | Jehad | A Suspended company's posts behave as Closed until its account is activated; no database change. (§8) |
| 2026-11-24 | File cleanup | Jehad | Old logos and deleted CVs are removed from disk after the database change succeeds. (§6) |
| 2026-11-24 | Pages | Jehad | Home (Abdalmalek, #33), Student dashboard (Abdalmalek, #16), Company dashboard (Jehad, #19), 403/404/500 pages (Abdalmalek, #5); content as in §16. (§15, §16) |
| 2026-11-24 | Shared code | Jehad | `Auth` belongs to Jehad (#9); `Upload` and `Pagination` belong to Abdalmalek (#6); all three in v0.1. (§15) *(Auth part superseded by Auth start, 2026-11-25)* |
| 2026-11-24 | Application issue | Jehad | A new v0.1 issue, #34 (Both): agree on the Application model's methods and record them in §16. (§15) |
| 2026-11-24 | Save Closed | Jehad | Closed and Expired posts show no Save button (Unsave stays if already saved); the save API returns `422` for them. (§8) |
| 2026-11-24 | Merge note | Jehad | PR #35 was merged into `dev` with a merge commit by mistake instead of a squash merge. The history is left as it is, because rewriting `dev` would need a force-push; squash merging into `dev` stays the rule (*Merging*). (§15) |
| 2026-11-24 | Phone | Jehad | `users.phone` holds 7–20 digits with an optional leading `+`, so up to 21 characters (`VARCHAR(21)`). The schema, the PHP validator and the JS validator use the same rule. Replaces "7–20 characters" in the *Field rules*. (§6) |
| 2026-11-24 | Schema | Jehad | Database `job_internship_platform`, InnoDB, `utf8mb4_unicode_ci` on the database and each table; `INT UNSIGNED` keys; `VARCHAR(n)` per the field rules; fixed values as `VARCHAR` with binary `CHECK`; flags as `TINYINT` with `CHECK`; `DATETIME` timestamps; 12 FKs, 5 UNIQUE keys and 12 indexes as in `database/schema.sql`; MySQL 8.0.16 or later. (§6) *(one table with an FK and two UNIQUE keys added by Recovery links, 2027-01-01)* |
| 2026-11-24 | Bootstrap | Jehad | `app/bootstrap.php` loads `config/config.php` (an associative array), sets the PHP timezone and passes the database settings to `Database`; every entry point (`public/index.php`, #5) requires it first. `Database` is a singleton that sets the named timezone on its connection. Added to the §7 tree. (§5, §7) |
| 2026-11-24 | Timezone data | Jehad | The named zone `Africa/Tripoli` stays; no fixed UTC offset. XAMPP's MySQL starts with empty time zone tables, so `database/timezone.sql` loads the `Africa/Tripoli` entry into the server's `mysql` time zone tables (IANA 2026f data, identical to PHP's). It replaces only that entry and can be run again. `mysql_tzinfo_to_sql` / `mariadb-tzinfo-to-sql` are not used: with current IANA files they record the zone as UTC+0. README.md has the setup steps and the check query. Added to the §7 tree. (§5, §7) |
| 2026-11-25 | Versions | Abdalmalek | Develop and test on the official XAMPP 8.5.13 (PHP 8.5, MariaDB 10.11), which both members use. The project must also run on XAMPP 8.2.12 (PHP 8.2, MariaDB 10.4), checked by a clean install before submission (#27), and the SQL on MySQL 8.0.16 or later. Replaces D-Q11. (§5) |
| 2026-11-25 | Autoload | Abdalmalek | `app/bootstrap.php` loads class files on first use with PHP's built-in `spl_autoload_register`, from `app/Core`, `app/Controllers` and `app/Models`; there is no list of `require` lines. Extends *Bootstrap*. (§7) |
| 2026-11-25 | Cities file | Abdalmalek | The city keys (D-Q23b) are in the committed file `config/cities.php`. Added to the §7 tree. (§6, §7) |
| 2026-11-25 | Special character | Abdalmalek | In the D-Q13 password policy a special character is any punctuation or symbol; spaces and letters (accented or Arabic) don't count, but are allowed. (§9) |
| 2026-11-25 | JS validation | Abdalmalek | The JavaScript validation is written in #7 and reads the rules from `Validator::FIELD_RULES`, and those for files from `Upload::KINDS`, so each rule is written once. (§8) |
| 2026-11-25 | Phone input | Abdalmalek | Before the *Phone* rule is checked, Arabic digits become 0–9 and spaces, hyphens and hidden direction marks are removed, so the stored value always has the approved format. Passwords are never converted. (§6) |
| 2026-11-25 | Arabic terms | Abdalmalek | `GLOSSARY.md` also holds the official Arabic word for each term; the lang files use these words. (§1) |
| 2026-11-25 | Session lifetime | Abdalmalek | A session ends after 2 hours without a request: `Session` keeps the time of the last request and checks it, because PHP removes old sessions only now and then. Session files are in their own folder, `storage/sessions/`, so other PHP apps on the same server can't delete them early. Added to the §7 tree. (§7, §9) |
| 2026-11-25 | Invisible text | Abdalmalek | A value made only of invisible characters counts as empty; invisible characters at the start and end are removed. Characters that force the text direction are removed from single-line fields and refused in uploaded file names, as are control characters. Passwords are never changed. (§6) |
| 2026-11-25 | Website | Abdalmalek | `companies.website` stays plain ASCII: an address with Arabic letters is refused; its encoded form (`https://xn--…`, `%D9%88…`) is accepted. (§6) |
| 2026-11-25 | Constants | Abdalmalek | Constants live in the model they belong to: `User` (roles), `Post` (types, open/closed), `Application` (statuses). `User` starts in #5 with the roles, which the routes need, and continues in #9. (§7) |
| 2026-11-25 | Auth start | Abdalmalek | `Auth` starts in #5 with what the router needs: the current user, read from the database on every request, the route access check, and ending the session of a Suspended or deleted user. #9 adds login, logout, the ownership helpers and the password check. (§15) |
| 2026-11-25 | Routes file | Abdalmalek | `config/routes.php` holds the full §16 table from the start, so all access rules are in one place. A route whose controller isn't built yet is a 404 and writes a log line. (§16) |
| 2026-11-25 | Errors | Abdalmalek | `abort(status)` throws `HttpException`; `ErrorHandler` catches it and shows the error page, or JSON under `/api`. Both classes are added to `app/Core`. Warnings and deprecations are logged and the page continues; exceptions and fatal errors show the 500 page; no debug switch. (§7, §8, §16) |
| 2026-11-25 | Guest routes | Abdalmalek | A logged-in user who opens a `guest` route is redirected to their own dashboard, without a message. (§16) |
| 2026-11-25 | Form checks | Abdalmalek | The router checks every `POST` in the order access, size, CSRF. On HTML pages an invalid token shows a 403 page that says the form has expired, and a request above `post_max_size` a 413 page; under `/api` they are `403` and `422`. (§16) |
| 2026-11-25 | Wrong method | Abdalmalek | A known URL with another method is a 404; `HEAD` counts as `GET`. (§16) |
| 2026-11-25 | Suspended session | Abdalmalek | A Suspended user's open session ends on any URL, public pages included, with a redirect to `/login` (`401` under `/api`). A deleted user's session ends too; public pages then load as a guest. (§16) |
| 2026-11-25 | Blocked files | Abdalmalek | `lang/` also refuses direct access; in `public/uploads/` only images are served and nothing runs as a script; without `mod_rewrite` the whole site fails instead of exposing files. Blocked files show Apache's own 403 page. (§7, §16) |
| 2026-11-25 | Shared pieces | Abdalmalek | Issue #7 also holds the pieces both areas share, so nobody builds a second version: the form field and pagination partials, base CSS, icons and tooltips, `api.js` and the confirmation dialog. (§7, §8) |
| 2026-11-25 | Confirmation | Abdalmalek | Delete, suspend and close ask first, in our own `<dialog>`, because `confirm()` speaks the browser's language. Activate, reopen and logout don't ask; without JS the form is sent directly. Not in S1/S2; added for S1-FE-6. (§8) |
| 2026-11-25 | Menus | Abdalmalek | One two-row header for everyone, menu items per role as in §8. Below about 1100 px the menu collapses behind a button; without JS it stays open. Company and admin can open `/` and `/posts`, but their menu doesn't list them. (§8) *(header of logged-in users superseded by Side menu, 2026-11-27; Login and Register of the guest menu superseded by Header buttons, 2027-01-01)* |
| 2026-11-25 | Unbuilt pages | Abdalmalek | The full menu is written in #7, and an item, the brand link and "Back to Home" are shown as links only once the controller method of their page exists. The check is removed when all pages exist. (§8) |
| 2026-11-25 | Page names | Abdalmalek | The official Arabic page names are the `nav.*` strings in `lang/ar.php`. Page names follow the site map, so "Saved Jobs" and "Manage Job Posts" keep وظائف. (§8) |
| 2026-11-25 | Look | Abdalmalek | Blue on white and light grey, light mode only, system fonts, colours as CSS variables, text contrast WCAG AA. (§8) *(system fonts superseded by Fonts, 2026-11-27)* |
| 2026-11-25 | Brand | Abdalmalek | The full app name everywhere, with our own briefcase icon, which is also the favicon. The footer shows the app name and the year only. (§8) *(icon look extended by Brand tile, 2026-11-27)* |
| 2026-11-25 | Flash | Abdalmalek | Messages stay until closed or the next page, in an area that sticks to the top, with a close button; types success and error only. (§8) *(look extended by Flash style, 2026-11-27; types extended by Warnings, 2027-01-01)* |
| 2026-11-25 | Language switch | Abdalmalek | One button that names the other language. It returns to the same page and query, only inside the app; from the answer to a `POST` whose URL has no page of its own to the dashboard or Home. Typed values are lost, there is no success message, and an unknown language is ignored. (§16) |
| 2026-11-25 | JS check | Abdalmalek | On submit and when a field is left; a wrong field is re-checked while typing. A refused submit focuses the first wrong field and shows one message at the top, the same as the server's. The JS may be looser than the server, never stricter; for files it checks extension and size only; "today" comes from the server. (§8) |
| 2026-11-25 | Client rules | Abdalmalek | `Validator::clientRules()` turns the controller's field list into JSON on the form, so each rule stays written once. Forms without rules aren't checked. (§8) |
| 2026-11-25 | Fetch failures | Abdalmalek | `api.js` shows the server's message for every status and never redirects; one general message without a connection or JSON; the control is disabled while the request runs. (§16) |
| 2026-11-25 | Phone tables | Abdalmalek | On phones each table row is shown as a card with its labels. (§8) |
| 2026-11-25 | Badges | Abdalmalek | Badge colours as in §8; the word is always shown. (§8) |
| 2026-11-25 | Dates | Abdalmalek | `25/11/2026`, time as `14:30`, digits 0–9 in both languages, through `formatDate()`. Date inputs follow the visitor's browser. (§8) |
| 2026-11-25 | Text direction | Abdalmalek | `dir="auto"` on user-entered text, `dir="ltr"` on emails, phones, websites and passwords. (§8) |
| 2026-11-25 | Optional fields | Abdalmalek | Fields that are not required are marked "(optional)" / "(اختياري)", read from their rule, except the password confirmation. The password policy is always shown below the password field. (§8) |
| 2026-11-25 | Front-end files | Abdalmalek | Helpers `asset()` (with the file's modified time, so a changed file is never served from cache) and `formatDate()`. `assets/css/style.css`, `assets/js/{app,api,validation}.js`, `Views/partials/{header,footer,flash,field,pagination,icon}.php`. A page names its scripts and JS strings in `scripts` and `jsStrings`. (§7, §16) *(extended by Redesign, 2026-11-27: `assets/fonts/`, `partials/{header-tools,home-band}.php`, and the icons cap, calendar, tag, pin, file, search and plus)* |
| 2026-11-25 | Ownership helpers | Jehad | For ownership checks, `Auth` provides the logged-in user's identity, role and role-specific profile ID: `Auth::id()` (`users.user_id`), `Auth::role()` (a `User::ROLE_*` value), `Auth::studentId()` (`students.student_id`) and `Auth::companyId()` (`companies.company_id`). Each returns `null` for a guest, and the profile IDs are also `null` for other roles. Controllers compare them with a row's `student_id` or `company_id` and call `abort(403)` when they differ; the SQL stays in the `Student` and `Company` models. Completes the *Auth start* part left to #9. (§9.6, §15) |
| 2026-11-26 | Application model | Abdalmalek | The `Application` model's methods, return values and transaction rules as listed in §16 (#34). Controllers run the checks and send the emails; the model owns both application tables. Rows show a Closed post through a SQL fragment from `Post`. Each paged list is one model method that returns the items and a `Pagination`, in every model. The Timeline is shown to the student only. (§6, §8, §16) |
| 2026-11-26 | Post search | Abdalmalek | `Post::search(array $filters, mixed $page)` serves both `/posts` and `/api/posts/search`: filters `q`, `type`, `category_id`, `location` (checked by the controller, `null` = no filter), posts that are not Closed, newest first by `job_id`, items + `Pagination`. `Post::closedSql()` is the D-Q27 check. Category names come in both languages, and the view picks one. (§16) |
| 2026-11-26 | Post details | Abdalmalek | Anyone who opens `/posts/{id}` of a Closed or Expired post (or one of a Suspended company) sees it, marked with the grey Closed badge and "This post is closed and no longer accepts applications.", without Apply; browse and search still hide it. An Open post has the green Open badge. The page shows the post's fields and the company name only, with no back link; the description is escaped plain text with its line breaks kept. The actions are one row in the header, under the badge. A guest sees "Log in to apply" once `/login` exists; a company or the admin sees no buttons and no Edit link. The student's Apply / already-applied (`hasApplied`) comes with #14, and Save / Unsave (*Save Closed*) with #15. `Post::findById()` as in §16. (§8, §16) |
| 2026-11-26 | Home page | Abdalmalek | Home (#33) shows the 6 newest Open posts, the same posts and order as Browse (not Closed, `job_id DESC`) for every visitor, through `Post::latest()` as in §16, as the same cards as Browse without a badge: Home reuses `PostController::present()` and the `post-card` partial, whose optional `headingLevel` (default 2) is 3 under the "Newest posts" heading. The intro is one white panel with a heading, one sentence and a row of buttons: Browse Jobs / Internships for everyone, Register and Login for guests only, each once its page exists. Under "Newest posts" an empty list shows "There are no open posts at the moment." The page title is "Home". **Open** is added to `GLOSSARY.md`. (§8, §16) *(the white panel superseded by Home band, 2026-11-27; the page extended by Home hero, Home search and Home sections, 2026-12-15; Register and Login in the intro superseded by Header buttons, 2027-01-01)* |
| 2026-11-26 | Password hashing | Jehad | Every password hash uses `User::PASSWORD_ALGO` (bcrypt) and `User::PASSWORD_OPTIONS` (cost 12), not PHP's defaults, which differ between PHP 8.2 and 8.4+; `Auth::DUMMY_HASH` and the seed admin use the same. (§9.2) |
| 2026-11-26 | Register login | Jehad | A new student or company is logged in right after registering and lands on their dashboard with a success message, through the same `Auth::login()` as a login (FR1, FR2), which becomes public for this. (§8) |
| 2026-11-26 | Edit Closed | Jehad | A company may edit any of its own posts, Closed and Expired ones included. Editing never changes `jobs.status`, so it never reopens a post; the deadline must still be today or later (*Deadline edits*). (§8) |
| 2026-11-26 | Post methods | Jehad | The `Post` methods for creating, editing, closing, deleting and listing a company's posts are as listed in §16. Company (#18) and admin (#23) post management both use them; #23 adds only `reopen()` and its own listing method, and never repeats the close or delete logic. #18 creates `app/Models/Application.php` with the `STATUS_*` constants, `STATUSES` and `existsForPost()`; the §16 wording becomes "(#14, #18 or #19)". (§16) |
| 2026-11-26 | Emails | Jehad | #20 builds all four emails (welcome, admin-created welcome, new application, status change) and their `Mailer` methods as listed in §16, and sends the registration welcome email. #14, #19 and #22 each add only the call. (§8, §16) *(a fifth email added by Application confirmation and a sixth by Password recovery, 2027-01-01)* |
| 2026-11-26 | Email format | Jehad | HTML with a plain-text copy, both from the same translated content, one template per email in `app/Views/emails/`: English first (`dir="ltr"`), a separator, then Arabic (`dir="rtl"`). User content is escaped in the HTML; links are clickable in the HTML and plain addresses in the text. `mail.log` stores the plain-text copy. (§8) |
| 2026-11-26 | Mail settings | Jehad | A missing `mail` section, a missing `enabled` or `enabled => false` mean log-only, with no mail settings required, so existing installs keep working. With `enabled => true`, every SMTP setting is checked at startup and an error names the setting. Only `tls` or `ssl` encryption; a 10-second timeout. The SMTP password never appears in an error or a log. Q28 stays open. (§8, §9.9) |
| 2026-11-26 | PHPMailer version | Jehad | PHPMailer v7.2.0: `PHPMailer.php`, `SMTP.php`, `Exception.php`, `LICENSE` and `VERSION`, copied unchanged from the tag and checked against it. (§5) |
| 2026-11-27 | Saved Jobs | Abdalmalek | FR10 (#15). Save and Unsave are text buttons on post details and Unsave on each card of the Saved Jobs page; Browse and Home cards have none. They are printed hidden and `save.js` shows them, so there is no button without JavaScript. On post details the button turns into the other one; Unsave of a Closed post, or a `422` on Save, removes it (*Save Closed*). Unsave asks no confirmation. Saving twice and unsaving an unsaved post both succeed; an unknown post is `404`. The Saved Jobs page shows the student's saved posts, Closed ones too, newest saved first, as Browse cards with the Open or Closed badge and "Saved on" the date, under a count line. Unsave removes the card and lowers the count; the empty texts are "You have not saved any posts yet." (with Browse Jobs / Internships) and, for a page with no cards left while others remain, "There are no saved posts on this page." `SavedPost` model as listed in §16. (§8, §16) |
| 2026-11-27 | My Applications | Abdalmalek | FR9 (#16). My Applications & Status is a table (Post, Company, Type, Applied on, Status; cards on phones), newest first, 10 per page; the title opens the student's application page, and a Closed post has a grey Closed badge next to its title, apart from the status badge (D-Q27). The application page shows the post title and company, the status badge (and Closed), the type, the date and time applied, the CV as a download link (D-Q16), a View post link, the cover letter or "No cover letter.", and the Timeline: one step per history row, oldest first, as the new status's badge with the date and time, without who made the change. No withdraw (D-Q6) and no back link. The Student dashboard shows six count tiles (the five statuses, with their badge colour as a top border, and Saved Jobs; not links), the 5 latest applications in the same table with View all, and Quick links to the student's pages. Empty texts: "You have not applied to any posts yet." (with Browse Jobs / Internships on My Applications) and "There are no applications on this page." `countByStatus()` is written in full, for #19 and #21 too; `SavedPost::countForStudent()` as in §16. (§8, §16) |
| 2026-11-27 | View Applicants | Abdalmalek | FR9 (#19), taken over from Jehad by agreement. The status is changed only on the applicant page (`/company/applicants/{id}`), with a select and an Update status button sent through Fetch; the form is printed hidden and `status.js` shows it, and it asks no confirmation. View Applicants is a table (Applicant, Email, Post with a Closed badge, Applied on, Status), newest first, 10 per page, with a GET post filter ("All posts" and each of the company's posts, Closed ones too) and a "View applicants" link per row of Manage Job Posts. The applicant page shows the student's name, the post, the status badge, Applied on, the CV, contact (email and phone links), university, major, skills, About, and the cover letter; an empty field shows "Not provided"; no Timeline. `updateStatus()` serves the company and the admin now (#23 adds only the admin's page). The Company dashboard shows tiles for Open posts, Closed posts (Expired included) and the five statuses, the 5 latest applicants with View all, and Quick links. Strings used by several areas moved to `common.*`. (§8, §16) |
| 2026-11-27 | Company Profile | Abdalmalek | FR4 (#17), taken over from Jehad by agreement. Company Profile is one form, in two groups: Company (company name, city, website, description, logo) and Contact person (full name, phone); the email is not edited or shown. A new logo is optional: an empty file field keeps the current one, and there is no removal, only replacement. A wrong field or logo refuses the whole form and saves nothing. The new logo is stored first, the `users` and `companies` rows are updated in one transaction, and the old file is deleted after it (*File cleanup*); if the database change fails, the new file is deleted. `companies.logo_path` holds only the stored name. The logo is shown only on Company Profile (and the admin's company page, #22), at most 96 px, with "{company} logo" as its text or "No logo yet."; post details and the cards keep the company name only (*Post details*, *Home page*). `Company` model as listed in §16, for #22 too. **Contact person** is added to `GLOSSARY.md`. (§8, §16) |
| 2026-11-27 | Manage Users | Abdalmalek | FR3 (#22), taken over from Jehad by agreement. Manage Users is a table (Name, with the company name under it for a company account; Email; Role; Status; Created on), newest first, 10 per page, with a GET role filter and no search; the name opens the user page. Status is a green **Active** or red Suspended badge. Add user (a button above the list) is a choice of Student, Company or Admin, then `?role=` shows that role's fields from `AuthController::REGISTER_FIELDS` (an admin has a student's fields), created through `AuthController::createAccount()`, the code registration uses; an unknown role shows the choice again. After creating, the admin lands on the new user's page and `Mailer::welcome(…, true)` is sent. The user page shows the role, status, email and Created on; a student's profile read only; a "View company" link for a company; and the edit form: full name, email (lowercase, unique) and phone, and an optional new password with its confirmation (empty keeps the current one). Open sessions stay after a new password; the admin suspends an account that must be stopped at once. Suspend, Activate and Delete are buttons on the user page and the company page only, never in list rows; Suspend and Delete ask first (*Confirmation*). On the admin's own account they are hidden behind "You can't suspend or delete your own account.", and the server refuses them too. A hidden `from=company` on the company page brings the admin back there, or to Manage Companies after a delete; anything else returns to the user page or Manage Users. Suspending or activating twice succeeds and changes nothing. Suspending affects only login and sessions (D-Q5) and a company's posts (*Suspended company*); applications stay visible and their status can still change. Suspending or deleting an admin locks the active admins and counts them again in the same transaction, so two admins suspending each other at once never leave none. Delete is refused for a student with applications and a company with any post, Closed ones too ("… so the account can't be deleted. Suspend it instead."); otherwise the profile, unused CVs and Saved Jobs go (CASCADE) and the CV and logo files are deleted after the commit (*File cleanup*). `User` methods as listed in §16. **User** and **Active** are added to `GLOSSARY.md`. (§8, §16) *("Open sessions stay after a new password" superseded by Password sessions, 2027-01-01)* |
| 2026-11-27 | Manage Companies | Abdalmalek | FR3 (#22). Manage Companies is a table (Company, City, Contact person, Email, Posts, Status), newest first, 10 per page, without a filter; companies are added as users. The company page (`/admin/companies/{id}`, the `company_id`) shows the email, the status badge, a "View account" link, the account buttons of *Manage Users*, and the Company Profile form, logo included (`partials/company-form`), saved through `CompanyController::saveProfile()`, the code Company Profile uses. `Company` and `Post` methods as listed in §16. (§8, §16) |
| 2026-11-27 | Admin dashboard | Jehad | FR12 (#21). The Admin Dashboard shows counts and Quick links only, with no list of records. Three sections of tiles (not links), each starting with its total: Users (All users, admins included; Students; Companies; Admins; Suspended, of any role), Posts (All posts; Open; Closed, through the one D-Q27 check, so Expired posts and those of Suspended companies count as Closed, with a note under the tiles saying so) and Applications (All applications and the five statuses in their badge colours). Quick links to Manage Users, Manage Companies, Manage Job Posts and Manage Applications, each once its page exists (*Unbuilt pages*). `User::countAll()` and `Post::countAll()` as listed in §16. "Open posts" and "Closed posts" move to `common.*`. (§16) |
| 2026-11-27 | Admin posts | Jehad | FR6, FR12 (#23). The admin's Manage Job Posts is a table (Title, Company, Type, Deadline, Status with the green Open or grey Closed badge, D-Q27), newest first, 10 per page, without a filter; the title opens the post page. The admin doesn't add posts. The post page (`/admin/posts/{id}`) shows the title, the badge, the company linked to its admin page, Close (for an `open` post, Expired ones too) or Reopen (for a `closed` one) and Delete, then the post form (`partials/post-form`, the company's fields and checks through `CompanyPostController::FIELDS`, `allowedValues()` and `formData()`). Close, Reopen and Delete are on the post page only, never in list rows; Close and Delete ask first, Reopen doesn't (*Confirmation*). Reopen always sets `status` to `open`; if the post is still Closed, the success message says why: its deadline has passed (extend it to open the post) or its company is Suspended (it stays Closed until the company is activated). Closing or reopening twice shows "already closed" / "already open". Editing, closing and deleting follow the company's rules (*Deadline edits*, *Edit Closed*, D-Q8). `Post::reopen()` and `Post::paginateAll()` as listed in §16. (§8, §16) |
| 2026-11-27 | Admin applications | Jehad | FR12 (#23). Manage Applications is a table (Applicant, Post with the grey Closed badge, Company, Applied on, Status), newest first, 10 per page, without a filter; the applicant's name opens the application page. `post_closed` is added to the items of `Application::paginateAll()`. The application page (`/admin/applications/{id}`) shows the same content as the company's applicant page (D-Q21, `partials/application-details` and `partials/status-form`, prepared by `ApplicantController::details()`), with the post linked to its admin page, the company linked to its admin page, and Delete, which asks first. The status changes through the company's API and `status.js` (D-Q6). No Timeline (§16). Delete removes the application and its Timeline (CASCADE), then returns to Manage Applications. Strings used by both the company and the admin pages (the post form's labels, the post messages, the applicant page's headings and the status messages) move to `common.*`. (§8, §16) |
| 2026-11-27 | Redesign | Abdalmalek | Front-end redesign (#64; #65, #66, #67), visual only, milestone `v1.0`. CSS and view markup change; routes, controllers, models, the database, JSON contracts, JavaScript behaviour, translation meanings and the §16 contracts stay. The IDs, classes and attributes the JavaScript uses (the frozen list in #64) keep their names, structure and meaning. Two exceptions, approved for #65: `PostController::present()` adds `type_value` (the stored post type, so also in the `/api/posts/search` items), and `posts.js` copies it to the card's `data-type`, for the type stripe and icon; `HomeController` passes `band => true`, so the layout opens Home on the band. Colours, shapes and type scale as in #64; AA contrast re-checked and noted in `style.css`. (§7, §8) *(JavaScript extended by Home search, 2026-12-15)* |
| 2026-11-27 | Redesign split | Both | Three issues done in order: #65 foundation (Abdalmalek, `redesign-foundation`, merged first), then #66 public and Student pages (Abdalmalek, `redesign-public-student`) and #67 Company and Admin pages (Jehad, `redesign-company-admin`) in parallel. A change to a foundation component during #66 or #67 is its own small PR from `redesign-shared-<topic>`, announced to the other member before merging; both merge `dev` into their branch right after. Each member writes page CSS only in their own area's sections of `style.css`. (§15) *(#67 owner superseded by Company and Admin pages, 2026-12-05)* |
| 2026-11-27 | Fonts | Abdalmalek | IBM Plex Sans and IBM Plex Sans Arabic, weights 400, 600 and 700, self-hosted in `public/assets/fonts/` with `OFL.txt`, copied unchanged from the official IBM Plex releases on GitHub (Plex Sans 1.3.6: IBM's Latin1 files; Plex Sans Arabic 1.1.0: the complete files, loaded only for Arabic text through `unicode-range`). `font-display: swap`, the system fonts as the fallback, no CDN. Budget about 300 KB for a first page view; measured 213 KB (English) and 290 KB (Arabic). Replaces the system fonts of *Look*. (§5, §7) |
| 2026-11-27 | Side menu | Abdalmalek | A logged-in user (Student, Company, Admin) has a side menu on every page, Home and Browse included, with the brand at its top, and a top bar in the main column with the name, the language button and Logout. Below about 1100 px the side menu becomes a header and its menu collapses behind the Menu button; without JS it stays open. A guest keeps the header across the top. The current item has the tint and bold text. Extends *Menus*. (§8) |
| 2026-11-27 | Brand tile | Abdalmalek | The briefcase is white on a blue rounded tile, and blue on a white tile on the Home band. The favicon and the footer stay as in *Brand*. (§8) *(superseded by Brand tile 2, 2026-12-15)* |
| 2026-11-27 | Flash style | Abdalmalek | A message is a white panel with a coloured start border and icon (green for success, red for error) and a close button; behaviour and place as in *Flash*. (§8) |
| 2026-11-27 | Home band | Abdalmalek | Home opens on a deep blue band with a faint briefcase pattern, the large headline, the intro and the buttons: Browse Jobs / Internships in white, Register and Login outlined in white (guests only, *Home page*). For a guest the header sits inside the band; for a logged-in user the band tops the main column. The layout prints it from `partials/home-band.php`; "Newest posts" follows below. Replaces the white panel of *Home page*. (§8) *(superseded by Home hero, 2026-12-15)* |
| 2026-11-27 | Text alignment | Abdalmalek | User-entered text keeps `dir="auto"` (*Text direction*), but in post cards and table cells it lines up with the page, so a list stays straight. Longer text such as a bio or cover letter keeps its own direction and alignment. (§8) |
| 2026-12-04 | Public and Student pages | Abdalmalek | Redesign of the public and Student pages (#66), visual only, within *Redesign*. Shared classes in the foundation (#69, #70): `.page-head` (the h1, an optional `.page-lead`, `.page-actions` at the row's end), `.section-head`, `.field-row` and `.choice-card`; cards in a `.cards` grid have no margin of their own; the type chip follows the `data-type` of any wrapper. Every page wraps its h1 in `.page-head`, except post details, the application page (their own header, actions under the badge, *Post details*) and the error page. Login and Register Student / Company: the form in a 40 rem white panel at the page's start; on the two Register forms the role's text is the lead. Register: choice cards with the graduation cap and the briefcase. Post details and the application page: the facts in a panel with the type chip and icons (calendar, tag, pin, file), the description and the cover letter in a panel. Apply: a panel with the post (title, company, type chip, deadline) above the form's panel; the CV stays a select. Profile & CV Management: two stacked panels, the CV upload as one field row; the Default CV keeps its grey badge. The Timeline's latest dot is filled in its status's colour. The error page is one centred panel without a code number; `error-plain.php` is unchanged. Student Dashboard: small section titles, View all at the end of its title's row. Approved exception: `PostController@show` and `StudentController@application` also pass `type_value`, and the Apply page's `post` also has `type`, `type_value` and `deadline`, for the chip; no query, route or JSON change. (§8) |
| 2026-12-05 | Company and Admin pages | Abdalmalek | Redesign of the Company and Admin pages (#67), visual only, within *Redesign*; taken over from Jehad by agreement. The same patterns as *Public and Student pages*: every list and form page wraps its h1 in `.page-head`; the applicant page and the admin's user, company, post and application pages keep their own header (`post-details`, actions under the badge); the dashboards use section titles, with View all at the end of the Company Dashboard's Latest applicants row. Add post and Add user are page actions with the plus icon. The post filter, the role filter and the status form are field rows; the status form stays in the header. Manage Job Posts: compact text buttons in each row, and its short values never break inside a word; the Type columns stay plain text. The facts use only the calendar (Applied on, Created on) and file (CV) icons. An applicant's Contact, Profile and Cover letter are panels, and so is a student's profile on the user page. Every Company and Admin form is in a 40 rem panel (`.form-card`, from `.auth-card` in #72); the admin's user and post panels have an h2, the company panel doesn't. Add user: choice cards with the cap, briefcase and user icons; each role's form has the role's text as the lead. Unchanged: the account action buttons, the admin post page's structure, the logo, and where View company and View account sit. No query, route, JSON, JavaScript or translation change. (§8) |
| 2026-12-15 | Home hero | Jehad | Home opens on a light-blue band (the tint colour, with a thin line below it) instead of the deep blue band; the briefcase pattern is gone and there are no suitcase or briefcase drawings. From about 900 px the band has two columns, the text and then the illustration; on narrower screens the illustration follows the buttons. The text column holds the headline in navy (*Headline*), the intro, the search (*Home search*) and the buttons: Browse Jobs / Internships in navy, Register and Login white, with a thin outline (guests only, *Home page*). The illustration is our own decorative SVG, `assets/img/home-student.svg` (a student at a laptop with a search card, an accepted-application card and a CV; no text, empty `alt`), on two layered pale-blue organic shapes with a soft blue glow and two small dots, all drawn in CSS. For a guest the header sits inside the band with no background of its own, and the current menu item is on a white tile; for a logged-in user the band tops the main column. The layout prints it from `partials/home-band.php`. AA contrast re-checked and noted in `style.css`. Replaces *Home band*. (§8) *(Register and Login in the hero superseded by Header buttons, 2027-01-01)* |
| 2026-12-15 | Home search | Jehad | FR7. The hero's search is a GET form to `/posts` with the title (`q`), Type (`type`) and Location (`location`): Browse's own parameters and option lists, from `PostController::typeOptions()` and `cityOptions()`, which Browse now uses too. Category stays on Browse only. The search is shown only once Browse exists (*Unbuilt pages*). `home.js` (new) shows a Filters button with the filter icon that opens and closes Type and Location; they start closed, the button's `aria-expanded` follows, and opening moves the focus to Type. On submit it leaves empty fields out of the address. Without JavaScript the button stays hidden and the filters stay open. Browse checks the values as before and ignores invalid ones. No route, query, model or JSON change. New icons: `filter` and `progress`. Extends the JavaScript of *Redesign*. (§8, §16) |
| 2026-12-15 | Home sections | Jehad | Below the hero, in this order. **How it works:** one "For students" journey of four numbered steps (Create your profile, Explore jobs and internships, Apply easily, Track your progress), built so a company journey can sit beside it later; none is built now. **Newest posts:** as in *Home page*, with View all to Browse when there are posts. **Why use the platform:** three points that describe only what the platform does: jobs and internships with filters, Remote included (D-Q23b); the CV stays private (D-Q16); English and Arabic (D-Q24). **Sign-up section:** for a guest, once Register exists, Create an account and Login (once Login exists). No statistics, testimonials or other claims. All text comes from the `public.home.*` strings. (§8, §16) |
| 2026-12-15 | Brand tile 2 | Jehad | The briefcase is white on a blue rounded tile everywhere, the light-blue Home band included; the blue-on-white tile on the band is gone. The favicon and the footer stay as in *Brand*. Replaces *Brand tile*. (§8) |
| 2026-12-15 | Headline | Jehad | Home's headline (`public.home.title`) is "Find Your Next Opportunity" / "اكتشف فرصتك القادمة". This is an exception, for this headline only, to `GLOSSARY.md`, which lists "opportunity" under *Avoid*. Code, comments and all other UI text keep **Post** / إعلان. (§1, *Terms*) |
| 2027-01-01 | Warnings | Jehad | FR13. A third message type, warning (`Session::FLASH_WARNING`), for a result that is neither a success nor a failure: a post that is already closed or already open; a post the student already applied to; applying without a CV; the same application status again; a guest sent to `/login`; and a reopened post that stays Closed because it is Expired or its company is Suspended. It has an amber border and its own icon; its place, close button and lifetime are those of *Flash* and *Flash style*. Success and error keep their meaning: a completed action is a success, and a refused or failed one is an error, such as deleting a post with applications or a login to a Suspended account. Extends *Flash*. (§8, §16) |
| 2027-01-01 | Application confirmation | Jehad | FR8, FR11, S1-BE-11. After applying, the student gets a confirmation email too, through `Mailer::applicationSubmitted()`, sent after the company's. Both go after the transaction, so a mail failure never undoes the application; if the mail server can't be reached for the first, the second is only logged, so the student waits once. Extends *Emails*. (§8, §16) |
| 2027-01-01 | Status changed flag | Jehad | The `data` of a successful application-status answer also holds `changed`: `true` after a change, `false` when the status was already set, which `api.js` shows as a warning. The four keys of the response format and the status codes stay. (§16) |
| 2027-01-01 | Visibility | Jehad | The repository is public, without a licence. Nothing private goes into its files, commits, issues or pull requests (*Privacy*, §9.9). Branch protection is available for public repositories but not set up. Replaces that part of *Organization*. (§9, §15) |
| 2027-01-01 | Password recovery | Abdalmalek | S1-BE-14 (#77). A user of any role who forgot their password chooses a new one through a link sent to their email. Login has a "Forgot password?" link under the password field. `/forgot-password` (guests) asks for the email; every valid email returns to Login with "If an account uses this email, we have sent a link.", also an unknown email, a Suspended account, a request that came too soon and a failed send. `/new-password?token=…` (everyone) has the new password and its confirmation, under D-Q13; the old password is allowed. After saving, this browser's session ends, whoever was logged in, and Login shows a success message. An expired, used, replaced, unknown or malformed link, and the link of a Suspended account, shows "This link is invalid or has expired. Please request a new one." on `/forgot-password`, or on the dashboard of a logged-in visitor. The answer is the same for every valid email, but a real account may answer slightly slower, because the email is sent during the request; this is accepted. Both are normal forms on Login's panel, in no menu. The token stays in the query, so a refused form and the language button keep it; the page is sent with `Referrer-Policy: no-referrer`. The email is the sixth of *Emails*; the mail log holds it with its link while sending is off or fails. Replaces the part of *Passwords* that ruled out a self-service reset; changing the password while logged in stays out of scope. **Password recovery** is added to `GLOSSARY.md`. (§2, §8, §16) |
| 2027-01-01 | Recovery links | Abdalmalek | S1-BE-14 (#77). New table `password_recoveries` (+), owned by the `PasswordRecovery` model: one row per user, so a newer link replaces the older one. It holds only the SHA-256 hash of the link's random token. A link works once, for 60 minutes, and while it is open a new one is sent at the earliest 2 minutes after it, both counted from `requested_at`; a request that comes sooner changes nothing, so the earlier link keeps working. The row is deleted when the link is used, in the same transaction that saves the password; when the admin changes the user's email or password, in the same transaction as the edit (a change of only the name or phone keeps it); and when the account is Suspended, in the same transaction, so activating it doesn't bring the link back. The 2 minutes are counted from the open link, so they start again once it is used or ended: the next request sends an email at once. Each of these locks the user's row first, by its ID, so requests that arrive together can't send two emails or use one link twice. Extends *Schema*. (§6, §16) |
| 2027-01-01 | Password sessions | Abdalmalek | A new password, from a recovery or from the admin, ends the account's other sessions on their next request; they continue as a guest. Each session holds a fingerprint of the password hash it was opened with, which `Auth::init()` compares on every request; no extra column. An admin who changes their own password stays logged in on this browser, with a new session ID. Sessions opened before this change don't hold the fingerprint, so everyone is logged out once. Replaces "Open sessions stay after a new password" of *Manage Users*. (§9, §16) |
| 2027-01-01 | Header buttons | Abdalmalek | S1-BE-10. On every guest page Login and Register are buttons in the upper part of the header, beside the language button and across from the brand; the menu keeps its own row below with Home and Browse Jobs / Internships only. Login comes first and is outlined; Register is filled in the primary blue, on the Home band too. Where the three don't fit beside the brand and the Menu button (phones, small tablets) they are a second row, always visible, with and without JavaScript. On its own page Login has the tint and bold text, and Register has bold text on `/register` and both forms. Each is shown once its page exists (*Unbuilt pages*). On Home the buttons under the search are only Browse Jobs / Internships; the sign-up section keeps Create an account and Login. Logged-in pages don't change. Replaces those parts of *Menus*, *Home page* and *Home hero*. (§8, §16) |

---

## 12. Working agreement

1. **Before a feature:** re-read the relevant FRs and S1 items, inspect the existing code it touches, and check Sections 10–11 for related decisions.
2. **Questions:** if an important requirement or architectural choice is unclear, ask the member you are working with **one question at a time**. Give a short recommendation when alternatives exist.
3. **Explain** significant technical decisions briefly: what, why, and the alternatives.
4. **Wait for explicit approval** (Section 1) from the member you are working with before any significant architectural or scope decision. A recommendation is not approval; silence is not approval.
5. **Stay in scope of the task:** no unrelated refactors, renames, reformatting or "while I'm here" changes.
6. **Never overwrite or delete existing work** (code, data, uploads, the database, this file's approved content) without a team member's explicit permission.
7. **Git:** follow Section 15. AI assistants do not create branches, commits, tags, issues or pull requests, and do not merge, unless a team member explicitly asks.
8. **Problems in the requirements:** report them to the member you are working with; never make an arbitrary call. Add new ones to Section 10.
9. **After every task, report:** what changed (files), which requirement IDs it addresses, what was tested and how, and anything left open.
10. **Keep this file current:** with approval (Section 1), record decisions in Section 11 with the deciding member's name, and remove answered questions from Section 10.

---

## 13. Testing and verification

1. Never say something works unless you ran or tested it. If you could not test it (e.g. no XAMPP, no mail server in the environment), say so plainly and say what the team should check.
2. For each feature, verify: the happy path; validation errors; unauthorized access (guest, wrong role, another user's resource); CSRF token missing or invalid; the feedback message shown.
3. Run `php -l` on changed PHP files at minimum. Check the browser console for JS errors where possible.
4. Verify database effects (rows created, updated, deleted; history rows written; constraints holding, e.g. a duplicate application is rejected).
5. Re-check previously working features that share code with the change. Do not introduce regressions; do not ignore existing errors or warnings — report them.
6. Check responsive layout at phone, tablet and desktop widths for UI changes.

---

## 14. Final deliverable checklist (S1)

Before the project is considered complete, every S1 ID in Section 2 and every FR/NFR in Section 4 must map to working, tested functionality. Also keep in mind that the team must hand in:
- complete project files (including the SQL schema/seed so the grader can run it, and setup instructions);
- a PDF report of at most 30 pages (electronic only);
- a 10-minute presentation.

AI assistants draft the report or presentation only when asked.

---

## 15. Git workflow

The repository is public and belongs, with the project board, to the GitHub Free organization `cet-team1`. Both members are Owners with identical rights; neither has a veto, and neither removes, demotes or restricts the other (Section 1). No branch protection is set up, so the branch rules below are an agreement both members keep.

### Branches
- **`main`** — production. Contains only stable, tested releases that are ready for submission.
- **`dev`** — integration and testing. The default branch on GitHub; all ongoing work is merged here.
- **Feature branches** are created from `dev`:
  - requirement work: `<fr id>-<short-topic>`, e.g. `fr5-cv-upload`;
  - infrastructure or general technical work: a short topic, e.g. `core-router`, `db-schema`.
- **No direct pushes to `main` or `dev`.** The only exception is the initial commit on `main`, which exists before `dev`.

### Pull requests and review
- Every change reaches `dev` through a pull request from a feature branch. The **author** runs the Section 13 checks, states in the PR what was tested and how, and merges it.
- Review is optional and advisory. Either member may ask the other to review a PR, but the author never has to wait for a review or an approval before merging.
- A PR that adds, changes or replaces a decision tags the other member in its description, for awareness only.
- The PR title starts with the requirement ID when applicable (e.g. `FR5: CV upload`); the description links its issue (`Closes #12`).
- Feature branch → `dev`: **squash merge**. `dev` → `main`: **merge commit**. Rebase merging is disabled. Merged feature branches are deleted automatically.
- Changes to this file follow the same path. Either member may change it alone; Section 11 records who decided.

### Commits
- The message starts with the requirement ID when applicable: `FR5: add CV upload validation`.
- Each member commits under their own name. Any email address may be used; the GitHub no-reply email is not required.
- **No AI attribution:** no AI-tool attribution, co-author lines or tool names in commits, pull requests, issues, files or repository settings. Commits are authored only by the team members. The `CLAUDE.md` pointer file is the one allowed exception, by file name only.

### Releases
A release is a pull request from `dev` into `main`, opened only after the Section 13 checklist passes on `dev`. Either member may open and merge it. Each release is tagged on `main` right after the merge:
- **`v0.1`** — foundation done (end of Phase 1).
- **`v0.9`** — all features done (end of Phase 2).
- **`v1.0`** — tested and polished; the version submitted (end of Phase 3).

### Phases and work split

| Phase | Abdalmalek | Jehad |
|---|---|---|
| 1 — Foundation | Front controller, router, `.htaccess` files, error pages, the start of Auth (current user, route access check, ending a Suspended user's session), Session, Csrf, Validator, View, Lang, Upload, Pagination, helpers, shared layout (menu, language switcher, flash messages, RTL CSS) | `schema.sql`, `seed.sql`, Database (PDO), base Model, the rest of Auth (login, logout, ownership checks), register/login/logout (FR1, FR2) |
| 1 — Foundation (both) | Contracts (#1) and the Application model's method list, recorded in §16 | |
| 2 — Features | Public + Student: Home page, browse and live search (FR7), post details, student profile (FR4), CVs (FR5), apply (FR8), Saved Jobs (FR10), Student dashboard, My Applications and timeline (FR9) | Company + Admin: company profile and logo (FR4), posts (FR6), Company dashboard, applicants and status updates (FR9), Mailer (FR11), admin dashboard (FR12), manage users, companies, posts, applications (FR3) |
| 3 — Testing and polish | Password recovery (S1-BE-14) | |
| 3 — Testing and polish (both) | Each member tests the other's features against Section 13; both share the Arabic/RTL, responsive, tooltip and pagination passes | |

The split is the plan of who does what, not a limit: either member may work in the other's area or change the other's code.

The two areas meet in the Application model: the student side creates applications, the company/admin side changes their status. Agree on its methods before Phase 2 starts.

Shared files (`config/routes.php`, `lang/en.php`, `lang/ar.php`, `database/schema.sql`, the menu): to avoid merge conflicts, each member adds to their own section; this is advice, not a restriction. Merge `dev` into your feature branch daily. Schema changes go through a pull request like every other change.

### Tracking
- One GitHub issue per piece of work: each FR, infrastructure tasks, the report and the presentation. Each issue is assigned to the member who owns that area.
- Labels: `feature`, `infra`, `docs`, `bug`. Milestones: `v0.1`, `v0.9`, `v1.0`.
- A project board with the columns Todo → In progress → In review → Done.

### Local setup
- Both members work in `C:\xampp\htdocs\job-internship-platform`, so local URLs match.
- Each member has their own local database, built from `database/schema.sql`. Never share one database.
- Local editor and assistant settings folders are excluded per machine in `.git/info/exclude`, not in `.gitignore`.

---

## 16. Interface contracts

Agreements both members code against (issue #1; the Application model's methods are added here through issue #34). Change them through a pull request, like the rest of this file (Section 15).

### URL rules
- **Term:** code and URLs use **Post** (`/posts`, `PostController`, `Post` model). The `Post` model reads and writes the `jobs` table. Page names in the UI still follow the S2 site map ("Browse Jobs / Internships", "Saved Jobs", …).
- **Base path:** the app runs under `http://localhost/job-internship-platform/`. The base URL comes from config and is never hard-coded; links are built through one helper.
- **Areas:** public pages have no prefix. Each role's pages live under `/student`, `/company` or `/admin`, and the prefix root is that role's dashboard.
- **Access (Role checks):** every route in `config/routes.php` declares who may call it: `all`, `guest`, `logged_in`, `student`, `company`, `admin`, or a list of roles. The router enforces this in one place, through `Auth`, for every route, including the ones outside the role prefixes (`/posts/{id}/apply`, `/api/student/…`, the shared URLs). Controllers still check ownership (§9.6) and the finer rules (D-Q16 on `/cvs/{id}`, owning company on the status API).
- **Route table file (Routes file):** `config/routes.php` holds the whole table below. A route whose controller isn't built yet is a 404 and writes a line to `app.log`.
- **Methods:** only `GET` and `POST`. Every change is a `POST` to a URL ending in a verb (`…/delete`, `…/close`). No `PUT`/`DELETE`, no `_method` field.
- **Forms:** a form submits to its own URL (`GET` shows it, `POST` saves it). A validation failure shows the same form again with the errors and the entered values; success redirects with a flash message.
- **IDs:** numeric database IDs (`/posts/{id}`): a positive whole number without leading zeros; anything else is a 404.
- **Trailing slash:** `/posts/` is the same as `/posts`.
- **Language:** not in the URL. The switcher on every page sends `POST /language` with a CSRF token, which sets the session and the cookie and redirects back to the same page, query included. From the answer to a `POST` whose URL has no page of its own it goes to the dashboard, or to Home for a guest. Values typed into an unsent form are lost (Language switch).
- **Fetch:** Fetch endpoints live under `/api/…`, always return JSON, and never redirect. Pages outside `/api` always return HTML.
- **Shared URLs:** two URLs are used by more than one role: `GET /cvs/{id}` (route access `logged_in`, D-Q16 check in the controller) and `POST /api/applications/{id}/status` (route access `company, admin`; the controller checks that a company owns the post; one code path, D-Q6).

### Route table

Who may call each route: **all** = anyone including guests; **guest** = not logged in.

**Public and shared**

| Method | URL | Controller@method | Who |
|---|---|---|---|
| GET | `/` | HomeController@index | all |
| GET | `/posts` | PostController@index | all |
| GET | `/posts/{id}` | PostController@show | all (Closed posts per D-Q27) |
| GET | `/api/posts/search` | PostController@search | all |
| GET, POST | `/posts/{id}/apply` | ApplicationController@create / @store | student |
| GET | `/register` | AuthController@register | guest |
| GET, POST | `/register/student` | AuthController@registerStudentForm / @registerStudent | guest |
| GET, POST | `/register/company` | AuthController@registerCompanyForm / @registerCompany | guest |
| GET, POST | `/login` | AuthController@loginForm / @login | guest |
| POST | `/logout` | AuthController@logout | logged in |
| GET, POST | `/forgot-password` | PasswordRecoveryController@requestForm / @request | guest |
| GET, POST | `/new-password` (with `?token=…`) | PasswordRecoveryController@newPasswordForm / @saveNewPassword | all |
| POST | `/language` | LanguageController@switch | all |
| GET | `/cvs/{id}` | CvController@download | CV owner, a company that received an application with it, admin |
| POST | `/api/applications/{id}/status` | ApplicationController@updateStatus | owning company, admin |

**Student** (`/student`, role `student`)

| Method | URL | Controller@method |
|---|---|---|
| GET | `/student` | StudentController@dashboard |
| GET, POST | `/student/profile` | StudentController@profile / @updateProfile (CVs are managed on the same page) |
| POST | `/student/cvs/upload` | CvController@upload |
| POST | `/student/cvs/{id}/default` | CvController@setDefault |
| POST | `/student/cvs/{id}/delete` | CvController@delete |
| GET | `/student/saved` | SavedPostController@index |
| POST | `/api/student/posts/{id}/save` | SavedPostController@save |
| POST | `/api/student/posts/{id}/unsave` | SavedPostController@unsave |
| GET | `/student/applications` | StudentController@applications |
| GET | `/student/applications/{id}` | StudentController@application (with the Timeline) |

**Company** (`/company`, role `company`)

| Method | URL | Controller@method |
|---|---|---|
| GET | `/company` | CompanyController@dashboard |
| GET, POST | `/company/profile` | CompanyController@profile / @updateProfile (logo in the same form) |
| GET | `/company/posts` | CompanyPostController@index |
| GET, POST | `/company/posts/create` | CompanyPostController@create / @store |
| GET, POST | `/company/posts/{id}/edit` | CompanyPostController@edit / @update |
| POST | `/company/posts/{id}/close` | CompanyPostController@close |
| POST | `/company/posts/{id}/delete` | CompanyPostController@delete |
| GET | `/company/applicants` (optional `?post={id}`) | ApplicantController@index |
| GET | `/company/applicants/{id}` | ApplicantController@show (`{id}` is the application ID) |

A company can't reopen a Closed post; only the admin can.

**Admin** (`/admin`, role `admin`)

| Method | URL | Controller@method |
|---|---|---|
| GET | `/admin` | AdminController@dashboard |
| GET | `/admin/users` | AdminUserController@index |
| GET, POST | `/admin/users/create` | AdminUserController@create / @store |
| GET, POST | `/admin/users/{id}` | AdminUserController@show / @update (optional new password) |
| POST | `/admin/users/{id}/suspend` | AdminUserController@suspend |
| POST | `/admin/users/{id}/activate` | AdminUserController@activate |
| POST | `/admin/users/{id}/delete` | AdminUserController@delete |
| GET | `/admin/companies` | AdminCompanyController@index |
| GET, POST | `/admin/companies/{id}` | AdminCompanyController@show / @update |
| GET | `/admin/posts` | AdminPostController@index |
| GET, POST | `/admin/posts/{id}` | AdminPostController@show / @update |
| POST | `/admin/posts/{id}/close` | AdminPostController@close |
| POST | `/admin/posts/{id}/reopen` | AdminPostController@reopen |
| POST | `/admin/posts/{id}/delete` | AdminPostController@delete |
| GET | `/admin/applications` | AdminApplicationController@index |
| GET | `/admin/applications/{id}` | AdminApplicationController@show |
| POST | `/admin/applications/{id}/delete` | AdminApplicationController@delete |

- On admin pages, one page shows a record's details and, where editing is allowed, its edit form; there are no separate view and edit pages.
- Manage Companies has no suspend, activate or delete routes of its own: its buttons call the `/admin/users/{id}/…` routes of the company's user account, so the lock-out and D-Q8 checks exist once.
- There is no password change while logged in; a user who forgot their password uses password recovery (S1-BE-14). The admin's user form has an optional new-password field that follows the D-Q13 policy.

### Controllers
All flat in `app/Controllers/`, one per area and resource:
`HomeController`, `AuthController`, `PasswordRecoveryController`, `LanguageController`, `PostController`, `ApplicationController`, `CvController`, `SavedPostController`, `StudentController`, `CompanyController`, `CompanyPostController`, `ApplicantController`, `AdminController`, `AdminUserController`, `AdminCompanyController`, `AdminPostController`, `AdminApplicationController`.

Method names: `index`, `show`, `create`, `store`, `edit`, `update`, `delete`, plus action verbs (`close`, `reopen`, `suspend`, `activate`, `setDefault`, `save`, `unsave`, `search`, `updateStatus`, `download`).

### Fetch and JSON
- **Which actions use Fetch:** live search and filters (FR7), application status updates by the company and the admin (FR9), and Save / unsave (FR10). Every other form is a normal POST with redirect-after-post and a flash message.
- **Response format:** every `/api` response has exactly these four keys, always present:
  ```json
  { "success": true, "message": "…", "data": {}, "errors": null }
  ```
  `message` is already translated into the current language. `data` is an object or `null`. `errors` is `null` or an object mapping each form field name to one translated message.
- **Status codes:** `200` OK · `401` not logged in or Suspended · `403` wrong role, not the owner, or invalid CSRF token · `404` not found · `422` validation failed · `500` server error (generic message; details only in the log).
- **CSRF:** the layout prints the token in `<meta name="csrf-token">`; Fetch sends it in the `X-CSRF-Token` header. Normal forms send a hidden `csrf_token` field. The `Csrf` class accepts either.
- **Data, not HTML:** endpoints return data; JS builds the DOM with `textContent` (§9.3). No HTML fragments.
- **Failures (Fetch failures):** `api.js` adds the CSRF header, shows the server's `message` for every status, `401` included, and never redirects. A success is shown as a success message, or as a warning when its `data` has `changed: false` (Warnings); everything else as an error. An answer that needs no message, such as search results, has an empty one. Without a connection, or when the answer is not JSON, it shows one general message. The control that started the request is disabled while it runs.
- **Page scripts (Front-end files):** a view's data names the scripts the page needs in `scripts` and the translation keys its JS needs in `jsStrings`; the layout loads them.
- **Save and Unsave (Saved Jobs):** `POST /api/student/posts/{id}/save` and `…/unsave` answer `data: { "saved": bool }`: `200` when saved or unsaved, also when nothing changed; `404` for an unknown post; `422` with `saved: false` for Save on a Closed post (D-Q27, *Save Closed*), so `save.js` can tell a refusal from a lost connection. Unsave works on any post.
- **Status update (View Applicants):** `POST /api/applications/{id}/status` with `status` (one of `Application::STATUSES`). `404` for an unknown application; `403` for a company that doesn't own the post (the admin passes); `422` with `errors.status` for a missing or unknown status. A change answers `200` with `data: { "status": "<value>", "changed": true }`, writes one Timeline row and sends `Mailer::statusChanged()` after the model returns; the same status again answers `200` with `changed: false`, writes nothing and sends no email (D-Q6, Status changed flag). Closed and Expired posts change status like any other.

### Search and pagination
- `GET /posts` and `GET /api/posts/search` take the same query parameters: `q` (title), `type`, `category`, `location`, `page`. `/posts` renders the first results on the server from these parameters, then JS updates them live. Both call one Model method (Post search):
  - `Post::search(array $filters, mixed $page): array` with the keys `q`, `type`, `category_id`, `location` (`null` = no filter); items `job_id, title, type, location, deadline, company_name, category_name, category_name_ar`, newest first (`job_id DESC`, since `jobs` has no creation time).
  - `Post::closedSql(string $job = 'j', string $companyUser = 'cu'): string` is the D-Q27 condition (status `closed`, deadline passed, or company Suspended), used as `NOT …` in browse and as `post_closed` elsewhere.
  - `Post::latest(int $limit): array` serves Home: the same items and order as `search()` without filters, at most `$limit` of them, without `Pagination`.
- **Post details (Post details):** `Post::findById(int $jobId): ?array` returns one post, Closed or not, or `null` for an unknown ID (the controller answers `404`): `job_id, title, description, type, location, deadline, company_name, category_name, category_name_ar, post_closed`.
- Every list uses `?page=N` (1-based), page size 10 (§9.11). A paginated JSON `data` is:
  ```json
  { "items": [ ], "pagination": { "page": 2, "per_page": 10, "total": 37, "total_pages": 4 } }
  ```
  A page number past the end returns an empty `items` list, not an error.
- **Paged model methods (Application model):** a model returns each paged list from one method that takes the raw `page` value and runs both the count and the page query: `['items' => [...], 'pagination' => Pagination]`. The JSON `pagination` above is `Pagination::toArray()`.

### Post methods (Post methods)
Manage Job Posts for the company (#18) and for the admin (#23) both use these `Post` methods, so creating, editing, closing and deleting a post each exist once. #23 adds only `reopen()` and its own listing method, and never repeats the close or delete logic. The controller checks access, ownership (§9.6) and every input first; the model trusts its arguments.

| Method | Returns | Rules |
|---|---|---|
| `paginateForCompany(int $companyId, mixed $page): array` | `items` + `pagination` | Manage Job Posts (#18): all of one company's posts, Closed ones too, newest first (`job_id DESC`). Items: `job_id, title, type, location, deadline, status, post_closed`. |
| `findForEdit(int $jobId): ?array` | one row, or `null` | `job_id, company_id, category_id, title, description, type, location, deadline, status, post_closed`. The controller compares `company_id` with the current company and answers `404` for an unknown ID, `403` for another company's post. `findById()` stays as it is. |
| `create(int $companyId, array $values): int` | the new `job_id` | `status` is always `open`. `company_id` never comes from the request. |
| `update(int $jobId, array $values): void` | | Changes only `title, description, type, category_id, location, deadline`; never `status` or `company_id`, so editing never reopens a post (Edit Closed, Reopen). |
| `close(int $jobId): bool` | `true` if the post changed | Changes only an `open` post; `false` if it was already closed. |
| `reopen(int $jobId): bool` | `true` if the post changed | Admin only (#23, Reopen). Changes only a `closed` post; `false` if it was already open. An Expired post, or one of a Suspended company, stays Closed (D-Q27); the controller says why (*Admin posts*). |
| `paginateAll(mixed $page): array` | `items` + `pagination` | The admin's Manage Job Posts (#23): every company's posts, Closed ones too, newest first (`job_id DESC`). Items: `job_id, title, type, deadline, company_name, post_closed`. |
| `delete(int $jobId): bool` | `true` if the post was deleted | The controller first calls `Application::existsForPost()` (D-Q8). `false` when an application blocks it (error 1451, for one that arrived since the check) or the post no longer exists. Saved Jobs go with the post (CASCADE). |
| `countForCompany(int $companyId): array` | `['open' => n, 'closed' => n]` | Company dashboard (#19). Closed counts Closed and Expired posts (`closedSql()`, D-Q27). |
| `countAll(): array` | `['open' => n, 'closed' => n]` | Admin dashboard (#21): every company's posts, counted as in `countForCompany()`, with the same SQL. |
| `titlesForCompany(int $companyId): array` | `job_id => title` | The post filter of View Applicants (#19): all of the company's posts, Closed ones too, newest first. |
| `existsForCompany(int $companyId): bool` | | A company account with any post, Closed ones too, can't be deleted; it is suspended instead (D-Q8, #22). |

### SavedPost methods (Saved Jobs)
`app/Models/SavedPost.php` owns the `saved_jobs` table (FR10, #15). The controller checks the post first (`Post::findById()`: `404` for an unknown ID, `422` for Save on a Closed post); the model trusts its arguments.

| Method | Returns | Rules |
|---|---|---|
| `save(int $studentId, int $jobId): void` | | Saving again changes nothing, also when two requests race (UNIQUE `student_id, job_id`, D-Q19); the first `saved_at` stays. |
| `unsave(int $studentId, int $jobId): void` | | Works on any post, Closed or not; nothing happens if it wasn't saved. |
| `isSaved(int $studentId, int $jobId): bool` | | Post details: Save or Unsave. |
| `countForStudent(int $studentId): int` | | The Student dashboard's Saved Jobs count (#16), Closed posts included. |
| `paginateForStudent(int $studentId, mixed $page): array` | `items` + `pagination` | The Saved Jobs page: Closed posts too. Items: `job_id, title, type, location, deadline, company_name, category_name, category_name_ar, post_closed, saved_at`, newest saved first (`saved_at DESC, saved_id DESC`). |

### Company methods (Company Profile)
`app/Models/Company.php` owns the `companies` table. Company Profile (#17) and the admin's company page (#22) both use these methods, so the profile is saved in one place. The controller checks access, ownership (§9.6), every field and the logo first (`Upload::validate()`), and stores the new logo before it calls the model; the model trusts its arguments.

| Method | Returns | Rules |
|---|---|---|
| `findById(int $companyId): ?array` | one row, or `null` | `company_name, description, website, city, logo_path`. The contact person's name and phone are in the `users` row. |
| `updateProfile(int $companyId, int $userId, array $values, ?string $logo): ?string` | the replaced logo's stored name, or `null` | One transaction: `full_name` and `phone` in `users` (`User::updateContact()`), the rest in `companies`. `$logo` is a new logo's stored name, or `null` to keep the current one. The caller deletes the returned file after the method returns (`Upload::delete()`, *File cleanup*), and deletes the new file if it throws. |
| `paginateAll(mixed $page): array` | `items` + `pagination` | Manage Companies (#22). Items: `company_id, company_name, city, user_id, full_name, email, is_active, post_count`, newest first (`company_id DESC`). |
| `findWithAccount(int $companyId): ?array` | one row, or `null` | The admin's company page (#22): the `findById()` fields plus the account's `user_id, full_name, email, phone, is_active`. |

### User methods (Manage Users)
`app/Models/User.php` owns the `users` table. Manage Users (#22) uses these methods with `create()`, `emailExists()` and `findById()`, except the last four, which are for sessions and password recovery (*Password sessions*, *Recovery links*). The controller checks access, every field, the admin's own account and the D-Q8 rules first (`Application::existsForStudent()`, `Post::existsForCompany()`); the model keeps the lock-out rule and catches what arrived since the checks.

| Method | Returns | Rules |
|---|---|---|
| `paginateAll(?string $role, mixed $page): array` | `items` + `pagination` | `$role` is one of `User::ROLES`, or `null` for all. Items: `user_id, full_name, email, role, is_active, created_at`, and `company_name` for a company account, newest first (`user_id DESC`). |
| `updateAccount(int $userId, string $fullName, string $email, ?string $phone, ?string $password): bool` | `false` if another account uses the email, even in a race | Never the role. A `null` password keeps the current one; a new one is hashed with `PASSWORD_ALGO` and `PASSWORD_OPTIONS`. With a new email or password, the open recovery link is deleted in the same transaction. |
| `setActive(int $userId, bool $active): bool` | `false` only when no other active admin would be left | Suspending an admin locks the active admins (`FOR UPDATE`) and counts them again in one transaction. Suspending also deletes the open recovery link in the same transaction, after the update, which has locked the account (Recovery links). A second suspend or activate changes nothing and returns `true`. |
| `countAll(): array` | `['student' => n, 'company' => n, 'admin' => n, 'suspended' => n]` | Admin dashboard (#21): the accounts of each role, Suspended ones included, and how many accounts of any role are Suspended; one query. |
| `delete(int $userId): ?array` | `['cvs' => [stored names], 'logo' => ?string]`, or `null` when nothing was deleted | One transaction, with the same admin lock. The caller deletes the returned files after it returns (*File cleanup*). `null` for an unknown ID, error 1451 (an application or post added since the check) or the last active admin. |
| `findForSession(int $userId): ?array` | one row, or `null` | For `Auth` only: the `findById()` fields and `password_hash`, which `Auth` compares with the session and drops, so `Auth::user()` never holds it. |
| `findIdByEmail(string $email): ?int` | the `user_id`, or `null` | |
| `lock(int $userId): ?array` | `full_name, email, is_active`, or `null` | Inside a transaction (`FOR UPDATE`). Whoever changes an account's recovery link calls it first, except `setActive()`, whose own update locks the account. |
| `updatePasswordHash(int $userId, string $passwordHash): void` | | Inside the transaction of `PasswordRecovery::complete()`. |

### PasswordRecovery methods (Recovery links)
`app/Models/PasswordRecovery.php` owns the `password_recoveries` table (S1-BE-14, #77). The controller checks the form first; the model checks the link, its limits and the account again inside its transaction.

| Method | Returns | Rules |
|---|---|---|
| `request(string $email): ?array` | `email, full_name, token` for the email, or `null` when nothing is sent | `null` for an unknown email, a Suspended account or a request less than 2 minutes after the link that is still open; once that link is used or ended, the next request isn't held back. Otherwise the new link replaces the old one. `email` is the stored address. The token is never stored. |
| `isUsable(string $token): bool` | | Not used, replaced or expired, and the account isn't Suspended. |
| `complete(string $token, string $password): bool` | `false` if the link doesn't work (any more) | One transaction: deletes the row and saves the password. Of two forms sent at once with one link, one succeeds. |
| `deleteForUser(int $userId): void` | | Inside the transaction of `User::updateAccount()` or `User::setActive()`, which has locked the account. |

### Mailer (#20)
The emails of FR11 and S1-BE-14 (Emails, Email format, Mail settings). Each method builds one email in both languages and sends it, or writes it to `storage/logs/mail.log` while sending is off or fails. The methods are static, never throw and return nothing, so a mail failure never affects the action (§8). The caller has already checked the data and calls the method after its model has returned, outside any transaction (*Email* in the Application model).

| Method | Called by | Sent to | Content |
|---|---|---|---|
| `Mailer::welcome(string $email, string $fullName, bool $createdByAdmin = false): void` | #20 after registration; #22 when the admin creates a user, with `true` | the new user | A welcome and a link to `/login`. With `$createdByAdmin`, it also says the password comes from the admin. Never the password (§9.2). |
| `Mailer::passwordRecovery(string $email, string $fullName, string $token): void` | #77, when `PasswordRecovery::request()` returned a link | the user's stored email | Someone asked for a new password, the link to `/new-password?token=…`, that it works once for 60 minutes, and that it can be ignored. Never a password (§9.2). |
| `Mailer::newApplication(array $application): void` | #14, after `Application::create()` | the company's user email | `$application` is the row of `Application::findById()`; reads `application_id, title, applied_at, company_name, company_email` and the student's `full_name`. The post title, the student's name, the date and a link to `/company/applicants/{id}`. |
| `Mailer::applicationSubmitted(array $application): void` | after `Mailer::newApplication()` (Application confirmation) | the student | `$application` is the row of `Application::findById()`; reads `application_id, title, applied_at, company_name` and the student's `email, full_name`. The post title, the company, the date and a link to `/student/applications/{id}`. |
| `Mailer::statusChanged(array $application, string $newStatus): void` | #19, only when `Application::changeStatus()` returned the old status | the student | `$application` is the row of `Application::findById()`; reads `application_id, title, company_name` and the student's `email, full_name`. `$newStatus` is one of `STATUSES`. The post title, the company, the new status in both languages and a link to `/student/applications/{id}`. |

### Home and dashboards (Pages)
Counts and links only; no charts and no new features.
- **Home (`/`):** the hero with the headline, the intro, the search to Browse Jobs / Internships and a link to Browse Jobs / Internships; How it works; the 6 newest Open posts (`Post::latest()`); Why use the platform; and a sign-up section. A logged-in visitor sees no sign-up section (Home page, Home hero, Home search, Home sections, Header buttons).
- **Student dashboard (`/student`):** the number of applications per status, the number of Saved Jobs, the 5 latest applications, and links to the student's site-map pages (layout: *My Applications*).
- **Company dashboard (`/company`):** the number of Open and Closed posts, applications per status, the 5 latest applicants, and links to the company's site-map pages.
- **Admin dashboard (`/admin`):** tiles for Users (All users, admins included; Students; Companies; Admins; Suspended), Posts (All posts; Open; Closed, Expired posts and those of Suspended companies included) and Applications (All applications and the five statuses), and links to the admin's site-map pages; no list of records (Admin dashboard).

### Access failures on HTML pages
- Guest on a protected page → redirect to `/login` with a warning (Warnings).
- Suspended user → session ended, redirect to `/login` with the D-Q5 message, from every page including public ones; `401` under `/api`. After that the visitor is a guest. A deleted user's session ends the same way, but public pages simply load as a guest (Suspended session).
- A session opened with a password that has been replaced since → session ended; the visitor continues as a guest (Password sessions).
- A password recovery link that doesn't work → redirect to `/forgot-password` with an error message; a logged-in visitor sees it on their dashboard, because that page is for guests (Password recovery).
- Logged-in user on a `guest` route (`/login`, `/register…`, `/forgot-password`) → redirect to their own dashboard, no message (Guest routes).
- The router checks access, then the size of the request, then the CSRF token, on every `POST`. Larger than `post_max_size` → 413 page (`422` under `/api`). Missing or invalid token → 403 page that says the form has expired (Form checks).
- Known URL with another method → 404; `HEAD` counts as `GET` (Wrong method).
- A URL outside `base_url` → 500 page, and `app.log` names the setting.
- A file blocked by `Require all denied` shows Apache's own 403 page, because ours would need a hard-coded base path (Blocked files).
- **In controllers (Errors):** `abort(403)` for a resource that isn't the user's, `abort(404)` for an unknown ID. It stops the request and shows the error page, or JSON under `/api`.
- Wrong role or not the owner → 403 page. Unknown URL or ID → 404 page. Server error → 500 page with a friendly message, details only in the log.
- The error pages use the shared layout and lang strings. If the layout itself fails or `config.php` is missing, a plain page shows the 500 message in both languages.
- After login, each role lands on its own dashboard (FR2). The post details page shows a guest a "Log in to apply" link instead of the Apply button.

### Translation keys
- Each lang file is one **flat** PHP array with dotted keys: lowercase `snake_case` segments, at most three, e.g. `'nav.saved_jobs' => 'Saved Jobs'`. `en.php` and `ar.php` always hold exactly the same keys.
- The first segment is the area, matching who owns the work: `common`, `nav`, `auth`, `public`, `student`, `company`, `admin`, `email`, plus the shared lists `status`, `type`, `post_status`, `city`, `validation`. Strings used by more than one area go in `common` (for example `common.post`, `common.status`, `common.applied_on`, `common.view_all`).
- Placeholders are named, in braces: `'student.applied' => 'You applied to {title}.'`. The helper replaces them, and the values are escaped like any other output.
- Stored values are lowercase `snake_case` constants, and the label key is built from the value:
  - application status: `submitted`, `under_review`, `interview`, `accepted`, `rejected` → `status.<value>`
  - post type: `job`, `internship` → `type.<value>`
  - post state: `open`, `closed` → `post_status.<value>`; an Expired post shows `post_status.closed` (D-Q27)
  - city: `city.<key>` (D-Q23b)

### Application model (#34)
The student side (#14, #16) creates applications and the company and admin side (#19, #23) changes their status. Both code against `app/Models/Application.php` as listed here.

- **Tables:** `Application` owns both `applications` and `application_status_history`. No other model writes either table, so the two never drift apart (§6 rule 4).
- **Constants:** `STATUS_SUBMITTED`, `STATUS_UNDER_REVIEW`, `STATUS_INTERVIEW`, `STATUS_ACCEPTED`, `STATUS_REJECTED`, and the list `STATUSES` (Constants).
- **Checks:** the controller checks access, ownership and the business rules before it calls the model: the post can be applied to (the `Post` "is closed" check, D-Q17, D-Q27), the CV belongs to the student (§9.6), and every input is valid, including a status from `STATUSES`. The model trusts its arguments and keeps the data consistent: the unique pair, the history rows and the transactions.
- **Email:** the model never sends mail. The controller sends it after the model returns, so a mail failure can't roll anything back (FR11, §8). After `create()` it reads the email data with `findById()`.
- **Ownership:** `findById()` returns the owners' IDs. The controller compares them with the current user and calls `abort(404)` for an unknown ID, or `abort(403)` for someone else's application (§16 *Errors*).
- **Closed posts:** rows that show a post carry `post_closed`, selected through a SQL fragment that the `Post` model provides (for example `Post::closedSql('j', 'cu')`, with the aliases of `jobs` and the company's `users` row), so the D-Q27 check stays in one place. #10 adds it to `Post`.
- **Order:** every list of applications is newest first: `applied_at DESC, application_id DESC`. The Timeline is the exception, oldest first.
- **Writing it:** the first PR that needs the model (#14, #18 or #19) creates the file with the constants and its own methods; the others add theirs. The signatures below are kept exactly, and no method is written before the feature that uses it.

| Method | Returns | Rules |
|---|---|---|
| `create(int $jobId, int $studentId, int $cvId, ?string $coverLetter): ?int` | the new `application_id`, or `null` if the student already applied to the post | One transaction: the application with status `submitted`, and the first history row `NULL → submitted`, `changed_by` = the student's user ID (D-Q7). An empty cover letter is stored as `NULL`. A duplicate pair (UNIQUE job_id, student_id) is rolled back and returns `null`, even when two requests race. |
| `changeStatus(int $applicationId, string $newStatus, int $changedBy): ?string` | the old status, or `null` when nothing changed (also for an unknown ID; the controller has already found the application with `findById()`) | One transaction: reads the current status with `SELECT … FOR UPDATE`; the same status again changes nothing (no history row, no email, D-Q6); otherwise updates `applications.status` and writes one history row with `changed_by` = the user making the change. One code path for the company and the admin, whatever state the post is in. |
| `findById(int $applicationId): ?array` | one row, or `null` | application: `application_id, status, applied_at, cover_letter, cv_id`, the CV's `file_name`; post: `job_id, title, type, deadline, post_closed`; company: `company_id, company_name`, its user's email as `company_email`; student: `student_id, full_name, email, phone, university, major, skills, bio` (D-Q21). |
| `timeline(int $applicationId): array` | the history rows: `old_status, new_status, changed_at`, oldest first | Shown on the student's application page only (FR9, #16), without who made each change; `changed_by` is kept for the record. |
| `paginateForStudent(int $studentId, mixed $page): array` | `items` + `pagination` | My Applications (#16). Items: `application_id, status, applied_at, job_id, title, type, company_name, post_closed`. |
| `latestForStudent(int $studentId, int $limit): array` | items as above | Student dashboard, 5 latest. |
| `paginateForCompany(int $companyId, ?int $jobId, mixed $page): array` | `items` + `pagination` | View Applicants (#19), optionally one post. Filters by both `company_id` and `job_id`. The controller first answers `404` for an unknown post and `403` for another company's post; an invalid `post` value means no filter. Items: `application_id, status, applied_at, job_id, title`, the student's `full_name, email`. |
| `latestForCompany(int $companyId, int $limit): array` | items as above | Company dashboard, 5 latest applicants. |
| `paginateAll(mixed $page): array` | `items` + `pagination` | Manage Applications (#23). Items: `application_id, status, applied_at, job_id, title, company_name, post_closed`, the student's `full_name`. |
| `countByStatus(?int $studentId = null, ?int $companyId = null): array` | `['submitted' => n, 'under_review' => n, …]` | Always all five keys, `0` when none. Pass at most one ID: one student, one company's posts, or neither for everything (the admin dashboard, #21). |
| `hasApplied(int $jobId, int $studentId): bool` | | Post details (#11): a student who already applied sees that instead of the Apply button. |
| `companyReceivedCv(int $companyId, int $cvId): bool` | | CV download (D-Q16): an application with this CV on one of the company's posts. |
| `isCvUsed(int $cvId): bool` | | CV delete is refused (D-Q8, #13). |
| `existsForPost(int $jobId): bool` | | Post delete is refused; close it instead (D-Q8, #18, #23). |
| `existsForStudent(int $studentId): bool` | | Student delete is refused; suspend instead (D-Q8, #22). |
| `delete(int $applicationId): bool` | `true` if a row was deleted | Admin only (#23); its history rows go with it (CASCADE). |
