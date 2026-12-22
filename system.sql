-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 12:54 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `system`
--

-- --------------------------------------------------------

--
-- Table structure for table `fetal_death_records`
--

CREATE TABLE `fetal_death_records` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `province` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `registry_no` varchar(100) DEFAULT NULL,
  `child_first` varchar(100) DEFAULT NULL,
  `child_middle` varchar(100) DEFAULT NULL,
  `child_last` varchar(100) DEFAULT NULL,
  `sex` varchar(50) DEFAULT NULL,
  `dod_day` varchar(10) DEFAULT NULL,
  `dod_month` varchar(20) DEFAULT NULL,
  `dod_year` varchar(10) DEFAULT NULL,
  `place_hospital` varchar(255) DEFAULT NULL,
  `place_city` varchar(100) DEFAULT NULL,
  `place_province` varchar(100) DEFAULT NULL,
  `delivery_type` varchar(100) DEFAULT NULL,
  `multiple_delivery` varchar(100) DEFAULT NULL,
  `method_delivery` varchar(100) DEFAULT NULL,
  `birth_order` varchar(50) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `mom_first` varchar(100) DEFAULT NULL,
  `mom_middle` varchar(100) DEFAULT NULL,
  `mom_last` varchar(100) DEFAULT NULL,
  `mom_citizen` varchar(100) DEFAULT NULL,
  `mom_religion` varchar(100) DEFAULT NULL,
  `mom_occupation` varchar(100) DEFAULT NULL,
  `mom_age` varchar(50) DEFAULT NULL,
  `children_total` varchar(50) DEFAULT NULL,
  `children_living` varchar(50) DEFAULT NULL,
  `children_dead` varchar(50) DEFAULT NULL,
  `res_house` varchar(255) DEFAULT NULL,
  `res_city` varchar(100) DEFAULT NULL,
  `res_province` varchar(100) DEFAULT NULL,
  `res_country` varchar(100) DEFAULT NULL,
  `dad_first` varchar(100) DEFAULT NULL,
  `dad_middle` varchar(100) DEFAULT NULL,
  `dad_last` varchar(100) DEFAULT NULL,
  `dad_citizen` varchar(100) DEFAULT NULL,
  `dad_religion` varchar(100) DEFAULT NULL,
  `dad_occupation` varchar(100) DEFAULT NULL,
  `dad_age` varchar(50) DEFAULT NULL,
  `causes_of_death` text DEFAULT NULL,
  `fetus_died` varchar(50) DEFAULT NULL,
  `length_preg` varchar(50) DEFAULT NULL,
  `attendant` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fetal_death_records`
--

INSERT INTO `fetal_death_records` (`id`, `user_id`, `province`, `city`, `registry_no`, `child_first`, `child_middle`, `child_last`, `sex`, `dod_day`, `dod_month`, `dod_year`, `place_hospital`, `place_city`, `place_province`, `delivery_type`, `multiple_delivery`, `method_delivery`, `birth_order`, `weight`, `mom_first`, `mom_middle`, `mom_last`, `mom_citizen`, `mom_religion`, `mom_occupation`, `mom_age`, `children_total`, `children_living`, `children_dead`, `res_house`, `res_city`, `res_province`, `res_country`, `dad_first`, `dad_middle`, `dad_last`, `dad_citizen`, `dad_religion`, `dad_occupation`, `dad_age`, `causes_of_death`, `fetus_died`, `length_preg`, `attendant`, `created_at`) VALUES
(2, 1, 'Leyte', 'Baybay', '23', 'Artchie', 'E', 'Tampus', '', '14', '11', '2000', 'test', 'test', 'testtest', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '23', '2', '2', '2', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '1', '2', 'test', '2026-12-04 01:29:44');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$jQ0uMNfCGVuEn2u3HvldIOzpNPvTEy11FzvLtPLyDmDPj2KSxTmiy', '2026-11-10 02:58:44');

-- --------------------------------------------------------

--
-- Table structure for table `user_settings`
--

CREATE TABLE `user_settings` (
  `user_id` int(11) NOT NULL,
  `default_top_mm` decimal(5,2) DEFAULT 0.00,
  `default_left_mm` decimal(5,2) DEFAULT 0.00,
  `def_top` decimal(5,2) DEFAULT 0.00,
  `def_left` decimal(5,2) DEFAULT 0.00,
  `c_province_top` decimal(5,2) DEFAULT 30.00,
  `c_province_left` decimal(5,2) DEFAULT 40.00,
  `c_city_top` decimal(5,2) DEFAULT 35.00,
  `c_city_left` decimal(5,2) DEFAULT 55.00,
  `c_registry_top` decimal(5,2) DEFAULT 32.00,
  `c_registry_left` decimal(5,2) DEFAULT 171.00,
  `c_child_first_top` decimal(5,2) DEFAULT 45.00,
  `c_child_first_left` decimal(5,2) DEFAULT 45.00,
  `c_child_middle_top` decimal(5,2) DEFAULT 45.00,
  `c_child_middle_left` decimal(5,2) DEFAULT 102.00,
  `c_child_last_top` decimal(5,2) DEFAULT 45.00,
  `c_child_last_left` decimal(5,2) DEFAULT 155.00,
  `c_sex_top` decimal(5,2) DEFAULT 56.00,
  `c_sex_left` decimal(5,2) DEFAULT 50.00,
  `c_dod_day_top` decimal(5,2) DEFAULT 56.00,
  `c_dod_day_left` decimal(5,2) DEFAULT 132.00,
  `c_dod_month_top` decimal(5,2) DEFAULT 56.00,
  `c_dod_month_left` decimal(5,2) DEFAULT 155.00,
  `c_dod_year_top` decimal(5,2) DEFAULT 56.00,
  `c_dod_year_left` decimal(5,2) DEFAULT 181.00,
  `c_place_hosp_top` decimal(5,2) DEFAULT 68.00,
  `c_place_hosp_left` decimal(5,2) DEFAULT 37.00,
  `c_place_city_top` decimal(5,2) DEFAULT 68.00,
  `c_place_city_left` decimal(5,2) DEFAULT 107.00,
  `c_place_prov_top` decimal(5,2) DEFAULT 68.00,
  `c_place_prov_left` decimal(5,2) DEFAULT 167.00,
  `c_type_top` decimal(5,2) DEFAULT 74.00,
  `c_type_left` decimal(5,2) DEFAULT 74.00,
  `c_multiple_top` decimal(5,2) DEFAULT 74.00,
  `c_multiple_left` decimal(5,2) DEFAULT 174.00,
  `c_method_top` decimal(5,2) DEFAULT 88.00,
  `c_method_left` decimal(5,2) DEFAULT 34.00,
  `c_order_top` decimal(5,2) DEFAULT 87.00,
  `c_order_left` decimal(5,2) DEFAULT 106.00,
  `c_weight_top` decimal(5,2) DEFAULT 88.00,
  `c_weight_left` decimal(5,2) DEFAULT 165.00,
  `c_mom_first_top` decimal(5,2) DEFAULT 97.50,
  `c_mom_first_left` decimal(5,2) DEFAULT 66.00,
  `c_mom_middle_top` decimal(5,2) DEFAULT 97.50,
  `c_mom_middle_left` decimal(5,2) DEFAULT 113.00,
  `c_mom_last_top` decimal(5,2) DEFAULT 97.50,
  `c_mom_last_left` decimal(5,2) DEFAULT 152.00,
  `c_mom_citizen_top` decimal(5,2) DEFAULT 109.00,
  `c_mom_citizen_left` decimal(5,2) DEFAULT 38.00,
  `c_mom_religion_top` decimal(5,2) DEFAULT 109.00,
  `c_mom_religion_left` decimal(5,2) DEFAULT 73.00,
  `c_mom_occ_top` decimal(5,2) DEFAULT 109.00,
  `c_mom_occ_left` decimal(5,2) DEFAULT 120.00,
  `c_mom_age_top` decimal(5,2) DEFAULT 109.00,
  `c_mom_age_left` decimal(5,2) DEFAULT 174.00,
  `c_child_total_top` decimal(5,2) DEFAULT 119.00,
  `c_child_total_left` decimal(5,2) DEFAULT 54.00,
  `c_child_living_top` decimal(5,2) DEFAULT 119.00,
  `c_child_living_left` decimal(5,2) DEFAULT 112.00,
  `c_child_dead_top` decimal(5,2) DEFAULT 119.00,
  `c_child_dead_left` decimal(5,2) DEFAULT 173.00,
  `c_res_house_top` decimal(5,2) DEFAULT 129.00,
  `c_res_house_left` decimal(5,2) DEFAULT 46.00,
  `c_res_city_top` decimal(5,2) DEFAULT 129.00,
  `c_res_city_left` decimal(5,2) DEFAULT 97.00,
  `c_res_prov_top` decimal(5,2) DEFAULT 129.00,
  `c_res_prov_left` decimal(5,2) DEFAULT 137.00,
  `c_res_country_top` decimal(5,2) DEFAULT 129.00,
  `c_res_country_left` decimal(5,2) DEFAULT 162.00,
  `c_dad_first_top` decimal(5,2) DEFAULT 139.00,
  `c_dad_first_left` decimal(5,2) DEFAULT 66.00,
  `c_dad_middle_top` decimal(5,2) DEFAULT 139.00,
  `c_dad_middle_left` decimal(5,2) DEFAULT 113.00,
  `c_dad_last_top` decimal(5,2) DEFAULT 139.00,
  `c_dad_last_left` decimal(5,2) DEFAULT 152.00,
  `c_dad_citizen_top` decimal(5,2) DEFAULT 149.00,
  `c_dad_citizen_left` decimal(5,2) DEFAULT 38.00,
  `c_dad_religion_top` decimal(5,2) DEFAULT 149.00,
  `c_dad_religion_left` decimal(5,2) DEFAULT 73.00,
  `c_dad_occ_top` decimal(5,2) DEFAULT 149.00,
  `c_dad_occ_left` decimal(5,2) DEFAULT 120.00,
  `c_dad_age_top` decimal(5,2) DEFAULT 149.00,
  `c_dad_age_left` decimal(5,2) DEFAULT 174.00,
  `c_causes_top` decimal(5,2) DEFAULT 172.00,
  `c_causes_left` decimal(5,2) DEFAULT 30.00,
  `c_fetus_died_top` decimal(5,2) DEFAULT 195.00,
  `c_fetus_died_left` decimal(5,2) DEFAULT 50.00,
  `c_length_preg_top` decimal(5,2) DEFAULT 195.00,
  `c_length_preg_left` decimal(5,2) DEFAULT 80.00,
  `c_attendant_top` decimal(5,2) DEFAULT 195.00,
  `c_attendant_left` decimal(5,2) DEFAULT 130.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_settings`
