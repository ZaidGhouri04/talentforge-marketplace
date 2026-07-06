-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2026 at 12:17 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- =====================================================================
-- DATABASE CREATION & SELECTION (Yeh lines add ki gayi hain)
-- =====================================================================
CREATE DATABASE IF NOT EXISTS talentforge CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE talentforge;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `MessageID` int(10) UNSIGNED NOT NULL,
  `SenderID` int(10) UNSIGNED NOT NULL,
  `ReceiverID` int(10) UNSIGNED NOT NULL,
  `Content` text NOT NULL,
  `IsRead` tinyint(1) NOT NULL DEFAULT 0,
  `CreatedAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`MessageID`, `SenderID`, `ReceiverID`, `Content`, `IsRead`, `CreatedAt`) VALUES
(1, 1, 2, 'mbnmnbm nm  mn', 1, '2026-06-10 01:03:39'),
(2, 1, 2, 'lhjkhjklhj', 1, '2026-06-10 01:04:15');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `ProjectID` int(10) UNSIGNED NOT NULL,
  `StudentID` int(10) UNSIGNED NOT NULL,
  `Title` varchar(200) NOT NULL,
  `Description` text NOT NULL,
  `ProjectURL` varchar(500) DEFAULT NULL,
  `AIBullets` text DEFAULT NULL,
  `AIGeneratedAt` datetime DEFAULT NULL,
  `CreatedAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`ProjectID`, `StudentID`, `Title`, `Description`, `ProjectURL`, `AIBullets`, `AIGeneratedAt`, `CreatedAt`) VALUES
