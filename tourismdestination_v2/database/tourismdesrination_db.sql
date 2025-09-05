-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 15, 2025 at 07:29 AM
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
-- Database: `tourismdestination_db`
--
DROP DATABASE IF EXISTS `tourismdestination_db`;
CREATE DATABASE IF NOT EXISTS `tourismdestination_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `tourismdestination_db`;

-- --------------------------------------------------------

--
-- Table structure for table `carousel_ft_tb`
--

CREATE TABLE `carousel_ft_tb` (
  `cft_id` int(11) NOT NULL,
  `cft_name` varchar(100) NOT NULL,
  `cft_desc` varchar(800) NOT NULL,
  `cft_imgLink` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1 - Yes, 0 - No',
  `cft_img` varchar(1000) NOT NULL COMMENT 'could be a link or an uploaded file',
  `cft_moreLink` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1 - Yes, 0 - No',
  `cft_more` varchar(1000) NOT NULL COMMENT 'could be a link or an uploaded file',
  `cft_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carousel_ft_tb`
--

INSERT INTO `carousel_ft_tb` (`cft_id`, `cft_name`, `cft_desc`, `cft_imgLink`, `cft_img`, `cft_moreLink`, `cft_more`, `cft_date`) VALUES
(1, 'CHOCOLATE HILLS Bohol', 'The Chocolate Hills of Bohol, Philippines, are primarily known for their unique geological formation. These hills are a vast expanse of conical-shaped mounds, primarily covered in grass, that turn a distinctive chocolate-brown color during the dry season. This transformation gives them their name and makes them a striking natural wonder. ', '1', 'https://encrypted-tbn0.gstatic.com/licensed-image?q=tbn:ANd9GcQacxUpoympYO1uWWX_oJJcyGX86WAJNYN3bPA3jL9NWhG9SMPuiwLyleqptCDcSezFj3Vovkj5JoH-cmYglstad7_pFP9miLzu2oZRhA', '1', 'https://www.google.com/search?sca_esv=6d736987b85df9e7&sxsrf=AE3TifPS3J7smdvq-bewWV9FvXR64Q49_Q:1753751429039&udm=2&fbs=AIIjpHxU7SXXniUZfeShr2fp4giZMLQ4RPdPjLPmOakFCN7X8EE7njRrb2FMGWExx-5ARS2ePkf3FsHWrPuNuW8Cq2QqtEi-S3UAAE4rwi1cMD7l2vGmSNd51yxY3Q7AazeU7576xKI3BH4cHek3cCbYk3nTYGQX-pj9YFmit5y19U69rT6QH5B28Zpf_3NU5EqxKI0NgcxPd3SLZlPfghS2zkmJwgnYNg&q=bohol&sa=X&ved=2ahUKEwim5M6X8eCOAxXWsFYBHRtNKzMQtKgLegQIDBAB&biw=1280&bih=630&dpr=1.5#vhid=LkJMhg8oM4lfZM&vssid=mosaic', '2025-07-24 09:21:30'),
(2, 'Burj Khalifa', 'The Burj Khalifa is the tallest building in the world and a global icon. Truly a feat of engineering, the building represents the conceptual heart and soul of the city of Dubai. At 828m tall, this magnificent structure is located next to Dubai Mall and has drawn visitors from all over the world since opening in 2010.', '1', 'https://luxhabitat.ae/resizedimages/560w/development/57/source/d8f7c2fdab536da31783a3c43b4e728c.jpg', '1', 'https://www.google.com/search?q=burj+khalifa+dubai&sca_esv=6d736987b85df9e7&udm=2&biw=1280&bih=630&sxsrf=AE3TifOQ61Bkzp-EL2MXxllcsxvBs1h9yQ%3A1753751962524&ei=miGIaL_pH86-vr0P-Oiw8Ao&oq=burj&gs_lp=EgNpbWciBGJ1cmoqAggBMg0QABiABBixAxhDGIoFMgoQABiABBhDGIoFMg0QABiABBixAxhDGIoFMg0QABiABBixAxhDGIoFMgoQABiABBhDGIoFMgoQABiABBhDGIoFMgoQABiABBhDGIoFMgoQABiABBhDGIoFMgoQABiABBhDGIoFMgoQABiABBhDGIoFSIZuUABYhV5wBngAkAEAmAFkoAGDB6oBAzkuMbgBA8gBAPgBAZgCEKACqgfCAgcQIxgnGMkCwgIIEAAYgAQYsQPCAgsQABiABBixAxiDAcICBRAAGIAEwgIQEAAYgAQYsQMYQxiDARiKBcICBxAAGIAEGAqYAwCSBwQxNS4xoAeyNrIHAzkuMbgHmwfCBwYwLjE1LjHIBx8&sclient=img#vhid=BxipJ_JTGZtE9M&vssid=mosaic', '2025-07-24 09:39:59'),
(3, 'EL NIDO, Palawan', 'Palawan boasts numerous stunning beaches, both in the El Nido and Puerto Princesa areas. Some popular choices include Nacpan Beach, Duli Beach, and Ipil Beach in El Nido, and Nagtabon Beach and Talaudyong Beach in Puerto Princesa.', '1', 'https://mediaim.expedia.com/destination/1/dcc4b5ab1c594fa368c2c71f52313040.jpg', '1', 'https://www.google.com/search?q=el+nido+palawan&sca_esv=571e9f62cdadf4fd&udm=2&biw=1920&bih=929&sxsrf=AE3TifO2nq0OGZFTilM0SrhdxeeBhMGr7Q%3A1753166204224&ei=fDF_aL-4De7Q2roP9eaj0As&oq=El+nid&gs_lp=EgNpbWciBkVsIG5pZCoCCAAyDRAAGIAEGLEDGEMYigUyChAAGIAEGEMYigUyChAAGIAEGEMYigUyDRAAGIAEGLEDGEMYigUyChAAGIAEGEMYigUyCxAAGIAEGLEDGIMBMgoQABiABBhDGIoFMgoQABiABBhDGIoFMggQABiABBixAzIKEAAYgAQYQxiKBUj-GFAAWLYPcAB4AJABAJgBYKAB-wOqAQE2uAEDyAEA-AEBmAIGoAKFBMICBxAjGCcYyQLCAgUQABiABJgDAJIHATagB6wisgcBNrgHhQTCBwMwLjbIBwg&sclient=img', '2025-07-24 09:40:59'),
(4, 'Darvaza gas crater', 'The Darvaza gas crater, also known as the Door to Hell or Gates of Hell, officially the Shining of Karakum, is a burning natural gas field collapsed into a cavern near Darvaza, Turkmenistan. Hundreds of natural gas fires illuminate the floor and rim of the crater. The crater has been burning since 1971.', '1', 'https://upload.wikimedia.org/wikipedia/commons/8/8a/Darvasa_gas_crater_panorama.jpg', '1', 'https://www.google.com/search?sa=X&sca_esv=3d2007566768416b&sxsrf=AE3TifOuV9dPaMyuOu2cKdOyiFX5rxxoEg:1754883056039&udm=2&fbs=AIIjpHxU7SXXniUZfeShr2fp4giZ1Y6MJ25_tmWITc7uy4KIeuYzzFkfneXafNx6OMdA4MQUafbvnu2jqORbxlgbMxvgK2ZI98ZtIwWPWxhix0wpn9_qK6Fq014yFE2y_eRZix3yUwn2_HKj24fJr8kDzMgJG_-cfoOkGgpXWykGqc0Io1MNI3fZa4nN3NEITD6L06tqy4u_RaSQ3HnTWDFNmCpt_JjLZg&q=gate+to+hell&ved=2ahUKEwigy7Xp6IGPAxVRgK8BHW3PCnkQtKgLegQIEBAB&biw=1920&bih=945&dpr=1#vhid=BHqQSpdTvhO8cM&vssid=mosaic', '2025-08-11 11:29:53');

-- --------------------------------------------------------

--
-- Table structure for table `hero_ft_tb`
--

CREATE TABLE `hero_ft_tb` (
  `hft_id` int(11) NOT NULL,
  `hft_title` varchar(20) NOT NULL,
  `hft_subTitle` varchar(20) NOT NULL,
  `hft_desc` varchar(1000) NOT NULL,
  `hft_img` varchar(500) NOT NULL,
  `hft_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_ft_tb`
--

INSERT INTO `hero_ft_tb` (`hft_id`, `hft_title`, `hft_subTitle`, `hft_desc`, `hft_img`, `hft_date`) VALUES
(1, 'Boracay, ', 'White sand beach.', 'Palawan boasts numerous stunning beaches, both in the El Nido and Puerto Princesa areas. Some popular choices include Nacpan Beach, Duli Beach, and Ipil Beach in El Nido, and Nagtabon Beach and Talaudyong Beach in Puerto Princesa.', 'https://www.exploreshaw.com/wp-content/uploads/2019/04/DSCF9807.jpg', '2025-07-30 10:52:57'),
(2, 'Coron, Palawan. ', 'See for yourself.', 'Palawan boasts numerous stunning beaches, both in the El Nido and Puerto Princesa areas. Some popular choices include Nacpan Beach, Duli Beach, and Ipil Beach in El Nido, and Nagtabon Beach and Talaudyong Beach in Puerto Princesa.', 'https://i0.wp.com/filipeanut.art/wp-content/uploads/2023/03/Coron-island-karst-limestone-going-to-Twin-Lagoon-Coron-Palawan.jpg?fit=1900%2C1738&ssl=1', '2025-07-30 10:54:54'),
(3, 'Panglao.', 'The Best Sunset!', 'Palawan boasts numerous stunning beaches, both in the El Nido and Puerto Princesa areas. Some popular choices include Nacpan Beach, Duli Beach, and Ipil Beach in El Nido, and Nagtabon Beach and Talaudyong Beach in Puerto Princesa.', 'https://www.contiki.com/six-two/images/width=1900,height=0,crop=0/2024/03/michael-maga-ao-iSUUqI9Ao98-unsplash-e1709565324857.jpg', '2025-07-30 10:56:36'),
(4, 'MacArthur Park', 'I shall return', 'The MacArthur Leyte Landing Memorial National Park is a protected area of the Philippines that commemorates the historic landing of General Douglas MacArthur in Leyte Gulf at the start of the campaign to recapture and liberate the Philippines from Japanese occupation on 20 October 1944.', 'https://lh3.googleusercontent.com/gps-cs-s/AC9h4noHHDRvJ3qCDpO54903213S8XkuN2z3vnXzJ5ReOCA8rNv_kuaeFlPQSv5M1xwnxMjm4z0d9evgOJ-OZx44uxB3hw627Sx04-Gfszpp9U2-1mgD9cvRKDdAknRwIcbP7RLgGuLz2Q=s680-w680-h510-rw', '2025-08-11 14:15:53');

-- --------------------------------------------------------

--
-- Table structure for table `inquiry_tb`
--

CREATE TABLE `inquiry_tb` (
  `inq_id` int(11) NOT NULL,
  `inq_name` varchar(50) DEFAULT NULL,
  `inq_message` varchar(1000) NOT NULL,
  `inq_email` varchar(200) NOT NULL,
  `inq_contact` bigint(12) NOT NULL,
  `inq_isSeen` enum('1','0') NOT NULL DEFAULT '0' COMMENT '1 = true\r\n0 = flase',
  `inq_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiry_tb`
--

INSERT INTO `inquiry_tb` (`inq_id`, `inq_name`, `inq_message`, `inq_email`, `inq_contact`, `inq_isSeen`, `inq_date`) VALUES
(1, NULL, 'Sample message 1.', 'sample@gmail.com', 9123456789, '1', '2025-07-23 12:07:15'),
(3, NULL, 'Sample message 3', 'sample3@gmail.com', 9123456789, '1', '2025-07-23 06:10:21'),
(4, 'Sample Name', 'Sample message 4', 'sample4@gmail.com', 9123456789, '1', '2025-07-23 06:49:21'),
(5, 'Sample Name 2', 'Sample message 5', 'sample5@gmail.com', 9123456789, '1', '2025-07-23 12:51:44'),
(6, 'Mikko B Sabillo', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'sample7@gmail.com', 9123456789, '1', '2025-07-23 02:28:21'),
(7, 'Laurente', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'sample0@gmail.com', 9123456789, '1', '2025-07-23 02:33:51'),
(8, '', 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Consectetur adipiscing elit quisque faucibus ex sapien vitae. Ex sapien vitae pellentesque sem placerat in id. Placerat in id cursus mi pretium tellus duis. Pretium tellus duis convallis tempus leo eu aenean.', 'sample9@gmail.com', 9123456789, '1', '2025-07-23 02:35:02'),
(10, 'Deniel Laurente', 'aray ko!', 'email3@gmail.com', 9445165452, '1', '2025-07-23 02:47:23'),
(11, 'Ako lang to', 'Information  Overload', 'okayfine@gmail.com', 9887440217, '1', '2025-07-23 02:50:17'),
(15, 'Laurente', 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.', 'sample@gmail.com', 9123456789, '1', '2025-07-23 04:01:16');

-- --------------------------------------------------------

--
-- Table structure for table `user_tb`
--

CREATE TABLE `user_tb` (
  `user_id` int(11) NOT NULL,
  `user_lname` varchar(50) NOT NULL,
  `user_fname` varchar(50) NOT NULL,
  `user_mname` varchar(50) NOT NULL,
  `user_email` varchar(200) NOT NULL,
  `user_contact` bigint(12) NOT NULL,
  `user_type` enum('Admin','Client') NOT NULL DEFAULT 'Client',
  `user_uname` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_tb`
