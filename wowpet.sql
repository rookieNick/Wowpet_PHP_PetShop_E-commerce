-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2024 at 04:24 PM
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
-- Database: `wowpet`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` varchar(200) NOT NULL,
  `account_id` varchar(200) NOT NULL,
  `created_time` varchar(200) NOT NULL,
  `updated_time` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `account_id`, `created_time`, `updated_time`) VALUES
('CR2024120001', 'M2024120001', '', '2024-12-28 22:00:04'),
('CR2024120002', 'M2024110002', '2024-12-25 09:16:55', '2024-12-25 09:16:55'),
('CR2024120003', 'M2024120007', '2024-12-28 21:35:32', '2024-12-29 21:05:31'),
('CR2024120004', 'M2024120011', '2024-12-29 20:53:06', '2024-12-29 20:53:06');

-- --------------------------------------------------------

--
-- Table structure for table `cart_line`
--

CREATE TABLE `cart_line` (
  `cart_line_id` varchar(20) NOT NULL,
  `cart_id` varchar(20) NOT NULL,
  `product_id` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `product_qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_line`
--

INSERT INTO `cart_line` (`cart_line_id`, `cart_id`, `product_id`, `product_qty`) VALUES
('CRL2024120001', 'CR2024120002', 'P2024110027', 6);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `categoryID` varchar(200) NOT NULL,
  `supplies_type` varchar(200) DEFAULT NULL,
  `pet_type` varchar(200) DEFAULT NULL,
  `status` varchar(200) DEFAULT NULL,
  `created_by` varchar(200) DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_by` varchar(200) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`categoryID`, `supplies_type`, `pet_type`, `status`, `created_by`, `created_date`, `updated_by`, `updated_date`) VALUES
