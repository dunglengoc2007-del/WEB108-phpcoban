-- MySQL Script for Product Management System
-- Database: product_management

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- 1. Create Database
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `product_management` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `product_management`;

-- --------------------------------------------------------
-- 2. Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `users`
INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '123'),
(2, 'sonnh', 'password123'),
(3, 'manager', '456');

-- --------------------------------------------------------
-- 3. Table structure for table `products`
-- --------------------------------------------------------
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `products`
INSERT INTO `products` (`id`, `name`, `category`, `price`, `quantity`, `image`, `description`) VALUES
(1, 'Cà phê Espresso', 'Đồ uống', 25.00, 50, 'espresso.jpg', 'Hương vị đậm đà, nguyên chất từ hạt Robusta.'),
(2, 'Trà sữa Trân châu', 'Đồ uống', 35.00, 100, 'milktea.jpg', 'Trà sữa thơm ngon kèm trân châu đen dai giòn.'),
(3, 'Bánh Mì Việt Nam', 'Thức ăn', 15.00, 30, 'banhmi.jpg', 'Bánh mì giòn tan, đầy đủ pate, chả và rau thơm.'),
(4, 'Pizza Hải Sản', 'Thức ăn', 120.00, 15, 'pizza.jpg', 'Pizza hải sản cao cấp với phô mai mozzarella kéo sợi.'),
(5, 'Nước Cam Ép', 'Đồ uống', 30.00, 40, 'orange_juice.jpg', 'Nước cam tươi nguyên chất, không thêm đường.'),
(6, 'Bạc Xỉu Đá', 'Đồ uống', 28.00, 60, 'bac_xiu.jpg', 'Sự kết hợp hoàn hảo giữa sữa, cà phê và đá.'),
(7, 'Trà Đào Cam Sả', 'Đồ uống', 40.00, 80, 'peach_tea.jpg', 'Giải nhiệt mùa hè với hương đào và sả thơm mát.'),
(8, 'Cappuccino', 'Đồ uống', 35.00, 45, 'cappuccino.jpg', 'Lớp bọt mịn màng hòa quyện cùng Espresso.'),
(9, 'Mì Ý Sốt Bò Bằm', 'Thức ăn', 65.00, 25, 'spaghetti.jpg', 'Mì Ý phong cách Ý với sốt cà chua và thịt bò.'),
(10, 'Gà Rán KFC', 'Thức ăn', 45.00, 50, 'fried_chicken.jpg', 'Gà rán giòn rụm với công thức gia vị đặc biệt.'),
(11, 'Hamburger Bò', 'Thức ăn', 55.00, 35, 'hamburger.jpg', 'Bản burger với thịt bò nướng và rau xà lách tươi.'),
(12, 'Khoai Tây Chiên', 'Tráng miệng', 20.00, 70, 'fries.jpg', 'Khoai tây chiên vàng giòn, món ăn kèm lý tưởng.'),
(13, 'Bánh Su Kem', 'Tráng miệng', 10.00, 120, 'cream_puff.jpg', 'Vỏ bánh mỏng, nhân kem sữa béo ngậy.'),
(14, 'Kem Vani', 'Tráng miệng', 15.00, 90, 'ice_cream.jpg', 'Kem mát lạnh hương vani truyền thống.'),
(15, 'Salad Rau Củ', 'Thức ăn', 30.00, 40, 'salad.jpg', 'Món ăn thanh đạm với các loại rau xanh và sốt mayo.'),
(16, 'Matcha Latte', 'Đồ uống', 45.00, 50, 'matcha.jpg', 'Trà xanh Nhật Bản kết hợp với sữa tươi nóng.'),
(17, 'Nước Suối', 'Đồ uống', 10.00, 200, 'water.jpg', 'Nước uống tinh khiết đóng chai.'),
(18, 'Combo Tiết Kiệm', 'Combo', 85.00, 20, 'combo.jpg', 'Gồm 1 Burger, 1 Khoai tây và 1 Nước ngọt.'),
(19, 'Sữa Chua Trái Cây', 'Tráng miệng', 25.00, 55, 'yogurt.jpg', 'Sữa chua nhà làm mix cùng trái cây theo mùa.'),
(20, 'Bánh Tiramisu', 'Tráng miệng', 45.00, 25, 'tiramisu.jpg', 'Món tráng miệng nổi tiếng từ Ý với hương cà phê.'),
(21, 'Phở Bò Hà Nội', 'Thức ăn', 50.00, 30, 'pho.jpg', 'Hương vị phở truyền thống miền Bắc.'),
(22, 'Bún Chả', 'Thức ăn', 45.00, 30, 'buncha.jpg', 'Món ăn đặc sản được tổng thống Obama yêu thích.');

