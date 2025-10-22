-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 21, 2025 at 09:23 AM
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
-- Database: `admin_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', '2025-10-06 08:15:22'),
(10, 'yourname', 'yourpassword', '2025-10-07 18:38:23'),
(11, 'frank', '$2y$10$E8X20tHabg0V/T9dl3.RH.e4cuSjLJ7lUs8MqbPeaGTHB2z1iGny2', '2025-10-08 10:24:26');

-- --------------------------------------------------------

--
-- Table structure for table `car`
--

CREATE TABLE `car` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `model` varchar(100) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('available','sold') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car`
--

INSERT INTO `car` (`id`, `name`, `model`, `year`, `price`, `image`, `description`, `status`, `created_at`) VALUES
(1, 'Toyota Corolla', 'XLi', 2020, 15000.00, 'images/cars/toyota_corolla.jpeg', 'Reliable sedan with great fuel economy.', 'available', '2025-10-07 18:38:26'),
(2, 'Honda Civic', 'EX', 2021, 18000.00, 'images/cars/honda_civic.jpeg', 'Sporty and efficient design.', 'available', '2025-10-07 18:38:26'),
(4, 'Mazda Demio', 'Sport', 2022, 14000.00, 'images/cars/mazda_demio.jpeg', 'City-friendly hatchback with modern features.', 'available', '2025-10-07 18:38:26'),
(5, 'Subaru Impreza', 'GT', 2021, 17500.00, 'images/cars/subaru_impreza.jpeg', 'Sporty AWD hatchback.', 'available', '2025-10-07 18:38:26'),
(6, 'BMW 3 Series', '320i', 2020, 32000.00, 'images/cars/bmw_3series.jpeg', 'Luxury compact sedan with strong performance.', 'available', '2025-10-07 18:38:26'),
(7, 'Mercedes-Benz C-Class', 'C200', 2021, 35000.00, 'images/cars/mercedes_cclass.jpeg', 'Executive sedan with elegant design.', 'available', '2025-10-07 18:38:26'),
(8, 'Audi A4', 'Premium', 2022, 37000.00, 'images/cars/audi_a4.jpeg', 'Sleek executive sedan.', 'available', '2025-10-07 18:38:26'),
(9, 'Ford Mustang', 'GT', 2021, 45000.00, 'images/cars/ford_mustang.jpeg', 'Classic sporty coupe with strong performance.', 'available', '2025-10-07 18:38:26'),
(10, 'Volkswagen Golf', 'GTI', 2020, 22000.00, 'images/cars/vw_golf.jpeg', 'Sporty hatchback with great handling.', 'available', '2025-10-07 18:38:26'),
(11, 'TOYOTA LAND CRUISE', NULL, NULL, 23400000.00, NULL, NULL, 'available', '2025-10-14 23:34:38');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `model` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT 'https://via.placeholder.com/220x140'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `name`, `model`, `price`, `image`) VALUES
(1, 'Lamborghini Aventador', '2022', 400000.00, 'https://images.unsplash.com/photo-1613389241953-1c1c947d1f86?auto=format&fit=crop&w=400&q=80'),
(2, 'Ferrari F8', '2021', 350000.00, 'https://images.unsplash.com/photo-1616476723585-7e91e83fbb31?auto=format&fit=crop&w=400&q=80'),
(3, 'Porsche 911', '2022', 200000.00, 'https://images.unsplash.com/photo-1613859506486-3aa6d6a06f23?auto=format&fit=crop&w=400&q=80'),
(4, 'Rolls-Royce Ghost', '2021', 450000.00, 'https://images.unsplash.com/photo-1607073201841-5393127157c7?auto=format&fit=crop&w=400&q=80'),
(5, 'Bentley Continental GT', '2022', 300000.00, 'https://images.unsplash.com/photo-1617001200727-9a456e0df5b6?auto=format&fit=crop&w=400&q=80'),
(6, 'Lamborghini Aventador', '2022', 400000.00, 'https://images.unsplash.com/photo-1613389241953-1c1c947d1f86?auto=format&fit=crop&w=400&q=80'),
(7, 'Ferrari F8', '2021', 350000.00, 'https://images.unsplash.com/photo-1616476723585-7e91e83fbb31?auto=format&fit=crop&w=400&q=80'),
(8, 'Porsche 911', '2022', 200000.00, 'https://images.unsplash.com/photo-1613859506486-3aa6d6a06f23?auto=format&fit=crop&w=400&q=80'),
(9, 'Rolls-Royce Ghost', '2021', 450000.00, 'https://images.unsplash.com/photo-1607073201841-5393127157c7?auto=format&fit=crop&w=400&q=80'),
(10, 'Bentley Continental GT', '2022', 300000.00, 'https://images.unsplash.com/photo-1617001200727-9a456e0df5b6?auto=format&fit=crop&w=400&q=80'),
(11, 'Lamborghini Aventador', '2022', 400000.00, 'https://images.unsplash.com/photo-1613389241953-1c1c947d1f86?auto=format&fit=crop&w=400&q=80'),
(12, 'Ferrari F8', '2021', 350000.00, 'https://images.unsplash.com/photo-1616476723585-7e91e83fbb31?auto=format&fit=crop&w=400&q=80'),
(13, 'Porsche 911', '2022', 200000.00, 'https://images.unsplash.com/photo-1613859506486-3aa6d6a06f23?auto=format&fit=crop&w=400&q=80'),
(14, 'Rolls-Royce Ghost', '2021', 450000.00, 'https://images.unsplash.com/photo-1607073201841-5393127157c7?auto=format&fit=crop&w=400&q=80'),
(15, 'Bentley Continental GT', '2022', 300000.00, 'https://images.unsplash.com/photo-1617001200727-9a456e0df5b6?auto=format&fit=crop&w=400&q=80');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `phone`, `email`, `created_at`) VALUES
(1, 'John Doe', '0712345678', 'john@example.com', '2025-10-07 18:38:26'),
(2, 'Mary Wanjiku', '0798765432', 'mary@example.com', '2025-10-07 18:38:26'),
(3, 'Peter Kariuki', '0700112233', 'peter@example.com', '2025-10-07 18:38:26'),
(4, 'catherine njeri muturi', '0712596802', 'cnjeri49@gmail.com', '2025-10-07 19:50:28'),
(5, 'victor mbugua kaburi', '0111350943', 'vmbugua240@gmail.com', '2025-10-08 06:22:21');

