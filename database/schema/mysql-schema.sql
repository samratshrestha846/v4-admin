/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `application_monitoring`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `application_monitoring` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `platform` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_method` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `response_time` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `memory_usage` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area_in_hectares` double(8,2) NOT NULL,
  `paddock_id` bigint unsigned NOT NULL,
  `customer_property_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `carbon_credits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carbon_credits` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `site_id` int unsigned NOT NULL,
  `date_calculated` date NOT NULL,
  `ef_calc` json NOT NULL,
  `baseline_em_calc` json NOT NULL,
  `transport_emission_steps` json DEFAULT NULL,
  `electricity_emission` json DEFAULT NULL,
  `total_emfe` decimal(12,8) NOT NULL,
  `project_emissions` json NOT NULL,
  `actual_emission` decimal(12,8) NOT NULL,
  `obtained_credit` decimal(12,8) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carbon_credits_site_id_foreign` (`site_id`),
  CONSTRAINT `carbon_credits_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ceres_tag_animal_updates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ceres_tag_animal_updates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ceres_tag_id` int unsigned NOT NULL,
  `animal_tag_taken_off_at` datetime NOT NULL,
  `animal_tag_put_on_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ceres_tag_history_ids`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ceres_tag_history_ids` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payload` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ceres_tag_history_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ceres_tag_history_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payload` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ceres_tag_pfi_daily_summaries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ceres_tag_pfi_daily_summaries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_property_id` bigint unsigned NOT NULL,
  `esn` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `observation_date` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ceres_tag_pfi_daily_summaries_customer_property_id_foreign` (`customer_property_id`),
  CONSTRAINT `ceres_tag_pfi_daily_summaries_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cerestag_alerts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cerestag_alerts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `esn` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_property_id` bigint unsigned NOT NULL,
  `alert_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alert_timestamp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `longitude` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cerestag_alerts_customer_property_id_foreign` (`customer_property_id`),
  CONSTRAINT `cerestag_alerts_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cerestag_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cerestag_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_property_id` bigint unsigned NOT NULL,
  `esn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rfid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bt_mac` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `charge_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linked_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firmware_version` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_animal_updated_at` datetime DEFAULT NULL,
  `last_animal_taken_off_at` datetime DEFAULT NULL,
  `last_communicated_at` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cerestag_details_customer_property_id_foreign` (`customer_property_id`),
  CONSTRAINT `cerestag_details_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cerestag_metadata`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cerestag_metadata` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cerestag_observations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cerestag_observations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `observation_date` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_property_id` bigint unsigned NOT NULL,
  `esn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cerestag_observations_customer_property_id_foreign` (`customer_property_id`),
  CONSTRAINT `cerestag_observations_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `configuration_sets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `configuration_sets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `crops`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crops` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `life_span_in_days` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `customer_optiweigh_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_optiweigh_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_property_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `eid` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vis_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `average_weight` decimal(8,2) NOT NULL,
  `average_daily_gain` decimal(8,2) DEFAULT NULL,
  `weight_count` int NOT NULL,
  `session_id` int NOT NULL,
  `session_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `longitude` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_optiweigh_records_customer_property_id_foreign` (`customer_property_id`),
  CONSTRAINT `customer_optiweigh_records_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `customer_properties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_properties` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region_id` int unsigned NOT NULL,
  `settings` json DEFAULT NULL,
  `cerestag_identifier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_properties_cerestag_identifier_unique` (`cerestag_identifier`),
  KEY `customer_properties_customer_id_foreign` (`customer_id`),
  KEY `customer_properties_region_id_foreign` (`region_id`),
  CONSTRAINT `customer_properties_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `customer_properties_region_id_foreign` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `customer_property_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_property_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_property_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_property_settings_customer_property_id_foreign` (`customer_property_id`),
  CONSTRAINT `customer_property_settings_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `customer_property_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_property_users` (
  `customer_property_id` bigint unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `is_territory_manager` tinyint(1) DEFAULT '0',
  KEY `customer_property_users_customer_property_id_foreign` (`customer_property_id`),
  KEY `customer_property_users_user_id_foreign` (`user_id`),
  CONSTRAINT `customer_property_users_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`),
  CONSTRAINT `customer_property_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `customer_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_property_id` bigint unsigned NOT NULL,
  `supplement_id` bigint unsigned NOT NULL,
  `cost_per_ltr` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `customer_subscriptions_customer_property_id_foreign` (`customer_property_id`),
  KEY `customer_subscriptions_supplement_id_foreign` (`supplement_id`),
  CONSTRAINT `customer_subscriptions_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`),
  CONSTRAINT `customer_subscriptions_supplement_id_foreign` FOREIGN KEY (`supplement_id`) REFERENCES `supplements` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `business_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `settings` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `subscribed_products` json DEFAULT NULL,
  `referrer_id` bigint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `customers_referrer_id_foreign` (`referrer_id`),
  CONSTRAINT `customers_referrer_id_foreign` FOREIGN KEY (`referrer_id`) REFERENCES `referrers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `device_configurations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_configurations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tags` json DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `device_stocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_stocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint unsigned NOT NULL,
  `stock_type_id` int unsigned NOT NULL,
  `stock_type_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_updated_by` json DEFAULT NULL,
  `remarks` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `device_stocks_device_id_foreign` (`device_id`),
  KEY `device_stocks_stock_type_id_foreign` (`stock_type_id`),
  CONSTRAINT `device_stocks_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `device_stocks_stock_type_id_foreign` FOREIGN KEY (`stock_type_id`) REFERENCES `stock_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `devices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `device_configuration_id` bigint unsigned NOT NULL,
  `gateway_modem_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ICCID/ IMEI for Gateways',
  `serial_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telemetry` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_type_id` int unsigned DEFAULT NULL,
  `status_updated_by` json NOT NULL,
  `extras` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `latitude` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `devices_serial_number_unique` (`serial_number`),
  UNIQUE KEY `devices_gateway_modem_number_unique` (`gateway_modem_number`),
  KEY `devices_device_configuration_id_foreign` (`device_configuration_id`),
  KEY `devices_stock_type_id_foreign` (`stock_type_id`),
  CONSTRAINT `devices_device_configuration_id_foreign` FOREIGN KEY (`device_configuration_id`) REFERENCES `device_configurations` (`id`),
  CONSTRAINT `devices_stock_type_id_foreign` FOREIGN KEY (`stock_type_id`) REFERENCES `stock_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `doser_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doser_usages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint unsigned NOT NULL,
  `dose_count` bigint NOT NULL,
  `pump_second` decimal(8,2) NOT NULL,
  `water_in_litre` bigint NOT NULL,
  `nutrient_in_litre` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doser_usages_device_id_foreign` (`device_id`),
  CONSTRAINT `doser_usages_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `error_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `error_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint unsigned DEFAULT NULL,
  `error` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lab_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `summary` longtext COLLATE utf8mb4_unicode_ci,
  `recommendation` longtext COLLATE utf8mb4_unicode_ci,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `analysed_by` json DEFAULT NULL,
  `published_by` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `customer_property_id` bigint unsigned DEFAULT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `read_by` json DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `customer_snapshot` json DEFAULT NULL,
  `no_of_sample_received` int DEFAULT NULL,
  `no_of_sample_analysed` int DEFAULT NULL,
  `report_date` date DEFAULT NULL,
  `job_reference` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sample_condition` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lab_reports_customer_property_id_foreign` (`customer_property_id`),
  KEY `lab_reports_customer_id_foreign` (`customer_id`),
  CONSTRAINT `lab_reports_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `lab_reports_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lab_sample_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_sample_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `test_types` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lab_samples`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_samples` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lab_report_id` bigint unsigned DEFAULT NULL,
  `sample_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lab_sample_type_id` bigint unsigned NOT NULL,
  `lab_test_param_id` int unsigned DEFAULT NULL,
  `site_id` int unsigned DEFAULT NULL,
  `customer_property_id` bigint unsigned DEFAULT NULL,
  `sample_kind` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collected_datetime` timestamp NULL DEFAULT NULL,
  `received_datetime` timestamp NULL DEFAULT NULL,
  `sample_taken_by` int unsigned DEFAULT NULL,
  `udose_setting_id` bigint unsigned DEFAULT NULL,
  `latitude` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paddock` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grass_species` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `animal_specs` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `file` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comments` text COLLATE utf8mb4_unicode_ci,
  `default_test_parameters` json DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lab_samples_lab_sample_type_id_foreign` (`lab_sample_type_id`),
  KEY `lab_samples_site_id_foreign` (`site_id`),
  KEY `lab_samples_sample_taken_by_foreign` (`sample_taken_by`),
  KEY `lab_samples_udose_setting_id_foreign` (`udose_setting_id`),
  KEY `lab_samples_customer_property_id_foreign` (`customer_property_id`),
  KEY `lab_samples_lab_report_id_foreign` (`lab_report_id`),
  KEY `lab_samples_lab_test_param_id_foreign` (`lab_test_param_id`),
  CONSTRAINT `lab_samples_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`),
  CONSTRAINT `lab_samples_lab_report_id_foreign` FOREIGN KEY (`lab_report_id`) REFERENCES `lab_reports` (`id`),
  CONSTRAINT `lab_samples_lab_sample_type_id_foreign` FOREIGN KEY (`lab_sample_type_id`) REFERENCES `lab_sample_types` (`id`),
  CONSTRAINT `lab_samples_lab_test_param_id_foreign` FOREIGN KEY (`lab_test_param_id`) REFERENCES `lab_test_params` (`id`),
  CONSTRAINT `lab_samples_sample_taken_by_foreign` FOREIGN KEY (`sample_taken_by`) REFERENCES `users` (`id`),
  CONSTRAINT `lab_samples_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`),
  CONSTRAINT `lab_samples_udose_setting_id_foreign` FOREIGN KEY (`udose_setting_id`) REFERENCES `udose_record_settings` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lab_test_params`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_test_params` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `lab_sample_type_id` bigint unsigned NOT NULL,
  `test_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `params` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lab_test_params_lab_sample_type_id_foreign` (`lab_sample_type_id`),
  CONSTRAINT `lab_test_params_lab_sample_type_id_foreign` FOREIGN KEY (`lab_sample_type_id`) REFERENCES `lab_sample_types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lab_test_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_test_results` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lab_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `lab_sample_id` bigint unsigned NOT NULL,
  `analysed_by` int unsigned NOT NULL,
  `analysed_date_time` datetime NOT NULL,
  `results` json NOT NULL,
  `is_published` tinyint DEFAULT NULL,
  `published_by` json DEFAULT NULL,
  `comments` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `lab_test_results_lab_sample_id_foreign` (`lab_sample_id`),
  KEY `lab_test_results_analysed_by_foreign` (`analysed_by`),
  KEY `lab_test_results_lab_id_foreign` (`lab_id`),
  CONSTRAINT `lab_test_results_analysed_by_foreign` FOREIGN KEY (`analysed_by`) REFERENCES `users` (`id`),
  CONSTRAINT `lab_test_results_lab_id_foreign` FOREIGN KEY (`lab_id`) REFERENCES `labs` (`id`),
  CONSTRAINT `lab_test_results_lab_sample_id_foreign` FOREIGN KEY (`lab_sample_id`) REFERENCES `lab_samples` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `labs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `labs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `map_link` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `login_platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `login_platforms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `login_platforms_user_id_foreign` (`user_id`),
  CONSTRAINT `login_platforms_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` int DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `old_value` text COLLATE utf8mb4_unicode_ci,
  `new_value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `logs_user_id_foreign` (`user_id`),
  CONSTRAINT `logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lookup_customer_property_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lookup_customer_property_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `settings` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `myriota_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `myriota_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `device_id` bigint unsigned NOT NULL,
  `payload_message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `received_at` timestamp NOT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `myriota_messages_site_id_foreign` (`site_id`),
  KEY `myriota_messages_device_id_foreign` (`device_id`),
  CONSTRAINT `myriota_messages_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `myriota_messages_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `nbiot_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nbiot_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `message_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `device_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_imsi` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `news` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_on` date DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `url_link` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notification_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `notification_id` bigint unsigned NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_contacts_notification_id_foreign` (`notification_id`),
  CONSTRAINT `notification_contacts_notification_id_foreign` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notification_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `preference` json NOT NULL,
  `is_turned_on` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_settings_user_id_foreign` (`user_id`),
  CONSTRAINT `notification_settings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_site_id_foreign` (`site_id`),
  CONSTRAINT `notifications_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `nutridoses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nutridoses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `skywave_message_id` int unsigned NOT NULL,
  `alarm` int DEFAULT NULL,
  `status` int DEFAULT NULL,
  `battery_voltage` decimal(8,2) DEFAULT NULL,
  `temperature` int DEFAULT NULL,
  `last_24h_water` int DEFAULT NULL,
  `current_24h_water` int DEFAULT NULL,
  `nutrient_tank_level` int DEFAULT NULL,
  `tank_level_percent` int DEFAULT NULL,
  `nutrient_tank_capacity` int DEFAULT NULL,
  `dosing_mode` int DEFAULT NULL,
  `dose` int DEFAULT NULL,
  `trigger` int DEFAULT NULL,
  `last_alarm` int DEFAULT NULL,
  `msg_original_date` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `client_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_access_tokens_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_auth_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_auth_codes_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_clients_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_personal_access_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `oauth_refresh_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `optiweigh_kpis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `optiweigh_kpis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_property_id` bigint unsigned NOT NULL,
  `avg_weight_on_day` int DEFAULT NULL,
  `animal_count` int DEFAULT NULL,
  `date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `optiweigh_kpis_customer_property_id_foreign` (`customer_property_id`),
  CONSTRAINT `optiweigh_kpis_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `paddocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paddocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area_in_hectare` double(8,2) DEFAULT NULL,
  `customer_property_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `paddocks_customer_property_id_foreign` (`customer_property_id`),
  KEY `paddocks_customer_id_foreign` (`customer_id`),
  CONSTRAINT `paddocks_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `paddocks_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `referrer_id` bigint unsigned NOT NULL,
  `amount` decimal(12,4) NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `payment_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_referrer_id_foreign` (`referrer_id`),
  CONSTRAINT `payments_referrer_id_foreign` FOREIGN KEY (`referrer_id`) REFERENCES `referrers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `rainfalls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rainfalls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `device_id` bigint unsigned NOT NULL,
  `rainfall` double(8,2) DEFAULT NULL,
  `date` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rainfalls_site_id_foreign` (`site_id`),
  KEY `rainfalls_device_id_foreign` (`device_id`),
  CONSTRAINT `rainfalls_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `rainfalls_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `referrer_contracts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referrer_contracts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `referrer_id` bigint unsigned NOT NULL,
  `contract_file` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contract_effective_date` date NOT NULL,
  `contract_expiry_date` date NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `referrers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `referrers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contract_file` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int unsigned NOT NULL,
  `contract_effective_date` datetime NOT NULL,
  `contract_expiry_date` datetime NOT NULL,
  `total_earning` decimal(10,4) unsigned NOT NULL DEFAULT '0.0000',
  `total_paid_amount` decimal(10,4) unsigned NOT NULL DEFAULT '0.0000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referrers_user_id_foreign` (`user_id`),
  CONSTRAINT `referrers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `regions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `regions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `product_detail` text COLLATE utf8mb4_unicode_ci,
  `total_billed_amount` decimal(8,2) NOT NULL DEFAULT '0.00',
  `total_received_amount` decimal(8,2) NOT NULL DEFAULT '0.00',
  `referrer_id` bigint unsigned NOT NULL,
  `is_first_sale` tinyint(1) NOT NULL DEFAULT '0',
  `commission_amount` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `bill_cleared_date` date DEFAULT NULL,
  `external_invoice_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_customer_id_foreign` (`customer_id`),
  KEY `sales_referrer_id_foreign` (`referrer_id`),
  CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `sales_referrer_id_foreign` FOREIGN KEY (`referrer_id`) REFERENCES `referrers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `service_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `follow_up_id` bigint unsigned DEFAULT NULL,
  `user_id` int unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `arrival_time` time NOT NULL,
  `departure_time` time NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_logs_site_id_foreign` (`site_id`),
  KEY `service_logs_follow_up_id_foreign` (`follow_up_id`),
  KEY `service_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `service_logs_follow_up_id_foreign` FOREIGN KEY (`follow_up_id`) REFERENCES `site_follow_ups` (`id`),
  CONSTRAINT `service_logs_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`),
  CONSTRAINT `service_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `site_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `forward_message_id` int unsigned DEFAULT NULL,
  `type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci,
  `forward_status` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_activities_site_id_foreign` (`site_id`),
  KEY `site_activities_user_id_foreign` (`user_id`),
  CONSTRAINT `site_activities_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`),
  CONSTRAINT `site_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `site_follow_ups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_follow_ups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_class` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `runout_days_calculated` int NOT NULL,
  `general_note` text COLLATE utf8mb4_unicode_ci,
  `raingauze_note` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `review_note` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_fill_detected` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_follow_ups_site_id_foreign` (`site_id`),
  CONSTRAINT `site_follow_ups_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `site_health_check_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_health_check_results` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `health_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `health_message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_health_check_results_site_id_foreign` (`site_id`),
  CONSTRAINT `site_health_check_results_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `site_health_configurations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_health_configurations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `checking_enabled` tinyint NOT NULL DEFAULT '1',
  `configuration` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_health_configurations_site_id_foreign` (`site_id`),
  CONSTRAINT `site_health_configurations_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `site_healths`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_healths` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `battery_voltage` double(8,2) NOT NULL,
  `solar_voltage` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `message_date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_healths_site_id_foreign` (`site_id`),
  CONSTRAINT `site_healths_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `site_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_locations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned DEFAULT NULL,
  `device_id` bigint unsigned DEFAULT NULL,
  `latitude` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` enum('Installed','Removed') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `msg_original_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_locations_site_id_foreign` (`site_id`),
  KEY `site_locations_device_id_foreign` (`device_id`),
  CONSTRAINT `site_locations_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `site_locations_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`%`*/ /*!50003 TRIGGER `update_device_location` AFTER INSERT ON `site_locations` FOR EACH ROW BEGIN
               UPDATE devices SET latitude=NEW.latitude , longitude = NEW.longitude, location_updated_at = NEW.msg_original_date
                WHERE id =NEW.device_id;
                UPDATE sites SET latitude=NEW.latitude , longitude = NEW.longitude, location_updated_at = NEW.msg_original_date,  communicated_at = NEW.msg_original_date
                WHERE id =NEW.site_id;
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `site_managers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_managers` (
  `site_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  KEY `site_managers_site_id_foreign` (`site_id`),
  KEY `site_managers_user_id_foreign` (`user_id`),
  CONSTRAINT `site_managers_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`),
  CONSTRAINT `site_managers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_settings_site_id_foreign` (`site_id`),
  CONSTRAINT `site_settings_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sites` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint unsigned DEFAULT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_number` int DEFAULT NULL,
  `credit_until` date DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `customer_property_id` bigint unsigned DEFAULT NULL,
  `credit_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `installation_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cage_serial_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bore_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_alarmed` tinyint(1) NOT NULL DEFAULT '0',
  `is_running` tinyint(1) NOT NULL DEFAULT '1',
  `communicated_at` timestamp NULL DEFAULT NULL,
  `latitude` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trailer_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_updated_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sites_device_id_foreign` (`device_id`),
  KEY `sites_customer_property_id_foreign` (`customer_property_id`),
  CONSTRAINT `sites_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`),
  CONSTRAINT `sites_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `skywave_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `skywave_messages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `message_id` bigint NOT NULL,
  `payload_message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sin` int NOT NULL COMMENT 'serial identification number',
  `min` int DEFAULT NULL COMMENT 'message identification number',
  `processed_at` timestamp NULL DEFAULT NULL,
  `message_original_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `skywave_messages_site_id_foreign` (`site_id`),
  CONSTRAINT `skywave_messages_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `skywave_responses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `skywave_responses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `next_start_id` bigint DEFAULT NULL,
  `next_start_utc` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message_count` int DEFAULT NULL,
  `more` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `skywave_terminal_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `skywave_terminal_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `message_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message_date` datetime NOT NULL,
  `sin_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gateway_modem_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `skywave_udose_ag_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `skywave_udose_ag_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `udose_ag_id` bigint unsigned NOT NULL,
  `message_date` datetime NOT NULL,
  `message_id` bigint NOT NULL,
  `payload_message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sin` int NOT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `skywave_udose_ag_messages_udose_ag_id_foreign` (`udose_ag_id`),
  CONSTRAINT `skywave_udose_ag_messages_udose_ag_id_foreign` FOREIGN KEY (`udose_ag_id`) REFERENCES `udose_ags` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `stock_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sub_blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sub_blocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area_in_hectares` double(8,2) NOT NULL,
  `block_id` bigint unsigned NOT NULL,
  `customer_property_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sub_blocks_block_id_foreign` (`block_id`),
  KEY `sub_blocks_customer_property_id_foreign` (`customer_property_id`),
  CONSTRAINT `sub_blocks_block_id_foreign` FOREIGN KEY (`block_id`) REFERENCES `blocks` (`id`),
  CONSTRAINT `sub_blocks_customer_property_id_foreign` FOREIGN KEY (`customer_property_id`) REFERENCES `customer_properties` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `supplement_nutrients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `supplement_nutrients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_methane_reducer` tinyint(1) DEFAULT '0',
  `methane_reduction_factor` double(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `supplements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `supplements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `external_device_id` int unsigned DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nutrition` json NOT NULL,
  `density` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `swarm_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `swarm_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `device_id` bigint unsigned NOT NULL,
  `packet_id` bigint NOT NULL,
  `payload_message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `message_original_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `swarm_messages_site_id_foreign` (`site_id`),
  KEY `swarm_messages_device_id_foreign` (`device_id`),
  CONSTRAINT `swarm_messages_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `swarm_messages_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `swarm_responses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `swarm_responses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `message_count` int DEFAULT NULL,
  `next_start_utc` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `taggables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `taggables` (
  `tag_id` bigint unsigned NOT NULL,
  `taggable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `taggable_id` bigint unsigned NOT NULL,
  UNIQUE KEY `taggables_tag_id_taggable_id_taggable_type_unique` (`tag_id`,`taggable_id`,`taggable_type`),
  KEY `taggables_taggable_type_taggable_id_index` (`taggable_type`,`taggable_id`),
  CONSTRAINT `taggables_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` json NOT NULL,
  `slug` json NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_column` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tank_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tank_settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `tank_height` decimal(8,2) DEFAULT NULL COMMENT 'Metre',
  `tank_capacity` decimal(8,2) DEFAULT NULL COMMENT 'Litre',
  `diameter` decimal(8,2) DEFAULT NULL COMMENT 'Tank diameter in meters',
  `density` decimal(8,2) DEFAULT NULL COMMENT 'Density of liquid in kg/m^3',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tank_settings_site_id_foreign` (`site_id`),
  CONSTRAINT `tank_settings_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transport_emission_trackers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transport_emission_trackers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `supplement_id` bigint unsigned NOT NULL,
  `associated_transport` json NOT NULL,
  `date_refilled` date NOT NULL,
  `batch_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount_refilled` int NOT NULL COMMENT 'in kg',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transport_emission_trackers_supplement_id_foreign` (`supplement_id`),
  KEY `transport_emission_trackers_site_id_foreign` (`site_id`),
  CONSTRAINT `transport_emission_trackers_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`),
  CONSTRAINT `transport_emission_trackers_supplement_id_foreign` FOREIGN KEY (`supplement_id`) REFERENCES `supplements` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transport_emissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transport_emissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `origin` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `distance` int NOT NULL COMMENT 'in_km',
  `vehicle` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `emission_per_kg` decimal(10,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ubot_record_hours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ubot_record_hours` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `pressure_reading` decimal(8,2) DEFAULT NULL,
  `tank_level` double DEFAULT NULL,
  `battery_voltage` decimal(8,2) DEFAULT NULL,
  `solar_voltage` decimal(8,2) DEFAULT NULL,
  `rainfall` decimal(8,2) DEFAULT NULL,
  `message_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ubot_record_hours_site_id_foreign` (`site_id`),
  CONSTRAINT `ubot_record_hours_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_ag_armed_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_ag_armed_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `udose_ag_id` bigint unsigned NOT NULL,
  `session_id` int DEFAULT NULL,
  `message_date` datetime NOT NULL,
  `minimum_flowrate` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prefert_minutes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prefert_units` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prefert_volume` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fertigation_duration_minutes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fertigation_volume_litres` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warning_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_ag_armed_messages_udose_ag_id_foreign` (`udose_ag_id`),
  CONSTRAINT `udose_ag_armed_messages_udose_ag_id_foreign` FOREIGN KEY (`udose_ag_id`) REFERENCES `udose_ags` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_ag_daily_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_ag_daily_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `udose_ag_id` bigint unsigned NOT NULL,
  `message_date` datetime NOT NULL,
  `latitude` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lowest_battery_voltage` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `highest_battery_voltage` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `highest_solar_voltage` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uptime_today` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telemetry_major_version` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telemetry_minor_version` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `board_firmware_major_version` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `board_firmware_minor_version` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_ag_daily_messages_udose_ag_id_foreign` (`udose_ag_id`),
  CONSTRAINT `udose_ag_daily_messages_udose_ag_id_foreign` FOREIGN KEY (`udose_ag_id`) REFERENCES `udose_ags` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_ag_end_of_runs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_ag_end_of_runs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `udose_ag_id` bigint unsigned NOT NULL,
  `session_id` int DEFAULT NULL,
  `message_date` datetime NOT NULL,
  `prefertigation_litres_water` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fertigation_litres_water` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `post_fertigation_litres_water` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fertigation_litres_fertiliser` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stop_reason` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `final_tank_pressure` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `final_battery_voltage` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_run_battery_amp_hours` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_ag_end_of_runs_udose_ag_id_foreign` (`udose_ag_id`),
  CONSTRAINT `udose_ag_end_of_runs_udose_ag_id_foreign` FOREIGN KEY (`udose_ag_id`) REFERENCES `udose_ags` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_ag_running_volumes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_ag_running_volumes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `udose_ag_id` bigint unsigned NOT NULL,
  `session_id` int DEFAULT NULL,
  `run_data_id` int DEFAULT NULL,
  `max_pressure_in_20bins` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message_date` datetime NOT NULL,
  `flow_messages` json DEFAULT NULL,
  `water_flow` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fertiliser_flow` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_ag_running_volumes_udose_ag_id_foreign` (`udose_ag_id`),
  CONSTRAINT `udose_ag_running_volumes_udose_ag_id_foreign` FOREIGN KEY (`udose_ag_id`) REFERENCES `udose_ags` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_ag_session_summaries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_ag_session_summaries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `udose_ag_id` bigint unsigned NOT NULL,
  `session_id` int unsigned NOT NULL,
  `started_at` timestamp NOT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `water_flow` int DEFAULT NULL,
  `fertiliser_flow` int DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_ag_session_summaries_udose_ag_id_foreign` (`udose_ag_id`),
  CONSTRAINT `udose_ag_session_summaries_udose_ag_id_foreign` FOREIGN KEY (`udose_ag_id`) REFERENCES `udose_ags` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_ag_site_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_ag_site_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `udose_ag_id` bigint unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `forward_message_id` int unsigned DEFAULT NULL,
  `type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_ag_site_activities_udose_ag_id_foreign` (`udose_ag_id`),
  KEY `udose_ag_site_activities_user_id_foreign` (`user_id`),
  CONSTRAINT `udose_ag_site_activities_udose_ag_id_foreign` FOREIGN KEY (`udose_ag_id`) REFERENCES `udose_ags` (`id`),
  CONSTRAINT `udose_ag_site_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_ag_start_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_ag_start_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `udose_ag_id` bigint unsigned NOT NULL,
  `session_id` int DEFAULT NULL,
  `message_date` datetime NOT NULL,
  `latitude` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_tank_pressure` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_battery_voltage` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fertigation_run` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_ag_start_messages_udose_ag_id_foreign` (`udose_ag_id`),
  CONSTRAINT `udose_ag_start_messages_udose_ag_id_foreign` FOREIGN KEY (`udose_ag_id`) REFERENCES `udose_ags` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_ags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_ags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint unsigned DEFAULT NULL,
  `installed_at` datetime DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL,
  `trailer_no` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_alarmed` tinyint(1) NOT NULL DEFAULT '0',
  `is_running` tinyint(1) NOT NULL DEFAULT '1',
  `communicated_at` datetime DEFAULT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_ags_device_id_foreign` (`device_id`),
  KEY `udose_ags_customer_id_foreign` (`customer_id`),
  CONSTRAINT `udose_ags_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `udose_ags_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_feed_analysis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_feed_analysis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `date` date NOT NULL,
  `udose_record_setting_id` bigint unsigned NOT NULL,
  `udose_record_twenty_four_hour_id` bigint unsigned NOT NULL,
  `cost_breakdowns` json DEFAULT NULL,
  `nutrient_in_gram` decimal(8,2) NOT NULL,
  `breakdowns` json NOT NULL,
  `livestock_count` int DEFAULT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_feed_analysis_site_id_foreign` (`site_id`),
  KEY `udose_feed_analysis_udose_record_setting_id_foreign` (`udose_record_setting_id`),
  KEY `udose_feed_analysis_udose_record_twenty_four_hour_id_foreign` (`udose_record_twenty_four_hour_id`),
  CONSTRAINT `udose_feed_analysis_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`),
  CONSTRAINT `udose_feed_analysis_udose_record_setting_id_foreign` FOREIGN KEY (`udose_record_setting_id`) REFERENCES `udose_record_settings` (`id`),
  CONSTRAINT `udose_feed_analysis_udose_record_twenty_four_hour_id_foreign` FOREIGN KEY (`udose_record_twenty_four_hour_id`) REFERENCES `udose_record_twenty_four_hours` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_record_alarms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_record_alarms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `error_code` tinyint NOT NULL,
  `error_data` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_record_alarms_site_id_foreign` (`site_id`),
  CONSTRAINT `udose_record_alarms_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_record_four_hours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_record_four_hours` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `message_date` timestamp NULL DEFAULT NULL,
  `highest_conductivity` int DEFAULT NULL,
  `lowest_conductivity` int DEFAULT NULL,
  `water_temperature` int DEFAULT NULL,
  `nutrient_tank_level` int DEFAULT NULL,
  `tank_level_percent` int DEFAULT NULL,
  `target_dose` int DEFAULT NULL,
  `trigger_point` int DEFAULT NULL,
  `error_code` int DEFAULT NULL,
  `doses_skipped_in_four_hours` int DEFAULT NULL,
  `leakage_in_four_hours` int DEFAULT NULL,
  `flow_meter_warning` tinyint unsigned DEFAULT NULL,
  `conductivity_comms_warning` tinyint unsigned DEFAULT NULL,
  `has_water_flow` tinyint unsigned DEFAULT NULL,
  `has_dosed` tinyint unsigned DEFAULT NULL,
  `has_rain_ticks` tinyint unsigned DEFAULT NULL,
  `poor_doses` tinyint unsigned DEFAULT NULL,
  `missed_doses` tinyint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_record_four_hours_site_id_foreign` (`site_id`),
  CONSTRAINT `udose_record_four_hours_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_record_hours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_record_hours` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `water_flow` int DEFAULT NULL,
  `nutrient_flow` int DEFAULT NULL,
  `status_code` tinyint NOT NULL,
  `message_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_record_hours_site_id_foreign` (`site_id`),
  CONSTRAINT `udose_record_hours_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_record_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_record_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `message_date` timestamp NULL DEFAULT NULL,
  `supplement_id` bigint unsigned DEFAULT NULL,
  `external_device_id` int unsigned DEFAULT NULL,
  `water_meter_ppl_or_lpp` int DEFAULT NULL,
  `nutrient_meter_ppl` int DEFAULT NULL,
  `dosing_mode` int DEFAULT NULL,
  `nutrient_probe_mode` int DEFAULT NULL,
  `conductivity_probe_mode` int DEFAULT NULL,
  `telemetry_mode` int DEFAULT NULL,
  `trigger_point` int DEFAULT NULL,
  `target_dose` int DEFAULT NULL,
  `dose_runtime` double DEFAULT NULL,
  `max_pump_runtime` int DEFAULT NULL,
  `ml_while_pump_off_alarm` int DEFAULT NULL,
  `nutrient_tank_capacity` int DEFAULT NULL,
  `nutrient_tank_height` int DEFAULT NULL,
  `nutrient_tank_current_level` int DEFAULT NULL,
  `conductivity_skip_level` int DEFAULT NULL,
  `conductivity_alarm_level` int DEFAULT NULL,
  `conductivity_skip_limit` int DEFAULT NULL,
  `nutrient_concentration` double DEFAULT NULL,
  `livestock_count` int DEFAULT NULL,
  `telemetry_major_version` int DEFAULT NULL,
  `board_firmware_year` int DEFAULT NULL,
  `board_firmware_month` int DEFAULT NULL,
  `board_firmware_day` int DEFAULT NULL,
  `water_flow_unit` int DEFAULT NULL,
  `water_flow_limit_per_hr` int DEFAULT NULL,
  `recent_startup` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_record_settings_site_id_foreign` (`site_id`),
  KEY `udose_record_settings_supplement_id_foreign` (`supplement_id`),
  CONSTRAINT `udose_record_settings_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`),
  CONSTRAINT `udose_record_settings_supplement_id_foreign` FOREIGN KEY (`supplement_id`) REFERENCES `supplements` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `udose_record_twenty_four_hours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `udose_record_twenty_four_hours` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `message_date` timestamp NULL DEFAULT NULL,
  `water_flow` int DEFAULT NULL,
  `nutrient_flow` int DEFAULT NULL,
  `dose_count` int NOT NULL,
  `pump_runtime` decimal(8,2) NOT NULL,
  `rainfall` decimal(8,2) DEFAULT NULL,
  `udose_record_setting_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `udose_record_twenty_four_hours_site_id_foreign` (`site_id`),
  KEY `udose_record_twenty_four_hours_udose_record_setting_id_foreign` (`udose_record_setting_id`),
  CONSTRAINT `udose_record_twenty_four_hours_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`),
  CONSTRAINT `udose_record_twenty_four_hours_udose_record_setting_id_foreign` FOREIGN KEY (`udose_record_setting_id`) REFERENCES `udose_record_settings` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_preferences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `key` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_preferences_user_id_foreign` (`user_id`),
  CONSTRAINT `user_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `user_verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_verifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `token` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` int NOT NULL,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `customer_id` bigint unsigned DEFAULT NULL,
  `last_active` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `profile_picture` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_customer_id_foreign` (`customer_id`),
  CONSTRAINT `users_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `water_pressures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `water_pressures` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `site_id` int unsigned NOT NULL,
  `pressure` decimal(5,2) DEFAULT NULL COMMENT 'Pressure in PSI',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `water_pressures_site_id_foreign` (`site_id`),
  CONSTRAINT `water_pressures_site_id_foreign` FOREIGN KEY (`site_id`) REFERENCES `sites` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_08_01_231402_create_roles_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'2014_10_12_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'2014_10_12_100000_create_password_resets_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2016_06_01_000001_create_oauth_auth_codes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2016_06_01_000002_create_oauth_access_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2016_06_01_000003_create_oauth_refresh_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2016_06_01_000004_create_oauth_clients_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2016_06_01_000005_create_oauth_personal_access_clients_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2019_08_19_000000_create_failed_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2021_08_01_232230_create_user_addresses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2021_08_01_233046_create_user_businesses_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2021_08_02_013940_create_stock_types_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2021_08_02_014234_create_error_logs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2021_08_02_014538_create_notes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2021_08_02_015143_create_plans_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2021_08_02_015445_create_configurations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2021_08_02_020600_create_emails_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2021_08_02_021201_create_sites_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19,'2021_08_02_045408_create_site_accountables_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2021_08_02_045613_create_site_activations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21,'2021_08_02_045853_create_site_healths_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22,'2021_08_02_050132_create_site_locations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23,'2021_08_02_050434_create_site_manufacturers_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2021_08_02_050659_create_site_sim_details_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (25,'2021_08_02_050851_create_site_custom_configurations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2021_08_02_051204_create_activity_logs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2021_08_02_051522_create_notifications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2021_08_02_052214_create_site_contacts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2021_08_02_052445_create_notification_contacts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2021_08_02_052834_create_message_types_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31,'2021_08_02_053019_create_gateway_credentials_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32,'2021_08_02_053022_create_skywave_messages_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33,'2021_08_02_053638_create_supplements_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (34,'2021_08_02_054226_create_supplement_records_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35,'2021_08_02_054919_create_udose_records_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36,'2021_08_02_055355_create_udose_record_alarms_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (37,'2021_08_02_055639_create_udose_record_twenty_four_hours_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38,'2021_08_02_055825_create_udose_record_four_hours_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (39,'2021_08_02_060122_create_udose_record_hours_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (40,'2021_08_02_061552_create_udose_record_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (41,'2021_08_15_235708_create_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (42,'2021_08_17_074328_add_column_in_udose_record_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (43,'2021_08_19_002636_alter_table_supplement_records_add_site_id_as_foreign',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (44,'2021_08_19_004257_alter_table_udose_record_settings_drop_day_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (45,'2021_08_19_004650_make_columns_nullable_in_udose_related_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (46,'2021_08_23_040232_alter_table_sites_add_gateway_credential_id_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (47,'2021_09_06_230003_rename_site_accountables_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (48,'2021_09_15_064237_create_skywave_response_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (49,'2021_09_22_233847_alter_table_sites_add_supplement_id',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (50,'2021_09_23_001307_alter_table_udose_record_settings_make_udose_record_id_nullable',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (51,'2021_09_24_035031_alter_table_site_healths_add_udose_record_id_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (52,'2021_10_19_045053_create_device_configurations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (53,'2021_10_19_045637_create_devices_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (54,'2021_10_21_230724_remove_site_contacts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (55,'2021_10_21_231331_create_user_contacts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (56,'2021_10_25_020031_create_notification_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (57,'2021_10_26_053109_alter_sites_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (58,'2021_10_26_060601_drop_unused_sites_related_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (59,'2021_10_27_045856_create_logs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (60,'2021_10_29_045652_alter_error_logs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (61,'2021_11_01_004459_alter_table_notification_settings_column_settings_removed_json_settings_added',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (62,'2021_11_10_045727_alter_table_user_businesses_change_business_name_to_nullable',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (63,'2021_11_10_055338_alter_table_devices_delete_device_number_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (64,'2021_11_17_062036_alter_udose_related_tables_add_site_id_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (65,'2021_11_25_004713_alter_table_sites_drop_supplement_id',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (66,'2021_11_29_233946_alter_udose_record_settings_table_add_foreign_key',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (67,'2021_12_03_042524_alter_table_devices_make_gateway_modem_number_nullable',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (68,'2021_12_03_045920_alter_table_devices_remove_status_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (69,'2021_12_08_230517_alter_table_site_locations',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (70,'2022_01_11_005819_alter_table_sites_add_site_number_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (71,'2022_02_04_044517_drop_activity_logs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (72,'2022_02_04_045951_drop_configuration_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (73,'2022_02_04_051159_drop_notes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (74,'2022_02_24_051541_alter_table_device_descriptions_drop_description',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (75,'2022_03_01_042307_create_device_stocks_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (76,'2022_03_01_222754_alter_table_devices_drop_stock_type_id_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (77,'2022_03_14_023152_create_myriota_messages_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (78,'2022_03_14_024032_create_tank_records_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (79,'2022_03_14_024953_create_tank_healths_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (80,'2022_03_14_025533_create_tank_settings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (81,'2022_03_23_222113_alter_stock_types_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (82,'2022_04_11_063528_create_site_managers_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (83,'2022_04_12_011803_alter_table_sites_add_credit_type_column',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (84,'2022_04_22_023432_alter_skywave_response_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (85,'2022_04_27_053919_alter_table_tank_records_alter_columns',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (86,'2022_04_27_055238_alter_table_tank_healths_alter_columns',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (87,'2022_04_28_001113_alter_table_tank_settings_change_column_type',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (88,'2022_04_29_042744_alter_table_devices_add_columns',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (89,'2022_04_29_043350_alter_table_tank_settings_add_columns',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (91,'2022_05_05_012614_alter_sites_table_add_running_columns',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (92,'2022_05_12_045955_alter_table_udose_record_four_hours',3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (94,'2022_05_12_022435_alter_notification_settings_table',4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (96,'2022_05_17_054550_alter_table_users_add_phone_number_column',5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (100,'2022_05_19_002720_create_nutridoses_table',6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (101,'2022_05_27_051252_create_regions_table',7);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (102,'2022_05_27_053006_alter_table_sites_remove_timezone_column',7);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (109,'2022_06_08_015355_drop_supplement_records_table',8);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (110,'2022_06_08_015759_create_feed_analysis_table',8);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (111,'2022_06_08_045233_alter_supplements_table_add_columns',9);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (113,'2022_06_09_004809_alter_table_supplements_drop_columns',10);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (114,'2022_06_05_235530_create_doser_usages_table',11);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (115,'2022_06_06_022052_alter_table_udose_record_t_cwenty_four_hours_drop_columns',11);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (119,'2022_06_16_014229_alter_table_stock_types_add_column_status',12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (120,'2022_06_30_224651_alter_table_roles_add_column_slug',12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (121,'2022_07_08_021014_alter_sites_table_add_column_installation_type',12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (122,'2022_07_10_234246_alter_table_regions_add_state_column',13);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (123,'2022_07_11_001517_create_customers_table',14);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (124,'2022_07_13_221931_create_customer_properties_table',15);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (126,'2022_07_14_015334_alter_table_users_add_customer_id_column',16);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (128,'2022_07_14_022141_drop_user_address_and_business_table',17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (131,'2022_07_19_022218_alter_table_sites_fix_customer_properties_columns',18);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (133,'2022_07_20_021500_alter_table_sites_drop_user_id_column',19);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (134,'2022_07_21_232452_alter_table_customers_make_field_nullable',20);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (137,'2022_07_28_004952_alter_table_customer_properties_add_constrained',21);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (138,'2022_08_22_011205_create_site_activities_table',21);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (139,'2022_08_31_225512_create_permissions_table',22);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (140,'2022_09_15_043953_alter_table_supplements_add_density_column',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (141,'2022_10_10_003911_create_lab_test_types_table',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (142,'2022_10_10_005500_create_lab_test_type_params_table',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (143,'2022_10_10_005654_create_lab_tests_table',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (144,'2022_10_10_005818_create_lab_test_results_table',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (145,'2022_11_01_220354_alter_lab_test_results_table',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (146,'2022_11_01_221713_alter_lab_tests_table_drop_customer_id_column',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (147,'2022_11_15_014333_site_health_configurations',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (148,'2022_11_15_232417_create_site_health_check_results_table',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (149,'2022_11_30_011950_update_udose_record_twenty_four_hours_table',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (150,'2022_11_30_045653_add_message_date_to_tables',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (152,'2022_12_12_015703_alter_table_udose_record_hours_make_column_nullable',24);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (153,'2022_12_12_021016_alter_twenty_four_hours_table_make_column_nullable',25);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (154,'2022_12_12_021610_alter_table_udose_record_four_hour_make_column_nullable',26);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (156,'2022_12_13_023032_drop_user_contacts_table',27);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (159,'2022_12_23_055717_alter_table_sites_add_bore_type_column',28);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (160,'2022_12_30_013203_alter_table_twenty_four_hours_add_rain_column',29);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (162,'2023_01_11_232947_alter_table_udose_records_twenty_four_hours_add_column',30);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (163,'2023_01_10_045738_alter_user_table_drop_role_id',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (164,'2023_01_10_051752_drop_roles_table',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (165,'2023_01_10_051914_drop_permissions_table',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (166,'2023_01_10_053634_create_permission_tables',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (167,'2023_02_27_010013_alter_sites_table_add_column_cage_serial_number',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (168,'2023_03_01_095623_create_login_platforms_table',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (169,'2023_03_06_054009_drop_date_from_login_platform_table',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (170,'2023_03_07_045550_add_subscribed_products_column_to_customers_table',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (171,'2023_04_20_021518_create_water_pressures_table',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (173,'2023_05_22_223227_alter_table_lab_test_types_update_columns',32);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (176,'2023_05_23_012148_alter_table_lab_test_type_params_update_columns',33);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (177,'2023_05_24_011542_create_lab_samples_table',34);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (189,'2023_05_29_083140_alter_lab_test_results_table',35);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (190,'2023_05_31_232438_add_telemetry_to_devices_table',36);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (191,'2023_06_07_015714_drop_unused_tables',37);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (192,'2023_06_12_024322_create_nbiot_messages_table',37);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (193,'2023_06_13_232129_alter_table_device_configurations_add_columns',38);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (194,'2023_06_15_015038_add_column_in_nbiot_messages_table',39);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (195,'2023_06_15_023252_alter_table_nbiot_messages_add_column',40);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (197,'2023_06_16_014356_create_application_monitorings_table',41);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (198,'2023_06_18_223556_alter_table_lab_samples_add_paddock_column',42);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (199,'2023_06_19_224555_alter_table_devices_make_telementry_nullable',43);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (201,'2023_06_23_003842_alter_table_udose_alarms_make_column_nullable',44);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (202,'2023_06_27_041720_create_user_verifications_table',45);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (203,'2023_06_27_043116_alter_login_platforms_table_add_columns',45);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (204,'2023_06_27_045747_create_user_preferences_table',45);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (205,'2023_07_10_095123_create_carbon_credits_table',46);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (206,'2023_07_24_034224_create_transport_emission_table',46);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (207,'2023_07_25_222408_alter_table_lab_samples_add_columns',46);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (208,'2023_07_26_042056_create_transport_emission_trackers_table',47);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (209,'2023_08_08_045422_create_site_settings_table',48);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (210,'2023_08_10_014244_alter_transport_emission_tracker_table',49);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (211,'2023_08_14_065259_create_customer_subscriptions_table',50);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (214,'2023_08_16_014634_add_is_active_to_customer_subscriptions_table',51);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (215,'2023_08_17_010846_alter_table_four_hourly_records_add_columns',51);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (216,'2023_08_16_223040_alter_supplements_table',52);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (218,'2023_08_22_040404_alter_table_customer_properties_add_columns',53);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (219,'2023_08_22_052314_create_customer_optiweigh_records_table',54);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (221,'2023_08_23_235947_alter_udose_feed_analysis_table',55);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (222,'2023_09_01_105641_add_file_in_lab_samples_table',56);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (223,'2023_09_06_043144_add_profile_picture_to_users_table',56);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (224,'2023_09_18_015019_create_news_table',56);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (225,'2023_10_09_035539_create_configuration_sets_table',57);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (226,'2023_10_12_040250_alter_configuration_sets_table',58);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (227,'2023_10_13_015826_remove_gateway_credential_id_from_skywave_messages_table',59);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (228,'2023_10_13_031427_remove_gateway_credential_id_from_skywave_responses_table',59);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (229,'2023_10_13_032533_remove_communication_gateway_id_from_device_configurations',59);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (230,'2023_10_13_044051_drop_gateway_credentials_table',59);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (231,'2023_10_13_110958_create_tag_tables',60);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (233,'2023_11_02_012955_alter-feed-analysis-table',61);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (234,'2023_11_07_225210_alter_device_stocks_table',62);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (235,'2023_11_10_041231_update_devices_table',62);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (236,'2023_11_20_035738_alter_customers_table_add_settings_column',62);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (237,'2023_11_21_235301_create_optiweigh_kpis_table',62);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (238,'2023_11_24_011225_create_property_map_layers_table',62);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (239,'2023_12_04_174513_update_site_locations_table',62);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (240,'2023_12_04_193628_update_sites_table',62);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (241,'2023_12_04_225916_create_customer_property_users_table',63);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (242,'2023_12_14_225916_update_devices_table',63);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (243,'2023_12_14_225956_create_update_device_location_trigger_after_insert',63);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (244,'2023_12_14_274913_update_site_locations_table',63);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (245,'2023_12_14_221223_alter_site_locations_table',64);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (246,'2023_12_18_022222_create_referrers_table',65);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (247,'2023_12_18_033245_create_sales_table',65);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (248,'2023_12_19_173954_update_customers_table_to_add_referrer_columns',65);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (249,'2023_12_20_053407_update-contract-file-size',66);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (250,'2023_12_20_123305_create_referrer_contracts_table',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (251,'2023_12_20_231754_create_payments_table',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (252,'2024_01_03_232052_drop_udose_record_id',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (253,'2024_01_04_042502_update_sites_table_to_add_telemetry_last_communication',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (254,'2024_01_04_042627_update_update_device_location_trigger_after_insert',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (255,'2024_01_04_052939_alter_sites_table_rename_column',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (256,'2024_01_04_053710_update_update_device_location_trigger_after_insert_rename_column',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (257,'2024_01_09_034329_drop_udose_record_id_column_from_site_health',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (258,'2024_01_10_022957_drop_udose_record_table',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (259,'2024_01_16_162722_update_sales_table_to_add_date_columns',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (260,'2024_01_17_060339_create_labs_table',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (261,'2024_01_18_023943_alter_property_map_layers_remove_unique_from_key_column',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (262,'2024_01_18_040123_alter_lab_test_results_table_add_lab_id_column',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (263,'2024_01_22_231754_update_payments_table',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (264,'2024_02_11_225803_add_comments_column',67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (265,'2024_02_11_225838_add_comments_column',67);
-- INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (266,'2024_02_12_111317_create_map_layers_table',68);
-- INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (267,'2024_02_13_063237_create_site_geo_lines_table',68);
-- INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (268,'2024_02_13_063237_create_site_geo_points_table',68);
-- INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (269,'2024_02_13_063237_create_site_geo_polygons_table',68);
-- INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (270,'2024_02_14_063237_create_site_geo_multi_lines_table',68);
-- INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (271,'2024_02_14_063237_create_site_geo_multipolygons_table',68);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (272,'2024_03_02_0132345_update_update_device_location_trigger_after_insert_rename_column',68);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (273,'2024_03_08_053547_create_swarm_messages_table',68);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (274,'2024_03_11_055455_create_ubot_record_hours_table',68);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (275,'2024_03_11_224931_create_rainfalls_table',68);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (276,'2024_03_13_223457_create_swarm_responses_table',68);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (319,'2024_03_27_033250_alter_tank_settings_table',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (320,'2024_03_27_230203_drop_table_tank_healths',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (321,'2024_03_27_230306_drop_tank_records_table',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (322,'2024_04_01_074452_alter_ubot_record_hours_table_add_column_tank_volume',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (323,'2024_04_01_134452_alter_supplements_table_add_column_external_device_id',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (324,'2024_04_03_083745_create_supplement_nutritents_table',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (325,'2024_04_17_040903_alter_udose_record_setting_table_add_external_device_id_column',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (326,'2024_04_22_232332_alter_lab_samples_table_add_customer_property_id',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (327,'2024_04_23_005030_alter_lab_test_results_add_is_published_columns',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (328,'2024_04_27_015754_alter_table_customer_properties_add_identifier_column',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (329,'2024_04_27_021455_create_cerestag_details_table',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (330,'2024_04_27_032927_create_cerestag_observations_table',69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (331,'2024_04_30_092452_create_cerestag_metadata_table',70);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (332,'2024_05_01_065020_create_cerestag_alerts_table',71);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (333,'2024_05_21_095506_create_lab_reports_table',72);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (334,'2024_05_21_235553_update_lab_samples_table_add_lab_report_id_column',72);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (335,'2024_05_24_235553_update_lab_samples_table_add_lab_test_param_id_column',72);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (336,'2024_05_24_2355890_update_sites_table_add_trailer_no_column',72);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (337,'2024_05_29_235553_load_lab_test_param_in_lab_samples_table',72);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (338,'2024_06_03_033827_create_udose_ags_table',72);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (339,'2024_06_05_040435_create_paddocks_table',72);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (340,'2024_06_05_160622_create_blocks_table',72);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (342,'2024_06_10_231600_create_skywave_udose_ag_messages_table',73);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (352,'2024_06_10_232144_create_crops_table',74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (353,'2024_06_11_160622_update_udose_ags_table',74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (354,'2024_06_12_052947_alter_lab_report_table_add_read_at_column',74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (355,'2024_06_12_171809_create_sub_blocks_table',74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (356,'2024_06_24_033814_create_udose_ag_armed_messages_table',74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (357,'2024_06_24_034334_create_udose_ag_daily_messages_table',74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (358,'2024_06_24_034742_create_udose_ag_end_of_runs_table',74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (359,'2024_06_24_035507_create_udose_ag_running_volumes_table',74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (360,'2024_06_24_035818_create_udose_ag_start_message_table',74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (361,'2024_06_25_114309_create_ceres_tag_summaries_table',75);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (362,'2024_06_27_000814_create_udose_ag_site_activities_table',76);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (364,'2024_06_28_002526_alter_table_site_activities_add_columns',77);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (365,'2024_07_01_005703_create_customer_property_setting_lookups_table',78);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (366,'2024_07_01_035703_create_customer_property_settings_table',78);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (367,'2024_07_06_050904_create_ceres_tag_history_query_ids',78);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (368,'2024_07_06_051653_create_ceres_tag_history_requests',78);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (369,'2024_07_08_024343_create_skywave_terminal_messages_table',78);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (375,'2024_07_09_020054_update_ceres_tag_detail_table_to_add_last_animal_updated_at',79);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (376,'2024_07_12_064349_alter_table_udose_ag_armed_messages',79);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (377,'2024_07_12_064532_alter_table_udose_ag_end_of_runs',79);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (378,'2024_07_12_064622_alter_table_udose_ag_running_volumes',79);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (379,'2024_07_12_064813_alter_table_udose_ag_start_messages',79);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (380,'2024_07_15_021455_alter_table_udose_ag_running_messages_add_column',80);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (381,'2024_07_10_233810_update_lab_reports_table',81);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (382,'2024_07_16_021518_update_ceres_tag_details_table_to_add_last_animal_taken_off_at',81);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (383,'2024_07_17_165600_create_ceres_tag_animal_updates_table',81);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (384,'2024_07_18_195559_update_ceres_tag_detail_to_add_last_communicated_at_column',81);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (385,'2024_07_24_043329_create_site_follow_ups_table',81);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (386,'2024_07_27_035807_create_udose_ag_session_summary_table',81);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (387,'2024_07_29_175739_create_job_batches_table',82);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (388,'2024_08_01_005941_update_customer_property_users_to_add_is_territory_manager',83);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (389,'2024_08_07_050912_drop_property_map_layers_table',83);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (390,'2024_08_07_224557_alter_site_follow_ups_table_add_status_column',83);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (391,'2024_08_08_003536_create_service_logs_table',83);
