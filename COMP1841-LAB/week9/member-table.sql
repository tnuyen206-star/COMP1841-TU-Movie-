-- ============================================================================
-- Database Login System (Matt Prichard - Database_login.pptx)
-- Table `member` for user authentication (Login & Registration)
-- ============================================================================

USE COMP1841;

CREATE TABLE IF NOT EXISTS `member` (
  `mem_id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `firstname` VARCHAR(50) NOT NULL,
  `lastname` VARCHAR(50) NOT NULL,
  `username` VARCHAR(30) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample admin user from tutorial (slide 5)
INSERT INTO `member` (`mem_id`, `firstname`, `lastname`, `username`, `password`)
VALUES (1, 'Administrator', '', 'admin', 'admin')
ON DUPLICATE KEY UPDATE `username` = VALUES(`username`);
