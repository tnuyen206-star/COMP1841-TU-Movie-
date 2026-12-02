USE tu_movies;
INSERT IGNORE INTO countries (name) VALUES ('China');
INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot)
SELECT 'Doctor X: Mafia in White','Series',2,id,2026,60,'/COMP1841/cw/assets/doctorX.jpg','A gifted doctor is drawn into a dangerous medical conspiracy.',1 FROM countries WHERE name='South Korea' AND NOT EXISTS (SELECT 1 FROM movies WHERE title='Doctor X: Mafia in White');
