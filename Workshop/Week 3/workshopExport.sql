-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 03:21 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4s260073`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `ImageUrl` varchar(255) DEFAULT NULL,
  `ImageAlt` varchar(100) DEFAULT NULL,
  `VideoUrl` varchar(255) DEFAULT NULL,
  `AudioUrl` varchar(255) DEFAULT NULL,
  `LengthWeeks` int(11) DEFAULT NULL,
  `LevelID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `Title`, `Description`, `ImageUrl`, `ImageAlt`, `VideoUrl`, `AudioUrl`, `LengthWeeks`, `LevelID`) VALUES
(1, 'Object-Oriented Programming', 'OOP organises code into objects made from classes, like a blueprint. It makes programs easier to reuse and update.', 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600', 'Code on a computer screen', 'https://www.w3schools.com/html/mov_bbb.mp4', 'https://www.w3schools.com/html/horse.mp3', 6, 1),
(2, 'Artificial Intelligence', 'AI lets computers learn from data and make decisions. It powers voice assistants, chatbots and smart suggestions.', 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=600', 'Artificial intelligence illustration', 'https://www.w3schools.com/html/movie.mp4', 'https://www.w3schools.com/html/horse.mp3', 8, 2),
(3, 'Technology Today', 'Technology combines hardware and software to run our daily lives. Learn about the cloud, cyber security and smart devices.', 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=600', 'Close-up of a computer circuit board', 'https://www.w3schools.com/html/mov_bbb.mp4', 'https://www.w3schools.com/html/horse.mp3', 4, 1),
(4, 'Web Development', 'Build websites with HTML for structure, CSS for style and JavaScript for interaction.', 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600', 'Laptop with web code on a desk', 'https://www.w3schools.com/html/movie.mp4', 'https://www.w3schools.com/html/horse.mp3', 6, 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`Title` varchar(100)
,`LevelName` varchar(50)
,`Name` varchar(100)
,`URL` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `Level`
--

CREATE TABLE `Level` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Level`
--

INSERT INTO `Level` (`LevelID`, `LevelName`) VALUES
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `URL` varchar(255) DEFAULT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `CourseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `Name`, `URL`, `Description`, `CourseID`) VALUES
(1, 'W3Schools', 'https://www.w3schools.com/', 'HTML, CSS and JavaScript.', 4),
(2, 'MDN Web Docs', 'https://developer.mozilla.org/', 'Web development guides.', 4),
(3, 'Elements of AI', 'https://www.elementsofai.com/', 'Free AI course.', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `Level`
--
ALTER TABLE `Level`
  ADD PRIMARY KEY (`LevelID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4s260073`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`Title` AS `Title`, `l`.`LevelName` AS `LevelName`, `r`.`Name` AS `Name`, `r`.`URL` AS `URL` FROM ((`Course` `c` join `Level` `l` on(`c`.`LevelID` = `l`.`LevelID`)) join `Resource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `Level` (`LevelID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
