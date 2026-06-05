-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2024 at 11:16 PM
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
-- Database: `bookpro`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `title`, `author`, `description`, `image`, `price`, `category`, `quantity`, `created_at`, `updated_at`) VALUES
(7, 'Harry Potter', 'J.K. Rawling', 'Harry Potter is a series of seven fantasy novels written by British author J. K. Rowling. The novels chronicle the lives of a young wizard, Harry Potter, and his friends Hermione Granger and Ron Weasley, all of whom are students at Hogwarts School of Witchcraft and Wizardry. The main story arc concerns Harry\'s conflict with Lord Voldemort, a dark wizard who intends to become immortal, overthrow the wizard governing body known as the Ministry of Magic, and subjugate all wizards and Muggles (non-magical people).', '1716222565.jpg', '150', 'Sci-fi', '12', '2024-05-20 10:29:25', '2024-05-20 10:29:25'),
(8, 'দ্য ক্লায়েন্ট', 'জন গ্রিশাম', 'নির্জন এক জঙ্গলে কালো রঙের একটি লিঙ্কন গাড়ি এসে থামল। এগারো বছর বয়সি মার্ক সোয়ে আর তার ছোট ভাই গোপনে সিগারেট খেতে এসে দেখে ফেলল এক আইনজীবীর আত্মহত্যা। ঘটনাচক্রে মার্ক জানতে পারল ভয়াবহ এক গোপন কথা। আমেরিকার জটিল আইনি প্রক্রিয়া আর মাফিয়া খুনি-- এই দুই গ্যাঁড়াকলে পড়ে গেলো সে। তার পাশে এসে দাঁড়ালো মাত্র চার বছর ধরে আইন পেশায় নিয়োজিত রেজি লাভ। মার্ককে কথা বলাতে সব ধরণের আইন ভেঙে ফেলতে চায় প্রসিকিউটররা, মাফিয়ারা তাকে চুপ করাতে মরিয়া, আর রেজি লাভ যে কোন মূল্যে তার মক্কেলকে রক্ষা করতে দৃঢ় প্রতিজ্ঞ। শেষ পর্যন্ত রেজি লাভ বাজি ধরলেন জীবনের সাথে—এর ফলে হয় মার্ক মুক্তি পাবে, না হয় তাদের দু-জনের জীবনই বিপন্ন হবে।', '1716230641.jpg', '320', 'Mystry', '16', '2024-05-20 12:44:01', '2024-05-20 12:44:01'),
(9, 'Imposters on the Zoom!', 'John Buie', 'A practical guide to generating sales leads for marketing managers, sales leaders, owners & operators of B2B companies. With this book in your hands, you’ll: - Generate more inbound sales leads - Generate more revenue - Direct and audit your staff and 3rd party agencies better. Overcome imposter syndrome. Master B2B lead generation in any niche. Grow your business or career 10X.', '1716236309.jpg', '320', 'Non-Fiction', '30', '2024-05-20 14:18:29', '2024-05-20 14:18:29'),
(10, 'Dammi Mille Baci: Vienna Calling', 'Hyunah KIM', 'Dammi Mille Baci is the first book in the Vienna Calling series, a captivating romance set in the beautiful city of Vienna in 1992. It is full of witty banter, scorching chemistry, tantalizing and fabulous romantic scenes, and mystery, as it delves into the world of art, passion, and trauma... celebrating the beauty of art and the transformative power of creativity.', '1716236363.jpeg', '100', 'Love', '15', '2024-05-20 14:19:23', '2024-05-20 14:19:23'),
(11, 'A Smiley And McBlythe Mystery Collection', 'Bruce Hammack', 'Join blind former homicide detective, Steve Smiley, and his new partner as they unravel a scheme designed to rob a family of their inheritance, unearth a shocking family secret on their way to finding a killer, and tackle a tidal wave of mysteries and murder at a mystery writers\' convention in these delightful whodunits! Perfect for Hercule Poirot fans!', '1716236404.jpg', '100', 'Mystry', '10', '2024-05-20 14:20:04', '2024-05-20 14:20:04'),
(12, 'Slimy Things Did Crawl', 'Susan Kaye Quinn', 'SHORT STORY: At the bottom of the sea, a trawler crawls across an abyssal plain, carefully cleaning microplastics off the ancient mineral-rich nodules, when the crew finds something that shouldn’t be possible. A short solarpunk story in a near-future world, for fans of Kim Stanley Robinson\'s Ministry For the Future.', '1716236445.jpg', '0', 'Sci-fi', '-1', '2024-05-20 14:20:45', '2024-05-20 14:20:45'),
(13, 'The Sicilian’s Betrayal', 'Cindy Redding', 'Will there be a second chance at love for Liz and Rico? Feel the heat and tension in this secret heir to the billionaire story. A chance encounter brings Elizabeth Ferguson face to face with the man she despises. She never wanted to see the handsome Sicilian billionaire again. Years before, Ricardo DiMarco, took her innocence, used her, and tossed her out of his Fifth Avenue Penthouse and his life. Now, Liz must keep her secret from the man she once loved with all of her heart. Ricardo can never know that she kept the child he did not want. Hot blooded, Ricardo DiMarco, is the wealthy CEO of DiMarco Enterprises. He has it all, money, power, prestige-all but Liz that is. Ricardo never stopped lusting for the flame-haired beauty who left him to marry another man. When he discovers Liz working in a jewelry store and single-his thirst for revenge has no bounds. Ricardo plans a tantalizing revenge-to have Liz at his mercy for as long as he wants. Getting her fired and seducing her with his expert touch is only the beginning. He won\'t let Liz slip through his fingers this time.', '1716236549.jpg', '0', 'Love', '-1', '2024-05-20 14:22:29', '2024-05-20 14:22:29'),
(14, 'Mastermind', 'Helen Goltz', 'Special Agent Mitchell Parker and his team learn the magnitude of the international crime ring and launch an investigation. Washington, London, Paris... the clock is ticking. Can they figure out the game before it is too late?\r\n\r\n“An engrossingly compelling thriller... well-written and action-packed.” - MarciaB, Book Muster Down Under.', '1716236604.jpg', '0', 'Mystry', '-1', '2024-05-20 14:23:24', '2024-05-20 14:23:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
