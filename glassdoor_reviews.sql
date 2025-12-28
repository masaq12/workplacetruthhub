-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2025 at 01:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `glassdoor_reviews`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user` varchar(100) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user`, `action`, `details`, `ip_address`, `created_at`) VALUES
(1, 'Admin', 'Admin Login', 'Successful login', '::1', '2025-12-13 06:39:48'),
(2, 'Admin', 'Admin Logout', 'User logged out', '::1', '2025-12-13 07:21:02'),
(3, 'Guest', 'Admin Login Failed', 'Attempted username: sa2@gmail.com', '::1', '2025-12-13 07:23:54'),
(4, 'Admin', 'Admin Login', 'Successful login', '::1', '2025-12-13 07:24:03'),
(5, 'Admin', 'Review Rejected', 'Review ID: 4', '::1', '2025-12-13 07:24:53'),
(6, 'Admin', 'Review Approved', 'Review ID: 4', '::1', '2025-12-13 07:25:00'),
(7, 'Admin', 'Review Rejected', 'Review ID: 4', '::1', '2025-12-13 07:25:03'),
(8, 'Admin', 'Review Approved', 'Review ID: 4', '::1', '2025-12-13 07:25:06'),
(9, 'Admin', 'Review Rejected', 'Review ID: 4', '::1', '2025-12-13 07:25:56'),
(10, 'Admin', 'Review Approved', 'Review ID: 4', '::1', '2025-12-13 07:26:03'),
(11, 'Admin', 'Company Updated', 'Updated company: HealthCare Plus', '::1', '2025-12-13 07:29:50'),
(12, 'Admin', 'Company Updated', 'Updated company: HealthCare Plus', '::1', '2025-12-13 07:31:49'),
(13, 'Admin', 'Company Added', 'Added company: eMart', '::1', '2025-12-13 07:32:56'),
(14, 'Admin', 'Bulk Import Reviews', 'Imported 4 reviews', '::1', '2025-12-13 07:33:54'),
(15, 'Admin', 'Review Deleted', 'Review ID: 7', '::1', '2025-12-13 07:39:11'),
(16, 'Admin', 'Review Rejected', 'Review ID: 8', '::1', '2025-12-13 07:46:49'),
(17, 'Admin', 'Review Approved', 'Review ID: 8', '::1', '2025-12-13 07:46:51'),
(18, 'Admin', 'Review Rejected', 'Review ID: 8', '::1', '2025-12-13 07:46:55'),
(19, 'Admin', 'Review Approved', 'Review ID: 8', '::1', '2025-12-13 07:46:58'),
(20, 'Admin', 'Admin Logout', 'User logged out', '::1', '2025-12-13 07:51:05'),
(21, 'Guest', 'Admin Login Failed', 'Attempted username: sa2@gmail.com', '::1', '2025-12-13 07:53:49'),
(22, 'Admin', 'Admin Login', 'Successful login', '::1', '2025-12-13 07:53:57'),
(23, 'Admin', 'Bulk Generate Comments', 'Generated 2 happy comments', '::1', '2025-12-13 08:10:51'),
(24, 'Admin', 'Bulk Generate Comments', 'Generated 3 sad comments', '::1', '2025-12-13 08:11:09'),
(25, 'Admin', 'Admin Logout', 'User logged out', '::1', '2025-12-13 09:35:24'),
(26, 'Guest', 'User Registration', 'New user: sal@gmail.com', '::1', '2025-12-13 09:36:57'),
(27, 'Guest', 'User Login', 'User logged in: sal@gmail.com', '::1', '2025-12-13 09:37:02'),
(28, 'Guest', 'User Logout', 'User logged out', '::1', '2025-12-13 09:38:23'),
(29, 'Admin', 'Admin Login', 'Successful login', '::1', '2025-12-13 09:38:45'),
(30, 'Admin', 'Review Edited', 'Review ID: 6 - Great workplace environment', '::1', '2025-12-13 09:39:41'),
(31, 'Admin', 'Review Verification Toggled', 'Review ID: 6', '::1', '2025-12-13 09:39:51'),
(32, 'Admin', 'Review Verification Toggled', 'Review ID: 6', '::1', '2025-12-13 09:39:54'),
(33, 'Admin', 'Comment Deleted', 'Comment ID: 5', '::1', '2025-12-13 09:41:11'),
(34, 'Admin', 'Bulk Import Reviews', 'Imported 1 reviews', '::1', '2025-12-13 09:45:14'),
(35, 'Guest', 'Admin Login Failed', 'Attempted username: admin', '::1', '2025-12-13 09:56:35'),
(36, 'Admin', 'Admin Login', 'Successful login', '::1', '2025-12-13 09:56:43'),
(37, 'Admin', 'Admin Logout', 'User logged out', '::1', '2025-12-13 11:27:51'),
(38, 'Guest', 'User Login', 'User logged in: sal@gmail.com', '::1', '2025-12-13 11:28:03'),
(39, 'Guest', 'User Logout', 'User logged out', '::1', '2025-12-13 11:35:23'),
(40, 'Admin', 'Admin Login', 'Successful login', '::1', '2025-12-13 11:35:40'),
(41, 'Admin', 'Admin Logout', 'User logged out', '::1', '2025-12-13 11:40:34'),
(42, 'Guest', 'User Login', 'User logged in: sal@gmail.com', '::1', '2025-12-13 11:40:41'),
(43, 'Guest', 'Comment Added', 'User comment on review #6', '::1', '2025-12-13 12:17:02'),
(44, 'Guest', 'User Logout', 'User logged out', '::1', '2025-12-13 12:22:19'),
(45, 'Admin', 'Admin Login', 'Successful login', '::1', '2025-12-13 12:22:40');

