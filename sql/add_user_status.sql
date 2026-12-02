-- Add account status control (active / disabled) for Administrator user management
USE `tu_movies`;

ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `status` ENUM('active', 'disabled') NOT NULL DEFAULT 'active' AFTER `role`;