--

INSERT INTO `user_tb` (`user_id`, `user_lname`, `user_fname`, `user_mname`, `user_email`, `user_contact`, `user_type`, `user_uname`, `user_password`) VALUES
(1, 'Yu', 'Wendell', 'Rivas', 'sample_admin@gmail.com', 9123456789, 'Admin', 'sample_admin', '$2y$10$dOdJvg0Q6tSayrl4UdyUIuRcNNAuvvmoOy6IUAnhZd9rwc1xexDuW'),
(2, 'A', 'B', 'C', 'D', 0, '', 'G', '$2y$10$jfVC59EV18NRjiWJSXoOd.KdQINGSEi/cAaYYAlmP7aVVYgxiU55i');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carousel_ft_tb`
--
ALTER TABLE `carousel_ft_tb`
  ADD PRIMARY KEY (`cft_id`);

--
-- Indexes for table `hero_ft_tb`
--
ALTER TABLE `hero_ft_tb`
  ADD PRIMARY KEY (`hft_id`);

--
-- Indexes for table `inquiry_tb`
--
ALTER TABLE `inquiry_tb`
  ADD PRIMARY KEY (`inq_id`);

--
-- Indexes for table `user_tb`
--
ALTER TABLE `user_tb`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carousel_ft_tb`
--
ALTER TABLE `carousel_ft_tb`
  MODIFY `cft_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hero_ft_tb`
--
ALTER TABLE `hero_ft_tb`
  MODIFY `hft_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inquiry_tb`
--
ALTER TABLE `inquiry_tb`
  MODIFY `inq_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user_tb`
--
ALTER TABLE `user_tb`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
