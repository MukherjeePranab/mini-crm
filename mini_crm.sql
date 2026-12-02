-- Mini CRM – MySQL schema + sample data
-- Alternative to "php artisan migrate --seed". Do not run both on the same database.
-- Sample logins (password for all: "password"):
--   admin@example.com (admin), riya@example.com (sales), arjun@example.com (sales)

CREATE DATABASE IF NOT EXISTS mini_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_crm;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS follow_ups, leads, users, password_reset_tokens, sessions, cache, cache_locks;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','sales') NOT NULL DEFAULT 'sales',
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE password_reset_tokens (
  email VARCHAR(255) NOT NULL PRIMARY KEY,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE sessions (
  id VARCHAR(255) NOT NULL PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  ip_address VARCHAR(45) NULL,
  user_agent TEXT NULL,
  payload LONGTEXT NOT NULL,
  last_activity INT NOT NULL,
  INDEX sessions_user_id_index (user_id),
  INDEX sessions_last_activity_index (last_activity)
) ENGINE=InnoDB;

CREATE TABLE cache (
  `key` VARCHAR(255) NOT NULL PRIMARY KEY,
  value MEDIUMTEXT NOT NULL,
  expiration INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE cache_locks (
  `key` VARCHAR(255) NOT NULL PRIMARY KEY,
  owner VARCHAR(255) NOT NULL,
  expiration INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE leads (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(255) NOT NULL,
  company VARCHAR(255) NULL,
  source VARCHAR(255) NOT NULL DEFAULT 'website',
  status ENUM('new','contacted','qualified','converted','lost') NOT NULL DEFAULT 'new',
  expected_value DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  INDEX leads_status_created_at_index (status, created_at),
  CONSTRAINT leads_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE follow_ups (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  lead_id BIGINT UNSIGNED NOT NULL,
  follow_up_date DATE NOT NULL,
  notes TEXT NULL,
  status ENUM('pending','completed') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  INDEX follow_ups_status_follow_up_date_index (status, follow_up_date),
  CONSTRAINT follow_ups_lead_id_foreign FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Sample data ----------
INSERT INTO users (id, name, email, password, role, created_at, updated_at) VALUES
 (1, 'Admin User',  'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW(), NOW()),
 (2, 'Riya Sharma', 'riya@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sales', NOW(), NOW()),
 (3, 'Arjun Das',   'arjun@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'sales', NOW(), NOW());

INSERT INTO leads (id, user_id, name, email, phone, company, source, status, expected_value, created_at, updated_at) VALUES
 (1, 2, 'Amit Verma',   'amit@acme.com',    '9876543210', 'Acme Corp',    'website',  'new',       50000.00, NOW() - INTERVAL 2 DAY,  NOW()),
 (2, 2, 'Sneha Roy',    'sneha@globex.com', '9876501234', 'Globex',       'call',     'contacted', 75000.00, NOW() - INTERVAL 9 DAY,  NOW()),
 (3, 3, 'Rahul Mehta',  'rahul@initech.com','9812345678', 'Initech',      'referral', 'qualified', 120000.00,NOW() - INTERVAL 15 DAY, NOW()),
 (4, 3, 'Priya Nair',   'priya@umbrella.com','9898989898','Umbrella Ltd', 'website',  'converted', 90000.00, NOW() - INTERVAL 30 DAY, NOW()),
 (5, 2, 'Karan Singh',  'karan@hooli.com',  '9822334455', 'Hooli',        'call',     'lost',      40000.00, NOW() - INTERVAL 40 DAY, NOW()),
 (6, 3, 'Neha Gupta',   'neha@stark.com',   '9833445566', 'Stark Retail', 'referral', 'converted', 150000.00,NOW() - INTERVAL 20 DAY, NOW());

INSERT INTO follow_ups (lead_id, follow_up_date, notes, status, created_at, updated_at) VALUES
 (1, CURDATE(),                          'Intro call about pricing',        'pending',   NOW(), NOW()),
 (2, CURDATE() - INTERVAL 2 DAY,         'Send product brochure',           'pending',   NOW(), NOW()),
 (2, CURDATE() - INTERVAL 5 DAY,         'First discovery call',            'completed', NOW(), NOW()),
 (3, CURDATE() + INTERVAL 3 DAY,         'Demo scheduled',                  'pending',   NOW(), NOW()),
 (4, CURDATE() - INTERVAL 10 DAY,        'Contract signed',                 'completed', NOW(), NOW());
