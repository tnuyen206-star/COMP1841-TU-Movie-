-- Week 4 joke table for COMP1841 database (XAMPP localhost)
-- Run this in phpMyAdmin SQL tab if the joke table is missing
USE COMP1841;

DROP TABLE IF EXISTS joke;

CREATE TABLE joke (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  joketext TEXT NOT NULL,
  jokedate DATE NOT NULL,
  image VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO joke (joketext, jokedate, image) VALUES
('How many programmers does it take to change a light bulb? None, that is a hardware problem.', '2025-09-01', 'star.png'),
('Why did the programmer quit his job? He did not get arrays.', '2025-09-15', 'minnie.jpg'),
('Why do programmers prefer dark mode? Because light attracts bugs!', '2025-10-01', 'beach.jpeg'),
('There are only 10 kinds of people: those who understand binary and those who do not.', '2025-10-10', 'logo.png'),
('A SQL query walks into a bar, sees two tables and asks... Mind if I JOIN you?', '2026-10-13', 'star.png');
