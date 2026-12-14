-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 02:59 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('Available','Borrowed') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `category`, `description`, `image`, `status`) VALUES
(2, 'Python Crash Course', 'Eric Matthes', '9781593279288', 'Programming', 'A practical guide to learning Python programming.', 'OIP.webp', 'Available'),
(4, 'Introduction to Science', 'John Smith', '1234567890', 'Science', 'An introduction to basic science concepts.', 'R.jpg', 'Borrowed'),
(5, 'The Great Gatsby', 'F. Scott Fitzgerald', '9780743273565', 'Literature', 'A famous literary novel about wealth and society.', 'OIP (1).webp', 'Borrowed'),
(6, 'Java Programming', 'John Dean', '9781111527273', 'Programming', 'Learn Java programming from the basics.', 'download.webp', 'Available'),
(7, 'The C++ Programming Language', 'Bjarne Stroustrup', '9780321563842', 'Programming', 'A comprehensive guide to C++ programming.', 'download (1).webp', 'Borrowed'),
(8, 'Introduction to Algorithms', 'Thomas H. Cormen', '9780262046305', 'Computer Science', 'A comprehensive introduction to computer algorithms.', 'OIP (2).webp', 'Available'),
(9, 'Computer Networks', 'Andrew S. Tanenbaum', '9780132126953', 'Computer Science', 'Learn about computer networks and communication.', 'OIP (3).webp', 'Available'),
(10, 'Database System Concepts', 'Abraham Silberschatz', '9780078022159', 'Computer Science', 'An introduction to database systems and SQL.', '60721505.jpg', 'Borrowed'),
(11, 'The Theory of Everything', 'Stephen Hawking', '9781893010094', 'Science', 'Explores important scientific ideas about the universe.', 'OIP (4).webp', 'Available'),
(12, 'A Brief History of Time', 'Stephen Hawking', '9780553380163', 'Science', 'An introduction to the universe, space and time.', 'OIP (5).webp', 'Available'),
(13, 'Romeo and Juliet', 'William Shakespeare', '9780743477116', 'Literature', 'A famous tragedy about love and family conflict.', 'OIP (6).webp', 'Borrowed'),
(14, 'Pride and Prejudice', 'Jane Austen', '9780141439518', 'Literature', 'A classic novel about love and social expectations.', 'OIF.webp', 'Available'),
(15, 'The History of Egypt', 'James Henry Breasted', '9780486254310', 'History', 'Explore the history of ancient Egyptian civilization.', 'OIP (7).webp', 'Available'),
(17, 'Harry Potter and the Deathly Hallows', 'J.K. Rowling', '9780545010221', 'Literature', 'The seventh and final novel in the series, following Harry journey to defeat Lord Voldemort.', '91VsRHjTY-L._SL1500_.jpg', 'Available'),
(18, 'Atomic Habits', 'James Clear', '9780735211292', 'Others', 'A book about building good habits, breaking bad ones, and making small improvements every day.', 'OIP (9).webp', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `borrow_requests`
--

CREATE TABLE `borrow_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `request_date` date NOT NULL,
  `borrow_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_requests`
--

INSERT INTO `borrow_requests` (`id`, `user_id`, `book_id`, `request_date`, `borrow_date`, `due_date`, `return_date`, `status`) VALUES
(1, 1, 5, '2026-12-12', '2026-12-13', '2026-12-27', NULL, 'Approved'),
(2, 3, 4, '2026-12-13', '2026-12-13', '2026-12-27', NULL, 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `department` varchar(100) NOT NULL,
  `year_level` tinyint(3) UNSIGNED NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Student','Librarian','Admin') NOT NULL DEFAULT 'Student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `department`, `year_level`, `password`, `role`, `created_at`) VALUES
(1, 'Reem Daib', 'reemdaib54@gmail.com', 'CS', 3, '$2y$12$L8e.V4H1Jy6ddCKqJBmFue.qgR5dhGXxTaUIOGoQrAWsLnS9HKV1a', 'Admin', '2026-12-11 13:17:47'),
(3, 'Reem Daib', 'reem@gmail.com', 'CS', 3, '$2y$12$qIwdb7PS81UKx9Se4wuwiuLu3HEEKmydRWXcVvBg0a.NBP/Y/A9A2', 'Student', '2026-12-13 10:42:26'),
(4, 'rahma', 'rahma@gmail.com', '', 0, '$2y$12$LooJphPqiGaVZykRnGTlHuh8zev/sxJ55OG81HC0nChTT/RRWdZlO', 'Librarian', '2026-12-13 10:56:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD CONSTRAINT `borrow_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `borrow_requests_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