-- --------------------------------------------------------

--
-- Table structure for table `bookmarked_reviews`
--

CREATE TABLE `bookmarked_reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `review_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `review_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `sentiment` enum('happy','sad','neutral') DEFAULT 'neutral',
  `author_name` varchar(100) DEFAULT 'Anonymous',
  `is_demo` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `review_id`, `comment_text`, `sentiment`, `author_name`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 1, 'I completely agree! TechCorp has been great for my career growth as well.', 'happy', 'Alex Turner', 0, '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(2, 1, 'The professional development opportunities are indeed excellent here.', 'happy', 'Emily Davis', 0, '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(3, 2, 'I had similar experiences with management communication. Hope they improve.', 'neutral', 'Chris Martin', 0, '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(4, 5, 'This is concerning. Was this a specific department or company-wide issue?', 'neutral', 'Lisa Anderson', 0, '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(6, 8, 'This is accurate. Amazing colleagues and interesting projects.', 'happy', 'User738', 1, '2025-12-01 15:40:51', '2025-12-13 08:10:51'),
(7, 6, 'Similar story here. These are valid concerns.', 'sad', 'User885', 1, '2025-11-18 10:41:08', '2025-12-13 08:11:08'),
(8, 8, 'Unfortunately, I had a similar negative experience.', 'sad', 'User515', 1, '2025-12-02 14:41:08', '2025-12-13 08:11:08'),
(9, 9, 'This resonates with my experience. Leadership needs to listen.', 'sad', 'User549', 1, '2025-12-05 21:41:08', '2025-12-13 08:11:08');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `company_size` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `slug`, `logo`, `description`, `website`, `industry`, `company_size`, `status`, `created_at`, `updated_at`) VALUES
(1, 'TechCorp Solutions', 'techcorp-solutions', NULL, 'Leading technology solutions provider specializing in cloud computing and enterprise software.', NULL, 'Technology', '1000-5000', 'active', '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(2, 'Global Finance Inc', 'global-finance-inc', NULL, 'International financial services company offering banking and investment solutions.', NULL, 'Finance', '5000-10000', 'active', '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(3, 'HealthCare Plus', 'healthcare-plus', '693d166528c8c.png', 'Comprehensive healthcare services provider with state-of-the-art facilities.', 'https://www.healthcare.com/', 'Healthcare', '500-1000', 'active', '2025-12-13 06:03:54', '2025-12-13 07:31:49'),
(4, 'EduLearn Academy', 'edulearn-academy', NULL, 'Online education platform providing courses and certifications.', NULL, 'Education', '100-500', 'active', '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(5, 'RetailMart Corp', 'retailmart-corp', NULL, 'Large retail chain with stores nationwide offering diverse products.', NULL, 'Retail', '10000+', 'active', '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(6, 'Creative Studios', 'creative-studios', NULL, 'Digital marketing and creative agency serving global brands.', NULL, 'Marketing', '50-100', 'active', '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(7, 'AutoDrive Motors', 'autodrive-motors', NULL, 'Innovative automotive manufacturer focusing on electric vehicles.', NULL, 'Automotive', '5000-10000', 'active', '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(8, 'FoodDelight Restaurants', 'fooddelight-restaurants', NULL, 'Popular restaurant chain known for quality food and service.', NULL, 'Food & Beverage', '1000-5000', 'active', '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(9, 'eMart', 'emart', '693d16a846239.png', 'Large company for all your needs', 'https://www.eMart.com/', 'Department store', '', 'active', '2025-12-13 07:32:56', '2025-12-13 07:32:56');

-- --------------------------------------------------------

--
-- Table structure for table `favorite_companies`
--

CREATE TABLE `favorite_companies` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `pros` text DEFAULT NULL,
  `cons` text DEFAULT NULL,
  `rating` decimal(2,1) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `sentiment` enum('happy','sad','neutral') DEFAULT 'neutral',
  `author_name` varchar(100) DEFAULT 'Anonymous',
  `job_title` varchar(100) DEFAULT NULL,
  `employment_status` enum('current','former') DEFAULT 'current',
  `is_verified` tinyint(1) DEFAULT 0,
  `is_demo` tinyint(1) DEFAULT 0,
  `status` enum('pending','approved','rejected') DEFAULT 'approved',
  `ceo_approval` enum('approve','disapprove','neutral') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `company_id`, `title`, `body`, `pros`, `cons`, `rating`, `sentiment`, `author_name`, `job_title`, `employment_status`, `is_verified`, `is_demo`, `status`, `ceo_approval`, `created_at`, `updated_at`) VALUES
(1, 1, 'Great place to grow your career', 'I have been working at TechCorp for 3 years now and it has been an amazing journey. The company culture is fantastic, and there are plenty of opportunities for professional development.', 'Excellent work-life balance, competitive salary, great benefits package', 'Sometimes projects can be rushed near deadlines', 4.5, 'happy', 'John Doe', 'Software Engineer', 'current', 1, 0, 'approved', NULL, '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(2, 1, 'Good company but needs improvement', 'TechCorp has potential but management could be more transparent about company decisions. The work itself is interesting and challenging.', 'Interesting projects, smart colleagues, modern tech stack', 'Lack of communication from upper management, limited remote work options', 3.5, 'neutral', 'Jane Smith', 'Product Manager', 'former', 1, 0, 'approved', NULL, '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(3, 1, 'Excellent benefits and culture', 'One of the best companies I have worked for. The benefits are comprehensive and the team is very supportive. Management truly cares about employee wellbeing.', 'Outstanding benefits, supportive team, career growth opportunities', 'Office location could be better', 5.0, 'happy', 'Mike Johnson', 'Senior Developer', 'current', 1, 0, 'approved', NULL, '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(4, 2, 'Solid company with good pay', 'Global Finance offers competitive compensation and the work is stable. Good place to build a long-term career in finance.', 'Excellent compensation, job security, professional environment', 'Work can be repetitive, slow promotion process', 4.0, 'happy', 'Sarah Williams', 'Financial Analyst', 'current', 1, 0, 'approved', NULL, '2025-12-13 06:03:54', '2025-12-13 07:26:02'),
(5, 2, 'Not what I expected', 'The interview process was great but the actual work environment is very different. Long hours and high pressure are the norm here.', 'Good salary, prestigious company name', 'Very long hours, high stress, poor work-life balance', 2.5, 'sad', 'Robert Brown', 'Investment Banker', 'former', 1, 0, 'approved', NULL, '2025-12-13 06:03:54', '2025-12-13 06:03:54'),
(6, 3, 'Great workplace environment', 'I have been working here for 3 years and it has been an amazing journey. The culture is fantastic and supportive.', 'Great culture|Competitive salary|Good benefits', 'Sometimes deadline are tight', 4.5, 'happy', 'John Doe', 'Software Engineer', 'current', 1, 1, 'approved', NULL, '2025-12-13 07:41:33', '2025-12-13 09:39:54'),
(8, 3, 'Excellent benefits package', 'One of the best companies with comprehensive benefits. Management truly cares about work-life balance.', 'Outstanding benefits|Supportive team|Career growth', 'Office location could be better', 5.0, 'happy', 'Mike Johnson', 'Senior Analyst', 'current', 1, 1, 'approved', NULL, '0000-00-00 00:00:00', '2025-12-13 07:46:58'),
(9, 3, 'High pressure environment', 'The compensation is good but the work-life balance is terrible. Long hours are expected regularly.', 'Good salary|Prestigious company', 'Very long hours|High stress', 2.5, 'sad', 'Sarah Williams', 'Investment Banker', 'former', 0, 1, 'approved', NULL, '0000-00-00 00:00:00', '2025-12-13 07:33:54'),
(10, 4, 'Great workplace environment', 'I have been working here for 3 years and it has been an amazing journey. The culture is fantastic and supportive.', 'Great culture|Competitive salary|Good benefits', 'Sometimes deadlines are tight', 4.5, 'happy', 'John Doe', 'Software Engineer', 'current', 1, 1, 'approved', NULL, '2024-01-15 05:00:00', '2025-12-13 09:45:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `name`, `created_at`, `updated_at`) VALUES
(1, 'sal@gmail.com', '$2y$10$xBJon1jAp0lWy3c9hoF/meznDBEtkgdXSd7rzVh8G2GjOxMme3IVS', 'sal', '2025-12-13 09:36:57', '2025-12-13 09:36:57');

-- --------------------------------------------------------

--
-- Table structure for table `user_comments`
--

CREATE TABLE `user_comments` (
  `id` int(11) NOT NULL,
  `review_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `comment_text` text NOT NULL,
  `sentiment` enum('happy','sad','neutral') DEFAULT 'neutral',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_comments`
--

INSERT INTO `user_comments` (`id`, `review_id`, `user_id`, `comment_text`, `sentiment`, `created_at`, `updated_at`) VALUES
(1, 6, 1, 'Same', 'neutral', '2025-12-13 12:17:02', '2025-12-13 12:17:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `bookmarked_reviews`
--
ALTER TABLE `bookmarked_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_bookmark` (`user_id`,`review_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_review` (`review_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_review` (`review_id`),
  ADD KEY `idx_sentiment` (`sentiment`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_slug` (`slug`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `favorite_companies`
--
ALTER TABLE `favorite_companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorite` (`user_id`,`company_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_company` (`company_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`),
  ADD KEY `idx_rating` (`rating`),
  ADD KEY `idx_sentiment` (`sentiment`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `user_comments`
--
ALTER TABLE `user_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_review` (`review_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `bookmarked_reviews`
--
ALTER TABLE `bookmarked_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `favorite_companies`
--
ALTER TABLE `favorite_companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_comments`
--
ALTER TABLE `user_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookmarked_reviews`
--
ALTER TABLE `bookmarked_reviews`
  ADD CONSTRAINT `bookmarked_reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookmarked_reviews_ibfk_2` FOREIGN KEY (`review_id`) REFERENCES `reviews` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`review_id`) REFERENCES `reviews` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorite_companies`
--
ALTER TABLE `favorite_companies`
  ADD CONSTRAINT `favorite_companies_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorite_companies_ibfk_2` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_comments`
--
ALTER TABLE `user_comments`
  ADD CONSTRAINT `user_comments_ibfk_1` FOREIGN KEY (`review_id`) REFERENCES `reviews` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
