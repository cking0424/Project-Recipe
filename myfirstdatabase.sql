-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 06:55 AM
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
-- Database: `myfirstdatabase`
--

-- --------------------------------------------------------

--
-- Table structure for table `ben_appetizer`
--

CREATE TABLE `ben_appetizer` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ben_appetizer`
--

INSERT INTO `ben_appetizer` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Pot Stickers', 'Guotie (锅贴): pork and cabbage dumplings, pan fried until the bottoms are crispy.', '../Images/guotie.jpeg', 'https://everydaycraving.weebly.com/home/guo-tie', '2026-11-28 18:36:08'),
(2, 'Cucumber Salad', 'Cucumber Salad (拍黄瓜): Cucumber mixed with sesame oil and chili oil', '../Images/csalad.jpeg', 'https://www.thekitchn.com/tj-lee-taiwanese-cucumber-salad-23242785', '2026-11-28 18:36:08'),
(3, 'Hot and Sour Soup', 'Suan la tang 酸辣汤: Tangy and spicy soup. ', '../Images/suanlatang.jpeg', 'https://redhousespice.com/hot-sour-soup/', '2026-11-28 18:36:08'),
(4, 'Scallion Pancakes', 'Cong you bing (葱油饼): flaky, chewy pan-fried flatbread layered with green onion.', '../Images/bing.jpg', 'https://www.tastemade.com/recipes/cong-you-bing-chinese-scallion-pancake', '2026-11-28 18:36:08'),
(5, 'Xiao Long Bao', 'Soup dumplings (小笼包): thin-skinned steamed buns filled with pork and hot broth.', '../Images/xlb.jpeg', 'https://thewoksoflife.com/steamed-shanghai-soup-dumplings-xiaolongbao/', '2026-11-28 18:36:08'),
(6, 'Beef rolls', 'Beef rolls: 牛肉捲餅, A savory roll with beef, onions, cucumbers wrapped in scallion pancakes.', '../Images/beefrolls.webp', 'https://thewoksoflife.com/taiwanese-beef-rolls/', '2026-11-28 18:36:08'),
(7, 'Popcorn Chicken', 'Taiwanese popcorn chicken that is cooked with starch coated popcorn chicken.', '../Images/tpopchicken.jpeg', 'https://thewoksoflife.com/taiwanese-fried-chicken/', '2026-11-28 18:36:08'),
(8, 'Siu Mai', 'Shaomai (烧卖): Steamed dumpling that has it\'s top opened filled with pork and shrimp', '../Images/siumai.webp', 'https://www.recipetineats.com/siu-mai-shumai-steamed-dumplings/', '2026-11-28 18:36:08');

-- --------------------------------------------------------

--
-- Table structure for table `ben_dessert`
--

CREATE TABLE `ben_dessert` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ben_dessert`
--

INSERT INTO `ben_dessert` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Mango Pudding', 'Silky chilled mango pudding', '../Images/mango.jpeg', 'https://thewoksoflife.com/mango-pudding/', '2026-11-29 19:16:53'),
(2, 'Egg Tarts', 'Dan ta (蛋挞): flaky pastry shells filled with smooth baked custard.', '../Images/eggtart.jpeg', 'https://thewoksoflife.com/hong-kong-egg-tarts/', '2026-11-29 19:16:53'),
(3, 'Tang Yuan', 'Tangyuan (汤圆): chewy glutinous rice balls with black sesame filling in warm ginger syrup.', '../Images/tangyuan.jpg', 'https://thewoksoflife.com/tang-yuan-recipe/', '2026-11-29 19:16:53'),
(4, 'Sesame Balls', 'Jian dui (煎堆): fried glutinous rice balls coated in sesame seeds and filled with red bean.', '../Images/sesballs.jpeg', 'https://thewoksoflife.com/sesame-balls/', '2026-11-29 19:16:53'),
(5, 'Red Bean Soup', 'Hong dou tang (红豆汤): sweet, warm soup of slow-cooked adzuki beans.', '../Images/redbean.webp', 'https://thewoksoflife.com/red-bean-soup/', '2026-11-29 19:16:53'),
(6, 'Almond Tofu', 'Xingren doufu (杏仁豆腐): cool almond-milk jelly served with fruit.', '../Images/almondtofu.jpeg', 'https://eggwansfoododyssey.com/2011/06/06/strawberry-almond-tofu-dessert/', '2026-11-29 19:16:53'),
(7, 'Mooncakes', 'Yuebing (月饼): rich pastries filled with lotus seed paste, made for the Mid-Autumn Festival.', '../Images/mooncake.jpeg', 'https://omnivorescookbook.com/traditional-mooncake/', '2026-11-29 19:16:53'),
(8, 'Boba Milk Tea', 'Zhenzhu naicha (珍珠奶茶): sweet milk tea with chewy tapioca pearls.', '../Images/bobaMT.webp', 'https://omnivorescookbook.com/bubble-tea/', '2026-11-29 19:16:53');

