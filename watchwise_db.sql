-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 02, 2026 at 05:08 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `watchwise_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'img/admin-avatar.png',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `otp_code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `phone`, `password`, `profile_image`, `created_at`, `otp_code`, `otp_expiry`) VALUES
(1, 'Admin', 'moniibagda@gmail.com', '09925162691', '$2y$10$Lr6KjSyrMvKVmKdEMr0WDuaIMgRkKxN3GOXq6IJEqecCbkIEG5W72', 'img/admin/admin_1774976226.jpg', '2026-03-31 16:56:37', '113893', '2026-04-02 12:15:53');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `poster_url` text,
  `banner_url` text,
  `release_year` int DEFAULT NULL,
  `age_rating` varchar(20) DEFAULT NULL,
  `match_rating` int DEFAULT NULL,
  `trailer_url` text,
  `moods` text,
  `genre` varchar(255) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `cast_names` text,
  `status` varchar(30) NOT NULL DEFAULT 'Active',
  `video_path` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `content_type` enum('movie','series') NOT NULL DEFAULT 'movie',
  `total_seasons` int NOT NULL DEFAULT '0',
  `is_premium` tinyint(1) NOT NULL DEFAULT '0',
  `season_video_json` longtext,
  `parent_series_id` int DEFAULT NULL,
  `season_no` int DEFAULT NULL,
  `episode_no` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `category`, `title`, `description`, `poster_url`, `banner_url`, `release_year`, `age_rating`, `match_rating`, `trailer_url`, `moods`, `genre`, `duration`, `cast_names`, `status`, `video_path`, `created_at`, `content_type`, `total_seasons`, `is_premium`, `season_video_json`, `parent_series_id`, `season_no`, `episode_no`) VALUES