('CAT2024110001', 'Bed', 'Cat', 'Active', 'M2024110004', '2024-12-02 15:27:18', NULL, NULL),
('CAT2024110002', 'Food', 'Cat', 'Active', 'M2024110004', '2024-12-02 15:27:18', NULL, NULL),
('CAT2024110003', 'Accessories', 'Cat', 'Active', 'M2024110004', '2024-12-02 15:27:18', NULL, NULL),
('CAT2024110004', 'Food', 'Dog', 'Active', 'M2024110004', '2024-12-02 15:27:18', NULL, NULL),
('CAT2024110005', 'Bed', 'Dog', 'Active', 'M2024110004', '2024-12-02 15:27:18', NULL, NULL),
('CAT2024110006', 'Accessories', 'Dog', 'Active', 'M2024110004', '2024-12-02 15:27:18', NULL, NULL),
('CAT2024120001', 'Food', 'Turtle', 'Active', 'M2024110004', '2024-12-02 15:27:18', NULL, NULL),
('CAT2024120002', 'Bed', 'Turtle', 'Active', 'M2024110004', '2024-12-04 02:11:41', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orderline`
--

CREATE TABLE `orderline` (
  `ORDERLINEID` varchar(20) NOT NULL,
  `ORDERID` varchar(200) NOT NULL,
  `PRODUCTID` varchar(12) DEFAULT NULL,
  `PRODUCTQTY` int(6) DEFAULT NULL,
  `SUBTOTAL` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orderline`
--

INSERT INTO `orderline` (`ORDERLINEID`, `ORDERID`, `PRODUCTID`, `PRODUCTQTY`, `SUBTOTAL`) VALUES
('ORL20240001', 'OR2024120001', 'P2024110022', 4, 66.00),
('ORL20240002', 'OR2024120001', 'P2024110023', 3, 53.70),
('ORL20240003', 'OR2024120002', 'P2024110029', 3, 141.60),
('ORL20240004', 'OR2024120003', 'P2024110030', 7, 162.40),
('ORL20240005', 'OR2024120003', 'P2024110031', 3, 119.70),
('ORL20240006', 'OR2024120003', 'P2024110027', 3, 15.30),
('ORL20240007', 'OR2024120004', 'P2024110022', 4, 66.00),
('ORL20240008', 'OR2024120004', 'P2024110032', 5, 142.50),
('ORL20240009', 'OR2024120005', 'P2024110031', 4, 159.60),
('ORL20240010', 'OR2024120005', 'P2024110027', 2, 10.20),
('ORL20240011', 'OR2024120005', 'P2024110029', 1, 47.20),
('ORL20240012', 'OR2024120006', 'P2024110025', 4, 19.64),
('ORL20240013', 'OR2024120007', 'P2024110030', 4, 92.80),
('ORL20240014', 'OR2024120007', 'P2024110031', 1, 39.90),
('ORL20240015', 'OR2024120008', 'P2024110027', 7, 35.70),
('ORL20240016', 'OR2024120008', 'P2024110029', 1, 47.20),
('ORL20240017', 'OR2024120009', 'P2024110029', 3, 141.60),
('ORL20240018', 'OR2024120009', 'P2024110022', 5, 82.50),
('ORL20240019', 'OR2024120009', 'P2024110023', 2, 35.80),
('ORL20240020', 'OR2024120010', 'P2024110030', 3, 69.60),
('ORL20240021', 'OR2024120011', 'P2024110031', 7, 279.30),
('ORL20240022', 'OR2024120012', 'P2024110027', 7, 35.70),
('ORL20240023', 'OR2024120013', 'P2024110029', 3, 141.60),
('ORL20240024', 'OR2024120013', 'P2024110022', 3, 49.50),
('ORL20240025', 'OR2024120014', 'P2024110030', 4, 92.80),
('ORL20240026', 'OR2024120015', 'P2024110029', 1, 47.20),
('ORL20240027', 'OR2024120016', 'P2024110022', 4, 66.00),
('ORL20240028', 'OR2024120017', 'P2024110023', 1, 17.90),
('ORL20240029', 'OR2024120018', 'P2024110032', 5, 142.50),
('ORL20240030', 'OR2024120018', 'P2024110022', 4, 66.00),
('ORL20240031', 'OR2024120019', 'P2024110023', 1, 17.90),
('ORL20240032', 'OR2024120020', 'P2024110022', 1, 16.50),
('ORL20240033', 'OR2024120020', 'P2024110027', 2, 10.20),
('ORL20240034', 'OR2024120021', 'P2024110029', 1, 47.20);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `ORDERID` varchar(200) NOT NULL,
  `SHIPPINGADDRESS` varchar(50) DEFAULT NULL,
  `STATUS` varchar(20) DEFAULT NULL,
  `ACCOUNTID` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ORDERDATE` varchar(19) DEFAULT NULL,
  `COMPLETIONDATE` varchar(19) DEFAULT NULL,
  `TOTALAMOUNT` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`ORDERID`, `SHIPPINGADDRESS`, `STATUS`, `ACCOUNTID`, `ORDERDATE`, `COMPLETIONDATE`, `TOTALAMOUNT`) VALUES
('OR2024120001', '412, meowmeow', 'WAITFORAPPROVAL', 'M2024120001', '29-12-2024 20:09:55', '2024-12-29 20:10:20', 113.82),
('OR2024120002', '412, meowmeow', 'PAID', 'M2024120001', '29-12-2024 20:10:38', '2024-12-29 20:10:45', 130.07),
('OR2024120003', '412, meowmeow', 'PAID', 'M2024120001', '29-12-2024 20:11:33', '2024-12-29 20:14:30', 220.67),
('OR2024120004', '123', 'PAID', 'M2024120009', '29-12-2024 20:16:27', '2024-12-29 20:16:48', 179.71),
('OR2024120005', '123', 'PAID', 'M2024120009', '29-12-2024 20:17:18', '2024-12-29 20:17:29', 186.01),
('OR2024120006', '123', 'PAID', 'M2024120009', '29-12-2024 20:17:51', '2024-12-29 20:18:02', 39.57),
('OR2024120007', 'taman 123', 'PAID', 'M2024120011', '29-12-2024 20:19:19', '2024-12-29 20:19:38', 117.29),
('OR2024120008', 'taman 123', 'PAID', 'M2024120011', '29-12-2024 20:20:13', '2024-12-29 20:20:39', 82.18),
('OR2024120009', '412, meowmeow', 'PAID', 'M2024120001', '29-12-2024 20:25:07', '2024-12-29 20:26:41', 217.85),
('OR2024120010', '412, meowmeow', 'PAID', 'M2024120001', '29-12-2024 20:28:41', '2024-12-29 20:29:07', 76.64),
('OR2024120011', '412, meowmeow', 'PAID', 'M2024120001', '29-12-2024 20:29:29', '2024-12-29 20:29:49', 232.24),
('OR2024120012', '412, meowmeow', 'PAID', 'M2024120001', '29-12-2024 20:30:06', '2024-12-29 20:30:20', 51.49),
('OR2024120013', 'taman 123', 'PAID', 'M2024120011', '29-12-2024 20:31:20', '2024-12-29 20:31:39', 158.46),
('OR2024120014', 'taman 123', 'PAID', 'M2024120011', '29-12-2024 20:31:54', '2024-12-29 20:32:07', 89.17),
('OR2024120015', 'taman 123', 'PAID', 'M2024120011', '29-12-2024 20:32:21', '2024-12-29 20:33:59', 60.02),
('OR2024120016', '412, meowmeow', 'PAID', 'M2024120001', '29-12-2024 20:38:33', '2024-12-29 20:39:22', 73.97),
('OR2024120017', 'taman 123', 'UNPAID', 'M2024120011', '29-12-2024 20:53:36', NULL, 17.90),
('OR2024120018', '412, meowmeow', 'UNPAID', 'M2024120001', '29-12-2024 20:53:52', NULL, 208.50),
('OR2024120019', '412, meowmeow', 'UNPAID', 'M2024120001', '29-12-2024 21:02:49', NULL, 17.90),
('OR2024120020', 'Sinar Kopi O', 'PAID', 'M2024120007', '29-12-2024 21:05:37', '2024-12-29 21:07:43', 42.57),
('OR2024120021', 'Sinar Kopi O', 'PAID', 'M2024120007', '29-12-2024 21:05:57', '2024-12-29 21:06:10', 60.02);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `UNITPRICE` decimal(5,2) DEFAULT NULL,
  `UPDATEDBY` varchar(200) DEFAULT NULL,
  `CREATEDBY` varchar(200) DEFAULT NULL,
  `ISACTIVE` varchar(200) DEFAULT NULL,
  `CATEGORYID` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `CREATEDDATE` varchar(200) DEFAULT NULL,
  `UPDATEDDATE` varchar(200) DEFAULT NULL,
  `productID` varchar(200) NOT NULL,
  `STOCKQTY` int(4) DEFAULT NULL,
  `NAME` varchar(200) DEFAULT NULL,
  `DESCRIPTION` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`UNITPRICE`, `UPDATEDBY`, `CREATEDBY`, `ISACTIVE`, `CATEGORYID`, `CREATEDDATE`, `UPDATEDDATE`, `productID`, `STOCKQTY`, `NAME`, `DESCRIPTION`) VALUES
(16.50, 'M2024110004', '', 'Active', 'CAT2024110002', '06-05-2024 17:28:44', '2024-12-03 11:19:35', 'P2024110022', 99, 'Friskies Adult Seafood Sensations 1.1kg', 'Nutritious blend of real chicken, fish, and vegetables.'),
(17.90, 'M2024110004', '', 'Active', 'CAT2024110002', '06-05-2024 17:45:54', '2024-12-03 11:19:42', 'P2024110023', 187, 'ProDiet Dry Cat Food Gourmet Seafood 1.5kg', 'Packed with essential vitamins and minerals for feline health.'),
(167.00, 'M2024110004', '', 'Active', 'CAT2024110002', '06-05-2024 17:48:10', '2024-12-03 11:19:48', 'P2024110024', 0, 'Meow Mix Original Choice Dry Cat Food, 6.3-Pound Bag', 'Made with high-quality, natural ingredients for optimal digestion.'),
(4.91, '', '', 'Active', 'CAT2024110001', '06-05-2024 17:52:37', '11-08-2024 14:25:14', 'P2024110025', 1657, 'GUN PET Cat Hammock Bed Hanging Bed', 'Cat SUPER COMFORTABLE Hanging Bed'),
(32.90, '', '', 'Active', 'CAT2024110001', '06-05-2024 17:53:21', '06-05-2024 17:53:21', 'P2024110026', 0, 'KAWANKU Cat Bed Tilam Kucing XXL', 'Double side available, breathable, comfortable, warm.'),
(5.10, 'M2024110004', '', 'Active', 'CAT2024110003', '06-05-2024 17:54:47', '2024-12-03 11:20:01', 'P2024110027', 120, 'Interactive Cat Toy Hands Like Gesture Cat Hand Toy', 'The funny cat hands, the perfect interactive toy for your feline friends!'),
(3.27, 'M2024110004', '', 'Inactive', 'CAT2024110003', '06-05-2024 17:56:39', '2024-12-03 12:04:24', 'P2024110028', 28, 'BETOP Cartoon Cat Toy Funny Interactive Plush Cute Cats', 'Made of safe and non toxic fabric material, safe for cats playing.'),
(47.20, 'M2024110004', '', 'Active', 'CAT2024110003', '06-05-2024 17:58:40', '2024-12-03 11:20:15', 'P2024110029', 75, 'Remote Smart Cat Toy,Active Rolling Car with Replaceable Car', 'automatic obstacle avoidance and indicator light'),
(23.20, 'M2024110004', '', 'Active', 'CAT2024110004', '06-05-2024 18:00:14', '2024-12-03 11:20:28', 'P2024110030', 32, 'Pedigree Denta Stix M (14 Sticks) 344g', 'Rich in protein from real meat sources like beef, chicken, and lamb'),
(39.90, 'M2024110004', '', 'Active', 'CAT2024110004', '06-05-2024 18:00:38', '2024-12-03 11:20:34', 'P2024110031', 74, 'Jerhigh Stick Dog\'s Treat 400g', 'Formulated with whole grains and vegetables for energy and digestion.'),
(28.50, 'M2024110004', '', 'Active', 'CAT2024110004', '06-05-2024 18:01:12', '2024-12-03 11:20:40', 'P2024110032', 544, 'Hug Chicken & Rice Flavor Dog Food 2kg', 'Essential vitamins and minerals for overall canine wellness'),
(121.25, 'M2024110004', '', 'Active', 'CAT2024110005', '06-05-2024 18:02:32', '2024-12-03 11:20:46', 'P2024110033', 45, 'cage for dog dog house outdoor Dog Cage Heavy Duty Dog', 'newly upgraded thickened square tube'),
(351.20, 'M2024110004', '', 'Active', 'CAT2024110005', '06-05-2024 18:03:41', '2024-12-03 11:20:56', 'P2024110034', 37, 'QM Dog Crate Medium and Large Indoor Large Dog', 'Folding design, ready to use without complicated installation'),
(17.50, 'M2024110004', '', 'Active', 'CAT2024110006', '06-05-2024 18:05:10', '2024-12-03 11:21:07', 'P2024110036', 513, 'Topsy TPR Dog Chew Toy Non-Toxic Bite Resistant Ball Knot Rope Toys For Dogs', 'Made of TPR, Durable & Safe, Non-toxic for long term use for your pet chewing and playing.'),
(16.00, 'M2024110004', '', 'Active', 'CAT2024110006', '06-05-2024 18:06:04', '2024-12-03 11:21:26', 'P2024110037', 359, 'Dog Sound Toy Molar Bite-Resistant', 'Creates positive association with toys for dogs and reduces their anxiety, boredom and destructive behavior. Strong dog chew toy can play both indoor and outdoor'),
(38.00, 'M2024110004', 'M2024110004', 'Active', 'CAT2024110002', '2024-12-02 16:17:43', '2024-12-02 17:19:20', 'P2024120001', 1234, 'Sarar Super Premium Cat Food 2kg / Makanan Kucing', 'Sarar Super Premium Cat Food 2kg / Makanan Kucing');

-- --------------------------------------------------------

--
-- Table structure for table `product_img`
--

CREATE TABLE `product_img` (
  `productImageId` varchar(200) NOT NULL,
  `imagePath` varchar(200) NOT NULL,
  `productId` varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_img`
--

INSERT INTO `product_img` (`productImageId`, `imagePath`, `productId`) VALUES
('PIMG2024120001', '/assets/uploads/product_P2024110022_20241203_155500_0001.png', 'P2024110022'),
('PIMG2024120002', '/assets/uploads/product_P2024110022_20241203_155500_0002.png', 'P2024110022'),
('PIMG2024120003', '/assets/uploads/product_P2024110023_20241203_155508_0003.jpg', 'P2024110023'),
('PIMG2024120004', '/assets/uploads/product_P2024110023_20241203_155508_0004.jpg', 'P2024110023'),
('PIMG2024120005', '/assets/uploads/product_P2024110023_20241203_155508_0005.jpg', 'P2024110023'),
('PIMG2024120006', '/assets/uploads/product_P2024110024_20241203_155520_0006.jpg', 'P2024110024'),
('PIMG2024120007', '/assets/uploads/product_P2024110024_20241203_155520_0007.jpg', 'P2024110024'),
('PIMG2024120008', '/assets/uploads/product_P2024110024_20241203_155520_0008.jpg', 'P2024110024'),
('PIMG2024120009', '/assets/uploads/product_P2024110025_20241203_155530_0009.jpg', 'P2024110025'),
('PIMG2024120010', '/assets/uploads/product_P2024110025_20241203_155530_0010.jpg', 'P2024110025'),
('PIMG2024120011', '/assets/uploads/product_P2024110025_20241203_155530_0011.jpg', 'P2024110025'),
('PIMG2024120012', '/assets/uploads/product_P2024110025_20241203_155530_0012.jpg', 'P2024110025'),
('PIMG2024120013', '/assets/uploads/product_P2024110026_20241203_155553_0013.jpg', 'P2024110026'),
('PIMG2024120014', '/assets/uploads/product_P2024110026_20241203_155553_0014.jpg', 'P2024110026'),
('PIMG2024120015', '/assets/uploads/product_P2024110026_20241203_155553_0015.jpg', 'P2024110026'),
('PIMG2024120016', '/assets/uploads/product_P2024110026_20241203_155553_0016.jpg', 'P2024110026'),
('PIMG2024120017', '/assets/uploads/product_P2024110026_20241203_155553_0017.jpg', 'P2024110026'),
('PIMG2024120018', '/assets/uploads/product_P2024110027_20241203_155607_0018.jpg', 'P2024110027'),
('PIMG2024120019', '/assets/uploads/product_P2024110027_20241203_155607_0019.jpg', 'P2024110027'),
('PIMG2024120020', '/assets/uploads/product_P2024110027_20241203_155607_0020.jpg', 'P2024110027'),
('PIMG2024120021', '/assets/uploads/product_P2024110027_20241203_155607_0021.jpg', 'P2024110027'),
('PIMG2024120022', '/assets/uploads/product_P2024110028_20241203_155617_0022.jpg', 'P2024110028'),
('PIMG2024120023', '/assets/uploads/product_P2024110028_20241203_155617_0023.jpg', 'P2024110028'),
('PIMG2024120024', '/assets/uploads/product_P2024110028_20241203_155617_0024.jpg', 'P2024110028'),
('PIMG2024120025', '/assets/uploads/product_P2024110028_20241203_155617_0025.jpg', 'P2024110028'),
('PIMG2024120026', '/assets/uploads/product_P2024110028_20241203_155617_0026.jpg', 'P2024110028'),
('PIMG2024120027', '/assets/uploads/product_P2024110028_20241203_155617_0027.jpg', 'P2024110028'),
('PIMG2024120028', '/assets/uploads/product_P2024110029_20241203_155627_0028.jpg', 'P2024110029'),
('PIMG2024120029', '/assets/uploads/product_P2024110029_20241203_155627_0029.jpg', 'P2024110029'),
('PIMG2024120030', '/assets/uploads/product_P2024110029_20241203_155627_0030.jpg', 'P2024110029'),
('PIMG2024120031', '/assets/uploads/product_P2024110030_20241203_155639_0031.jpg', 'P2024110030'),
('PIMG2024120032', '/assets/uploads/product_P2024110030_20241203_155639_0032.jpg', 'P2024110030'),
('PIMG2024120033', '/assets/uploads/product_P2024110030_20241203_155639_0033.jpg', 'P2024110030'),
('PIMG2024120034', '/assets/uploads/product_P2024110031_20241203_155650_0034.jpg', 'P2024110031'),
('PIMG2024120035', '/assets/uploads/product_P2024110031_20241203_155650_0035.jpg', 'P2024110031'),
('PIMG2024120036', '/assets/uploads/product_P2024110031_20241203_155650_0036.jpg', 'P2024110031'),
('PIMG2024120037', '/assets/uploads/product_P2024110032_20241203_155701_0037.jpg', 'P2024110032'),
('PIMG2024120038', '/assets/uploads/product_P2024110032_20241203_155701_0038.jpg', 'P2024110032'),
('PIMG2024120039', '/assets/uploads/product_P2024110032_20241203_155701_0039.jpg', 'P2024110032'),
('PIMG2024120040', '/assets/uploads/product_P2024110032_20241203_155701_0040.jpg', 'P2024110032'),
('PIMG2024120041', '/assets/uploads/product_P2024110033_20241203_155713_0041.jpg', 'P2024110033'),
('PIMG2024120042', '/assets/uploads/product_P2024110033_20241203_155713_0042.jpg', 'P2024110033'),
('PIMG2024120043', '/assets/uploads/product_P2024110033_20241203_155713_0043.jpg', 'P2024110033'),
('PIMG2024120044', '/assets/uploads/product_P2024110034_20241203_155721_0044.jpg', 'P2024110034'),
('PIMG2024120045', '/assets/uploads/product_P2024110034_20241203_155721_0045.jpg', 'P2024110034'),
('PIMG2024120046', '/assets/uploads/product_P2024110034_20241203_155721_0046.jpg', 'P2024110034'),
('PIMG2024120047', '/assets/uploads/product_P2024110036_20241203_155729_0047.jpg', 'P2024110036'),
('PIMG2024120048', '/assets/uploads/product_P2024110036_20241203_155729_0048.jpg', 'P2024110036'),
('PIMG2024120049', '/assets/uploads/product_P2024110036_20241203_155729_0049.jpg', 'P2024110036'),
('PIMG2024120050', '/assets/uploads/product_P2024110037_20241203_155739_0050.jpg', 'P2024110037'),
('PIMG2024120051', '/assets/uploads/product_P2024110037_20241203_155739_0051.jpg', 'P2024110037'),
('PIMG2024120052', '/assets/uploads/product_P2024110037_20241203_155739_0052.jpg', 'P2024110037'),
('PIMG2024120053', '/assets/uploads/product_P2024120001_20241203_155748_0053.png', 'P2024120001'),
('PIMG2024120054', '/assets/uploads/product_P2024120001_20241203_155748_0054.png', 'P2024120001'),
('PIMG2024120055', '/assets/uploads/product_P2024120001_20241203_155748_0055.png', 'P2024120001');

-- --------------------------------------------------------

--
-- Table structure for table `product_yt`
--

CREATE TABLE `product_yt` (
  `product_yt_id` varchar(200) NOT NULL,
  `product_id` varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `prod_yt_link` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_yt`
--

INSERT INTO `product_yt` (`product_yt_id`, `product_id`, `prod_yt_link`) VALUES
('PYT2024120001', 'P2024110022', 'https://www.youtube.com/embed/7YmNvCy30FU?si=BU4mIi4TqwHMjtTe'),
('PYT2024120002', 'P2024110023', 'https://www.youtube.com/embed/YW4a8y-J9lk?si=_M-Ay7mgyQZ2WY-e'),
('PYT2024120003', 'P2024120002', '324'),
('PYT2024120004', 'P2024120002', 'e');

-- --------------------------------------------------------

--
-- Table structure for table `promotion`
--

CREATE TABLE `promotion` (
  `PROMOTIONID` int(3) NOT NULL,
  `DISCOUNT` int(2) DEFAULT NULL,
  `STATUS` tinyint(1) DEFAULT NULL,
  `DESCRIPTION` varchar(31) DEFAULT NULL,
  `STARTDATE` varchar(10) DEFAULT NULL,
  `ENDDATE` varchar(10) DEFAULT NULL,
  `CREATED_BY` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `promotion`
--

INSERT INTO `promotion` (`PROMOTIONID`, `DISCOUNT`, `STATUS`, `DESCRIPTION`, `STARTDATE`, `ENDDATE`, `CREATED_BY`) VALUES
(107, 20, 0, '20% Promotion Today !', '2024-05-08', '2024-05-08', 'M2024110004'),
(108, 10, 0, 'Merdeka Day limited Offer!!', '2024-08-31', '2024-08-31', 'M2024110004'),
(109, 30, 1, '1st Anniversary limited Offer!!', '2024-12-01', '2025-01-31', 'M2024110004');

-- --------------------------------------------------------

--
-- Table structure for table `refunds`
--

CREATE TABLE `refunds` (
  `REFUNDID` varchar(200) NOT NULL,
  `ORDERID` varchar(200) NOT NULL,
  `REFUNDAMOUNT` decimal(10,2) NOT NULL,
  `REFUNDDATE` datetime DEFAULT current_timestamp(),
  `REASONFORREFUND` varchar(255) DEFAULT NULL,
  `ACTIONMADEBY` varchar(20) NOT NULL,
  `REASONDESC` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `refunds`
--

INSERT INTO `refunds` (`REFUNDID`, `ORDERID`, `REFUNDAMOUNT`, `REFUNDDATE`, `REASONFORREFUND`, `ACTIONMADEBY`, `REASONDESC`) VALUES
('REF2024120001', 'OR2024120001', 113.82, '2024-12-29 20:28:04', 'CHANGE_OF_MIND', 'CUSTOMER', '');

-- --------------------------------------------------------

--
-- Table structure for table `refund_img`
--

CREATE TABLE `refund_img` (
  `REFUNDIMAGEID` varchar(255) NOT NULL,
  `IMAGEPATH` varchar(255) NOT NULL,
  `REFUNDID` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `refund_img`
--

INSERT INTO `refund_img` (`REFUNDIMAGEID`, `IMAGEPATH`, `REFUNDID`) VALUES
('REFIMG2024120001', '/assets/uploads/refundProductImage/REF2024120001_67714054408b2.png', 'REF2024120001');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `RATING_STAR` int(200) DEFAULT NULL,
  `CONTENT` varchar(200) DEFAULT NULL,
  `ACCOUNTID` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ISACTIVE` varchar(200) DEFAULT NULL,
  `DELETEBY` varchar(200) DEFAULT NULL,
  `PRODUCTID` varchar(200) NOT NULL,
  `REVIEWID` varchar(200) NOT NULL,
  `CREATEDDATE` varchar(200) DEFAULT NULL,
  `UPDATEDDATE` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`RATING_STAR`, `CONTENT`, `ACCOUNTID`, `ISACTIVE`, `DELETEBY`, `PRODUCTID`, `REVIEWID`, `CREATEDDATE`, `UPDATEDDATE`) VALUES
(3, 'It is good, but my cat is more likely to sleep on my sofa...', 'M2024120001', 'True', '', 'P2024110022', 'R2024120001', '09-05-2024 23:32:56', '2024-12-24 05:48:29'),
(1, 'Good quality!', 'M2024120002', 'True', '', 'P2024110022', 'R2024120002', '09-05-2024 23:33:30', '09-05-2024 23:33:30'),
(2, 'omg my cat very like this one', 'M2024120003', 'True', '', 'P2024110022', 'R2024120003', '09-05-2024 23:34:29', '09-05-2024 23:34:29'),
(4, 'I also like to eat this', 'M2024110004', 'True', '', 'P2024110022', 'R2024120004', '09-05-2024 23:34:55', '09-05-2024 23:34:59'),
(5, 'nice seller', 'M2024110005', 'True', '', 'P2024110022', 'R2024120005', '09-05-2024 23:35:16', '09-05-2024 23:35:16'),
(4, 'good but not the best choice and too expensive', 'M2024110002', 'True', '', 'P2024110022', 'R2024120006', '09-05-2024 23:39:29', '09-05-2024 23:40:55'),
(5, 'my top choice for cat food', 'M2024110002', 'True', '', 'P2024110022', 'R2024120007', '09-05-2024 23:42:43', '09-05-2024 23:42:43'),
(5, 'good', 'M2024110002', 'True', '', 'P2024110022', 'R2024120008', '09-05-2024 23:43:46', '09-05-2024 23:43:46'),
(3, '414314aaaf', 'M2024120001', 'True', NULL, 'P2024110025', 'R2024120009', '2024-12-24 05:45:40', '2024-12-24 05:48:14'),
(4, 'wk 很狗', 'M2024120007', 'True', NULL, 'P2024110022', 'R2024120010', '2024-12-28 14:36:37', '2024-12-28 21:37:00');

-- --------------------------------------------------------

--
-- Table structure for table `review_img`
--

CREATE TABLE `review_img` (
  `review_img_id` varchar(200) NOT NULL,
  `review_id` varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `review_img_path` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review_img`
--

INSERT INTO `review_img` (`review_img_id`, `review_id`, `review_img_path`) VALUES
('RIMG2024120001', 'R2024120009', '/assets/uploads/review_R2024120009_20241224_054540_0001.png'),
('RIMG2024120002', 'R2024120001', '/assets/uploads/review_R2024120001_20241224_054829_0002.jpg'),
('RIMG2024120024', 'R2024120010', '/assets/uploads/review_R2024120010_20241228_213650_0024.png'),
('RIMG2024120025', 'R2024120010', '/assets/uploads/review_R2024120010_20241228_213650_0025.png'),
('RIMG2024120026', 'R2024120010', '/assets/uploads/review_R2024120010_20241228_213650_0026.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` varchar(200) NOT NULL,
  `firstName` varchar(200) DEFAULT NULL,
  `lastName` varchar(200) DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  `ic` varchar(200) DEFAULT NULL,
  `gmail` varchar(200) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `phoneNumber` varchar(200) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `gender` varchar(200) DEFAULT NULL,
  `username` varchar(200) DEFAULT NULL,
  `status` varchar(200) DEFAULT NULL,
  `created_by` varchar(200) DEFAULT NULL,
  `updated_by` varchar(200) DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `position` varchar(200) DEFAULT NULL,
  `wallet` double DEFAULT NULL,
  `profile_file_path` varchar(200) DEFAULT NULL,
  `memberPoint` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `firstName`, `lastName`, `password`, `ic`, `gmail`, `birthday`, `phoneNumber`, `address`, `gender`, `username`, `status`, `created_by`, `updated_by`, `created_date`, `updated_date`, `position`, `wallet`, `profile_file_path`, `memberPoint`) VALUES
('M2024110001', 'yeoh', 'li xiang', '$2y$10$2BgYbrmXBr8aMsOJMJ/G3OgQ9BYQPGEqFt7uboos3VICEIkuvPNdS', '53242', 'yeah@gmail.com', '2015-11-12', '25235', 'dfgdsgfdfg', 'Male', '1', 'Deleted', NULL, NULL, NULL, NULL, 'Customer', 203, NULL, 0),
('M2024110002', 'sdf', 'sdf', '$2y$10$2BgYbrmXBr8aMsOJMJ/G3OgQ9BYQPGEqFt7uboos3VICEIkuvPNdS', '123123123123', 'sdf@gmail.com', '2024-11-13', '4324323', 'sdf', 'Male', 'sdf', 'Active', 'M2024110002', 'M2024110002', '2024-11-21 15:54:47', '2024-11-21 15:54:47', 'Customer', 203, NULL, 0),
('M2024110003', 'Andrew', 'Yeah', '$2y$10$2BgYbrmXBr8aMsOJMJ/G3OgQ9BYQPGEqFt7uboos3VICEIkuvPNdS', '123321123321', 'Hash123@gmail.com', '1999-10-29', '0145887444', NULL, 'Male', 'iamAndrew', 'Active', 'M2024110003', 'M2024110004', '2024-11-22 16:06:01', '2024-12-26 09:33:47', 'Staff', 203, NULL, 0),
('M2024110004', 'yeoh', 'lixiang', '$2y$10$Tgc75T0vRjJhxquXnr777efLpZ1jXiYg9oJf65AN.fLuZUyYuFeqO', '123456077888', '2@gmail.com', '2000-11-06', '01122336666', NULL, 'Male', '2', 'Active', 'M2024110004', 'M2024110004', '2024-11-22 16:09:31', '2024-12-29 04:08:06', 'Manager', 0, '/assets/uploads/profile_M2024110004_6741400d2302f.png', 0),
('M2024110005', 'Eng', 'Zhi Xuan', '$2y$10$2BgYbrmXBr8aMsOJMJ/G3OgQ9BYQPGEqFt7uboos3VICEIkuvPNdS', '555555555555', 'testProfile@gmail.com', '2000-10-29', '0123458888', NULL, 'Female', 'zhixuan', 'Active', 'M2024110005', 'M2024110004', '2024-11-23 04:32:58', '2024-12-26 09:33:27', 'Staff', 203, '/assets/uploads/profile_M2024110005_67414cf543b2c.png', 0),
('M2024120001', 'Terrance', 'Loww', '$2y$10$.PVrthLFdldwMYRglaSq8ehaLRRlra9qL4.xvXxVTW8RMNaVWyv9.', '554455447777', 'ismemerio2@gmail.com', '2003-12-28', '0125254444', '412, meowmeow', 'Male', 'terrance', 'Active', 'M2024120001', 'M2024120001', '2024-12-02 16:12:50', '2024-12-29 14:29:28', 'Customer', 5675.37, '/assets/uploads/profile_M2024120001_6770ec4184825.png', 63903),
('M2024120002', 'PET', 'WOW', '$2y$10$2BgYbrmXBr8aMsOJMJ/G3OgQ9BYQPGEqFt7uboos3VICEIkuvPNdS', '123555778888', 'meow@gmail.com', '2000-11-11', '0125558888', NULL, 'Male', 'wowName', 'Active', 'M2024110004', 'M2024110004', '2024-12-04 19:38:15', '2024-12-04 19:38:15', 'Staff', NULL, NULL, 0),
('M2024120003', 'Chin', 'Chin Wei', '$2y$10$2BgYbrmXBr8aMsOJMJ/G3OgQ9BYQPGEqFt7uboos3VICEIkuvPNdS', '040202078888', 'chunwei@gmail.com', '2000-02-02', '01121213333', NULL, 'Male', 'chunwei', 'Active', 'M2024110004', 'M2024110004', '2024-12-04 19:41:25', '2024-12-29 20:30:37', 'Staff', NULL, NULL, 0),
('M2024120004', 'TestNewStaff', 'la', '$2y$10$2BgYbrmXBr8aMsOJMJ/G3OgQ9BYQPGEqFt7uboos3VICEIkuvPNdS', '123123078888', 'terri@gmail.com', '2024-01-26', '0125557777', NULL, 'Male', 'yeah', 'Active', 'M2024110004', 'M2024120004', '2024-12-26 09:34:21', '2024-12-26 11:09:33', 'Staff', 0, NULL, 0),
('M2024120005', NULL, NULL, '$2y$10$2BgYbrmXBr8aMsOJMJ/G3OgQ9BYQPGEqFt7uboos3VICEIkuvPNdS', NULL, 'testpw@gmail.com', NULL, NULL, NULL, NULL, NULL, 'Unset', 'M2024110004', 'M2024110004', '2024-12-26 12:16:18', '2024-12-26 12:16:18', 'Staff', NULL, NULL, 0),
('M2024120006', 'Koorr', 'Wei Hen', '$2y$10$2BgYbrmXBr8aMsOJMJ/G3OgQ9BYQPGEqFt7uboos3VICEIkuvPNdS', '001102074151', 'weihen@gmail.com', '1960-05-02', '0147777777', NULL, 'Male', 'arhhhennnn', 'Active', 'M2024110004', 'M2024110004', '2024-12-26 21:13:55', '2024-12-26 21:13:55', 'Staff', NULL, NULL, 0),
('M2024120007', 'Yeoh', 'Li Xiang', '$2y$10$7BN4lfVNYvdB8Sdyugt31uAhZWnwn4YosxCSPnl6picOo6wc12qfS', '040131000000', '414214x123@gmail.com', '2004-01-31', '0105656531', 'Sinar Kopi O', 'Male', 'Yeoh@123', 'Active', 'M2024120007', 'M2024120007', '2024-12-28 21:18:54', '2024-12-28 21:20:40', 'Customer', 77.43, '/assets/uploads/profile_M2024120007_676ffe7d48f3f.png', 101),
('M2024120008', 'Rong Hao', 'Li', '$2y$10$74VDfxXKqp6LsDNO.BMnauUJmAywVZDbfzcQHNpNOMNwHHbr..mNm', '801212078888', 'rh@gmail.com', '1980-12-12', '01112345555', 'taman hao', 'Male', 'lironghao', 'Active', 'M2024110004', 'M2024110004', '2024-12-29 14:07:01', '2024-12-29 14:07:01', 'Customer', 0, NULL, 0),
('M2024120009', 'Kah Hao', 'Meow', '$2y$10$4v66QDGTUNw8dye6yD2ys.tUs5bVa6KgBKyUEpfKvHXhGlMZXT1t2', '222233202222', '123hao@gmail.com', '2000-12-25', '01122225555', '123', 'Male', 'arhao', 'Active', 'M2024110004', 'M2024110004', '2024-12-29 14:13:26', '2024-12-29 14:13:26', 'Customer', 0, NULL, 0),
('M2024120010', NULL, NULL, '$2y$10$EHzQr6BeWUNg2DrwaVySYuX3.ni/ikLuY.oPdVYu8PYcVeUSZ6rGK', NULL, 'wowpet1@gmail.com', NULL, NULL, NULL, NULL, NULL, 'Unset', 'M2024110004', 'M2024110004', '2024-12-29 14:40:57', '2024-12-29 14:40:57', 'Staff', NULL, NULL, 0),
('M2024120011', 'wenhooi', 'goh', '$2y$10$vuLIJK1cC1UweDpnLVk.FOqVkVWjs9UKgrEJSapsmCCu9IiuJR29O', '010202070888', 'sdgs@gmail.com', '2006-02-15', '0123338888', 'taman 123', 'Female', 'wenhooi', 'Active', 'M2024120011', 'M2024110004', '2024-12-29 14:50:38', '2024-12-29 20:17:12', 'Customer', 4010, NULL, 100);

-- --------------------------------------------------------

--
-- Table structure for table `user_vouchers`
--

CREATE TABLE `user_vouchers` (
  `user_voucher_id` varchar(100) NOT NULL,
  `user_id` varchar(100) NOT NULL,
  `voucher_id` varchar(100) NOT NULL,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `expiry_date` date NOT NULL,
  `is_redeemed` tinyint(1) DEFAULT 0,
  `redeemed_date` timestamp NULL DEFAULT NULL,
  `orderID` varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_vouchers`
--

INSERT INTO `user_vouchers` (`user_voucher_id`, `user_id`, `voucher_id`, `purchase_date`, `expiry_date`, `is_redeemed`, `redeemed_date`, `orderID`) VALUES
('M2024110002V001', 'M2024110002', 'VCH002', '2024-12-22 01:47:03', '2024-12-30', 0, NULL, NULL),
('M2024120001V001', 'M2024120001', 'VCH002', '2024-12-22 01:47:03', '2024-12-30', 0, NULL, NULL),
('M2024120001V002', 'M2024120001', 'VCH002', '2024-12-23 01:47:03', '2024-12-31', 0, NULL, NULL),
('M2024120001V003', 'M2024120001', 'VCH001', '2024-12-15 01:47:03', '2024-12-23', 0, NULL, NULL),
('M2024120001V004', 'M2024120001', 'VCH001', '2024-12-25 18:56:27', '2025-01-02', 0, NULL, NULL),
('M2024120001V005', 'M2024120001', 'VCH001', '2024-12-25 19:26:35', '2025-01-02', 0, NULL, NULL),
('M2024120001V006', 'M2024120001', 'VCH001', '2024-12-25 19:31:52', '2025-01-02', 0, NULL, NULL),
('M2024120001V007', 'M2024120001', 'VCH001', '2024-12-25 21:05:02', '2025-01-02', 0, NULL, NULL),
('M2024120001V008', 'M2024120001', 'VCH001', '2024-12-25 21:08:30', '2025-01-02', 0, NULL, NULL),
('M2024120001V009', 'M2024120001', 'VCH001', '2024-12-26 12:09:01', '2025-01-03', 0, NULL, NULL),
('M2024120001V010', 'M2024120001', 'VCH001', '2024-12-27 22:54:07', '2025-01-04', 0, NULL, NULL),
('M2024120001V013', 'M2024120001', 'VCH001', '2024-12-28 21:21:02', '2025-01-05', 0, NULL, NULL),
('M2024120001V015', 'M2024120001', 'VCH001', '2024-12-28 21:37:01', '2025-01-05', 0, NULL, NULL),
('M2024120007V015', 'M2024120007', 'VCH001', '2024-12-29 06:06:18', '2025-01-05', 1, '2024-12-29 13:07:43', 'OR2024120020'),
('M2024120011V011', 'M2024120011', 'VCH001', '2024-12-28 21:18:50', '2025-01-05', 1, '2024-12-29 04:19:38', 'OR2024120007'),
('M2024120011V012', 'M2024120011', 'VCH001', '2024-12-28 21:18:52', '2025-01-05', 1, '2024-12-29 04:20:39', 'OR2024120008'),
('M2024120011V013', 'M2024120011', 'VCH001', '2024-12-28 21:30:59', '2025-01-05', 1, '2024-12-29 04:31:39', 'OR2024120013'),
('M2024120011V014', 'M2024120011', 'VCH001', '2024-12-28 21:31:03', '2025-01-05', 1, '2024-12-29 04:32:07', 'OR2024120014');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `voucher_id` varchar(100) NOT NULL,
  `discountPercent` float NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `limitedPrice` double DEFAULT 0,
  `points_required` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`voucher_id`, `discountPercent`, `description`, `limitedPrice`, `points_required`, `created_date`, `created_by`, `status`) VALUES
('VCH001', 5, 'Get 5% off on your next purchase', 30, 50, '2024-12-08 17:19:18', 'M2024110004', 1),
('VCH002', 10, 'Get 10% off on your next purchase', 50, 200, '2024-12-27 19:06:24', 'M2024110004', 1),
('VCH003', 15, 'Get 15% off on your next purchase', 200, 299, '2024-12-08 17:19:18', 'M2024110004', 1),
('VCH004', 20, 'Get 20% off on your next purchase', 200, 500, '2024-12-27 12:07:11', 'M2024110004', 1),
('VCH005', 50, 'Get 50% off on your next purchase', 500, 1000, '2024-12-29 06:48:07', 'M2024110004', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `cart_line`
--
ALTER TABLE `cart_line`
  ADD PRIMARY KEY (`cart_line_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`categoryID`);

--
-- Indexes for table `orderline`
--
ALTER TABLE `orderline`
  ADD PRIMARY KEY (`ORDERLINEID`),
  ADD KEY `ORDERID` (`ORDERID`),
  ADD KEY `orderline_ibfk_2` (`PRODUCTID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ORDERID`),
  ADD KEY `order_user_id` (`ACCOUNTID`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`productID`),
  ADD KEY `product_categoryid` (`CATEGORYID`);

--
-- Indexes for table `product_img`
--
ALTER TABLE `product_img`
  ADD PRIMARY KEY (`productImageId`),
  ADD KEY `productImg_productId` (`productId`);

--
-- Indexes for table `product_yt`
--
ALTER TABLE `product_yt`
  ADD PRIMARY KEY (`product_yt_id`),
  ADD KEY `product_yt_productId` (`product_id`);

--
-- Indexes for table `promotion`
--
ALTER TABLE `promotion`
  ADD PRIMARY KEY (`PROMOTIONID`),
  ADD KEY `fk_promotion_userID` (`CREATED_BY`);

--
-- Indexes for table `refunds`
--
ALTER TABLE `refunds`
  ADD PRIMARY KEY (`REFUNDID`),
  ADD KEY `refund_orderId` (`ORDERID`);

--
-- Indexes for table `refund_img`
--
ALTER TABLE `refund_img`
  ADD KEY `refundimg_refundid` (`REFUNDID`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`REVIEWID`),
  ADD KEY `review_userId` (`ACCOUNTID`),
  ADD KEY `review_productId` (`PRODUCTID`);

--
-- Indexes for table `review_img`
--
ALTER TABLE `review_img`
  ADD PRIMARY KEY (`review_img_id`),
  ADD KEY `reviewImg_reviewId` (`review_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_vouchers`
--
ALTER TABLE `user_vouchers`
  ADD PRIMARY KEY (`user_voucher_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `voucher_id` (`voucher_id`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`voucher_id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_line`
--
ALTER TABLE `cart_line`
  ADD CONSTRAINT `fk_cart_line_cartid` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`cart_id`),
  ADD CONSTRAINT `fk_cart_line_productid` FOREIGN KEY (`product_id`) REFERENCES `product` (`productID`) ON DELETE CASCADE;

--
-- Constraints for table `orderline`
--
ALTER TABLE `orderline`
  ADD CONSTRAINT `orderline_ibfk_1` FOREIGN KEY (`ORDERID`) REFERENCES `orders` (`ORDERID`) ON DELETE CASCADE,
  ADD CONSTRAINT `orderline_ibfk_2` FOREIGN KEY (`PRODUCTID`) REFERENCES `product` (`productID`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `order_user_id` FOREIGN KEY (`ACCOUNTID`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_categoryid` FOREIGN KEY (`CATEGORYID`) REFERENCES `category` (`categoryID`);

--
-- Constraints for table `product_yt`
--
ALTER TABLE `product_yt`
  ADD CONSTRAINT `product_yt_productId` FOREIGN KEY (`product_id`) REFERENCES `product` (`productID`) ON DELETE CASCADE;

--
-- Constraints for table `promotion`
--
ALTER TABLE `promotion`
  ADD CONSTRAINT `fk_promotion_userID` FOREIGN KEY (`CREATED_BY`) REFERENCES `user` (`id`);

--
-- Constraints for table `refunds`
--
ALTER TABLE `refunds`
  ADD CONSTRAINT `refund_orderId` FOREIGN KEY (`ORDERID`) REFERENCES `orders` (`ORDERID`) ON DELETE CASCADE;

--
-- Constraints for table `refund_img`
--
ALTER TABLE `refund_img`
  ADD CONSTRAINT `refundimg_refundid` FOREIGN KEY (`REFUNDID`) REFERENCES `refunds` (`REFUNDID`);

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_productId` FOREIGN KEY (`PRODUCTID`) REFERENCES `product` (`productID`) ON DELETE CASCADE,
  ADD CONSTRAINT `review_userId` FOREIGN KEY (`ACCOUNTID`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `review_img`
--
ALTER TABLE `review_img`
  ADD CONSTRAINT `reviewImg_reviewId` FOREIGN KEY (`review_id`) REFERENCES `review` (`REVIEWID`) ON DELETE CASCADE;

--
-- Constraints for table `user_vouchers`
--
ALTER TABLE `user_vouchers`
  ADD CONSTRAINT `user_vouchers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_vouchers_ibfk_2` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`voucher_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
