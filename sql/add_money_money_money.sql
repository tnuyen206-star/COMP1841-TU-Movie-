USE tu_movies;

-- Adds "Money Money Money" by CORTIS as a featured Music Video entry.
-- The video file is served from assets/videos/money-money-money.mp4
-- and the poster frame from assets/posters/money-money-money.png.

INSERT INTO genres (name)
SELECT 'Music' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM genres WHERE name = 'Music');

INSERT INTO movies (title, type, genre_id, country_id, release_year, duration, image_url, description, is_hot, video_url)
SELECT
  'Money Money Money',
  'Music Video',
  (SELECT id FROM genres    WHERE name = 'Music'),
  (SELECT id FROM countries WHERE name = 'South Korea'),
  2026,
  3,
  '/COMP1841/cw/assets/posters/money-money-money.png',
  'CORTIS — “Money Money Money”. A trending Korean music video released in 2026, following CORTIS through a high-octane, style-drenched visual world.',
  1,
  '/COMP1841/cw/assets/videos/money-money-money.mp4'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Money Money Money' AND type = 'Music Video');
