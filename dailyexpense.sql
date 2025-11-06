-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 01, 2025 at 10:57 AM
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
-- Database: `dailyexpense`
--

-- --------------------------------------------------------

--
-- Table structure for table `budgets`
--

CREATE TABLE `budgets` (
  `budget_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `monthly_budget` decimal(10,2) NOT NULL,
  `month_year` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `expense_id` int(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expensedate` date NOT NULL,
  `expensecategory` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`expense_id`, `user_id`, `amount`, `expensedate`, `expensecategory`, `description`) VALUES
(101, 9, 789.00, '2023-08-31', 'Medicine', NULL),
(102, 9, 3.00, '2023-08-31', 'Entertainment', NULL),
(103, 9, 469.00, '2023-08-29', 'Clothings', NULL),
(104, 9, 985.00, '2023-08-25', 'Entertainment', NULL),
(105, 12, 3.00, '2023-08-31', 'Clothings', NULL),
(106, 12, 89.00, '2023-08-16', 'Bills & Recharges', NULL),
(107, 9, 3.00, '2023-09-06', 'Clothings', NULL),
(108, 9, 300.00, '2023-07-04', 'Food', NULL),
(109, 9, 456.00, '2023-09-01', 'Clothings', NULL),
(110, 9, 3.00, '2023-08-28', 'Entertainment', NULL),
(111, 9, 300.00, '2023-09-03', 'Clothings', NULL),
(112, 9, 789.00, '2021-06-03', 'Medicine', NULL),
(113, 9, 756.00, '2021-02-23', 'Entertainment', NULL),
(114, 9, 123.00, '2022-09-03', 'Medicine', NULL),
(115, 9, 256.00, '2021-09-07', 'Medicine', NULL),
(116, 9, 798.00, '2023-09-04', 'Medicine', NULL),
(117, 9, 45.00, '2023-08-28', 'Entertainment', NULL),
(118, 9, 50.00, '2023-10-20', 'Medicine', NULL),
(119, 9, 786.00, '2023-10-20', 'Food', NULL),
(120, 9, 1000.00, '2023-10-04', 'Entertainment', NULL),
(121, 9, 500.00, '2023-10-19', 'Clothings', NULL),
(122, 9, 426.00, '2023-10-16', 'Household Items', NULL),
(123, 9, 1000.00, '2025-11-01', 'Medicine', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`category_id`, `category_name`) VALUES
(1, 'Medicine'),
(2, 'Food'),
(3, 'Bills & Recharges'),
(4, 'Entertainment'),
(5, 'Clothings'),
(6, 'Rent'),
(7, 'Household Items'),
(8, 'Others');

-- --------------------------------------------------------

--
-- Table structure for table `income`
--

CREATE TABLE `income` (
  `income_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `income_date` date NOT NULL,
  `source` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `savings`
--

CREATE TABLE `savings` (
  `savings_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `savings_name` varchar(100) NOT NULL,
  `target_amount` decimal(10,2) NOT NULL,
  `current_amount` decimal(10,2) DEFAULT 0.00,
  `target_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` enum('active','completed','cancelled') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(25) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `email`, `password`, `created_at`) VALUES
