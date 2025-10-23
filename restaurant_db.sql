-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3304
-- Generation Time: Oct 16, 2025 at 04:43 AM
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
-- Database: `restaurant_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `itemName` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `catName` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `total_price` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `itemName`, `price`, `image`, `quantity`, `catName`, `email`, `total_price`) VALUES
(1, 'French Fries', 760.00, 'fries.jpg', 1, 'Appetizer', 'asna@gmail.com', '760'),
(2, 'BBQ Chicken Pizza', 1000.00, 'bbq-pizza.jpg', 1, 'Pizza', 'zidnan@gmail.com', '1000'),
(3, 'Strawberry Mocktail', 550.00, 'strawberry-drink.png', 2, 'Beverage', 'zidnan@gmail.com', '1100'),
(4, 'Garlic Bread', 350.00, 'garlic-bread.avif', 1, 'Appetizer', 'preethi@gmail.com', '350');

-- --------------------------------------------------------

--
-- Table structure for table `menucategory`
--

CREATE TABLE `menucategory` (
  `catId` int(11) NOT NULL,
  `catName` varchar(255) NOT NULL,
  `dateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menucategory`
--

INSERT INTO `menucategory` (`catId`, `catName`, `dateCreated`) VALUES
(1, 'Breakfast', '2025-07-26 05:31:55'),
(2, 'Lunch', '2025-07-26 05:31:55'),
(3, 'Dinner', '2025-07-26 05:33:18'),
(4, 'Drinks', '2025-07-26 05:33:18');

-- --------------------------------------------------------

--
-- Table structure for table `menuitem`
--

CREATE TABLE `menuitem` (
  `itemId` int(11) NOT NULL,
  `itemName` varchar(255) NOT NULL,
  `catName` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Available','Unavailable','','') NOT NULL DEFAULT 'Available',
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `dateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedDate` datetime NOT NULL,
  `is_popular` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menuitem`
--