-- --------------------------------------------------------
-- 4. Table structure for table `articles`
-- --------------------------------------------------------
CREATE TABLE `articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `articles`
INSERT INTO `articles` (`id`, `title`, `content`, `image`) VALUES
(1, 'Bí quyết pha cà phê ngon tại nhà', 'Cà phê là thức uống phổ biến giúp chúng ta tỉnh táo hơn mỗi sáng. Để có một tách cà phê ngon, bạn cần lựa chọn hạt cà phê chất lượng, nước pha phải đủ nóng và quy trình pha chế cẩn thận...', 'coffee_blog.jpg'),
(2, 'Lợi ích bất ngờ của trà xanh', 'Trà xanh chứa nhiều chất chống oxy hóa giúp ngăn ngừa lão hóa và các bệnh tim mạch. Uống trà xanh mỗi ngày còn giúp bạn giảm căng thẳng và tăng cường hệ miễn dịch...', 'tea_blog.jpg'),
(3, 'Xu hướng ẩm thực đường phố 2024', 'Ẩm thực đường phố đang ngày càng phát triển với nhiều món ăn độc đáo và sáng tạo. Tại Việt Nam, các món như bánh mì dân tổ hay trà mãng cầu đang tạo nên cơn sốt...', 'street_food.jpg'),
(4, 'Cách làm Pizza tại nhà đơn giản', 'Bạn không cần lò nướng chuyên nghiệp vẫn có thể làm ra những chiếc Pizza thơm ngon cho gia đình. Nguyên liệu chính bao gồm bột mì, men nở, phô mai và các loại topping...', 'pizza_recipe.jpg'),
(5, 'Chế độ ăn sạch (Eat Clean) là gì?', 'Eat Clean không phải là một chế độ ăn kiêng hà khắc, mà là phong cách sống ưu tiên thực phẩm tươi sống, ít qua chế biến và không chứa chất bảo quản...', 'eat_clean.jpg'),
(6, 'Top 5 quán cà phê đẹp tại Sài Gòn', 'Sài Gòn luôn nổi tiếng với những quán cà phê có không gian ấn tượng. Từ phong cách vintage đến hiện đại, những địa điểm này luôn thu hút giới trẻ đến check-in...', 'saigon_cafe.jpg'),
(7, 'Lịch sử món Phở Việt Nam', 'Phở không chỉ là một món ăn, mà còn là linh hồn của ẩm thực Việt. Nguồn gốc của phở vẫn còn nhiều tranh luận nhưng hương vị của nó thì không thể phủ nhận...', 'pho_history.jpg'),
(8, 'Công dụng của nước ép trái cây', 'Nước ép trái cây là nguồn cung cấp vitamin dồi dào. Tuy nhiên, bạn nên hạn chế thêm đường để giữ trọn vẹn giá trị dinh dưỡng của trái cây tự nhiên...', 'juice_benefits.jpg'),
(9, 'Mẹo bảo quản thực phẩm trong tủ lạnh', 'Để thực phẩm tươi lâu và không bị nhiễm khuẩn, bạn cần biết cách sắp xếp và điều chỉnh nhiệt độ tủ lạnh hợp lý cho từng loại thực phẩm khác nhau...', 'food_storage.jpg'),
(10, 'Nghệ thuật thưởng thức trà đạo', 'Trà đạo không chỉ là uống trà, mà còn là sự tịnh tâm và chiêm nghiệm cuộc sống qua từng chén trà nóng hổi, mang đậm nét văn hóa truyền thống Á Đông...', 'tea_art.jpg');

-- --------------------------------------------------------
-- 5. Table structure for table `orders`
-- --------------------------------------------------------
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Đang xử lý',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `orders`
INSERT INTO `orders` (`id`, `customer_name`, `phone`, `address`, `total_price`, `status`, `created_at`) VALUES
(1, 'Nguyễn Văn A', '0912345678', '123 Đường ABC, Hà Nội', 60.00, 'Đã hoàn thành', '2024-04-01 10:00:00'),
(2, 'Trần Thị B', '0988776655', '456 Đường XYZ, TP.HCM', 120.00, 'Đã hoàn thành', '2024-04-02 14:30:00'),
(3, 'Lê Văn C', '0900112233', '789 Đường MNO, Đà Nẵng', 35.00, 'Đang xử lý', '2024-04-03 09:15:00');

-- --------------------------------------------------------
-- 6. Table structure for table `order_items`
-- --------------------------------------------------------
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `order_items`
INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 25.00),
(1, 5, 1, 35.00),
(2, 4, 1, 120.00),
(3, 2, 1, 35.00);

COMMIT;