--

INSERT INTO `user_settings` (`user_id`, `default_top_mm`, `default_left_mm`, `def_top`, `def_left`, `c_province_top`, `c_province_left`, `c_city_top`, `c_city_left`, `c_registry_top`, `c_registry_left`, `c_child_first_top`, `c_child_first_left`, `c_child_middle_top`, `c_child_middle_left`, `c_child_last_top`, `c_child_last_left`, `c_sex_top`, `c_sex_left`, `c_dod_day_top`, `c_dod_day_left`, `c_dod_month_top`, `c_dod_month_left`, `c_dod_year_top`, `c_dod_year_left`, `c_place_hosp_top`, `c_place_hosp_left`, `c_place_city_top`, `c_place_city_left`, `c_place_prov_top`, `c_place_prov_left`, `c_type_top`, `c_type_left`, `c_multiple_top`, `c_multiple_left`, `c_method_top`, `c_method_left`, `c_order_top`, `c_order_left`, `c_weight_top`, `c_weight_left`, `c_mom_first_top`, `c_mom_first_left`, `c_mom_middle_top`, `c_mom_middle_left`, `c_mom_last_top`, `c_mom_last_left`, `c_mom_citizen_top`, `c_mom_citizen_left`, `c_mom_religion_top`, `c_mom_religion_left`, `c_mom_occ_top`, `c_mom_occ_left`, `c_mom_age_top`, `c_mom_age_left`, `c_child_total_top`, `c_child_total_left`, `c_child_living_top`, `c_child_living_left`, `c_child_dead_top`, `c_child_dead_left`, `c_res_house_top`, `c_res_house_left`, `c_res_city_top`, `c_res_city_left`, `c_res_prov_top`, `c_res_prov_left`, `c_res_country_top`, `c_res_country_left`, `c_dad_first_top`, `c_dad_first_left`, `c_dad_middle_top`, `c_dad_middle_left`, `c_dad_last_top`, `c_dad_last_left`, `c_dad_citizen_top`, `c_dad_citizen_left`, `c_dad_religion_top`, `c_dad_religion_left`, `c_dad_occ_top`, `c_dad_occ_left`, `c_dad_age_top`, `c_dad_age_left`, `c_causes_top`, `c_causes_left`, `c_fetus_died_top`, `c_fetus_died_left`, `c_length_preg_top`, `c_length_preg_left`, `c_attendant_top`, `c_attendant_left`) VALUES
(1, 0.00, 0.00, 0.00, 0.00, 30.00, 39.00, 35.00, 54.00, 32.00, 170.00, 45.00, 44.00, 45.00, 101.00, 45.00, 154.00, 56.00, 49.00, 56.00, 131.00, 56.00, 154.00, 56.00, 180.00, 68.00, 52.00, 68.00, 106.00, 68.00, 166.00, 74.00, 73.00, 74.00, 173.00, 88.00, 33.00, 87.00, 105.00, 88.00, 164.00, 97.50, 65.00, 97.50, 112.00, 97.50, 151.00, 109.00, 37.00, 109.00, 72.00, 109.00, 119.00, 109.00, 173.00, 119.00, 53.00, 119.00, 111.00, 119.00, 172.00, 129.00, 45.00, 129.00, 96.00, 129.00, 136.00, 129.00, 161.00, 139.00, 65.00, 139.00, 112.00, 139.00, 151.00, 149.00, 37.00, 149.00, 72.00, 149.00, 119.00, 149.00, 173.00, 172.00, 29.00, 195.00, 49.00, 195.00, 79.00, 195.00, 129.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fetal_death_records`
--
ALTER TABLE `fetal_death_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_settings`
--
ALTER TABLE `user_settings`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fetal_death_records`
--
ALTER TABLE `fetal_death_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
