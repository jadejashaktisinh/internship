-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2025 at 02:28 PM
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
-- Database: `shoper`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` varchar(200) NOT NULL,
  `category_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`) VALUES
('1752496310category6874f8b6a7e7c', 'watch'),
('1752571162category68761d1af3c16', 'footwear'),
('1752661443category68777dc366f1b', 'electronic'),
('1752754355category6878e8b3164ea', 'soke'),
('1752754718category6878ea1e910b6', 'lajsdasd');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` varchar(200) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `product_description` varchar(2000) NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL,
  `product_meta_id` varchar(200) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `thumbnail_image` varchar(200) NOT NULL,
  `product_status` varchar(200) NOT NULL,
  `category_id` varchar(200) NOT NULL,
  `subcategory_id` int(200) NOT NULL,
  `history` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_description`, `price`, `stock`, `product_meta_id`, `user_id`, `thumbnail_image`, `product_status`, `category_id`, `subcategory_id`, `history`) VALUES
('1752669167prod68779befaef51', 'Nervfit Orion S1 Smartwatch ', ' Immersive AMOLED Display with Functional Crown Control: Navigate effortlessly with the Functional Crown feature and enjoy a crystal-clear 1.43\" AMOLED display with Always-On functionality for vibrant visuals and smooth interaction. ✅ Bluetooth Calling & AI Voice Assistant: Make and receive calls directly from your wrist and access your AI voice assistant for quick commands and convenience on the go', 2299, 5000, '1752669167prod_meta68779befaf16d', '1752129406user686f5f7e9c548', '1752669167thumbnail68779befaf16f.jpg', 'active', '1752496310category6874f8b6a7e7c', 1752723063, 'product was updated by jadeja shaktisinh at 17-Jul-2025 04:59:58pm'),
('1752723142prod68786ec6a31b7', 'Nervfit Newly Launched Blaze Smartwatch 1.4” LED Display', 'Nervfit Newly Launched Blaze Smartwatch 1.4” LED Display, Bluetooth Calling, IP67 Waterproof, Heart Rate & SpO2 Monitor, Sleep & Stress Tracking, 7-Day Battery, Fitness & Sports Modes (Vibrant Gold)', 2229, 5000, '1752723142prod_meta68786ec6a31be', '1752129406user686f5f7e9c548', '1752723142thumbnail68786ec6a31bf.jpg', 'active', '1752496310category6874f8b6a7e7c', 1752723063, 'product was updated by jadeja shaktisinh at 17-Jul-2025 05:00:15pm');

-- --------------------------------------------------------

--
-- Table structure for table `product_meta`
--

CREATE TABLE `product_meta` (
  `product_meta_id` varchar(200) NOT NULL,
  `details` varchar(2000) NOT NULL,
  `product_id` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_meta`
--

