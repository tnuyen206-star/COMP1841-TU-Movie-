-- Add movie titles from the COMP1841 coursework PDF list ("🎬 .pdf") into tu_movies.
-- Run AFTER sql/tu_movies.sql (and sql/add_trending_titles.sql) have been imported.

USE tu_movies;

-- Genres used by the PDF list that are not part of the base seed yet.
INSERT IGNORE INTO genres (name) VALUES
('Superhero'),
('Fantasy'),
('Animation'),
('Comedy'),
('Biography'),
('Sports'),
('Horror'),
('Medical Drama'),
('Psychological Thriller');

-- 1. Spider-Man: Brand New Day (2026) - USA - Action / Adventure / Superhero - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Spider-Man: Brand New Day','Movie',g.id,1,2026,105,'/COMP1841/cw/assets/posters/spider-man-brand-new-day.png','Peter Parker continues his life as Spider-Man. After everyone forgets who he is, Peter lives alone and fights crime in New York City. He faces new dangers while trying to protect other people.',1
FROM genres g
WHERE g.name='Superhero' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Spider-Man: Brand New Day');

-- 2. The Odyssey (2026) - USA - Action / Adventure / Fantasy - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'The Odyssey','Movie',g.id,1,2026,169,'/COMP1841/cw/assets/posters/the-odyssey.jpeg','The film follows Odysseus on his long journey home after the Trojan War. He faces dangerous creatures and many difficult challenges. His greatest goal is to return to his family.',0
FROM genres g
WHERE g.name='Fantasy' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='The Odyssey');

-- 3. Toy Story 5 (2026) - USA - Animation / Comedy / Family - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Toy Story 5','Movie',g.id,1,2026,96,'/COMP1841/cw/assets/posters/toy-story-5.jpeg','Woody, Buzz Lightyear, and their friends face a new challenge. Children are spending more time with technology, so the toys must find their place in a changing world. The film explores friendship and growing up.',1
FROM genres g
WHERE g.name='Animation' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Toy Story 5');

-- 4. Michael (2026) - USA - Biography / Music / Drama - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Michael','Movie',g.id,1,2026,128,'/COMP1841/cw/assets/posters/michael.jpeg','The film tells the story of Michael Jackson''s life and music career. It follows his journey from a young performer to one of the world''s most famous pop stars. The film also shows important moments in his career.',0
FROM genres g
WHERE g.name='Biography' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Michael');

-- 5. The Super Mario Galaxy Movie (2026) - USA - Animation / Adventure / Comedy - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'The Super Mario Galaxy Movie','Movie',g.id,1,2026,94,'/COMP1841/cw/assets/posters/the-super-mario-galaxy-movie.jpeg','Mario and his friends travel through space and explore amazing worlds. They face new challenges and exciting adventures. The film is inspired by the popular Super Mario video games.',1
FROM genres g
WHERE g.name='Animation' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='The Super Mario Galaxy Movie');

-- 6. The Devil Wears Prada 2 (2026) - USA - Comedy / Drama - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'The Devil Wears Prada 2','Movie',g.id,1,2026,109,'/COMP1841/cw/assets/posters/the-devil-wears-prada-2.jpeg','Miranda Priestly returns to the fashion industry. She faces new challenges as the media world changes. Andy Sachs and other familiar characters also return, bringing new stories about fashion, work, and ambition.',0
FROM genres g
WHERE g.name='Comedy' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='The Devil Wears Prada 2');

-- 7. Project Hail Mary (2026) - USA - Science Fiction / Adventure / Drama - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Project Hail Mary','Movie',g.id,1,2026,132,'/COMP1841/cw/assets/posters/project-hail-mary.jpeg','Ryland Grace wakes up alone on a spaceship with no memory of how he got there. He slowly discovers that he has an important mission to save Earth. He must use the scientific knowledge to solve a dangerous problem.',0
FROM genres g
WHERE g.name='Science Fiction' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Project Hail Mary');

-- 8. Pegasus 3 (2026) - China - Comedy / Sports / Racing - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Pegasus 3','Movie',g.id,7,2026,120,'/COMP1841/cw/assets/posters/pegasus-3.jpeg','The film continues the story of a racing driver who faces new challenges in his career. He must work hard, improve his skills, and compete against strong rivals. The story combines exciting races with funny moments.',0
FROM genres g
WHERE g.name='Sports' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Pegasus 3');

-- 9. Minions & Monsters (2026) - USA - Animation / Comedy / Adventure - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Minions & Monsters','Movie',g.id,1,2026,95,'/COMP1841/cw/assets/posters/minions-monsters.jpeg','The Minions go on a new adventure involving monsters. Their funny ideas often lead to unexpected problems. The film offers silly humor, exciting situations, and fun for the whole family.',1
FROM genres g
WHERE g.name='Animation' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Minions & Monsters');

-- 10. Obsession (2026) - Country TBC - Horror / Thriller - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Obsession','Movie',g.id,1,2026,100,'/COMP1841/cw/assets/posters/obsession.svg','The film explores obsession and dangerous desires. As the story develops, the characters face frightening situations and unexpected consequences.',0
FROM genres g
WHERE g.name='Horror' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Obsession');

-- 11. Doctor X: Mafia in White (2026) - South Korea - Medical Drama - TV Series
-- (already present in the database with id 13, insert below is a no-op safeguard)
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Doctor X: Mafia in White','Series',g.id,2,2026,60,'/COMP1841/cw/assets/posters/doctor-x-mafia-in-white.png','Gye Su-jeong is a talented surgeon who works at a university hospital. She is skilled, confident, and determined to help her patients. However, she discovers corruption and power struggles inside the hospital. She must fight for what she believes is right.',1
FROM genres g
WHERE g.name='Medical Drama' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Doctor X: Mafia in White');

-- 12. Sister Sister / Chị Chị Em Em (2026) - Vietnam - Psychological Thriller / Drama - Movie
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Sister Sister','Movie',g.id,3,2026,105,'/COMP1841/cw/assets/posters/sister-sister.jpeg','Thien Kim is a wealthy woman who meets a young woman named Bao Nhi. She decides to help her, but Bao Nhi''s arrival changes her life and marriage. Secrets, lies, and hidden motives slowly come to light.',1
FROM genres g
WHERE g.name='Psychological Thriller' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Sister Sister');