-- --------------------------------------------------------

--
-- Table structure for table `inventories`
--

CREATE TABLE `inventories` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `inventory_date` datetime DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `inventory_date` datetime DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `customer_id`, `subject`, `message`, `sent_at`) VALUES
(1, 4, 'greetings', 'hello mum', '2025-10-07 19:51:06'),
(2, 4, 'greetings', 'hello', '2025-10-09 15:12:18'),
(3, 4, 'greetings', 'hyyy', '2025-10-20 20:03:59');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `title`, `content`, `created_at`) VALUES
(1, 'Monthly Inventory Update', 'Inventory increased by 3 cars this month.', '2025-10-07 10:27:46'),
(2, 'Customer Feedback Summary', 'Collected feedback from 10 customers.', '2025-10-07 10:27:46'),
(3, 'Monthly Sales Report', 'Total sales this month: 3 cars, revenue: $66,000.', '2025-10-07 10:27:46'),
(4, 'Monthly Inventory Update', 'Inventory increased by 3 cars this month.', '2025-10-07 11:13:24'),
(5, 'Customer Feedback Summary', 'Collected feedback from 10 customers.', '2025-10-07 11:13:24'),
(6, 'Monthly Sales Report', 'Total sales this month: 3 cars, revenue: $66,000.', '2025-10-07 11:13:24'),
(7, 'Monthly Inventory Update', 'Inventory increased by 3 cars this month.', '2025-10-07 18:38:28'),
(8, 'Customer Feedback Summary', 'Collected feedback from 10 customers.', '2025-10-07 18:38:28'),
(9, 'Monthly Sales Report', 'Total sales this month: 3 cars, revenue: $66,000.', '2025-10-07 18:38:28');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `sale_date` datetime DEFAULT current_timestamp(),
  `amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `car_id`, `customer_id`, `quantity`, `sale_date`, `amount`) VALUES
(1, 1, 1, 1, '2025-10-07 21:38:27', 15000.00),
(2, 2, 2, 2, '2025-10-07 21:38:27', 36000.00),
(4, 9, 4, 1, '2025-10-13 00:00:00', 45000.00);

--
-- Triggers `sales`
--
DELIMITER $$
CREATE TRIGGER `set_sale_amount` BEFORE INSERT ON `sales` FOR EACH ROW BEGIN
  DECLARE car_price DECIMAL(10,2);
  SELECT price INTO car_price FROM car WHERE id = NEW.car_id;
  IF car_price IS NULL THEN
    SET NEW.amount = 0;
  ELSE
    SET NEW.amount = car_price * NEW.quantity;
  END IF;
  UPDATE car SET status = 'sold' WHERE id = NEW.car_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@example.com', 'admin123', 'admin', '2025-10-07 18:38:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `car`
--
ALTER TABLE `car`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventories`
--
ALTER TABLE `inventories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_id` (`car_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `car`
--
ALTER TABLE `car`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `inventories`
--
ALTER TABLE `inventories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventories`
--
ALTER TABLE `inventories`
  ADD CONSTRAINT `inventories_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventories_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `car` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `car` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `car` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `car` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