(2, 'movies', 'Inception', 'Inception on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/movies/inception.jpg', 'media/banners/movies/inception.jpg', 2012, 'U/A 16+', 92, '', 'sci-fi thriller', 'Sci-Fi, Thriller', '2h 28m', 'Leonardo DiCaprio, Joseph Gordon-Levitt', 'Active', 'media/videos/movies/inception.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(3, 'movies', 'Joker', 'Joker on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/movies/joker.jpg', 'media/banners/movies/joker.jpg', 2013, 'A', 93, '', 'crime drama', 'Crime, Drama', '2h 02m', 'Joaquin Phoenix, Robert De Niro', 'Active', 'media/videos/movies/joker.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(4, 'movies', 'Avengers Endgame', 'Avengers Endgame on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/movies/avengers-endgame.jpg', 'media/banners/movies/avengers-endgame.jpg', 2014, 'U', 94, '', 'action superhero', 'Action, Superhero', '3h 01m', 'Robert Downey Jr., Chris Evans', 'Active', 'media/videos/movies/avengers-endgame.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(5, 'movies', 'Spider-Man No Way Home', 'Spider-Man No Way Home on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/movies/spider-man-no-way-home.jpg', 'media/banners/movies/spider-man-no-way-home.jpg', 2015, 'U/A 13+', 95, '', 'action adventure', 'Action, Adventure', '2h 28m', 'Tom Holland, Zendaya', 'Active', 'media/videos/movies/spider-man-no-way-home.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(6, 'movies', 'Titanic', 'Titanic on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/movies/titanic.jpg', 'media/banners/movies/titanic.jpg', 2016, 'U/A 16+', 96, '', 'romance drama', 'Romance, Drama', '3h 14m', 'Leonardo DiCaprio, Kate Winslet', 'Active', 'media/videos/movies/titanic.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(7, 'movies', 'John Wick 4', 'John Wick 4 on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/movies/john-wick-4.jpg', 'media/banners/movies/john-wick-4.jpg', 2017, 'A', 97, '', 'action crime', 'Action, Crime', '2h 49m', 'Keanu Reeves, Donnie Yen', 'Active', 'media/videos/movies/john-wick-4.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(8, 'movies', 'Doctor Strange', 'Doctor Strange on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/movies/doctor-strange.jpg', 'media/banners/movies/doctor-strange.jpg', 2018, 'U', 98, '', 'fantasy superhero', 'Fantasy, Superhero', '2h 06m', 'Benedict Cumberbatch, Rachel McAdams', 'Active', 'media/videos/movies/doctor-strange.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(9, 'movies', 'Thor Love and Thunder', 'Thor Love and Thunder on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/movies/thor-love-and-thunder.jpg', 'media/banners/movies/thor-love-and-thunder.jpg', 2019, 'U/A 13+', 99, '', 'action fantasy', 'Action, Fantasy', '1h 59m', 'Chris Hemsworth, Natalie Portman', 'Active', 'media/videos/movies/thor-love-and-thunder.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(10, 'movies', 'Black Panther', 'Black Panther on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/movies/black-panther.jpg', 'media/banners/movies/black-panther.jpg', 2020, 'U/A 16+', 90, '', 'action adventure', 'Action, Adventure', '2h 14m', 'Chadwick Boseman, Letitia Wright', 'Active', 'media/videos/movies/black-panther.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(11, 'dramas', 'Breaking Bad', 'Breaking Bad on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/dramas/breaking-bad.jpg', 'media/banners/dramas/breaking-bad.jpg', 2011, 'U/A 13+', 91, '', 'crime drama', 'Crime, Drama', '5 Seasons', 'Bryan Cranston, Aaron Paul', 'Active', 'media/videos/dramas/breaking-bad.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(12, 'dramas', 'Money Heist', 'Money Heist on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/dramas/money-heist.jpg', 'media/banners/dramas/money-heist.jpg', 2012, 'U/A 16+', 92, '', 'crime thriller', 'Crime, Thriller', '5 Parts', 'Álvaro Morte, Úrsula Corberó', 'Active', 'media/videos/dramas/money-heist.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(13, 'dramas', 'Stranger Things', 'Stranger Things on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/dramas/stranger-things.jpg', 'media/banners/dramas/stranger-things.jpg', 2013, 'A', 93, '', 'sci-fi mystery', 'Sci-Fi, Mystery', '4 Seasons', 'Millie Bobby Brown, Finn Wolfhard', 'Active', 'media/videos/dramas/stranger-things.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(14, 'dramas', 'The Witcher', 'The Witcher on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/dramas/the-witcher.jpg', 'media/banners/dramas/the-witcher.jpg', 2014, 'U', 94, '', 'fantasy action', 'Fantasy, Action', '3 Seasons', 'Henry Cavill, Anya Chalotra', 'Active', 'media/videos/dramas/the-witcher.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(15, 'dramas', 'Wednesday', 'Wednesday on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/dramas/wednesday.jpg', 'media/banners/dramas/wednesday.jpg', 2015, 'U/A 13+', 95, '', 'fantasy mystery', 'Fantasy, Mystery', '1 Season', 'Jenna Ortega, Emma Myers', 'Active', 'media/videos/dramas/wednesday.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(16, 'dramas', 'Loki', 'Loki on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/dramas/loki.jpg', 'media/banners/dramas/loki.jpg', 2016, 'U/A 16+', 96, '', 'sci-fi adventure', 'Sci-Fi, Adventure', '2 Seasons', 'Tom Hiddleston, Owen Wilson', 'Active', 'media/videos/dramas/loki.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(17, 'dramas', 'Sherlock', 'Sherlock on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/dramas/sherlock.jpg', 'media/banners/dramas/sherlock.jpg', 2017, 'A', 97, '', 'crime mystery', 'Crime, Mystery', '4 Seasons', 'Benedict Cumberbatch, Martin Freeman', 'Active', 'media/videos/dramas/sherlock.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(18, 'dramas', 'Peaky Blinders', 'Peaky Blinders on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/dramas/peaky-blinders.jpg', 'media/banners/dramas/peaky-blinders.jpg', 2018, 'U', 98, '', 'crime drama', 'Crime, Drama', '6 Seasons', 'Cillian Murphy, Paul Anderson', 'Active', 'media/videos/dramas/peaky-blinders.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(20, 'dramas', 'Friends', 'Friends on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/dramas/friends.jpg', 'media/banners/dramas/friends.jpg', 2020, 'U/A 16+', 90, '', 'comedy drama', 'Comedy, Drama', '10 Seasons', 'Jennifer Aniston, Courteney Cox', 'Active', 'media/videos/dramas/friends.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(21, 'cartoons', 'Doraemon', 'Doraemon on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/doraemon.jpeg', 'media/banners/cartoons/doraemon.jpeg', 2011, 'U/A 13+', 91, '', 'kids comedy', 'Kids, Comedy', 'TV Show', 'Nobita, Doraemon', 'Active', 'media/videos/cartoons/doraemon.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(22, 'cartoons', 'Dragon Ball Z', 'Dragon Ball Z on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/dragon-ball-z.jpg', 'media/banners/cartoons/dragon-ball-z.jpg', 2012, 'U/A 16+', 92, '', 'anime action', 'Anime, Action', 'TV Show', 'Goku, Vegeta', 'Active', 'media/videos/cartoons/dragon-ball-z.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(23, 'cartoons', 'Frozen', 'Frozen on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/frozen.jpg', 'media/banners/cartoons/frozen.jpg', 2013, 'A', 93, '', 'animation family', 'Animation, Family', '1h 42m', 'Elsa, Anna', 'Active', 'media/videos/cartoons/frozen.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(24, 'cartoons', 'Minions', 'Minions on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/minions.jpg', 'media/banners/cartoons/minions.jpg', 2014, 'U', 94, '', 'animation comedy', 'Animation, Comedy', '1h 31m', 'Kevin, Stuart, Bob', 'Active', 'media/videos/cartoons/minions.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(25, 'cartoons', 'Kung Fu Panda', 'Kung Fu Panda on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/kung-fu-panda.jpg', 'media/banners/cartoons/kung-fu-panda.jpg', 2015, 'U/A 13+', 95, '', 'animation action', 'Animation, Action', '1h 35m', 'Po, Master Shifu', 'Active', 'media/videos/cartoons/kung-fu-panda.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(26, 'cartoons', 'Ben 10', 'Ben 10 on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/ben-10.jpg', 'media/banners/cartoons/ben-10.jpg', 2016, 'U/A 16+', 96, '', 'kids action', 'Kids, Action', 'TV Show', 'Ben Tennyson', 'Active', 'media/videos/cartoons/ben-10.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(27, 'cartoons', 'Scooby-Doo', 'Scooby-Doo on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/scooby-doo.jpg', 'media/banners/cartoons/scooby-doo.jpg', 2017, 'A', 97, '', 'kids mystery', 'Kids, Mystery', 'TV Show', 'Scooby, Shaggy', 'Active', 'media/videos/cartoons/scooby-doo.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(28, 'cartoons', 'Teen Titans', 'Teen Titans on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/teen-titans.jpg', 'media/banners/cartoons/teen-titans.jpg', 2018, 'U', 98, '', 'animation action', 'Animation, Action', 'TV Show', 'Robin, Raven', 'Active', 'media/videos/cartoons/teen-titans.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(29, 'cartoons', 'Shinchan', 'Shinchan on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/shinchan.jpg', 'media/banners/cartoons/shinchan.jpg', 2019, 'U/A 13+', 99, '', 'comedy kids', 'Comedy, Kids', 'TV Show', 'Shinchan', 'Active', 'media/videos/cartoons/shinchn.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(30, 'cartoons', 'Pokemon', 'Pokemon on WatchWise. Dynamic poster, banner and inline video player supported from admin panel.', 'media/images/cartoons/pokemon.jpeg', 'media/banners/cartoons/pokemon.jpeg', 2020, 'U/A 16+', 90, '', 'anime adventure', 'Anime, Adventure', 'TV Show', 'Ash, Pikachu', 'Active', 'media/videos/cartoons/pokemon.mp4', '2026-03-31 13:10:24', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(31, 'movies', 'avengers\r\n', '', 'media/images/movies/avengers-endgame.jpg\r\n', 'media/banners/movies/avengers-endgame.jpg', 0, '', 0, '', '', '', '', '', 'Active', 'aaa', '2026-03-31 17:07:27', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(33, 'cartoons', 'minions\r\n\r\n', 'Space exploration sci-fi movie', 'media/images/cartoons/minions.jpg\r\n\r\n', 'media/banners/cartoons/minions.jpg', 2014, 'U/A 13+', 97, '', 'space drama science', 'Sci-Fi', '2h 49m', 'Matthew McConaughey', 'Active', 'videos/interstellar.mp4', '2026-04-02 02:47:50', 'movie', 0, 0, NULL, NULL, NULL, NULL),
(34, 'dramas', 'sherlock\r\n', 'Mystery sci-fi drama series', 'media/images/dramas/sherlock.jpg\r\n', 'media/banners/dramas/sherlock.jpg', 2016, 'U/A 16+', 98, '', 'mystery thriller sci-fi', 'Drama', '45m / ep', 'Millie Bobby Brown', 'Active', 'videos/strangerthings.mp4', '2026-04-02 02:47:50', 'series', 4, 1, NULL, NULL, NULL, NULL),
(35, 'cartoons', 'shinchan', 'Dark comedy mystery series', 'media/images/cartoons/shinchan.jpg\r\n\r\n', 'media/banners/cartoons/shinchan.jpg', 2022, 'U/A 13+', 95, '', 'dark comedy mystery', 'Drama', '50m / ep', 'Jenna Ortega', 'Active', 'videos/wednesday.mp4', '2026-04-02 02:47:50', 'series', 1, 1, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `my_list`
--

CREATE TABLE `my_list` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `movie_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `my_list`
--

INSERT INTO `my_list` (`id`, `user_id`, `movie_id`, `created_at`) VALUES
(2, 1, 4, '2026-03-31 13:10:24'),
(3, 1, 12, '2026-03-31 13:10:24'),
(4, 2, 18, '2026-03-31 13:10:24'),
(5, 4, 12, '2026-03-31 13:32:16'),
(6, 6, 23, '2026-03-31 13:49:51'),
(7, 7, 29, '2026-03-31 14:31:53'),
(8, 7, 4, '2026-03-31 15:42:20'),
(27, 10, 7, '2026-04-02 14:09:09'),
(28, 12, 18, '2026-04-02 17:01:38'),
(29, 12, 29, '2026-04-02 17:02:17');

-- --------------------------------------------------------

--
-- Table structure for table `payment_records`
--

CREATE TABLE `payment_records` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `plan_id` int DEFAULT NULL,
  `subscription_id` int DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_status` varchar(50) NOT NULL DEFAULT 'Paid',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payment_records`
--

INSERT INTO `payment_records` (`id`, `user_id`, `plan_id`, `subscription_id`, `transaction_id`, `payment_method`, `amount`, `payment_status`, `paid_at`, `created_at`) VALUES
(1, 11, 16, 30, 'TXN1775146451543', 'Manual', 299.00, 'Paid', '2026-04-02 21:44:11', '2026-04-02 16:14:11'),
(2, 11, 16, 31, 'TXN1775146571880', 'Manual', 299.00, 'Paid', '2026-04-02 21:46:11', '2026-04-02 16:16:11'),
(3, 11, 16, 32, 'TXN1775146574613', 'Manual', 299.00, 'Paid', '2026-04-02 21:46:14', '2026-04-02 16:16:14'),
(4, 11, 16, 33, 'TXN1775146575964', 'Manual', 299.00, 'Paid', '2026-04-02 21:46:15', '2026-04-02 16:16:15'),
(5, 11, 16, 34, 'TXN1775146576272', 'Manual', 299.00, 'Paid', '2026-04-02 21:46:16', '2026-04-02 16:16:16'),
(6, 11, 16, 35, 'TXN1775146621328', 'Manual', 299.00, 'Paid', '2026-04-02 21:47:01', '2026-04-02 16:17:01'),
(7, 11, 16, 36, 'TXN1775146734209', 'Manual', 299.00, 'Paid', '2026-04-02 21:48:54', '2026-04-02 16:18:54'),
(8, 11, 16, 37, 'TXN1775146809372', 'Manual', 299.00, 'Paid', '2026-04-02 21:50:09', '2026-04-02 16:20:09'),
(9, 11, 17, 38, 'TXN1775146813145', 'Manual', 499.00, 'Paid', '2026-04-02 21:50:13', '2026-04-02 16:20:13'),
(10, 11, 18, 39, 'TXN1775146814825', 'Manual', 1300.00, 'Paid', '2026-04-02 21:50:14', '2026-04-02 16:20:14'),
(11, 11, 17, 40, 'TXN1775146818627', 'Manual', 499.00, 'Paid', '2026-04-02 21:50:18', '2026-04-02 16:20:18'),
(12, 11, 16, 41, 'TXN1775146820978', 'Manual', 299.00, 'Paid', '2026-04-02 21:50:20', '2026-04-02 16:20:20'),
(13, 11, 15, 42, 'TXN1775147051100', 'Manual', 149.00, 'Paid', '2026-04-02 21:54:11', '2026-04-02 16:24:11'),
(14, 11, 15, 43, 'TXN1775147053653', 'Manual', 149.00, 'Paid', '2026-04-02 21:54:13', '2026-04-02 16:24:13'),
(15, 11, 18, 44, 'TXN1775147162690', 'Manual', 1300.00, 'Paid', '2026-04-02 21:56:02', '2026-04-02 16:26:02'),
(16, 11, 16, 45, 'TXN1775147165780', 'Manual', 299.00, 'Paid', '2026-04-02 21:56:05', '2026-04-02 16:26:05'),
(17, 11, 16, 46, 'TXN1775147167755', 'Manual', 299.00, 'Paid', '2026-04-02 21:56:07', '2026-04-02 16:26:07'),
(18, 11, 16, 47, 'TXN1775147168733', 'Manual', 299.00, 'Paid', '2026-04-02 21:56:08', '2026-04-02 16:26:08'),
(19, 11, 16, 48, 'TXN1775147206611', 'Manual', 299.00, 'Paid', '2026-04-02 21:56:46', '2026-04-02 16:26:46'),
(20, 12, 16, 52, 'TXN1775148921669', 'Manual', 299.00, 'Paid', '2026-04-02 22:25:21', '2026-04-02 16:55:21'),
(21, 12, 16, 53, 'TXN1775148992677', 'Manual', 299.00, 'Paid', '2026-04-02 22:26:32', '2026-04-02 16:56:32'),
(22, 12, 16, 1, 'TXN1775149160249', 'Manual', 299.00, 'Paid', '2026-04-02 22:29:20', '2026-04-02 16:59:20');

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `profile_name` varchar(100) NOT NULL,
  `avatar_icon` varchar(20) DEFAULT 0xF09F91A4,
  `avatar_class` varchar(20) DEFAULT 'blue',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `profile_name`, `avatar_icon`, `avatar_class`, `created_at`) VALUES
(1, 1, 'Demo', '👤', 'blue', '2026-03-31 13:10:24'),
(2, 1, 'Kids', '🧒', 'cyan', '2026-03-31 13:10:24'),
(3, 2, 'Laxmi', '😊', 'purple', '2026-03-31 13:10:24'),
(4, 3, 'Hathila laxmi Laxmi', '👤', 'blue', '2026-03-31 13:31:02'),
(5, 4, 'mikki', '👤', 'blue', '2026-03-31 13:31:34'),
(6, 4, 'laxmi', '👤', 'cyan', '2026-03-31 13:31:57'),
(7, 5, 'Hathila laxmi Laxmi', '👤', 'blue', '2026-03-31 13:44:52'),
(8, 6, 'ko', '👤', 'blue', '2026-03-31 13:47:32'),
(9, 7, 'mini', '👤', 'blue', '2026-03-31 14:14:45'),
(12, 9, 'Admin', '👤', 'blue', '2026-04-01 07:33:46'),
(14, 10, 'laxmihathila', '👤', 'blue', '2026-04-02 13:58:55'),
(15, 11, 'mini', '👤', 'blue', '2026-04-02 15:18:58'),
(16, 11, 'laxmi', '👤miki', 'purple', '2026-04-02 16:22:31'),
(17, 12, 'ki', '👤', 'blue', '2026-04-02 16:37:20');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `movie_id` int DEFAULT NULL,
  `stars` int DEFAULT NULL,
  `review_text` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `movie_id`, `stars`, `review_text`, `created_at`) VALUES
(2, 2, 12, 4, 'Nice WatchWise design.', '2026-03-31 13:10:24'),
(3, 4, 12, 5, 'sdfc', '2026-03-31 13:32:21'),
(4, 6, 23, 5, 'hbgdukgkdif', '2026-03-31 13:49:56'),
(5, 7, 29, 5, 'as', '2026-03-31 14:32:01'),
(6, 7, 4, 4, 'jsndjk', '2026-03-31 15:42:25'),
(21, 12, 18, 5, 'snjdjjs', '2026-04-02 17:01:42');

-- --------------------------------------------------------

--
-- Table structure for table `search_history`
--

CREATE TABLE `search_history` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `search_text` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `search_history`
--

INSERT INTO `search_history` (`id`, `user_id`, `search_text`, `created_at`) VALUES
(1, 1, 'interstellar', '2026-03-31 13:10:24'),
(2, 1, 'anime', '2026-03-31 13:10:24'),
(3, 2, 'drama', '2026-03-31 13:10:24'),
(12, 12, 'sh', '2026-04-02 17:03:02'),
(13, 12, 'shi', '2026-04-02 17:03:03'),
(14, 12, 'shin', '2026-04-02 17:03:04'),
(15, 12, 'shinc', '2026-04-02 17:03:04'),
(16, 12, 'shinch', '2026-04-02 17:03:04');

-- --------------------------------------------------------

--
-- Table structure for table `special_offers`
--

CREATE TABLE `special_offers` (
  `id` int NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text,
  `discount` varchar(50) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `special_offers`
--

INSERT INTO `special_offers` (`id`, `title`, `description`, `discount`, `status`) VALUES
(1, 'Weekend Offer', 'Save more on your premium plan upgrade.', '20% OFF', 'Active'),
(2, 'Family Pack', 'Buy premium and share with your family.', '15% OFF', 'Active'),
(3, 'miki', 'bedkshs', '20', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plans`
--

CREATE TABLE `subscription_plans` (
  `id` int NOT NULL,
  `plan_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `duration` varchar(100) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `is_popular` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `duration_days` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subscription_plans`
--

INSERT INTO `subscription_plans` (`id`, `plan_name`, `price`, `duration`, `status`, `is_popular`, `created_at`, `duration_days`) VALUES
(15, 'Mobile', 149.00, '1 Month', 'Active', 0, '2026-04-02 21:34:18', 30),
(16, 'Standard', 299.00, '1 Month', 'Active', 0, '2026-04-02 21:34:18', 30),
(17, 'Premium', 499.00, '1 Month', 'Active', 1, '2026-04-02 21:34:18', 30),
(18, 'Basic', 1300.00, '1 Year', 'Active', 0, '2026-04-02 21:34:18', 365);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT 'uploads/default-user.png',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `activation_token` varchar(255) DEFAULT NULL,
  `subscription_status` varchar(50) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `profile_image`, `is_active`, `activation_token`, `subscription_status`, `created_at`) VALUES
(1, 'miki', 'user@watchwise.com', '123456', 'uploads/1774962892_1774598226_c1.png', 1, NULL, 'active', '2026-03-31 13:10:24'),
(2, 'Laxmi', 'laxmi@watchwise.com', '123456', 'uploads/default-user.png', 1, NULL, 'active', '2026-03-31 13:10:24'),
(3, 'Hathila laxmi Laxmi', 'admin@watchwise.com', '123456', 'uploads/default-user.png', 1, NULL, 'active', '2026-03-31 13:31:02'),
(4, 'mikki', 'admin@example.com', '123456', 'uploads/default-user.png', 1, NULL, 'active', '2026-03-31 13:31:34'),
(5, 'Hathila laxmi Laxmi', 'lhathila223@gmail.com', '$2y$10$s1b3XEH721gDXt1EStjeMujExLTvMZA/ut5V5xK6ClK3vkuuvf9Bi', 'uploads/default-user.png', 1, NULL, 'active', '2026-03-31 13:44:52'),
(6, 'ko', 'admin@gmail.com', '$2y$10$9RLjVyRweKLup.V1m8MuyOsoKRQKKZ5dieyi5ejjO8mjPCDH1kKqq', 'uploads/default-user.png', 1, NULL, 'active', '2026-03-31 13:47:32'),
(7, 'mini', 'laxmi@gmail.com', '$2y$10$Rk1KPKr7U.ex1Jz37y6gMuiJbjxCzdN8i9QcLzZQuNq5k2YRIU//S', 'img/1774969493_51-X9QkeCPL._AC_UF894,1000_QL80_.jpg', 1, NULL, 'active', '2026-03-31 14:14:45'),
(9, 'Admin', 'laxmi33@gmail.com', '$2y$10$kzbcXs3.g0HD.1Hfdq7TVOtNnAABM6piHMZIEV7RxrdfOTqAaypU6', 'uploads/default-user.png', 1, NULL, 'active', '2026-04-01 07:33:46'),
(10, 'laxmihathila', 'moniibagda@gmail.com', '$2y$10$YuQVcbiQS7lfFmyZKKURQumtPIW/qCD2TRK3DZoMZnO/qon5JX/ii', 'uploads/default-user.png', 1, NULL, 'active', '2026-04-02 13:58:55'),
(11, 'coko', 'vl@watchwise.com', '$2y$10$WVgCDz41En7pehUv6W1EQuV5vYuTm.LNAKsxRuGSrpo/6ymr3QOSa', 'uploads/default-user.png', 1, NULL, 'active', '2026-04-02 15:18:58'),
(12, 'ki', 'Admin220@gmail.com', 'laxmi', 'uploads/default-user.png', 1, NULL, 'active', '2026-04-02 16:37:20');

-- --------------------------------------------------------

--
-- Table structure for table `user_subscriptions`
--

CREATE TABLE `user_subscriptions` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `plan_id` int NOT NULL,
  `plan_name` varchar(100) DEFAULT NULL,
  `plan_price` decimal(10,2) DEFAULT NULL,
  `plan_duration` varchar(50) DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `payment_status` varchar(50) NOT NULL DEFAULT 'Paid',
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT '0.00',
  `auto_renew` tinyint(1) NOT NULL DEFAULT '0',
  `cancelled_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_subscriptions`
--

INSERT INTO `user_subscriptions` (`id`, `user_id`, `plan_id`, `plan_name`, `plan_price`, `plan_duration`, `start_date`, `end_date`, `payment_status`, `status`, `transaction_id`, `payment_method`, `amount_paid`, `auto_renew`, `cancelled_at`, `created_at`, `updated_at`) VALUES
(1, 12, 16, 'Standard', 299.00, '1 Month', '2026-04-02 16:59:20', '2026-05-02 16:59:20', 'Paid', 'Active', 'TXN1775149160249', 'Manual', 299.00, 0, NULL, '2026-04-02 16:59:20', '2026-04-02 16:59:20');

-- --------------------------------------------------------

--
-- Table structure for table `watch_history`
--

CREATE TABLE `watch_history` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `movie_id` int DEFAULT NULL,
  `profile_id` int DEFAULT NULL,
  `progress_seconds` int DEFAULT '0',
  `duration_seconds` int NOT NULL DEFAULT '0',
  `watched_percent` decimal(5,2) DEFAULT '0.00',
  `watched_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `video_path` varchar(255) DEFAULT NULL,
  `season` int DEFAULT '1',
  `episode` int DEFAULT '1',
  `is_completed` tinyint(1) DEFAULT '0',
  `device` varchar(50) DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `watch_history`
--

INSERT INTO `watch_history` (`id`, `user_id`, `movie_id`, `profile_id`, `progress_seconds`, `duration_seconds`, `watched_percent`, `watched_at`, `video_path`, `season`, `episode`, `is_completed`, `device`, `ip_address`, `updated_at`) VALUES
(32, 12, 29, 17, 1693, 6222, 27.21, '2026-04-02 17:02:15', NULL, 1, 1, 0, NULL, NULL, '2026-04-02 22:32:15'),
(35, 12, 28, 17, 2, 2, 100.00, '2026-04-02 17:02:47', NULL, 1, 1, 0, NULL, NULL, '2026-04-02 22:32:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `my_list`
--
ALTER TABLE `my_list`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_movie` (`user_id`,`movie_id`),
  ADD KEY `idx_mylist_movie` (`movie_id`);

--
-- Indexes for table `payment_records`
--
ALTER TABLE `payment_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_profiles_user` (`user_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_movie_review` (`user_id`,`movie_id`),
  ADD KEY `idx_reviews_user` (`user_id`),
  ADD KEY `idx_reviews_movie` (`movie_id`);

--
-- Indexes for table `search_history`
--
ALTER TABLE `search_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_search_user` (`user_id`);

--
-- Indexes for table `special_offers`
--
ALTER TABLE `special_offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_users_email` (`email`);

--
-- Indexes for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `watch_history`
--
ALTER TABLE `watch_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_watch_user_movie` (`user_id`,`movie_id`),
  ADD UNIQUE KEY `unique_user_movie` (`user_id`,`movie_id`),
  ADD UNIQUE KEY `uniq_user_movie_profile` (`user_id`,`movie_id`,`profile_id`),
  ADD KEY `idx_watch_movie` (`movie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `my_list`
--
ALTER TABLE `my_list`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `payment_records`
--
ALTER TABLE `payment_records`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `search_history`
--
ALTER TABLE `search_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `special_offers`
--
ALTER TABLE `special_offers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `watch_history`
--
ALTER TABLE `watch_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `my_list`
--
ALTER TABLE `my_list`
  ADD CONSTRAINT `my_list_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `my_list_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `search_history`
--
ALTER TABLE `search_history`
  ADD CONSTRAINT `search_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`
  ADD CONSTRAINT `user_subscriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_subscriptions_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `watch_history`
--
ALTER TABLE `watch_history`
  ADD CONSTRAINT `watch_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `watch_history_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