(1, 1, 'AI-Powered Study Planner', 'Developed a full-stack web application that uses the OpenAI GPT-3.5 API to generate personalized weekly study plans for university students. The backend was built with PHP and MySQL to store user preferences, subjects, and historical study data. The frontend used Vanilla JS with a drag-and-drop calendar built from scratch using CSS Grid. Key technical challenges included implementing a rate-limiter for API calls, building a diff algorithm to detect schedule conflicts, and designing a normalization strategy for the study data. The application served 200+ students during a pilot run at NUCES and reduced reported exam stress by 40% based on survey results.', 'https://github.com/alice/ai-study-planner', '• Developed a full-stack web application utilizing the OpenAI GPT-3.5 API to generate personalized weekly study plans, resulting in a 40% reduction in reported exam stress among 200+ university students during a pilot run at NUCES.\n• Designed and implemented key technical features, including a rate-limiter for API calls, a diff algorithm to detect schedule conflicts, and a normalization strategy for study data, to create a scalable and efficient AI-powered study planner.', '2026-06-10 03:03:25', '2026-06-10 00:42:34'),
(2, 1, 'Real-Time Campus Carpooling App', 'Built a real-time carpooling PWA for the university campus using WebSockets (Ratchet PHP library), Google Maps JavaScript API, and MySQL. Students can post or join rides within a 5 km radius of campus. The system features live location broadcasting via WebSockets, an in-app chat for coordination, and a smart matching algorithm that pairs drivers and riders based on route overlap, calculated using the Haversine formula. Implemented JWT-based stateless authentication and a review system with a weighted rating algorithm. The app had 350 monthly active users at peak.', 'https://github.com/alice/campus-carpool', '• Developed a real-time carpooling PWA for a university campus, leveraging WebSockets, Google Maps JavaScript API, and MySQL to facilitate live location broadcasting, in-app chat, and smart ride matching for students within a 5 km radius.\n• Implemented advanced features and security measures, including JWT-based stateless authentication, a review system with a weighted rating algorithm, and a Haversine formula-based route overlap calculation, resulting in a peak of 350 monthly active users.', '2026-06-10 03:03:26', '2026-06-10 00:42:34'),
(3, 2, 'E-Commerce UI Design System', 'Designed and coded a complete, production-ready UI component library for an e-commerce platform from scratch using Figma for design and Vue.js for implementation. The system includes 60+ reusable components — from atomic buttons and form inputs to complex data tables and modal flows — all documented in a Storybook instance. Followed Atomic Design methodology and WCAG 2.1 AA accessibility standards throughout. Conducted 3 rounds of usability testing with 15 participants each, iterating based on findings. The design system cut the product team\'s feature development time by 35%.', 'https://github.com/bob/ecom-design-system', '• Designed and developed a comprehensive e-commerce UI component library from scratch, utilizing Figma for design and Vue.js for implementation, resulting in a production-ready system with 60+ reusable components that adhere to Atomic Design methodology and WCAG 2.1 AA accessibility standards.\n• Implemented a robust design system that increased development efficiency, cutting feature development time by 35% for the product team, after conducting and iterating on three rounds of usability testing with 15 participants each, and thoroughly documenting components in a Storybook instance.', '2026-06-10 03:06:04', '2026-06-10 00:42:34'),
(4, 2, 'Interactive Finance Dashboard UI', 'A modern, responsive financial dashboard built to visualize complex data streams. Designed the wireframes and high-fidelity mockups in Figma, focusing on cognitive load reduction and clear data hierarchy. Implemented the frontend using Vue.js and Tailwind CSS, featuring interactive charts with Chart.js and smooth CSS animations for state transitions. The project demonstrates best practices in component-driven architecture and responsive web design across all devices.', 'https://github.com/bob/finance-dashboard-ui', '• Designed and developed a modern, responsive financial dashboard using Vue.js and Tailwind CSS, featuring interactive charts and smooth CSS animations to effectively visualize complex data streams.\n• Implemented a component-driven architecture with clear data hierarchy and cognitive load reduction, utilizing Figma for wireframing and high-fidelity mockups, and Chart.js for interactive chart integration.', '2026-06-10 03:13:31', '2026-06-10 03:13:22');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `SkillID` int(10) UNSIGNED NOT NULL,
  `StudentID` int(10) UNSIGNED NOT NULL,
  `SkillName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`SkillID`, `StudentID`, `SkillName`) VALUES
(1, 1, 'PHP'),
(2, 1, 'MySQL'),
(3, 1, 'JavaScript'),
(4, 1, 'React'),
(5, 1, 'Python'),
(6, 2, 'Figma'),
(7, 2, 'HTML5'),
(8, 2, 'CSS3'),
(9, 2, 'Vue.js'),
(10, 2, 'Tailwind CSS');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `StudentID` int(10) UNSIGNED NOT NULL,
  `FullName` varchar(120) NOT NULL,
  `Email` varchar(180) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `University` varchar(200) NOT NULL DEFAULT '',
  `Bio` text DEFAULT NULL,
  `AvatarURL` varchar(500) DEFAULT NULL,
  `CreatedAt` datetime NOT NULL DEFAULT current_timestamp(),
  `UpdatedAt` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`StudentID`, `FullName`, `Email`, `PasswordHash`, `University`, `Bio`, `AvatarURL`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 'Alice Khan', 'alice@university.edu', '$2y$10$zDVgBJTWLEQ69oiJ7TucGeWTfrs8tm3HlkeBNpNVIHQw05Y0NnBNC', 'National University of Computer & Emerging Sciences', 'Full-stack developer passionate about building products that matter. Currently exploring AI/ML integrations.', NULL, '2026-06-10 00:42:34', '2026-06-10 00:47:15'),
(2, 'Bob Raza', 'bob@university.edu', '$2y$10$zDVgBJTWLEQ69oiJ7TucGeWTfrs8tm3HlkeBNpNVIHQw05Y0NnBNC', 'Lahore University of Management Sciences', 'UI/UX designer & front-end developer. I turn ideas into pixel-perfect interfaces.', NULL, '2026-06-10 00:42:34', '2026-06-10 00:47:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`MessageID`),
  ADD KEY `idx_receiver` (`ReceiverID`),
  ADD KEY `idx_sender` (`SenderID`),
  ADD KEY `idx_convo` (`SenderID`,`ReceiverID`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`ProjectID`),
  ADD KEY `idx_student` (`StudentID`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`SkillID`),
  ADD KEY `idx_student` (`StudentID`),
  ADD KEY `idx_skillname` (`SkillName`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`StudentID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `idx_email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `MessageID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `ProjectID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `SkillID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `StudentID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`SenderID`) REFERENCES `users` (`StudentID`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`ReceiverID`) REFERENCES `users` (`StudentID`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`StudentID`) REFERENCES `users` (`StudentID`) ON DELETE CASCADE;

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `skills_ibfk_1` FOREIGN KEY (`StudentID`) REFERENCES `users` (`StudentID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;