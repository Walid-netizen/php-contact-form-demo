-- Project: Premium PHP Contact Form (Demo Version)
-- Host: localhost
-- Database: contact_system_db_demo
-- Charset: utf8mb4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read','archived') NOT NULL DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'John Doe', 'john@example.com', 'Pre-Sales Question', 'Hello, I am interested in purchasing your product. Do you offer customization services?', 'unread', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(2, 'Sarah Smith', 'sarah.smith@agency.com', 'Partnership Opportunity', 'Hi team, we represent a large agency and would like to discuss a potential partnership.', 'unread', DATE_SUB(NOW(), INTERVAL 5 HOUR)),
(3, 'Michael Brown', 'mike.b@techcorp.io', 'Bug Report #402', 'I found a small layout issue on mobile devices. Attached are the screenshots.', 'read', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 'Emily White', 'emily@freelancer.net', 'Feature Request', 'It would be great if you could add a dark mode to the dashboard.', 'read', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(5, 'David Wilson', 'dwilson@enterprises.com', 'Urgent Support', 'We are facing a critical issue with the API integration. Please help ASAP.', 'unread', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(6, 'Linda Johnson', 'linda.j@designstudio.org', 'Theme Customization', 'Can I change the primary colors of the admin panel easily?', 'read', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(7, 'James Anderson', 'james@startup.co', 'Investment Inquiry', 'We are looking for seed funding and came across your portfolio.', 'unread', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(8, 'Robert Martinez', 'robert@gamestudio.com', 'License Question', 'Is the commercial license a one-time fee or a recurring subscription?', 'read', DATE_SUB(NOW(), INTERVAL 6 DAY));

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

-- Default User: admin
-- Default Pass: admin123
INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$q1DZ8AwcClX6XBmQTw8ZzO492c.4fCucPH3BdY.Boqi8cY.jox5Zm');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