-- --------------------------------------------------------

--
-- Table structure for table `ben_entree`
--

CREATE TABLE `ben_entree` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ben_entree`
--

INSERT INTO `ben_entree` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Kung Pao Chicken', 'Gongbao jiding (宫保鸡丁): diced chicken stir-fried with peanuts and dried chilies.', '../Images/kungpao.jpg', 'https://thewoksoflife.com/kung-pao-chicken/', '2026-11-29 20:13:59'),
(2, 'Mapo Tofu', 'Mapo doufu (麻婆豆腐): soft tofu in a spicy, numbing Sichuan sauce with ground pork.', '../Images/mapotofu.jpg', 'https://thewoksoflife.com/ma-po-tofu-real-deal/', '2026-11-29 20:13:59'),
(3, 'Beef and Broccoli', 'Tender sliced beef and broccoli in a glossy oyster-sauce gravy.', '../Images/beefbroc.jpg', 'https://thewoksoflife.com/beef-with-broccoli-all-purpose-stir-fry-sauce/', '2026-11-29 20:13:59'),
(4, 'Sweet and Sour Pork', 'Gulao rou (咕噜肉): crispy pork with pineapple and peppers in a sweet-tangy sauce.', '../Images/sweetsourpork.jpg', 'https://thewoksoflife.com/sweet-and-sour-pork/', '2026-11-29 20:13:59'),
(5, 'Char Siu', 'Cha shao (叉烧): Cantonese barbecue pork with a sticky, sweet glaze.', '../Images/charsiu.jpg', 'https://thewoksoflife.com/chinese-bbq-pork-cha-siu/', '2026-11-29 20:13:59'),
(6, 'Dan Dan Noodles', 'Dandan mian (担担面): Sichuan noodles with spicy pork, chili oil and peanuts.', '../Images/dandan.jpg', 'https://thewoksoflife.com/dan-dan-noodles/', '2026-11-29 20:13:59'),
(7, 'Yangzhou Fried Rice', 'Yangzhou chaofan (扬州炒饭): egg fried rice with shrimp, char siu and peas.', '../Images/friedrice.jpg', 'https://thewoksoflife.com/young-chow-fried-rice/', '2026-11-29 20:13:59'),
(8, 'Red Braised Pork', 'Hongshao rou (红烧肉): pork belly slow-braised in soy sauce, sugar and rice wine.', '../Images/hongshaorou.jpg', 'https://thewoksoflife.com/shanghai-style-braised-pork-belly/', '2026-11-29 20:13:59');

-- --------------------------------------------------------

--
-- Table structure for table `chand_drink`
--

CREATE TABLE `chand_drink` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chand_drink`
--

