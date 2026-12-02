USE tu_movies;

-- Run once. If you already have a video_url column, skip the first statement.
-- Add an optional video file/stream URL for entries that play a film or MV.
ALTER TABLE movies ADD COLUMN video_url VARCHAR(500) NULL AFTER image_url;
-- Allow music videos as a format alongside Movie and Series.
ALTER TABLE movies MODIFY type ENUM('Movie','Series','Music Video') NOT NULL;