INSERT INTO `menuitem` (`itemId`, `itemName`, `catName`, `price`, `status`, `description`, `image`, `dateCreated`, `updatedDate`, `is_popular`) VALUES
(3, 'French Fries', 'Lunch', 8.00, 'Available', ' Crispy, golden-brown fries seasoned to perfection, served with your choice of dipping sauces.', 'french_fries.jpg', '2024-07-26 02:09:35', '2024-07-26 14:39:35', 0),
(13, 'Strawberry Mocktail', 'Drinks', 6.00, 'Available', 'Refreshingly sweet and tangy, this Strawberry Mocktail blends ripe strawberries with a splash of citrus, creating a vibrant.', 'strawberry.png', '2024-08-03 07:18:11', '2024-08-03 16:09:51', 0),
(15, 'Dragon Fruit Mojito', 'Drinks', 8.00, 'Available', 'Experience a tropical twist with our Dragon Fruit Mojito, featuring exotic dragon fruit, mint, and lime, all muddled together.', 'dragon_fruit.png', '2024-08-03 07:25:57', '2024-08-03 16:24:54', 0),
(36, 'Blue Soda', 'Drinks', 3.00, 'Available', 'Sparkling soda infused with a bright blue color and refreshing sweetness.', 'bluesod.jpg', '2025-09-30 08:28:07', '2025-09-30 15:28:07', 0),
(37, 'Cafe', 'Drinks', 4.00, 'Available', 'A simple, aromatic cup of freshly brewed coffee. Rich, warm, and energizing.', 'cafe.jpg', '2025-09-30 09:06:21', '2025-09-30 16:06:21', 0),
(38, 'Creamy Cafe', 'Drinks', 4.00, 'Available', 'Coffee served with a creamy layer on top. Smooth, silky, and slightly sweet.', 'creamycaf.jpg', '2025-09-30 09:07:15', '2025-09-30 16:07:15', 0),
(39, 'Red Soda', 'Drinks', 3.00, 'Available', 'delicious fruit with some decoration of grass', 'grassred.jpg', '2025-09-30 09:10:58', '2025-09-30 16:10:58', 1),
(40, 'Green Soda', 'Drinks', 3.00, 'Available', 'Carbonated green soda with a crisp, cool taste.', 'greenea.jpg', '2025-09-30 09:12:04', '2025-09-30 16:12:04', 1),
(41, 'Lime Tea', 'Drinks', 3.00, 'Available', 'Refreshing tea infused with fresh lime for a zesty, citrus flavor.', 'limeter.jpg', '2025-09-30 09:12:55', '2025-09-30 16:12:55', 0),
(42, 'Mango Juice', 'Drinks', 3.00, 'Available', 'Freshly squeezed mango blended into a smooth juice. Sweet, tropical, and energizing.', 'mangosour.jpg', '2025-09-30 09:13:45', '2025-09-30 16:13:45', 0),
(43, 'Milo Milk', 'Drinks', 4.00, 'Available', 'Classic malted chocolate drink blended with creamy milk. Smooth and comforting.', 'milko.jpg', '2025-09-30 09:14:36', '2025-09-30 16:14:36', 0),
(44, 'Mush mellow Chocolate', 'Drinks', 5.00, 'Available', 'A chocolate-based drink topped with fluffy marshmallows. Sweet, creamy, and warm.', 'mushcaf.jpg', '2025-09-30 09:15:47', '2025-09-30 16:15:47', 1),
(45, 'Night Sip', 'Drinks', 6.00, 'Available', 'A calming evening drink with a soft, smooth flavor meant for relaxation.', 'nightsup.jpg', '2025-09-30 09:16:42', '2025-09-30 16:16:42', 0),
(46, 'Red Mango', 'Drinks', 3.00, 'Unavailable', 'A sweet drink featuring red mangoes, offering a fruity, tropical twist.', 'redmango.jpg', '2025-09-30 09:17:33', '2025-09-30 16:17:33', 0),
(47, 'Red Shake', 'Drinks', 8.00, 'Unavailable', 'A chilled shake with a vibrant red color and sweet, refreshing flavor.', 'redshake.jpg', '2025-09-30 09:18:24', '2025-09-30 16:18:24', 0),
(48, 'Shakie Drinks', 'Drinks', 8.00, 'Available', 'An assortment of fun, colorful drinks with random flavors. Playful and refreshing.', 'shakie.jpg', '2025-09-30 09:20:14', '2025-09-30 16:20:14', 0),
(49, 'Strawberry Soda', 'Drinks', 3.00, 'Available', 'Bubbly soda infused with the sweetness of strawberries. Light and fruity.', 'strawda.jpg', '2025-09-30 09:22:22', '2025-09-30 16:22:22', 1),
(50, 'Strawberry Juice', 'Drinks', 4.00, 'Available', 'Fresh strawberries blended into a smooth, sweet juice. Naturally refreshing.', 'strawjuice.jpg', '2025-09-30 09:23:04', '2025-09-30 16:23:04', 0),
(51, 'Tea Soda', 'Drinks', 4.00, 'Available', 'An inventive mix of tea with a sparkling soda twist. Both refreshing and energizing.', 'teada.jpg', '2025-09-30 09:23:51', '2025-09-30 16:23:51', 0),
(52, 'Capuccino', 'Drinks', 5.00, 'Available', 'A traditional coffee with a bold espresso base, steamed milk, and foamy top. Smooth and aromatic.', 'wheatcaf.jpg', '2025-09-30 09:24:33', '2025-09-30 16:24:33', 1),
(53, 'Lime Water', 'Drinks', 3.00, 'Available', 'Chilled water with slices of fresh lime, offering a zesty and hydrating drink.', 'whiteslime.jpg', '2025-09-30 09:25:26', '2025-09-30 16:25:26', 0),
(54, 'Wood Orange', 'Drinks', 5.00, 'Available', 'A creative citrus drink served with pieces of orange and a unique woody aroma.', 'woodour.jpg', '2025-09-30 09:26:13', '2025-09-30 16:26:13', 1),
(55, 'Vegetables Salad', 'Lunch', 10.00, 'Available', 'A colorful assortment of fresh vegetables tossed with light dressing. Crisp, refreshing, and packed with natural flavors.', 'allveg.jpg', '2025-09-30 09:45:32', '2025-09-30 16:45:32', 1),
(56, 'Apple Ice Cream', 'Dinner', 8.00, 'Available', 'A whole apple carved and filled with refreshing ice cream. Fruity freshness pairs with chilled creaminess.', 'appleice.jpg', '2025-09-30 09:46:15', '2025-09-30 16:46:15', 0),
(57, 'Green Pasta', 'Lunch', 12.00, 'Available', 'A vibrant pasta dish with broccoli and fresh herbs, bringing earthy and refreshing flavors to each bite.', 'awpasta.jpg', '2025-09-30 09:46:57', '2025-09-30 16:46:57', 0),
(58, 'Meat Salad', 'Lunch', 15.00, 'Available', 'A rich salad combining slices of meat, vegetables, and boiled eggs. A hearty mix of protein and freshness.', 'beefsalad.jpg', '2025-09-30 09:47:46', '2025-09-30 16:47:46', 1),
(59, 'Beef Vegetable', 'Dinner', 10.00, 'Available', 'Stir-fried beef with mixed vegetables in a light sauce. A balanced dish full of protein and nutrition.', 'beefveg.jpg', '2025-09-30 09:48:23', '2025-09-30 16:48:23', 1),
(60, 'Berry Meat', 'Breakfast', 10.00, 'Available', 'A bold fusion of sweet strawberries and savory meat, combining tender bites of protein with the natural juiciness of fresh berries. The contrast creates a surprising balance of flavors, both refreshing and hearty.', 'berrymeat.jpg', '2025-09-30 09:49:08', '2025-09-30 16:49:08', 0),
(61, 'Pancake', 'Breakfast', 8.00, 'Available', 'Fluffy, golden-brown pancakes layered with a generous topping of fresh berries. The natural sweetness of the fruit complements the soft texture of the pancake, making every bite rich and flavorful.', 'berrypan.jpg', '2025-09-30 09:49:59', '2025-09-30 16:49:59', 0),
(62, 'Chocolate Cake', 'Breakfast', 10.00, 'Unavailable', 'A decadet chocolate creation served with creamy ice cream and layers of soft chocolate bread. Rich cocoa flavors blend with chilled sweetness for a dessert that melts smoothly in the mouth.', 'blackcake.jpg', '2025-09-30 09:51:09', '2025-09-30 16:51:09', 0),
(63, 'Black Bread', 'Breakfast', 15.00, 'Unavailable', 'Distinctive dark bread made with blackened shell, offering a unique appearance and a slightly smoky flavor. Perfectly dense and chewy, it brings a rustic character to the table.', 'blackie.jpg', '2025-09-30 09:51:41', '2025-09-30 16:51:41', 0),
(64, 'Blueberry Waffle', 'Breakfast', 9.00, 'Available', 'Crisp-on-the-outside, fluffy-on-the-inside waffles topped with ripe blueberries. The burst of fruity freshness enhances the warm sweetness of the waffle base.', 'bluemuff.jpg', '2025-09-30 09:52:21', '2025-09-30 16:52:21', 0),
(65, 'Bownie Cake', 'Breakfast', 8.00, 'Available', 'A dense and fudgy chocolate delight with a rich, moist center. Each bite balances sweetness with the earthy depth of cocoa, perfect for chocolate lovers.', 'brownake.jpg', '2025-09-30 09:53:09', '2025-09-30 16:53:09', 0),
(66, 'Fast Food Set', 'Breakfast', 15.00, 'Available', 'A generous platter featuring crispy fries, juicy fried chicken a classic hamburger, soft bread, and a side of ketchup. A complete comfort meal served in one satisfying set.', 'burfries.jpg', '2025-09-30 09:54:05', '2025-09-30 16:54:05', 1),
(67, 'Cereal Milk', 'Breakfast', 8.00, 'Available', 'Chilled milk infused with the flavors of sweetened cereal, creating a nostalgic and refreshing drink. Smooth, slightly sweet, and energizing.', 'cereal.jpg', '2025-09-30 09:54:39', '2025-09-30 16:54:39', 0),
(68, 'Chickie Fries', 'Lunch', 10.00, 'Available', 'Crispy chicken pieces cut into neat squares, seasoned and fried until golden. Crunchy outside, juicy inside.', 'chickies.jpg', '2025-09-30 09:55:21', '2025-09-30 16:55:21', 0),
(69, 'Cereal Cup', 'Breakfast', 8.00, 'Unavailable', 'A crunchy and creamy mix of cereals layered with berries and fresh milk in a cup. Convenient, colorful, and packed with natural flavor.', 'cerealice.jpg', '2025-09-30 09:56:11', '2025-09-30 16:56:11', 0),
(70, 'Cup Cake', 'Lunch', 6.00, 'Unavailable', 'Mini sponge cakes placed in jars for a unique serving style. Soft, sweet, and perfect for a single indulgence.', 'chococup.jpg', '2025-09-30 09:56:48', '2025-09-30 16:56:48', 0),
(71, 'Choco Ice Cream', 'Breakfast', 9.00, 'Available', 'Rich chocolate ice cream blended with crunchy Oreo pieces for an indulgent treat. Creamy, smooth, and filled with a mix of textures.', 'chocoicecream.jpg', '2025-09-30 09:57:32', '2025-09-30 16:57:32', 0),
(72, 'Cookies', 'Breakfast', 7.00, 'Available', 'Classic cookies with a twist, enhanced by a drizzle of chocolate and ketchup for a bold sweet-and-savory balance. Crispy edges and a chewy center add depth to the bite.', 'chocokies.jpg', '2025-09-30 09:58:11', '2025-09-30 16:58:11', 0),
(73, 'Chocolate Cream Cake', 'Dinner', 8.00, 'Available', 'Layers of cream and chocolate presented in a cup. Smooth, rich, and indulgent in every spoonful.', 'chococream.jpg', '2025-09-30 09:58:57', '2025-09-30 16:58:57', 0),
(74, 'Crab', 'Dinner', 20.00, 'Unavailable', 'Whole crab served with rich seasoning or sauce. A seafood dish meant to highlight natural sweetness of shellfish.', 'crab.jpg', '2025-09-30 09:59:48', '2025-09-30 16:59:48', 0),
(75, 'Cake Bread', 'Breakfast', 10.00, 'Available', 'Soft and fluffy bread topped with an assortment of fresh fruits. The fruity topping adds both color and a refreshing sweetness to the delicate bread base.', 'creambread.jpg', '2025-09-30 10:00:29', '2025-09-30 17:00:29', 1),
(76, 'Creamy Meat', 'Lunch', 8.00, 'Available', 'A creative dish that blends savory meat with soft bread and smooth cream. Rich, filling, and comfort-driven.', 'creammeat.jpg', '2025-09-30 10:01:06', '2025-09-30 17:01:06', 0),
(77, 'Creamy Chocolate Cake', 'Lunch', 7.00, 'Available', 'Layers of chocolate sponge with a creamy, molten chocolate center. A rich dessert for cocoa enthusiasts.', 'creamycake.jpg', '2025-09-30 10:02:21', '2025-09-30 17:02:21', 0),
(78, 'Donut', 'Breakfast', 5.00, 'Available', 'Golden-fried and sweet, this donut is topped with juicy blue grapes, creating a delightful combination of rich dough and fresh fruit.', 'donutue.jpg', '2025-09-30 10:02:59', '2025-09-30 17:02:59', 0),
(79, 'Cucumber Rolls', 'Lunch', 15.00, 'Available', 'Refreshing cucumber slices rolled with fresh fillings. Crisp, light, and hydrating.', 'cucumsalad.jpg', '2025-09-30 10:04:01', '2025-09-30 17:04:01', 1),
(80, 'Dark Chocolate Cake', 'Dinner', 8.00, 'Unavailable', 'Intensely rich cake made with dark chocolate, delivering a deep and slightly bitter cocoa profile.', 'darkchoco.jpg', '2025-09-30 10:04:54', '2025-09-30 17:04:54', 0),
(81, 'Meat Set', 'Dinner', 25.00, 'Available', 'An assortment of different meats arranged as a complete platter. A hearty selection for meat enthusiasts.', 'dinner.jpg', '2025-09-30 10:05:44', '2025-09-30 17:05:44', 1),
(82, 'Crab Mince', 'Lunch', 10.00, 'Unavailable', 'Minced crab meat stir-fried with aromatic spices and herbs. Savory, slightly sweet, and deeply flavorful.', 'donno.jpg', '2025-09-30 10:06:43', '2025-09-30 17:06:43', 0),
(83, 'Dried Noodle', 'Lunch', 8.00, 'Available', 'Air-dried noodles cooked with a light sauce and vegetables. A quick, flavorful dish with chewy texture.', 'drynoodle.jpg', '2025-09-30 10:07:37', '2025-09-30 17:07:37', 0),
(84, 'Dumplings', 'Breakfast', 8.00, 'Available', 'Tender, handmade dumplings with a savory filling wrapped in delicate dough. Steamed or fried to perfection, delivering comfort in every bite.', 'dumplies.jpg', '2025-09-30 10:08:12', '2025-09-30 17:08:12', 0),
(85, 'Curry Fish', 'Breakfast', 10.00, 'Available', 'A fragrant dish with tender fish simmered in aromatic curry sauce. Bold spices mingle with delicate seafood flavors, creating a warm, flavorful meal.', 'fishcurry.jpg', '2025-09-30 10:09:17', '2025-09-30 17:09:17', 0),
(86, 'Creamy Bread', 'Breakfast', 5.00, 'Available', 'Soft bread filled with sweet cream and smooth ice cream inside. A chilled, creamy indulgence balanced with the fluffiness of bread.', 'eggbread.jpg', '2025-09-30 10:09:52', '2025-09-30 17:09:52', 0),
(87, 'Egg Salad', 'Breakfast', 10.00, 'Unavailable', 'A refreshing salad made with boiled eggs, crisp vegetables, and a light seasoning. Creamy textures blend seamlessly with fresh crunch.', 'eggveg.jpg', '2025-09-30 10:10:32', '2025-09-30 17:10:32', 0),
(88, 'Fry Sushi', 'Lunch', 15.00, 'Unavailable', 'Sushi filled with vegetables and fried shrimp, wrapped and lightly battered for a crunchy twist on the classic.', 'everyfry.jpg', '2025-09-30 10:11:19', '2025-09-30 17:11:19', 0),
(89, 'Egg Fry', 'Dinner', 8.00, 'Available', 'Fried egg cooked with a golden yolk and slightly crispy edges. Simple yet satisfying.', 'eggfly.jpg', '2025-09-30 10:12:11', '2025-09-30 17:12:11', 0),
(90, 'Sun Fish', 'Lunch', 6.00, 'Unavailable', 'Lightly grilled or fried fish with a delicate, mild flavor. Served simply to highlight natural freshness.', 'fishngeat.jpg', '2025-09-30 10:12:52', '2025-09-30 17:12:52', 0),
(91, 'Fish Fry', 'Lunch', 10.00, 'Available', 'Crispy fried fish paired with golden French fries. A classic combination of crunch and tenderness.', 'fishpoto.jpg', '2025-09-30 10:13:43', '2025-09-30 17:13:43', 0),
(92, 'Fish Roll', 'Breakfast', 10.00, 'Available', 'Thin slices of fish rolled with herbs and light seasoning. A simple yet elegant dish highlighting the freshness of seafood.', 'fishroll.jpg', '2025-09-30 10:14:21', '2025-09-30 17:14:21', 0),
(93, 'Forest Set', 'Dinner', 20.00, 'Available', 'A creative platter featuring green vegetables and meats arranged in a forest-like presentation. Fresh and earthy.', 'forestnonveg.jpg', '2025-09-30 10:15:13', '2025-09-30 17:15:13', 1),
(94, 'Fry Sushi', 'Breakfast', 8.00, 'Available', 'Traditional sushi coated with a crisp batter and fried until golden. The outside delivers a crunchy bite while the inside remains fresh and flavorful.', 'frysushi.jpg', '2025-09-30 10:16:37', '2025-09-30 17:16:37', 0),
(95, 'Chicken Fry', 'Dinner', 10.00, 'Available', 'Juicy chicken pieces fried until crisp and golden. Classic comfort food with bold seasoning.', 'fried_chicken.jpg', '2025-09-30 10:17:19', '2025-09-30 17:17:19', 1),
(96, 'Green Chicken', 'Dinner', 15.00, 'Available', 'Fried chicken paired with green vegetables, balancing richness with freshness.', 'greenchick.jpg', '2025-09-30 10:18:06', '2025-09-30 17:18:06', 1),
(97, 'Khmer Noodle', 'Breakfast', 7.00, 'Available', 'A Cambodian classic noodle soup with rice noodles, savory broth, herbs, and slices of meat. Fragrant and comforting, enjoyed as a local staple.', 'kuyteav.jpg', '2025-09-30 10:18:56', '2025-09-30 17:18:56', 0),
(98, 'Lobster Soup', 'Dinner', 20.00, 'Available', 'Tender lobster served in a warm, flavorful broth. Rich seafood flavors with a creamy touch.', 'lobbeef.jpg', '2025-09-30 10:19:38', '2025-09-30 17:19:38', 0),
(99, 'Fry Noodle', 'Breakfast', 8.00, 'Available', 'Stir-fried noodles with vegetables and savory seasoning, served hot with a slightly smoky flavor from the wok.', 'noodfry.jpg', '2025-09-30 10:20:19', '2025-09-30 17:20:19', 1),
(100, 'Pasta', 'Breakfast', 8.00, 'Available', 'Classic pasta dish cooked al dente and paired with a savory sauce. Simple, hearty, and filling.', 'pasta.jpg', '2025-09-30 10:20:54', '2025-09-30 17:20:54', 1),
(101, 'Cream Pasta', 'Dinner', 8.00, 'Available', 'Pasta cooked with a creamy sauce, smooth and rich in flavor. Comforting and filling.', 'pasta2.jpg', '2025-09-30 10:21:52', '2025-09-30 17:21:52', 1),
(102, 'Pizza Soup', 'Dinner', 15.00, 'Available', 'An inventive dish with soup carrying the flavors of pizza--tomatoes, herbs, cheese, and spices in a warm, hearty broth.', 'pizzsoup.jpg', '2025-09-30 10:22:31', '2025-09-30 17:22:31', 1),
(103, 'Paint Steak', 'Dinner', 10.00, 'Available', 'Juicy steak served on a paint-style plate, offering both a rich flavor and artistic presentation.', 'steak_paint.jpg', '2025-09-30 10:23:38', '2025-09-30 17:23:38', 1),
(104, 'Sushi Set', 'Dinner', 30.00, 'Available', 'A complete Japanese-style sushi platter with assorted rolls, fresh seafood, and rice. There are all kind of delicious sushi.', 'sushiset.jpg', '2025-09-30 10:24:13', '2025-09-30 17:24:13', 0),
(105, 'Meat Bread', 'Lunch', 8.00, 'Unavailable', 'Savory bread infused with chunks of seasoned meat. A hearty and filling baked dish.', 'meatiebread.jpg', '2025-10-01 02:14:21', '2025-10-01 09:14:21', 0);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `address` varchar(200) NOT NULL,
  `pmode` enum('Cash','Card','Takeaway','') NOT NULL DEFAULT 'Cash',
  `payment_status` enum('Pending','Successful','Rejected','') NOT NULL DEFAULT 'Pending',
  `sub_total` decimal(10,2) NOT NULL,
  `grand_total` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_status` enum('Pending','Completed','Cancelled','Processing','On the way') NOT NULL DEFAULT 'Pending',
  `cancel_reason` varchar(255) DEFAULT NULL,
  `note` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `email`, `firstName`, `lastName`, `phone`, `address`, `pmode`, `payment_status`, `sub_total`, `grand_total`, `order_date`, `order_status`, `cancel_reason`, `note`) VALUES
(54, 'preethi@gmail.com', 'Preethi', 'Suresh', '9999999999', 'Galle Road', 'Cash', 'Pending', 1910.00, 2040.00, '2024-08-11 11:00:04', 'Processing', '', 'Add extra cheese'),
(55, 'zidnan@gmail.com', 'Zidnan', 'Ahamad', '2222222222', 'Kolonnawa', 'Cash', 'Pending', 7420.00, 7550.00, '2024-08-10 11:02:26', 'On the way', '', 'Please make the Burger extra spicy'),
(56, 'zidnan@gmail.com', 'Mohamed', 'Muhadh', '0000000000', 'Kolonnawa', 'Takeaway', 'Successful', 1150.00, 1150.00, '2024-08-11 11:04:16', 'Completed', '', ''),
(57, 'jhon@gmail.com', 'Jhon', 'Paul', '7777777777', 'Colombo 15', 'Takeaway', 'Successful', 5720.00, 5720.00, '2024-08-08 11:05:26', 'Completed', '', ''),
(58, 'zidnan@gmail.com', 'Zidnan', 'Ahamad', '4444444444', 'Colombo 12', 'Takeaway', 'Pending', 2700.00, 2700.00, '2024-08-10 13:12:14', 'Cancelled', 'Waiting time is too long.', ''),
(59, 'test@gmail.com', 'test', 'NA', '099 888666', 'Siem Reap, Watbo', 'Takeaway', 'Pending', 480.00, 480.00, '2025-09-25 13:35:41', 'Pending', NULL, ''),
(60, 'test@gmail.com', 'test', 'NA', '099 888666', 'Siem Reap', 'Takeaway', 'Successful', 18.00, 18.00, '2025-10-02 00:10:19', 'Completed', '', 'no spicy'),
(61, 'vornvy@gmail.com', 'Vorn', 'Vy', '099 888666', 'Watbo Village, Siem Reap', 'Takeaway', 'Pending', 38.00, 38.00, '2025-10-04 14:07:37', 'Completed', '', ''),
(62, 'johnsilly@gmail.com', 'John', 'Silly', '012 33 44', 'Siem Reap, Pouk Village', 'Takeaway', 'Pending', 50.00, 50.00, '2025-10-04 14:10:10', 'Pending', NULL, ''),
(63, 'johnsilly@gmail.com', 'John', 'Silly', '012 33 44', 'Siem Reap, Pouk Village', 'Takeaway', 'Pending', 36.00, 36.00, '2025-10-04 14:11:01', 'Processing', '', ''),
(64, 'mylove@gmail.com', 'my', 'Love', '010 347304', 'Watbo Village, Siem Reap', 'Takeaway', 'Pending', 43.00, 43.00, '2025-10-04 14:13:09', 'Pending', NULL, ''),
(65, 'test20@gmail.com', 'test', 'ty', '088 99 55 ', 'Krous Village, Sang Kat Svay Dongkom, Siemreap, Cambodia', 'Takeaway', 'Pending', 43.00, 43.00, '2025-10-08 13:55:26', 'Pending', NULL, ''),
(66, 'test30@gmail.com', 'test30', 'ty', '093 394893', 'Khnar Village Chreav Commune, Siem Reap', 'Takeaway', 'Pending', 61.00, 61.00, '2025-10-08 13:57:35', 'Pending', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `itemName` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `itemName`, `image`, `quantity`, `price`, `total_price`) VALUES
(122, 54, 'Garlic Bread', 'garlic-bread.avif', 1, 350.00, 350.00),
(123, 54, 'French Fries', 'fries.jpg', 1, 760.00, 760.00),
(124, 54, 'Cheese Pizza', 'cheese-pizza.jpg', 1, 800.00, 800.00),
(125, 55, 'Dragon Fruit Mojito', 'Dragon-fruit-drink.png', 1, 760.00, 760.00),
(126, 55, 'BBQ Chicken Burger', 'bbq-burger.jpeg', 3, 1900.00, 5700.00),
(127, 55, 'Chicken Wing', 'chicken-wing.avif', 2, 480.00, 960.00),
(128, 56, 'Garlic Bread', 'garlic-bread.avif', 1, 350.00, 350.00),
(129, 56, 'Cheese Pizza', 'cheese-pizza.jpg', 1, 800.00, 800.00),
(130, 57, 'French Fries', 'fries.jpg', 2, 760.00, 1520.00),
(131, 57, 'Firebird Burger', 'firebird-burger.jpeg', 2, 2100.00, 4200.00),
(132, 58, 'Garlic Bread', 'garlic-bread.avif', 3, 350.00, 1050.00),
(133, 58, 'Strawberry Mocktail', 'strawberry-drink.png', 3, 550.00, 1650.00),
(134, 59, 'Samosa', 'samosa.avif', 4, 120.00, 480.00),
(135, 60, 'Berry Meat', 'berrymeat.jpg', 1, 10.00, 10.00),
(136, 60, 'Pancake', 'berrypan.jpg', 1, 8.00, 8.00),
(137, 61, 'Berry Meat', 'berrymeat.jpg', 1, 10.00, 10.00),
(138, 61, 'Pancake', 'berrypan.jpg', 1, 8.00, 8.00),
(139, 61, 'Fast Food Set', 'burfries.jpg', 1, 15.00, 15.00),
(140, 61, 'Creamy Bread', 'eggbread.jpg', 1, 5.00, 5.00),
(141, 62, 'Fry Sushi', 'frysushi.jpg', 1, 8.00, 8.00),
(142, 62, 'Cake Bread', 'creambread.jpg', 1, 10.00, 10.00),
(143, 62, 'Chickie Fries', 'chickies.jpg', 1, 10.00, 10.00),
(144, 62, 'Pancake', 'berrypan.jpg', 1, 8.00, 8.00),
(145, 62, 'Curry Fish', 'fishcurry.jpg', 1, 10.00, 10.00),
(146, 62, 'Milo Milk', 'milko.jpg', 1, 4.00, 4.00),
(147, 63, 'Bownie Cake', 'brownake.jpg', 1, 8.00, 8.00),
(148, 63, 'Pasta', 'pasta.jpg', 1, 8.00, 8.00),
(149, 63, 'Vegetables Salad', 'allveg.jpg', 1, 10.00, 10.00),
(150, 63, 'Fish Fry', 'fishpoto.jpg', 1, 10.00, 10.00),
(151, 64, 'Cake Bread', 'creambread.jpg', 1, 10.00, 10.00),
(152, 64, 'Meat Salad', 'beefsalad.jpg', 1, 15.00, 15.00),
(153, 64, 'Paint Steak', 'steak_paint.jpg', 1, 10.00, 10.00),
(154, 64, 'Shakie Drinks', 'shakie.jpg', 1, 8.00, 8.00),
(155, 65, 'Pancake', 'berrypan.jpg', 1, 8.00, 8.00),
(156, 65, 'Choco Ice Cream', 'chocoicecream.jpg', 1, 9.00, 9.00),
(157, 65, 'Fry Sushi', 'frysushi.jpg', 1, 8.00, 8.00),
(158, 65, 'Pasta', 'pasta.jpg', 1, 8.00, 8.00),
(159, 65, 'Fish Fry', 'fishpoto.jpg', 1, 10.00, 10.00),
(160, 66, 'Egg Fry', 'eggfly.jpg', 1, 8.00, 8.00),
(161, 66, 'Cucumber Rolls', 'cucumsalad.jpg', 1, 15.00, 15.00),
(162, 66, 'Forest Set', 'forestnonveg.jpg', 1, 20.00, 20.00),
(163, 66, 'Cake Bread', 'creambread.jpg', 1, 10.00, 10.00),
(164, 66, 'Shakie Drinks', 'shakie.jpg', 1, 8.00, 8.00);

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(10) NOT NULL,
  `noOfGuests` int(11) NOT NULL,
  `reservedTime` time NOT NULL,
  `reservedDate` date NOT NULL,
  `reservedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','On Process','Completed','Cancelled') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `email`, `name`, `contact`, `noOfGuests`, `reservedTime`, `reservedDate`, `reservedAt`, `status`) VALUES
