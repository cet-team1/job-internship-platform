-- =====================================================================
-- Job & Internship Management Platform: Africa/Tripoli time zone data
--
-- Source of truth: PROJECT_RULES.md, Section 5 (Timezone).
-- app/Core/Database.php runs SET time_zone = 'Africa/Tripoli' on every
-- connection. The server only knows that name once its time zone tables
-- hold it; XAMPP ships them empty, so the connection fails with error
-- 1298 "Unknown or incorrect time zone" until this file is imported.
--
-- Import once per server, as root, from the project folder, then
-- restart MySQL:
--   C:\xampp\mysql\bin\mariadb.exe -u root -e "source database/timezone.sql"
-- README.md has the steps and the check query.
--
-- Runs on MySQL 8 and MariaDB 10.4 or later. It touches only the
-- Africa/Tripoli entry and can be run again: it replaces an earlier
-- Africa/Tripoli entry, including a wrong one, and leaves other zones alone.
--
-- Data: IANA tz database 2026f (tzdata 2026.6), zone Africa/Tripoli,
-- read from the 64-bit section of the compiled TZif file. Identical to
-- PHP's own Africa/Tripoli transitions (timezonedb 2026.6). The rules
-- have not changed since 2013-10-25 (EET, UTC+2, no daylight saving).
--
-- Do not regenerate this file with mariadb-tzinfo-to-sql from current
-- IANA files: they are "slim" TZif files, the tool reads only their
-- empty 32-bit section, and it writes Africa/Tripoli as UTC+0.
-- =====================================================================

USE mysql;

-- An earlier Africa/Tripoli entry, if any, and whether another zone name
-- shares its data. Read into variables first: both servers refuse a
-- DELETE on one time zone table with a subquery on another (error 1428).
SET @old_id = (SELECT Time_zone_id FROM time_zone_name WHERE Name = 'Africa/Tripoli');
SET @old_shared = (SELECT COUNT(*) FROM time_zone_name
                   WHERE Time_zone_id = @old_id AND Name <> 'Africa/Tripoli');

-- ---------------------------------------------------------------------
-- 1. The new data, under a new ID. If the import stops here, the old
--    entry is still in use.
-- ---------------------------------------------------------------------
INSERT INTO time_zone (Use_leap_seconds) VALUES ('N');
SET @time_zone_id = LAST_INSERT_ID();

-- Offsets in seconds east of UTC.
INSERT INTO time_zone_transition_type (Time_zone_id, Transition_type_id, `Offset`, Is_DST, Abbreviation) VALUES
 (@time_zone_id, 0, 3164, 0, 'LMT'),
 (@time_zone_id, 1, 7200, 1, 'CEST'),
 (@time_zone_id, 2, 3600, 0, 'CET'),
 (@time_zone_id, 3, 7200, 0, 'EET');

-- Transition_time is a Unix timestamp (UTC). From that moment the zone
-- uses the given transition type.
INSERT INTO time_zone_transition (Time_zone_id, Transition_time, Transition_type_id) VALUES
 (@time_zone_id, -1577926364, 2),  -- 1919-12-31 CET
 (@time_zone_id, -574902000, 1),   -- 1951-10-14 CEST
 (@time_zone_id, -568087200, 2),   -- 1951-12-31 CET
 (@time_zone_id, -512175600, 1),   -- 1953-10-09 CEST
 (@time_zone_id, -504928800, 2),   -- 1953-12-31 CET
 (@time_zone_id, -449888400, 1),   -- 1955-09-29 CEST
 (@time_zone_id, -441856800, 2),   -- 1955-12-31 CET
 (@time_zone_id, -347158800, 3),   -- 1958-12-31 EET
 (@time_zone_id, 378684000, 2),    -- 1981-12-31 CET
 (@time_zone_id, 386463600, 1),    -- 1982-03-31 CEST
 (@time_zone_id, 402271200, 2),    -- 1982-09-30 CET
 (@time_zone_id, 417999600, 1),    -- 1983-03-31 CEST
 (@time_zone_id, 433807200, 2),    -- 1983-09-30 CET
 (@time_zone_id, 449622000, 1),    -- 1984-03-31 CEST
 (@time_zone_id, 465429600, 2),    -- 1984-09-30 CET
 (@time_zone_id, 481590000, 1),    -- 1985-04-05 CEST
 (@time_zone_id, 496965600, 2),    -- 1985-09-30 CET
 (@time_zone_id, 512953200, 1),    -- 1986-04-03 CEST
 (@time_zone_id, 528674400, 2),    -- 1986-10-02 CET
 (@time_zone_id, 544230000, 1),    -- 1987-03-31 CEST
 (@time_zone_id, 560037600, 2),    -- 1987-09-30 CET
 (@time_zone_id, 575852400, 1),    -- 1988-03-31 CEST
 (@time_zone_id, 591660000, 2),    -- 1988-09-30 CET
 (@time_zone_id, 607388400, 1),    -- 1989-03-31 CEST
 (@time_zone_id, 623196000, 2),    -- 1989-09-30 CET
 (@time_zone_id, 641775600, 3),    -- 1990-05-03 EET
 (@time_zone_id, 844034400, 2),    -- 1996-09-29 CET
 (@time_zone_id, 860108400, 1),    -- 1997-04-03 CEST
 (@time_zone_id, 875916000, 3),    -- 1997-10-03 EET
 (@time_zone_id, 1352505600, 2),   -- 2012-11-10 CET
 (@time_zone_id, 1364515200, 1),   -- 2013-03-29 CEST
 (@time_zone_id, 1382659200, 3);   -- 2013-10-25 EET (current)

-- ---------------------------------------------------------------------
-- 2. Point the name Africa/Tripoli to the new data. An existing mapping
--    is updated in place, so the name is never without data; a new one
--    is inserted only when there was no earlier entry.
-- ---------------------------------------------------------------------
UPDATE time_zone_name SET Time_zone_id = @time_zone_id WHERE Name = 'Africa/Tripoli';

INSERT INTO time_zone_name (Name, Time_zone_id)
SELECT 'Africa/Tripoli', @time_zone_id FROM DUAL WHERE @old_id IS NULL;

-- ---------------------------------------------------------------------
-- 3. Remove the old data, unless another zone name still uses it.
--    With no earlier entry, @old_id is NULL and nothing matches. If this
--    step fails, Africa/Tripoli already points to the new data.
-- ---------------------------------------------------------------------
DELETE FROM time_zone_transition      WHERE Time_zone_id = @old_id AND @old_shared = 0;
DELETE FROM time_zone_transition_type WHERE Time_zone_id = @old_id AND @old_shared = 0;
DELETE FROM time_zone                 WHERE Time_zone_id = @old_id AND @old_shared = 0;
