-- ============================================================================
-- COMP1841 - Week 6 part 1: "Adding more tables to the database"
-- 1. Create the `author` table
-- 2. Add an `authorid` column to the `joke` table
-- 3. Enforce referential integrity with a FOREIGN KEY ... ON DELETE CASCADE
--
-- Run this in phpMyAdmin (SQL tab) with the COMP1841 database selected.
-- ============================================================================

USE COMP1841;

-- ---------------------------------------------------------------------------
-- 1. The author table (slide 8)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS author (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Some sample data (slide 8: "Or use the PHP MyAdmin GUI and then add some records")
INSERT INTO author (name, email) VALUES
('Kevin Yank', 'thatguy@kevinyank.com'),
('Joan Smith', 'joan@example.com');

-- ---------------------------------------------------------------------------
-- 2. Add the authorid column to the joke table (slide 9)
--    Added as NULL first, because the old jokes do not have an author yet.
-- ---------------------------------------------------------------------------
ALTER TABLE joke
  ADD COLUMN authorid INT NULL AFTER image;

-- Every joke that existed before must point at a real author row
UPDATE joke SET authorid = 1 WHERE authorid IS NULL;

ALTER TABLE joke
  MODIFY authorid INT NOT NULL;

-- ---------------------------------------------------------------------------
-- 3. Referential integrity (slides 15-23)
--    The joke table now links to the author table with a foreign key.
--    ON DELETE CASCADE = when an author is deleted, their jokes go too.
-- ---------------------------------------------------------------------------
ALTER TABLE joke
  ADD CONSTRAINT fk_joke_author
  FOREIGN KEY (authorid) REFERENCES author(id)
  ON DELETE CASCADE
  ON UPDATE CASCADE;

-- ---------------------------------------------------------------------------
-- Handy checks
-- ---------------------------------------------------------------------------
SHOW CREATE TABLE joke;
SELECT joke.id, joke.joketext, joke.jokedate, joke.authorid, author.name
  FROM joke
  INNER JOIN author ON joke.authorid = author.id
  ORDER BY joke.jokedate DESC;