INSERT INTO `chand_drink` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Strawberry Lemonade', 'Sweet and tart lemonade blended with fresh strawberries', '../Images/strawberrylemonade.png', 'https://www.themediterraneandish.com/strawberry-lemonade/', '2026-11-29 12:00:00'),
(2, 'Arabic Mint Tea', 'Warm black tea steeped with fresh mint', '../Images/arabicminttea.png', 'https://www.themediterraneandish.com/arabic-tea-with-fresh-mint/', '2026-11-29 12:00:00'),
(3, 'Peach Iced Tea', 'Iced tea with peaches, fresh mint and honey', '../Images/peachicedtea.png', 'https://www.themediterraneandish.com/peach-iced-tea/', '2026-11-29 12:00:00'),
(4, 'Watermelon Lemonade', 'Refreshing watermelon lemonade garnished with basil', '../Images/watermelonlemonade.png', 'https://www.themediterraneandish.com/watermelon-lemonade/', '2026-11-29 12:00:00'),
(5, 'Tahini Date Shake', 'Creamy shake made with dates, banana and tahini', '../Images/tahinidateshake.png', 'https://www.themediterraneandish.com/tahini-date-banana-shake/', '2026-11-29 12:00:00'),
(6, 'Greek Mountain Tea', 'Cozy herbal tea from the mountains of Greece', '../Images/greekmountaintea.png', 'https://www.themediterraneandish.com/greek-mountain-tea-guide/', '2026-11-29 12:00:00'),
(7, 'Peach Lemonade', 'Juicy peach lemonade for a hot day', '../Images/peachlemonade.png', 'https://www.themediterraneandish.com/peach-lemonade/', '2026-11-29 12:00:00'),
(8, 'Freddo Espresso', 'Greek iced coffee shaken until frothy', '../Images/freddoespresso.png', 'https://www.themediterraneandish.com/freddo-espress/', '2026-11-29 12:00:00'),
(9, 'Hibiscus Thyme Sangria', 'Non-alcoholic sangria with hibiscus and thyme', '../Images/hibiscussangria.png', 'https://www.themediterraneandish.com/non-alcoholic-sangria/', '2026-11-29 12:00:00'),
(10, 'Pomegranate Fizz Mocktail', 'Spiced pomegranate fizz with orange', '../Images/pomegranatefizz.png', 'https://www.themediterraneandish.com/pomegranate-fizz-mocktail/', '2026-11-29 12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `chand_main`
--

CREATE TABLE `chand_main` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chand_main`
--

INSERT INTO `chand_main` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Shakshuka', 'A simple, savory, one pan shakshuka', '../Images/shakshuka.png', 'https://www.themediterraneandish.com/shakshuka-recipe/', '2026-11-29 12:00:00'),
(2, 'Crispy Salmon Bowl', 'Pan seared salmon with crunchy golden rice', '../Images/salmonbowl.png', 'https://www.themediterraneandish.com/salmon-rice-bowl/', '2026-11-29 12:00:00'),
(3, 'Kofta Kebab', 'Ground beef and lamb kebabs with garlic, parsley and warm spices', '../Images/koftakebab.png', 'https://www.themediterraneandish.com/kofta-kebab-recipe/', '2026-11-29 12:00:00'),
(4, 'Persian BBQ Chicken Thighs', 'Tender Persian-style chicken thighs with a quick marinade', '../Images/persianchicken.png', 'https://www.themediterraneandish.com/easy-persian-style-barbecue-chicken-thighs/', '2026-11-29 12:00:00'),
(5, 'Chicken Fatteh Bowls', 'Lebanese chicken with toasted pita, rice and salad in one bowl', '../Images/chickenfatteh.png', 'https://www.themediterraneandish.com/lebanese-chicken-fatteh-dinner-bowls/', '2026-11-29 12:00:00'),
(6, 'Sicilian Fish Stew', 'Fish in a white wine and tomato broth with garlic and capers', '../Images/sicilianfishstew.png', 'https://www.themediterraneandish.com/sicilian-fish-stew/', '2026-11-29 12:00:00'),
(7, 'Grilled Lamb with Mint Pesto', 'Garlic and herb marinated leg of lamb grilled to perfection', '../Images/grilledlamb.png', 'https://www.themediterraneandish.com/mediterranean-grilled-lamb-leg-mint-pesto/', '2026-11-29 12:00:00'),
(8, 'Za\'atar Salmon', 'Sheet pan salmon with a crusty za\'atar topping and veggies', '../Images/zaatarsalmon.png', 'https://www.themediterraneandish.com/zaatar-garlic-salmon-recipe/', '2026-11-29 12:00:00'),
(9, 'Easy Baked Ziti', 'Baked ziti with Italian sausage and fresh mozzarella', '../Images/bakedziti.png', 'https://www.themediterraneandish.com/easy-baked-ziti-recipe-italian-sausage-fresh-mozzarella/', '2026-11-29 12:00:00'),
(10, 'Baked Cod with Pesto', 'Baked cod with a bold pistachio cilantro pesto', '../Images/bakedcod.png', 'https://www.themediterraneandish.com/easy-baked-cod-recipe-with-pistachio-cilantro-pesto/', '2026-11-29 12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `chand_side`
--

CREATE TABLE `chand_side` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chand_side`
--

INSERT INTO `chand_side` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Torrijas', 'Sweet and crispy fried bread with an orange marmalade topping', '../Images/torrijas.png', 'https://www.foodandwine.com/torrijas-7967336', '2026-11-29 12:00:00'),
(2, 'Spanakopita', 'Greek spinach and feta pie with a crispy phyllo crust', '../Images/spanakopita.png', 'https://www.themediterraneandish.com/spanakopita-recipe-greek-spinach-pie/', '2026-11-29 12:00:00'),
(3, 'Greek Green Beans', 'Green beans simmered in olive oil and tomato (fasolakia)', '../Images/fasolakia.png', 'https://www.themediterraneandish.com/greek-green-beans-fasolakia/', '2026-11-29 12:00:00'),
(4, 'Fasolada', 'Greek white bean soup with celery and Mediterranean spices', '../Images/fasolada.png', 'https://www.themediterraneandish.com/greek-bean-soup-fasolada/', '2026-11-29 12:00:00'),
(5, 'Stuffed Zucchini', 'Zucchini stuffed with spiced rice, beef, tomatoes and herbs', '../Images/stuffedzucchini.png', 'https://www.themediterraneandish.com/stuffed-zucchini-recipe/', '2026-11-29 12:00:00'),
(6, 'Zucchini Eggah', 'Middle Eastern baked omelet with zucchini, onion and mint', '../Images/zucchinieggah.png', 'https://www.themediterraneandish.com/middle-eastern-zucchini-baked-omelet-eggah/', '2026-11-29 12:00:00'),
(7, 'Greek Omelet', 'Open-faced omelet with tomatoes, feta and fresh mint', '../Images/greekomelet.png', 'https://www.themediterraneandish.com/greek-omelet-recipe-tomatoes/', '2026-11-29 12:00:00'),
(8, 'Egyptian Koshari', 'Spiced lentils, rice, chickpeas and pasta with tomato sauce', '../Images/koshari.png', 'https://www.themediterraneandish.com/egyptian-koshari-recipe/', '2026-11-29 12:00:00'),
(9, 'Baked Kofta Pita Sandwich', 'Baked lamb kofta patties in pita with veggies and hummus', '../Images/koftapita.png', 'https://www.themediterraneandish.com/baked-kofta-pita-sandwich-tutorial/', '2026-11-29 12:00:00'),
(10, 'Beef Stew with Green Beans', 'Middle Eastern beef stew with green beans and warm spices', '../Images/beefstew.png', 'https://www.themediterraneandish.com/middle-eastern-beef-stew-recipe-with-green-beans/', '2026-11-29 12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `dish_id` int(11) NOT NULL,
  `courseType` varchar(30) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `username`, `dish_id`, `courseType`, `user_id`, `created_at`) VALUES
(1, 'tposu', 1, 'max_main', 15, '2026-11-25 00:02:32'),
(2, 'tposu', 6, 'max_side', 15, '2026-11-25 00:45:51'),
(3, 'tposu', 3, 'max_main', 15, '2026-11-25 01:33:16'),
(6, 'ileftclick', 8, 'max_main', 19, '2026-11-25 01:37:39'),
(7, 'ileftclick', 8, 'max_side', 19, '2026-11-25 01:37:40'),
(8, 'ileftclick', 4, 'max_drink', 19, '2026-11-25 01:37:41'),
(10, 'godleh', 5, 'max_main', 18, '2026-11-26 13:44:47'),
(11, 'godleh', 7, 'max_side', 18, '2026-11-26 15:37:03'),
(14, 'godleh', 10, 'max_main', 18, '2026-11-27 17:58:40'),
(15, 'godleh', 10, 'max_side', 18, '2026-11-27 17:58:41'),
(16, 'godleh', 10, 'max_drink', 18, '2026-11-27 17:58:42'),
(17, 'tposu', 9, 'max_side', 15, '2026-11-27 17:58:55'),
(18, 'tposu', 9, 'max_drink', 15, '2026-11-27 17:58:58'),
(19, 'ileftclick', 2, 'max_main', 19, '2026-11-27 18:01:16'),
(21, 'godleh', 1, 'max_main', 18, '2026-11-27 18:59:10'),
(22, 'godleh', 8, 'max_side', 18, '2026-11-27 19:14:00'),
(24, 'godleh', 1, 'max_side', 18, '2026-11-27 23:28:31'),
(25, 'godleh', 5, 'max_drink', 18, '2026-11-27 23:54:26'),
(26, 'tposu', 1, 'max_drink', 15, '2026-11-28 00:07:09'),
(27, 'tposu', 3, 'max_drink', 15, '2026-11-28 00:07:20');

-- --------------------------------------------------------

--
-- Table structure for table `max_drink`
--

CREATE TABLE `max_drink` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `max_drink`
--

INSERT INTO `max_drink` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Sinh Tố Bo', 'Vietnamese avocado smoothie', '../Images/sinhtobo.png', 'https://www.cooking-therapy.com/sinh-to-bo/', '2026-11-24 14:36:25'),
(2, 'Nước Sâm', 'Vietnamese herbal tea', '../Images/nuocsam.png', 'https://vickypham.com/blog/vietnamese-herbal-tea-nuoc-sam/', '2026-11-24 14:36:25'),
(3, 'Nước Mía', 'Vietnamese sugarcane juice', '../Images/nuocmia.png', 'https://phostreet.com.sg/vietnamese-sugarcane-juice-nuoc-mia-recipe/', '2026-11-24 14:36:25'),
(4, 'Trà Atisô', 'Vietnamese artichoke tea', '../Images/traatiso.png', 'https://teerangathome.com/vietnamese-artichoke-tea-cha-atiso/', '2026-11-24 14:36:25'),
(5, 'Nước Rau Má', 'Pennywort drink', '../Images/nuocrauma.png', 'https://www.wokandkin.com/pennywort-drink/', '2026-11-24 14:36:25'),
(6, 'Tra Sen', 'Lotus tea', '../Images/trasen.png', 'https://feastio.com/vietnamese-drinks/', '2026-11-24 14:36:25'),
(7, 'Trà đá', 'Vietnamese iced tea', '../Images/trada.png', 'https://www.ramenheaven.de/en/blogs/rezepte/vietnamese-iced-tea-tra-da', '2026-11-24 14:36:25'),
(8, 'Cà Phê Trứng', 'Vietnamese egg coffee', '../Images/caphetrung.png', 'https://vickypham.com/blog/vietnamese-egg-coffee-ca-phe-trung-1/', '2026-11-24 14:36:25'),
(9, 'Cà Phê Sữa Đá', 'Vietnamese coffee', '../Images/caphesuada.png', 'https://www.hungryhuy.com/vietnamese-coffee-recipe-cafe-sua-da-recipe/', '2026-11-24 14:36:25'),
(10, 'Cà Phê Đen', 'Vietnamese black coffee', '../Images/capheden.png', 'https://dailyphin.com/how-to-make-vietnamese-black-coffee/', '2026-11-24 14:36:25');

-- --------------------------------------------------------

--
-- Table structure for table `max_main`
--

CREATE TABLE `max_main` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `max_main`
--

INSERT INTO `max_main` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Bánh Mì', 'Vietnamese sandwich made with chicken and many pickled vegetables', '../Images/bahnmi.png', 'https://www.allrecipes.com/recipe/187342/banh-mi/', '2026-11-24 14:26:40'),
(2, 'Pho', 'Vietnamese noodle soup with a signature delicious broth', '../Images/pho.png', 'https://www.recipetineats.com/vietnamese-pho-recipe/', '2026-11-24 14:26:40'),
(3, 'Bun Cha', 'Caramelised pork meatballs from Hanoi', '../Images/buncha.png', 'https://www.recipetineats.com/bun-cha-vietnamese-meatballs/', '2026-11-24 14:26:40'),
(4, 'Bahn Xeo', 'Crispy and savory Vietnamese crêpes', '../Images/bahnxeo.png', 'https://www.hungryhuy.com/banh-xeo-savory-vietnamese-crepes/', '2026-11-24 14:26:40'),
(5, 'Mi Quang', 'Vietnamese turmeric noodle soup from Quang Nam', '../Images/miquang.png', 'https://www.cooking-therapy.com/mi-quang/', '2026-11-24 14:26:40'),
(6, 'Canh Cua', 'Vietnamese sweet and sour soup', '../Images/canhcua.png', 'https://www.cooking-therapy.com/canh-chua/', '2026-11-24 14:26:40'),
(7, 'Bò Lá Lốt', 'Vietnamese grilled beef wrapped in betel leaves', '../Images/bolalot.png', 'https://beyondsweetandsavory.com/vietnamese-grilled-beef-wrapped-in-betel-leaves-bo-la-lot/', '2026-11-24 14:26:40'),
(8, 'Bún Bò Huế', 'Spicy beef and pork noodle soup', '../Images/bunbohue.png', 'https://www.hungryhuy.com/bun-bo-hue-recipe/', '2026-11-24 14:26:40'),
(9, 'Chao', 'Vietnamese rice porridge', '../Images/chao.png', 'https://www.hungryhuy.com/chao-ga-vietnamese-porridge/', '2026-11-24 14:26:40'),
(10, 'Gỏi Gà', 'Vietnamese shredded chicken and cabbage salad', '../Images/goiga.png', 'https://www.thekitchn.com/vietnamese-goi-ga-chicken-slaw-salad-23341327', '2026-11-24 14:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `max_side`
--

CREATE TABLE `max_side` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `max_side`
--

INSERT INTO `max_side` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Bánh Cuốn', 'Vietnamese rice rolls', '../Images/banhcuon.png', 'https://www.hungryhuy.com/banh-cuon/', '2026-11-24 14:37:08'),
(2, 'Xôi Đậu Đen', 'Black beans and sticky rice', '../Images/xoidauden.png', 'https://www.hungryhuy.com/noodle-salad/', '2026-11-24 14:37:08'),
(3, 'Cà Tím Nướng', 'Grilled eggplants with scallion oil', '../Images/catimnuong.png', 'https://simplevietnamesefood.com/ca-tim-nuong-grilled-eggplants-with-scallion-oil/', '2026-11-24 14:37:08'),
(4, 'Khoai Chiên', 'Pan fried potatoes', '../Images/khoaichien.png', 'https://simplevietnamesefood.com/pan-fried-potatoes-khoai-chien/', '2026-11-24 14:37:08'),
(5, 'Su Su Xào', 'Chayote squash and carrot stir fry', '../Images/susuxao.png', 'https://simplevietnamesefood.com/chayote-squash-carrot-stir-fry-su-su-xao/', '2026-11-24 14:37:08'),
(6, 'Đồ Chua', 'Pickled daikon and carrots', '../Images/dochua.png', 'https://www.seriouseats.com/pickled-daikon-and-carrot-do-chua', '2026-11-24 14:37:08'),
(7, 'Gỏi Cuốn', 'Vietnamese spring rolls', '../Images/goicuon.png', 'https://healthynibblesandbits.com/fresh-vietnamese-spring-rolls-with-video/', '2026-11-24 14:37:08'),
(8, 'Gà Nấu Đậu', 'Vietnamese chicken and bean stew', '../Images/ganaudau.png', 'https://bunbobae.com/vietnamese-chicken-and-bean-stew-ga-nau-dau/', '2026-11-24 14:37:08'),
(9, 'Chè Bắp', 'Vietnamese sweet corn pudding', '../Images/chebap.png', 'https://bunbobae.com/vietnamese-sweet-corn-pudding-che-bap/', '2026-11-24 14:37:08'),
(10, 'Chả Giò', 'Vietnamese egg rolls', '../Images/chagio.png', 'https://bunbobae.com/vietnamese-egg-rolls-cha-gio/', '2026-11-24 14:37:08');

-- --------------------------------------------------------

--
-- Table structure for table `sydney_drink`
--

CREATE TABLE `sydney_drink` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sydney_drink`
--

INSERT INTO `sydney_drink` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Strawberry Milkshake', 'Thick, creamy shake blended with real strawberries', '../Images/american/strawberryshake.jpg', 'americanRecipes.php#strawberry-milkshake', '2026-11-29 21:00:00'),
(2, 'Sugar Cookie Iced Latte', 'Brown sugar and vanilla espresso over cold milk with a sprinkle rim', '../Images/american/sugarcookielatte.jpg', 'americanRecipes.php#sugar-cookie-latte', '2026-11-29 21:00:00'),
(3, 'Strawberry Açaí Lemonade', 'Homemade take on the Starbucks strawberry açaí refresher', '../Images/american/acailemonade.jpg', 'americanRecipes.php#strawberry-acai-lemonade', '2026-11-29 21:00:00'),
(4, 'Shirley Temple', 'Lemon-lime soda with grenadine and a cherry on top', '../Images/american/shirleytemple.jpg', 'americanRecipes.php#shirley-temple', '2026-11-29 21:00:00'),
(5, 'Coke Float', 'Ice-cold Coca-Cola poured over vanilla ice cream', '../Images/american/cokefloat.jpg', 'americanRecipes.php#coke-float', '2026-11-29 21:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `sydney_main`
--

CREATE TABLE `sydney_main` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sydney_main`
--

INSERT INTO `sydney_main` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Cajun Butter Steak Bites', 'Seared steak bites in garlicky Cajun butter over Parmesan mashed potatoes with asparagus', '../Images/american/steakbites.jpg', 'americanRecipes.php#cajun-steak-bites', '2026-11-29 21:00:00'),
(2, 'Croissant Smash Burgers', 'Crispy smash patties, caramelized onions and burger sauce on a toasted croissant', '../Images/american/croissantburger.jpg', 'americanRecipes.php#croissant-smash-burgers', '2026-11-29 21:00:00'),
(3, 'Chicken Fettuccine Alfredo', 'Creamy Parmesan Alfredo with seasoned, pan-seared chicken', '../Images/american/alfredo.jpg', 'americanRecipes.php#chicken-alfredo', '2026-11-29 21:00:00'),
(4, 'Hot Honey Pepperoni Pizza', 'Crispy pepperoni pizza finished with ricotta and a drizzle of hot honey', '../Images/american/hothoneypizza.jpg', 'americanRecipes.php#hot-honey-pizza', '2026-11-29 21:00:00'),
(5, 'Grilled Cheese and Tomato Soup', 'Garlic butter sourdough grilled cheese with creamy tomato soup for dipping', '../Images/american/grilledcheese.jpg', 'americanRecipes.php#grilled-cheese-tomato-soup', '2026-11-29 21:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `sydney_side`
--

CREATE TABLE `sydney_side` (
  `id` int(11) NOT NULL,
  `food_name` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `date_added` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sydney_side`
--

INSERT INTO `sydney_side` (`id`, `food_name`, `description`, `image`, `link`, `date_added`) VALUES
(1, 'Caesar Salad', 'Crisp romaine, crunchy croutons and Parmesan in a creamy Caesar dressing', '../Images/american/caesarsalad.jpg', 'americanRecipes.php#caesar-salad', '2026-11-29 21:00:00'),
(2, 'Garlic Butter Breadsticks', 'Soft homemade breadsticks brushed with garlic butter', '../Images/american/breadsticks.jpg', 'americanRecipes.php#garlic-breadsticks', '2026-11-29 21:00:00'),
(3, 'Crispy Potato Wedges', 'Oven-crispy wedges with paprika and garlic', '../Images/american/potatowedges.jpg', 'americanRecipes.php#potato-wedges', '2026-11-29 21:00:00'),
(4, 'Crispy French Fries', 'Golden oven fries with salt and parsley, served with ketchup', '../Images/american/fries.jpg', 'americanRecipes.php#french-fries', '2026-11-29 21:00:00'),
(5, 'Baked Mac and Cheese', 'Creamy three-cheese macaroni baked until golden and bubbly', '../Images/american/macandcheese.jpg', 'americanRecipes.php#baked-mac-and-cheese', '2026-11-29 21:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `pwd` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `pwd`, `email`, `created_at`) VALUES
(13, 'tpos', '$2y$12$UGf.lqkUNUc38Bd5Oq3rru3N.K8L0GMLUB0yE9pN3.d66Jc.mdToi', 'test@gmail.com', '2026-11-24 04:53:36'),
(14, 'test2', '$2y$12$wWSoS48tPr/u4kjr6YbfvOUClVqyRiuzap/UQ51UlSAK8/FgTEHi.', 'test2@gmail.com', '2026-11-24 15:02:31'),
(15, 'tposu', '$2y$12$Ga84hI41N97aRrRk3zndy.g0nOTsKHSTWsxoo1ZGcm06LL9p7GzuW', 'testing@gmail.com', '2026-11-24 22:28:26'),
(17, 'meowmeow', '$2y$12$orOa42qNgKU88uZ6wQdDD.1h0qEg0eHQyZQuI61UGPFBQq0qI8jXi', 'test4@gmail.com', '2026-11-24 22:39:55'),
(18, 'godleh', '$2y$12$Rv1knGTweB0YVXCUGGUjg.L.VnsLxifpXAFS8PMSptkNU.wJWhGZu', 'godleh@godleh.com', '2026-11-25 01:33:46'),
(19, 'ileftclick', '$2y$12$9u7NStr.cTs0GoR2oTSAluLDFd79GXfqpo.oP4Llq.XkmvfoyTOUK', 'ileftclick@gmail.com', '2026-11-25 01:37:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ben_appetizer`
--
ALTER TABLE `ben_appetizer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `food_name` (`food_name`);

--
-- Indexes for table `ben_dessert`
--
ALTER TABLE `ben_dessert`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ben_entree`
--
ALTER TABLE `ben_entree`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chand_drink`
--
ALTER TABLE `chand_drink`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chand_main`
--
ALTER TABLE `chand_main`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chand_side`
--
ALTER TABLE `chand_side`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `max_drink`
--
ALTER TABLE `max_drink`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `max_main`
--
ALTER TABLE `max_main`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `max_side`
--
ALTER TABLE `max_side`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sydney_drink`
--
ALTER TABLE `sydney_drink`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sydney_main`
--
ALTER TABLE `sydney_main`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sydney_side`
--
ALTER TABLE `sydney_side`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ben_appetizer`
--
ALTER TABLE `ben_appetizer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ben_dessert`
--
ALTER TABLE `ben_dessert`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ben_entree`
--
ALTER TABLE `ben_entree`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `chand_drink`
--
ALTER TABLE `chand_drink`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `chand_main`
--
ALTER TABLE `chand_main`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `chand_side`
--
ALTER TABLE `chand_side`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `max_drink`
--
ALTER TABLE `max_drink`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `max_main`
--
ALTER TABLE `max_main`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `max_side`
--
ALTER TABLE `max_side`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sydney_drink`
--
ALTER TABLE `sydney_drink`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sydney_main`
--
ALTER TABLE `sydney_main`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sydney_side`
--
ALTER TABLE `sydney_side`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
