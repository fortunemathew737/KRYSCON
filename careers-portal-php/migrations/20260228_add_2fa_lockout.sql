-- Migration: Add 2FA and lockout fields to users
ALTER TABLE `users`
  ADD COLUMN `two_factor_secret` VARCHAR(64) NULL DEFAULT NULL,
  ADD COLUMN `two_factor_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN `failed_login_attempts` INT NOT NULL DEFAULT 0,
  ADD COLUMN `locked_until` DATETIME NULL DEFAULT NULL;

-- ensure defaults for existing rows
UPDATE users SET two_factor_enabled = 0 WHERE two_factor_enabled IS NULL;
UPDATE users SET failed_login_attempts = 0 WHERE failed_login_attempts IS NULL;
