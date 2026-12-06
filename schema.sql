-- 1. Hapus database jika sudah ada (biar bersih)
DROP DATABASE IF EXISTS db_movie;

-- 2. Buat database baru
CREATE DATABASE db_movie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_movie;

-- 3. Tabel Users
CREATE TABLE users (
  user_id  INT AUTO_INCREMENT PRIMARY KEY,
  email    VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama     VARCHAR(100)
);

-- 4. Tabel Movies
CREATE TABLE movies (
  movie_id     INT AUTO_INCREMENT PRIMARY KEY,
  judul        VARCHAR(150) NOT NULL,
  genre        VARCHAR(50),
  sinopsis     TEXT,
  video_url    VARCHAR(500),
  is_available BOOLEAN DEFAULT TRUE
);

-- 5. Tabel Subscriptions
CREATE TABLE subscriptions (
  sub_id     INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  plan_name  VARCHAR(50),
  expires_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- 6. Tabel Watch Progress
CREATE TABLE watch_progress (
  user_id      INT NOT NULL,
  movie_id     INT NOT NULL,
  position_sec INT DEFAULT 0,
  PRIMARY KEY (user_id, movie_id),
  FOREIGN KEY (user_id)  REFERENCES users(user_id)  ON DELETE CASCADE,
  FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE
);

-- 7. Data Film Contoh
INSERT INTO movies (judul, genre, sinopsis, video_url, is_available) VALUES
('Inception',    'Sci-Fi', 'Pencuri mimpi yang mencuri rahasia.', 
 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', TRUE),
('Joker',        'Drama',  'Komedian gagal berubah jadi ikon.',   
 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', TRUE),
('Interstellar', 'Sci-Fi', 'Perjalanan mencari planet baru.',    
 'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4', TRUE);