(9, 'Anjalita', 'Fernandes', 'anjalita@sjec.in', 'b7161ae9080c2604adb157463312ed47', '2025-11-01 15:22:20'),
(12, 'Ebey', 'Joe Regi', 'ejr@sjec.in', '25d55ad283aa400af464c76d713c07ad', '2025-11-01 15:22:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `budgets`
--
ALTER TABLE `budgets`
  ADD PRIMARY KEY (`budget_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`expense_id`),
  ADD KEY `fk_expenses_user` (`user_id`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `income`
--
ALTER TABLE `income`
  ADD PRIMARY KEY (`income_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `savings`
--
ALTER TABLE `savings`
  ADD PRIMARY KEY (`savings_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `budgets`
--
ALTER TABLE `budgets`
  MODIFY `budget_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `expense_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `income`
--
ALTER TABLE `income`
  MODIFY `income_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `savings`
--
ALTER TABLE `savings`
  MODIFY `savings_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `budgets`
--
ALTER TABLE `budgets`
  ADD CONSTRAINT `budgets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `budgets_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`category_id`);

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `fk_expenses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `income`
--
ALTER TABLE `income`
  ADD CONSTRAINT `income_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `savings`
--
ALTER TABLE `savings`
  ADD CONSTRAINT `savings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- --------------------------------------------------------
-- Dumping data for table `budgets`
--

INSERT INTO `budgets` (`budget_id`, `user_id`, `category_id`, `monthly_budget`, `month_year`, `created_at`) VALUES
(1, 9, 1, 2000.00, '2025-11-01', '2025-11-01 10:00:00'),
(2, 9, 2, 5000.00, '2025-11-01', '2025-11-01 10:00:00'),
(3, 9, 4, 3000.00, '2025-11-01', '2025-11-01 10:00:00'),
(4, 12, 1, 1500.00, '2025-11-01', '2025-11-01 10:00:00');

-- --------------------------------------------------------
--

-- Dumping data for table `income`
--

INSERT INTO `income` (`income_id`, `user_id`, `amount`, `income_date`, `source`, `description`, `created_at`) VALUES
(1, 9, 50000.00, '2025-11-01', 'Salary', 'Monthly salary', '2025-11-01 10:00:00'),
(2, 9, 5000.00, '2025-11-05', 'Freelance', 'Web development project', '2025-11-01 10:00:00'),
(3, 12, 45000.00, '2025-11-01', 'Salary', 'Monthly salary', '2025-11-01 10:00:00');

-- --------------------------------------------------------

-- Dumping data for table `savings`
--

INSERT INTO `savings` (`savings_id`, `user_id`, `savings_name`, `target_amount`, `current_amount`, `target_date`, `created_at`, `status`) VALUES
(1, 9, 'Emergency Fund', 100000.00, 25000.00, '2025-12-31', '2025-11-01 10:00:00', 'active'),
(2, 9, 'Vacation', 50000.00, 15000.00, '2025-06-01', '2025-11-01 10:00:00', 'active'),
(3, 12, 'New Laptop', 80000.00, 20000.00, '2025-03-01', '2025-11-01 10:00:00', 'active');

--
-- Indexes and constraints
--

ALTER TABLE `budgets`
  ADD PRIMARY KEY (`budget_id`),
  ADD UNIQUE KEY `unique_user_category_month` (`user_id`,`category_id`,`month_year`),
  ADD KEY `category_id` (`category_id`);

ALTER TABLE `income`
  ADD PRIMARY KEY (`income_id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `savings`
  ADD PRIMARY KEY (`savings_id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `budgets`
  MODIFY `budget_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `income`
  MODIFY `income_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `savings`
  MODIFY `savings_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `budgets`
  ADD CONSTRAINT `budgets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `budgets_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`category_id`) ON DELETE CASCADE;

ALTER TABLE `income`
  ADD CONSTRAINT `income_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `savings`
  ADD CONSTRAINT `savings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;


  -- Enhanced income table with income type
ALTER TABLE income ADD COLUMN income_type ENUM('salary', 'business', 'investment', 'freelance', 'other') DEFAULT 'salary';

-- Enhanced budgets with alerts
ALTER TABLE budgets ADD COLUMN alert_threshold INT DEFAULT 80;

-- Auto-calculated savings view
CREATE VIEW monthly_savings AS
SELECT 
    u.user_id,
    DATE_FORMAT(i.income_date, '%Y-%m') as month_year,
    COALESCE(SUM(i.amount), 0) as total_income,
    COALESCE(SUM(e.amount), 0) as total_expenses,
    (COALESCE(SUM(i.amount), 0) - COALESCE(SUM(e.amount), 0)) as calculated_savings
FROM users u
LEFT JOIN income i ON u.user_id = i.user_id 
LEFT JOIN expenses e ON u.user_id = e.user_id AND DATE_FORMAT(e.expensedate, '%Y-%m') = DATE_FORMAT(i.income_date, '%Y-%m')
GROUP BY u.user_id, DATE_FORMAT(i.income_date, '%Y-%m');