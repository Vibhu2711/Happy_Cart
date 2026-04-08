-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 29, 2026 at 05:11 PM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `happy_cart`
--

-- --------------------------------------------------------

--
-- Table structure for table `res_addtocart_master`
--

DROP TABLE IF EXISTS `res_addtocart_master`;
CREATE TABLE IF NOT EXISTS `res_addtocart_master` (
  `atcid` int NOT NULL AUTO_INCREMENT,
  `custname` varchar(200) NOT NULL,
  `sessionid` varchar(100) NOT NULL,
  `pid` int NOT NULL,
  `pquantity` int NOT NULL,
  `pprice1` int NOT NULL,
  `pamout` int NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `size` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`atcid`)
) ENGINE=MyISAM AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `res_addtocart_master`
--

INSERT INTO `res_addtocart_master` (`atcid`, `custname`, `sessionid`, `pid`, `pquantity`, `pprice1`, `pamout`, `username`, `size`) VALUES
(74, '', '86763', 6, 5, 500, 2500, NULL, NULL),
(73, '', '86763', 10, 2, 250, 500, NULL, NULL),
(72, '', '86763', 7, 5, 70, 350, NULL, NULL),
(70, '', '86763', 11, 1, 5000, 5000, NULL, NULL),
(69, '', '95208', 6, 2, 500, 1000, NULL, NULL),
(67, '', '74522', 8, 8, 500, 4000, NULL, NULL),
(68, '', '74522', 7, 2, 70, 140, NULL, NULL),
(83, '', '7489', 6, 1, 500, 500, NULL, NULL),
(82, '', '7489', 9, 1, 1000, 1000, NULL, NULL),
(81, '', '7489', 0, 1, 0, 0, NULL, NULL),
(84, '', '', 20, 1, 306, 306, 'zala vandna', NULL),
(85, '', '', 9, 1, 1000, 1000, 'zala vandna', NULL),
(89, '', '23438', 6, 1, 500, 500, NULL, NULL),
(90, '', '23438', 38, 2, 499, 998, NULL, ''),
(91, '', '23438', 6, 1, 500, 500, NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `res_admin_master`
--

DROP TABLE IF EXISTS `res_admin_master`;
CREATE TABLE IF NOT EXISTS `res_admin_master` (
  `aid` int NOT NULL AUTO_INCREMENT,
  `aname` varchar(30) NOT NULL,
  `aphone` int NOT NULL,
  `aaddr` varchar(50) NOT NULL,
  `apassword` varchar(8) NOT NULL,
  `aemail` varchar(50) NOT NULL,
  PRIMARY KEY (`aid`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `res_admin_master`
--

INSERT INTO `res_admin_master` (`aid`, `aname`, `aphone`, `aaddr`, `apassword`, `aemail`) VALUES
(1, 'abc', 12345, 'baroda', '12', 'v@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `res_cart_details`
--

DROP TABLE IF EXISTS `res_cart_details`;
CREATE TABLE IF NOT EXISTS `res_cart_details` (
  `cdid` int NOT NULL AUTO_INCREMENT,
  `cartid` int NOT NULL,
  `pid` int NOT NULL,
  `pquantity` int NOT NULL,
  `pprice1` int NOT NULL,
  `pamout` int NOT NULL,
  PRIMARY KEY (`cdid`)
) ENGINE=MyISAM AUTO_INCREMENT=362 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `res_cart_details`
--

INSERT INTO `res_cart_details` (`cdid`, `cartid`, `pid`, `pquantity`, `pprice1`, `pamout`) VALUES
(358, 151, 11, 2, 5000, 10000),
(357, 0, 11, 2, 5000, 10000),
(356, 0, 11, 1, 5000, 5000),
(355, 150, 6, 2, 500, 1000);

-- --------------------------------------------------------

--
-- Table structure for table `res_cart_master`
--

DROP TABLE IF EXISTS `res_cart_master`;
CREATE TABLE IF NOT EXISTS `res_cart_master` (
  `cartid` int NOT NULL AUTO_INCREMENT,
  `custid` int NOT NULL,
  `cdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ctamount` int NOT NULL,
  `custname` varchar(500) NOT NULL,
  PRIMARY KEY (`cartid`)
) ENGINE=MyISAM AUTO_INCREMENT=155 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `res_cart_master`
--

INSERT INTO `res_cart_master` (`cartid`, `custid`, `cdate`, `ctamount`, `custname`) VALUES
(149, 29, '2025-03-27 09:35:07', 10, 'vaibhavi'),
(147, 29, '2025-02-27 05:39:32', 4290, 'vaibhavi'),
(148, 11, '2025-02-27 05:47:09', 4290, 'kunal'),
(150, 29, '2025-03-27 09:37:25', 1010, 'vaibhavi'),
(151, 31, '2025-12-29 12:05:41', 10010, 'vaibhu'),
(152, 31, '2025-12-29 17:59:43', 10010, 'vaibhu'),
(153, 31, '2025-12-29 17:59:54', 10010, 'vaibhu'),
(154, 31, '2025-12-29 17:59:55', 10010, 'vaibhu');

-- --------------------------------------------------------

--
-- Table structure for table `res_category_master`
--

DROP TABLE IF EXISTS `res_category_master`;
CREATE TABLE IF NOT EXISTS `res_category_master` (
  `cid` int NOT NULL AUTO_INCREMENT,
  `cname` varchar(30) NOT NULL,
  `cimage` varchar(500) NOT NULL,
  `cdesc` varchar(500) NOT NULL,
  PRIMARY KEY (`cid`)
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `res_category_master`
--

INSERT INTO `res_category_master` (`cid`, `cname`, `cimage`, `cdesc`) VALUES
(1, 'Clothing', 'cat-1.jpg', 'very good'),
(5, 'Accessories', 'accessories.jpeg', 'very good'),
(6, 'electronics', 'electronic.jpg', 'all electonic items'),
(8, 'Jewellry', 'jewellery set.jpg', 'designer Jewellry'),
(9, 'Shoes', 'product-4.jpg', 'vxvf'),
(17, 'Toys', 'panda.jpeg', 'teddy '),
(19, 'watch', 'product-6.jpg', 'man and woman watches '),
(21, 'dresses ', 'dresses.png', 'long dresses '),
(22, 'Winter wear', 'winter wear.png', 'Winter wear'),
(23, 'Home Decor', 'home&decor.png', 'Home Decor'),
(24, 'kitchen & Home', 'kichen.png', 'kitchen & Home'),
(25, 'Beauty ', 'beauty.png', 'Beauty '),
(26, 'Travel Bags', 'bag.png', 'Travel Bags');

-- --------------------------------------------------------

--
-- Table structure for table `res_customer_master`
--

DROP TABLE IF EXISTS `res_customer_master`;
CREATE TABLE IF NOT EXISTS `res_customer_master` (
  `custid` int NOT NULL AUTO_INCREMENT,
  `custname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `custphone` int NOT NULL,
  `custaddress` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `custpassword` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `custemail` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `custbd` date NOT NULL,
  PRIMARY KEY (`custid`)
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `res_customer_master`
--

INSERT INTO `res_customer_master` (`custid`, `custname`, `custphone`, `custaddress`, `custpassword`, `custemail`, `custbd`) VALUES
(9, 'sejal odedara', 322005, ' kandoda', 'a87ff679a2f3e71d9181a67b7542122c', 's@gmail.com', '2025-02-11'),
(31, 'vaibhu', 1234567890, 'baroda', '81dc9bdb52d04dc20036dbd8313ed055', 'v@gmail.com', '0000-00-00'),
(32, 'vaibhu', 1234567890, 'baroda', '81dc9bdb52d04dc20036dbd8313ed055', 'v@gmail.com', '0000-00-00'),
(33, 'zala vandna', 2147483647, 'Porbandar ', '1a2a7641840291fbe90ba9a646ce4ba3', 'vandna@gmail.com', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `res_like_master`
--

DROP TABLE IF EXISTS `res_like_master`;
CREATE TABLE IF NOT EXISTS `res_like_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pid` int NOT NULL,
  `pname` varchar(500) NOT NULL,
  `pimage` varchar(500) NOT NULL,
  `price1` int NOT NULL,
  `price2` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `res_like_master`
--

INSERT INTO `res_like_master` (`id`, `pid`, `pname`, `pimage`, `price1`, `price2`) VALUES
(37, 38, 'Graceful  Dress', 'd-2.png', 499, 999),
(36, 20, 'fancy candle holders', 'HM.jpeg', 306, 344),
(10, 13, 'pendal', 'pendal.jpg', 200, 250),
(34, 9, 'toys', 'cteddy.jpeg', 1000, 2000),
(35, 7, 'pin', 'hair pin.jpg', 70, 100),
(38, 6, 'jeans ', 'high-rise jeans.jpeg', 500, 550),
(39, 10, 'light', 'product-3.jpg', 250, 300);

-- --------------------------------------------------------

--
-- Table structure for table `res_order_items`
--

DROP TABLE IF EXISTS `res_order_items`;
CREATE TABLE IF NOT EXISTS `res_order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `pid` int NOT NULL,
  `pname` varchar(50) NOT NULL,
  `pquantity` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `res_order_master`
--

DROP TABLE IF EXISTS `res_order_master`;
CREATE TABLE IF NOT EXISTS `res_order_master` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `custid` int NOT NULL,
  `custname` varchar(50) NOT NULL,
  `custcontact` varchar(50) NOT NULL,
  `custaddr` varchar(50) NOT NULL,
  `total_amount` int NOT NULL,
  `payment_m` varchar(50) NOT NULL,
  `razorpay_payment_id` varchar(255) NOT NULL,
  `order_status` varchar(50) NOT NULL,
  PRIMARY KEY (`order_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `res_product_master`
--

DROP TABLE IF EXISTS `res_product_master`;
CREATE TABLE IF NOT EXISTS `res_product_master` (
  `pid` int NOT NULL AUTO_INCREMENT,
  `pname` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `pdesc` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `pprice1` int NOT NULL,
  `pprice2` int NOT NULL,
  `pimage` varchar(500) NOT NULL,
  `cid` int NOT NULL,
  PRIMARY KEY (`pid`)
) ENGINE=MyISAM AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `res_product_master`
--

INSERT INTO `res_product_master` (`pid`, `pname`, `pdesc`, `pprice1`, `pprice2`, `pimage`, `cid`) VALUES
(10, 'light', 'elctronic item', 250, 300, 'product-3.jpg', 6),
(6, 'jeans ', 'jeans for woman', 500, 550, 'high-rise jeans.jpeg', 1),
(8, 'mens ', 'men shoes', 500, 1000, 'product-4.jpg', 9),
(9, 'toys', 'baby toys ', 1000, 2000, 'cteddy.jpeg', 17),
(11, 'watch', 'man watch', 5000, 5550, 'men watch.jpg', 19),
(13, 'pendal', 'gitls pendal ', 200, 250, 'pendal.jpg', 8),
(20, 'fancy candle holders', 'candle holder 6', 306, 344, 'HM.jpeg', 23),
(21, 'string light\'s ', 'warm white LED', 102, 128, 'hm 2.jpeg', 23),
(25, 'SLICER', '6 IN 1 SLICER,6 in 1 Slicer & Grater with Safety Holder & Extra Sharp V Blade, Includes 6 Detachable Slicers, Ripple, Greater Suitable for Onion,Carrot, Tomato, Cucumber, Beat & Vegetable NEW LIFE', 134, 144, 'slicer.png', 24),
(23, 'stylish wall lights', 'black body home decor led fancy wall light', 237, 261, 'hm 3.jpeg', 23),
(24, 'kids toothpaste ', 'mother sparsh kids natural toothpaste - 50g', 122, 140, 'ww-1.jpeg', 27),
(26, 'Oil Dispenser Bottle', '250ml Oil Dispenser Bottle with Silicone Basting Brush – Multipurpose Oil Brush Bottle for Cooking, Baking & Grilling', 145, 169, 'Oil Dispenser Bottle.png', 24),
(27, 'Compact Chopper ', 'Compact Chopper with Blades effortlessly Chopping Big Size Kitchen Dori Handy Vegetable and Fruit Manual Onion Dry Fruit Salad Maker Vegetable Quick Chopper (450 ml, Green)', 114, 125, 'Compact Chopper.png', 24),
(28, ' chopping board', 'trendy chopping board/cutting board/wood cutting board/best cutting board for kitchen', 110, 150, 'chopping board.png', 24),
(29, 'Backpack', 'trendy backpak for girls', 172, 199, 'tb-1.png', 26),
(30, 'Travel Bag', 'Large Capacity Folding Travel Bag Lightweight Waterproof Carry Luggage Bag Travel Duffle Handbags Travelling Bag for Women and Men Large Capacity Folding Duffel bags', 238, 268, 'tb-2.png', 26),
(31, 'Furr jacket woolen', 'Furr jacket woolen for woman', 302, 399, 'ww-1.png', 22),
(32, 'Sweatshirt', 'Fancy Designer Printed Sweatshirts', 210, 250, 'ww-2.png', 22),
(33, 'T-shirt', 'Trendy T-shirts for Womens & Girls.', 203, 299, 'ww-3.png', 22),
(34, 'Lipsticks', 'Ultra Smooth Non-Transfer Liquid Matte Beauty Lipstick Set of 12 Multicolor Lipsticks For (Girls/Women)', 469, 499, 'b-1.png', 25),
(35, 'Eyeliner', 'Blue Heaven Get Bold Eyeliner 7Ml + Mascara 6.5Ml + Kajal Pencil 3.2G Balck (Set of 3', 163, 200, 'b-2.png', 25),
(36, 'Powder Compact', '', 271, 532, 'b-3.png', 25),
(37, 'fancy western dress', 'Girls and womens new arrival special design in black color fancy western dress for holiday wear, party wear ,special function in solid design', 687, 699, 'd-1.png', 21),
(38, 'Graceful  Dress', 'Urbane Graceful Women Dresses', 499, 999, 'd-2.png', 21);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