(1, 'asna@gmail.com', 'Asna Assalam', '0000000000', 6, '12:00:00', '2024-07-31', '2024-07-29 08:35:05', 'Completed'),
(2, 'zidnan@gmail.com', 'Zidnan', '1111111111', 5, '10:00:07', '2024-08-11', '2024-08-10 11:14:55', 'Pending'),
(3, 'preethi@gmail.com', 'Preethi Suresh', '5555555', 2, '06:30:59', '2024-08-10', '2024-08-03 11:15:54', 'On Process'),
(4, 'jhon@gmail.com', 'Jhon Paul', '334455', 9, '20:45:59', '2024-08-09', '2024-08-05 11:16:38', 'Cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL,
  `review_text` text DEFAULT NULL,
  `review_date` date NOT NULL DEFAULT current_timestamp(),
  `status` enum('approved','pending','rejected') DEFAULT 'pending',
  `response` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `email`, `order_id`, `rating`, `review_text`, `review_date`, `status`, `response`) VALUES
(1, 'zidnan@gmail.com', 56, 5, 'The food was absolutely delicious! I\'ll definitely be ordering again!', '2024-08-10', 'approved', 'Thank you for your feedback.'),
(2, 'jhon@gmail.com', 57, 3, '\"The burger was tasty, but it arrived a bit cold. The fries were also soggy. I hope this can be improved next time.\"', '2024-08-11', 'pending', NULL),
(3, 'asna@gmail.com', NULL, 5, 'What are your operating hours?', '2025-01-15', 'approved', 'We are open from 11:00 AM to 10:00 PM, Monday through Sunday. Our kitchen stops taking orders at 9:30 PM.'),
(4, 'preethi@gmail.com', NULL, 4, 'Do you offer vegetarian options?', '2025-01-20', 'approved', 'Yes, we have a dedicated vegetarian menu with various options. Please inform your server about any dietary restrictions.'),
(5, 'zidnan@gmail.com', NULL, 5, 'Do you take reservations?', '2025-02-05', 'approved', 'Yes, we accept reservations through our website or by phone. For groups larger than 8 people, we require 24 hours notice.'),
(6, 'jhon@gmail.com', NULL, 4, 'Is parking available?', '2025-02-12', 'approved', 'We offer valet parking from 5 PM to 11 PM. There is also a public parking garage available two blocks away.'),
(7, 'asna@gmail.com', NULL, 5, 'Do you have gluten-free options?', '2025-02-18', 'approved', 'Yes, we offer a selection of gluten-free dishes. Please inform your server about any allergies or dietary needs.'),
(8, 'preethi@gmail.com', NULL, 5, 'What payment methods do you accept?', '2025-03-02', 'approved', 'We accept cash, all major credit cards, and mobile payments like Apple Pay and Google Pay.'),
(9, 'zidnan@gmail.com', NULL, 4, 'Do you offer delivery services?', '2025-03-10', 'approved', 'Yes, we offer delivery through our website and partner with major food delivery apps. Delivery hours are from 11:00 AM to 9:30 PM.'),
(10, 'jhon@gmail.com', NULL, 5, 'Are you kid-friendly?', '2025-03-15', 'approved', 'Absolutely! We have a children\'s menu and high chairs available. We also offer coloring activities to keep little ones entertained.'),
(11, 'asna@gmail.com', NULL, 4, 'The food was amazing!', '2025-03-20', 'approved', NULL),
(12, 'preethi@gmail.com', NULL, 3, 'Service was a bit slow today', '2025-03-22', 'approved', NULL),
(13, 'zidnan@gmail.com', NULL, 5, 'Best restaurant in town!', '2025-03-25', 'pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `role` enum('superadmin','admin','delivery boy','waiter') NOT NULL,
  `password` varchar(255) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `profile_image` varchar(255) NOT NULL DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `firstName`, `lastName`, `email`, `contact`, `role`, `password`, `createdAt`, `updatedAt`, `profile_image`) VALUES
