-- MariaDB dump 10.19  Distrib 10.4.28-MariaDB, for osx10.10 (x86_64)
--
-- Host: localhost    Database: tu_movies
-- ------------------------------------------------------
-- Server version	10.4.28-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sent_to_email` varchar(190) DEFAULT NULL,
  `delivery_status` varchar(50) DEFAULT 'saved',
  `delivery_note` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `countries` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `countries`
--

LOCK TABLES `countries` WRITE;
/*!40000 ALTER TABLE `countries` DISABLE KEYS */;
INSERT INTO `countries` VALUES (7,'China'),(6,'France'),(8,'Italy'),(4,'Japan'),(2,'South Korea'),(5,'United Kingdom'),(1,'United States'),(3,'Vietnam');
/*!40000 ALTER TABLE `countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_logs`
--

DROP TABLE IF EXISTS `email_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `recipient` varchar(190) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `sender` varchar(190) NOT NULL,
  `method` varchar(50) NOT NULL DEFAULT 'mail',
  `status` varchar(50) NOT NULL DEFAULT 'sent',
  `error_message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_logs`
--

LOCK TABLES `email_logs` WRITE;
/*!40000 ALTER TABLE `email_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `email_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `favorites` (
  `user_id` int(10) unsigned NOT NULL,
  `movie_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`,`movie_id`),
  KEY `fk_favorite_movie` (`movie_id`),
  CONSTRAINT `fk_favorite_movie` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_favorite_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
INSERT INTO `favorites` VALUES (1,27,'2026-11-08 02:24:29'),(2,1,'2026-11-03 02:38:05'),(2,16,'2026-11-27 15:40:43'),(2,27,'2026-11-27 15:40:26');
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `genres`
--

DROP TABLE IF EXISTS `genres`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `genres` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `genres`
--

LOCK TABLES `genres` WRITE;
/*!40000 ALTER TABLE `genres` DISABLE KEYS */;
INSERT INTO `genres` VALUES (1,'Action'),(6,'Adventure'),(9,'Animation'),(11,'Biography'),(10,'Comedy'),(18,'Crime'),(2,'Drama'),(8,'Fantasy'),(13,'Horror'),(14,'Medical Drama'),(16,'Music'),(15,'Psychological Thriller'),(4,'Romance'),(3,'Science Fiction'),(12,'Sports'),(7,'Superhero'),(5,'Thriller'),(17,'Western');
/*!40000 ALTER TABLE `genres` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movies`
--

DROP TABLE IF EXISTS `movies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) NOT NULL,
  `type` enum('Movie','Series','Music Video') NOT NULL,
  `genre_id` int(10) unsigned NOT NULL,
  `country_id` int(10) unsigned NOT NULL,
  `release_year` smallint(5) unsigned NOT NULL,
  `duration` smallint(5) unsigned NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `description` text NOT NULL,
  `is_hot` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `casts` varchar(500) DEFAULT NULL,
  `creator` varchar(255) DEFAULT NULL,
  `age_rating` varchar(20) DEFAULT 'PG-13',
  `trailer_url` varchar(500) DEFAULT NULL,
  `score_10` decimal(3,1) DEFAULT 9.5,
  `soundtrack` varchar(255) DEFAULT NULL,
  `backdrop_url` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_movie_genre` (`genre_id`),
  KEY `fk_movie_country` (`country_id`),
  CONSTRAINT `fk_movie_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`),
  CONSTRAINT `fk_movie_genre` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movies`
--

LOCK TABLES `movies` WRITE;
/*!40000 ALTER TABLE `movies` DISABLE KEYS */;
INSERT INTO `movies` VALUES (1,'Doctor-X: The Movie','Movie',2,4,2024,128,'/COMP1841/cw/assets/doctorX.jpg',NULL,'Surgeon Michiko Daimon faces the final and most dangerous challenge of her career.',1,'2026-10-28 03:42:12','Ryoko Yonekura, Kei Tanaka, Yuki Uchida, Katsumi Takahashi','Naoki Tamura, Makoto Matsuda','16+',NULL,9.5,'Doctor-X Original Soundtrack · Kousuke Sawada',NULL),(2,'Sister Sister 2','Movie',2,3,2023,115,'/COMP1841/cw/assets/posters/sister-sister.jpeg',NULL,'A stylish period drama inspired by the legendary friendship and rivalry of Ba Tra and Tu Nhi.',1,'2026-10-28 03:42:12','Minh Hằng, Ngọc Trinh, NSƯT Kim Phương, Lê Giang','Vũ Ngọc Đãng, Will Vũ','18+',NULL,9.4,'Original Motion Picture Soundtrack · Chị Chị Em Em 2',NULL),(4,'The Bear','Series',2,1,2025,30,'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=700&q=85',NULL,'A gifted chef returns to Chicago to take over his family restaurant and find a new way forward.',1,'2026-10-28 03:42:12','Jeremy Allen White, Ebon Moss-Bachrach, Ayo Edebiri, Lionel Boyce','Christopher Storer','18+',NULL,9.7,'The Bear Official Soundtrack · Sufjan Stevens, Wilco',NULL),(5,'Dune: Part Two','Movie',3,1,2024,166,'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&w=700&q=85',NULL,'Paul Atreides joins forces with Chani and the Fremen for a fateful journey across the desert planet.',0,'2026-10-28 03:42:12','Timothée Chalamet, Zendaya, Rebecca Ferguson, Javier Bardem, Austin Butler','Denis Villeneuve, Frank Herbert','PG-13',NULL,9.8,'Original Motion Picture Soundtrack · Hans Zimmer',NULL),(6,'Shōgun','Series',1,4,2024,60,'https://images.unsplash.com/photo-1528360983277-13d401cdc186?auto=format&fit=crop&w=700&q=85',NULL,'In seventeenth-century Japan, dangerous alliances determine the fate of an entire nation.',0,'2026-10-28 03:42:12','Hiroyuki Sanada, Cosmo Jarvis, Anna Sawai, Tadanobu Asano','Rachel Kondo, Justin Marks','18+',NULL,9.8,'Shōgun Original Soundtrack · Atticus Ross, Leopold Ross',NULL),(7,'The Gentlemen','Series',1,5,2024,55,'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=700&q=85',NULL,'A young aristocrat inherits a hidden cannabis empire and enters a sophisticated criminal world.',0,'2026-10-28 03:42:12','Theo James, Kaya Scodelario, Daniel Ings, Vinnie Jones','Guy Ritchie','18+',NULL,9.5,'The Gentlemen Series Soundtrack · Christopher Benstead',NULL),(8,'Anatomy of a Fall','Movie',5,6,2023,151,'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=700&q=85',NULL,'A writer stands trial after her husband dies under mysterious circumstances.',0,'2026-10-28 03:42:12','Sandra Hüller, Swann Arlaud, Milo Machado-Graner, Antoine Reinartz','Justine Triet, Arthur Harari','16+',NULL,9.5,'Original Motion Picture Soundtrack · Pinetop Perkins',NULL),(13,'Doctor X: Mafia in White','Series',2,2,2026,60,'/COMP1841/cw/assets/posters/doctor-x-mafia-in-white.png',NULL,'A gifted doctor is drawn into a dangerous medical conspiracy in this South Korean medical thriller from the Doctor-X universe.',1,'2026-10-28 03:49:25','Ryoko Yonekura, Lee Dong-wook, Yuki Uchida','Naoki Tamura, Kim Eun-hee','16+',NULL,9.6,'Doctor X: Special Drama OST · Kousuke Sawada',NULL),(16,'Spider-Man: Brand New Day','Movie',7,1,2026,105,'/COMP1841/cw/assets/posters/spider-man-brand-new-day.png',NULL,'Peter Parker continues his life as Spider-Man. After everyone forgets who he is, Peter lives alone and fights crime in New York City. He faces new dangers while trying to protect other people.',1,'2026-10-29 16:05:59','Tom Holland, Zendaya, Jacob Batalon, Mark Ruffalo','Destin Daniel Cretton, Kevin Feige','PG-13',NULL,9.6,'Original Motion Picture Soundtrack · Michael Giacchino',NULL),(17,'The Odyssey','Movie',8,1,2026,169,'/COMP1841/cw/assets/posters/the-odyssey.jpeg',NULL,'The film follows Odysseus on his long journey home after the Trojan War. He faces dangerous creatures and many difficult challenges. His greatest goal is to return to his family.',0,'2026-10-29 16:05:59','Hugh Jackman, Charlize Theron, Ralph Fiennes, Dev Patel','Umberto Pasolini, Homer','PG-13',NULL,9.4,'The Odyssey Symphonic Suite · Howard Shore',NULL),(18,'Toy Story 5','Movie',9,1,2026,96,'/COMP1841/cw/assets/posters/toy-story-5.jpeg',NULL,'Woody, Buzz Lightyear, and their friends face a new challenge. Children are spending more time with technology, so the toys must find their place in a changing world. The film explores friendship and growing up.',1,'2026-10-29 16:05:59','Tom Hanks, Tim Allen, Joan Cusack, Tony Hale','Andrew Stanton, Pete Docter','G',NULL,9.5,'Original Motion Picture Soundtrack · Randy Newman',NULL),(19,'Michael','Movie',11,1,2026,128,'/COMP1841/cw/assets/posters/michael.jpeg',NULL,'The film tells the story of Michael Jackson\'s life and music career. It follows his journey from a young performer to one of the world\'s most famous pop stars. The film also shows important moments in his career.',0,'2026-10-29 16:05:59','Jaafar Jackson, Colman Domingo, Nia Long, Miles Teller','Antoine Fuqua, John Logan','PG-13',NULL,9.6,'The Music of Michael Jackson · Quincy Jones, John Powell',NULL),(20,'The Super Mario Galaxy Movie','Movie',9,1,2026,94,'/COMP1841/cw/assets/posters/the-super-mario-galaxy-movie.jpeg',NULL,'Mario and his friends travel through space and explore amazing worlds. They face new challenges and exciting adventures. The film is inspired by the popular Super Mario video games.',1,'2026-10-29 16:05:59','Chris Pratt, Anya Taylor-Joy, Charlie Day, Jack Black, Brie Larson','Aaron Horvath, Michael Jelenic, Shigeru Miyamoto','PG',NULL,9.7,'Super Mario Galaxy Original Soundtrack · Mahito Yokota, Koji Kondo',NULL),(21,'The Devil Wears Prada 2','Movie',10,1,2026,109,'/COMP1841/cw/assets/posters/the-devil-wears-prada-2.jpeg',NULL,'Miranda Priestly returns to the fashion industry. She faces new challenges as the media world changes. Andy Sachs and other familiar characters also return, bringing new stories about fashion, work, and ambition.',0,'2026-10-29 16:05:59','Meryl Streep, Anne Hathaway, Emily Blunt, Stanley Tucci','David Frankel, Aline Brosh McKenna','PG-13',NULL,9.4,'Original Motion Picture Soundtrack · Theodore Shapiro',NULL),(22,'Project Hail Mary','Movie',3,1,2026,132,'/COMP1841/cw/assets/posters/project-hail-mary.jpeg',NULL,'Ryland Grace wakes up alone on a spaceship with no memory of how he got there. He slowly discovers that he has an important mission to save Earth. He must use the scientific knowledge to solve a dangerous problem.',0,'2026-10-29 16:05:59','Ryan Gosling, Sandra Hüller, Milana Vayntrub','Phil Lord, Christopher Miller, Andy Weir','PG-13',NULL,9.7,'Original Motion Picture Soundtrack · Daniel Pemberton',NULL),(23,'Pegasus 3','Movie',12,7,2026,120,'/COMP1841/cw/assets/posters/pegasus-3.jpeg',NULL,'The film continues the story of a racing driver who faces new challenges in his career. He must work hard, improve his skills, and compete against strong rivals. The story combines exciting races with funny moments.',0,'2026-10-29 16:05:59','Shen Teng, Fan Chengcheng, Yin Zheng, Zhang Benyu','Han Han','PG',NULL,9.5,'Pegasus 3 Original Rally Soundtrack',NULL),(24,'Minions & Monsters','Movie',9,1,2026,95,'/COMP1841/cw/assets/posters/minions-monsters.jpeg',NULL,'The Minions go on a new adventure involving monsters. Their funny ideas often lead to unexpected problems. The film offers silly humor, exciting situations, and fun for the whole family.',1,'2026-10-29 16:05:59','Pierre Coffin, Steve Carell, Taraji P. Henson','Kyle Balda, Brad Ableson','PG',NULL,9.2,'Minions & Monsters Funky Soundtrack · Heitor Pereira',NULL),(25,'Obsession','Movie',13,1,2026,100,'/COMP1841/cw/assets/posters/obsession.svg',NULL,'The film explores obsession and dangerous desires. As the story develops, the characters face frightening situations and unexpected consequences.',0,'2026-10-29 16:05:59','Florence Pugh, Cillian Murphy, Paul Mescal','Ari Aster, Jonathan Glazer','18+',NULL,9.4,'Original Chilling Score · Colin Stetson',NULL),(26,'Sister Sister','Movie',15,3,2026,105,'/COMP1841/cw/assets/posters/sister-sister.jpeg',NULL,'Thien Kim is a wealthy woman who meets a young woman named Bao Nhi. She decides to help her, but Bao Nhi\'s arrival changes her life and marriage. Secrets, lies, and hidden motives slowly come to light.',1,'2026-10-29 16:05:59','Thanh Hằng, Chi Pu, Lãnh Thanh','Kathy Uyên','18+',NULL,9.4,'Original Motion Picture Soundtrack · Chị Chị Em Em',NULL),(27,'Money Money Money','Music Video',16,2,2026,3,'/COMP1841/cw/assets/posters/money-money-money-cover.png','/COMP1841/cw/assets/videos/money-money-money.mp4','CORTIS — “Money Money Money”. A trending Korean music video released in 2026, following CORTIS through a high-octane, style-drenched visual world.',1,'2026-11-03 04:30:52','CORTIS & Team Dancers','CORTIS, HYBE / Big Hit Music','PG',NULL,9.8,'Money Money Money (Original Single) · CORTIS',NULL),(28,'Django Unchained','Movie',17,1,2012,165,'/COMP1841/cw/assets/posters/django-unchained.jpg',NULL,'With the help of a German bounty-hunter, a freed slave sets out to rescue his wife from a brutal Mississippi plantation owner.',1,'2026-11-27 15:32:41','Jamie Foxx, Christoph Waltz, Leonardo DiCaprio, Kerry Washington, Samuel L. Jackson','Quentin Tarantino','R',NULL,9.6,'Original Motion Picture Soundtrack · Ennio Morricone, Luis Bacalov',NULL),(29,'One Flew Over the Cuckoo\'s Nest','Movie',2,1,1975,133,'/COMP1841/cw/assets/posters/one-flew-over-the-cuckoos-nest.jpg',NULL,'In the Fall of 1963, a Korean War veteran and criminal pleads insanity and is admitted to a mental institution, where he rallies the patients against the tyrannical nurse Ratched.',1,'2026-11-27 15:32:41','Jack Nicholson, Louise Fletcher, Will Sampson, Danny DeVito, Brad Dourif','Miloš Forman, Bo Goldman, Ken Kesey','R',NULL,9.7,'Original Score · Jack Nitzsche',NULL),(30,'The Godfather','Movie',18,1,1972,175,'/COMP1841/cw/assets/posters/the-godfather.jpg',NULL,'The aging patriarch of an organized crime dynasty in postwar New York transfers control of his clandestine empire to his reluctant youngest son.',1,'2026-11-27 15:32:41','Marlon Brando, Al Pacino, James Caan, Robert Duvall, Diane Keaton','Francis Ford Coppola, Mario Puzo','R',NULL,9.7,'Original Motion Picture Soundtrack · Nino Rota',NULL),(31,'Life Is Beautiful','Movie',10,8,1997,116,'/COMP1841/cw/assets/posters/life-is-beautiful.jpg',NULL,'When an open-minded Jewish librarian and his son become victims of the Holocaust, he uses a perfect mixture of will, humor, and imagination to protect his son from the dangers around their camp.',1,'2026-11-27 15:32:41','Roberto Benigni, Nicoletta Braschi, Giorgio Cantarini, Giustino Durano','Roberto Benigni, Vincenzo Cerami','PG-13',NULL,9.7,'Original Motion Picture Soundtrack · Nicola Piovani',NULL),(32,'Joker','Movie',15,1,2019,122,'/COMP1841/cw/assets/posters/joker.jpg',NULL,'During the 1980s, a failed stand-up comedian is driven to insanity and turns to a life of crime and chaos in Gotham City while becoming an infamous psychopathic crime figure.',1,'2026-11-27 15:32:41','Joaquin Phoenix, Robert De Niro, Zazie Beetz, Frances Conroy, Brett Cullen','Todd Phillips, Scott Silver','R',NULL,9.6,'Original Motion Picture Soundtrack · Hildur Guðnadóttir',NULL),(33,'Cách em 1 milimet','Movie',4,3,2024,95,'/COMP1841/cw/assets/posters/cach-em-1-milimet.jpg',NULL,'A tender coming-of-age journey of childhood friends growing up together in rural Vietnam, exploring the unspoken emotional distances that separate two souls.',1,'2026-11-27 15:32:41','Thế Anh, Thu Hà, Đức Hoàng, Quỳnh Chi & dàn diễn viên trẻ','VTV Film / Đạo diễn Trịnh Lê Phong','13+',NULL,9.7,'Official Drama OST · Ca khúc chủ đề VTV',NULL),(34,'Wednesday','Series',13,1,2022,45,'/COMP1841/cw/assets/posters/wednesday.jpg',NULL,'Smart, sarcastic and a little dead inside, Wednesday Addams investigates a monstrous murder spree while mastering her emerging psychic abilities and navigating quirky relationships at Nevermore Academy.',1,'2026-11-27 23:32:24','Jenna Ortega, Emma Myers, Hunter Doohan, Gwendoline Christie, Christina Ricci','Tim Burton, Alfred Gough, Miles Millar','TV-14',NULL,9.3,'Original Score by Danny Elfman & Chris Bacon','/COMP1841/cw/assets/posters/wednesday-backdrop.jpg');
/*!40000 ALTER TABLE `movies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `movie_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `reviewer` varchar(100) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `comment` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_review_movie` (`movie_id`),
  CONSTRAINT `fk_review_movie` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`rating` between 1 and 5)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (13,1,NULL,'Kenji Takahashi',5,'Ryoko Yonekura brings Daimon Michiko to the big screen with all her trademark swagger and surgical brilliance. The pacing never flags, and the operating room scenes are as intense as ever.','approved','2026-11-20 07:15:00'),(14,1,NULL,'Amanda Fletcher',4,'A satisfying cinematic finale for long-time fans of the series. The tension between hospital politics and pure medical ethics was executed with real drama.','approved','2026-11-21 02:30:00'),(15,1,NULL,'Marcus Brody',5,'High energy from start to finish! Seeing Michiko never fail on the big screen was pure joy and great cinema.','approved','2026-11-23 11:45:00'),(16,2,NULL,'Vivian Doan',5,'Minh Hang and Ngoc Trinh deliver mesmerizing performances with such sharp screen chemistry. The 1930s Saigon art direction and costume design are gorgeous.','approved','2026-11-18 03:20:00'),(17,2,NULL,'Julian Reed',4,'Twisted, glamorous, and full of high-stakes manipulation. A stylish drama that keeps you guessing who is playing who until the final act.','approved','2026-11-20 09:40:00'),(18,2,NULL,'Chloe Evans',5,'The cinematography alone makes this worth watching. Rich aesthetics and great tension throughout.','approved','2026-11-24 04:15:00'),(22,4,NULL,'David Miller',5,'The kinetic energy and anxiety of the kitchen are unmatched. Jeremy Allen White and the ensemble cast deliver some of the best performances on television today.','approved','2026-11-17 04:00:00'),(23,4,NULL,'Sarah Jenkins',5,'Heartbreaking, humorous, and raw. You can practically taste the dishes and feel the heat radiating off the stove in every scene.','approved','2026-11-21 12:20:00'),(24,4,NULL,'Leo Martinez',5,'Every episode is a masterclass in rhythm, sound design, and character development. Absolutely essential television.','approved','2026-11-24 14:40:00'),(25,5,NULL,'Alexander Wright',5,'A generational sci-fi triumph. Hans Zimmer\'s thunderous score paired with Greig Fraser\'s desert cinematography creates a truly hypnotic cinematic experience.','approved','2026-11-16 10:35:00'),(26,5,NULL,'Olivia Hayes',5,'Timothée Chalamet and Zendaya bring remarkable gravity to Paul and Chani. The scale of the sandworm sequences left the audience breathless.','approved','2026-11-20 06:50:00'),(27,5,NULL,'Kevin Durant',5,'Masterful direction by Denis Villeneuve. It expands upon the first film in every conceivable way — emotional, visceral, and epic.','approved','2026-11-23 15:10:00'),(28,6,NULL,'Michael Chang',5,'Hiroyuki Sanada commands every scene with quiet dignity and strategic brilliance. The political intrigue feels authentic, lethal, and deeply layered.','approved','2026-11-18 08:00:00'),(29,6,NULL,'Eleanor Vance',5,'Easily one of the finest historical epic series of the decade. The costume precision, language authenticity, and set detail are breathtaking.','approved','2026-11-21 05:45:00'),(30,6,NULL,'Robert Hayes',5,'Complex storytelling done with utter perfection. The subtle power struggles and philosophical dialogues are unforgettable.','approved','2026-11-25 01:30:00'),(31,7,NULL,'Oliver Clarke',5,'Guy Ritchie\'s signature British banter and aristocrat-meets-gangster wit at its peak! Theo James and Kaya Scodelario have unbeatable comedic and dramatic timing.','approved','2026-11-19 11:25:00'),(32,7,NULL,'Fiona Campbell',5,'Fast, stylish, hilarious, and packed with eccentric British underworld characters. Binged the entire season in one weekend.','approved','2026-11-22 07:10:00'),(33,7,NULL,'Jack Robinson',4,'Smart dialogue, sharp suits, and brilliant plot escalations. Pure entertainment from beginning to end.','approved','2026-11-24 09:55:00'),(34,8,NULL,'Claire Dupont',5,'Sandra Hüller gives an astonishing, emotionally ambiguous performance that lingers in your thoughts for days. An intellectually thrilling courtroom masterpiece.','approved','2026-11-17 07:30:00'),(35,8,NULL,'Harrison Wells',5,'The sound design and the realistic court arguments feel painfully authentic. It doesn\'t give you easy answers, which makes it all the more powerful.','approved','2026-11-21 10:15:00'),(36,8,NULL,'Maya Patel',4,'Intensely compelling from the very opening scene. A deeply human exploration of marriage, memory, and truth.','approved','2026-11-24 12:40:00'),(37,13,NULL,'Min-jun Kim',5,'A brilliant cross-border medical thriller! Daimon Michiko\'s relentless determination clashing with underground syndicates makes for edge-of-your-seat drama.','approved','2026-11-18 02:15:00'),(38,13,NULL,'Sarah L.',5,'Fast-paced medical procedures combined with ruthless political intrigue. Keeps you hooked from episode one to the finale.','approved','2026-11-22 04:30:00'),(39,13,NULL,'Daniel Cooper',5,'Incredible plot twists and intense surgical sequences. Michiko never fails to amaze!','approved','2026-11-25 07:00:00'),(40,16,NULL,'Lucas Walker',5,'A fantastic return to Spider-Man\'s street-level roots! Seeing Peter Parker navigate a fresh chapter in New York with new allies feels rejuvenating.','approved','2026-11-19 09:20:00'),(41,16,NULL,'Jessica Turner',4,'The web-slinging physics and hand-to-hand combat choreography are the best they\'ve been in years. Great emotional heart.','approved','2026-11-22 11:35:00'),(42,16,NULL,'Ryan Mitchell',5,'Exciting, witty, and emotionally resonant. Tom Holland continues to embody the heart and soul of Peter Parker perfectly.','approved','2026-11-25 13:10:00'),(43,17,NULL,'Christopher Cole',5,'An awe-inspiring adaptation of Homer\'s epic. The mythical sea creatures and the haunting encounters with the sirens are rendered with jaw-dropping visual flair.','approved','2026-11-18 06:40:00'),(44,17,NULL,'Natalie Brooks',5,'A sweeping, grand voyage about endurance, home, and destiny. The production values and orchestral score are colossal.','approved','2026-11-21 14:05:00'),(45,17,NULL,'Ethan Parker',4,'Visually breathtaking world-building that honors the classic mythology while keeping modern audiences completely riveted.','approved','2026-11-24 08:20:00'),(46,18,NULL,'Megan Sullivan',5,'Pixar somehow found another story that genuinely matters. Addressing how toys interact with modern electronic screens was both hilarious and deeply poignant.','approved','2026-11-19 04:25:00'),(47,18,NULL,'Thomas Bennett',5,'Brought tears to my eyes just like the earlier entries. Woody and Buzz\'s friendship remains timeless.','approved','2026-11-22 08:45:00'),(48,18,NULL,'Samantha Reed',4,'Warm, charming, visually stunning, and filled with inventive new toy characters that kids and adults will adore.','approved','2026-11-25 10:30:00'),(49,19,NULL,'Jordan Taylor',5,'Jaafar Jackson\'s portrayal of his uncle is uncanny — the vocal inflections, the stage presence, and the sheer charisma are astonishing.','approved','2026-11-17 12:10:00'),(50,19,NULL,'Brian Kelly',5,'A comprehensive and honest musical biopic that showcases the creative genius behind the greatest pop music ever recorded.','approved','2026-11-20 13:50:00'),(51,19,NULL,'Alicia Gomez',5,'The choreography in the rehearsal sequences gave me goosebumps. A magnificent tribute to the King of Pop.','approved','2026-11-23 09:30:00'),(52,20,NULL,'Tyler Foster',5,'Nintendo and Illumination created pure cosmic joy! Rosalina and the Lumas are animated beautifully, and the orchestral score is out of this world.','approved','2026-11-18 07:40:00'),(53,20,NULL,'Emily Watson',5,'A visual feast packed with celestial physics, vibrant planets, and wonderful humor. The entire theater erupted in applause.','approved','2026-11-21 09:15:00'),(54,20,NULL,'Andrew Scott',5,'Pure fun and spectacle for all generations. The gravity-bending action sequences are brilliantly creative.','approved','2026-11-24 06:50:00'),(55,21,NULL,'Victoria Sterling',5,'Meryl Streep and Anne Hathaway stepping back into Runway magazine feels like pure cinematic luxury. The fashion world satirized with sharp wit.','approved','2026-11-19 05:10:00'),(56,21,NULL,'Jonathan Gray',4,'Emily Blunt steals every scene she is in. The script is razor-sharp on the evolution of digital journalism and luxury culture.','approved','2026-11-22 10:00:00'),(57,21,NULL,'Grace Kelly',5,'Witty, glamorous, and surprisingly thoughtful about aging and legacy in high-stakes industries.','approved','2026-11-25 12:15:00'),(58,22,NULL,'Dr. Martin Vance',5,'An extraordinary sci-fi survival adventure! The friendship between Ryland Grace and Rocky is one of the most heartwarming bonds in science fiction history.','approved','2026-11-17 03:45:00'),(59,22,2,'Hannah',5,'Smart, scientifically grounded, and filled with laugh-out-loud optimism. Ryan Gosling was born to play this role.','approved','2026-11-20 11:20:00'),(60,22,NULL,'Lucas Graham',5,'A triumphant celebration of human and alien ingenuity. You will cheer, laugh, and wipe away tears.','approved','2026-11-23 14:00:00'),(61,23,NULL,'Wei Zhang',5,'The high-octane rally racing sequences filmed across treacherous mountain terrains are thrillingly shot. Han Han\'s comedy timing is as sharp as ever.','approved','2026-11-18 09:30:00'),(62,23,NULL,'Jason Lin',4,'Inspiring underdog sports story mixed with hilarious dry humor. The mechanical detail and engine roar in IMAX sound incredible.','approved','2026-11-21 06:15:00'),(63,23,NULL,'Eric Morrison',5,'Full of heart, perseverance, and genuine belly laughs. A fantastic continuation of Zhang Chi\'s rally dream.','approved','2026-11-24 10:40:00'),(64,24,NULL,'Laura Simmons',5,'My kids were laughing hysterically from the opening scene. Combining the goofy Minions with classic cinema monsters is a comedic goldmine.','approved','2026-11-19 03:00:00'),(65,24,NULL,'Nick Bradley',4,'Slapstick humor done right! Colorful, fast-paced, and full of clever pop culture Easter eggs that kept parents entertained too.','approved','2026-11-22 07:30:00'),(66,24,NULL,'Amber Ross',4,'Lighthearted family entertainment with nonstop silliness. Exactly what you want on a Friday movie night.','approved','2026-11-25 04:20:00'),(67,25,NULL,'Sean O\'Connor',5,'A slow-burn psychological descent into madness that keeps your heart pounding. The sound design alone induces absolute dread.','approved','2026-11-17 14:30:00'),(68,25,NULL,'Natalie Hughes',4,'Claustrophobic, stylish, and genuinely chilling. The lead actress gives a terrifyingly committed performance.','approved','2026-11-20 15:45:00'),(69,25,NULL,'Gabriel Diaz',5,'One of the most unnerving thrillers of recent years. Avoid all spoilers before walking in!','approved','2026-11-23 13:15:00'),(70,26,NULL,'An Le',5,'A dark, seductive neo-noir thriller with sharp twists and high production quality. Thanh Hang and Chi Pu hold the screen with intense magnetism.','approved','2026-11-18 11:00:00'),(71,26,NULL,'Christopher Ward',4,'The mood lighting, atmospheric score, and psychological tension keep you questioning motives until the very end.','approved','2026-11-21 12:40:00'),(72,26,NULL,'Linh Tran',5,'A thrilling ride through secrets and deception in modern Saigon. Highly recommended for fans of psychological drama.','approved','2026-11-24 15:00:00'),(73,27,2,'Hannah',5,'The bassline hits hard and the visual storytelling in this music video is next level. CORTIS delivered an instant classic with infectious choreography!','approved','2026-11-20 05:00:00'),(74,27,NULL,'Marcus Brody',5,'The retro-modern luxury cinematography, dynamic camera cuts, and catchy beat make this impossible not to replay. Easily one of the top releases this year!','approved','2026-11-21 08:30:00'),(75,27,NULL,'Sophia Chen',5,'Flawless production values! The neon palette and transition effects fit the mood perfectly. Total earworm.','approved','2026-11-23 12:10:00'),(76,27,NULL,'Liam Vance',5,'Smooth vocals, stylish visual aesthetics, and undeniable charisma. Deserves every bit of the trending spot!','approved','2026-11-25 11:00:00'),(77,28,NULL,'Marcus Vance',5,'Tarantino at his absolute finest. Christoph Waltz and Jamie Foxx share electrifying chemistry, and Leonardo DiCaprio gives an unforgettable performance as Calvin Candie.','approved','2026-11-21 07:00:00'),(78,28,NULL,'Liam Sterling',5,'Brilliantly written dialogue, iconic western shootouts, and an eclectic, adrenaline-pumping soundtrack. A bold, revenge-fueled cinematic masterpiece.','approved','2026-11-23 09:45:00'),(79,28,NULL,'Eleanor Wright',5,'Every scene crackles with tension and dark wit. The dinner scene at Candyland is legendary cinema history.','approved','2026-11-25 14:15:00'),(80,29,NULL,'David Miller',5,'Jack Nicholson\'s performance as Randle McMurphy is nothing short of transcendent. His rebel spirit against Louise Fletcher\'s cold, calculated Nurse Ratched is unforgettable.','approved','2026-11-20 08:20:00'),(81,29,NULL,'Emily Chen',5,'A timeless allegory of individuality fighting against institutional oppression. The emotional ending will move you to tears every single time.','approved','2026-11-22 10:35:00'),(82,29,NULL,'Chloe Davenport',5,'Flawless ensemble acting and poignant directing by Milos Forman. One of the rare films where every frame feels meaningful and human.','approved','2026-11-24 13:50:00'),(83,30,NULL,'James Thorne',5,'The gold standard of world cinema. Marlon Brando and Al Pacino deliver career-defining performances in this operatic tragedy of power and family loyalty.','approved','2026-11-21 04:30:00'),(84,30,NULL,'Sophia Miller',5,'Gordon Willis\'s shadowy cinematography and Nino Rota’s mournful score create an atmosphere that has never been matched in movie history.','approved','2026-11-23 11:15:00'),(85,30,NULL,'Robert Hayes',5,'A triumph in storytelling, character transformation, and pacing. Pacino\'s transition from idealistic veteran to cold Don Corleone is masterfully subtle.','approved','2026-11-25 15:00:00'),(86,31,NULL,'Elena Rostova',5,'Roberto Benigni crafted a miracle of a movie. Turning the darkest chapter in human history into an ode to paternal love, imagination, and hope is profoundly moving.','approved','2026-11-20 06:10:00'),(87,31,NULL,'Lucas Graham',5,'Heartbreaking and uplifting in equal measure. You will laugh through your tears during Guido\'s games for his son Giosuè. Truly unforgettable.','approved','2026-11-22 12:25:00'),(88,31,NULL,'Amanda Fletcher',5,'A masterpiece of European cinema that touches your deepest emotions. The final words spoken will stay with you forever.','approved','2026-11-24 09:40:00'),(89,32,NULL,'Julian Reed',5,'Joaquin Phoenix delivers an Oscar-worthy masterclass in psychological disintegration. The physical transformation, the painful laughter, and the descent into chaos are mesmerizing.','approved','2026-11-21 13:30:00'),(90,32,NULL,'Megan Sullivan',5,'Hildur Guðnadóttir\'s cello score haunts your soul throughout the entire film. A gritty, uncompromising character study of societal neglect.','approved','2026-11-23 15:15:00'),(91,32,NULL,'Brandon Lewis',5,'Visceral, disturbing, and profoundly impactful. The bathroom dance and the stairs sequence are modern cinematic poetry.','approved','2026-11-25 12:45:00'),(92,33,2,'Hannah',5,'A breathtakingly tender coming-of-age story that captures the bittersweet beauty of youth, gentle summer days, and unspoken romantic feelings.','approved','2026-11-21 09:00:00'),(93,33,NULL,'Minh Anh Nguyen',5,'The cinematography of rural Vietnamese landscapes bathed in golden afternoon sunlight is gorgeous. The emotional subtlety between the leads felt genuinely touching.','approved','2026-11-23 07:20:00'),(94,33,NULL,'Dylan Pham',5,'Warm, nostalgic, and deeply poetic. It reminds you of the quiet moments in your own youth where just one millimeter could change your whole world.','approved','2026-11-25 11:30:00'),(95,16,2,'uyn',2,'phim nay do qua','approved','2026-11-27 15:40:58'),(96,34,2,'Hannah',5,'Jenna Ortega is phenomenal as Wednesday! The cello scenes, the gothic atmosphere, and the witty deadpan humor make every single episode utterly addictive.','approved','2026-11-27 23:32:24'),(97,34,1,'admin',5,'Tim Burton vision blended with modern mystery storytelling. Outstanding costume design, stellar cinematography, and a soundtrack that stays in your head.','approved','2026-11-27 23:32:24'),(98,34,NULL,'Clara Bennett',5,'The chemistry between Wednesday and Enid is delightful. A masterclass in gothic fantasy mystery that appeals to both classic Addams Family fans and newcomers.','approved','2026-11-27 23:32:24');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `system_settings`
--

DROP TABLE IF EXISTS `system_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `system_settings` (
  `setting_key` varchar(64) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_settings`
--

LOCK TABLES `system_settings` WRITE;
/*!40000 ALTER TABLE `system_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `system_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(190) NOT NULL,
  `role` enum('member','admit') NOT NULL DEFAULT 'member',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$8Az6sPDxLnIrSFWr5/P/CufnXEOhhhb5oYcyt6iGqcLtu2eL4t2GS','admin@tumovie.local','admit','2026-11-01 14:36:05'),(2,'Hannah','$2y$10$TXKbLWE9.wJmehhFsiPk9OcmDR41Cd7Kx26/U7qM1SjgNixrxVeeK','hannah@tumovie.local','member','2026-11-01 14:36:05');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-28 15:31:08
