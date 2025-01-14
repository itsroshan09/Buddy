-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 27, 2024 at 01:31 PM
-- Server version: 10.1.30-MariaDB
-- PHP Version: 7.2.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `buddy`
--

-- --------------------------------------------------------

--
-- Table structure for table `adoptionproposal`
--

CREATE TABLE `adoptionproposal` (
  `user` varchar(50) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `state` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `adoptstate`
--

CREATE TABLE `adoptstate` (
  `id` int(11) NOT NULL,
  `string` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `adoptstate`
--

INSERT INTO `adoptstate` (`id`, `string`) VALUES
(-1, 'Not Accepted'),
(0, 'Waiting for Decision'),
(1, 'Accepted');

-- --------------------------------------------------------

--
-- Table structure for table `favorite`
--

CREATE TABLE `favorite` (
  `user` varchar(50) NOT NULL,
  `pet_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `favorite`
--

INSERT INTO `favorite` (`user`, `pet_id`) VALUES
('sejal@gmail.com', 3);

-- --------------------------------------------------------

--
-- Table structure for table `logindata`
--

CREATE TABLE `logindata` (
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `logindata`
--

INSERT INTO `logindata` (`email`, `password`) VALUES
('sample@gmail.com', 'Sample@09'),
('sejal@gmail.com', 'Sejal@09'),
('tapu@gmail.com', 'Tapugada@09'),
('user1@gmail.com', 'User1@09');

-- --------------------------------------------------------

--
-- Table structure for table `pet`
--

CREATE TABLE `pet` (
  `id` int(11) NOT NULL,
  `name` varchar(30) DEFAULT 'To be attributed',
  `species` varchar(30) DEFAULT NULL,
  `age` varchar(30) NOT NULL,
  `color` varchar(30) NOT NULL,
  `location` varchar(50) NOT NULL,
  `user` varchar(50) NOT NULL,
  `adoptedBy` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pet`
--

INSERT INTO `pet` (`id`, `name`, `species`, `age`, `color`, `location`, `user`, `adoptedBy`) VALUES
(3, 'Dog', 'Husky', '5 years', 'White Black', 'Jalgaon', 'sejal@gmail.com', NULL),
(4, 'Mau', 'Cat', '3 years', 'White', 'Mumbai', 'sejal@gmail.com', NULL),
(5, 'Kharu', 'Squirrel', '2 Months', 'Brown', 'Thane', 'user1@gmail.com', NULL),
(7, 'Sheru', 'Dog', '2 Months', 'White Black', 'Bhusawal', 'user1@gmail.com', NULL),
(8, 'Speco', 'Rabbit', '2 Years', 'Brown', 'jalgaon', 'user1@gmail.com', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `photo`
--

CREATE TABLE `photo` (
  `pet_id` int(11) NOT NULL,
  `photo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `photo`
--

INSERT INTO `photo` (`pet_id`, `photo`) VALUES
(3, '../images/husky.jpeg'),
(4, '../images/cat.jpg'),
(5, '../images/squireel.jpg'),
(7, '../images/Dogs.jpg'),
(8, '../images/rabbit.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `question` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`id`, `user`, `pet_id`, `question`) VALUES
(2, 'sejal@gmail.com', 3, 'Where did you find that dog ?'),
(3, 'sejal@gmail.com', 3, 'snsnsnd');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `email` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `phone_number` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`email`, `name`, `phone_number`) VALUES
('sample@gmail.com', 'Sample', 123456789),
('sejal@gmail.com', 'sejal', 928483838),
('tapu@gmail.com', 'tapu', 918374646),
('user1@gmail.com', 'user', 2147483647);

-- --------------------------------------------------------

--
-- Table structure for table `usernotification`
--

CREATE TABLE `usernotification` (
  `user` varchar(50) NOT NULL,
  `string` int(11) NOT NULL,
  `notifier` varchar(50) DEFAULT NULL,
  `pet_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adoptionproposal`
--
ALTER TABLE `adoptionproposal`
  ADD PRIMARY KEY (`user`,`pet_id`),
  ADD KEY `AdoptionProposalPetFK` (`pet_id`),
  ADD KEY `AdoptionProposalPetState` (`state`);

--
-- Indexes for table `adoptstate`
--
ALTER TABLE `adoptstate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorite`
--
ALTER TABLE `favorite`
  ADD PRIMARY KEY (`user`,`pet_id`),
  ADD KEY `FavoritePetFK` (`pet_id`);

--
-- Indexes for table `logindata`
--
ALTER TABLE `logindata`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pet`
--
ALTER TABLE `pet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `PetUserFK` (`user`),
  ADD KEY `PetAdoptedByFK` (`adoptedBy`);

--
-- Indexes for table `photo`
--
ALTER TABLE `photo`
  ADD PRIMARY KEY (`pet_id`,`photo`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`id`),
  ADD KEY `QuestionUserFK` (`user`),
  ADD KEY `QuestionPetFK` (`pet_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`email`),
  ADD UNIQUE KEY `PhoneNumberUNIQUE` (`phone_number`);

--
-- Indexes for table `usernotification`
--
ALTER TABLE `usernotification`
  ADD PRIMARY KEY (`user`,`string`),
  ADD KEY `UserNotificationNotifierFK` (`notifier`),
  ADD KEY `UserNotificationPetFK` (`pet_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pet`
--
ALTER TABLE `pet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adoptionproposal`
--
ALTER TABLE `adoptionproposal`
  ADD CONSTRAINT `AdoptionProposalPetFK` FOREIGN KEY (`pet_id`) REFERENCES `pet` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `AdoptionProposalPetState` FOREIGN KEY (`state`) REFERENCES `adoptstate` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `AdoptionProposalUserFK` FOREIGN KEY (`user`) REFERENCES `user` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `favorite`
--
ALTER TABLE `favorite`
  ADD CONSTRAINT `FavoritePetFK` FOREIGN KEY (`pet_id`) REFERENCES `pet` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FavoriteUserFK` FOREIGN KEY (`user`) REFERENCES `user` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pet`
--
ALTER TABLE `pet`
  ADD CONSTRAINT `PetAdoptedByFK` FOREIGN KEY (`adoptedBy`) REFERENCES `user` (`email`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `PetUserFK` FOREIGN KEY (`user`) REFERENCES `user` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `photo`
--
ALTER TABLE `photo`
  ADD CONSTRAINT `PhotoPetFK` FOREIGN KEY (`pet_id`) REFERENCES `pet` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `question`
--
ALTER TABLE `question`
  ADD CONSTRAINT `QuestionPetFK` FOREIGN KEY (`pet_id`) REFERENCES `pet` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `QuestionUserFK` FOREIGN KEY (`user`) REFERENCES `user` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `usernotification`
--
ALTER TABLE `usernotification`
  ADD CONSTRAINT `UserNotificationFK` FOREIGN KEY (`user`) REFERENCES `user` (`email`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `UserNotificationNotifierFK` FOREIGN KEY (`notifier`) REFERENCES `user` (`email`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `UserNotificationPetFK` FOREIGN KEY (`pet_id`) REFERENCES `pet` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