(2, 'Akshaya', 'Rohit', 'ak@gmail.com', '8877669955', 'superadmin', 'AkRohit', '2024-08-02 12:45:36', '2024-08-10 08:30:48', 'user-girl.png'),
(3, 'Ravi', 'Kumar', 'ravi@gmail.com', '9876543210', 'delivery boy', 'ravi123', '2024-08-02 12:46:10', '2024-08-02 12:46:10', 'default.jpg'),
(5, 'Demo', 'Admin', 'admin@gmail.com', '0000000000', 'admin', 'admin2024', '2024-08-03 23:51:20', '2024-08-03 23:51:38', 'default.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `email` varchar(255) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `contact` varchar(10) NOT NULL,
  `password` varchar(20) NOT NULL,
  `dateCreated` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) NOT NULL DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`email`, `firstName`, `lastName`, `contact`, `password`, `dateCreated`, `profile_image`) VALUES
('admin@gmail.com', 'Admin', 'Admin', '0000000000', '123', '2025-09-02 09:46:17', 'default.jpg'),
('asna@gmail.com', 'Asna', 'Assalam', '3333333333', 'AsnaA', '2025-09-02 09:42:21', 'user-girl.png'),
('jellyjul@gmail.com', 'Jelly', 'Julie', '011 234556', 'jellyjul', '2025-10-04 13:01:20', 'default.jpg'),
('jhon@gmail.com', 'Jhon', 'Paul', '4444444444', 'JhonP', '2025-09-02 09:42:21', 'default.jpg'),
('johnsilly@gmail.com', 'Silly', 'John', '012 33 44 ', 'john123', '2025-10-04 12:55:28', 'default.jpg'),
('lilychan@gmail.com', 'Lily', 'Chan', '099 55 66 ', 'chan1004', '2025-10-04 12:40:58', 'default.jpg'),
('mylove@gmail.com', 'My ', 'Love', '010 347304', 'mylove2025', '2025-10-04 12:45:46', 'default.jpg'),
('preethi@gmail.com', 'Preethi', 'Suresh', '2222222222', 'Preethi123', '2025-09-02 09:42:21', 'default.jpg'),
('test20@gmail.com', 'test20', 'Ye', '088 99 55 ', 'test20', '2025-10-08 13:52:34', 'default.jpg'),
('test30@gmail.com', 'test30', 'Yo', '093 394893', 'test30', '2025-10-08 13:53:13', 'default.jpg'),
('test@gmail.com', 'NA', 'test', '099 888666', 'test', '2025-09-25 09:28:23', 'default.jpg'),
('vornvy@gmail.com', 'Vorn', 'Vy', '098 999999', 'vornvy', '2025-10-04 13:53:39', 'default.jpg'),
('zidnan@gmail.com', 'Zidnan', 'Ahamad', '1111111111', 'Zidnan123', '2025-09-02 09:42:21', 'user-boy.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menucategory`
--
ALTER TABLE `menucategory`
  ADD PRIMARY KEY (`catId`);

--
-- Indexes for table `menuitem`
--
ALTER TABLE `menuitem`
  ADD PRIMARY KEY (`itemId`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `email` (`email`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `email` (`email`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `menucategory`
--
ALTER TABLE `menucategory`
  MODIFY `catId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `menuitem`
--
ALTER TABLE `menuitem`
  MODIFY `itemId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`email`) REFERENCES `users` (`email`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`email`) REFERENCES `users` (`email`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
