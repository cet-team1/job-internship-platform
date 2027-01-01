-- =====================================================================
-- Job & Internship Management Platform: database schema
--
-- Source of truth: PROJECT_RULES.md, Section 6 (tables, field rules,
-- deletion rules, database rules) and the Schema and Recovery links
-- decisions in Section 11.
-- Requirements: S1-DB-1, S1-DB-2, S1-BE-14, Field rules, Deadline, Title
-- search.
--
-- Runs on MySQL 8.0.16 or later and MariaDB 10.4 or later.
-- MySQL before 8.0.16 parses CHECK constraints but does not enforce them.
--
-- Import into a fresh server: the script creates the database itself.
-- It has no DROP statements, so running it twice fails instead of
-- erasing data. Seed data is in database/seed.sql.
-- =====================================================================

SET NAMES utf8mb4;

-- IF NOT EXISTS leaves an existing database untouched, including its
-- charset and collation. Every table below therefore declares its own
-- charset and collation, so the tables are correct either way.
-- utf8mb4_unicode_ci exists on both MySQL 8 and MariaDB 10.4
-- (MySQL 8's default utf8mb4_0900_ai_ci does not exist on MariaDB).
CREATE DATABASE IF NOT EXISTS job_internship_platform
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE job_internship_platform;

-- Conventions
-- * Keys are INT UNSIGNED; every FK column has the same type as its parent.
-- * Fixed-value columns are VARCHAR with a CHECK that compares
--   CAST(col AS BINARY), so only the exact lowercase value passes:
--   the _ci collation alone would accept 'Admin' or 'admin '.
-- * Yes/no flags are TINYINT with CHECK (col IN (0, 1)). No display width:
--   MySQL 8.0.17+ deprecates it and MySQL 8.4 warns even for TINYINT(1).
-- * The fixed values match the PHP constants (PROJECT_RULES.md Section 16).
-- * Optional fields are NULL; the app stores empty input as NULL.
-- * City/location keys are validated by the app against the config list
--   (D-Q23b), so they have no CHECK here.

-- ---------------------------------------------------------------------
-- users: every account (admin, company, student)
-- ---------------------------------------------------------------------
CREATE TABLE users (
    user_id       INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    full_name     VARCHAR(100)  NOT NULL,
    email         VARCHAR(255)  NOT NULL,          -- stored lowercase by the app
    password_hash VARCHAR(255)  NOT NULL,          -- password_hash() output; 255 per the PHP manual
    role          VARCHAR(20)   NOT NULL,
    phone         VARCHAR(21)   NULL,              -- 7-20 digits with an optional leading + (^\+?[0-9]{7,20}$)
    is_active     TINYINT       NOT NULL DEFAULT 1, -- (+) 0 = Suspended (D-Q5)
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id),
    CONSTRAINT uq_users_email UNIQUE (email),
    CONSTRAINT chk_users_role
        CHECK (CAST(role AS BINARY) IN ('admin', 'company', 'student')),
    CONSTRAINT chk_users_is_active
        CHECK (is_active IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- password_recoveries (+): the open recovery link of an account (S1-BE-14)
-- Only the hash of the link's token is stored, so this table holds no
-- usable link. The row is deleted when the link is used, when the admin
-- changes the account's email or password, and when the account is Suspended.
-- ---------------------------------------------------------------------
CREATE TABLE password_recoveries (
    recovery_id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id      INT UNSIGNED NOT NULL,
    token_hash   CHAR(64)     NOT NULL,            -- SHA-256 of the token, in hex
    requested_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (recovery_id),
    -- One row per account, so a newer link replaces the older one; also
    -- serves as the FK index.
    CONSTRAINT uq_password_recoveries_user_id UNIQUE (user_id),
    CONSTRAINT uq_password_recoveries_token_hash UNIQUE (token_hash),
    CONSTRAINT fk_password_recoveries_user_id FOREIGN KEY (user_id)
        REFERENCES users (user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- companies: profile of a company account (1:0..1 with users)
-- ---------------------------------------------------------------------
CREATE TABLE companies (
    company_id   INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id      INT UNSIGNED  NOT NULL,
    company_name VARCHAR(150)  NOT NULL,
    description  VARCHAR(2000) NULL,
    website      VARCHAR(255)  NULL,
    city         VARCHAR(20)   NOT NULL,           -- city key from config (D-Q23b)
    logo_path    VARCHAR(255)  NULL,

    PRIMARY KEY (company_id),
    -- (+) One profile per account; also serves as the FK index.
    CONSTRAINT uq_companies_user_id UNIQUE (user_id),
    CONSTRAINT fk_companies_user_id FOREIGN KEY (user_id)
        REFERENCES users (user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- students: profile of a student account (1:0..1 with users)
-- ---------------------------------------------------------------------
CREATE TABLE students (
    student_id INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED  NOT NULL,
    university VARCHAR(150)  NULL,
    major      VARCHAR(100)  NULL,
    skills     VARCHAR(500)  NULL,
    bio        VARCHAR(1000) NULL,

    PRIMARY KEY (student_id),
    -- (+) One profile per account; also serves as the FK index.
    CONSTRAINT uq_students_user_id UNIQUE (user_id),
    CONSTRAINT fk_students_user_id FOREIGN KEY (user_id)
        REFERENCES users (user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- categories: fixed seeded list, no CRUD (D-Q9)
-- ---------------------------------------------------------------------
CREATE TABLE categories (
    category_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100) NOT NULL,             -- English name
    name_ar     VARCHAR(100) NOT NULL,             -- (+) Arabic name

    PRIMARY KEY (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- cvs: uploaded CV files of a student (FR5)
-- At most one default CV per student (D-Q18) is enforced by the app
-- in a transaction; the database cannot without an extra column.
-- ---------------------------------------------------------------------
CREATE TABLE cvs (
    cv_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id  INT UNSIGNED NOT NULL,
    file_name   VARCHAR(255) NOT NULL,             -- original name, display only
    stored_name VARCHAR(100) NOT NULL,             -- random name in storage/cvs/
    uploaded_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_default  TINYINT      NOT NULL DEFAULT 0,

    PRIMARY KEY (cv_id),
    INDEX idx_cvs_student_id (student_id),
    CONSTRAINT fk_cvs_student_id FOREIGN KEY (student_id)
        REFERENCES students (student_id) ON DELETE CASCADE,
    CONSTRAINT chk_cvs_is_default
        CHECK (is_default IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- jobs: Posts (the code calls them Post; the table keeps its S2 name)
-- No index on title: FR7 searches it with LIKE '%q%' (Title search).
-- deadline is inclusive; a post is Expired when deadline < CURDATE().
-- ---------------------------------------------------------------------
CREATE TABLE jobs (
    job_id      INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    company_id  INT UNSIGNED  NOT NULL,
    category_id INT UNSIGNED  NOT NULL,
    title       VARCHAR(150)  NOT NULL,
    description VARCHAR(5000) NOT NULL,
    type        VARCHAR(20)   NOT NULL,
    location    VARCHAR(20)   NOT NULL,            -- city key from config (D-Q23b)
    deadline    DATE          NOT NULL,
    status      VARCHAR(20)   NOT NULL DEFAULT 'open',

    PRIMARY KEY (job_id),
    INDEX idx_jobs_company_id (company_id),
    INDEX idx_jobs_category_id (category_id),
    INDEX idx_jobs_type (type),
    INDEX idx_jobs_location (location),
    -- Public browse filters on status = 'open' AND deadline >= CURDATE().
    INDEX idx_jobs_status_deadline (status, deadline),
    -- RESTRICT: a company with posts is suspended, not deleted (D-Q8).
    CONSTRAINT fk_jobs_company_id FOREIGN KEY (company_id)
        REFERENCES companies (company_id) ON DELETE RESTRICT,
    CONSTRAINT fk_jobs_category_id FOREIGN KEY (category_id)
        REFERENCES categories (category_id) ON DELETE RESTRICT,
    CONSTRAINT chk_jobs_type
        CHECK (CAST(type AS BINARY) IN ('job', 'internship')),
    CONSTRAINT chk_jobs_status
        CHECK (CAST(status AS BINARY) IN ('open', 'closed'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- applications: a student's Application to one post with one CV (FR8)
-- The app checks that the CV belongs to the applying student (Section 9.6).
-- ---------------------------------------------------------------------
CREATE TABLE applications (
    application_id INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    job_id         INT UNSIGNED  NOT NULL,
    student_id     INT UNSIGNED  NOT NULL,
    cv_id          INT UNSIGNED  NOT NULL,
    cover_letter   VARCHAR(3000) NULL,             -- optional plain text (D-Q22)
    status         VARCHAR(20)   NOT NULL DEFAULT 'submitted',
    applied_at     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (application_id),
    -- One application per student and post; job_id comes first, so this
    -- key is also the index for fk_applications_job_id.
    CONSTRAINT uq_applications_job_student UNIQUE (job_id, student_id),
    INDEX idx_applications_student_id (student_id),
    INDEX idx_applications_cv_id (cv_id),
    INDEX idx_applications_status (status),
    -- RESTRICT on all three: records with history are kept (D-Q8).
    CONSTRAINT fk_applications_job_id FOREIGN KEY (job_id)
        REFERENCES jobs (job_id) ON DELETE RESTRICT,
    CONSTRAINT fk_applications_student_id FOREIGN KEY (student_id)
        REFERENCES students (student_id) ON DELETE RESTRICT,
    CONSTRAINT fk_applications_cv_id FOREIGN KEY (cv_id)
        REFERENCES cvs (cv_id) ON DELETE RESTRICT,
    CONSTRAINT chk_applications_status
        CHECK (CAST(status AS BINARY) IN
            ('submitted', 'under_review', 'interview', 'accepted', 'rejected'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- application_status_history: the Timeline of an application (FR9)
-- Written in the same transaction as applications.status (database rule 4).
-- The first row is NULL -> 'submitted' (D-Q7). The Timeline orders by
-- history_id; the application_id index already includes it.
-- ---------------------------------------------------------------------
CREATE TABLE application_status_history (
    history_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    application_id INT UNSIGNED NOT NULL,
    old_status     VARCHAR(20)  NULL,              -- NULL on the first row
    new_status     VARCHAR(20)  NOT NULL,
    changed_by     INT UNSIGNED NULL,              -- (+) user who made the change
    changed_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (history_id),
    INDEX idx_history_application_id (application_id),
    INDEX idx_history_changed_by (changed_by),
    CONSTRAINT fk_history_application_id FOREIGN KEY (application_id)
        REFERENCES applications (application_id) ON DELETE CASCADE,
    -- SET NULL: the Timeline survives deletion of the user who changed it.
    CONSTRAINT fk_history_changed_by FOREIGN KEY (changed_by)
        REFERENCES users (user_id) ON DELETE SET NULL,
    -- A NULL old_status makes the CHECK unknown, which passes.
    CONSTRAINT chk_history_old_status
        CHECK (CAST(old_status AS BINARY) IN
            ('submitted', 'under_review', 'interview', 'accepted', 'rejected')),
    CONSTRAINT chk_history_new_status
        CHECK (CAST(new_status AS BINARY) IN
            ('submitted', 'under_review', 'interview', 'accepted', 'rejected'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- saved_jobs: posts a student Saved (FR10)
-- ---------------------------------------------------------------------
CREATE TABLE saved_jobs (
    saved_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id INT UNSIGNED NOT NULL,
    job_id     INT UNSIGNED NOT NULL,
    saved_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (saved_id),
    -- (+) A post is saved once per student; also the student_id FK index.
    CONSTRAINT uq_saved_jobs_student_job UNIQUE (student_id, job_id),
    INDEX idx_saved_jobs_job_id (job_id),
    CONSTRAINT fk_saved_jobs_student_id FOREIGN KEY (student_id)
        REFERENCES students (student_id) ON DELETE CASCADE,
    CONSTRAINT fk_saved_jobs_job_id FOREIGN KEY (job_id)
        REFERENCES jobs (job_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
