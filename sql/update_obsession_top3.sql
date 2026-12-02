-- Update Obsession (id = 25) to match official 2026 Curry Barker film & set as Top 3 Trending
-- Keep Sister Sister 2 (id = 2) in the database catalog, moved outside Top Trending (is_hot = 0)
USE `tu_movies`;

UPDATE `movies`
SET
  `title` = 'Obsession',
  `type` = 'Movie',
  `genre_id` = 15,
  `country_id` = 1,
  `release_year` = 2026,
  `duration` = 109,
  `age_rating` = 'R',
  `score_10` = 8.0,
  `creator` = 'Curry Barker',
  `casts` = 'Michael Johnston, Inde Navarrette, Cooper Tomlinson, Megan Lawless, Andy Richter, Haley Fitzgerald, Darin Toonder',
  `image_url` = '/COMP1841/cw/assets/posters/obsession.jpeg',
  `description` = 'Baron "Bear" Bailey breaks a novelty charm to force his co-worker Nikki Freeman to love him, but the supernatural compulsion warps her mind into violent obsession, trapping him in a nightmare he cannot wish away.\n\n"You wanted this, you wished for this. But baby, we can fix this."',
  `soundtrack` = 'Original Motion Picture Score · Obsession (2026)',
  `is_hot` = 1
WHERE `id` = 25;

-- Keep Sister Sister 2 in full library, outside Top Trending
UPDATE `movies`
SET `is_hot` = 0
WHERE `id` = 2;

-- Update the 10 new reviews for Obsession (id = 25) to match Curry Barker's film
UPDATE `reviews` SET `comment` = 'Curry Barker turns a cursed One Wish Willow novelty toy into one of the most terrifying cautionary horror tales of 2026. Chilling perfection.' WHERE `id` = 270;
UPDATE `reviews` SET `comment` = 'Inde Navarrette steals every single frame as Nikki Freeman—going from sweet co-worker to an unhinged, terrifying force of obsession.' WHERE `id` = 271;
UPDATE `reviews` SET `comment` = 'Michael Johnston sells Bear Bailey''s mounting panic so convincingly. You feel trapped inside his apartment right alongside him.' WHERE `id` = 272;
UPDATE `reviews` SET `comment` = 'That candlelit ritual sequence and the chilling "baby, we can fix this" shift made my whole theater gasp in unison.' WHERE `id` = 273;
UPDATE `reviews` SET `comment` = 'Smart psychological thriller mixed with genuinely disturbing supernatural horror. Cooper Tomlinson and Andy Richter add great texture too.' WHERE `id` = 274;
UPDATE `reviews` SET `comment` = 'Be careful what you wish for! Tight 109-minute runtime with zero wasted scenes and escalating dread in every reel.' WHERE `id` = 275;
UPDATE `reviews` SET `comment` = 'Unsettling sound design and claustrophobic framing inside Bear''s house—you never know which shadow Nikki is hiding behind.' WHERE `id` = 276;
UPDATE `reviews` SET `comment` = 'After Milk & Serial, Curry Barker proves he is a major new horror voice. Brilliant pacing from awkward romance to pure nightmare.' WHERE `id` = 277;
UPDATE `reviews` SET `comment` = 'Dark, twisted, and surprisingly darkly funny in its bleakest moments. Megan Lawless and Haley Fitzgerald round out a sharp ensemble.' WHERE `id` = 278;
UPDATE `reviews` SET `comment` = 'An unforgettable supernatural descent. That glowing title aesthetic and the twisted ending linger in your head for days.' WHERE `id` = 279;
