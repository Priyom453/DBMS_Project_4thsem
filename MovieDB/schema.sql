-- ============================================================
-- CineDB Full Project Schema + Sample Data
-- Drop old database and reimport fresh
-- ============================================================

DROP DATABASE IF EXISTS moviedb;
CREATE DATABASE moviedb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE moviedb;

-- ============================================================
-- USERS
-- ============================================================
CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  is_active TINYINT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- USER BADGES
-- ============================================================
CREATE TABLE user_badges (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  badge_name VARCHAR(100) NOT NULL,
  badge_icon VARCHAR(20) DEFAULT '🏅',
  earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_badge (user_id, badge_name),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ============================================================
-- GENRES
-- ============================================================
CREATE TABLE genres (
  genre_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

-- ============================================================
-- DIRECTORS
-- ============================================================
CREATE TABLE directors (
  director_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  nationality VARCHAR(100) DEFAULT '',
  birth_year INT DEFAULT NULL,
  bio TEXT DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- ACTORS
-- ============================================================
CREATE TABLE actors (
  actor_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  nationality VARCHAR(100) DEFAULT '',
  birth_year INT DEFAULT NULL,
  bio TEXT DEFAULT '',
  photo VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- MOVIES
-- ============================================================
CREATE TABLE movies (
  movie_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  release_year INT DEFAULT NULL,
  release_date DATE DEFAULT NULL,
  duration_min INT DEFAULT 0,
  language VARCHAR(50) DEFAULT 'English',
  certificate VARCHAR(10) DEFAULT 'PG',
  director_id INT DEFAULT NULL,
  status ENUM('Released','Upcoming','Cancelled','Archived') DEFAULT 'Released',
  box_office BIGINT DEFAULT 0,
  description TEXT DEFAULT '',
  poster VARCHAR(255) DEFAULT NULL,
  trailer_url VARCHAR(255) DEFAULT '',
  avg_rating DECIMAL(3,1) DEFAULT 0,
  rating_count INT DEFAULT 0,
  view_count INT DEFAULT 0,
  trending_score DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (director_id) REFERENCES directors(director_id) ON DELETE SET NULL
);

-- ============================================================
-- MOVIE GENRES
-- ============================================================
CREATE TABLE movie_genres (
  movie_id INT NOT NULL,
  genre_id INT NOT NULL,
  PRIMARY KEY (movie_id, genre_id),
  FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE,
  FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE CASCADE
);

-- ============================================================
-- MOVIE ACTORS
-- ============================================================
CREATE TABLE movie_actors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  movie_id INT NOT NULL,
  actor_id INT NOT NULL,
  role_name VARCHAR(150) DEFAULT '',
  UNIQUE KEY unique_cast (movie_id, actor_id),
  FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE,
  FOREIGN KEY (actor_id) REFERENCES actors(actor_id) ON DELETE CASCADE
);

-- ============================================================
-- RATINGS
-- ============================================================
CREATE TABLE ratings (
  rating_id INT AUTO_INCREMENT PRIMARY KEY,
  movie_id INT NOT NULL,
  user_id INT NOT NULL,
  reviewer VARCHAR(100) DEFAULT '',
  score DECIMAL(3,1) NOT NULL,
  review_text TEXT DEFAULT '',
  is_approved TINYINT DEFAULT 1,
  rated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ============================================================
-- WATCHLIST & FAVORITES
-- ============================================================
CREATE TABLE watchlist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  movie_id INT NOT NULL,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_wl (user_id, movie_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE
);

CREATE TABLE favorites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  movie_id INT NOT NULL,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_fav (user_id, movie_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE
);

-- ============================================================
-- CINEMAS & SHOWTIMES
-- ============================================================
CREATE TABLE cinemas (
  cinema_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  location VARCHAR(255) DEFAULT '',
  total_seats INT DEFAULT 100
);

CREATE TABLE showtimes (
  showtime_id INT AUTO_INCREMENT PRIMARY KEY,
  movie_id INT NOT NULL,
  cinema_id INT NOT NULL,
  show_date DATE NOT NULL,
  show_time TIME NOT NULL,
  seats_total INT DEFAULT 100,
  seats_available INT DEFAULT 100,
  price_normal DECIMAL(8,2) DEFAULT 150,
  price_vip DECIMAL(8,2) DEFAULT 300,
  price_premium DECIMAL(8,2) DEFAULT 500,
  status ENUM('Active','Inactive','Housefull') DEFAULT 'Active',
  FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE,
  FOREIGN KEY (cinema_id) REFERENCES cinemas(cinema_id) ON DELETE CASCADE
);

-- ============================================================
-- BOOKINGS
-- ============================================================
CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_ref VARCHAR(20) NOT NULL UNIQUE,
  user_id INT NOT NULL,
  showtime_id INT NOT NULL,
  seat_type ENUM('Normal','VIP','Premium') DEFAULT 'Normal',
  num_seats INT DEFAULT 1,
  total_price DECIMAL(10,2) DEFAULT 0,
  status ENUM('Confirmed','Cancelled','Completed') DEFAULT 'Confirmed',
  booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (showtime_id) REFERENCES showtimes(showtime_id) ON DELETE CASCADE
);

-- ============================================================
-- POLLS
-- ============================================================
CREATE TABLE polls (
  poll_id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255) NOT NULL,
  is_active TINYINT DEFAULT 1,
  created_by INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
);

CREATE TABLE poll_options (
  option_id INT AUTO_INCREMENT PRIMARY KEY,
  poll_id INT NOT NULL,
  movie_id INT DEFAULT NULL,
  option_text VARCHAR(200) DEFAULT '',
  vote_count INT DEFAULT 0,
  FOREIGN KEY (poll_id) REFERENCES polls(poll_id) ON DELETE CASCADE,
  FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE SET NULL
);

CREATE TABLE poll_votes (
  vote_id INT AUTO_INCREMENT PRIMARY KEY,
  poll_id INT NOT NULL,
  option_id INT NOT NULL,
  user_id INT NOT NULL,
  voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_vote (poll_id, user_id),
  FOREIGN KEY (poll_id) REFERENCES polls(poll_id) ON DELETE CASCADE,
  FOREIGN KEY (option_id) REFERENCES poll_options(option_id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ============================================================
-- NEWS FEED
-- ============================================================
CREATE TABLE news_feed (
  news_id INT AUTO_INCREMENT PRIMARY KEY,
  movie_id INT DEFAULT NULL,
  series_id INT DEFAULT NULL,
  title VARCHAR(255) NOT NULL,
  content TEXT DEFAULT '',
  posted_by INT DEFAULT NULL,
  posted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE SET NULL,
  FOREIGN KEY (posted_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- ============================================================
-- AUDIT LOG
-- ============================================================
CREATE TABLE audit_log (
  log_id INT AUTO_INCREMENT PRIMARY KEY,
  operation ENUM('INSERT','UPDATE','DELETE') NOT NULL,
  table_name VARCHAR(50) NOT NULL,
  record_id INT DEFAULT NULL,
  old_data TEXT DEFAULT NULL,
  new_data TEXT DEFAULT NULL,
  changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- SERIES
-- ============================================================
CREATE TABLE series (
  series_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT DEFAULT '',
  start_year INT DEFAULT NULL,
  end_year INT DEFAULT NULL,
  status ENUM('Ongoing','Ended','Upcoming','Cancelled') DEFAULT 'Ongoing',
  language VARCHAR(50) DEFAULT 'English',
  certificate VARCHAR(10) DEFAULT 'PG',
  poster VARCHAR(255) DEFAULT NULL,
  trailer_url VARCHAR(255) DEFAULT '',
  avg_rating DECIMAL(3,1) DEFAULT 0,
  rating_count INT DEFAULT 0,
  view_count INT DEFAULT 0,
  trending_score DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE series_genres (
  series_id INT NOT NULL,
  genre_id INT NOT NULL,
  PRIMARY KEY (series_id, genre_id),
  FOREIGN KEY (series_id) REFERENCES series(series_id) ON DELETE CASCADE,
  FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE CASCADE
);

CREATE TABLE series_episodes (
  episode_id INT AUTO_INCREMENT PRIMARY KEY,
  series_id INT NOT NULL,
  season INT DEFAULT 1,
  episode_no INT DEFAULT 1,
  title VARCHAR(200) DEFAULT '',
  duration_min INT DEFAULT 45,
  air_date DATE DEFAULT NULL,
  description TEXT DEFAULT '',
  FOREIGN KEY (series_id) REFERENCES series(series_id) ON DELETE CASCADE
);

CREATE TABLE series_actors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  series_id INT NOT NULL,
  actor_id INT NOT NULL,
  role_name VARCHAR(150) DEFAULT '',
  UNIQUE KEY unique_series_cast (series_id, actor_id),
  FOREIGN KEY (series_id) REFERENCES series(series_id) ON DELETE CASCADE,
  FOREIGN KEY (actor_id) REFERENCES actors(actor_id) ON DELETE CASCADE
);

CREATE TABLE series_ratings (
  rating_id INT AUTO_INCREMENT PRIMARY KEY,
  series_id INT NOT NULL,
  user_id INT NOT NULL,
  reviewer VARCHAR(100) DEFAULT '',
  score DECIMAL(3,1) NOT NULL,
  review_text TEXT DEFAULT '',
  is_approved TINYINT DEFAULT 1,
  rated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (series_id) REFERENCES series(series_id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE series_watchlist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  series_id INT NOT NULL,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_swl (user_id, series_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (series_id) REFERENCES series(series_id) ON DELETE CASCADE
);

CREATE TABLE series_favorites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  series_id INT NOT NULL,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_sfav (user_id, series_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (series_id) REFERENCES series(series_id) ON DELETE CASCADE
);

-- ============================================================
-- VIEWS
-- ============================================================

CREATE OR REPLACE VIEW v_movie_summary AS
SELECT
  m.movie_id, m.title, m.release_year, m.release_date,
  m.duration_min, m.language, m.certificate, m.status,
  m.box_office, m.description, m.poster, m.trailer_url,
  m.avg_rating, m.rating_count, m.view_count, m.trending_score,
  m.created_at,
  d.name AS director,
  d.director_id,
  GROUP_CONCAT(DISTINCT g.name ORDER BY g.name SEPARATOR ', ') AS genres
FROM movies m
LEFT JOIN directors d ON m.director_id = d.director_id
LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
LEFT JOIN genres g ON mg.genre_id = g.genre_id
WHERE m.status != 'Archived'
GROUP BY m.movie_id;

CREATE OR REPLACE VIEW v_trending AS
SELECT * FROM v_movie_summary
WHERE status = 'Released'
ORDER BY trending_score DESC, avg_rating DESC, view_count DESC
LIMIT 10;

CREATE OR REPLACE VIEW v_series_summary AS
SELECT
  s.series_id, s.title, s.description, s.start_year, s.end_year,
  s.status, s.language, s.certificate, s.poster, s.trailer_url,
  s.avg_rating, s.rating_count, s.view_count, s.trending_score, s.created_at,
  GROUP_CONCAT(DISTINCT g.name ORDER BY g.name SEPARATOR ', ') AS genres,
  COUNT(DISTINCT se.episode_id) AS episode_count,
  COUNT(DISTINCT se.season) AS season_count
FROM series s
LEFT JOIN series_genres sg ON s.series_id = sg.series_id
LEFT JOIN genres g ON sg.genre_id = g.genre_id
LEFT JOIN series_episodes se ON s.series_id = se.series_id
GROUP BY s.series_id;

CREATE OR REPLACE VIEW v_booking_summary AS
SELECT
  b.booking_id, b.booking_ref, b.user_id, b.showtime_id,
  b.seat_type, b.num_seats, b.total_price, b.booked_at,
  b.status AS booking_status,
  u.username,
  m.title AS movie_title,
  c.name AS cinema_name,
  c.location,
  st.show_date,
  st.show_time
FROM bookings b
JOIN users u ON b.user_id = u.user_id
JOIN showtimes st ON b.showtime_id = st.showtime_id
JOIN movies m ON st.movie_id = m.movie_id
JOIN cinemas c ON st.cinema_id = c.cinema_id;

CREATE OR REPLACE VIEW v_leaderboard AS
SELECT
  u.user_id, u.username,
  COUNT(DISTINCT r.rating_id) AS review_count,
  COUNT(DISTINCT r.movie_id) AS movies_reviewed,
  ROUND(AVG(r.score), 1) AS avg_score
FROM users u
LEFT JOIN ratings r ON u.user_id = r.user_id
WHERE u.role = 'user'
GROUP BY u.user_id
ORDER BY review_count DESC, avg_score DESC;

-- ============================================================
-- TRIGGERS
-- ============================================================

DELIMITER //

CREATE TRIGGER after_rating_insert
AFTER INSERT ON ratings FOR EACH ROW
BEGIN
  UPDATE movies SET
    avg_rating = (SELECT ROUND(AVG(score),1) FROM ratings WHERE movie_id = NEW.movie_id AND is_approved=1),
    rating_count = (SELECT COUNT(*) FROM ratings WHERE movie_id = NEW.movie_id AND is_approved=1)
  WHERE movie_id = NEW.movie_id;
END//

CREATE TRIGGER after_rating_delete
AFTER DELETE ON ratings FOR EACH ROW
BEGIN
  UPDATE movies SET
    avg_rating = COALESCE((SELECT ROUND(AVG(score),1) FROM ratings WHERE movie_id = OLD.movie_id AND is_approved=1),0),
    rating_count = (SELECT COUNT(*) FROM ratings WHERE movie_id = OLD.movie_id AND is_approved=1)
  WHERE movie_id = OLD.movie_id;
END//

CREATE TRIGGER after_poll_vote
AFTER INSERT ON poll_votes FOR EACH ROW
BEGIN
  UPDATE poll_options SET vote_count = vote_count + 1 WHERE option_id = NEW.option_id;
END//

CREATE TRIGGER after_series_rating_insert
AFTER INSERT ON series_ratings FOR EACH ROW
BEGIN
  UPDATE series SET
    avg_rating = (SELECT ROUND(AVG(score),1) FROM series_ratings WHERE series_id = NEW.series_id AND is_approved=1),
    rating_count = (SELECT COUNT(*) FROM series_ratings WHERE series_id = NEW.series_id AND is_approved=1)
  WHERE series_id = NEW.series_id;
END//

CREATE TRIGGER after_series_rating_delete
AFTER DELETE ON series_ratings FOR EACH ROW
BEGIN
  UPDATE series SET
    avg_rating = COALESCE((SELECT ROUND(AVG(score),1) FROM series_ratings WHERE series_id = OLD.series_id AND is_approved=1),0),
    rating_count = (SELECT COUNT(*) FROM series_ratings WHERE series_id = OLD.series_id AND is_approved=1)
  WHERE series_id = OLD.series_id;
END//

CREATE TRIGGER audit_movies_update
AFTER UPDATE ON movies FOR EACH ROW
BEGIN
  INSERT INTO audit_log (operation, table_name, record_id, old_data, new_data)
  VALUES ('UPDATE', 'movies', OLD.movie_id,
    CONCAT('title=',OLD.title,',status=',OLD.status),
    CONCAT('title=',NEW.title,',status=',NEW.status));
END//

CREATE TRIGGER audit_movies_delete
AFTER DELETE ON movies FOR EACH ROW
BEGIN
  INSERT INTO audit_log (operation, table_name, record_id, old_data)
  VALUES ('DELETE', 'movies', OLD.movie_id, CONCAT('title=',OLD.title));
END//

DELIMITER ;

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- GENRES
INSERT INTO genres (name) VALUES
('Action'),('Adventure'),('Animation'),('Biography'),('Comedy'),
('Crime'),('Documentary'),('Drama'),('Fantasy'),('Horror'),
('Musical'),('Mystery'),('Romance'),('Sci-Fi'),('Sport'),
('Thriller'),('War'),('Western'),('Family'),('History');

-- USERS (password = SHA256 of 'admin123' and 'john123')
INSERT INTO users (username, email, password, role, is_active) VALUES
('admin', 'admin@cinedb.com', SHA2('admin123',256), 'admin', 1),
('john', 'john@cinedb.com', SHA2('john123',256), 'user', 1),
('sarah', 'sarah@cinedb.com', SHA2('sarah123',256), 'user', 1),
('mike', 'mike@cinedb.com', SHA2('mike123',256), 'user', 1);

-- BADGES
INSERT INTO user_badges (user_id, badge_name, badge_icon) VALUES
(2,'First Login','🎬'),(3,'First Login','🎬'),(4,'First Login','🎬');

-- DIRECTORS
INSERT INTO directors (name, nationality, birth_year, bio) VALUES
('Christopher Nolan','British-American',1970,'Known for complex, mind-bending narratives and practical special effects. Director of Inception, Interstellar and The Dark Knight trilogy.'),
('Bong Joon-ho','South Korean',1969,'Academy Award winning director of Parasite. Known for blending genres and sharp social commentary.'),
('Steven Spielberg','American',1946,'One of the most influential filmmakers in cinema history. Known for Schindler List, Jaws and Indiana Jones.'),
('Martin Scorsese','American',1942,'Iconic director known for crime dramas including Goodfellas, The Departed and Taxi Driver.'),
('Quentin Tarantino','American',1963,'Known for nonlinear storytelling, dark humor and stylized violence in films like Pulp Fiction and Kill Bill.');

-- ACTORS
INSERT INTO actors (name, nationality, birth_year, bio) VALUES
('Leonardo DiCaprio','American',1974,'Academy Award winning actor known for The Revenant, Titanic and Inception.'),
('Cillian Murphy','Irish',1976,'Known for Peaky Blinders and his Oscar winning role in Oppenheimer.'),
('Song Kang-ho','South Korean',1967,'South Korea most acclaimed actor, known for Parasite and Memories of Murder.'),
('Anne Hathaway','American',1982,'Academy Award winning actress known for Les Miserables and The Dark Knight Rises.'),
('Matthew McConaughey','American',1969,'Known for Interstellar, Dallas Buyers Club and True Detective.');

-- MOVIES
INSERT INTO movies (title, release_year, release_date, duration_min, language, director_id, status, box_office, description, trailer_url, certificate, avg_rating, rating_count, view_count, trending_score) VALUES
('Inception', 2010, '2010-07-16', 148, 'English', 1, 'Released', 836848102, 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.', 'https://www.youtube.com/watch?v=YoHD9XEInc0', 'PG', 8.8, 3, 120, 95.5),
('The Dark Knight', 2008, '2008-07-18', 152, 'English', 1, 'Released', 1004558444, 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.', 'https://www.youtube.com/watch?v=EXeTwQWrcwY', '12A', 9.0, 3, 150, 98.0),
('Parasite', 2019, '2019-05-30', 132, 'Korean', 2, 'Released', 258773645, 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.', 'https://www.youtube.com/watch?v=5xH0HfJHsaY', '15', 8.5, 2, 90, 88.0),
('Interstellar', 2014, '2014-11-07', 169, 'English', 1, 'Released', 701729206, 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity survival.', 'https://www.youtube.com/watch?v=zSWdZVtXT7E', 'PG', 8.6, 2, 110, 90.0),
('The Wolf of Wall Street', 2013, '2013-12-25', 180, 'English', 4, 'Released', 392000694, 'Based on the true story of Jordan Belfort, from his rise to a wealthy stock-broker living the high life to his fall involving crime, corruption and the federal government.', '', '18', 8.2, 1, 80, 75.0),
('Pulp Fiction', 1994, '1994-10-14', 154, 'English', 5, 'Released', 213928762, 'The lives of two mob hitmen, a boxer, a gangster and his wife, and a pair of diner bandits intertwine in four tales of violence and redemption.', '', '18', 8.9, 1, 95, 85.0),
('Oppenheimer', 2023, '2023-07-21', 180, 'English', 1, 'Released', 952000000, 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb during World War II.', 'https://www.youtube.com/watch?v=uYPbbksJxIg', '15', 8.4, 1, 200, 96.0),
('Avengers: Endgame', 2026, '2026-09-15', 150, 'English', 3, 'Upcoming', 0, 'The epic conclusion to the Infinity Saga. Earth mightiest heroes must assemble once more to undo the damage caused by Thanos.', '', 'PG', 0, 0, 0, 0);

-- MOVIE GENRES
INSERT INTO movie_genres (movie_id, genre_id) VALUES
(1,14),(1,1),(1,9),   -- Inception: Sci-Fi, Action, Fantasy
(2,1),(2,6),(2,16),   -- Dark Knight: Action, Crime, Thriller
(3,8),(3,16),(3,6),   -- Parasite: Drama, Thriller, Crime
(4,14),(4,1),(4,8),   -- Interstellar: Sci-Fi, Action, Drama
(5,4),(5,8),(5,6),    -- Wolf: Biography, Drama, Crime
(6,6),(6,8),(6,16),   -- Pulp Fiction: Crime, Drama, Thriller
(7,4),(7,8),(7,17),   -- Oppenheimer: Biography, Drama, History
(8,1),(8,2),(8,14);   -- Avengers: Action, Adventure, Sci-Fi

-- MOVIE ACTORS
INSERT INTO movie_actors (movie_id, actor_id, role_name) VALUES
(1,1,'Dom Cobb'),
(2,2,'Dr. Jonathan Crane'),
(3,3,'Kim Ki-taek'),
(4,5,'Cooper'),
(4,4,'Brand'),
(5,1,'Jordan Belfort'),
(7,2,'J. Robert Oppenheimer');

-- CINEMAS
INSERT INTO cinemas (name, location, total_seats) VALUES
('PVR Cinemas','Mall Road, Delhi',120),
('INOX Multiplex','MG Road, Mumbai',100),
('Cinepolis','Phoenix Mall, Bangalore',150),
('AMC Theaters','Times Square, New York',200),
('Cineworld','Leicester Square, London',180);

-- SHOWTIMES
INSERT INTO showtimes (movie_id, cinema_id, show_date, show_time, seats_total, seats_available, price_normal, price_vip, price_premium, status) VALUES
(1,1,'2026-06-25','10:00:00',120,85,150,300,500,'Active'),
(2,2,'2026-06-25','14:00:00',100,73,180,350,600,'Active'),
(1,1,'2026-06-25','18:00:00',120,60,150,300,500,'Active'),
(3,1,'2026-06-25','20:00:00',120,50,150,300,500,'Active'),
(4,3,'2026-06-26','19:30:00',150,100,200,400,700,'Active'),
(2,4,'2026-06-28','14:40:00',100,100,250,500,750,'Active'),
(7,5,'2026-06-27','17:00:00',180,120,220,450,800,'Active'),
(6,2,'2026-06-29','20:00:00',100,80,160,320,550,'Active');

-- RATINGS
INSERT INTO ratings (movie_id, user_id, reviewer, score, review_text, is_approved) VALUES
(1,2,'john',9.0,'Mind-blowing concept and execution. Nolan at his best!',1),
(1,3,'sarah',8.5,'Visually stunning with a complex but rewarding story.',1),
(1,4,'mike',9.0,'One of the best films ever made. Watch it twice!',1),
(2,2,'john',9.5,'The Joker is the best villain ever put on screen.',1),
(2,3,'sarah',9.0,'Heath Ledger was absolutely phenomenal.',1),
(2,4,'mike',8.5,'A masterpiece of superhero cinema.',1),
(3,2,'john',8.5,'Brilliant social commentary wrapped in a thriller.',1),
(3,3,'sarah',8.5,'Deserved every Oscar it won.',1),
(4,2,'john',9.0,'Emotionally powerful and visually breathtaking.',1),
(4,3,'sarah',8.0,'Great film but a bit long.',1),
(5,4,'mike',8.2,'DiCaprio at his wildest and best.',1),
(6,2,'john',8.9,'A timeless classic that still holds up perfectly.',1),
(7,3,'sarah',8.4,'Three hours flew by. Cillian Murphy was outstanding.',1);

-- POLLS
INSERT INTO polls (question, is_active, created_by) VALUES
('Which Nolan film is the greatest?', 1, 1),
('Best movie of 2023?', 1, 1);

INSERT INTO poll_options (poll_id, movie_id, option_text, vote_count) VALUES
(1,1,'Inception',45),
(1,2,'The Dark Knight',78),
(1,4,'Interstellar',32),
(2,7,'Oppenheimer',60),
(2,NULL,'Barbie',45),
(2,NULL,'Spider-Man: Across the Spider-Verse',30);

-- NEWS
INSERT INTO news_feed (movie_id, title, content, posted_by) VALUES
(7,1,'Oppenheimer wins 7 Oscars including Best Picture','Christopher Nolan epic historical drama Oppenheimer swept the 2024 Academy Awards, winning Best Picture, Best Director, Best Actor and four more awards.'),
(2,1,'The Dark Knight tops greatest films poll again','Christopher Nolan The Dark Knight has once again topped a major poll of the greatest films ever made, with Heath Ledger posthumous Oscar winning performance cited as the highlight.'),
(8,1,'Avengers Endgame sequel announced for 2026','Marvel Studios has officially announced a new Avengers film set for release in late 2026, promising to bring back beloved characters from across the MCU.'),
(NULL,1,'CineDB now features Series tracking','We are excited to announce that CineDB now supports full TV series tracking. Browse, rate and add series to your watchlist today!');

-- SERIES
INSERT INTO series (title, description, start_year, end_year, status, language, certificate, avg_rating, rating_count, view_count, trending_score) VALUES
('Breaking Bad','A high school chemistry teacher diagnosed with inoperable lung cancer turns to manufacturing and selling methamphetamine in order to secure his family future.',2008,2013,'Ended','English','18',9.5,2,300,99.0),
('Stranger Things','When a young boy disappears, his mother, a police chief and his friends must confront terrifying supernatural forces in order to get him back.',2016,NULL,'Ongoing','English','15',8.7,1,250,92.0),
('Game of Thrones','Nine noble families fight for control of the mythical land of Westeros while an ancient enemy returns after being dormant for millennia.',2011,2019,'Ended','English','18',8.5,1,280,89.0),
('The Crown','Follows the political rivalries and romance of Queen Elizabeth II reign and the events that shaped the second half of the twentieth century.',2016,2023,'Ended','English','PG',8.2,1,180,78.0),
('Dark','A family saga with a supernatural twist, set in a German town where the disappearance of two young children exposes the relationships among four families.',2017,2020,'Ended','German','15',8.8,1,160,82.0);

-- SERIES GENRES
INSERT INTO series_genres (series_id, genre_id) VALUES
(1,6),(1,16),(1,8),   -- Breaking Bad: Crime, Thriller, Drama
(2,14),(2,9),(2,16),  -- Stranger Things: Sci-Fi, Fantasy, Thriller
(3,9),(3,8),(3,1),    -- Game of Thrones: Fantasy, Drama, Action
(4,8),(4,4),(4,17),   -- The Crown: Drama, Biography, History
(5,14),(5,16),(5,8);  -- Dark: Sci-Fi, Thriller, Drama

-- SERIES EPISODES
INSERT INTO series_episodes (series_id, season, episode_no, title, duration_min, air_date) VALUES
-- Breaking Bad S1
(1,1,1,'Pilot',58,'2008-01-20'),
(1,1,2,'Cat in the Bag',48,'2008-01-27'),
(1,1,3,'And the Bag in the River',48,'2008-02-10'),
(1,1,4,'Cancer Man',48,'2008-02-17'),
(1,1,5,'Gray Matter',48,'2008-02-24'),
(1,1,6,'Crazy Handful of Nothin',48,'2008-03-02'),
(1,1,7,'A No-Rough-Stuff-Type Deal',48,'2008-03-09'),
-- Breaking Bad S2
(1,2,1,'Seven Thirty-Seven',47,'2009-03-08'),
(1,2,2,'Grilled',47,'2009-03-15'),
(1,2,3,'Bit by a Dead Bee',47,'2009-03-22'),
-- Stranger Things S1
(2,1,1,'The Vanishing of Will Byers',47,'2016-07-15'),
(2,1,2,'The Weirdo on Maple Street',55,'2016-07-15'),
(2,1,3,'Holly, Jolly',51,'2016-07-15'),
(2,1,4,'The Body',55,'2016-07-15'),
(2,1,5,'The Flea and the Acrobat',58,'2016-07-15'),
-- Game of Thrones S1
(3,1,1,'Winter is Coming',62,'2011-04-17'),
(3,1,2,'The Kingsroad',56,'2011-04-24'),
(3,1,3,'Lord Snow',58,'2011-05-01'),
(3,1,4,'Cripples, Bastards, and Broken Things',56,'2011-05-08'),
-- Dark S1
(5,1,1,'Secrets',51,'2017-12-01'),
(5,1,2,'Lies',52,'2017-12-01'),
(5,1,3,'Past and Present',51,'2017-12-01');

-- SERIES ACTORS
INSERT INTO series_actors (series_id, actor_id, role_name) VALUES
(2,1,'Jim Hopper');

-- SERIES RATINGS
INSERT INTO series_ratings (series_id, user_id, reviewer, score, review_text, is_approved) VALUES
(1,2,'john',9.5,'The greatest TV show ever made. Walter White is the best character in television history.',1),
(1,3,'sarah',9.5,'Absolutely perfect from start to finish.',1),
(2,4,'mike',8.7,'So nostalgic and thrilling. Can not wait for the next season.',1),
(3,2,'john',8.5,'First 7 seasons are incredible. Last season was disappointing but overall a masterpiece.',1),
(4,3,'sarah',8.2,'Beautifully produced and acted. Olivia Colman is sensational.',1),
(5,4,'mike',8.8,'The most complex and rewarding TV show I have ever watched.',1);

-- UPDATE movie avg_rating manually since triggers fire on insert
UPDATE movies SET avg_rating=8.8, rating_count=3 WHERE movie_id=1;
UPDATE movies SET avg_rating=9.0, rating_count=3 WHERE movie_id=2;
UPDATE movies SET avg_rating=8.5, rating_count=2 WHERE movie_id=3;
UPDATE movies SET avg_rating=8.5, rating_count=2 WHERE movie_id=4;
UPDATE movies SET avg_rating=8.2, rating_count=1 WHERE movie_id=5;
UPDATE movies SET avg_rating=8.9, rating_count=1 WHERE movie_id=6;
UPDATE movies SET avg_rating=8.4, rating_count=1 WHERE movie_id=7;

-- UPDATE series avg_rating
UPDATE series SET avg_rating=9.5, rating_count=2 WHERE series_id=1;
UPDATE series SET avg_rating=8.7, rating_count=1 WHERE series_id=2;
UPDATE series SET avg_rating=8.5, rating_count=1 WHERE series_id=3;
UPDATE series SET avg_rating=8.2, rating_count=1 WHERE series_id=4;
UPDATE series SET avg_rating=8.8, rating_count=1 WHERE series_id=5;

-- UPDATE poll vote counts
UPDATE poll_options SET vote_count=45 WHERE option_id=1;
UPDATE poll_options SET vote_count=78 WHERE option_id=2;
UPDATE poll_options SET vote_count=32 WHERE option_id=3;
UPDATE poll_options SET vote_count=60 WHERE option_id=4;
UPDATE poll_options SET vote_count=45 WHERE option_id=5;
UPDATE poll_options SET vote_count=30 WHERE option_id=6;
