-- =====================================================================
-- Job & Internship Management Platform: seed data
--
-- Source of truth: PROJECT_RULES.md, Section 6 (database rule 6).
-- Requirements: D-Q10 (first admin), D-Q9 (fixed category list).
--
-- Import after database/schema.sql. Runs on MySQL 8 and MariaDB 10.4.
-- It inserts only and has no DROP or DELETE statements. Running it a
-- second time fails on the unique admin email and the fixed category
-- IDs, so nothing is duplicated, and the transaction is not committed.
-- =====================================================================

SET NAMES utf8mb4;

USE job_internship_platform;

-- created_at uses the session time zone. Africa/Tripoli is UTC+2 with no
-- daylight saving (Section 5); a fixed offset works without the server's
-- time zone tables, which XAMPP does not load.
SET time_zone = '+02:00';

START TRANSACTION;

-- ---------------------------------------------------------------------
-- First admin account (D-Q10)
-- The password is the placeholder ChangeMe@2026, stored only as its
-- password_hash() (bcrypt) value (Section 9.2). Whoever installs the
-- project must change it; the README gives the steps (issue #27).
-- ---------------------------------------------------------------------
INSERT INTO users (full_name, email, password_hash, role, phone, is_active)
VALUES (
    'System Admin',
    'admin@example.com',
    '$2y$12$eCb5t0sWD2HOEOVLhiBpVeR50JIuiOpHY3CXYa8gFt0F2aX9Ockxa',
    'admin',
    NULL,
    1
);

-- ---------------------------------------------------------------------
-- Categories (D-Q9): the fixed list in Section 6, in that order.
-- Explicit IDs keep them stable across installs; there is no category CRUD.
-- ---------------------------------------------------------------------
INSERT INTO categories (category_id, name, name_ar) VALUES
    (1,  'Information Technology',    'تقنية المعلومات'),
    (2,  'Engineering',               'الهندسة'),
    (3,  'Business & Administration', 'الأعمال والإدارة'),
    (4,  'Accounting & Finance',      'المحاسبة والمالية'),
    (5,  'Marketing & Sales',         'التسويق والمبيعات'),
    (6,  'Design & Media',            'التصميم والإعلام'),
    (7,  'Education & Training',      'التعليم والتدريب'),
    (8,  'Healthcare',                'الرعاية الصحية'),
    (9,  'Customer Service',          'خدمة العملاء'),
    (10, 'Other',                     'أخرى');

COMMIT;