INSERT INTO `product_meta` (`product_meta_id`, `details`, `product_id`) VALUES
('1752554347prod_meta6875db6b18dc1', 'a:4:{i:0;s:6:\"yellow\";i:1;s:4:\"2000\";i:2;s:4:\"coot\";i:3;a:2:{i:0;s:36:\"1752571931meta_img6876201b854e0.jpeg\";i:1;s:36:\"1752571931meta_img6876201b86a65.jpeg\";}}', '1752554347prod6875db6b18db8'),
('1752558820prod_meta6875ece40d6cf', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"plastic\";i:3;a:2:{i:0;s:36:\"1752571931meta_img6876201b854e0.jpeg\";i:1;s:36:\"1752571931meta_img6876201b86a65.jpeg\";}}', '1752558820prod6875ece40d6bb'),
('1752574717prod_meta68762afddd8c5', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:2:{i:0;s:36:\"1752574717meta_img68762afde3546.jpeg\";i:1;s:36:\"1752574717meta_img68762afde426d.jpeg\";}}', '1752574717prod68762afddd8bb'),
('1752644525prod_meta68773bad6e5b3', 'a:4:{i:0;s:0:\"\";i:1;s:0:\"\";i:2;s:0:\"\";i:3;a:2:{i:0;s:36:\"1752571931meta_img6876201b854e0.jpeg\";i:1;s:36:\"1752571931meta_img6876201b86a65.jpeg\";}}', '1752644525prod68773bad6e563'),
('1752647492prod_meta6877474410f7f', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:3:{i:0;s:36:\"1752647492meta_img687747441d173.jpeg\";i:1;s:36:\"1752647492meta_img687747441e13b.jpeg\";i:2;s:36:\"1752647492meta_img687747441ed3f.jpeg\";}}', '1752647492prod6877474410f48'),
('1752647771prod_meta6877485b563f1', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:2:{i:0;s:36:\"1752647771meta_img6877485b5c4bf.jpeg\";i:1;s:36:\"1752647771meta_img6877485b6b168.jpeg\";}}', '1752647771prod6877485b563e7'),
('1752648854prod_meta68774c96998bb', 'a:4:{i:0;s:5:\"black\";i:1;s:3:\"200\";i:2;s:6:\"lather\";i:3;a:3:{i:0;s:36:\"1752648854meta_img68774c96a9be4.jpeg\";i:1;s:36:\"1752648854meta_img68774c96aabc6.jpeg\";i:2;s:36:\"1752648854meta_img68774c96ab822.jpeg\";}}', '1752648854prod68774c96998b2'),
('1752656520prod_meta68776a885fec9', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:3:{i:0;s:36:\"1752656520meta_img68776a886b122.jpeg\";i:1;s:36:\"1752656520meta_img68776a886bac8.jpeg\";i:2;s:36:\"1752656520meta_img68776a886c500.jpeg\";}}', '1752656520prod68776a885f716'),
('1752657439prod_meta68776e1fe7a09', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:3:{i:0;s:36:\"1752657439meta_img68776e1ff1348.jpeg\";i:1;s:36:\"1752657439meta_img68776e1ff2409.jpeg\";i:2;s:36:\"1752657439meta_img68776e1ff30e0.jpeg\";}}', '1752657439prod68776e1fe77b8'),
('1752657549prod_meta68776e8d2b644', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:2:{i:0;s:36:\"1752657549meta_img68776e8d2f330.jpeg\";i:1;s:36:\"1752657549meta_img68776e8d300e6.jpeg\";}}', '1752657549prod68776e8d2b638'),
('1752657600prod_meta68776ec04e6f8', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"100\";i:2;s:7:\"some fb\";i:3;a:2:{i:0;s:36:\"1752657600meta_img68776ec05561c.jpeg\";i:1;s:36:\"1752657600meta_img68776ec056323.jpeg\";}}', '1752657600prod68776ec04e6f0'),
('1752657683prod_meta68776f13e348a', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:2:{i:0;s:36:\"1752657683meta_img68776f13ea09b.jpeg\";i:1;s:36:\"1752657683meta_img68776f13eaeeb.jpeg\";}}', '1752657683prod68776f13e3481'),
('1752663975prod_meta687787a782500', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:2:{i:0;s:36:\"1752571931meta_img6876201b854e0.jpeg\";i:1;s:36:\"1752571931meta_img6876201b86a65.jpeg\";}}', '1752663975prod687787a7823f6'),
('1752669167prod_meta68779befaf16d', 'a:4:{i:0;s:5:\"black\";i:1;s:5:\"500kg\";i:2;s:14:\"AMOLED Display\";i:3;a:2:{i:0;s:36:\"1752571931meta_img6876201b854e0.jpeg\";i:1;s:36:\"1752571931meta_img6876201b86a65.jpeg\";}}', '1752669167prod68779befaef51'),
('1752723142prod_meta68786ec6a31be', 'a:4:{i:0;s:5:\"black\";i:1;s:3:\"200\";i:2;s:14:\"AMOLED Display\";i:3;a:2:{i:0;s:36:\"1752571931meta_img6876201b854e0.jpeg\";i:1;s:36:\"1752571931meta_img6876201b86a65.jpeg\";}}', '1752723142prod68786ec6a31b7'),
('1752751886prod_meta6878df0eee27a', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:3:{i:0;s:36:\"1752751886meta_img6878df0ef0a4c.jpeg\";i:1;s:36:\"1752751886meta_img6878df0ef13db.jpeg\";i:2;s:36:\"1752751886meta_img6878df0ef1ea1.jpeg\";}}', '1752751886prod6878df0eee273'),
('1752752020prod_meta6878df94d2cbe', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"plastic\";i:3;a:2:{i:0;s:36:\"1752571931meta_img6876201b854e0.jpeg\";i:1;s:36:\"1752571931meta_img6876201b86a65.jpeg\";}}', '1752752020prod6878df94d2cb3'),
('1752752608prod_meta6878e1e0a6ea4', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"200\";i:2;s:7:\"some fb\";i:3;a:3:{i:0;s:36:\"1752752608meta_img6878e1e0af6cb.jpeg\";i:1;s:36:\"1752752608meta_img6878e1e0b0634.jpeg\";i:2;s:36:\"1752752608meta_img6878e1e0b12e7.jpeg\";}}', '1752752608prod6878e1e0a6e6e'),
('1752752662prod_meta6878e216a7f90', 'a:4:{i:0;s:0:\"\";i:1;s:0:\"\";i:2;s:0:\"\";i:3;a:3:{i:0;s:36:\"1752752662meta_img6878e216aa400.jpeg\";i:1;s:36:\"1752752662meta_img6878e216ab541.jpeg\";i:2;s:36:\"1752752662meta_img6878e216ac1c0.jpeg\";}}', '1752752662prod6878e216a7f88'),
('1752752715prod_meta6878e24bafad2', 'a:4:{i:0;s:0:\"\";i:1;s:0:\"\";i:2;s:0:\"\";i:3;a:3:{i:0;s:36:\"1752752715meta_img6878e24bb2fb5.jpeg\";i:1;s:36:\"1752752715meta_img6878e24bb3d4f.jpeg\";i:2;s:36:\"1752752715meta_img6878e24bb4afc.jpeg\";}}', '1752752715prod6878e24bafac9'),
('1752752830prod_meta6878e2bee1dee', 'a:4:{i:0;s:0:\"\";i:1;s:0:\"\";i:2;s:0:\"\";i:3;a:3:{i:0;s:36:\"1752752830meta_img6878e2bee4bdc.jpeg\";i:1;s:36:\"1752752830meta_img6878e2bee58a7.jpeg\";i:2;s:36:\"1752752830meta_img6878e2bee66e8.jpeg\";}}', '1752752830prod6878e2bee1de5'),
('1752753146prod_meta6878e3fa8c3c6', 'a:4:{i:0;s:5:\"white\";i:1;s:3:\"100\";i:2;s:7:\"some fb\";i:3;a:3:{i:0;s:36:\"1752753146meta_img6878e3fa90156.jpeg\";i:1;s:36:\"1752753146meta_img6878e3fa90db0.jpeg\";i:2;s:36:\"1752753146meta_img6878e3fa91993.jpeg\";}}', '1752753146prod6878e3fa8c3bd');

-- --------------------------------------------------------

--
-- Table structure for table `subcategory`
--

CREATE TABLE `subcategory` (
  `subcategory_id` varchar(200) NOT NULL,
  `subcategory_name` varchar(100) NOT NULL,
  `category_id` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategory`
--

INSERT INTO `subcategory` (`subcategory_id`, `subcategory_name`, `category_id`) VALUES
('1752648805sub_category68774c656d2a2', 'lofer', '1752571162category68761d1af3c16'),
('1752661476sub_category68777de4b3a47', 'mobile', '1752661443category68777dc366f1b'),
('1752661524sub_category68777e146ad41', 'laptop', '1752661443category68777dc366f1b'),
('1752661653sub_category68777e953651e', 'male', '1752496310category6874f8b6a7e7c'),
('1752723063sub_category68786e775cd9e', 'smartwatch', '1752496310category6874f8b6a7e7c'),
('1752723367sub_category68786fa789163', 'filp flop', '1752571162category68761d1af3c16'),
('1752747170sub_category6878cca272f00', 'ghjg', '1752571162category68761d1af3c16'),
('1752747231sub_category6878ccdfc393a', 'test', '1752571162category68761d1af3c16'),
('1752753528sub_category6878e5787d17c', 'boys', 'undefined'),
('1752753891sub_category6878e6e31a1fb', 'lofer', 'undefined'),
('1752753913sub_category6878e6f96a182', 'lofer', 'undefined'),
('1752753913sub_category6878e6f96d9dc', 'lofer', 'undefined'),
('1752754020sub_category6878e764130c0', 'lofer', 'undefined');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` varchar(200) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `role` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`) VALUES
('1752129406user686f5f7e9c548', 'jadeja shaktisinh', 'jadejashakti111@gmail.com', '/No7BsU52B2SaH9Vso94EA==', 'admin'),
('1752643545user687737d9bb2ee', 'dharmik lathiya', 'dharmik123@gmail.com', 'XK1vxZgIiX8e4pjTLKC7Gw==', 'manager');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `product_meta`
--
ALTER TABLE `product_meta`
  ADD PRIMARY KEY (`product_meta_id`);

--
-- Indexes for table `subcategory`
--
ALTER TABLE `subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
