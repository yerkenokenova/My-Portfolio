-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Oct 04, 2017 at 04:52 PM
-- Server version: 5.6.17
-- PHP Version: 5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

--
-- Database: `publications`
--
CREATE DATABASE IF NOT EXISTS `publications` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `publications`;

-- --------------------------------------------------------

--
-- Table structure for table `classics`
--

CREATE TABLE IF NOT EXISTS `classics` (
  `isbn` char(13) NOT NULL DEFAULT '',
  `author` varchar(128) DEFAULT NULL,
  `title` varchar(128) DEFAULT NULL,
  `category` varchar(16) DEFAULT NULL,
  `year` char(4) DEFAULT NULL,
  PRIMARY KEY (`isbn`),
  KEY `author` (`author`(20)),
  KEY `title` (`title`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `classics`
--

INSERT INTO `classics` (`isbn`, `author`, `title`, `category`, `year`) VALUES
('9781598184891', 'Mark Twain (Samuel Langhorne Clemens)', 'The Adventures of Tom Sawyer', 'Fiction', '1876'),
('9780517123201', 'Charles Darwin', 'The Origin of the Species', 'Non-Fiction', '1856'),
('9780099533474', 'Charles Dickens', 'The Old Curiosity Shop', 'Fiction', '1841'),
('9780582506206', 'Jane Austen', 'Pride and Prejudice', 'Fiction', '1811'),
('9780192814968', 'William Shakespeare', 'Romeo and Juliet', 'Play', '1594');

