CREATE DATABASE IF NOT EXISTS `pet_registry_task_manager` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pet_registry_task_manager`;

CREATE TABLE IF NOT EXISTS `tasks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `type` VARCHAR(100) DEFAULT NULL,
  `birth_date` DATE DEFAULT NULL,
  `status` ENUM('available','transferred','lost','died') NOT NULL DEFAULT 'available',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
