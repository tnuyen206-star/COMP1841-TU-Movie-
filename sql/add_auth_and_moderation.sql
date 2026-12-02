USE tu_movies;

-- Comment moderation workflow: members submit reviews as "pending",
-- the admit (admin) reviews them and only approved ones get published.
ALTER TABLE reviews ADD COLUMN user_id INT UNSIGNED NULL AFTER movie_id;
ALTER TABLE reviews ADD COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending' AFTER comment;
UPDATE reviews SET status = 'approved';

-- Accounts: "member" for public users, "admit" for the site admin/moderator.
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  email VARCHAR(190) NOT NULL,
  role ENUM('member','admit') NOT NULL DEFAULT 'member',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Demo accounts (change passwords on your live deployment).
INSERT INTO users (username, password_hash, email, role) VALUES
('admin', '$2y$10$NlP1nUbhMZ9qbOO4CDDES.L4zbblSGYrElRbV8cV.2D9UlC1PEcE.', 'admin@tumovie.local', 'admit');
INSERT INTO users (username, password_hash, email, role) VALUES
('member', '$2y$10$WJsv1ccksOMPkpEPR4c/E.xPV.icm5KULBFoN/gty858izJL51poG', 'member@tumovie.local', 'member');
