-- database/schema.sql - all tables for the IT 107 final project.
-- Import in phpMyAdmin (Import tab) or:  mysql -u root -p < database/schema.sql
CREATE DATABASE IF NOT EXISTS derma_ia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE derma_ia;

CREATE TABLE users (
    id_number     CHAR(9)      NOT NULL PRIMARY KEY,            -- xxxx-xxxx
    first_name    VARCHAR(50)  NOT NULL,
    middle_name   VARCHAR(50)  NULL,
    family_name   VARCHAR(50)  NOT NULL,
    name_ext      VARCHAR(10)  NULL,
    birthdate     DATE         NOT NULL,
    age           TINYINT UNSIGNED NOT NULL,
    street        VARCHAR(50)  NOT NULL,
    barangay      VARCHAR(50)  NOT NULL,
    municipality  VARCHAR(50)  NOT NULL,
    province      VARCHAR(50)  NOT NULL,
    country       VARCHAR(50)  NOT NULL,
    zip           CHAR(4)      NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    username      VARCHAR(20)  NOT NULL UNIQUE,                 -- case-insensitive collation
    password_hash VARCHAR(255) NOT NULL,                        -- bcrypt hash, never plain text
    contact_enc   TEXT         NOT NULL,                        -- AES-256-GCM encrypted (protection 13)
    skin_type     VARCHAR(20)  NOT NULL,
    allergies     VARCHAR(100) NULL,
    last_checkup  DATE         NULL,
    role          ENUM('user','admin') NOT NULL DEFAULT 'user',
    status        ENUM('pending','active') NOT NULL DEFAULT 'pending',
    consent_at    DATETIME     NOT NULL,                        -- date and time of privacy consent
    created_at    DATETIME     NOT NULL
) ENGINE=InnoDB;

CREATE TABLE security_answers (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    id_number   CHAR(9)      NOT NULL,
    q_no        TINYINT      NOT NULL,
    answer_hash VARCHAR(255) NOT NULL,                          -- hashed, lowercased first
    FOREIGN KEY (id_number) REFERENCES users(id_number) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE otps (
    id         BIGINT AUTO_INCREMENT PRIMARY KEY,
    id_number  CHAR(9)      NOT NULL,
    purpose    ENUM('register','login','reset') NOT NULL,
    code_hash  VARCHAR(255) NOT NULL,                           -- the code itself is never stored
    expires_at INT          NOT NULL,
    attempts   TINYINT      NOT NULL DEFAULT 0,
    status     ENUM('active','used','cancelled','expired') NOT NULL DEFAULT 'active',
    created_at INT          NOT NULL,
    INDEX (id_number, purpose, status)
) ENGINE=InnoDB;

CREATE TABLE password_history (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    id_number     CHAR(9)      NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at    DATETIME     NOT NULL,
    FOREIGN KEY (id_number) REFERENCES users(id_number) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Append-only: the app only INSERTs and SELECTs here. No foreign key, so rows survive anything.
CREATE TABLE activity_log (
    id             BIGINT AUTO_INCREMENT PRIMARY KEY,
    event_type     VARCHAR(40)  NOT NULL,
    username_typed VARCHAR(255) NULL,                           -- exactly as typed (can be an attack string)
    user_id        CHAR(9)      NULL,
    ip_address     VARCHAR(45)  NOT NULL,
    user_agent     VARCHAR(255) NOT NULL,
    details        VARCHAR(255) NOT NULL DEFAULT '',
    created_at     DATETIME     NOT NULL,
    INDEX (created_at), INDEX (event_type), INDEX (ip_address)
) ENGINE=InnoDB;

-- Lockout counter per TYPED username (real or not, so nothing is revealed)
CREATE TABLE login_state (
    login_key    VARCHAR(60) NOT NULL PRIMARY KEY,
    failures     INT         NOT NULL DEFAULT 0,
    locked_until INT         NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE ip_failures (
    id         BIGINT AUTO_INCREMENT PRIMARY KEY,
    ip         VARCHAR(45) NOT NULL,
    created_at INT         NOT NULL,
    INDEX (ip, created_at)
) ENGINE=InnoDB;

CREATE TABLE ip_blocks (
    ip            VARCHAR(45) NOT NULL PRIMARY KEY,
    blocked_until INT         NOT NULL
) ENGINE=InnoDB;

CREATE TABLE security_flags (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    pattern_name VARCHAR(40)  NOT NULL,
    target       VARCHAR(100) NOT NULL,
    severity     ENUM('HIGH','MED') NOT NULL,
    details      VARCHAR(255) NOT NULL,
    flag_date    DATE         NOT NULL,
    created_at   DATETIME     NOT NULL,
    UNIQUE KEY one_per_day (pattern_name, target, flag_date)    -- no duplicate flag for the same day
) ENGINE=InnoDB;

CREATE TABLE screenings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    id_number   CHAR(9)     NOT NULL,
    duration    VARCHAR(30) NOT NULL,
    itch_level  TINYINT     NOT NULL,
    description TEXT        NOT NULL,
    created_at  DATETIME    NOT NULL,
    FOREIGN KEY (id_number) REFERENCES users(id_number) ON DELETE CASCADE
) ENGINE=InnoDB;
