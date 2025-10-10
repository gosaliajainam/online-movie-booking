-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 03, 2025 at 08:46 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `moviebook`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_movie`
--

CREATE TABLE `add_movie` (
  `id` int(25) NOT NULL,
  `tmdb_id` int(11) DEFAULT NULL,
  `movie_name` varchar(100) NOT NULL,
  `directer` varchar(100) NOT NULL,
  `release_date` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `categroy` varchar(100) NOT NULL,
  `language` varchar(100) NOT NULL,
  `you_tube_link` varchar(250) NOT NULL,
  `show` varchar(100) NOT NULL,
  `action` varchar(100) NOT NULL,
  `decription` varchar(300) NOT NULL,
  `image` varchar(100) NOT NULL,
  `status` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_movie`
--

INSERT INTO `add_movie` (`id`, `tmdb_id`, `movie_name`, `directer`, `release_date`, `start_date`, `end_date`, `categroy`, `language`, `you_tube_link`, `show`, `action`, `decription`, `image`, `status`) VALUES
(9, 299534, 'Avengers: Endgame', 'Kevin Feige', 'April 11, 2012', '2025-09-25', '2025-11-05', 'Scince', 'English', 'https://www.youtube.com/embed/eOrNdBpGMv8', '21:00', 'running', '                ', 'aven.jpg', 1),
(10, 427641, 'Rampage', 'Brad Peyton', '13 April 2018', '2025-10-10', '2025-11-10', 'Adventure ', 'Hindi', 'https://www.youtube.com/embed/coOKvrsmQiI', '', 'upcoming', '                                Jumanji is a 1995 American fantasy adventure film directed by Joe Johnston from a screenplay by Jonathan Hensleigh, Greg Taylor, and Jim Strain. Loosely based on Chris Van Allsburg\'s picture book of the same name, the film is the first installment of the Jumanji franc', 'rampage.jpg', 1),
(14, NULL, 'Tanaji', 'Om Raut', '10th January 2020.', '2025-09-23', '2025-12-01', ' Historical', 'Hindi', 'https://www.youtube.com/embed/cffAGIYTEHU', '18:00,15:15', 'running', '                Gulshan Kumar, T-Series & Ajay Devgn ffilms Presents official trailer of the most awaited bollywood movie TANHAJI -THE UNSUNG WARRIOR in 3D, Directed by Om Raut, will release on 10th January 2020.\r\nTanhaji- The Unsung Warrior is an Indian biographical period drama film based on the l', 'tanaji.jpeg', 1),
(15, 554241, 'Playing with Fire', 'Andrea Sedlackova', '6 November 2019', '2025-09-10', '2025-10-29', 'Comedy', 'English', 'https://www.youtube.com/embed/fd5GlZUpfaM', '21:15', 'running', '                Playing with Fire is a 2019 American family comedy film directed by Andy Fickman from a screenplay by Dan Ewen and Matt Lieberman based on a story by Ewen. The film stars John Cena, Keegan-Michael Key, John Leguizamo, Dennis Haysbert, Brianna Hildebrand and Judy Greer, and follows a ', 'movieposter_en.jpg', 1),
(16, 472123, 'Golmaal Again', 'Rohit Shetty', '20 October 2017', '2025-11-10', '2025-12-10', 'Action', 'Hindi', 'https://www.youtube.com/embed/VgQUwsUHdqc', '', 'upcoming', 'Five orphan men return to the orphanage they grew up in to attend their mentor\'s funeral. However, they encounter the ghost of their childhood friend, Khushi, and help her attain salvation.', 'golmaal_again.jpg', 1),
(17, NULL, 'Shreshaah', 'Vishnuvardhan', '12 August 2021', '2025-11-15', '2025-12-15', 'Biographical War', 'Hindi', 'https://www.youtube.com/embed/Q0FTXnefVBA', '', 'upcoming', 'The life of Indian army captain Vikram Batra, awarded with the Param Vir Chakra, India\'s highest award for valour for his actions during the 1999 Kargil War.', 'shershah.jpg', 1),
(19, 346698, 'Barbie', 'Greta Gerwig', '21 July 2023', '2025-09-10', '2025-10-25', 'Comedy', 'English', 'https://www.youtube.com/embed/pBk4NYhWNMM', '21:00', 'running', 'Barbie embarks on a journey to explore the real world, facing humorous challenges and learning valuable life lessons. This live-action adaptation combines comedy, heartwarming moments, and spectacular visuals that celebrate imagination and friendship.', 'barbie.jpeg', 1),
(20, 872585, 'Oppenheimer', 'Christopher Nolan', '21 July 2023', '2025-09-12', '2025-10-28', 'Drama', 'English', 'https://www.youtube.com/embed/uYPbbksJxIg', '18:00,15:15', 'running', 'Oppenheimer chronicles the life of J. Robert Oppenheimer, the father of the atomic bomb, as he navigates scientific breakthroughs, moral dilemmas, and political intrigue during the development of the Manhattan Project. A gripping historical drama with intense performances.', 'oppenheimer.jpeg', 1),
(21, 609681, 'The Marvels', 'Nia DaCosta', '28 July 2023', '2025-09-15', '2025-10-30', 'Action', 'English', 'https://www.youtube.com/embed/wS_qbDztgVY', '21:15', 'running', 'The Marvels brings together Carol Danvers, Kamala Khan, and Monica Rambeau as they face a cosmic threat. Packed with action, humor, and stunning visual effects, the movie explores teamwork, heroism, and the challenges of wielding extraordinary powers.', 'themarvels.jpg', 1),
(22, 787699, 'Wonka', 'Paul King', '15 December 2023', '2025-09-18', '2025-10-29', 'Family', 'English', 'https://www.youtube.com/embed/otNh9bTjXWg', '15:00,18:00', 'running', 'Follow young Willy Wonka in his early adventures before opening the world-famous chocolate factory. Full of whimsy, magic, and unforgettable characters, the film explores his creativity, curiosity, and the origins of his legendary chocolate inventions.', 'wonka.jpg', 1),
(36, 911430, 'F1', 'Joseph', '', '2025-10-02', '2025-10-31', 'Action', 'English', 'https://www.youtube.com/embed/8yh9BPUBbbQ', '15:00,18:15', 'running', '', 'f1-p1625436.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `is_active`) VALUES
(1, 'Jainam', 'jainmdg@gmail.com', 'admin', '1');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(10) NOT NULL,
  `uid` int(10) NOT NULL,
  `movie` varchar(100) NOT NULL,
  `show_time` varchar(100) NOT NULL,
  `seat` varchar(100) NOT NULL,
  `totalseat` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `payment_date` varchar(100) NOT NULL,
  `booking_date` date DEFAULT NULL,
  `card_name` varchar(100) NOT NULL,
  `card_number` varchar(25) NOT NULL,
  `ex_date` varchar(100) NOT NULL,
  `cvv` int(5) NOT NULL,
  `custemer_id` int(15) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'confirmed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `uid`, `movie`, `show_time`, `seat`, `totalseat`, `price`, `payment_date`, `booking_date`, `card_name`, `card_number`, `ex_date`, `cvv`, `custemer_id`, `status`) VALUES
(1, 1, 'Chaal Jeevi Laiye', '15:00', 'G1,G2,D1,D2', '4', '500', 'Wed-09-21 ', '2021-09-21', 'pratik d', '7896', '2021-09-30', 789, 1869901767, 'confirmed'),
(2, 1, 'Tanaji', '15:15', 'F7,F8,E7,E8,A7,A8', '6', '1200', 'Thu-09-21 ', '2021-09-21', 'pratik d', '145260', '2021-09-30', 349, 1890244096, 'confirmed'),
(3, 2, 'Chaal Jeevi Laiye', '15:00', 'I5,I6,H5,H6,G5,G6', '6', '600', 'Thu-09-21 ', '2021-09-21', 'parthiv', '45456845565', '2021-10-23', 455, 560041981, 'confirmed'),
(4, 3, 'Chaal Jeevi Laiye', '15:00', 'I7,I8', '2', '200', 'Thu-09-21 ', '2021-10-21', 'rushabh', '545656', '2021-09-29', 545, 447698228, 'confirmed'),
(5, 3, 'Chaal Jeevi Laiye', '18:15', 'G9', '1', '100', 'Thu-09-21 ', '2021-10-21', 'rushabh', '565464', '2021-09-10', 655, 2080652377, 'confirmed'),
(6, 13, 'Chaal Jeevi Laiye', '15:00', 'I8,E11', '2', '250', 'Fri-09-25 ', '2021-09-25', 'mkk', '2342342342342', '3234-03-02', 423, 1210936212, 'confirmed'),
(7, 14, 'Chaal Jeevi Laiye', '15:00', 'I12', '1', '100', 'Tue-09-25 ', '2021-09-25', 'abc', '48593439854934984984', '4344-03-04', 683, 1466232682, 'cancelled'),
(8, 14, 'Tanaji', '18:00', 'A7', '', '300', 'Thu-09-25 ', '2021-09-25', 'maleesha', '32543645756776543', '3245-05-31', 435, 521025072, 'confirmed'),
(9, 14, 'Chaal Jeevi Laiye', '15:00', 'A10', '', '300', 'Thu-09-25 ', '2021-09-25', 'qwrwtre', '2235467564', '21435-05-31', 435, 1394691947, 'cancelled'),
(10, 14, 'Avengers', '21:00', 'A10,A11', '', '600', 'Thu-09-25 ', '2021-09-25', 'et', '3243', '0657-07-31', 435, 2141085722, 'cancelled'),
(11, 14, 'Avengers', '21:00', 'A8', '', '300', 'Thu-09-25 ', '2021-09-25', 'dsfd', '3434232342342', '0342-04-02', 432, 1214050605, 'cancelled'),
(12, 14, 'Chaal Jeevi Laiye', '15:00', 'A11,A12', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '314897729104', '2025-09-27', 244, 1057549362, 'confirmed'),
(13, 14, 'Chaal Jeevi Laiye', '15:00', 'A11,A12', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '234234234234', '2025-10-25', 234, 76749430, 'confirmed'),
(14, 14, 'Chaal Jeevi Laiye', '15:00', 'A11,A12', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '32423423423424', '2025-10-26', 424, 822439274, 'confirmed'),
(15, 14, 'Chaal Jeevi Laiye', '15:00', 'A7,A8', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abcs', '123123123123', '2025-10-26', 132, 1750462879, 'confirmed'),
(16, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '131239108231', '2025-10-25', 324, 2105359564, 'confirmed'),
(17, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '131239108231', '2025-10-25', 324, 253025155, 'confirmed'),
(18, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '131239108231', '2025-10-25', 324, 1856694165, 'confirmed'),
(19, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '131239108231', '2025-10-25', 324, 632350551, 'confirmed'),
(20, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '131239108231', '2025-10-25', 324, 840359002, 'confirmed'),
(21, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '131239108231', '2025-10-25', 324, 1778398482, 'confirmed'),
(22, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '131239108231', '2025-10-25', 324, 2146249683, 'confirmed'),
(23, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'nirea', '1231231231312313213', '2025-10-25', 123, 1057483469, 'confirmed'),
(24, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 460538258, 'confirmed'),
(25, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 293516178, 'confirmed'),
(26, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 790361509, 'confirmed'),
(27, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 703060041, 'confirmed'),
(28, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 1354256131, 'confirmed'),
(29, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 992809455, 'confirmed'),
(30, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 1592627614, 'confirmed'),
(31, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 1123133481, 'confirmed'),
(32, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 1464968483, 'confirmed'),
(33, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 54333508, 'confirmed'),
(34, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 19077686, 'confirmed'),
(35, 14, 'Chaal Jeevi Laiye', '15:00', 'A5,A6', '2', '600', 'Tue-09-25 ', '2025-10-10', 'abc', '23423424', '2025-11-01', 234, 1419322441, 'cancelled'),
(36, 14, 'Chaal Jeevi Laiye', '15:00', 'C12,D12', '2', '300', 'Tue-09-25 ', '2025-10-03', 'ewrwer', '434353453', '2025-10-24', 345, 1805159135, 'confirmed'),
(37, 14, 'Chaal Jeevi Laiye', '15:00', 'C12,D12', '2', '300', 'Tue-09-25 ', '2025-10-03', 'nitaf', '324234234', '234234-04-02', 432, 1374243753, 'cancelled'),
(38, 14, 'Chaal Jeevi Laiye', '15:00', 'B9,B10', '2', '300', 'Tue-09-25 ', '2025-10-09', 'nirmal', '324234234', '2025-10-24', 234, 42645731, 'confirmed'),
(39, 15, 'Chaal Jeevi Laiye', '18:15', 'D7,D8', '2', '300', 'Tue-09-25 ', '2025-10-18', 'Sahan', '4248380781640967', '2029-10-25', 165, 1510752085, 'confirmed'),
(40, 15, 'Avengers', '21:00', 'G7,G8', '2', '200', 'Tue-09-25 ', '2025-09-29', 'Sahan', '164666632', '2025-10-10', 789, 1421215969, 'confirmed'),
(41, 15, 'Tanaji', '15:15', 'G10,G11', '2', '200', 'Tue-09-25 ', '2025-10-29', 'Sahan', '1233', '2025-10-01', 899, 1855941715, 'confirmed'),
(42, 15, 'Chaal Jeevi Laiye', '18:15', 'D6,E6', '2', '300', 'Thu-10-25 ', '2025-10-22', 'fsf', '56443464646', '2025-10-25', 777, 377159363, 'confirmed'),
(43, 15, 'Chaal Jeevi Laiye', '18:15', 'C8,D8', '2', '300', 'Thu-10-25 ', '2025-10-22', 'Sahan', '111', '2025-10-17', 111, 866576625, 'confirmed'),
(44, 15, 'Chaal Jeevi Laiye', '18:15', 'F9,F10', '2', '300', 'Thu-10-25 ', '2025-10-22', 'Sahan', '45454', '2025-10-17', 777, 1892996641, 'confirmed'),
(45, 14, 'The Marvels', '21:15', 'A10', '1', '300', 'Fri-10-25 ', '2025-10-17', 'maleesha', '45345', '3244-05-31', 345, 898275429, 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `massage` varchar(100) NOT NULL,
  `rating` int(11) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `massage`, `rating`) VALUES
(1, 'pratik', 'prati@gmail.com', 'Inox Theatre is widely use now days.', 5),
(2, 'parth', 'part@gmail.com', 'You can easily book your Tickets anywhere in city .', 4),
(3, 'vrushti', 'vrusht@gmail.com', 'you easily choose your sheets.', 3),
(4, 'yash', 'yas@gmail.com', 'Also customer service is vary good.', 5),
(59, 'nirmal', 'fernando@gmail.com', 'hi this is for check new feedback form', 5);

-- --------------------------------------------------------

--
-- Table structure for table `theater_show`
--

CREATE TABLE `theater_show` (
  `id` int(25) NOT NULL,
  `show` varchar(100) NOT NULL,
  `theater` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theater_show`
--

INSERT INTO `theater_show` (`id`, `show`, `theater`) VALUES
(1, '21:00', '1'),
(2, '15:00', '1'),
(3, '18:00', '1'),
(4, '18:15', '2'),
(5, '15:15', '2'),
(6, '21:15', '2');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(25) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` int(10) NOT NULL,
  `city` varchar(25) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `mobile`, `city`, `password`, `image`) VALUES
(10, 'nirmal2', 'fd01@gmail.com', 781234567, 'negombo', '$2y$10$cSM12bp97Y49zd0dSAFVX.cDaPWoM/NDYos.OCrtu0h2pdpFiEj4C', ''),
(11, 'etnsngfsf', 'freor@gmail.com', 776789855, 'dfsdfd', '$2y$10$oTNhq3rkvOcZqccb0iQTKuY3/HKIbu4DCx3l3wAWWYOleQWB/qppq', ''),
(12, 'mathushan', 'mathu@gmail.com', 704348930, 'jaffna', '$2y$10$4ShGzUf0Z6/40.eSqfJhWedC7AuVcZaPLqxKEjyZVesD1jew3Il6G', ''),
(13, 'maleesha', 'male@py.com', 874335753, 'puttalam', '$2y$10$V2g5FhQOvKJQs.mC07b3XuP2Oau7SCoIcobs29puU8Achoghizl3.', ''),
(14, 'nirmal', 'fdo300@gmail.com', 495433549, 'chilaw', '$2y$10$ZUpGiPtMx4sP4VsVa7LiSeX/0X.fZ5WPBP9X5gGsqjCUukUHQE29i', ''),
(15, 'sss', 'samsung@gmail.com', 123456789, 'Colombo', '$2y$10$wR7lYqrUvCTO/8LhS5U1Nuz9QLCuymJo50Vlhrn6hwdKfrppreu/a', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_movie`
--
ALTER TABLE `add_movie`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `theater_show`
--
ALTER TABLE `theater_show`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_movie`
--
ALTER TABLE `add_movie`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `theater_show`
--
ALTER TABLE `theater_show`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
