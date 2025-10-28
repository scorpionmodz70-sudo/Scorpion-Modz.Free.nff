-- Table: keys
-- This table handles the keys storage or reading
CREATE TABLE `keys` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `key_value` VARCHAR(255) NOT NULL UNIQUE,
  `username` VARCHAR(255) DEFAULT NULL,
  `type` ENUM('public', 'private') NOT NULL DEFAULT 'public',
  `duration` INT NOT NULL, -- in days
  `max_devices` INT DEFAULT NULL, -- NULL means unlimited
  `status` ENUM('active', 'expired') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Device logger for tracking users device
-- Table: devices
CREATE TABLE `devices` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `key_id` INT NOT NULL,
  `device_id` VARCHAR(255) NOT NULL,
  `device_name` VARCHAR(255),
  `device_model` VARCHAR(255),
  `login_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `banned` TINYINT(1) DEFAULT 0,

  UNIQUE KEY `unique_device_per_key` (`key_id`, `device_id`),
  INDEX (`device_id`),
  FOREIGN KEY (`key_id`) REFERENCES `keys`(`id`) ON DELETE CASCADE
);

-- Your admin details
-- Table Admins
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Run this to set up the tables in database if you don't know how to create a database find tutorial on yt