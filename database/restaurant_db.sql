CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','owner','student') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES (1,'Portal Admin','admin@restaurant.test','2026-12-16 16:06:41','$2y$12$eY0Y7Cv4ywwzRcxVT5MQO.zTHdYpnB5KJxCL0TZXFlu2Ko4mSMs9i','admin',NULL,'2026-12-16 16:06:41','2026-12-16 16:06:41'),(2,'Restaurant Owner','owner@restaurant.test','2026-12-16 16:06:41','$2y$12$qgZXbaDOd8He3uX7VvD/pedDxRujEVwcn4N/dWS/h0yeRwGaPQYqm','owner',NULL,'2026-12-16 16:06:41','2026-12-16 16:06:41'),(3,'Demo Student','student@restaurant.test','2026-12-16 16:06:41','$2y$12$jjm2t4f1z9lKMlOZdEl7j.MmqEtaHIhcJnXm2IxLINY17nscBBetm','student',NULL,'2026-12-16 16:06:41','2026-12-16 16:06:41');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES (1,'Starters','2026-12-16 16:06:41','2026-12-16 16:06:41'),(2,'Main Courses','2026-12-16 16:06:42','2026-12-16 16:06:42'),(3,'Desserts','2026-12-16 16:06:42','2026-12-16 16:06:42'),(4,'Drinks','2026-12-16 16:06:42','2026-12-16 16:06:42');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
DROP TABLE IF EXISTS `meals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meals_category_id_foreign` (`category_id`),
  CONSTRAINT `meals_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `meals` DISABLE KEYS */;
INSERT INTO `meals` (`id`, `category_id`, `name`, `price`, `created_at`, `updated_at`) VALUES (1,1,'Hummus with Olive Oil',4.50,'2026-12-16 16:06:41','2026-12-16 16:06:41'),(2,1,'Grilled Halloumi',6.00,'2026-12-16 16:06:41','2026-12-16 16:06:41'),(3,2,'Chicken Shawarma Plate',12.75,'2026-12-16 16:06:42','2026-12-16 16:06:42'),(4,2,'Beef Kofta with Rice',14.50,'2026-12-16 16:06:42','2026-12-16 16:06:42'),(5,2,'Vegetable Tagine',11.00,'2026-12-16 16:06:42','2026-12-16 16:06:42'),(6,3,'Basbousa',3.75,'2026-12-16 16:06:42','2026-12-16 16:06:42'),(7,3,'Chocolate Mousse',4.25,'2026-12-16 16:06:42','2026-12-16 16:06:42'),(8,4,'Fresh Lemon Mint Juice',2.50,'2026-12-16 16:06:42','2026-12-16 16:06:42'),(9,4,'Arabic Coffee',1.75,'2026-12-16 16:06:42','2026-12-16 16:06:42');
/*!40000 ALTER TABLE `meals` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

