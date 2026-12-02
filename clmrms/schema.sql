-- ============================================================
-- CLMRMS – Computer Laboratory Maintenance System
-- MySQL schema + seed data
-- Run once:  mysql -u root -p < schema.sql
-- Or import via phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS clmrms
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE clmrms;

-- ------------------------------------------------------------
-- Users (students & employees)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  school_id     VARCHAR(20)  NOT NULL UNIQUE,
  full_name     VARCHAR(120) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  user_type     ENUM('Student','Employee') NOT NULL DEFAULT 'Student',
  password_hash VARCHAR(255) NOT NULL,
  active        TINYINT(1)   NOT NULL DEFAULT 1,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Staff (technicians & directors) + system admin
-- role: admin | technician | director
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS staff (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(60)  NOT NULL UNIQUE,
  full_name     VARCHAR(120) NOT NULL,
  role          ENUM('admin','technician','director') NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  active        TINYINT(1)   NOT NULL DEFAULT 1,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Rooms / laboratories / offices
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS rooms (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  building   VARCHAR(100) NOT NULL DEFAULT 'Main Building',
  category   ENUM('laboratory','library','office') NOT NULL DEFAULT 'laboratory',
  pc_count   INT UNSIGNED NOT NULL DEFAULT 1,
  aliases    JSON NULL,          -- optional alternate names
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Hardware reports
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS reports (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  report_code      VARCHAR(20)  NOT NULL UNIQUE,   -- e.g. RPT-0001
  user_id          INT UNSIGNED NOT NULL,
  room_id          INT UNSIGNED NOT NULL,
  pc_number        VARCHAR(20)  NOT NULL,          -- PC-01, PC-12, etc.
  issue_type       VARCHAR(80)  NOT NULL,          -- Mouse, Keyboard, Monitor, ...
  priority         ENUM('Low','Normal','High','Critical') NOT NULL DEFAULT 'Normal',
  description      TEXT         NOT NULL,
  status           ENUM('Pending','In Progress','Resolved','Rejected') NOT NULL DEFAULT 'Pending',
  assigned_staff_id INT UNSIGNED NULL,
  fixed_by_staff_id INT UNSIGNED NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  resolved_at      DATETIME NULL,

  CONSTRAINT fk_reports_user   FOREIGN KEY (user_id)           REFERENCES users(id)  ON DELETE CASCADE,
  CONSTRAINT fk_reports_room   FOREIGN KEY (room_id)           REFERENCES rooms(id)  ON DELETE RESTRICT,
  CONSTRAINT fk_reports_assign FOREIGN KEY (assigned_staff_id) REFERENCES staff(id)  ON DELETE SET NULL,
  CONSTRAINT fk_reports_fixed  FOREIGN KEY (fixed_by_staff_id) REFERENCES staff(id)  ON DELETE SET NULL,

  INDEX idx_reports_status (status),
  INDEX idx_reports_user   (user_id),
  INDEX idx_reports_room   (room_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Comments on reports (technicians / admin)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS report_comments (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  report_id  INT UNSIGNED NOT NULL,
  staff_id   INT UNSIGNED NOT NULL,
  comment    TEXT         NOT NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_rc_report FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
  CONSTRAINT fk_rc_staff  FOREIGN KEY (staff_id)  REFERENCES staff(id)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- PC hardware specifications (per room + PC number)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pc_specs (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  room_id    INT UNSIGNED NOT NULL,
  pc_number  VARCHAR(20)  NOT NULL,
  specs      JSON         NOT NULL,   -- all hardware fields as JSON object
  updated_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  updated_by INT UNSIGNED NULL,      -- staff id

  UNIQUE KEY uq_room_pc (room_id, pc_number),
  CONSTRAINT fk_specs_room  FOREIGN KEY (room_id)    REFERENCES rooms(id) ON DELETE CASCADE,
  CONSTRAINT fk_specs_staff FOREIGN KEY (updated_by) REFERENCES staff(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Notifications
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS notifications (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  target_type ENUM('user','staff','all') NOT NULL DEFAULT 'user',
  target_id  INT UNSIGNED NULL,       -- user_id or staff_id depending on type
  title      VARCHAR(200) NOT NULL,
  message    TEXT         NOT NULL,
  is_read    TINYINT(1)   NOT NULL DEFAULT 0,
  related_report_id INT UNSIGNED NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

  INDEX idx_notif_target (target_type, target_id),
  CONSTRAINT fk_notif_report FOREIGN KEY (related_report_id) REFERENCES reports(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Default admin (password: admin123)
-- Hash generated with password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO staff (username, full_name, role, password_hash, active) VALUES
('admin', 'System Administrator', 'admin', '$2y$10$gUEYL.n8Ost1jExZ4rcuq.B043.MwLWcnK0n4.F/5TwLciuI4/8dm', 1)
ON DUPLICATE KEY UPDATE username = username;
-- Note: the hash above is a common demo hash for "password".
-- After import, either change it or use the seed script below that uses a known hash.

-- Rooms (matching original prototype)
INSERT INTO rooms (id, name, building, category, pc_count) VALUES
(1,  'Slab 1',              'Main Building',                'laboratory', 45),
(2,  'Slab 2',              'Main Building',                'laboratory', 45),
(3,  'Slab 3',              'Main Building',                'laboratory', 45),
(4,  'Slab 4',              'Main Building',                'laboratory', 45),
(5,  'Slab 5',              'Main Building',                'laboratory', 45),
(6,  'SHS Laboratory 1',    'Senior High School Building',  'laboratory', 40),
(7,  'Library',             'Main Building',                'library',    10),
(8,  'Cashier Office',      'Main Building',                'office',      2),
(9,  'Admission Office',    'Main Building',                'office',      3),
(10, 'Clinic',              'Main Building',                'office',      1)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Demo student (school_id 202412345 / password: student123)
-- You can re-generate hashes with PHP: echo password_hash('student123', PASSWORD_DEFAULT);
INSERT INTO users (school_id, full_name, email, user_type, password_hash) VALUES
('202412345', 'Demo Student', 'student@aclc.test', 'Student',
 '$2y$10$7Q/dsFOIh1RAqjzHubNE/e.gsumQPSyrsopyy2kAIPhfpG6ggumze')
ON DUPLICATE KEY UPDATE school_id = school_id;

